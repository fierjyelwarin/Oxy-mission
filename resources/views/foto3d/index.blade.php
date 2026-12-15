<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Foto 3D — Oxy Mission AR</title>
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
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item logout-btn">↪ Log out</button>
                </form>
            </div>
        </aside>
        <main class="main-content">
            <div class="card">
                <div class="card-header">
                    <div>
                        <p class="card-subtitle">Galeri Render & Marker Model 3D</p>
                        <h2 class="metric-value-sm">Daftar Foto 3D</h2>
                    </div>
                    <a href="{{ route('foto3d.create') }}" class="nav-item active" style="padding:10px 16px;">+ Upload Foto 3D</a>
                </div>

                @if(session('success'))
                    <div class="badge badge-up" style="display:block; padding:12px; margin-bottom:16px;">{{ session('success') }}</div>
                @endif

                <table class="dark-table">
                    <thead>
                        <tr>
                            <th>Preview Foto 3D</th>
                            <th>Judul Model</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fotos as $foto)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $foto->image_path) }}" alt="{{ $foto->title }}" style="width:68px; height:52px; object-fit:cover; border-radius:8px; border:1px solid #2e2e34;">
                            </td>
                            <td class="code-col">{{ $foto->title }}</td>
                            <td><span class="status-pill verified">{{ $foto->category }}</span></td>
                            <td>{{ $foto->description }}</td>
                            <td style="display:flex; gap:8px; align-items:center; height:76px;">
                                <a href="{{ route('foto3d.edit', $foto) }}" class="date-pill" style="text-decoration:none;">Edit</a>
                                <form action="{{ route('foto3d.destroy', $foto) }}" method="POST" onsubmit="return confirm('Hapus foto 3D ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="badge badge-down" style="border:none; cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:24px; color:#8e8e93;">Belum ada foto 3D yang diunggah. Klik "+ Upload Foto 3D" untuk menambahkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>