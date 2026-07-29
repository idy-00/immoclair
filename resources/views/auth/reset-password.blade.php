@extends('layouts.app')
@section('title', 'Réinitialiser le mot de passe')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12" style="background:#F7F4EF">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block mb-4">
                <img src="{{ asset('images/logo.jpg') }}" alt="ImmoClair" class="w-16 h-16 rounded-xl mx-auto" style="background:#fff;">
            </a>
            <h1 class="font-display text-2xl font-bold mb-2" style="color:#1C1C1E">Nouveau mot de passe</h1>
            <p class="text-sm" style="color:#8A7968">Choisissez un nouveau mot de passe sécurisé.</p>
        </div>

        <div class="card-flat p-8">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                @error('email')
                    <div class="alert-error">{{ $message }}</div>
                @enderror

                <div>
                    <label for="password" class="label">Nouveau mot de passe</label>
                    <input type="password" id="password" name="password"
                           class="input @error('password') border-red-400 @enderror"
                           placeholder="Minimum 8 caractères" required autofocus>
                    @error('password')
                        <p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>
                    @enderror
                    <p class="text-xs mt-1" style="color:#8A7968">Doit contenir des lettres et des chiffres.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="input" placeholder="Retapez le mot de passe" required>
                </div>

                <button type="submit" class="btn-primary w-full py-3 text-center">
                    Réinitialiser le mot de passe
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
