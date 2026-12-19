<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ProjectProvisionerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, ProjectProvisionerService $provisioner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'business_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'business_name.required' => 'Nama usaha / warung makan wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'job_title' => 'Pemilik Usaha',
            'avatar_color' => '#2563EB',
            'theme_preference' => 'dark',
            'is_active' => true,
        ]);

        $project = $provisioner->createProject($user, [
            'name' => $validated['business_name'],
            'description' => 'Proyek Digital Marketing 3 bulan untuk '.$validated['business_name'].'.',
            'business_category' => 'Warung Makan / Kuliner',
            'status' => 'active',
            'is_demo' => false,
        ], [
            'business_name' => $validated['business_name'],
            'whatsapp_number' => $validated['phone'] ?? null,
        ]);

        $user->update(['active_project_id' => $project->id]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('office.index')
            ->with('success', 'Akun dan kantor virtual 3D untuk '.$validated['business_name'].' siap digunakan!');
    }
}
