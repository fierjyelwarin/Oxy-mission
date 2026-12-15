<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Oxy Mission AR</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body style="display:grid; place-items:center; min-height:100vh; background:radial-gradient(circle at 80% 10%, rgba(245,158,11,0.18), transparent 40%), #0b0b0c;">
    <div class="card" style="width:100%; max-width:400px; padding:32px;">
        <div class="brand" style="padding:0 0 20px; justify-content:center;">
            <div class="brand-logo"></div>
            <span>Oxy Mission Admin</span>
        </div>

        @if($errors->any())
            <div class="badge badge-down" style="display:block; padding:10px; margin-bottom:16px; text-align:center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" style="display:flex; flex-direction:column; gap:16px;">
            @csrf
            <div>
                <label class="card-subtitle">Email Admin</label>
                <input type="email" name="email" value="{{ old('email', 'admin@gmail.com') }}" required class="search-box" style="color:#fff; width:100%;">
            </div>
            <div>
                <label class="card-subtitle">Password</label>
                <input type="password" name="password" value="1234567" required class="search-box" style="color:#fff; width:100%;">
            </div>
            <button type="submit" class="nav-item active" style="border:none; cursor:pointer; justify-content:center; padding:12px;">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>