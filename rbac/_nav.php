<?php $role = $_SESSION['role'] ?? ''; ?>
<div class="bar">
  <span>Halo, <b><?= e($_SESSION['user'] ?? '') ?></b> (<?= e($role) ?>)</span>
  <nav>
    <a href="beranda.php">Beranda</a>
    <?php if (in_array($role, ['admin', 'editor'], true)): ?><a href="editor.php">Editor</a><?php endif; ?>
    <?php if ($role === 'admin'): ?><a href="admin.php">Admin</a><?php endif; ?>
    <a href="logout.php">Logout</a>
  </nav>
</div>
