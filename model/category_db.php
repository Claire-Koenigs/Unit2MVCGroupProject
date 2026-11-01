<?php
function get_categories()
{
    global $db;
    $query = 'SELECT * FROM category
              ORDER BY category_id';
    $statement = $db->prepare($query);
    $statement->execute();
    return $statement->fetchall();
}
function get_category_name($categoryid)
{
    global $db;
    $query = 'SELECT category_name
              FROM category
              WHERE category_id = :category_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':category_id', $categoryid);
    $statement->execute();
    $category = $statement->fetch();
    if ($category === false)
        {
            return '';
        }
    return $category['category_name'];
}
function get_category_description($categoryid)
{
    global $db;
    $query = 'SELECT category_description
              FROM category
              WHERE category_id = :category_id';

    $statement = $db->prepare($query);
    $statement->bindValue(':category_id', $categoryid);
    $statement->execute();
    $category = $statement->fetch();
    if ($category === false)
        {
            return '';
        }
    return $category['category_description'];
}
function add_category($categoryName, $categoryDescription)
{
    global $db;
    $query = 'INSERT INTO category (category_name, category_description)
              VALUES (:categoryName, :categoryDescription)';
    $statement = $db->prepare($query);
    $statement->bindvalue(':categoryName', $categoryName);
    $statement->bindvalue(':categoryDescription', $categoryDescription);
    $statement->execute();
    $statement->closecursor();
}
function category_has_products($categoryid)
{
    global $db;
    $query = 'SELECT COUNT(*)
              FROM products
              WHERE category_id = :category_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':category_id', $categoryid);
    $statement->execute();
    $count = $statement->fetchColumn();
    $statement->closeCursor();
    return $count > 0;
}

function delete_category($categoryid)
{
    global $db;
    $query = 'DELETE FROM category
              WHERE category_id = :categoryid';
    $statement = $db->prepare($query);
    $statement->bindvalue(':categoryid', $categoryid);
    $statement->execute();
    $statement->closecursor();
}
?>