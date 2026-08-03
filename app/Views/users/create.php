<h1>Add User</h1>

<?php foreach ($errors ?? [] as $err): ?>
    <p class="alert alert-error"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<form method="POST" action="<?= url('/users') ?>">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">

    <label>Password</label>
    <input type="password" name="password">

    <button type="submit">Create</button>
</form>