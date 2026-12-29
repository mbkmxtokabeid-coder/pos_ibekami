<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class DeveloperController extends Controller
{
    /**
     * Dashboard utama Developer Panel: System Health, Environment (aman), & Quick Tools.
     */
    public function index()
    {
        $dbStatus = 'Terputus';
        $dbVersion = '-';
        $dbName = config('database.connections.' . config('database.default') . '.database', '-');
        try {
            DB::connection()->getPdo();
            $dbStatus = 'Terhubung';
            $driver = DB::getDriverName();
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $row = DB::selectOne('SELECT VERSION() as v');
                $dbVersion = $row->v ?? '-';
            } elseif ($driver === 'sqlite') {
                $row = DB::selectOne('SELECT sqlite_version() as v');
                $dbVersion = 'SQLite ' . ($row->v ?? '-');
            }
        } catch (\Throwable $e) {
            $dbStatus = 'Error: ' . Str::limit($e->getMessage(), 80);
        }

        $basePath = base_path();
        $diskFree = @disk_free_space($basePath);
        $diskTotal = @disk_total_space($basePath);
        $diskUsedPct = ($diskFree !== false && $diskTotal)
            ? round((($diskTotal - $diskFree) / $diskTotal) * 100, 1)
            : null;

        $logFiles = $this->listLogFiles();
        $totalLogSize = array_sum(array_column($logFiles, 'size_bytes'));

        $systemInfo = [
            'laravel_version' => app()->version(),
            'php_version' => PHP_VERSION,
            'php_sapi' => PHP_SAPI,
            'app_env' => config('app.env'),
            'app_debug' => (bool) config('app.debug'),
            'app_url' => config('app.url'),
            'app_timezone' => config('app.timezone'),
            'app_locale' => config('app.locale'),
            'db_driver' => DB::getDriverName(),
            'db_name' => $dbName,
            'db_status' => $dbStatus,
            'db_version' => $dbVersion,
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default'),
            'mail_mailer' => config('mail.default'),
            'memory_limit' => ini_get('memory_limit'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'max_execution_time' => ini_get('max_execution_time') . 's',
            'disk_free' => $diskFree !== false ? $this->formatBytes((int) $diskFree) : '-',
            'disk_total' => $diskTotal !== false ? $this->formatBytes((int) $diskTotal) : '-',
            'disk_used_pct' => $diskUsedPct,
            'storage_linked' => file_exists(public_path('storage')),
            'storage_writable' => is_writable(storage_path()),
            'cache_writable' => is_writable(base_path('bootstrap/cache')),
            'is_down' => app()->isDownForMaintenance(),
            'server_time' => now()->format('d M Y, H:i:s T'),
        ];

        $extensions = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'curl', 'fileinfo', 'gd', 'zip', 'intl'];
        $extensionStatus = [];
        foreach ($extensions as $ext) {
            $extensionStatus[$ext] = extension_loaded($ext);
        }

        $stats = [
            'users_count' => User::count(),
            'routes_count' => count(Route::getRoutes()),
            'log_files_count' => count($logFiles),
            'log_total_size' => $this->formatBytes($totalLogSize),
        ];

        $impersonateUsers = User::where('id', '!=', Auth::id())
            ->orderBy('role')
            ->orderBy('nama')
            ->get(['id', 'nama', 'email', 'role', 'status']);

        $activeTab = 'overview';

        return response()->view('pages.developer.index', compact(
            'systemInfo',
            'extensionStatus',
            'stats',
            'impersonateUsers',
            'activeTab'
        ))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache');
    }

    /**
     * Eksekusi perintah cache/optimasi yang diizinkan (allowlist).
     */
    public function runCache(Request $request)
    {
        $allowed = [
            'optimize_clear' => ['command' => 'optimize:clear', 'label' => 'Optimize Clear (Semua Cache)'],
            'view_clear' => ['command' => 'view:clear', 'label' => 'Clear View Cache'],
            'cache_clear' => ['command' => 'cache:clear', 'label' => 'Clear Application Cache'],
            'config_clear' => ['command' => 'config:clear', 'label' => 'Clear Config Cache'],
            'route_clear' => ['command' => 'route:clear', 'label' => 'Clear Route Cache'],
            'config_cache' => ['command' => 'config:cache', 'label' => 'Rebuild Config Cache'],
            'route_cache' => ['command' => 'route:cache', 'label' => 'Rebuild Route Cache'],
            'view_cache' => ['command' => 'view:cache', 'label' => 'Rebuild View Cache'],
        ];

        $action = (string) $request->input('action', 'optimize_clear');
        if (!array_key_exists($action, $allowed)) {
            Alert::error('Perintah Tidak Valid', 'Perintah cache yang dipilih tidak diizinkan.');
            return redirect()->back();
        }

        $meta = $allowed[$action];

        try {
            Artisan::call($meta['command']);
            $output = trim(Artisan::output());

            ActivityLogger::log(
                'developer',
                'cache_command',
                "Menjalankan perintah {$meta['command']} ({$meta['label']})",
                null,
                null,
                ['command' => $meta['command'], 'output' => Str::limit($output, 300)],
                'info',
                $meta['label']
            );

            Alert::success('Berhasil', $meta['label'] . ' berhasil dijalankan.');
        } catch (\Throwable $e) {
            Alert::error('Gagal Menjalankan Perintah', Str::limit($e->getMessage(), 200));
        }

        return redirect()->route('developer.index');
    }

    /**
     * Log Viewer untuk storage/logs/*.log dengan proteksi path traversal & batas ukuran baca.
     */
    public function logs(Request $request)
    {
        $logFiles = $this->listLogFiles();
        $selectedFile = (string) $request->query('file', $logFiles[0]['name'] ?? '');
        $level = strtoupper(trim((string) $request->query('level', 'ALL')));
        $search = trim((string) $request->query('q', ''));
        $maxLines = (int) $request->query('lines', 250);
        $maxLines = max(50, min(1000, $maxLines));

        $entries = [];
        $activeFileInfo = null;

        if ($selectedFile !== '') {
            $path = $this->resolveSafeLogPath($selectedFile);
            if ($path && is_file($path)) {
                $activeFileInfo = [
                    'name' => basename($path),
                    'size' => $this->formatBytes((int) filesize($path)),
                    'size_bytes' => (int) filesize($path),
                    'modified' => date('d M Y, H:i:s', filemtime($path)),
                ];
                $rawLines = $this->readLastLines($path, $maxLines);
                $entries = $this->parseLogLines($rawLines, $level, $search);
            }
        }

        $activeTab = 'logs';

        return view('pages.developer.logs', compact(
            'logFiles',
            'selectedFile',
            'activeFileInfo',
            'entries',
            'level',
            'search',
            'maxLines',
            'activeTab'
        ));
    }

    public function downloadLog(string $file)
    {
        $path = $this->resolveSafeLogPath($file);
        if (!$path || !is_file($path)) {
            abort(404, 'File log tidak ditemukan.');
        }

        ActivityLogger::log(
            'developer',
            'download_log',
            'Mengunduh file log: ' . basename($path),
            null,
            null,
            ['file' => basename($path), 'size' => $this->formatBytes((int) filesize($path))],
            'info',
            basename($path)
        );

        return response()->download($path, basename($path));
    }

    public function clearLog(Request $request, string $file)
    {
        $path = $this->resolveSafeLogPath($file);
        if (!$path || !is_file($path)) {
            Alert::error('Gagal', 'File log tidak ditemukan.');
            return redirect()->route('developer.logs');
        }

        $mode = $request->input('mode', 'truncate');
        $baseName = basename($path);
        $oldSize = $this->formatBytes((int) filesize($path));

        if ($mode === 'delete') {
            File::delete($path);
            $desc = "Menghapus file log {$baseName} ({$oldSize})";
            $msg = "File log {$baseName} berhasil dihapus.";
        } else {
            File::put($path, '');
            $desc = "Mengosongkan isi file log {$baseName} ({$oldSize})";
            $msg = "Isi file log {$baseName} berhasil dikosongkan.";
        }

        ActivityLogger::log(
            'developer',
            'clear_log',
            $desc,
            null,
            ['size' => $oldSize],
            ['mode' => $mode],
            'warning',
            $baseName
        );

        Alert::success('Berhasil', $msg);
        return redirect()->route('developer.logs');
    }

    /**
     * Inspeksi Database & Status Migrasi (Read-Only).
     */
    public function database()
    {
        $tables = [];
        $migrations = [];
        $dbError = null;
        $driver = DB::getDriverName();

        try {
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $dbName = DB::getDatabaseName();
                $rawTables = DB::select(
                    'SELECT TABLE_NAME AS name, ENGINE AS engine, TABLE_ROWS AS rows_est, DATA_LENGTH AS data_len, INDEX_LENGTH AS idx_len
                     FROM information_schema.TABLES
                     WHERE TABLE_SCHEMA = ?
                     ORDER BY TABLE_NAME ASC',
                    [$dbName]
                );

                foreach ($rawTables as $t) {
                    $tables[] = [
                        'name' => $t->name,
                        'engine' => $t->engine ?? '-',
                        'rows' => (int) ($t->rows_est ?? 0),
                        'size' => $this->formatBytes((int) (($t->data_len ?? 0) + ($t->idx_len ?? 0))),
                        'size_bytes' => (int) (($t->data_len ?? 0) + ($t->idx_len ?? 0)),
                    ];
                }
            } elseif ($driver === 'sqlite') {
                $rawTables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name ASC");
                foreach ($rawTables as $t) {
                    $count = 0;
                    try {
                        $count = DB::table($t->name)->count();
                    } catch (\Throwable $e) {
                    }
                    $tables[] = [
                        'name' => $t->name,
                        'engine' => 'SQLite',
                        'rows' => $count,
                        'size' => '-',
                        'size_bytes' => 0,
                    ];
                }
            }

            // Status Migrasi
            $migrationFiles = collect(File::glob(database_path('migrations/*.php')))
                ->map(fn ($p) => pathinfo($p, PATHINFO_FILENAME))
                ->sortDesc()
                ->values();

            $ranMap = [];
            if (DB::getSchemaBuilder()->hasTable('migrations')) {
                $ranRows = DB::table('migrations')->get(['migration', 'batch']);
                foreach ($ranRows as $row) {
                    $ranMap[$row->migration] = (int) $row->batch;
                }
            }

            foreach ($migrationFiles as $name) {
                $migrations[] = [
                    'name' => $name,
                    'status' => array_key_exists($name, $ranMap) ? 'Ran' : 'Pending',
                    'batch' => $ranMap[$name] ?? null,
                ];
            }
        } catch (\Throwable $e) {
            $dbError = $e->getMessage();
        }

        $totalDbBytes = array_sum(array_column($tables, 'size_bytes'));
        $totalDbSize = $totalDbBytes > 0 ? $this->formatBytes($totalDbBytes) : '-';
        $pendingCount = count(array_filter($migrations, fn ($m) => $m['status'] === 'Pending'));
        $activeTab = 'database';

        return view('pages.developer.database', compact(
            'tables',
            'migrations',
            'dbError',
            'driver',
            'totalDbSize',
            'pendingCount',
            'activeTab'
        ));
    }

    /**
     * Daftar seluruh route Laravel yang terdaftar (Read-Only, dapat difilter).
     */
    public function routes(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $methodFilter = strtoupper(trim((string) $request->query('method', 'ALL')));

        $routes = collect(Route::getRoutes())->map(function ($route) {
            $methods = array_values(array_diff($route->methods(), ['HEAD']));
            $middleware = $route->gatherMiddleware();
            return [
                'methods' => $methods,
                'uri' => '/' . ltrim($route->uri(), '/'),
                'name' => $route->getName() ?: '-',
                'action' => $route->getActionName(),
                'middleware' => implode(', ', array_map(fn ($m) => is_string($m) ? $m : 'Closure', $middleware)),
            ];
        })->filter(function ($r) use ($search, $methodFilter) {
            if ($methodFilter !== 'ALL' && !in_array($methodFilter, $r['methods'], true)) {
                return false;
            }
            if ($search !== '') {
                $haystack = strtolower($r['uri'] . ' ' . $r['name'] . ' ' . $r['action'] . ' ' . $r['middleware']);
                return str_contains($haystack, strtolower($search));
            }
            return true;
        })->sortBy('uri')->values();

        $activeTab = 'routes';

        return view('pages.developer.routes', compact('routes', 'search', 'methodFilter', 'activeTab'));
    }

    /**
     * Aktifkan / nonaktifkan Maintenance Mode dengan URL bypass otomatis.
     */
    public function toggleMaintenance(Request $request)
    {
        $isDown = app()->isDownForMaintenance();

        try {
            if ($isDown) {
                Artisan::call('up');
                ActivityLogger::log(
                    'developer',
                    'maintenance_up',
                    'Menonaktifkan Maintenance Mode (website kembali online)',
                    null,
                    ['maintenance' => true],
                    ['maintenance' => false],
                    'warning',
                    'Maintenance Mode'
                );
                Alert::success('Website Online', 'Maintenance Mode telah dinonaktifkan.');
            } else {
                $secret = Str::random(24);
                Artisan::call('down', [
                    '--secret' => $secret,
                    '--retry' => 60,
                ]);
                $bypassUrl = url('/' . $secret);

                ActivityLogger::log(
                    'developer',
                    'maintenance_down',
                    'Mengaktifkan Maintenance Mode',
                    null,
                    ['maintenance' => false],
                    ['maintenance' => true],
                    'critical',
                    'Maintenance Mode'
                );

                return redirect()->to($bypassUrl)->with('maintenance_bypass_url', $bypassUrl);
            }
        } catch (\Throwable $e) {
            Alert::error('Gagal', Str::limit($e->getMessage(), 200));
        }

        return redirect()->route('developer.index');
    }

    /**
     * Impersonate user lain untuk keperluan debugging UI/role.
     */
    public function impersonate(Request $request, $id)
    {
        $developer = Auth::user();
        if (!$developer || !$developer->isDeveloper()) {
            abort(403, 'Hanya Developer yang dapat menggunakan fitur Login Sebagai.');
        }

        $target = User::findOrFail($id);

        if ($target->id === $developer->id) {
            Alert::info('Info', 'Anda sudah login dengan akun ini.');
            return redirect()->back();
        }

        $request->session()->put('impersonator_id', $developer->id);
        $request->session()->put('impersonator_name', $developer->nama);

        ActivityLogger::log(
            'developer',
            'impersonate_start',
            "Developer {$developer->nama} mulai login sebagai {$target->nama} ({$target->role})",
            $target,
            null,
            ['target_user_id' => $target->id, 'target_role' => $target->role],
            'warning',
            "Impersonate {$target->nama}",
            $developer
        );

        Auth::login($target);
        $request->session()->save();

        $redirect = match (strtolower(trim((string) $target->role))) {
            'produksi', 'pengrajin' => route('daftar-spk'),
            'stockist', 'magang' => route('listBarang'),
            'auditor' => route('activity-logs.index'),
            default => url('/'),
        };

        $statusNote = $target->status !== 'Aktif' ? ' [Status: ' . $target->status . ']' : '';
        Alert::info('Mode Impersonate Aktif', 'Anda sedang melihat sistem sebagai ' . $target->nama . ' (' . $target->role . ')' . $statusNote . '.');
        return redirect()->to($redirect);
    }

    /**
     * Keluar dari mode impersonate dan kembali ke akun Developer asli.
     */
    public function leaveImpersonate(Request $request)
    {
        $impersonatorId = $request->session()->get('impersonator_id');
        if (!$impersonatorId) {
            return redirect('/');
        }

        $developer = User::find($impersonatorId);
        $currentTarget = Auth::user();

        if (!$developer || !$developer->isDeveloper()) {
            $request->session()->forget(['impersonator_id', 'impersonator_name']);
            Alert::error('Gagal', 'Akun Developer asal tidak valid.');
            return redirect('/');
        }

        Auth::login($developer);
        $request->session()->forget(['impersonator_id', 'impersonator_name']);
        $request->session()->save();

        ActivityLogger::log(
            'developer',
            'impersonate_stop',
            "Developer {$developer->nama} selesai impersonate" . ($currentTarget ? " dari {$currentTarget->nama} ({$currentTarget->role})" : ''),
            $currentTarget,
            null,
            ['returned_to' => $developer->id],
            'info',
            'Kembali ke Developer',
            $developer
        );

        Alert::success('Kembali ke Akun Developer', 'Sesi impersonate telah berakhir.');
        return redirect()->route('developer.index');
    }

    /**
     * Daftar file log aman di storage/logs.
     *
     * @return array<int, array<string, mixed>>
     */
    private function listLogFiles(): array
    {
        $logDir = storage_path('logs');
        if (!is_dir($logDir)) {
            return [];
        }

        $files = File::glob($logDir . DIRECTORY_SEPARATOR . '*.log');
        $result = [];
        foreach ($files as $file) {
            $size = (int) @filesize($file);
            $mtime = (int) @filemtime($file);
            $result[] = [
                'name' => basename($file),
                'size_bytes' => $size,
                'size' => $this->formatBytes($size),
                'modified_ts' => $mtime,
                'modified' => $mtime ? date('d M Y, H:i', $mtime) : '-',
            ];
        }

        usort($result, fn ($a, $b) => $b['modified_ts'] <=> $a['modified_ts']);
        return $result;
    }

    private function resolveSafeLogPath(string $fileName): ?string
    {
        $clean = basename($fileName);
        if (!str_ends_with(strtolower($clean), '.log')) {
            return null;
        }

        $logDir = realpath(storage_path('logs'));
        $fullPath = realpath(storage_path('logs/' . $clean));

        if (!$logDir || !$fullPath) {
            return null;
        }

        if (!str_starts_with($fullPath, $logDir . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $fullPath;
    }

    /**
     * Baca N baris terakhir file log secara efisien (maks baca 1 MB dari akhir file).
     *
     * @return array<int, string>
     */
    private function readLastLines(string $path, int $maxLines = 250): array
    {
        $size = filesize($path);
        if ($size === 0) {
            return [];
        }

        $readBytes = min($size, 1024 * 1024); // maksimal 1 MB terakhir
        $handle = fopen($path, 'rb');
        if (!$handle) {
            return [];
        }

        fseek($handle, -$readBytes, SEEK_END);
        $content = fread($handle, $readBytes);
        fclose($handle);

        $lines = preg_split('/\r\n|\r|\n/', (string) $content);
        if (!$lines) {
            return [];
        }

        if ($size > $readBytes) {
            array_shift($lines);
        }

        // Gabungkan baris stack trace ke entry log utamanya
        $grouped = [];
        $current = '';
        foreach ($lines as $line) {
            if (preg_match('/^\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\]/', $line)) {
                if ($current !== '') {
                    $grouped[] = $current;
                }
                $current = $line;
            } elseif ($current !== '') {
                $current .= "\n" . $line;
            } elseif (trim($line) !== '') {
                $grouped[] = $line;
            }
        }
        if ($current !== '') {
            $grouped[] = $current;
        }

        return array_slice(array_reverse($grouped), 0, $maxLines);
    }

    /**
     * @param array<int, string> $rawEntries
     * @return array<int, array<string, string>>
     */
    private function parseLogLines(array $rawEntries, string $levelFilter, string $search): array
    {
        $parsed = [];
        foreach ($rawEntries as $entry) {
            $timestamp = '-';
            $env = '-';
            $lvl = 'INFO';
            $message = $entry;

            if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]\s+([^\.]+)\.([A-Z]+):\s*(.*)$/s', $entry, $m)) {
                $timestamp = $m[1];
                $env = $m[2];
                $lvl = strtoupper($m[3]);
                $message = $m[4];
            }

            if ($levelFilter !== 'ALL' && $lvl !== $levelFilter) {
                continue;
            }

            if ($search !== '' && stripos($entry, $search) === false) {
                continue;
            }

            $parsed[] = [
                'timestamp' => $timestamp,
                'env' => $env,
                'level' => $lvl,
                'message' => Str::limit(trim(strtok($message, "\n")), 280),
                'full' => $message,
            ];
        }

        return $parsed;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = (int) min(floor(log($bytes, 1024)), count($units) - 1);
        return round($bytes / (1024 ** $power), 2) . ' ' . $units[$power];
    }
}
