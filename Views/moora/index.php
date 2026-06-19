<!DOCTYPE html>
<html>
<head>
    <title>Perhitungan MOORA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2>Perhitungan MOORA</h2>

    <a href="/dashboard" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <div class="alert alert-success">
        Data berhasil diambil dari database.
    </div>

    <h4>Matriks Keputusan</h4>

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

            <td><?= $a['kode_alternatif'] ?></td>

            <?php foreach($kriteria as $k): ?>

                <td>

                    <?= $matriks[$a['id_alternatif']]
                                 [$k['id_kriteria']] ?? 0 ?>

                </td>

            <?php endforeach; ?>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<hr>

<h4>Normalisasi MOORA</h4>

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

    <td><?= $a['kode_alternatif'] ?></td>

    <?php foreach($kriteria as $k): ?>

    <td>

        <?= round(
            $normalisasi[$a['id_alternatif']]
                         [$k['id_kriteria']],
            4
        ) ?>

    </td>

    <?php endforeach; ?>

</tr>

<?php endforeach; ?>

</tbody>

</table>
<hr>

<h4>Matriks Terbobot</h4>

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

<td><?= $a['kode_alternatif'] ?></td>

<?php foreach($kriteria as $k): ?>

<td>

<?= round(
    $terbobot[$a['id_alternatif']]
             [$k['id_kriteria']],
    4
) ?>

</td>

<?php endforeach; ?>

</tr>

<?php endforeach; ?>

</tbody>

</table>
<hr>


<h4>Nilai Yi</h4>

<table class="table table-bordered">

<thead>
<tr>
    <th>Alternatif</th>
    <th>Nilai Yi</th>
</tr>
</thead>

<tbody>

<?php foreach($hasil as $h): ?>

<tr>

    <td><?= $h['alternatif'] ?></td>

    <td><?= round($h['yi'],4) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</body>
</html>