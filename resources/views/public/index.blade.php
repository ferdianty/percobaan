@extends('layouts.app')
@section('title', 'Gandeng Tangan — Marketplace Karya Seni Disabilitas')

@section('content')
{{-- HERO --}}
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #0d9488, #0f766e)">
    <div class="max-w-7xl mx-auto px-4 py-20 md:py-32">
        <div class="max-w-2xl text-white">
            <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-sm mb-4">✨ Platform Seni Inklusif</span>
            <h1 class="text-4xl md:text-6xl font-bold mb-4 leading-tight">
                Karya Luar Biasa dari<br>Tangan <span class="text-amber-300">Istimewa</span>
            </h1>
            <p class="text-lg text-white/80 mb-8">
                Gandeng Tangan menghubungkan karya seni autentik anak-anak disabilitas Indonesia dengan dunia profesional.
            </p>
            <div class="flex gap-4">
                <a href="{{ route('gallery') }}" class="px-6 py-3 bg-white text-teal-700 font-semibold rounded-full hover:bg-gray-100 transition">
                    Jelajahi Galeri
                </a>
                <a href="{{ route('about') }}" class="px-6 py-3 border border-white/40 text-white font-semibold rounded-full hover:bg-white/10 transition">
                    Tentang Kami
                </a>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div>
            <div class="text-3xl font-bold text-teal-600">{{ $stats['products'] }}+</div>
            <div class="text-sm text-gray-500 mt-1">Karya Tersedia</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-teal-600">{{ $stats['artists'] }}+</div>
            <div class="text-sm text-gray-500 mt-1">Seniman Berbakat</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-teal-600">{{ $stats['orgs'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Organisasi Mitra</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-teal-600">{{ $stats['sold'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Karya Terjual</div>
        </div>
    </div>
</section>

{{-- FEATURED PRODUCTS --}}
@if($featured->count() > 0)
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold mb-8">Karya Pilihan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featured as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- PARTNERS --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-center mb-8">Organisasi Mitra</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($organizations as $org)
                <div class="bg-white rounded-xl p-6 text-center shadow-sm hover:shadow-md transition">
                    <div class="text-3xl mb-2">{{ $org->icon }}</div>
                    <div class="font-semibold text-sm">{{ $org->name }}</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $org->artists_count }} seniman</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
