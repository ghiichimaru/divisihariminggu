@extends('admin.layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Pengaturan</h1>
    <p class="mt-1 text-sm text-neutral-500">Konfigurasi pembayaran dan akun admin — disimpan di database, tanpa ubah file .env.</p>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="border border-neutral-950/10 bg-white p-6">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Midtrans</h2>
            <p class="mt-2 text-sm text-neutral-500">
                Mode saat ini:
                <span class="font-bold {{ $isProduction ? '' : 'text-neutral-950' }}">{{ $isProduction ? 'Production' : 'Sandbox' }}</span>
            </p>

            <form method="POST" action="{{ route('admin.settings.midtrans.update') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="server_key" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Server Key</label>
                    <input id="server_key" name="server_key" type="text" value="{{ old('server_key', $serverKey) }}"
                           class="w-full border border-neutral-950/20 bg-white px-4 py-3 font-mono text-sm focus:border-neutral-950 focus:outline-none">
                    @error('server_key')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="client_key" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Client Key</label>
                    <input id="client_key" name="client_key" type="text" value="{{ old('client_key', $clientKey) }}"
                           class="w-full border border-neutral-950/20 bg-white px-4 py-3 font-mono text-sm focus:border-neutral-950 focus:outline-none">
                    @error('client_key')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-3 text-sm font-medium">
                    <input type="checkbox" name="is_production" value="1" @checked($isProduction) class="h-4 w-4 accent-neutral-950">
                    Gunakan mode production
                </label>
                <button type="submit" class="w-full bg-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
                    Simpan pengaturan Midtrans
                </button>
            </form>
        </section>

        <section class="border border-neutral-950/10 bg-white p-6">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Akun Admin</h2>
            <p class="mt-2 text-sm text-neutral-500">Ubah username atau kata sandi admin.</p>

            <form method="POST" action="{{ route('admin.settings.account.update') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="username" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username', $username) }}" required
                           class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                    @error('username')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Kata sandi baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password"
                           placeholder="Kosongkan bila tidak diganti"
                           class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                           class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                </div>
                <button type="submit" class="w-full border border-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider hover:bg-neutral-100">
                    Simpan akun admin
                </button>
            </form>
        </section>
    </div>
@endsection
