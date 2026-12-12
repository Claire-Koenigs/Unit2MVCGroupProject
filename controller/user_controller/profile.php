<?php include '../view/header.php'; ?>

<main>
    <h2>Your account</h2>

    <form action="actions.php" method="post">
        <input type="hidden" name="action" value="update_profile">

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        <br>

        <button type="submit">Save changes</button>
    </form>
</main>

<?php include '../view/footer.php'; ?>