<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<p>
    <a href="/Lab10Web/profil/index">Lihat Profil</a> |
    <a href="/Lab10Web/artikel/index">Kelola Artikel</a> |
    <a href="/Lab10Web/auth/logout">Logout</a>
</p>
