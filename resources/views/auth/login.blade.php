<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin PLN DeskBoard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f4f9fb;
        height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .navbar {
        background-color: #14A2BA;
    }

    .navbar-brand {
        color: #fff;
        font-weight: 700;
        display: flex;
        align-items: center;
    }

    .navbar-brand img {
        height: 40px;
        margin-right: 10px;
    }

    .login-section {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-box {
        background-color: #fff;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
    }

    .login-box h4 {
        font-weight: 600;
        margin-bottom: 20px;
        color: #125D72;
    }

    .form-control {
        font-size: 14px;
        padding: 8px 10px;
    }

    .btn-primary {
        background-color: #14A2BA;
        border-color: #14A2BA;
    }

    .btn-primary:hover {
        background-color: #125D72;
        border-color: #125D72;
    }

    footer {
        background-color: #14A2BA;
        color: #fff;
        text-align: center;
        padding: 12px 0;
        font-size: 14px;
    }

    .alert {
        margin-bottom: 15px;
    }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <span class="navbar-brand">
                <i class="fas fa-bolt me-2"></i>
                PLN DeskBoard - Admin Login
            </span>
        </div>
    </nav>

    <!-- Login Form -->
    <section class="login-section">
        <div class="login-box">
            <h4 class="text-center">Login Admin</h4>

            @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus
                        value="{{ old('username') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Login</button>
                <!-- <div class="text-center mt-3">
                <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">Register</a>
            </div> -->
            </form>
            <div class="mt-3 text-center">
                <small>&copy; 2025 Tiara Marwiah. Website ini dibuat hanya untuk PT. PLN Persero ULP Dumai Kota</small>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>

</html>