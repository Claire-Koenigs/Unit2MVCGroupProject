<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
    <link rel="stylesheet" type="text/css" href="/inventoryproject/style.css">
</head>
<body>
<header>
    <h1>Inventory</h1>
    <?php if (isset($_SESSION['page_visits'])) : ?>
        <p>Pages visited this session:
            <?php echo $_SESSION['page_visits']; ?>
        </p>
    <?php endif; ?>
    <?php if (isset($_COOKIE['last_section'])) : ?>
        <p>Last section visited:
            <?php echo htmlspecialchars($_COOKIE['last_section']); ?>
        </p>
    <?php endif; ?>
</header>