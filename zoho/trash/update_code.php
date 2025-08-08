<?php
$Name = $Phone = $email = $Address = $user_name = $password = $comment = $valid_message = "";
$id='';
include('database_connection.php');
if(!$_SESSION){
session_start(); 
}
/*if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $Name = $_POST['Name'];
    $Phone = $_POST['Phone'];
    $email = $_POST['email'];
    $Address = $_POST['Address'];
    $user_name = $_POST['user_name'];
    $password = $_POST['password'];
    $comment = $_POST['comment'];

    // Prepare the update query
    $query_for_updating_data = "INSERT INTO zoho_admintable(Name,Phone,email,Address,user_name,password,comment) VALUES($Name,$phone,$email,$Address,$user_name,$password,$comment)";
    
$run_query_for_updating=$connection->quert($query_for_updating_data);

if(isset($_POST['delete'])){

$id= $_POST['id'];
$delete_query="DELETE FROM zoho_admintable WHERE id= '$id'";
$run_delete_quert=$connection->query($delete_query);
}*/

if (isset($_POST['update'])) {
 
    $Name = $_POST['Name'];
    $Phone = $_POST['Phone'];
    $email = $_POST['email'];
    $Address = $_POST['Address'];
    $user_name = $_POST['user_input_name'];
    $comment = $_POST['comment'];
 /*$sqll= "INSERT INTO zoho_admintable (Name, Phone, email, Address, user_name, comment)
VALUES ('$_POST[Name]', '$_POST[Phone]', '$_POST[email]', '$_POST[Address]', '$user_name' ,'$_POST[comment]')";*/
    // Update query with proper placeholders and prepared statement
    $sqll = "UPDATE zoho_admintable SET 
            Name='$_POST[Name]', 
            Phone='$_POST[Phone]', 
            email='$_POST[email]', 
            Address='$_POST[Address]', 
            user_name='$_POST[user_input_name]', 
            comment='$_POST[comment]'
            WHERE id='$id' ";

    // Prepare the statement
    $stmt = $connection->query($sqll);
	if($_SESSION['user_name_admin']){
    if($stmt){
	 echo"updated";
	}else{
	 echo"Not Updated";
	}
}
}
// Close connection
$connection->close();
?>
