<!DOCTYPE html>
<html>
<head>
    <title>Data Kriteria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Data Kriteria</h2>

<a href="/dashboard"
   class="btn btn-secondary mb-3">
   Kembali
</a>

<table class="table table-bordered">

<thead>
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama Kriteria</th>
    <th>Bobot</th>
    <th>Atribut</th>
</tr>
</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($kriteria as $k): ?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= $k['kode_kriteria'] ?></td>
    <td><?= $k['nama_kriteria'] ?></td>
    <td><?= $k['bobot'] ?></td>
    <td><?= $k['atribut'] ?></td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</body>
</html>