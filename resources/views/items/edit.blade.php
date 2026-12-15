<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit AR Marker — Oxy Mission</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="brand"><div class="brand-logo"></div><span>Oxy Mission</span></div>
            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item">⊞ Overview</a>
                <a href="{{ route('items.index') }}" class="nav-item active">◫ AR Markers</a>
            </nav>
        </aside>
        <main class="main-content">
            <div class="card" style="max-width:640px;">
                <div class="card-header">
                    <h2 class="metric-value-sm">Edit AR Marker</h2>
                </div>
                <form action="{{ route('items.update', $item) }}" method="POST" style="display:flex; flex-direction:column; gap:14px;">
                    @csrf @method('PUT')
                    <div>
                        <label class="card-subtitle">Kategori Modul</label>
                        <select name="category_id" class="search-box" style="color:#fff; width:100%;">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }} style="background:#161618;">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="card-subtitle">Nama Marker / Organ 3D</label>
                        <input type="text" name="title" value="{{ $item->title }}" required class="search-box" style="color:#fff; width:100%;">
                    </div>
                    <div>
                        <label class="card-subtitle">Deskripsi Edukasi</label>
                        <textarea name="description" rows="3" class="search-box" style="color:#fff; width:100%;">{{ $item->description }}</textarea>
                    </div>
                    <input type="hidden" name="stock" value="{{ $item->stock }}">
                    <input type="hidden" name="price" value="{{ $item->price }}">
                    <button type="submit" class="nav-item active" style="border:none; cursor:pointer; justify-content:center;">Update Marker AR</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>