<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Darurat</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 500px; }
        a.btn { display: inline-block; background: #2c3e50; color: white; padding: 10px 15px;
                border-radius: 5px; text-decoration: none; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Kontak Darurat</h2>
        <p><b>Ambulans Kampus:</b> 0812-3456-7890</p>
        <p><b>Email Klinik:</b> klinik@kampus.ac.id</p>
        <a class="btn" href="{{ url('/klinik') }}">&laquo; Kembali ke Klinik</a>
    </div>
</body>
</html>