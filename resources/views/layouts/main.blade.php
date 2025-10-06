<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi RFID</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }
        .sidebar {
            height: 100vh;
            background-color: #55AEF7;
            color: white;
            padding: 20px;
            position: fixed;
            width: 230px;
        }
        .sidebar h4 {
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 8px;
            transition: 0.2s;
        }
        .sidebar a:hover {
            background-color: #55AEF7;
        }
        .main-content {
            margin-left: 250px;
            padding: 25px;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <h4>📘 RFID Absensi</h4>
            <a href="#">🏠 Dashboard</a>
            <a href="#">👩‍🎓 Data Siswa</a>
            <a href="#">🏫 Data Kelas</a>
            <a href="#">📝 Absensi</a>
            <a href="#">📊 Laporan</a>
            <a href="#">⚙ Pengaturan</a>
        </div>

        <!-- Konten Utama -->
        <div class="main-content flex-grow-1">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS Bundle (WAJIB agar modal berfungsi) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
