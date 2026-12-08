<?php
$db = new Database();
$result = $db->query("SELECT * FROM artikel ORDER BY id DESC");
?>
<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?>
    <p><a href="/Lab10Web/artikel/tambah">+ Tambah Artikel Baru</a></p>
<?php endif; ?>
<table class="data">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Isi</th>
            <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars((string)$row["id"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8") ?></td>
                <?php if (Auth::check()): ?>
                <td>
                    <a href="/Lab10Web/artikel/ubah?id=<?= (int)$row['id'] ?>">Ubah</a> |
                    <a href="/Lab10Web/artikel/hapus?id=<?= (int)$row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data artikel.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
