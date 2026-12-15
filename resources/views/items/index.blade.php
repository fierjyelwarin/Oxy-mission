<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola AR Markers — Oxy Mission</title>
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
                <a href="{{ route('items.create') }}" class="nav-item">🧊 Tambah Marker</a>
            </nav>
        </aside>
        <main class="main-content">
            <div class="card">
                <div class="card-header">
                    <div>
                        <p class="card-subtitle">Vuforia Image Target Database</p>
                        <h2 class="metric-value-sm">Daftar AR Markers & Modul 3D</h2>
                    </div>
                    <a href="{{ route('items.create') }}" class="nav-item active" style="padding:10px 16px;">+ Tambah Marker</a>
                </div>

                @if(session('success'))
                    <div class="badge badge-up" style="display:block; padding:12px; margin-bottom:16px;">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="dark-table">
                    <thead>
                        <tr>
                            <th>Judul Marker / Modul</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Versi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr>
                            <td class="code-col">{{ $item->title }}</td>
                            <td><span class="status-pill verified">{{ $item->category->name }}</span></td>
                            <td>{{ $item->description }}</td>
                            <td>v{{ $item->stock }}.0</td>
                            <td style="display:flex; gap:8px;">
                                <a href="{{ route('items.edit', $item) }}" class="date-pill" style="text-decoration:none;">Edit</a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus marker ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="badge badge-down" style="border:none; cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>