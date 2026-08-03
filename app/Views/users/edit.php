<h1>Edit User</h1>

<?php foreach ($errors ?? [] as $err): ?>
    <p class="alert alert-error"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<form method="POST" action="<?= url('/users/' . $user['id']) ?>">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">

    <button type="submit">Save</button>
</form>