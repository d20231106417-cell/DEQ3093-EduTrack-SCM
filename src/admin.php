<?php
require __DIR__ . '/bootstrap.php'; require_role('admin');
$users = db()->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll();
page_header('Administration');
echo '<p>Read-only account overview for the prototype. Assessment data should be entered only by authorized staff through a controlled workflow.</p>';
echo '<div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead><tbody>';
foreach ($users as $u) echo '<tr><td>' . e($u['name']) . '</td><td>' . e($u['email']) . '</td><td>' . e($u['role']) . '</td><td>' . e($u['created_at']) . '</td></tr>';
echo '</tbody></table></div>'; page_footer();
