@extends('layouts.admin')

@section('title', 'Pengaturan Sistem & Identitas Brand')
@section('breadcrumb', 'Pengaturan Sistem')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mb-2">
            &larr; Kembali ke Ringkasan Statistik
        </a>
        <h1 class="text-2xl font-extrabold text-slate-900">Pengaturan Sistem &amp; Identitas Platform</h1>
        <p class="text-xs text-slate-500 mt-1">Konfigurasi dinamis identitas produk, tema warna, dan metadata NEXORA.</p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="site_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Platform / Produk
                </label>
                <input type="text" name="site_name" id="site_name" required value="{{ old('site_name', $settings['site_name']) }}"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
            </div>

            <div>
                <label for="site_tagline" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Tagline Produk
                </label>
                <input type="text" name="site_tagline" id="site_tagline" required value="{{ old('site_tagline', $settings['site_tagline']) }}"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
            </div>

            <div>
                <label for="site_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi Platform
                </label>
                <textarea name="site_description" id="site_description" rows="3" required
                    class="w-full p-3.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">{{ old('site_description', $settings['site_description']) }}</textarea>
            </div>

            <div>
                <label for="primary_color" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Warna Aksen Utama (Hex Code)
                </label>
                <div class="flex items-center gap-3">
                    <input type="text" name="primary_color" id="primary_color" required value="{{ old('primary_color', $settings['primary_color']) }}"
                        class="w-48 px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                    <div class="w-9 h-9 rounded-xl border border-slate-300 shadow-sm" style="background-color: {{ $settings['primary_color'] }}"></div>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                <span class="font-bold text-slate-800 block">Kredit Sistem (Immutable Developer Metadata):</span>
                <p class="font-mono text-slate-700">{{ $settings['creator_credit'] }}</p>
                <p class="text-[11px] text-slate-400">Versi: {{ $settings['system_version'] }}</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                    Simpan Perubahan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
