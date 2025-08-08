<?php
if(!$_SESSION){
session_start();
}
include('header_and_sidebar.php');
include('admin/database_connection.php');
if (!isset($_SESSION['user_name_client'])) {
    header('Location: index.php');
    exit;
}
$user_name = $_SESSION['user_name_client'];


?>