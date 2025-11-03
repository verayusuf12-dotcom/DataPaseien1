<!DOCTYPE html>
<html>
<head><title>Edit Pasien</title></head>
<body>
    <h2>Edit Pasien</h2>
    <form method="POST">
        Nama: <input type="text" name="nama" value="<?= htmlspecialchars($pasien['nama']) ?>" required><br><br>
        Umur: <input type="number" name="umur" value="<?= htmlspecialchars($pasien['umur']) ?>" required><br><br>
        Alamat: <input type="text" name="alamat" value="<?= htmlspecialchars($pasien['alamat']) ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
