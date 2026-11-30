{{-- Dibuat oleh: Dimas Satrio Wicaksono --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .box { max-width: 650px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        .badge { padding: 4px 10px; border-radius: 12px; color: #fff; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-orange { background: #e67e22; } .bg-hijau { background: #27ae60; }
        .menu-box { margin-top: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; }
        .btn { display: inline-block; padding: 8px 14px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 5px; margin-right: 10px; font-size: 14px; }
        .btn-logout { background: #e74c3c; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p>
        Email: <b>{{ Auth::user()->email }}</b><br>
        Role:
        @if (Auth::user()->role === 'pustakawan')
            <span class="badge bg-orange">Pustakawan</span>
        @else
            <span class="badge bg-hijau">Anggota</span>
        @endif
    </p>

    <div class="menu-box">
        <h4>Navigasi:</h4>
        <a href="{{ url('/perpus/kelola-buku') }}" class="btn">Kelola Buku</a>
        <a href="{{ url('/perpus/pinjam-buku') }}" class="btn">Pinjam Buku</a>
    </div>

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</div>
    <div style="text-align:center;margin-top:25px;font-size:12px;color:#888;">Dibuat oleh <b>Dimas Satrio Wicaksono</b></div>
</body>
</html>
