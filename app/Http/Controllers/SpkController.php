<?php

namespace App\Http\Controllers;

use App\Events\SPKCreatedProcessed;
use App\Models\Barang;
use App\Models\Material;
use App\Models\Penjualan;
use App\Models\Spk;
use App\Models\User;
use App\Notifications\NewSPK;
use Carbon\Carbon;
use DateTimeZone;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class SpkController extends Controller
{
    /**
     * Terapkan pembatasan daftar SPK sesuai hak akses role.
     * - Owner/Developer/Admin/Magang: seluruh SPK Produksi & Pengrajin
     * - Produksi: hanya SPK jenis Produksi
     * - Pengrajin: hanya SPK jenis Pengrajin yang ditugaskan kepada dirinya sendiri
     */
    private function applyVisibilityScope($query, ?User $user)
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        $role = $user->normalizedRole();
        if ($role === 'produksi') {
            return $query->where('jenis_spk', 'Produksi');
        }
        if ($role === 'pengrajin') {
            return $query->where('jenis_spk', 'Pengrajin')
                ->where(function ($q) use ($user) {
                    $q->whereNull('assigned_user_id')
                      ->orWhere('assigned_user_id', $user->id);
                });
        }

        return $query;
    }

    /**
     * Cek apakah user boleh melihat/membuka SPK tertentu.
     */
    private function canViewSpk(Spk $spk, ?User $user): bool
    {
        if (!$user) {
            return false;
        }
        $role = $user->normalizedRole();
        if (in_array($role, ['developer', 'pemilik', 'admin', 'admintkb', 'magang'], true)) {
            return true;
        }
        if ($role === 'produksi') {
            return strtolower(trim((string) $spk->jenis_spk)) === 'produksi';
        }
        if ($role === 'pengrajin') {
            return strtolower(trim((string) $spk->jenis_spk)) === 'pengrajin'
                && (empty($spk->assigned_user_id) || (int) $spk->assigned_user_id === (int) $user->id);
        }

        return false;
    }

    /**
     * Cek apakah user boleh memproses/mengubah status kerja SPK tertentu.
     */
    private function canWorkOnSpk(Spk $spk, ?User $user): bool
    {
        if (!$user) {
            return false;
        }
        $role = $user->normalizedRole();
        if (in_array($role, ['developer', 'pemilik', 'admin', 'admintkb'], true)) {
            return true;
        }
        if ($role === 'produksi') {
            return strtolower(trim((string) $spk->jenis_spk)) === 'produksi';
        }
        if ($role === 'pengrajin') {
            return strtolower(trim((string) $spk->jenis_spk)) === 'pengrajin'
                && (empty($spk->assigned_user_id) || (int) $spk->assigned_user_id === (int) $user->id);
        }

        return false;
    }

    /**
     * Format durasi selisih waktu ke teks Indonesia.
     */
    private function formatDuration(Carbon $start, Carbon $end, string $prefix = 'Selesai '): string
    {
        $diff = $start->diff($end);
        $parts = [];
        if ($diff->days > 0) {
            $parts[] = $diff->days . ' Hari';
        }
        if ($diff->h > 0 || !empty($parts)) {
            $parts[] = $diff->h . ' Jam';
        }
        $parts[] = $diff->i . ' Menit';

        return trim($prefix . implode(', ', $parts));
    }

    /**
     * Normalisasi status kerja lama (Proses Design / Proses Produksi) ke 3 tahap baru.
     */
    private function normalizeStatusKerja(?string $status): string
    {
        $s = trim((string) $status);
        if (in_array($s, ['Proses Design', 'Proses Produksi', 'Diproses'], true)) {
            return 'Diproses';
        }
        if ($s === 'Selesai') {
            return 'Selesai';
        }
        return 'Belum Diproses';
    }

    /**
     * Format nomor WhatsApp Admin dari config services.fonnte.admin_wa.
     */
    public static function getAdminWaNumber(): string
    {
        $adminWaRaw = (string) config('services.fonnte.admin_wa', '628115239999');
        $adminWa = preg_replace('/\D/', '', $adminWaRaw);
        if (str_starts_with($adminWa, '0')) {
            $adminWa = '62' . substr($adminWa, 1);
        }
        return $adminWa !== '' ? $adminWa : '628115239999';
    }

    /**
     * Bangun link wa.me untuk mengabari Admin bahwa SPK sudah selesai.
     */
    public static function buildAdminWaUrl(Spk $spk, ?User $actor = null): string
    {
        $adminWa = self::getAdminWaNumber();
        $jenisLabel = $spk->jenis_spk_label;
        $linkDetail = url('/lihat-spk/' . $spk->id);
        $actorText = $actor ? "{$actor->nama} ({$actor->role})" : 'Tim Produksi';
        $customerLine = (!$spk->is_owner || (!empty($spk->customer) && $spk->customer !== '-'))
            ? "Pelanggan: {$spk->customer}\n"
            : '';

        $message = "Halo Admin, {$jenisLabel} #{$spk->nomor_tampil} telah SELESAI dikerjakan.\n"
            . $customerLine
            . "Pekerjaan: {$spk->pekerjaan}\n"
            . "Jumlah: {$spk->jumlah} {$spk->satuan}\n"
            . "Diselesaikan oleh: {$actorText}\n"
            . "Lihat detail: {$linkDetail}";

        return 'https://wa.me/' . $adminWa . '?text=' . rawurlencode($message);
    }

    /**
     * Bangun link wa.me untuk tombol Share SPK sesuai jenis SPK:
     * - SPK Produksi  -> +62 822-1387-3270 (6282213873270)
     * - SPK Pengrajin -> +62 817-0769-999  (628170769999)
     * - SPK Owner     -> +62 817-0769-999  (628170769999)
     */
    public static function buildShareSpkWaUrl(Spk $spk, ?string $statusNorm = null): string
    {
        $jenis = strtolower(trim((string) ($spk->jenis_spk ?: 'Produksi')));
        $targetPhone = in_array($jenis, ['pengrajin', 'owner'], true)
            ? '628170769999'
            : '6282213873270';

        $jenisLabel = $spk->jenis_spk_label;
        $statusText = $statusNorm ?: ($spk->status_kerja ?: 'Belum Diproses');
        $targetText = !empty($spk->target_selesai)
            ? Carbon::parse($spk->target_selesai)->format('d/m/Y H:i') . ' WIB'
            : '-';
        $linkDetail = url('/lihat-spk/' . $spk->id);

        $lines = [
            "Halo, berikut update progress *{$jenisLabel} #{$spk->nomor_tampil}*:",
            "• Jenis SPK: {$jenisLabel}",
        ];
        if (!$spk->is_owner || (!empty($spk->customer) && trim((string) $spk->customer) !== '-')) {
            $lines[] = "• Pelanggan: {$spk->customer}";
        }
        $lines[] = "• Pekerjaan: {$spk->pekerjaan}";
        $lines[] = "• Target Selesai: {$targetText}";
        $lines[] = "• Status Kerja: {$statusText}";
        if (!empty($spk->timeline)) {
            $lines[] = "• Timeline: {$spk->timeline}";
        }
        $lines[] = "• Link SPK: {$linkDetail}";

        return 'https://wa.me/' . $targetPhone . '?text=' . rawurlencode(implode("\n", $lines));
    }

    /**
     * Kirim notifikasi WhatsApp otomatis ke Admin saat SPK selesai.
     * - Jika FONNTE_TOKEN dikonfigurasi di .env -> kirim via API Fonnte secara senyap (background).
     * - Selalu kembalikan URL wa.me agar browser bisa langsung membuka pesan WA jika token belum diisi.
     */
    private function notifyAdminSpkFinished(Spk $spk, User $actor): array
    {
        $adminWa = self::getAdminWaNumber();
        $jenisLabel = $spk->jenis_spk_label;
        $linkDetail = url('/lihat-spk/' . $spk->id);
        $customerLine = (!$spk->is_owner || (!empty($spk->customer) && $spk->customer !== '-'))
            ? "Pelanggan: {$spk->customer}\n"
            : '';
        $message = "Halo Admin, {$jenisLabel} #{$spk->nomor_tampil} telah SELESAI dikerjakan.\n"
            . $customerLine
            . "Pekerjaan: {$spk->pekerjaan}\n"
            . "Jumlah: {$spk->jumlah} {$spk->satuan}\n"
            . "Diselesaikan oleh: {$actor->nama} ({$actor->role})\n"
            . "Lihat detail: {$linkDetail}";

        $waUrl = 'https://wa.me/' . $adminWa . '?text=' . rawurlencode($message);
        $sentViaApi = false;

        $fonnteToken = trim((string) config('services.fonnte.token', ''));
        if ($fonnteToken !== '') {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $fonnteToken,
                ])->timeout(10)->asForm()->post('https://api.fonnte.com/send', [
                    'target' => $adminWa,
                    'message' => $message,
                ]);
                $sentViaApi = $response->successful();
                if (!$sentViaApi) {
                    \Log::warning('Fonnte WA API returned non-2xx: ' . $response->status() . ' ' . $response->body());
                }
            } catch (\Throwable $e) {
                \Log::error('Fonnte WA API error: ' . $e->getMessage());
            }
        }

        return [
            'wa_url' => $waUrl,
            'sent_via_api' => $sentViaApi,
            'message' => $message,
        ];
    }

    public function indexSPK(Request $request)
    {
        Carbon::setLocale('id');
        $user = Auth::user();

        if ($request->query('ajax') === '1') {
            return $this->indexSpkDataTables($request, $user);
        }

        $dataPerMinggu = $this->spkChartPerWeek($user);
        $dataPerbulan = $this->spkChartPerMonth($user);

        $noInvMonth = $dataPerbulan['noInv'];
        $tlDesgnMonth = $dataPerbulan['tlDesign'];
        $tlProdMonth = $dataPerbulan['tlProd'];
        $tlMonth = $dataPerbulan['timeline'];

        $noInvWeek = $dataPerMinggu['noInv'];
        $tlDesgnWeek = $dataPerMinggu['tlDesign'];
        $tlProdWeek = $dataPerMinggu['tlProd'];
        $tlWeek = $dataPerMinggu['timeline'];

        // 1 ultra-fast SQL aggregate query for all KPI & tab counters (0 row models transferred!)
        $aggQuery = Spk::query();
        $this->applyVisibilityScope($aggQuery, $user);
        $stats = $aggQuery->selectRaw("
            COUNT(*) AS total_all,
            SUM(CASE WHEN LOWER(TRIM(COALESCE(NULLIF(jenis_spk, ''), 'Produksi'))) = 'pengrajin' THEN 1 ELSE 0 END) AS total_pengrajin,
            SUM(CASE WHEN LOWER(TRIM(COALESCE(NULLIF(jenis_spk, ''), 'Produksi'))) = 'owner' THEN 1 ELSE 0 END) AS total_owner,
            SUM(CASE WHEN status_kerja IS NULL OR status_kerja != 'Selesai' THEN 1 ELSE 0 END) AS belum_selesai,
            SUM(CASE WHEN status_kerja = 'Selesai' THEN 1 ELSE 0 END) AS selesai_count,
            SUM(CASE WHEN status_kerja IN ('Diproses', 'Proses Design', 'Proses Produksi') THEN 1 ELSE 0 END) AS diproses_count
        ")->first();

        $countSpkAll = (int) ($stats->total_all ?? 0);
        $countSpkPengrajin = (int) ($stats->total_pengrajin ?? 0);
        $countSpkOwner = (int) ($stats->total_owner ?? 0);
        $countSpkProduksi = max(0, $countSpkAll - $countSpkPengrajin - $countSpkOwner);
        $belum_selesai = (int) ($stats->belum_selesai ?? 0);
        $selesai_count = (int) ($stats->selesai_count ?? 0);
        $diproses_count = (int) ($stats->diproses_count ?? 0);
        $belum_proses = max(0, $countSpkAll - $selesai_count - $diproses_count);

        return view('pages.SPK.daftar-spk', compact(
            'countSpkAll',
            'countSpkProduksi',
            'countSpkPengrajin',
            'countSpkOwner',
            'belum_selesai',
            'belum_proses',
            'diproses_count',
            'selesai_count',
            'noInvMonth',
            'tlDesgnMonth',
            'tlProdMonth',
            'tlMonth',
            'noInvWeek',
            'tlDesgnWeek',
            'tlProdWeek',
            'tlWeek'
        ));
    }

    /**
     * Endpoint AJAX Server-Side DataTables untuk Daftar SPK (hanya mengirim 10-100 baris per request).
     */
    private function indexSpkDataTables(Request $request, ?User $user)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1) {
            $length = 10;
        } elseif ($length > 100) {
            $length = 100;
        }

        $jenisFilter = trim((string) $request->input('jenis', ''));
        $searchValue = trim((string) $request->input('search.value', ''));

        $baseQuery = Spk::query();
        $this->applyVisibilityScope($baseQuery, $user);

        if ($jenisFilter !== '') {
            $jfLower = strtolower($jenisFilter);
            if ($jfLower === 'produksi') {
                $baseQuery->where(function ($q) {
                    $q->where('jenis_spk', 'Produksi')
                      ->orWhereNull('jenis_spk')
                      ->orWhere('jenis_spk', '');
                });
            } elseif ($jfLower === 'pengrajin') {
                $baseQuery->where('jenis_spk', 'Pengrajin');
            } elseif ($jfLower === 'owner') {
                $baseQuery->where('jenis_spk', 'Owner');
            }
        }

        $recordsTotal = (clone $baseQuery)->count();

        if ($searchValue !== '') {
            $like = '%' . $searchValue . '%';
            $cleanId = ltrim($searchValue, '#');
            $baseQuery->where(function ($q) use ($like, $cleanId) {
                $q->where('pekerjaan', 'like', $like)
                  ->orWhere('customer', 'like', $like)
                  ->orWhere('jenis_bahan', 'like', $like)
                  ->orWhere('jenis_spk', 'like', $like)
                  ->orWhere('status_kerja', 'like', $like)
                  ->orWhereHas('assignedUser', function ($uq) use ($like) {
                      $uq->where('nama', 'like', $like);
                  });
                if ($cleanId !== '' && ctype_digit($cleanId)) {
                    $q->orWhere('id', (int) $cleanId);
                }
            });
        }

        $recordsFiltered = $searchValue === '' ? $recordsTotal : (clone $baseQuery)->count();

        $rows = $baseQuery->select([
                'id',
                'jenis_spk',
                'assigned_user_id',
                'pekerjaan',
                'tgl_mulai',
                'target_selesai',
                'customer',
                'jumlah',
                'satuan',
                'jenis_bahan',
                'express',
                'timeline',
                'status_kerja',
                'created_at',
            ])
            ->with('assignedUser:id,nama')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->skip($start)
            ->take($length)
            ->get();

        // Hitung nomor urut Pengrajin hanya bila ada baris Pengrajin di halaman ini
        $hasPengrajin = $rows->contains(fn ($r) => $r->is_pengrajin);
        if ($hasPengrajin) {
            $pengrajinSeqMap = Spk::where('jenis_spk', 'Pengrajin')
                ->orderBy('id', 'asc')
                ->pluck('id')
                ->flip();
            foreach ($rows as $sRow) {
                if ($sRow->is_pengrajin && $pengrajinSeqMap->has($sRow->id)) {
                    $sRow->setAttribute('display_nomor', sprintf('%04d', $pengrajinSeqMap->get($sRow->id) + 1));
                }
            }
        }

        $tglSekarang = Carbon::now('Asia/Jakarta');
        $authRole = $user ? strtolower(trim((string) $user->role)) : '';
        $authId = $user ? (int) $user->id : 0;
        $canManageSpk = $user && $user->hasRole('Admin', 'AdminTKB', 'Pemilik', 'Developer');
        $isAdminActor = $user && $user->isAdmin();
        $baseUrl = rtrim(url('/'), '/');

        $data = [];
        foreach ($rows as $idx => $surat) {
            $statusNorm = $this->normalizeStatusKerja($surat->status_kerja);
            $timelineText = $surat->timeline;
            $color = 'green';

            if ($statusNorm !== 'Selesai') {
                $target = !empty($surat->target_selesai) ? Carbon::parse($surat->target_selesai) : null;
                if (!$target) {
                    $timelineText = '-';
                    $color = 'default';
                } else {
                    $diff = $tglSekarang->diff($target);
                    $parts = [];
                    if ($diff->days > 0) $parts[] = $diff->days . ' hari';
                    if ($diff->h >= 0) $parts[] = $diff->h . ' jam';
                    if ($diff->i > 0) $parts[] = $diff->i . ' menit';
                    $joined = trim(implode(' ', $parts));
                    if ($tglSekarang > $target) {
                        $timelineText = 'Lewat ' . $joined;
                        $color = 'red';
                    } elseif ($diff->days < 1 && $diff->h <= 1) {
                        $timelineText = $joined;
                        $color = 'red';
                    } else {
                        $timelineText = $joined;
                        $color = $statusNorm === 'Diproses' ? 'purple' : 'default';
                    }
                }
            }

            $isLate = ($color === 'red' && $statusNorm !== 'Selesai');
            $isExpress = ($surat->express === 'Y' && $statusNorm !== 'Selesai');
            $rowClass = $isLate ? 'row-accent-danger' : ($isExpress ? 'row-accent-warning' : '');
            $tglMulaiTs = $surat->tgl_mulai ? strtotime((string) $surat->tgl_mulai) : false;
            $tglTargetTs = $surat->target_selesai ? strtotime((string) $surat->target_selesai) : false;
            $jenisSpk = $surat->jenis_spk ?: 'Produksi';
            $nomorTampil = e($surat->nomor_tampil);
            $id = (int) $surat->id;

            $canProcessThis = $user && (
                $canManageSpk
                || ($authRole === 'produksi' && $jenisSpk === 'Produksi')
                || ($authRole === 'pengrajin' && $jenisSpk === 'Pengrajin' && (empty($surat->assigned_user_id) || (int) $surat->assigned_user_id === $authId))
            );

            // Col 1: ID SPK
            $expressBadge = $surat->express === 'Y'
                ? '<span class="badge py-0.5 px-1.5 fs-10 fw-bold" style="background: rgba(234, 88, 12, 0.16); color: #EA580C; border: 1px solid rgba(234, 88, 12, 0.3); border-radius: 4px;">KILAT</span>'
                : '';
            $colId = '<div class="d-inline-flex align-items-center gap-1">'
                . '<span class="badge-invoice-no"><i class="ri-file-list-2-line text-muted" aria-hidden="true"></i><span>#' . $nomorTampil . '</span></span>'
                . $expressBadge
                . '</div>';

            // Col 2: Jenis SPK
            if ($jenisSpk === 'Pengrajin') {
                $assignedHtml = '';
                if ($surat->assignedUser) {
                    $aName = e($surat->assignedUser->nama);
                    $assignedHtml = '<div class="fs-11 text-muted mt-1 text-truncate" style="max-width: 130px; margin: 0 auto;" title="' . $aName . '">' . $aName . '</div>';
                }
                $colJenis = '<span class="badge-stage-design"><i class="ri-hammer-line fs-12" aria-hidden="true"></i><span>Pengrajin</span></span>' . $assignedHtml;
            } elseif ($jenisSpk === 'Owner') {
                $colJenis = '<span class="badge-stage-owner"><i class="ri-user-star-line fs-12" aria-hidden="true"></i><span>Owner</span></span>';
            } else {
                $colJenis = '<span class="badge-stage-production"><i class="ri-settings-3-line fs-12" aria-hidden="true"></i><span>Produksi</span></span>';
            }

            // Col 3: Tanggal SPK
            $colTgl = $tglMulaiTs
                ? '<div class="fw-semibold" style="font-size: 12px; color: var(--ibk-text); line-height: 1.2;">' . date('d/m/Y', $tglMulaiTs) . '</div><small class="text-muted" style="font-size: 11px;">' . date('H:i', $tglMulaiTs) . ' WIB</small>'
                : '<span class="text-muted">-</span>';

            // Col 4: Pekerjaan
            $pekEsc = e($surat->pekerjaan);
            $colPek = '<div class="spk-pekerjaan-clamp" title="' . $pekEsc . '">' . $pekEsc . '</div>';

            // Col 5: Pelanggan
            if ($jenisSpk === 'Owner' && (empty($surat->customer) || trim((string) $surat->customer) === '-')) {
                $colCust = '<span class="text-muted">-</span>';
            } else {
                $custEsc = e($surat->customer);
                $colCust = '<div class="fw-bold text-truncate" style="max-width: 125px; margin: 0 auto; color: var(--ibk-text); font-size: 12.5px;" title="' . $custEsc . '"><i class="ri-user-3-line text-muted fs-12 me-1" aria-hidden="true"></i>' . $custEsc . '</div>';
            }

            // Col 6: Jenis Bahan
            $bahanText = $surat->jenis_bahan ?: '-';
            $bahanEsc = e($bahanText);
            $colBahan = '<div class="text-muted text-truncate" style="max-width: 120px; font-size: 12.5px;" title="' . $bahanEsc . '">' . $bahanEsc . '</div>';

            // Col 7: Target Selesai
            $colTarget = $tglTargetTs
                ? '<div class="fw-semibold" style="font-size: 12px; color: var(--ibk-text); line-height: 1.2;">' . date('d/m/Y', $tglTargetTs) . '</div><small class="text-muted" style="font-size: 11px;">' . date('H:i', $tglTargetTs) . ' WIB</small>'
                : '<span class="text-muted">-</span>';

            // Col 8: Timeline
            $tlTitle = $isLate ? 'Melewati batas target penyelesaian' : 'Status waktu pengerjaan';
            $tlBadge = $isLate
                ? '<span class="badge-timeline-overdue"><i class="ri-alarm-warning-fill" aria-hidden="true"></i>' . e($timelineText) . '</span>'
                : '<span class="badge-timeline-ontime"><i class="ri-check-line" aria-hidden="true"></i>' . e($timelineText ?: 'Tepat waktu') . '</span>';
            $colTl = '<div class="d-flex align-items-center justify-content-center" style="height: 36px;" title="' . $tlTitle . '">' . $tlBadge . '</div>';

            // Col 9: Status Kerja
            $rowWaUrl = ($canProcessThis && !$isAdminActor && $statusNorm === 'Selesai')
                ? self::buildAdminWaUrl($surat, $user)
                : null;
            $rowWaEsc = $rowWaUrl ? e($rowWaUrl) : '';

            if ($canProcessThis && $isAdminActor) {
                if ($statusNorm === 'Selesai') {
                    $btnInner = '<span class="badge-status-selesai"><i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i><span>Selesai</span><i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i></span>';
                    $menuInner = '<li><a class="dropdown-item" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Belum%20Diproses"><i class="ri-time-line fs-15 text-secondary" aria-hidden="true"></i><span>Ubah ke Belum Selesai</span></a></li>';
                } else {
                    $btnInner = '<span class="badge-stage-pending"><i class="ri-time-line fs-13" aria-hidden="true"></i><span>Belum Selesai</span><i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i></span>';
                    $menuInner = '<li><a class="dropdown-item text-success" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Selesai"><i class="ri-checkbox-circle-line fs-15 text-success" aria-hidden="true"></i><span>Tandai Selesai</span></a></li>';
                }
                $colStatus = '<div class="dropdown d-inline-block"><button class="btn btn-badge-action dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-popper-config=\'{"strategy":"fixed"}\' aria-expanded="false" aria-label="Ubah Status Kerja SPK #' . $id . '">' . $btnInner . '</button><ul class="dropdown-menu dropdown-menu-end">' . $menuInner . '</ul></div>';
            } elseif ($canProcessThis) {
                if ($statusNorm === 'Selesai') {
                    $btnInner = '<span class="badge-status-selesai"><i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i><span>Selesai</span><i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i></span>';
                    $menuInner = '<li><a class="dropdown-item" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Diproses"><i class="ri-play-circle-line fs-15 text-warning" aria-hidden="true"></i><span>Ubah ke Diproses</span></a></li>'
                        . '<li><a class="dropdown-item" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Belum%20Diproses"><i class="ri-time-line fs-15 text-secondary" aria-hidden="true"></i><span>Ubah ke Belum Diproses</span></a></li>'
                        . ($rowWaEsc ? '<li class="dropdown-divider"></li><li><a class="dropdown-item text-success" href="' . $rowWaEsc . '" target="_blank" rel="noopener"><i class="ri-whatsapp-line fs-15 text-success" aria-hidden="true"></i><span>Kabari Admin via WA</span></a></li>' : '');
                } elseif ($statusNorm === 'Diproses') {
                    $btnInner = '<span class="badge-stage-production"><i class="ri-loader-4-line fs-13" aria-hidden="true"></i><span>Diproses</span><i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i></span>';
                    $menuInner = '<li><a class="dropdown-item" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Belum%20Diproses"><i class="ri-time-line fs-15 text-secondary" aria-hidden="true"></i><span>Ubah ke Belum Diproses</span></a></li>'
                        . '<li><a class="dropdown-item text-success" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Selesai"><i class="ri-checkbox-circle-line fs-15 text-success" aria-hidden="true"></i><span>Tandai Selesai (Kirim WA)</span></a></li>';
                } else {
                    $btnInner = '<span class="badge-stage-pending"><i class="ri-time-line fs-13" aria-hidden="true"></i><span>Belum Diproses</span><i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i></span>';
                    $menuInner = '<li><a class="dropdown-item" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Diproses"><i class="ri-play-circle-line fs-15 text-warning" aria-hidden="true"></i><span>Ubah ke Diproses</span></a></li>';
                }
                $waMini = ($statusNorm === 'Selesai' && $rowWaEsc)
                    ? '<a href="' . $rowWaEsc . '" target="_blank" rel="noopener" class="btn-wa-mini" title="Kabari Admin via WhatsApp" aria-label="Kabari Admin via WhatsApp untuk SPK #' . $id . '"><i class="ri-whatsapp-line" aria-hidden="true"></i></a>'
                    : '';
                $colStatus = '<div class="d-inline-flex align-items-center justify-content-center gap-1"><div class="dropdown d-inline-block"><button class="btn btn-badge-action dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-popper-config=\'{"strategy":"fixed"}\' aria-expanded="false" aria-label="Ubah Status Kerja SPK #' . $id . '">' . $btnInner . '</button><ul class="dropdown-menu dropdown-menu-end">' . $menuInner . '</ul></div>' . $waMini . '</div>';
            } else {
                if ($statusNorm === 'Selesai') {
                    $colStatus = '<span class="badge-status-selesai"><i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i><span>Selesai</span></span>';
                } elseif ($statusNorm === 'Diproses') {
                    $colStatus = '<span class="badge-stage-production"><i class="ri-loader-4-line fs-13" aria-hidden="true"></i><span>Diproses</span></span>';
                } else {
                    $colStatus = '<span class="badge-stage-pending"><i class="ri-time-line fs-13" aria-hidden="true"></i><span>Belum Diproses</span></span>';
                }
            }

            // Col 10: Aksi Dropdown
            $aksiItems = '<li><a class="dropdown-item item-orange" href="' . $baseUrl . '/lihat-spk/' . $id . '"><i class="ri-eye-line" aria-hidden="true"></i><span>Lihat SPK</span></a></li>';
            if ($canProcessThis) {
                $aksiItems .= '<li class="dropdown-divider"></li>';
                if ($isAdminActor) {
                    if ($statusNorm === 'Selesai') {
                        $aksiItems .= '<li><a class="dropdown-item item-muted" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Belum%20Diproses"><i class="ri-time-line" aria-hidden="true"></i><span>Belum Selesai</span></a></li>';
                    } else {
                        $aksiItems .= '<li><a class="dropdown-item item-green" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Selesai"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span>Tandai Selesai</span></a></li>';
                    }
                } else {
                    if ($statusNorm === 'Belum Diproses') {
                        $aksiItems .= '<li><a class="dropdown-item item-amber" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Diproses"><i class="ri-play-circle-line" aria-hidden="true"></i><span>Ubah ke Diproses</span></a></li>';
                    } elseif ($statusNorm === 'Diproses') {
                        $aksiItems .= '<li><a class="dropdown-item item-muted" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Belum%20Diproses"><i class="ri-time-line" aria-hidden="true"></i><span>Ubah ke Belum Diproses</span></a></li>';
                        $aksiItems .= '<li><a class="dropdown-item item-green" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Selesai"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span>Selesai &amp; Kirim WA</span></a></li>';
                    } else {
                        $aksiItems .= '<li><a class="dropdown-item item-amber" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Diproses"><i class="ri-play-circle-line" aria-hidden="true"></i><span>Ubah ke Diproses</span></a></li>';
                        $aksiItems .= '<li><a class="dropdown-item item-muted" href="' . $baseUrl . '/ubah-proses-spk/' . $id . '?status=Belum%20Diproses"><i class="ri-time-line" aria-hidden="true"></i><span>Ubah ke Belum Diproses</span></a></li>';
                        if ($rowWaEsc) {
                            $aksiItems .= '<li><a class="dropdown-item item-green" href="' . $rowWaEsc . '" target="_blank" rel="noopener"><i class="ri-whatsapp-line" aria-hidden="true"></i><span>Kabari Admin (WA)</span></a></li>';
                        }
                    }
                }
            }
            if ($canManageSpk) {
                $aksiItems .= '<li class="dropdown-divider"></li>'
                    . '<li><a class="dropdown-item item-blue" href="' . $baseUrl . '/edit-spk/' . $id . '"><i class="ri-pencil-line" aria-hidden="true"></i><span>Edit SPK</span></a></li>'
                    . '<li><a class="dropdown-item item-amber" target="_blank" href="' . $baseUrl . '/cetak-spk/' . $id . '"><i class="ri-printer-line" aria-hidden="true"></i><span>Cetak SPK</span></a></li>';
            }
            $aksiItems .= '<li><button type="button" class="dropdown-item btn-share-spk"'
                . ' data-nomor="' . $nomorTampil . '"'
                . ' data-jenis="' . e($jenisSpk) . '"'
                . ' data-pelanggan="' . e($surat->customer) . '"'
                . ' data-pekerjaan="' . $pekEsc . '"'
                . ' data-target="' . e($tglTargetTs ? date('d/m/Y H:i', $tglTargetTs) . ' WIB' : '-') . '"'
                . ' data-status="' . e($statusNorm) . '"'
                . ' data-timeline="' . e($timelineText ?: '-') . '"'
                . ' data-url="' . $baseUrl . '/lihat-spk/' . $id . '">'
                . '<i class="ri-whatsapp-line fs-15 text-success" aria-hidden="true"></i><span>Share SPK</span></button></li>';
            if ($canManageSpk) {
                $aksiItems .= '<li class="dropdown-divider"></li>'
                    . '<li><button type="button" data-bs-toggle="modal" data-bs-target="#deleteModal" class="dropdown-item item-red hapus-btn" value="' . $id . '" data-url="' . $baseUrl . '/delete-spk/' . $id . '"><i class="ri-delete-bin-line" aria-hidden="true"></i><span>Hapus SPK</span></button></li>';
            }
            $colAksi = '<div class="dropdown tokabe-action-dropdown"><button class="btn btn-action-ghost" type="button" data-bs-toggle="dropdown" data-bs-popper-config=\'{"strategy":"fixed"}\' aria-expanded="false" aria-label="Menu Aksi SPK #' . $id . '"><i class="ri-more-2-fill fs-16" aria-hidden="true"></i></button><ul class="dropdown-menu dropdown-menu-end spk-action-menu">' . $aksiItems . '</ul></div>';

            $data[] = [
                'DT_RowClass' => $rowClass,
                'no' => (string) ($start + $idx + 1),
                'id_spk' => $colId,
                'jenis_spk' => $colJenis,
                'tgl_mulai' => $colTgl,
                'pekerjaan' => $colPek,
                'customer' => $colCust,
                'jenis_bahan' => $colBahan,
                'target_selesai' => $colTarget,
                'timeline' => $colTl,
                'status_kerja' => $colStatus,
                'aksi' => $colAksi,
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Ubah tahapan kerja SPK (3 tahap sederhana: Belum Diproses -> Diproses -> Selesai).
     * Mendukung query/input ?status=Diproses atau ?status=Selesai agar dapat selesai dalam 1 kali tindakan.
     */
    public function prosesSPK(Request $request, $id)
    {
        Carbon::setLocale('id');
        $waktuNow = Carbon::now('Asia/Jakarta');
        $user = Auth::user();
        $spk = Spk::find($id);

        if (!$spk) {
            Alert::error('Gagal', 'SPK tidak ditemukan.');
            return redirect()->route('daftar-spk');
        }

        if (!$this->canWorkOnSpk($spk, $user)) {
            Alert::error('Akses Ditolak', 'Anda tidak memiliki hak untuk memproses SPK ini.');
            return redirect()->route('daftar-spk');
        }

        $current = $this->normalizeStatusKerja($spk->status_kerja);
        $requested = trim((string) $request->input('status', ''));

        if ($requested === 'Belum Diproses') {
            $next = 'Belum Diproses';
        } elseif ($requested === 'Diproses') {
            $next = 'Diproses';
        } elseif ($requested === 'Selesai') {
            $next = 'Selesai';
        } else {
            // Alur otomatis 1-klik berikutnya
            $next = match ($current) {
                'Belum Diproses' => 'Diproses',
                'Diproses' => 'Selesai',
                default => 'Selesai',
            };
        }

        $tanggalMulai = $spk->tgl_mulai ? Carbon::parse($spk->tgl_mulai) : $waktuNow;

        if ($next === 'Belum Diproses') {
            $spk->status_kerja = 'Belum Diproses';
            $spk->status_spk = 'Belum Selesai';
            $spk->timeline_design = null;
            $spk->timeline_produksi = null;
            $spk->timeline = 'On progress';
            $spk->save();
            Alert::success('Berhasil', 'Status SPK dikembalikan ke Belum Diproses.');
            return redirect()->back();
        }

        if ($next === 'Diproses') {
            $spk->status_kerja = 'Diproses';
            $spk->status_spk = 'Belum Selesai';
            $spk->timeline_produksi = $waktuNow->format('Y-m-d H:i:s');
            $spk->timeline = 'Diproses';
            $spk->save();
            Alert::success('Berhasil', 'SPK sedang dalam tahap Diproses.');
            return redirect()->back();
        }

        // Tahap Selesai (1 kali tindakan langsung tuntas + kirim notifikasi WA otomatis ke Admin)
        $spk->status_kerja = 'Selesai';
        $spk->status_spk = 'Selesai';

        if (!empty($spk->timeline_produksi) && preg_match('/^\d{4}-\d{2}-\d{2}/', (string) $spk->timeline_produksi)) {
            $tglProd = Carbon::parse($spk->timeline_produksi);
            $spk->timeline_produksi = $this->formatDuration($tglProd, $waktuNow, 'Diproses ');
        } else {
            $spk->timeline_produksi = $this->formatDuration($tanggalMulai, $waktuNow, 'Diproses ');
        }

        $spk->timeline = $this->formatDuration($tanggalMulai, $waktuNow, 'Selesai ');
        $spk->save();

        // Khusus Admin: langsung tandai Selesai tanpa mengirim/membuka laporan WA ke diri sendiri
        if ($user->isAdmin()) {
            Alert::success('SPK Selesai', 'Status SPK berhasil diubah menjadi Selesai.');
            return redirect()->back();
        }

        // Kirim notifikasi WhatsApp otomatis kepada Admin (untuk Produksi / Pengrajin / lainnya)
        $waResult = $this->notifyAdminSpkFinished($spk, $user);

        if ($waResult['sent_via_api']) {
            Alert::success('SPK Selesai', 'Status SPK berhasil diubah menjadi Selesai dan notifikasi WhatsApp otomatis telah dikirim ke Admin.');
        } else {
            Alert::success('SPK Selesai', 'Status SPK berhasil diubah menjadi Selesai. WhatsApp Admin akan terbuka otomatis untuk konfirmasi.');
            session()->flash('auto_wa_url', $waResult['wa_url']);
            session()->flash('auto_wa_label', 'SPK #' . $spk->nomor_tampil);
        }

        return redirect()->back();
    }

    /**
     * Tandai SPK langsung Selesai (kompatibilitas route /ubah-status-spk/{id}).
     */
    public function statusSPK($id)
    {
        $request = new Request(['status' => 'Selesai']);
        return $this->prosesSPK($request, $id);
    }

    public function addSPK()
    {
        $tanggal = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $today = $tanggal->format('d/m/Y');
        $customer = Penjualan::whereNotNull('customer')
            ->where('customer', '!=', '')
            ->distinct()
            ->orderBy('customer')
            ->pluck('customer');
        $pengrajinUsers = User::where('role', 'Pengrajin')
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('pages.SPK.tambah-spk', compact('today', 'customer', 'pengrajinUsers'));
    }

    /**
     * Sanitasi HTML sederhana untuk deskripsi rich text SPK Owner.
     */
    private function sanitizeRichText(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $clean = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
        $clean = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $clean);
        $clean = trim((string) $clean);
        if ($clean === '' || $clean === '<br>' || $clean === '<p><br></p>') {
            return null;
        }
        return $clean;
    }

    public function storeSPK(Request $request)
    {
        $canCreateOwnerSpk = Auth::check() && Auth::user()->hasRole('Pemilik', 'Developer');
        $allowedJenisSpk = $canCreateOwnerSpk ? 'Produksi,Pengrajin,Owner' : 'Produksi,Pengrajin';

        $request->validate([
            'jenis_spk' => 'required|in:' . $allowedJenisSpk,
            'assigned_user_id' => 'nullable|integer|exists:users,id',
            'pekerjaan' => 'required|string',
            'tgl_buat' => 'required',
            'customer' => 'nullable|required_unless:jenis_spk,Owner|string|min:2',
            'jumlah' => 'nullable|required_unless:jenis_spk,Owner',
            'satuan' => 'nullable|required_unless:jenis_spk,Owner|string',
            'express' => 'required|in:Y,N',
            'tgl_selesai' => 'required',
            'deskripsi' => 'nullable|string',
            'contoh_design' => 'nullable|file|mimes:jpeg,jpg,png,webp,svg,pdf,doc,docx,xls,xlsx|max:5120',
        ], [
            'jenis_spk.required' => 'Jenis SPK wajib dipilih.',
            'jenis_spk.in' => 'Jenis SPK harus Produksi, Pengrajin, atau Owner.',
            'customer.required_unless' => 'Nama pelanggan wajib diisi.',
            'contoh_design.mimes' => 'Format file harus berupa jpeg, jpg, png, webp, svg, pdf, doc, docx, xls, atau xlsx.',
            'contoh_design.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $jenisSpk = $request->input('jenis_spk', 'Produksi');
        $customerValue = $jenisSpk === 'Owner'
            ? '-'
            : trim((string) $request->input('customer', ''));
        $rawAssigned = $request->input('assigned_user_id');
        $assignedUserId = ($jenisSpk === 'Pengrajin' && !empty($rawAssigned)) ? (int) $rawAssigned : null;

        if ($jenisSpk === 'Pengrajin' && $assignedUserId) {
            $targetPengrajin = User::where('id', $assignedUserId)->where('role', 'Pengrajin')->first();
            if (!$targetPengrajin) {
                Alert::error('Gagal', 'Pengguna yang dipilih bukan akun dengan role Pengrajin.');
                return redirect()->back()->withInput();
            }
        }

        $now = Carbon::now()->setTimezone('Asia/Jakarta');
        $jam = $now->format('H');
        $menit = $now->format('i');

        $alamat_image = 'noImage.jpg';
        if ($request->hasFile('contoh_design')) {
            $contohDesign = $request->file('contoh_design');
            $imageName = uniqid() . '.' . $contohDesign->extension();
            $contohDesign->move(public_path('images/spk'), $imageName);
            $alamat_image = $imageName;
        }

        $waktu_buat = $request->tgl_buat . ' ' . $jam . ':' . $menit;

        $spk = Spk::create([
            'jenis_spk' => $jenisSpk,
            'assigned_user_id' => $assignedUserId,
            'pekerjaan' => $request->pekerjaan,
            'tgl_mulai' => Carbon::createFromFormat('d/m/Y H:i', $waktu_buat)->format('Y-m-d H:i'),
            'target_selesai' => Carbon::createFromFormat('d/m/Y H:i', $request->tgl_selesai)->format('Y-m-d H:i'),
            'nomor_invoice' => null,
            'customer' => $customerValue,
            'jumlah' => $jenisSpk === 'Owner' ? 1 : intval(str_replace(',', '', $request->jumlah)),
            'satuan' => $jenisSpk === 'Owner' ? 'Pcs' : $request->satuan,
            'jenis_bahan' => $jenisSpk === 'Owner' ? '-' : ($request->jenis_bahan ?? '-'),
            'ketebalan' => $jenisSpk === 'Owner' ? '-' : ($request->ketebalan ?? '-'),
            'ukuran' => $jenisSpk === 'Owner' ? '-' : ($request->ukuran ?? '-'),
            'lain' => $jenisSpk === 'Owner' ? '-' : ($request->lain ?? '-'),
            'deskripsi' => $jenisSpk === 'Owner' ? $this->sanitizeRichText($request->input('deskripsi')) : null,
            'express' => $request->express,
            'timeline' => 'On progress',
            'status_spk' => 'Belum Selesai',
            'status_kerja' => 'Belum Diproses',
            'gambar' => $alamat_image,
        ]);

        // Kirim notifikasi sesuai role penerima pekerjaan
        if ($jenisSpk === 'Pengrajin') {
            $targets = $assignedUserId
                ? User::where('id', $assignedUserId)->get()
                : User::where('role', 'Pengrajin')->where('status', 'Aktif')->get();
        } elseif ($jenisSpk === 'Owner') {
            $targets = User::where('role', 'Pemilik')->where('status', 'Aktif')->get();
        } else {
            $targets = User::where('role', 'Produksi')->where('status', 'Aktif')->get();
        }

        if ($targets->isNotEmpty()) {
            try {
                Notification::send($targets, new NewSPK($spk));
            } catch (\Throwable $e) {
                \Log::error('SPK DB Notification Error: ' . $e->getMessage());
            }

            try {
                $firebaseAuthToken = $this->getFirebaseAuthToken();
                $notifBody = $jenisSpk === 'Owner'
                    ? 'SPK #' . $spk->nomor_tampil . ' (' . $spk->pekerjaan . ') telah dibuat.'
                    : 'SPK #' . $spk->nomor_tampil . ' (' . $spk->pekerjaan . ') untuk ' . $spk->customer . ' telah dibuat.';
                foreach ($targets as $targetUser) {
                    if ($targetUser->device_token) {
                        $this->pushNotif(
                            $targetUser->device_token,
                            'SPK ' . $jenisSpk . ' Baru',
                            $notifBody,
                            Storage::url('images/ikhtiarberkah.png'),
                            url('/lihat-spk/' . $spk->id),
                            $firebaseAuthToken
                        );
                    }
                }
            } catch (\Throwable $e) {
                \Log::error('Firebase Notification Error: ' . $e->getMessage());
            }
        }

        Alert::success('Berhasil', 'SPK ' . $jenisSpk . ' berhasil ditambahkan.');
        return redirect('/daftar-spk');
    }

    public function storeDariInvoice(Request $request)
    {
        $canCreateOwnerSpk = Auth::check() && Auth::user()->hasRole('Pemilik', 'Developer');
        $allowedJenisSpk = $canCreateOwnerSpk ? 'Produksi,Pengrajin,Owner' : 'Produksi,Pengrajin';

        $request->validate([
            'invoice_id' => 'required',
            'jenis_spk' => 'required|in:' . $allowedJenisSpk,
            'express' => 'required',
        ]);

        $jenisSpk = $request->input('jenis_spk', 'Produksi');

        $penjualan = Penjualan::with(['penjualanBarang'])->findOrFail($request->invoice_id);

        $existingSpk = Spk::where('nomor_invoice', $penjualan->nomor_invoice)->first();
        if ($existingSpk) {
            Alert::error('Gagal', 'SPK untuk transaksi ini sudah dibuat sebelumnya.');
            return redirect()->back();
        }

        $pekerjaanRil = $penjualan->penjualanBarang->map(function ($item) {
            $barang = Barang::find($item->barang_id);
            $nama = $barang ? $barang->jenis_barang : 'Item Tidak Diketahui';
            return $item->deskripsi_item ? $nama . ' (' . $item->deskripsi_item . ')' : $nama;
        })->unique()->filter()->implode(', ');

        $bahanRil = $penjualan->penjualanBarang->map(function ($item) {
            if (!empty($item->material_id)) {
                $matIds = is_string($item->material_id) && is_array(json_decode($item->material_id, true))
                    ? json_decode($item->material_id, true)
                    : [$item->material_id];

                $namaMaterials = [];
                foreach ($matIds as $mId) {
                    if ($mId) {
                        $mat = Material::find($mId);
                        if ($mat) {
                            $namaMaterials[] = $mat->jenis_material;
                        }
                    }
                }
                return !empty($namaMaterials) ? implode(', ', $namaMaterials) : null;
            }
            return null;
        })->filter()->unique()->implode(', ');

        $ukuranRil = $penjualan->penjualanBarang->map(function ($item) {
            if (!empty($item->material_panjang) && !empty($item->material_lebar)) {
                $pArr = is_string($item->material_panjang) && is_array(json_decode($item->material_panjang, true)) ? json_decode($item->material_panjang, true) : [$item->material_panjang];
                $lArr = is_string($item->material_lebar) && is_array(json_decode($item->material_lebar, true)) ? json_decode($item->material_lebar, true) : [$item->material_lebar];
                $qArr = is_string($item->material_qty) && is_array(json_decode($item->material_qty, true)) ? json_decode($item->material_qty, true) : [$item->material_qty];
                $idArr = is_string($item->material_id) && is_array(json_decode($item->material_id, true)) ? json_decode($item->material_id, true) : [$item->material_id];

                $ukurans = [];
                foreach ($pArr as $idx => $p) {
                    $l = $lArr[$idx] ?? 0;
                    $q = $qArr[$idx] ?? 0;
                    $mId = $idArr[$idx] ?? null;

                    $satuanMaterial = '';
                    if ($mId) {
                        $mat = Material::find($mId);
                        $satuanMaterial = $mat ? ' ' . $mat->satuan : '';
                    }

                    if ($p && $l) {
                        $ukurans[] = $p . ' x ' . $l . ' (' . $q . $satuanMaterial . ')';
                    }
                }
                return !empty($ukurans) ? implode(' | ', $ukurans) : null;
            }
            return null;
        })->filter()->unique()->implode(' | ');

        if (empty($pekerjaanRil)) {
            $pekerjaanRil = 'Pekerjaan Pelanggan ' . $penjualan->customer;
        }
        if (empty($bahanRil)) {
            $bahanRil = '-';
        }
        if (empty($ukuranRil)) {
            $ukuranRil = '-';
        }

        $now = Carbon::now()->setTimezone('Asia/Jakarta');

        $spk = Spk::create([
            'jenis_spk' => $jenisSpk,
            'assigned_user_id' => null,
            'pekerjaan' => $pekerjaanRil,
            'tgl_mulai' => $now->format('Y-m-d H:i'),
            'target_selesai' => $now->copy()->addDays(3)->format('Y-m-d H:i'),
            'nomor_invoice' => $penjualan->nomor_invoice,
            'customer' => $penjualan->customer,
            'jumlah' => $penjualan->penjualanBarang->sum('qty') ?: 1,
            'satuan' => 'Pcs',
            'jenis_bahan' => $bahanRil,
            'ketebalan' => '-',
            'ukuran' => $ukuranRil,
            'lain' => $request->lainnya,
            'express' => $request->express,
            'timeline' => 'On progress',
            'status_spk' => 'Belum Selesai',
            'status_kerja' => 'Belum Diproses',
            'gambar' => 'noImage.jpg',
        ]);

        try {
            event(new SPKCreatedProcessed($penjualan->nomor_invoice));
        } catch (\Throwable $e) {
            \Log::warning('SPK Broadcast Error: ' . $e->getMessage());
        }

        // Kirim notifikasi hanya sesuai role penerima pekerjaan (Produksi, Pengrajin, atau Owner)
        if ($jenisSpk === 'Pengrajin') {
            $targets = User::where('role', 'Pengrajin')->where('status', 'Aktif')->get();
        } elseif ($jenisSpk === 'Owner') {
            $targets = User::where('role', 'Pemilik')->where('status', 'Aktif')->get();
        } else {
            $targets = User::where('role', 'Produksi')->where('status', 'Aktif')->get();
        }

        if ($targets->isNotEmpty()) {
            try {
                Notification::send($targets, new NewSPK($spk));
            } catch (\Throwable $e) {
                \Log::error('SPK DB Notification Error: ' . $e->getMessage());
            }

            try {
                $firebaseAuthToken = $this->getFirebaseAuthToken();
                foreach ($targets as $targetUser) {
                    if ($targetUser->device_token) {
                        $this->pushNotif(
                            $targetUser->device_token,
                            'SPK ' . $jenisSpk . ' Baru',
                            'SPK #' . $spk->nomor_tampil . ' (' . $spk->pekerjaan . ') telah dibuat.',
                            Storage::url('images/ikhtiarberkah.png'),
                            url('/lihat-spk/' . $spk->id),
                            $firebaseAuthToken
                        );
                    }
                }
            } catch (\Throwable $e) {
                \Log::error('Firebase Notification Error: ' . $e->getMessage());
            }
        }

        Alert::success('Berhasil', 'SPK ' . $jenisSpk . ' #' . $spk->nomor_tampil . ' berhasil dibuat!');
        return redirect()->back();
    }

    public function editSPK($id)
    {
        $spk = Spk::find($id);
        if (!$spk) {
            Alert::error('Gagal', 'Data SPK tidak ditemukan');
            return redirect()->route('daftar-spk');
        }
        $today = Carbon::parse($spk->tgl_mulai)->format('d/m/Y');
        $waktu = Carbon::parse($spk->tgl_mulai)->format('H:i');
        $tgl_selesai = Carbon::parse($spk->target_selesai)->format('d/m/Y H:i');
        $customer = Penjualan::whereNotNull('customer')
            ->where('customer', '!=', '')
            ->distinct()
            ->orderBy('customer')
            ->pluck('customer');
        $pengrajinUsers = User::where('role', 'Pengrajin')
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('pages.SPK.edit-spk', compact('spk', 'today', 'customer', 'tgl_selesai', 'waktu', 'pengrajinUsers'));
    }

    public function updateSPK(Request $request, $id)
    {
        $request->validate([
            'jenis_spk' => 'required|in:Produksi,Pengrajin,Owner',
            'assigned_user_id' => 'nullable|integer|exists:users,id',
            'pekerjaan' => 'required|string',
            'customer' => 'nullable|required_unless:jenis_spk,Owner|string|min:2',
            'jumlah' => 'nullable|required_unless:jenis_spk,Owner',
            'satuan' => 'nullable|required_unless:jenis_spk,Owner|string',
            'express' => 'required|in:Y,N',
            'tgl_selesai' => 'required',
            'deskripsi' => 'nullable|string',
            'contoh_design' => 'nullable|file|mimes:jpeg,jpg,png,webp,svg,pdf,doc,docx,xls,xlsx|max:5120',
        ], [
            'jenis_spk.required' => 'Jenis SPK wajib dipilih.',
            'jenis_spk.in' => 'Jenis SPK harus Produksi, Pengrajin, atau Owner.',
            'customer.required_unless' => 'Nama pelanggan wajib diisi.',
            'contoh_design.mimes' => 'Format file harus berupa jpeg, jpg, png, webp, svg, pdf, doc, docx, xls, atau xlsx.',
            'contoh_design.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $spk = Spk::find($id);
        if (!$spk) {
            Alert::error('Gagal', 'Data SPK tidak ditemukan');
            return redirect()->route('daftar-spk');
        }

        $jenisSpk = $request->input('jenis_spk', 'Produksi');
        if ($jenisSpk === 'Pengrajin') {
            $assignedUserId = $request->has('assigned_user_id') && $request->filled('assigned_user_id')
                ? (int) $request->input('assigned_user_id')
                : ($spk->jenis_spk === 'Pengrajin' ? $spk->assigned_user_id : null);
        } else {
            $assignedUserId = null;
        }

        if ($request->hasFile('contoh_design')) {
            $contohDesign = $request->file('contoh_design');
            $imageName = uniqid() . '.' . $contohDesign->extension();
            $contohDesign->move(public_path('images/spk'), $imageName);
            if ($spk->gambar && $spk->gambar != 'noImage.jpg') {
                $oldPath = public_path('images/spk') . '/' . $spk->gambar;
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $spk->gambar = $imageName;
        }

        $waktu_buat = $request->tgl_buat . ' ' . $request->jam_buat;
        $spk->jenis_spk = $jenisSpk;
        $spk->assigned_user_id = $assignedUserId;
        $spk->pekerjaan = $request->pekerjaan;
        $spk->tgl_mulai = Carbon::createFromFormat('d/m/Y H:i', $waktu_buat)->format('Y-m-d H:i');
        $spk->target_selesai = Carbon::createFromFormat('d/m/Y H:i', $request->tgl_selesai)->format('Y-m-d H:i');
        $spk->customer = $jenisSpk === 'Owner' ? '-' : trim((string) $request->input('customer', ''));
        $spk->jumlah = $jenisSpk === 'Owner' ? ($spk->jumlah ?: 1) : intval(str_replace(',', '', $request->jumlah));
        $spk->satuan = $jenisSpk === 'Owner' ? ($spk->satuan ?: 'Pcs') : $request->satuan;
        $spk->jenis_bahan = $jenisSpk === 'Owner' ? '-' : ($request->jenis_bahan ?? '-');
        $spk->ketebalan = $jenisSpk === 'Owner' ? '-' : ($request->ketebalan ?? '-');
        $spk->ukuran = $jenisSpk === 'Owner' ? '-' : ($request->ukuran ?? '-');
        $spk->lain = $jenisSpk === 'Owner' ? '-' : ($request->lain ?? '-');
        $spk->deskripsi = $jenisSpk === 'Owner' ? $this->sanitizeRichText($request->input('deskripsi')) : null;
        $spk->express = $request->express;
        $spk->save();

        Alert::success('Berhasil', 'SPK berhasil diupdate.');
        return redirect('/daftar-spk');
    }

    public function destroySPK($id)
    {
        $spk = Spk::find($id);
        if (!$spk) {
            Alert::error('Gagal', 'Data SPK tidak ditemukan');
            return redirect('daftar-spk');
        }
        if ($spk->gambar && $spk->gambar != 'noImage.jpg') {
            $oldPath = public_path('images/spk') . '/' . $spk->gambar;
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }
        $spk->delete();
        Alert::success('Berhasil', 'Data berhasil dihapus');
        return redirect('daftar-spk');
    }

    public function markAsRead()
    {
        Auth::user()->unreadNotification->markAsRead();
        return redirect()->back();
    }

    public function cetakSPK($id)
    {
        $spk = Spk::with('assignedUser:id,nama')->find($id);
        if (!$spk) {
            Alert::error('Gagal', 'Data SPK tidak ditemukan');
            return redirect()->route('daftar-spk');
        }
        if (!$this->canViewSpk($spk, Auth::user())) {
            Alert::error('Akses Ditolak', 'Anda tidak memiliki hak untuk mengakses dokumen SPK ini.');
            return redirect()->route('daftar-spk');
        }
        Carbon::setLocale('id');
        $tanggal = Carbon::parse($spk->tgl_mulai)->format('d/m/Y');
        $target = Carbon::parse($spk->target_selesai)->isoFormat('DD MMMM YYYY');
        return view('pages.SPK.cetak', compact('spk', 'tanggal', 'target'));
    }

    public function lihatSPK($id)
    {
        $spk = Spk::with('assignedUser')->find($id);
        if (!$spk) {
            Alert::error('Gagal', 'Data SPK tidak ditemukan');
            return redirect()->route('daftar-spk');
        }
        if (!$this->canViewSpk($spk, Auth::user())) {
            Alert::error('Akses Ditolak', 'Anda tidak memiliki hak untuk melihat detail SPK ini.');
            return redirect()->route('daftar-spk');
        }
        Carbon::setLocale('id');
        $tanggal = Carbon::parse($spk->tgl_mulai)->format('d/m/Y');
        $target = Carbon::parse($spk->target_selesai)->isoFormat('DD MMMM YYYY');
        $statusKerjaNorm = $this->normalizeStatusKerja($spk->status_kerja);
        $canWork = $this->canWorkOnSpk($spk, Auth::user());
        return view('pages.SPK.lihat', compact('spk', 'tanggal', 'target', 'statusKerjaNorm', 'canWork'));
    }

    // Fungsi bantuan untuk Firebase
    private function getFirebaseAuthToken()
    {
        require_once base_path('vendor/autoload.php');
        $credential = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            json_decode(file_get_contents(base_path('ntfk.json')), true)
        );
        $token = $credential->fetchAuthToken(HttpHandlerFactory::build());
        return $token['access_token'];
    }

    function pushNotif($tokens, $judul, $pesan, $urlGbr = null, $urlTjn = null, $accessToken = null)
    {
        if (!$accessToken) {
            $accessToken = $this->getFirebaseAuthToken();
        }
        $ch = curl_init('https://fcm.googleapis.com/v1/projects/notifdev-b86ea/messages:send');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken,
        ]);
        $image = Storage::url('images/ikhtiarberkah.png');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'message' => [
                'token' => $tokens,
                'notification' => [
                    'title' => $judul,
                    'body' => $pesan,
                    'image' => $image,
                ],
                'webpush' => [
                    'fcm_options' => ['link' => $urlTjn],
                ],
            ],
        ]));
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'post');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        curl_close($ch);
    }

    // Chart Methods (Per Month & Per Week) - difilter sesuai hak akses role, tanpa nomor invoice
    private function spkChartPerMonth(?User $user = null)
    {
        $query = Spk::select('id', 'jenis_spk', 'timeline_design', 'timeline_produksi', 'timeline')
            ->whereBetween('tgl_mulai', [now()->startOfMonth(), now()->endOfMonth()]);
        $this->applyVisibilityScope($query, $user);
        $datas = $query->get();

        if ($datas->isEmpty()) {
            $fallback = Spk::select('id', 'jenis_spk', 'timeline_design', 'timeline_produksi', 'timeline')
                ->where('status_kerja', 'Selesai')
                ->orderByDesc('id')
                ->take(15);
            $this->applyVisibilityScope($fallback, $user);
            $datas = $fallback->get()->reverse();
        }
        return $this->parseChartData($datas);
    }

    private function spkChartPerWeek(?User $user = null)
    {
        $query = Spk::select('id', 'jenis_spk', 'timeline_design', 'timeline_produksi', 'timeline')
            ->whereBetween('tgl_mulai', [now()->startOfWeek(), now()->endOfWeek()]);
        $this->applyVisibilityScope($query, $user);
        $datas = $query->get();

        if ($datas->isEmpty()) {
            $fallback = Spk::select('id', 'jenis_spk', 'timeline_design', 'timeline_produksi', 'timeline')
                ->where('status_kerja', 'Selesai')
                ->orderByDesc('id')
                ->take(7);
            $this->applyVisibilityScope($fallback, $user);
            $datas = $fallback->get()->reverse();
        }
        return $this->parseChartData($datas);
    }

    private function parseChartData($datas)
    {
        $pengrajinSeqMap = Spk::where('jenis_spk', 'Pengrajin')
            ->orderBy('id', 'asc')
            ->pluck('id')
            ->flip();

        $labels = [];
        $design = [];
        $prod = [];
        $total = [];
        foreach ($datas as $data) {
            if ($data->is_pengrajin && $pengrajinSeqMap->has($data->id)) {
                $displayNomor = sprintf('%04d', $pengrajinSeqMap->get($data->id) + 1);
            } else {
                $displayNomor = (string) $data->id;
            }
            $labels[] = 'SPK #' . $displayNomor;
            $design[] = $this->parseHours($data->timeline_design);
            $prod[] = $this->parseHours($data->timeline_produksi);
            $total[] = $this->parseHours($data->timeline);
        }
        return ['noInv' => $labels, 'tlDesign' => $design, 'tlProd' => $prod, 'timeline' => $total];
    }

    private function parseHours($string)
    {
        if (!$string) {
            return 0;
        }
        $d = 0;
        $h = 0;
        $m = 0;
        if (preg_match('/(\d+)\s*Hari/', $string, $match)) {
            $d = (int) $match[1];
        }
        if (preg_match('/(\d+)\s*Jam/', $string, $match)) {
            $h = (int) $match[1];
        }
        if (preg_match('/(\d+)\s*Menit/', $string, $match)) {
            $m = (int) $match[1];
        }
        return ($d * 24) + $h + ($m / 60);
    }
}
