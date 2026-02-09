# 🌟 Carta Astral - Aplicación Laravel

Aplicación web para consultar horóscopos diarios basada en fecha de nacimiento.

## 🚀 Tecnologías

- **Laravel 12** con Sail (Docker)
- **PHP 8.2+**
- **MySQL 8.0**
- **Redis** (para caché)
- **Blade Templates**

## 🔮 API Utilizada

**Horoscope App API**
- Endpoint: `https://horoscope-app-api.vercel.app`
- Tipo: API pública sin autenticación
- Método: GET
- Documentación: API REST que proporciona horóscopos diarios

### Ejemplo de petición:
```bash
curl "https://horoscope-app-api.vercel.app/api/v1/get-horoscope/daily?sign=ARIES&day=TODAY"
