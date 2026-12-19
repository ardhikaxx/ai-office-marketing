<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Masukkan alamat email akun Anda.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $user = User::query()->where('email', $request->string('email')->toString())->first();

        if (! $user) {
            return back()->with('status', 'Jika email terdaftar di sistem kami, tautan atur ulang kata sandi telah diproses.');
        }

        $token = Password::broker()->createToken($user);
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        logger()->info('Password reset requested for user.', [
            'email' => $user->email,
            'reset_url' => $resetUrl,
        ]);

        $message = 'Tautan atur ulang kata sandi telah dibuat. Silakan cek email/log aplikasi.';
        if (app()->isLocal()) {
            return back()
                ->with('status', $message)
                ->with('local_reset_url', $resetUrl);
        }

        return back()->with('status', $message);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $status = Password::broker()->reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Kata sandi Anda berhasil diperbarui. Silakan masuk kembali.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa.']);
    }
}
