<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengaduan Masyarakat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-coklat: #8B5E3C;
            --secondary-coklat: #A67B5B;
            --bg-body: #FDFCFB;
            --text-dark: #4A3621;
            --text-light: #FDFCFB;
            --border-color: #D7CCC8;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-body);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-dark);
        }

        .login-container {
            display: flex;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(139, 94, 60, 0.15);
            max-width: 900px;
            width: 100%;
            margin: 20px;
            border: 1px solid var(--border-color);
        }

        .login-sidebar {
            background-color: var(--primary-coklat);
            background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=600&q=80');
            background-size: cover;
            background-position: center;
            width: 50%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--text-light);
            position: relative;
        }

        .login-sidebar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(139, 94, 60, 0.85);
        }

        .sidebar-content {
            position: relative;
            z-index: 1;
        }

        .login-box {
            width: 50%;
            padding: 50px;
            background: #fff;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(139, 94, 60, 0.25);
            border-color: var(--secondary-coklat);
        }

        .input-group-text {
            border-radius: 10px;
            background-color: #FAF8F7;
            border: 1px solid var(--border-color);
            border-left: none;
            color: var(--primary-coklat) !important;
        }

        .btn-primary {
            background: var(--primary-coklat);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
            color: var(--text-light);
        }

        .btn-primary:hover {
            background: var(--secondary-coklat);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.3);
        }

        .btn-primary:focus,
        .btn-primary:active {
            background-color: var(--secondary-coklat) !important;
            border-color: var(--secondary-coklat) !important;
            box-shadow: 0 0 0 0.25rem rgba(139, 94, 60, 0.25) !important;
        }

        .register-link {
            color: var(--primary-coklat);
            font-weight: 600;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .login-sidebar {
                display: none;
            }

            .login-box {
                width: 100%;
                padding: 30px;
            }

            .login-container {
                max-width: 450px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-sidebar">
            <div class="sidebar-content">
                <h2 class="fw-bold">Layanan Pengaduan Online</h2>
                <p>Sampaikan aspirasi Anda demi pelayanan publik yang lebih baik dan transparan.</p>
            </div>
        </div>

        <div class="login-box">
            <div class="mb-5">
                <h2 class="fw-bold" style="color: var(--primary-coklat);">Pengaduan<strong
                        style="color: var(--text-dark);">Masyarakat</strong></h2>
                <p class="text-muted small">Silahkan login untuk mengakses layanan</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 small py-2 mb-3">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 small py-2 mb-3">{{ $errors->first() }}</div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <div class="input-group">
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required
                            value="{{ old('username') }}">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                            required>
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    </div>
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>

            <div class="text-center">
                <p class="small text-muted">Belum punya akun? <a href="/register" class="register-link">Daftar
                        sekarang</a></p>
            </div>
        </div>
    </div>

</body>

</html>