<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
  public function index()
  {
    $users = User::orderByDesc('created_at')->get();
    return response()->view('pages.user.daftar-user', compact('users'))
      ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
      ->header('Pragma', 'no-cache');
  }

  public function addUser()
  {
    return view('pages.user.addUser');
  }

  public function storeUser(Request $request)
  {
    $allowedRoles = User::assignableRoles(Auth::user());
    $userValidation = [
      'namaKaryawan' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users,email',
      'password' => 'required|string|min:5',
      'role' => ['required', 'string', Rule::in($allowedRoles)],
      'tanda_tangan' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
    ];
    $request->validate($userValidation);

    if ($request->re_password != $request->password) {
      Alert::error('Password tidak sama');
      return redirect()->back()->withInput();
    }

    $noTelp = trim((string) ($request->no_telp ?? ''));
    $user = User::create([
      'nama' => $request->namaKaryawan,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'nomor_telepon' => $noTelp !== '' ? $noTelp : '-',
      'role' => $request->role,
      'status' => 'Aktif',
    ]);

    if ($request->hasFile('tanda_tangan')) {
      $sigName = $this->uploadSignature($request->file('tanda_tangan'), $user->id);
      $user->tanda_tangan = $sigName;
      $user->save();
    }

    Alert::success('User Berhasil ditambahkan');
    return redirect()->route('user.index');
  }

  public function status($id)
  {
    $user = User::find($id);
    if (!$user) {
      Alert::error('User tidak ditemukan');
      return redirect()->back();
    }

    // Cegah non-developer menonaktifkan akun Developer atau Auditor
    if (($user->isDeveloper() || $user->isAuditor()) && !Auth::user()->isDeveloper()) {
      Alert::error('Akses Ditolak', 'Hanya Developer yang dapat mengubah status akun Developer atau Auditor.');
      return redirect()->back();
    }

    // Cegah self-deactivation yang dapat mengunci akun sendiri
    if ($user->id == Auth::id() && $user->status === 'Aktif') {
      Alert::error('Gagal', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
      return redirect()->back();
    }

    if ($user->status == 'Aktif') {
      $user->status = 'Non Aktif';
      $user->save();
      Alert::success('User Di Non-Aktifkan');
    } else {
      $user->status = 'Aktif';
      $user->save();
      Alert::success('User Di Aktifkan');
    }

    return redirect()->route('user.index');
  }

  public function edit($id)
  {
    $user = User::find($id);
    if (!$user) {
      Alert::error('User tidak ditemukan');
      return redirect()->route('user.index');
    }
    if (($user->isDeveloper() || $user->isAuditor()) && !Auth::user()->isDeveloper()) {
      Alert::error('Akses Ditolak', 'Hanya Developer yang dapat mengedit akun Developer atau Auditor.');
      return redirect()->route('user.index');
    }
    $roles = User::assignableRoles(Auth::user());
    return view('pages.user.edit-user', compact('user', 'roles'));
  }

  public function update(Request $request, $id)
  {
    $user = User::find($id);
    if (!$user) {
      Alert::error('User tidak ditemukan');
      return redirect()->route('user.index');
    }

    if (($user->isDeveloper() || $user->isAuditor()) && !Auth::user()->isDeveloper()) {
      Alert::error('Akses Ditolak', 'Hanya Developer yang dapat mengubah akun Developer atau Auditor.');
      return redirect()->route('user.index');
    }

    $allowedRoles = User::assignableRoles(Auth::user());
    $request->validate([
      'namaKaryawan' => 'required|string|max:255',
      'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
      'role' => ['required', 'string', Rule::in($allowedRoles)],
      'tanda_tangan' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
    ]);

    $noTelp = trim((string) ($request->no_telp ?? ''));
    $data = [
      'nama' => $request->namaKaryawan,
      'email' => $request->email,
      'nomor_telepon' => $noTelp !== '' ? $noTelp : '-',
      'role' => $request->role,
    ];

    // Hanya update password jika diisi
    if ($request->filled('password')) {
      if ($request->re_password !== $request->password) {
        Alert::error('Password tidak sama');
        return redirect()->back()->withInput();
      }
      if (strlen($request->password) < 5) {
        Alert::error('Password minimal 5 karakter');
        return redirect()->back()->withInput();
      }
      $data['password'] = Hash::make($request->password);
    }

    // Kelola tanda tangan digital
    if ($request->hasFile('tanda_tangan')) {
      $data['tanda_tangan'] = $this->uploadSignature($request->file('tanda_tangan'), $user->id, $user->tanda_tangan);
    } elseif ($request->boolean('hapus_tanda_tangan')) {
      if ($user->tanda_tangan && !in_array($user->tanda_tangan, ['ttd_namira.png', 'ttd_wawan.png', 'ttd.png'])) {
        $oldFile = public_path('images/signatures/' . $user->tanda_tangan);
        if (file_exists($oldFile)) {
          @unlink($oldFile);
        }
      }
      $data['tanda_tangan'] = null;
    }

    $user->update($data);

    Alert::success('User Berhasil diubah');
    return redirect('daftar-user');
  }

  public function destroy($id)
  {
    $user = User::find($id);
    if (!$user) {
      Alert::error('Gagal', 'User tidak ditemukan.');
      return redirect()->route('user.index');
    }

    // Cegah non-developer menghapus akun Developer atau Auditor
    if (($user->isDeveloper() || $user->isAuditor()) && !Auth::user()->isDeveloper()) {
      Alert::error('Akses Ditolak', 'Hanya Developer yang dapat menghapus akun Developer atau Auditor.');
      return redirect()->route('user.index');
    }

    // Cegah penghapusan akun yang sedang dipakai login
    if ($user->id == Auth::id()) {
      Alert::error('Gagal', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
      return redirect()->route('user.index');
    }

    $nama = $user->nama;
    $tandaTangan = $user->tanda_tangan;

    try {
      $user->delete();
    } catch (QueryException $e) {
      Alert::error(
        'Tidak Dapat Dihapus',
        'Akun "' . $nama . '" masih terhubung dengan riwayat data/transaksi di sistem. Gunakan tombol Non-Aktifkan saja agar riwayat tetap aman.'
      );
      return redirect()->route('user.index');
    }

    // Hapus file tanda tangan khusus milik user jika ada (kecuali file default bersama)
    if ($tandaTangan && !in_array($tandaTangan, ['ttd_namira.png', 'ttd_wawan.png', 'ttd.png'])) {
      $oldFile = public_path('images/signatures/' . $tandaTangan);
      if (file_exists($oldFile)) {
        @unlink($oldFile);
      }
    }

    Alert::success('Berhasil', 'Data karyawan "' . $nama . '" berhasil dihapus.');
    return redirect()->route('user.index');
  }

  public function profiles()
  {
    return view('pages.user.profile');
  }

  public function updateProfile(Request $request, $id)
  {
    $actor = Auth::user();
    // IDOR Protection: Pengguna hanya boleh mengubah profil miliknya sendiri, kecuali Pemilik/Developer
    if ($actor->id != $id && !$actor->isPemilikOrDev()) {
      abort(403, 'Anda tidak memiliki hak untuk mengubah profil pengguna lain.');
    }

    $user = User::find($id);
    if (!$user) {
      Alert::error('User tidak ditemukan');
      return redirect()->back();
    }

    if ($user->id != $actor->id && ($user->isDeveloper() || $user->isAuditor()) && !$actor->isDeveloper()) {
      abort(403, 'Hanya Developer yang dapat mengubah profil akun Developer atau Auditor.');
    }

    $request->validate([
      'namaKaryawan' => 'required|string|max:255',
      'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
      'no_telp' => ['nullable', 'string', 'max:22', 'regex:/^[0-9\+\-\s]*$/'],
      'tanda_tangan' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
    ], [
      'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
      'no_telp.regex' => 'Format nomor telepon hanya boleh berisi angka, spasi, +, atau -.',
      'no_telp.max' => 'Nomor telepon maksimal 22 karakter.',
    ]);

    $noTelp = trim((string) ($request->no_telp ?? ''));

    $data = [
      'nama' => $request->namaKaryawan,
      'email' => $request->email,
      'nomor_telepon' => $noTelp !== '' ? $noTelp : '-',
    ];

    // Hanya update password bila field password diisi oleh pengguna
    if ($request->filled('password')) {
      if (strlen($request->password) < 5) {
        Alert::error('Password minimal 5 karakter');
        return redirect()->back()->withInput();
      }
      $data['password'] = Hash::make($request->password);
    }

    // Kelola upload tanda tangan
    if ($request->hasFile('tanda_tangan')) {
      $data['tanda_tangan'] = $this->uploadSignature($request->file('tanda_tangan'), $user->id, $user->tanda_tangan);
    } elseif ($request->boolean('hapus_tanda_tangan')) {
      if ($user->tanda_tangan && !in_array($user->tanda_tangan, ['ttd_namira.png', 'ttd_wawan.png', 'ttd.png'])) {
        $oldFile = public_path('images/signatures/' . $user->tanda_tangan);
        if (file_exists($oldFile)) {
          @unlink($oldFile);
        }
      }
      $data['tanda_tangan'] = null;
    }

    $user->update($data);

    Alert::success('Profile berhasil di update');
    return redirect()->route('auth.profile');
  }

  /**
   * Helper untuk mengunggah gambar tanda tangan digital admin
   */
  private function uploadSignature($file, $userId, $existingFileName = null)
  {
    if (!$file) {
      return null;
    }

    $extension = $file->getClientOriginalExtension();
    $fileName = 'ttd_' . $userId . '_' . time() . '_' . uniqid() . '.' . $extension;

    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? null;
    $targetDirs = array_unique(array_filter([
      public_path('images/signatures'),
      base_path('images/signatures'),
      base_path('public/images/signatures'),
      base_path('public_html/images/signatures'),
      base_path('public_html/pos/images/signatures'),
      dirname(base_path()) . '/public_html/pos/images/signatures',
      dirname(base_path()) . '/pos/images/signatures',
      $docRoot ? rtrim($docRoot, '/\\') . '/images/signatures' : null,
      $docRoot ? rtrim($docRoot, '/\\') . '/pos/images/signatures' : null,
      $docRoot ? dirname($docRoot) . '/pos/images/signatures' : null,
    ]));

    $primaryDir = public_path('images/signatures');
    if (!file_exists($primaryDir)) {
      @mkdir($primaryDir, 0755, true);
    }

    foreach ($targetDirs as $dir) {
      if (!file_exists($dir)) {
        @mkdir($dir, 0755, true);
      }
      if ($existingFileName && !in_array($existingFileName, ['ttd_namira.png', 'ttd_wawan.png', 'ttd.png'])) {
        $oldFile = $dir . '/' . $existingFileName;
        if (file_exists($oldFile)) {
          @unlink($oldFile);
        }
      }
    }

    $file->move($primaryDir, $fileName);

    // Salin ke semua target direktori lainnya (termasuk public_html/pos)
    $sourceFile = $primaryDir . '/' . $fileName;
    if (file_exists($sourceFile)) {
      foreach ($targetDirs as $dir) {
        if (realpath($dir) !== realpath($primaryDir)) {
          @copy($sourceFile, $dir . '/' . $fileName);
        }
      }
    }

    return $fileName;
  }
}