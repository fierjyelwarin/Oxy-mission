<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Account — Oxy Mission AR</title>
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
                        <p class="card-subtitle">Pemantauan Pengguna Unity & Web Admin</p>
                        <h2 class="metric-value-sm">Daftar Account ({{ $users->total() }})</h2>
                    </div>
                    <a href="{{ route('users.create') }}" class="nav-item active" style="padding:10px 16px;">+ Tambah Account</a>
                </div>

                @if(session('success'))
                    <div class="badge badge-up" style="display:block; padding:12px; margin-bottom:16px;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="badge badge-down" style="display:block; padding:12px; margin-bottom:16px;">{{ session('error') }}</div>
                @endif

                <table class="dark-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Perangkat Unity</th>
                            <th>Terakhir Login</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="code-col">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="status-pill verified">{{ $user->device_info ?? 'Web Admin' }}</span></td>
                            <td>{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Belum login via App' }}</td>
                            <td style="display:flex; gap:8px;">
                                <a href="{{ route('users.edit', $user) }}" class="date-pill" style="text-decoration:none;">Edit</a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus account ini?')">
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