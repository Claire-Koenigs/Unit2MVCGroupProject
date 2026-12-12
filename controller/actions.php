<?php
session_start();

require('../model/database.php');
require('../model/product_db.php');
require('../model/category_db.php');
require('../model/user_db.php');

$action = filter_input(INPUT_POST, 'action');
if ($action == NULL)
{
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL)
    {
        $action = 'register_form';
    }
}
$publicActions = [
    'register_form',
    'register',
    'login_form',
    'login',
    'logout'
];
if (!in_array($action, $publicActions, true) && empty($_SESSION['user_id']))
{
    header('Location: actions.php?action=login_form');
    exit;
}

if ($action == 'register_form')
{
    include('../controller/user_controller/user_register.php');
}
else if ($action == 'login_form')
{
    include('../controller/user_controller/user_login.php');
}
else if ($action == 'register')
{
    $email = filter_input(INPUT_POST, 'email');
    $password = filter_input(INPUT_POST, 'password');
    $passwordPattern = '/\A(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}\z/';
    if ($email == NULL || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match($passwordPattern, $password))
    {
        $error = "Enter a valid email. Passwords need at least 8 characters, including uppercase, lowercase, a number, and a symbol.";
        include('../errors/error.php');
    }
    else
    {
        try
        {
            $userId = add_user($email, $password);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$userId;
            $_SESSION['email'] = $email;
            header("Location: actions.php?action=list_products");
            exit;
        }
        catch (PDOException $exception)
        {
            $error = "That email may already be registered. Try another email.";
            include('../errors/error.php');
        }
    }
}
else if ($action == 'login')
{
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $user = is_valid_user_login($email, $password);
    if ($user)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['email'] = $user['email'];
        header('Location: actions.php?action=list_products');
        exit;
    }
    $error = 'Invalid email or password.';
    include('../errors/error.php');
}
else if ($action == 'logout')
{
    session_destroy();
    header("Location: actions.php?action=login_form");
    exit;
}
else if ($action == 'profile')
{
    $user = get_user($_SESSION['user_id']);
    if (!$user)
    {
        session_destroy();
        header("Location: actions.php?action=login_form");
        exit;
    }
    include('../controller/user_controller/profile.php');
}
else if ($action == 'update_profile')
{
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    if ($email == NULL)
    {
        $error = "Enter a valid email address.";
        include('../errors/error.php');
    }
    else
    {
        if (update_user_profile($_SESSION['user_id'], $email))
        {
            $_SESSION['email'] = $email;
            header("Location: actions.php?action=profile");
            exit;
        }
        else
        {
            $error = "Could not update your email. Try again.";
            include('../errors/error.php');
        }
    }
}
else if ($action == 'list_products')
{
    $products = get_products();
    include('../controller/product_controller/product_list.php');
}
else if ($action == 'add_product_form')
{
    $categories = get_categories();
    include('../controller/product_controller/product_add.php');
}
else if ($action == 'add_product')
{
    $name = trim($_POST['name'] ?? '');
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_input(INPUT_POST, 'categoryid', FILTER_VALIDATE_INT);
    if ($name === '' || $price === false || $price === null ||
        $quantity === false || $quantity === null ||
        $description === '' || $categoryId === false || $categoryId === null)
    {
        $error = 'Invalid product data. Check all fields and try again.';
        include('../errors/error.php');
    }
    else
    {
        add_product($name, $price, $quantity, $description, $categoryId);
        header('Location: actions.php?action=list_products');
        exit;
    }
}
else if ($action == 'edit_product_form')
{
    $productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
    $product = $productId ? get_product($productId) : false;
    if (!$product)
    {
        $error = 'Product not found.';
        include('../errors/error.php');
    }
    else
    {
        $categories = get_categories();
        include('../controller/product_controller/product_edit.php');
    }
}
else if ($action == 'update_product')
{
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $name = trim($_POST['name'] ?? '');
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);

    if (!$productId || $name === '' || $price === false || $price === null ||
        $price < 0 || $quantity === false || $quantity === null ||
        $quantity < 0 || $description === '' || !$categoryId)
    {
        $error = 'Please enter valid product information.';
        include('../errors/error.php');
    }
    else if (!get_product($productId))
    {
        $error = 'Product not found.';
        include('../errors/error.php');
    }
    else
    {
        update_product(
            $productId,
            $name,
            $price,
            $quantity,
            $description,
            $categoryId
        );
        header('Location: actions.php?action=list_products');
        exit;
    }
}
else if ($action == 'delete_product')
{
    $productId = filter_input(INPUT_POST, 'productid', FILTER_VALIDATE_INT);
    if (!$productId || !get_product($productId))
    {
        $error = 'Product not found.';
        include('../errors/error.php');
    }
    else
    {
        delete_product($productId);
        header('Location: actions.php?action=list_products');
        exit;
    }
}
else if ($action == 'list_categories')
{
    $categoryid = filter_input(INPUT_GET, 'categoryid', FILTER_VALIDATE_INT);
    if ($categoryid == NULL || $categoryid == FALSE)
    {
        $categoryid = 1;
    }
    $categoryName = get_category_name($categoryid);
    $categoryDescription = get_category_description($categoryid);
    $categories = get_categories();
    include('../controller/category_controller/category_list.php');
}
else if ($action == 'add_category_form')
{
    include('../controller/category_controller/category_add.php');
}
else if ($action == 'add_category')
{
    $categoryName = filter_input(INPUT_POST, 'categoryName');
    $categoryDescription = filter_input(INPUT_POST, 'categoryDescription');
    if ($categoryName == NULL || $categoryDescription == NULL)
    {
        $error = "Invalid category data. Try again.";
        include('../errors/error.php');
    }
    else
    {
        add_category($categoryName, $categoryDescription);
        header("Location: actions.php?action=list_categories");
        exit;
    }
}
else if ($action == 'delete_category')
{
    $categoryid = filter_input(INPUT_POST, 'categoryid', FILTER_VALIDATE_INT);

    if ($categoryid === false || $categoryid === null || $categoryid <= 0)
    {
        $error = "Invalid category ID.";
        $categories = get_categories();
        include('../controller/category_controller/category_list.php');
    }
    else if (category_has_products($categoryid))
    {
        $error = "This cateogry can't be deleted because products are assigned to it. Reassign or delete those products first.";
        $categories = get_categories();
        include('../controller/category_controller/category_list.php');
    }
    else
    {
        delete_category($categoryid);
        header("Location: actions.php?action=list_categories");
        exit;
    }
}
?>