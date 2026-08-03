<h1>Register</h1>

<?php foreach ($errors ?? [] as $err): ?>
    <p class="alert alert-error"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<form method="POST" action="<?= url('/register') ?>">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">

    <label>Password</label>
    <input type="password" name="password">

    <label>Confirm Password</label>
    <input type="password" name="confirm_password">

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="<?= url('/login') ?>">Login</a></p>