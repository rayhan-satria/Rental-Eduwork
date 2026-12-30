@extends('layouts.customer')

@section('title', 'Syarat dan Ketentuan')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ url()->previous() }}"
            class="text-sm text-teal-300 hover:underline">
            &larr; Kembali
        </a>

        {{-- Tombol ini hanya terlihat oleh admin --}}
        @if (auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.terms.edit') }}"
                class="float-right px-4 py-2 rounded-md bg-white text-zinc-950 text-sm font-semibold hover:bg-zinc-200">
                Edit
            </a>
        @endif

        @if (session('success'))
            <div class="mt-4 p-3 bg-emerald-400/15 text-emerald-200 rounded-md">{{ session('success') }}</div>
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

        <div class="bg-zinc-900 border border-white/10 rounded-2xl p-6 mb-6 [&_*]:!text-zinc-300 [&_strong]:!text-white">
            {{-- Isi yang sudah diedit admin. Kalau belum pernah diedit, pakai isi bawaan. --}}
            @if ($termsHtml)
                {!! $termsHtml !!}
            @else
                @include('terms._default')
            @endif
        </div>
    </div>
@endsection