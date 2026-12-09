<?php $user = Auth::user(); ?>

<h2>Profil Akun Saya</h2>
<table style="max-width: 500px;">
    <tr>
        <th style="width: 160px;">ID Pengguna</th>
        <td><?= (int) $user["id"] ?></td>
    </tr>
    <tr>
        <th>Nama Lengkap</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Role / Hak Akses</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>