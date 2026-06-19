<!DOCTYPE html>
<html>
<head>
    <title>Hasil Ranking MOORA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Hasil Ranking MOORA</h2>

<a href="/dashboard" class="btn btn-secondary mb-3">
    Kembali
</a>

<table class="table table-bordered">

<thead class="table-dark">
<tr>
    <th>Ranking</th>
    <th>Tempat Magang</th>
    <th>Nilai Yi</th>
</tr>
</thead>

<tbody>

<?php $rank = 1; ?>

<?php foreach($hasil as $h): ?>

<tr <?= $rank == 1 ? 'class="table-success"' : '' ?>>

<td><?= $rank++ ?></td>

<td><?= $h['alternatif'] ?></td>

<td><?= round($h['yi'],4) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<div class="alert alert-success">

    <h5>Rekomendasi Tempat Magang Terbaik</h5>

    <strong><?= $hasil[0]['alternatif'] ?></strong>

    dengan nilai Yi

    <strong><?= round($hasil[0]['yi'],4) ?></strong>

</div>

</div>

</body>
</html>