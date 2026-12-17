<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = (string) Setting::get('admin.username', 'admin');
        $hash = Setting::get('admin.password');

        if ($hash !== null && $validated['username'] === $username && Hash::check($validated['password'], $hash)) {
            $request->session()->put('admin_logged_in', true);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['username' => 'Kredensial admin salah.'])
            ->withInput();
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_logged_in');

        return redirect()->route('admin.login');
    }
}
