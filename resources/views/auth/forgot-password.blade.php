@extends('layouts.app')
@section('title', 'Mot de passe oublié')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12" style="background:#F7F4EF">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block mb-4">
                <img src="{{ asset('images/logo.jpg') }}" alt="ImmoClair" class="w-16 h-16 rounded-xl mx-auto" style="background:#fff;">
            </a>
            <h1 class="font-display text-2xl font-bold mb-2" style="color:#1C1C1E">Mot de passe oublié ?</h1>
            <p class="text-sm" style="color:#8A7968">Entrez votre email pour recevoir un lien de réinitialisation.</p>
        </div>

        <div class="card-flat p-8">
            @if(session('status'))
                <div class="alert-success mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="label">Adresse email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="input @error('email') border-red-400 @enderror"
                           placeholder="vous@exemple.com" required autofocus>
                    @error('email')
                        <p class="text-xs mt-1" style="color:#8B2020">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full py-3 text-center">
                    Envoyer le lien de réinitialisation
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm hover:underline" style="color:#8A7968">
                    ← Retour à la connexion
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
