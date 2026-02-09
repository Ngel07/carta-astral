<header style="position: fixed; top: 0; left: 0; right: 0; background: rgba(255,255,255,0.95); padding: 15px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1000; backdrop-filter: blur(10px);">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('horoscope.form') }}" style="text-decoration: none; color: #667eea; font-weight: 700; font-size: 1.3em; display: flex; align-items: center; gap: 10px;">
            <span>✨</span>
            <span>Carta Astral</span>
        </a>
        <nav>
            <a href="{{ route('horoscope.form') }}" style="color: #667eea; text-decoration: none; font-weight: 600; padding: 8px 16px; border-radius: 8px; transition: background 0.3s;">
                🏠 Inicio
            </a>
        </nav>
    </div>
</header>

{{-- Espaciador para el header fijo --}}
<div style="height: 70px;"></div>
