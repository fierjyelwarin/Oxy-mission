<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Account — Oxy Mission AR</title>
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
                <div class="card-header"><h2 class="metric-value-sm">Tambah Account Baru</h2></div>
                <form action="{{ route('users.store') }}" method="POST" style="display:flex; flex-direction:column; gap:14px;">
                    @csrf
                    <div>
                        <label class="card-subtitle">Nama Lengkap</label>
                        <input type="text" name="name" required class="search-box" style="color:#fff; width:100%;" placeholder="Contoh: Alena Putri">
                    </div>
                    <div>
                        <label class="card-subtitle">Email</label>
                        <input type="email" name="email" required class="search-box" style="color:#fff; width:100%;" placeholder="alena@gmail.com">
                    </div>
                    <div>
                        <label class="card-subtitle">Password</label>
                        <input type="password" name="password" required class="search-box" style="color:#fff; width:100%;" placeholder="Minimal 6 karakter">
                    </div>
                    <button type="submit" class="nav-item active" style="border:none; cursor:pointer; justify-content:center;">Simpan Account</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>