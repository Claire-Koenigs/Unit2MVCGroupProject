<?php include '../view/header.php'; ?>
<main>
    <h1>Add Category</h1>
    <div class="form">
    <form action="actions.php" method="post">
        <input type="hidden" name="action" value="add_category">

        <label>Category Name:</label>
        <input type="text" name="categoryName" required>
        <br>

        <label>Category Description:</label>
        <input type="text" name="categoryDescription" required>
        <br>

        <label>&nbsp;</label>
        <input type="submit" value="Add Category">
        <br>
    </form>
    </div>
    <p><a href="actions.php?action=list_categories" class="button">Cancel</a></p>
</main>
<?php include '../view/footer.php'; ?>
