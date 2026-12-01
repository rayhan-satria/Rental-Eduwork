@extends('layouts.customer')

@section('title', $motorcycle->brand . ' ' . $motorcycle->model)

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Brand dan model --}}
        <h1 class="text-3xl font-bold mb-4">{{ $motorcycle->brand }} {{ $motorcycle->model }}</h1>
        
        {{-- Daily Price --}}
        <p class="text-gray-600 mb-6">Harga per hari: Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}</p>
        
        {{-- Unit Siap --}}
        <p class="text-gray-600 mb-6">Jumlah unit tersedia: {{ $motorcycle->available_units_count }}</p>
        
        {{-- Foto --}}
        @if ($motorcycle->image_url)
            <img src="{{ $motorcycle->image_url }}"
                alt="{{ $motorcycle->brand }} {{ $motorcycle->model }}">
        @endif

        {{-- Kategori dan CC --}}
        <p>{{ ucfirst($motorcycle->category) }} · {{ $motorcycle->cc }} cc</p>

        {{-- Deskripsi --}}
        <p>
            @if ($motorcycle->description) 
                {{ $motorcycle->description }} 
            @else 
                Tidak ada deskripsi. 
            @endif
        </p>
    </div>
@endsection