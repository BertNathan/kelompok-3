<!DOCTYPE html>
<html>
<head>
    <title>Data Alternatif</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2>Data Alternatif</h2>

    
    <a href="/dashboard" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <a href="/alternatif/create"
   class="btn btn-primary mb-3">
   + Tambah Alternatif
</a>
    <table class="table table-bordered">

        <thead>
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Nama Tempat Magang</th>
        <th>Aksi</th>
    </tr>
</thead>

        <tbody>

        <?php $no=1; ?>

        <?php foreach($alternatif as $a): ?>

        <tr>
    <td><?= $no++ ?></td>
    <td><?= $a['kode_alternatif'] ?></td>
    <td><?= $a['nama_alternatif'] ?></td>

    <td>

    <a href="/alternatif/edit/<?= $a['id_alternatif'] ?>"
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="/alternatif/delete/<?= $a['id_alternatif'] ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus data ini?')">
       Hapus
    </a>

</td>
</tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
</html>