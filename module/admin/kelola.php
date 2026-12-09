<?php
Auth::requireRole("admin");

$db = new Database();
$result = $db->query("SELECT id, nama, email, role FROM users ORDER BY id ASC");
$users = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$db->close();
?>

<h2>Halaman Pengelolaan Admin</h2>
<p>Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>admin</strong>.</p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u["id"] ?></td>
                <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>