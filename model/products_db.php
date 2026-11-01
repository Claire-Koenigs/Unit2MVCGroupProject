<?php
function get_products()
{
    global $db;
    $query = 'SELECT products.*, category.category_name
              FROM products
              LEFT JOIN category
              ON products.category_id = category.category_id
              ORDER BY products.product_id';
    $statement = $db->prepare($query);
    $statement->execute();
    return $statement->fetchAll();
}
function add_product($name, $price, $quantity, $description, $categoryid)
{
    global $db;
    $query = 'INSERT INTO products (name, price, quantity, description, category_id)
              VALUES (:name, :price, :quantity, :description, :categoryid)';
    $statement = $db->prepare($query);
    $statement->bindvalue(':name', $name);
    $statement->bindvalue(':price', $price);
    $statement->bindvalue(':quantity', $quantity);
    $statement->bindvalue(':description', $description);
    $statement->bindvalue(':categoryid', $categoryid);
    $statement->execute();
    $statement->closecursor();
}
function get_product($product_id)
{
    global $db;
    $query = 'SELECT * FROM products
              WHERE product_id = :product_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':product_id', $product_id);
    $statement->execute();
    $product = $statement->fetch();
    $statement->closeCursor();
    return $product;
}
function update_product($product_id, $name, $price, $quantity, $description, $category_id)
{
    global $db;
    $query = 'UPDATE products
              SET name = :name,
                  price = :price,
                  quantity = :quantity,
                  description = :description,
                  category_id = :category_id
              WHERE product_id = :product_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':name', $name);
    $statement->bindValue(':price', $price);
    $statement->bindValue(':quantity', $quantity);
    $statement->bindValue(':description', $description);
    $statement->bindValue(':category_id', $category_id);
    $statement->bindValue(':product_id', $product_id);
    $statement->execute();
    $statement->closeCursor();
}
function delete_product($productid)
{
    global $db;
    $query = 'DELETE FROM products
              WHERE product_id = :productid';
    $statement = $db->prepare($query);
    $statement->bindvalue(':productid', $productid);
    $statement->execute();
    $statement->closecursor();
}
?>