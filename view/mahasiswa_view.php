<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Daftar Mahasiswa</h2>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

    <?php foreach ($mahasiswa as $mhs): ?>
    <tr>
        <td><?php echo $mhs['nama']; ?></td>
        <td><?php echo $mhs['nim']; ?></td>
        <td><?php echo $mhs['jurusan']; ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>