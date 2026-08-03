<h1>All Users</h1>
<a href="<?= url('/users/create') ?>" class="button">+ Add User</a>

<?php if (!empty($success)): ?>
    <p class="alert alert-success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <a href="<?= url('/users/' . $user['id'] . '/edit') ?>">Edit</a>
                <form action="<?= url('/users/' . $user['id'] . '/delete') ?>" method="POST" style="display:inline"
                      onsubmit="return confirm('Delete this user?')">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>