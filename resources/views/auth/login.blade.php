@extends('layouts.guest')
@section('title', 'Masuk — Portal TAT BNNP Jawa Timur')
@section('content')
<div class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(420px,520px)]">
    <div class="relative hidden flex-col justify-between overflow-hidden bg-bnn-800 p-10 text-white lg:flex xl:p-16">
        <img src="{{ asset('images/gedung-bnnp-jatim.jpg') }}" alt="Gedung BNNP Jawa Timur" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-bnn-900/75 via-bnn-800/60 to-bnn-700/45"></div>
        <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-bnn-950/75 to-transparent"></div>
        <div class="relative">
            <x-app-logo compact dark />
            <div class="mt-24 max-w-lg">
                <p class="text-sm font-medium text-bnn-100">Sistem Informasi Internal</p>
                <h1 class="mt-3 text-3xl font-bold leading-tight tracking-tight xl:text-4xl">Pengelolaan Data Register Tim Asesmen Terpadu</h1>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-bnn-50">Pencatatan berkas perkara, rekapitulasi rekomendasi asesmen, serta pelaporan satuan kerja BNNP dan BNNK wilayah Jawa Timur.</p>
            </div>
        </div>
        <p class="relative text-xs text-bnn-100">Badan Narkotika Nasional Provinsi Jawa Timur</p>
    </div>
    <div class="flex items-center justify-center bg-slate-50 px-5 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <div class="mb-10 lg:hidden">
                <x-app-logo />
            </div>
            <div class="mb-8">
                <p class="text-xs font-medium text-slate-500">Otentikasi Petugas</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Masuk ke Portal TAT</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-500">Gunakan akun satker yang telah terdaftar untuk melanjutkan.</p>
            </div>
            @if ($errors->any())
                <x-alert type="error" class="mb-6">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <x-form.input name="email" label="Alamat Email" type="email" :value="old('email')" required autofocus autocomplete="email" placeholder="nama@bnn.go.id" />
                <x-form.input name="password" label="Password" type="password" required autocomplete="current-password" />
                <div class="flex items-center gap-2">
                    <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-bnn-600 focus:ring-bnn-400">
                    <label for="remember" class="text-sm text-slate-600">Ingat sesi perangkat ini</label>
                </div>
                <x-button type="submit" class="w-full">Masuk</x-button>
            </form>
            <p class="mt-8 text-center text-xs leading-5 text-slate-400">Akses terbatas hanya bagi petugas BNNP dan BNNK Jawa Timur.</p>
        </div>
    </div>
</div>
@endsection
