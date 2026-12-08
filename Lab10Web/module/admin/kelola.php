<?php
Auth::requireRole("admin");
$db = new Database();
$result = $db->query("SELECT id, nama, email, role FROM users ORDER BY id ASC");
?>
<h2>Halaman Kelola Pengguna (Khusus Admin)</h2>
<p>Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>admin</strong>.</p>
<table class="data">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars((string)$row["id"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
