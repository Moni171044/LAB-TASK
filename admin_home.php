<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?> (Admin)</p>
    <p>Simple admin UI — you can extend this area to manage users or content.</p>

    <h3>Registered users</h3>
    <?php
    $res = $mysqli->query('SELECT id, fullname, email, role, created_at FROM users ORDER BY id DESC');
    if ($res && $res->num_rows > 0): ?>
      <table class="datatable">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
        <tbody>
          <?php while ($r = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $r['id'] ?></td>
              <td><?= htmlspecialchars($r['fullname']) ?></td>
              <td><?= htmlspecialchars($r['email']) ?></td>
              <td><?= $r['role'] ?></td>
              <td><?= $r['created_at'] ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No users found.</p>
    <?php endif; ?>

    <p><a class="btn" href="logout.php">Logout</a></p>
  </div>
</body>
</html>

