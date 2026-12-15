<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Foto 3D — Oxy Mission AR</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="brand"><div class="brand-logo"></div><span>Oxy Mission</span></div>
            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item">⊞ Overview</a>
                <a href="{{ route('users.index') }}" class="nav-item">👥 CRUD Account</a>
                <a href="{{ route('foto3d.index') }}" class="nav-item active">🧊 CRUD Foto 3D</a>
            </nav>
        </aside>
        <main class="main-content">
            <div class="card" style="max-width:580px;">
                <div class="card-header"><h2 class="metric-value-sm">Upload Foto Model 3D</h2></div>
                <form action="{{ route('foto3d.store') }}" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:14px;">
                    @csrf
                    <div>
                        <label class="card-subtitle">Judul Model 3D</label>
                        <input type="text" name="title" required class="search-box" style="color:#fff; width:100%;" placeholder="Contoh: Paru-paru & Alveolus 3D">
                    </div>
                    <div>
                        <label class="card-subtitle">Kategori</label>
                        <select name="category" class="search-box" style="color:#fff; width:100%;">
                            <option value="Organ Respirasi 3D" style="background:#161618;">Organ Respirasi 3D</option>
                            <option value="Simulasi Asma & Rokok" style="background:#161618;">Simulasi Asma & Rokok</option>
                            <option value="Karakter & Lab 360" style="background:#161618;">Karakter & Lab 360</option>
                        </select>
                    </div>
                    <div>
                        <label class="card-subtitle">File Foto / Render 3D (JPG/PNG/WEBP, Maks 4MB)</label>
                        <input type="file" name="image" accept="image/*" required class="search-box" style="color:#fff; width:100%;">
                    </div>
                    <div>
                        <label class="card-subtitle">Deskripsi</label>
                        <textarea name="description" rows="3" class="search-box" style="color:#fff; width:100%;" placeholder="Keterangan model 3D..."></textarea>
                    </div>
                    <button type="submit" class="nav-item active" style="border:none; cursor:pointer; justify-content:center;">Upload Foto 3D</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>