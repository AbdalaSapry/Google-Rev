<?php
session_start();
require_once 'db.php';

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($path)
{
    header("Location: $path");
    exit();
}

function requireLogin()
{
    if (!isLoggedIn()) {
        // Determine root path
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        $root = ($current_dir == 'admin' || $current_dir == 'client') ? '../' : './';
        redirect($root . 'login.php');
    }
}

function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        $root = ($current_dir == 'admin' || $current_dir == 'client') ? '../' : './';
        redirect($root . 'index.php');
    }
}
?>