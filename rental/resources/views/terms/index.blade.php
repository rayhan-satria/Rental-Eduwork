@extends('layouts.customer')

@section('title', 'Syarat dan Ketentuan')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ url()->previous() }}"
            class="text-sm text-teal-700 hover:underline">
            &larr; Kembali
        </a>

        {{-- Tombol ini hanya terlihat oleh admin --}}
        @if (auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.terms.edit') }}"
                class="float-right px-4 py-2 rounded-md bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                Edit
            </a>
        @endif

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
        @endif

        <h1 class="text-3xl font-bold mb-6 text-center">
            Syarat dan Ketentuan
        </h1>

        <h2 class="text-xl font-semibold mb-4 text-center">
            Roda Dua Rental
        </h2>

        <h3 class="text-lg font-semibold mb-2 text-center">
            Terakhir Diperbarui: {{ $updatedAt }}
        </h3>

        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-6">
            {{-- Isi yang sudah diedit admin. Kalau belum pernah diedit, pakai isi bawaan. --}}
            @if ($termsHtml)
                {!! $termsHtml !!}
            @else
                @include('terms._default')
            @endif
        </div>
    </div>
@endsection