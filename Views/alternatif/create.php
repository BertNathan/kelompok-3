<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alternatif</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2>Tambah Alternatif</h2>

    <form action="/alternatif/store" method="post">

        <div class="mb-3">
            <label>Kode Alternatif</label>

            <input
                type="text"
                name="kode_alternatif"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Nama Tempat Magang</label>

            <input
                type="text"
                name="nama_alternatif"
                class="form-control">
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>

        <a href="/alternatif" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>