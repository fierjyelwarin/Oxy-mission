<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Account — Oxy Mission AR</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="brand"><div class="brand-logo"></div><span>Oxy Mission</span></div>
            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item">⊞ Overview</a>
                <a href="{{ route('users.index') }}" class="nav-item active">👥 CRUD Account</a>
                <a href="{{ route('foto3d.index') }}" class="nav-item">🧊 CRUD Foto 3D</a>
            </nav>
        </aside>
        <main class="main-content">
            <div class="card" style="max-width:560px;">
                <div class="card-header"><h2 class="metric-value-sm">Edit Account</h2></div>
                <form action="{{ route('users.update', $user) }}" method="POST" style="display:flex; flex-direction:column; gap:14px;">
                    @csrf @method('PUT')
                    <div>
                        <label class="card-subtitle">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" required class="search-box" style="color:#fff; width:100%;">
                    </div>
                    <div>
                        <label class="card-subtitle">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" required class="search-box" style="color:#fff; width:100%;">
                    </div>
                    <div>
                        <label class="card-subtitle">Password Baru (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="search-box" style="color:#fff; width:100%;" placeholder="•••••••">
                    </div>
                    <button type="submit" class="nav-item active" style="border:none; cursor:pointer; justify-content:center;">Update Account</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>