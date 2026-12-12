<?php include '../view/user_controller_header.php'; ?>
<main>
    <h1>Create account</h1>

    <form action="actions.php" method="post">
        <input type="hidden" name="action" value="register">

        <label>Email</label>
        <input type="email" name="email" required>
        <br>

        <label>Password</label>
        <input type="password" name="password" required>
        <p>At least 8 characters, with uppercase, lowercase, a number, and a symbol.</p>
        <br>

        <button type="submit">Create account</button>
    </form>

    <p>Already have an account?</p>
    <p><a href="actions.php?action=login_form">Log in</a></p>
</main>
<?php include '../view/footer.php'; ?>