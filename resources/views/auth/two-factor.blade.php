@extends('layouts.app')
@section('title', 'Vérification en deux étapes')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block">
                <span class="font-display text-2xl font-bold text-navy">Immo<span class="text-gold">Clair</span></span>
            </a>
            <h2 class="mt-4 text-xl font-semibold text-gray-900">Vérification requise</h2>
            <p class="mt-2 text-sm text-gray-500">
                En tant que <strong>mandataire</strong> ou <strong>héritier</strong>, une vérification supplémentaire est nécessaire pour sécuriser votre compte.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card-flat p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-navy/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-600">
                    Entrez le code à 6 chiffres envoyé à votre adresse email.
                </p>
            </div>

            <form method="POST" action="{{ route('2fa.verify.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="code" class="label">Code de vérification</label>
                    <input type="text" name="code" id="code" required autofocus
                           maxlength="6" pattern="[0-9]{6}" inputmode="numeric"
                           class="input text-center text-2xl tracking-[0.5em] font-mono"
                           placeholder="------">
                </div>

                <button type="submit" class="btn-primary w-full py-3">
                    Vérifier
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500 mb-2">Vous n'avez pas recu le code ?</p>
                <form method="POST" action="{{ route('2fa.resend') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-navy hover:underline font-medium">
                        Renvoyer le code
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-gray-700">
                    Utiliser un autre compte
                </a>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-gray-400">
            Le code expire dans 10 minutes.
        </p>
    </div>
</div>
@endsection
