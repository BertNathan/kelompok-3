<!DOCTYPE html>
<html>
<head>
    <title>Edit Alternatif</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Edit Alternatif</h2>

<form action="/alternatif/update/<?= $alternatif['id_alternatif'] ?>" method="post">

    <div class="mb-3">
        <label>Kode Alternatif</label>

        <input
            type="text"
            name="kode_alternatif"
            class="form-control"
            value="<?= $alternatif['kode_alternatif'] ?>">
    </div>

    <div class="mb-3">
        <label>Nama Tempat Magang</label>

        <input
            type="text"
            name="nama_alternatif"
            class="form-control"
            value="<?= $alternatif['nama_alternatif'] ?>">
    </div>

    <button class="btn btn-warning">
        Update
    </button>

</form>

</div>

</body>
</html>