<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Prompt LLM (Rekomendasi Pemulihan)

Template prompt untuk generator rekomendasi pemulihan ada di [docs/prompt-backend-generator-rekomendasi-pemulihan.md](docs/prompt-backend-generator-rekomendasi-pemulihan.md).

## API Documentation (Admin)

Base URL (local): `http://127.0.0.1:8000`

### GET /api/admin/user-history

Mengembalikan daftar pengguna (role: `user`).

- Method: GET
- URL: `/api/admin/user-history`
- Parameters: tidak ada

Contoh respons:

```json
[
	{
		"id": 1,
		"name": "Nama User",
		"email": "user@mail.com",
		"phone": "08xxxxxxxxxx"
	}
]
```

### GET /api/admin/user-diagnoses/{user_id}

Mengembalikan daftar diagnosa untuk 1 pengguna.

- Method: GET
- URL: `/api/admin/user-diagnoses/{user_id}`
- URL Params:
	- `user_id` (required, integer)

Contoh respons:

```json
[
	{
		"id": 10,
		"diagnosis": "Hasil diagnosa",
		"risk_level": "Sedang",
		"created_at": "2026-04-06T09:10:00+00:00"
	}
]
```

### CORS

Konfigurasi CORS berada di `config/cors.php` dan sudah mengizinkan:

- `Access-Control-Allow-Origin: *`
- `Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS`
- `Access-Control-Allow-Headers: Content-Type, Authorization`

### Testing (curl)

User history:

```bash
curl -i http://127.0.0.1:8000/api/admin/user-history
```

User diagnoses:

```bash
curl -i http://127.0.0.1:8000/api/admin/user-diagnoses/1
```

### GET /api/admin/diagnosis-trend

Mengembalikan tren jumlah diagnosa per bulan (Jan–Des) untuk 1 tahun.

- Method: GET
- URL: `/api/admin/diagnosis-trend`
- Query Params:
	- `year` (optional, integer). Default: tahun saat ini.

Contoh request:

```bash
curl -i "http://127.0.0.1:8000/api/admin/diagnosis-trend?year=2026"
```

Contoh respons:

```json
{
	"year": 2026,
	"data": [0, 0, 2, 12, 0, 0, 0, 0, 0, 0, 0, 0]
}
```
