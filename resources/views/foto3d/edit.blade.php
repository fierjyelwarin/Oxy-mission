<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Foto 3D — Oxy Mission AR</title>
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
                <div class="card-header"><h2 class="metric-value-sm">Edit Foto Model 3D</h2></div>
                <form action="{{ route('foto3d.update', $foto3d) }}" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:14px;">
                    @csrf @method('PUT')
                    <div>
                        <label class="card-subtitle">Judul Model 3D</label>
                        <input type="text" name="title" value="{{ $foto3d->title }}" required class="search-box" style="color:#fff; width:100%;">
                    </div>
                    <div>
                        <label class="card-subtitle">Kategori</label>
                        <select name="category" class="search-box" style="color:#fff; width:100%;">
                            <option value="Organ Respirasi 3D" {{ $foto3d->category == 'Organ Respirasi 3D' ? 'selected' : '' }} style="background:#161618;">Organ Respirasi 3D</option>
                            <option value="Simulasi Asma & Rokok" {{ $foto3d->category == 'Simulasi Asma & Rokok' ? 'selected' : '' }} style="background:#161618;">Simulasi Asma & Rokok</option>
                            <option value="Karakter & Lab 360" {{ $foto3d->category == 'Karakter & Lab 360' ? 'selected' : '' }} style="background:#161618;">Karakter & Lab 360</option>
                        </select>
                    </div>
                    <div>
                        <label class="card-subtitle">Ganti Foto 3D (Biarkan kosong jika tidak diganti)</label>
                        <input type="file" name="image" accept="image/*" class="search-box" style="color:#fff; width:100%;">
                    </div>
                    <div>
                        <label class="card-subtitle">Deskripsi</label>
                        <textarea name="description" rows="3" class="search-box" style="color:#fff; width:100%;">{{ $foto3d->description }}</textarea>
                    </div>
                    <button type="submit" class="nav-item active" style="border:none; cursor:pointer; justify-content:center;">Update Foto 3D</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>