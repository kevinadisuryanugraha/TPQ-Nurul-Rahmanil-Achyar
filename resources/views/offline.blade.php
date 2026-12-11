<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#064e3b">
    <title>Koneksi Terputus - {{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f0f7f4 0%, #e6f2ec 100%);
            color: #1f2937;
            text-align: center;
        }
        .card {
            width: 100%;
            max-width: 26rem;
            background: #ffffff;
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid #d1fae5;
            box-shadow: 0 20px 35px -15px rgba(6, 78, 59, 0.18);
        }
        .icon-wrap {
            width: 4.5rem;
            height: 4.5rem;
            margin: 0 auto 1.25rem;
            border-radius: 9999px;
            background: #ecfdf5;
            color: #065f46;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        h1 {
            margin: 0 0 0.5rem;
            font-size: 1.25rem;
            font-weight: 800;
            color: #022c22;
        }
        p.lead {
            margin: 0 0 1.25rem;
            font-size: 0.875rem;
            line-height: 1.6;
            color: #4b5563;
        }
        .tip {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 1rem;
            padding: 0.9rem 1rem;
            text-align: left;
            margin-bottom: 1.5rem;
        }
        .tip-title {
            margin: 0 0 0.25rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #064e3b;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .tip-body {
            margin: 0;
            font-size: 0.75rem;
            line-height: 1.55;
            color: #065f46;
        }
        .actions {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 0.8rem 1rem;
            border-radius: 0.85rem;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: background-color 0.15s ease;
        }
        .btn-primary {
            background: #065f46;
            color: #ffffff;
        }
        .btn-primary:hover { background: #064e3b; }
        .btn-secondary {
            background: #f3f4f6;
            color: #1f2937;
            border: 1px solid #e5e7eb;
        }
        .btn-secondary:hover { background: #e5e7eb; }
    </style>
</head>
<body>
    <main class="card">
        <div class="icon-wrap" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="2" y1="2" x2="22" y2="22"></line>
                <path d="M8.5 16.5a5 5 0 0 1 7 0"></path>
                <path d="M2 8.82a15 15 0 0 1 4.17-2.65"></path>
                <path d="M10.66 5c4.01-.36 8.14.9 11.34 3.76"></path>
                <path d="M16.85 11.25a10 10 0 0 1 2.22 1.68"></path>
                <path d="M5 13a10 10 0 0 1 5.24-2.76"></path>
                <line x1="12" y1="20" x2="12.01" y2="20"></line>
            </svg>
        </div>

        <h1>Koneksi Internet Terputus</h1>
        <p class="lead">
            Anda sedang berada di mode offline. Pastikan Wi-Fi atau paket data aktif untuk memuat halaman terbaru.
        </p>

        <div class="tip">
            <p class="tip-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 18h6"></path>
                    <path d="M10 22h4"></path>
                    <path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.2 1 2h6c0-.8.4-1.5 1-2A7 7 0 0 0 12 2z"></path>
                </svg>
                Tips Belajar Offline
            </p>
            <p class="tip-body">
                Santri tetap dapat membaca materi Al-Qur'an, doa harian, dan hadist pilihan yang sudah pernah dibuka sebelumnya tanpa koneksi internet.
            </p>
        </div>

        <div class="actions">
            <button type="button" onclick="window.location.reload()" class="btn btn-primary">
                Coba Hubungkan Kembali
            </button>
            @auth('web')
                <a href="{{ route('murid.dashboard') }}" class="btn btn-secondary">
                    Kembali ke Portal Santri
                </a>
            @elseauth('admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    Kembali ke Dashboard Admin
                </a>
            @else
                <a href="{{ route('landing') }}" class="btn btn-secondary">
                    Kembali ke Beranda TPQ
                </a>
            @endauth
        </div>
    </main>
</body>
</html>
