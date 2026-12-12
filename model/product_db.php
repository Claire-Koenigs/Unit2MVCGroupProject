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
              VALUES (:name, :price, :quantity, :description, :category_id)';
    $statement = $db->prepare($query);
    $statement->execute([
        'name' => $name,
        'price' => $price,
        'quantity' => $quantity,
        'description' => $description,
        'category_id' => $categoryid
    ]);
}
function get_product($productId)
{
    global $db;
    $query = 'SELECT * FROM products WHERE product_id = :product_id';
    $statement = $db->prepare($query);
    $statement->execute(['product_id' => $productId]);
    return $statement->fetch();
}
function update_product($productId, $name, $price, $quantity, $description, $categoryId)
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
    $statement->execute([
        'name' => $name,
        'price' => $price,
        'quantity' => $quantity,
        'description' => $description,
        'category_id' => $categoryId,
        'product_id' => $productId
    ]);
}
function delete_product($productId)
{
    global $db;
    $query = 'DELETE FROM products WHERE product_id = :product_id';
    $statement = $db->prepare($query);
    $statement->execute(['product_id' => $productId]);
}
?>