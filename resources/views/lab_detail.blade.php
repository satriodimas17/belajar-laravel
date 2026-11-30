{{-- Dibuat oleh: Dimas Satrio Wicaksono --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 600px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.1); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .row { margin-bottom: 12px; line-height: 1.6; }
        .label { font-weight: bold; width: 160px; display: inline-block; color: #555; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; }
        .hijau { background: #27ae60; } .merah { background: #e74c3c; }
        .btn-kembali { display: inline-block; margin-top: 20px; background: #2c3e50; color: #fff; padding: 8px 16px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h2>{{ $lab['nama_lab'] }}</h2>
    <div class="row"><span class="label">Kode Lab</span>: <b>{{ $lab['kode_lab'] }}</b></div>
    <div class="row"><span class="label">Penanggung Jawab</span>: {{ $lab['penanggung_jawab'] }}</div>
    <div class="row"><span class="label">Kapasitas PC</span>: {{ $lab['kapasitas_pc'] }} unit</div>
    <div class="row"><span class="label">Status</span>:
        @if ($lab['status'] === 'Tersedia')
            <span class="badge hijau">Tersedia</span>
        @else
            <span class="badge merah">Sedang Maintenance</span>
        @endif
    </div>
    <div class="row"><span class="label">Fasilitas</span>: {{ $lab['fasilitas'] }}</div>
    <a class="btn-kembali" href="{{ url('/laboratorium') }}">&laquo; Kembali ke Direktori</a>
</div>
    <div style="text-align:center;margin-top:25px;font-size:12px;color:#888;">Dibuat oleh <b>Dimas Satrio Wicaksono</b></div>
</body>
</html>
