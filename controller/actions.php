<?php
session_start();

require('../model/database.php');
require('../model/products_db.php');
require('../model/category_db.php');

$action = filter_input(INPUT_POST, 'action');
if ($action == NULL)
{
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL)
    {
        $action = 'list_products';
    }
}

$_SESSION['page_visits'] = ($_SESSION['page_visits'] ?? 0) + 1;

if ($action == 'list_products')
{
    $_SESSION['last_section'] = 'Products';
    setcookie('last_section', 'Products', time() + (30 * 24 * 60 * 60), '/InventoryProject/');
}
elseif ($action == 'list_categories')
{
    $_SESSION['last_section'] = 'Categories';
    setcookie('last_section', 'Categories', time() + (30 * 24 * 60 * 60), '/InventoryProject/');
}

if ($action == 'list_products')
{
    $products = get_products();
    include('product_list.php');
}
else if ($action == 'add_product_form')
{
    $categories = get_categories();
    include('product_add.php');    
}
else if ($action == 'add_product')
{
    $name = filter_input(INPUT_POST, 'name');
    $price = filter_input(INPUT_POST, 'price');
    $quantity = filter_input(INPUT_POST, 'quantity');
    $description = filter_input(INPUT_POST, 'description');
    $categoryid = filter_input(INPUT_POST, 'categoryid', FILTER_VALIDATE_INT);
    if ($name == NULL || $price == NULL || $price == FALSE || $quantity == NULL || $quantity == FALSE ||
        $description == NULL || $categoryid == NULL || $categoryid == FALSE)
    {
        $error = "Invalid product data. Check all fields and try again.";
        include('../errors/error.php');
    }
    else
    { 
        add_product($name, $price, $quantity, $description, $categoryid);
        header("Location: actions.php?action=list_products");
        exit;
    }
}
else if ($action == 'edit_product_form')
{
    $product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
    $product = get_product($product_id);
    $categories = get_categories();
    include('product_edit.php');
}
else if ($action == 'update_product')
{
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $name = trim(filter_input(INPUT_POST, 'name') ?? '');
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $description = trim(filter_input(INPUT_POST, 'description') ?? '');
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    if ($product_id === false || $product_id === null || $product_id <= 0 || $name === '' ||
        $price === false || $price === null || $price < 0 || $quantity === false || $quantity === null || $quantity < 0 ||
        $description === '' || $category_id === false || $category_id === null || $category_id <= 0)
    {
        $error = "Please enter a valid name, price, quantity, description, and category.";
        include('../errors/error.php');
    }
    else
    {
        $categories = get_categories();
        $categoryExists = false;
        foreach ($categories as $category)
        {
            if ($category['category_id'] == $category_id)
            {
                $categoryExists = true;
                break;
            }
        }
        if (!$categoryExists)
        {
            $error = "Please select a valid category.";
            include('../errors/error.php');
        }
        else
        {
            $product = get_product($product_id);
            if (!$product)
            {
                $error = "Product not found.";
                include('../errors/error.php');
            }
            else
            {
                update_product($product_id, $name, $price, $quantity, $description, $category_id);
                header("Location: actions.php?action=list_products");
                exit;
            }
        }
    }
}
else if ($action == 'delete_product')
{
    $productid = filter_input(INPUT_POST, 'productid', FILTER_VALIDATE_INT);
    $categoryid = filter_input(INPUT_POST, 'categoryid', FILTER_VALIDATE_INT);
    if ($categoryid == NULL || $categoryid == FALSE || $productid == NULL || $productid == FALSE)
    {
        $error = "Missing or incorrect product id or category id.";
        include('../errors/error.php');
    }
    else
    { 
        delete_product($productid);
        header("Location: actions.php?action=list_products");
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
    include('category_list.php');
}
else if ($action == 'add_category_form')
{
    include('category_add.php');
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
        include('category_list.php');
    }
    else if (category_has_products($categoryid))
    {
        $error = "This cateogry can't be deleted because products are assigned to it. Reassign or delete those products first.";
        $categories = get_categories();
        include('category_list.php');
    }
    else
    {
        delete_category($categoryid);
        header("Location: actions.php?action=list_categories");
        exit;
    }
}
?>