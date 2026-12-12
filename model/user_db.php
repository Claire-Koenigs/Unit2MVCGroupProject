<?php
function is_valid_user_email($email)
{
    global $db;
    $query = 'SELECT user_id FROM users
              WHERE email = :email';
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
    $statement->execute();
    $valid = ($statement->fetch() !== false);
    $statement->closeCursor();
    return $valid;
}
function get_user_by_email($email)
{
    global $db;
    $query = 'SELECT * FROM users
              WHERE email = :email';
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
    $statement->execute();
    $user = $statement->fetch();
    $statement->closeCursor();
    return $user;
}
function get_user($user_id)
{
    global $db;
    $query = 'SELECT user_id, email FROM users
              WHERE user_id = :user_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':user_id', $user_id);
    $statement->execute();
    $user = $statement->fetch();
    $statement->closeCursor();
    return $user;
}
function is_valid_user_login($email, $password)
{
    $user = get_user_by_email($email);
    if ($user && password_verify($password, $user['password_hash']))
    {
        return $user;
    }
    return false;
}
function add_user($email, $password)
{
    global $db;
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = 'INSERT INTO users (email, password_hash)
              VALUES (:email, :password_hash)';
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':password_hash', $password_hash);
    $statement->execute();
    $user_id = $db->lastInsertId();
    $statement->closeCursor();
    return $user_id;
}
function update_user_profile($user_id, $email)
{
    global $db;
    $query = 'UPDATE users
              SET email = :email
              WHERE user_id = :user_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':user_id', $user_id);
    return $statement->execute();
}
?>