<!DOCTYPE html>
<html>
<head>
    <title>Data Penilaian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Matriks Penilaian</h2>

<a href="/dashboard" class="btn btn-secondary mb-3">
    Kembali
</a>

<form action="/penilaian/store" method="post">

<table class="table table-bordered">

<thead>
<tr>

    <th>Alternatif</th>

    <?php foreach($kriteria as $k): ?>
        <th><?= $k['kode_kriteria'] ?></th>
    <?php endforeach; ?>

</tr>
</thead>

<tbody>

<?php foreach($alternatif as $a): ?>

<tr>

    <td><?= $a['nama_alternatif'] ?></td>

    <?php foreach($kriteria as $k): ?>

    <td>
        <input
    type="number"
    min="1"
    max="5"
    name="nilai[<?= $a['id_alternatif'] ?>][<?= $k['id_kriteria'] ?>]"
    class="form-control"
    required>
    </td>

    <?php endforeach; ?>

</tr>

<?php endforeach; ?>

</tbody>

</table>
<button type="submit" class="btn btn-primary">
    Simpan Penilaian
</button>

</form>

</div>

</body>
</html>