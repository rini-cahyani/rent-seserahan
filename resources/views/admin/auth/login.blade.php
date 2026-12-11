
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TwinsArt</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
            background:
                linear-gradient(
                    rgba(250, 246, 243, .48),
                    rgba(250, 246, 243, .48)
                ),
                url("{{ asset('image/bg-login.jpeg') }}")
                center 80% / cover no-repeat fixed;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* LOGIN CARD */
        .login-card {
            width: 100%;
            max-width: 360px;
            background: rgba(255, 255, 255, .97);
            padding: 30px 32px;
            border: 1px solid #eee4df;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(65, 45, 45, .10);
        }

        /* LOGO */
        .login-logo {
            width: 115px;
            height: 60px;
            object-fit: contain;
            display: block;
            margin: 0 auto 15px;
        }

        /* JUDUL */
        .login-title {
            color: #493b3d;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 6px;
        }

        .login-subtitle {
            color: #96888a;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
            margin-bottom: 23px;
        }

        /* FORM */
        .form-label {
            color: #59474a;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 7px;
        }

        .form-control {
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid #e8deda;
            border-radius: 8px;
            background: #fdfbfa;
            font-size: 12px;
        }

        .form-control:focus {
            border-color: #bd858d;
            box-shadow: 0 0 0 3px rgba(189, 133, 141, .12);
            background: #fff;
        }

        /* TOMBOL LOGIN */
        .btn-login {
            width: 100%;
            margin-top: 8px;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: #bd858d;
            color: white;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-login:hover {
            background: #a96f79;
            color: white;
        }

        /* FOOTER */
        .login-footer {
            margin-top: 22px;
            padding-top: 15px;
            border-top: 1px solid #f0e8e5;
            text-align: center;
            color: #aa9998;
            font-size: 9px;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-card {
                max-width: 340px;
                padding: 28px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <img
            src="{{ asset('image/logo twinsart.png') }}"
            alt="Logo TwinsArt"
            class="login-logo"
        >

        <h1 class="login-title">Selamat Datang</h1>

        <p class="login-subtitle">
            Silakan masuk untuk mengakses panel admin TwinsArt.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-login">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="login-footer">
            © {{ date('Y') }} TwinsArt Florist & Gift. All rights reserved.
        </div>

    </div>

</body>
</html>
