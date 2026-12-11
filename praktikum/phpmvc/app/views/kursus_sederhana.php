<!DOCTYPE html>
<html>
<head>
    <title>Data Kursus</title>
</head>
<body>

    <h1>Daftar Kursus</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Kategori</th>
            <th>Nama</th>
            <th>Deskripsi</th>
        </tr>

        <?php foreach ($data['kursus_sederhana'] as $data): ?>

        <tr>
            <td><?= htmlspecialchars($data['id']) ?></td>
            <td><?= htmlspecialchars($data['nama_kategori']) ?></td>
            <td><?= htmlspecialchars($data['deskripsi']) ?></td>
            <td><?= htmlspecialchars($data['status']) ?></td>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>