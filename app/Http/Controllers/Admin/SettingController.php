<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'serverKey' => (string) Setting::get('midtrans.server_key', config('services.midtrans.server_key') ?? ''),
            'clientKey' => (string) Setting::get('midtrans.client_key', config('services.midtrans.client_key') ?? ''),
            'isProduction' => filter_var(
                Setting::get('midtrans.is_production', config('services.midtrans.is_production', false)),
                FILTER_VALIDATE_BOOLEAN,
            ),
            'username' => (string) Setting::get('admin.username', 'admin'),
        ]);
    }

    public function updateMidtrans(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'server_key' => ['nullable', 'string', 'max:255'],
            'client_key' => ['nullable', 'string', 'max:255'],
            'is_production' => ['sometimes', 'boolean'],
        ]);

        Setting::set('midtrans.server_key', $validated['server_key'] ?? '');
        Setting::set('midtrans.client_key', $validated['client_key'] ?? '');
        Setting::set('midtrans.is_production', $request->boolean('is_production') ? '1' : '0');

        return back()->with('status', 'Pengaturan Midtrans berhasil disimpan.');
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        Setting::set('admin.username', $validated['username']);

        if (! empty($validated['password'])) {
            Setting::set('admin.password', Hash::make($validated['password']));
        }

        return back()->with('status', 'Akun admin berhasil diperbarui.');
    }
}
