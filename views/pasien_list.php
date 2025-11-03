<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien</title>
</head>
<body>
    <h2>Data Pasien</h2>
    <a href="?action=add">+ Tambah Pasien</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>No</th><th>Nama</th><th>Umur</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php foreach ($pasiens as $i => $p): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($p['nama']) ?></td>
            <td><?= htmlspecialchars($p['umur']) ?></td>
            <td><?= htmlspecialchars($p['alamat']) ?></td>
            <td>
                <a href="?action=edit&id=<?= $p['id'] ?>">Edit</a> |
                <a href="?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
