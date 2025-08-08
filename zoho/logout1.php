<?PHP

session_start();

if(isset($_SESSION['user_name_client'])){
	
unset($_SESSION['user_name_client']);

header('location:index.php');	
	
}

else{

session_destroy();

}



?>