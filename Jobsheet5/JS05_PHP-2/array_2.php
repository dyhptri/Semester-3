<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Dosen</title>
    <link rel="stylesheet" href="array2_css.css">
</head>
<body>
    <?php
    $Dosen = [
        'nama' => 'Diyah Ramadhani Putri',
        'domisili' => 'Pasuruan',
        'jenis_kelamin' => 'Perempuan'
    ];
    ?>
    <h2>Data Dosen</h2>
    <table class="tabel-dosen">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Domisili</th>
                <th>Jenis Kelamin</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $Dosen['nama'] ?></td>
                <td><?= $Dosen['domisili'] ?></td>
                <td><?= $Dosen['jenis_kelamin'] ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
