<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISP Sales Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">ISP Ngebut</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link" href="/paket">Daftar Paket</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
    {{-- TAMBAH SWEEET ALERT MULAI DARI SESI 3 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('sukses'))
    <script>
        Swal.fire({
            title: 'Berhasil!'
            , text: "{{ session('sukses') }}"
            , icon: 'success'
            , confirmButtonColor: '#0d6efd', // Warna biru serasi dengan Bootstrap
            timer: 3000 // Otomatis hilang dalam 3 detik
        });

    </script>
    @endif
</body>
</html>
