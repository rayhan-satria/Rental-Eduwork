@extends('layouts.customer')

@section('title', 'Profil')

{{-- Profil untuk customer. Isinya sama dengan profile/edit (admin), hanya tampilannya yang berbeda. --}}
@section('content')
<div class="profil max-w-3xl mx-auto py-10 px-4 sm:px-6">
    <a href="{{ route('catalog.index') }}" class="text-sm text-teal-300 hover:underline">&larr; Kembali ke katalog</a>

    <h1 class="mt-3 text-4xl font-semibold">Profil</h1>
    <p class="mt-1 text-zinc-400">Cukup diisi sekali. Data ini dipakai otomatis setiap kamu memesan motor.</p>

    <div class="mt-8 space-y-6">
        <div class="bg-zinc-900 border border-white/10 rounded-2xl p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-zinc-900 border border-white/10 rounded-2xl p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-zinc-900 border border-white/10 rounded-2xl p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
