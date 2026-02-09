@extends('layouts.app')

@section('title', 'Tu Horóscopo - ' . $sign)

@section('content')
    <div class="container">
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="font-size: 5em; margin-bottom: 10px; animation: rotate 3s ease-in-out infinite;">
                {{ $emoji }}
            </div>
            <h1 style="font-size: 3.5em; margin-bottom: 10px;">{{ $sign }}</h1>
            <p style="color: #666; font-size: 1.2em; margin-bottom: 8px;">
                {{ $horoscope['date_range'] ?? '' }}
            </p>
            <p style="color: #999; font-size: 1em;">
                📆 Tu fecha de nacimiento: {{ \Carbon\Carbon::parse($birthdate)->format('d/m/Y') }}
            </p>
        </div>

        @if(isset($horoscope['mood']))
        <div style="text-align: center; margin: 30px 0; padding: 20px; background: #fff9e6; border-radius: 12px;">
            <div style="font-size: 3em; margin-bottom: 10px;">{{ $horoscope['mood'] }}</div>
            <p style="color: #d97706; font-weight: 600;">Estado de ánimo del día</p>
        </div>
        @endif

        <div>
            <div class="card">
                <h3>🔮 Tu Horóscopo de Hoy</h3>
                <p>{{ $horoscope['description'] ?? 'No disponible' }}</p>
            </div>

            <div class="card">
                <h3>💖 Compatibilidad</h3>
                <p><strong>Signos compatibles:</strong> {{ $horoscope['compatibility'] ?? 'No disponible' }}</p>
            </div>

            <div class="stats">
                @if(isset($horoscope['color']))
                <div class="stat-card">
                    <h4>🎨 Color de la Suerte</h4>
                    <p>{{ $horoscope['color'] }}</p>
                </div>
                @endif

                @if(isset($horoscope['lucky_number']))
                <div class="stat-card">
                    <h4>🍀 Número de la Suerte</h4>
                    <p>{{ $horoscope['lucky_number'] }}</p>
                </div>
                @endif

                @if(isset($horoscope['lucky_time']))
                <div class="stat-card">
                    <h4>⏰ Hora de la Suerte</h4>
                    <p>{{ $horoscope['lucky_time'] }}</p>
                </div>
                @endif
            </div>
        </div>

        <div style="text-align: center;">
            <a href="{{ route('horoscope.form') }}" class="back-button">
                ⬅️ Consultar Otro Horóscopo
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
    @keyframes rotate {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-5deg); }
        75% { transform: rotate(5deg); }
    }
</style>
@endpush
