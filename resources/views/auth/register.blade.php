<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pengaduan Masyarakat</title>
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
            padding: 20px 0;
            color: var(--text-dark);
        }

        .register-container {
            display: flex;
            flex-direction: row;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(139, 94, 60, 0.15);
            max-width: 950px;
            width: 100%;
            margin: 20px;
            border: 1px solid var(--border-color);
        }

        .register-box {
            width: 60%;
            padding: 40px 50px;
            background: #fff;
        }

        .register-sidebar {
            background-color: var(--primary-coklat);
            background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=600&q=80');
            background-size: cover;
            background-position: center;
            width: 40%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--text-light);
            position: relative;
        }

        .register-sidebar::before {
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

        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(139, 94, 60, 0.15);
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

        .login-link {
            color: var(--primary-coklat);
            font-weight: 600;
            text-decoration: none;
        }

        .alert-danger {
            background-color: #FFEBEE;
            color: #C62828;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        /* Responsive */
        @media (max-width: 850px) {
            .register-sidebar {
                display: none;
            }

            .register-box {
                width: 100%;
                padding: 30px;
            }

            .register-container {
                max-width: 500px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">
        <div class="register-box">
            <div class="mb-4 text-center text-md-start">
                <h3 class="fw-bold" style="color: var(--primary-coklat);">Daftar Akun</h3>
                <p class="text-muted small">Lengkapi data diri Anda untuk memulai</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">NIK</label>
                        <div class="input-group">
                            <input type="number" name="nik" class="form-control" placeholder="16 Digit NIK" required
                                value="{{ old('nik') }}">
                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTP" required
                                value="{{ old('nama') }}">
                            <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <input type="text" name="username" class="form-control" placeholder="Username" required
                                value="{{ old('username') }}">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <div class="input-group">
                            <input type="number" name="telp" class="form-control" placeholder="08xxxx" required
                                value="{{ old('telp') }}">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter"
                                required>
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted">Sudah punya akun? <a href="/login" class="login-link">Login di sini</a></p>
            </div>
        </div>

        <div class="register-sidebar">
            <div class="sidebar-content">
                <h2 class="fw-bold mb-3">Bergabunglah Dengan Kami</h2>
                <p>Jadilah bagian dari masyarakat yang aktif. Laporkan kendala di sekitar Anda dan pantau
                    penyelesaiannya dengan mudah.</p>
            </div>
        </div>
    </div>

</body>

</html>