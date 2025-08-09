<?php
session_start();

if ($_POST['password'] !== $_POST['confirm']) {
    echo "Passwords do not match!";
    exit;
}

$newUser = [
    "id" => $_POST['id'],
    "name" => $_POST['name'],
    "email" => $_POST['email'],
    "password" => $_POST['password'],
    "type" => $_POST['type']
];

$_SESSION['users'][$_POST['userid']] = $newUser;
echo "Registered successfully! <a href='login.html'>Login now</a>";
?>
