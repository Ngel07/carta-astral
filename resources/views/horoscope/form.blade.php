@extends('layouts.app')

@section('title', 'Carta Astral - Descubre tu Horóscopo')

@section('content')
    <div class="container" style="max-width: 520px;">
        <div class="zodiac-icons">✨🌙⭐</div>
        <h1>Carta Astral</h1>
        <p class="subtitle">Descubre tu horóscopo del día</p>

        @if(session('error'))
            <div class="alert alert-error">
                <strong>⚠️ Error:</strong> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('horoscope.get') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="birthdate">📅 Fecha de Nacimiento:</label>
                <input
                    type="date"
                    id="birthdate"
                    name="birthdate"
                    required
                    max="{{ date('Y-m-d') }}"
                    value="{{ old('birthdate') }}"
                >
                @error('birthdate')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">🔮 Ver mi Horóscopo</button>
        </form>
    </div>
@endsection

@push('styles')
<style>
    main {
        min-height: calc(100vh - 140px);
    }
</style>
@endpush
