<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — KKG Saaj</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2d5016, #4a7c2e);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #2d5016, #4a7c2e);
            color: white;
            text-align: center;
            padding: 40px 30px;
        }
        .form-control:focus {
            border-color: #4a7c2e;
            box-shadow: 0 0 0 0.2rem rgba(74,124,46,0.15);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-11">
                <div class="login-card">
                    <div class="login-header">
                        <img src="{{ asset('images/kkg-logo.png') }}" alt="KKG Saaj Logo" style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid #d4a017; margin-bottom: 8px;">
                        <h4 class="fw-bold mt-2 mb-0">Kisan Khidmat Ghar</h4>
                        <p class="mb-0" style="color: #d4a017;">Saaj — Admin Panel</p>
                    </div>
                    <div class="p-4 p-md-5">
                        @if($errors->any())
                        <div class="alert alert-danger d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                        @endif
                        <form action="{{ route('admin.login.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="bi bi-envelope"></i> Email</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="admin@kkg.local" value="{{ old('email') }}" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold"><i class="bi bi-lock"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-lg text-white" style="background: #2d5016;"><i class="bi bi-box-arrow-in-right"></i> Login</button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <a href="{{ route('home') }}" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Back to Website</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
