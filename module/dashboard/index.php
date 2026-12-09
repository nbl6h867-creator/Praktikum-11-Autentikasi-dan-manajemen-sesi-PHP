<?php $user = Auth::user(); ?>

<h2>Dashboard Pengguna</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong></p>

<p>
    <a class="btn" href="/Lab10Web_php_oop/profil/index">Lihat Profil</a>
    <a class="btn btn-danger" href="/Lab10Web_php_oop/auth/logout">Logout</a>
</p>