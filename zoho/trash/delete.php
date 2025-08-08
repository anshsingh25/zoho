<?php
include('database_connection.php');
session_start();

if(isset($_POST['delete'])){
	
	echo $delete_query="DELETE FROM zoho_admintable WHERE id='$id'";
	$run_delete_query=$connection->query($delete_query);
	if($run_delete_query){
		echo"Data Deleted Successfully";
		}else{
			echo"Not Deleted";
			}
	
	}
	
?>