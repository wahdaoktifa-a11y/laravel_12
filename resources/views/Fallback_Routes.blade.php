<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        /* Menggunakan font sistem yang bersih */
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #2d3436;
        }

        .card {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
            max-width: 450px;
            width: 90%;
        }

        .error-code {
            font-size: 8rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }

        .title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 1rem 0 0.5rem 0;
            color: #1e293b;
        }

        .message {
            font-size: 1rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .divider {
            height: 2px;
            width: 50px;
            background: #e2e8f0;
            margin: 0 auto 1.5rem auto;
        }

        .footer {
            font-size: 0.8rem;
            color: #94a3b8;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1 class="error-code">404</h1>
        <div class="divider"></div>
        <h2 class="title">Halaman Tidak Ditemukan</h2>
        <p class="message">
            Mohon maaf, alamat URL yang Anda tuju tidak tersedia atau telah dihapus dari sistem kami.
        </p>
        
        <p class="footer">
            &copy; {{ date('Y') }} Informatika UTS - Sistem Rental
        </p>
    </div>

</body>
</html>