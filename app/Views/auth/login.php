<h1>Login</h1>

<?php if ($success = \App\Core\Session::flash('success')): ?>
    <p class="alert alert-success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('/login') ?>">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">

    <label>Password</label>
    <input type="password" name="password">

    <button type="submit">Login</button>
</form>

<p>No account? <a href="<?= url('/register') ?>">Register</a></p>