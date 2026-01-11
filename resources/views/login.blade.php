<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Aplikasi Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> {{-- SweetAlert2 --}}
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        .login-container {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            border-radius: 1rem;
            max-width: 900px;
            width: 90%;
            display: flex;
            overflow: hidden;
        }
        .login-image {
            flex: 1;
            min-height: 450px;
        }
        .login-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .login-form {
            flex: 1;
            padding: 3rem 2.5rem;
            color: #333;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form h4 {
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }
        input.form-control {
            padding-left: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #ddd;
            height: 45px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input.form-control:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 8px rgba(102,126,234,0.6);
        }
        .btn-primary {
            background-color: #667eea;
            border: none;
            padding: 10px 0;
            font-size: 1.2rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease;
            width: 100%;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #5a67d8;
        }
        p.footer {
            text-align: center;
            margin-top: 1rem;
            color: #555;
            font-size: 0.9rem;
        }
        @media(max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 400px;
            }
            .login-image {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-image">
            <img src="{{ asset('img/login.jpg') }}" alt="Login Image" loading="lazy">
        </div>

        <form method="POST" action="{{ url('/login') }}" class="login-form">
            @csrf

            <h4>Selamat Datang</h4>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required />
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required />
                <div class="form-check mt-2">
                    <input type="checkbox" class="form-check-input" id="showPassword" />
                    <label class="form-check-label" for="showPassword">Lihat Password</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>

            <p class="footer">&copy; {{ date('Y') }} Aplikasi Transaksi</p>
        </form>
    </div>

    <script>
        // Show/Hide password
        const passwordInput = document.getElementById('password');
        const showPasswordCheckbox = document.getElementById('showPassword');
        showPasswordCheckbox.addEventListener('change', function() {
            passwordInput.type = this.checked ? 'text' : 'password';
        });

        // SweetAlert Notifikasi
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#667eea'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ $errors->first() }}',
                confirmButtonColor: '#667eea'
            });
        @endif
    </script>
</body>
</html>
