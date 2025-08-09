<?php
session_start();
include 'users-data.php';

$allUsers = isset($_SESSION['users']) ? array_merge($users, $_SESSION['users']) : $users;

$userid = $_POST['userid'];
$password = $_POST['password'];

if (isset($allUsers[$userid]) && $allUsers[$userid]['password'] === $password) {
    $_SESSION['user'] = $allUsers[$userid];
    header("Location: home.php");
} else {
    echo "Invalid credentials!";
}
?>
