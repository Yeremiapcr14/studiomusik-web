<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function showLogin(): View
    {
        return view('auth.login', [
            'customer' => null,
            'activeNav' => 'home',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Masukkan alamat email yang valid.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (strtolower($validated['email']) === 'admin@studioku.id') {
            return redirect()
                ->route('admin.dashboard')
                ->with('toast', [
                    'icon' => 'icons/circle-check-20.svg',
                    'title' => 'Login admin berhasil',
                    'message' => 'Selamat datang kembali di Ruang Admin StudioKu.',
                ]);
        }

        $state = $this->data->state();
        $state['auth']['logged_in'] = true;
        if ($validated['email'] !== '') {
            $state['customer']['email'] = $validated['email'];
        }
        $this->data->saveState($state);

        return redirect()
            ->route('reservations.index')
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Berhasil masuk',
                'message' => 'Selamat datang kembali, '.$state['customer']['name'].'.',
            ]);
    }

    public function showRegister(): View
    {
        return view('auth.register', [
            'customer' => null,
            'activeNav' => 'home',
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'agree' => ['accepted'],
        ]);

        $parts = preg_split('/\s+/', trim($validated['name'])) ?: ['AP'];
        $initials = strtoupper(substr($parts[0], 0, 1).(isset($parts[1]) ? substr($parts[1], 0, 1) : ''));

        $state = $this->data->state();
        $state['auth']['logged_in'] = true;
        $state['customer']['name'] = $validated['name'];
        $state['customer']['initials'] = $initials;
        $state['customer']['email'] = $validated['email'];
        $state['customer']['whatsapp'] = $validated['whatsapp'];
        $this->data->saveState($state);

        return redirect()
            ->route('profile.index')
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Akun berhasil dibuat',
                'message' => 'Akun StudioKu kamu sudah aktif dan siap digunakan.',
            ]);
    }

    public function logout(): RedirectResponse
    {
        $state = $this->data->state();
        $state['auth']['logged_in'] = false;
        $this->data->saveState($state);

        return redirect()
            ->route('home')
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Logout berhasil',
                'message' => 'Kamu telah keluar dari akun StudioKu.',
            ]);
    }

    public function profile(): View
    {
        $state = $this->data->state();
        $customer = $state['customer'];

        return view('profile.index', [
            'profile' => $customer,
            'totalBookings' => count($state['reservations']),
            'completedBookings' => count(array_filter($state['reservations'], fn (array $r): bool => $r['status'] === 'Selesai')),
            'customer' => $this->data->currentCustomer() ?? $customer,
            'activeNav' => 'home',
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'band' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'whatsapp' => ['required', 'string', 'max:40'],
        ]);

        $parts = preg_split('/\s+/', trim($validated['name'])) ?: ['AP'];
        $initials = strtoupper(substr($parts[0], 0, 1).(isset($parts[1]) ? substr($parts[1], 0, 1) : ''));

        $state = $this->data->state();
        $state['customer']['name'] = $validated['name'];
        $state['customer']['initials'] = $initials;
        $state['customer']['band'] = $validated['band'] ?: '';
        $state['customer']['email'] = $validated['email'];
        $state['customer']['whatsapp'] = $validated['whatsapp'];
        $state['customer']['email_notifications'] = $request->boolean('email_notifications');
        $this->data->saveState($state);

        return redirect()
            ->route('profile.index')
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Perubahan berhasil disimpan',
                'message' => 'Informasi pribadi kamu sudah diperbarui.',
            ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        return redirect()
            ->route('profile.index')
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Kata sandi diperbarui',
                'message' => 'Kata sandi akun StudioKu kamu berhasil diubah.',
            ]);
    }
}
