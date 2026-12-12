<?php include '../view/user_controller_header.php'; ?>
<main>
    <h1>Login</h1>
    <div class="form">
        <form action="actions.php" method="post">
            <input type="hidden" name="action" value="login">

            <label>Email</label>
            <input type="email" name="email" required>
            <br>

            <label>Password:</label>
            <input type="password" name="password" required>
            <br>

            <button type="submit">Sign in</button>
            <br>
        </form>
    </div>
    <p><a href="actions.php?action=register_form">Create an account</a></p>
</main>
<?php include '../view/footer.php'; ?>