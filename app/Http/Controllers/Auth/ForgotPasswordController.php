<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user with friendly Indonesian messages.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $this->validateEmail($request);

        try {
            $response = $this->broker()->sendResetLink(
                $this->credentials($request)
            );
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email reset password: ' . $e->getMessage());

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Gagal mengirim email reset kata sandi. Pastikan koneksi internet/SMTP server aktif lalu coba lagi.');
        }

        return $response == Password::RESET_LINK_SENT
            ? $this->sendResetLinkResponse($request, $response)
            : $this->sendResetLinkFailedResponse($request, $response);
    }

    protected function validateEmail(Request $request)
    {
        $request->validate(
            ['email' => 'required|email'],
            [
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
            ]
        );
    }

    protected function sendResetLinkResponse(Request $request, $response)
    {
        return back()->with('status', 'Link atur ulang kata sandi telah dikirim ke email Anda. Silakan cek kotak masuk atau folder Spam.');
    }

    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        $message = match ($response) {
            Password::INVALID_USER => 'Email tersebut tidak terdaftar di sistem Ibekami POS.',
            Password::RESET_THROTTLED => 'Terlalu banyak permintaan. Harap tunggu sebentar (1 menit) sebelum mencoba lagi.',
            default => 'Tidak dapat mengirim link atur ulang kata sandi. Silakan coba lagi.',
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message]);
    }
}
