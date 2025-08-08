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
$select_user_query = "SELECT * FROM zoho_client WHERE user_name='$user_name'";
$result = $connection->query($select_user_query);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
  
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>CRM ACCOUNTANT</title>
<link rel="stylesheet" href="admin/adminregistration_form.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
	<form method="post" action="">	
    <fieldset>		
				<h3>ACCOUNTANT DETAILS</h3>
				<div class="input-box">  
					<label>Name:</label>
					<input type="text" name="Name" value="<?php echo $row['Name']; ?>" disabled>
	
				</div>	
				<div class="input-box">
					<label>Phone:</label>
					<input type="text" name="Phone" maxlength="10" value="<?php echo $row['Phone']; ?>" disabled>
				</div>
				<div class="input-box">
					<label>Email:</label>
					<input type="email" name="email" value="<?php echo $row['email']; ?>" disabled>
				</div>
				<div class="input-box">
					<label>Address:</label>
					<textarea name="Address" disabled><?php echo $row['Address']; ?></textarea>
				</div>
				<div class="input-box">
					<label>Username:</label>
					<input type="text" name="user_name" value="<?php echo $row['user_name']; ?>" disabled>
				</div>
				<div class="input-box">
					<label>Password:</label>
					<input type="password" name="password" value="<?php echo $row['password']; ?>" disabled>					
				</div>
				<div class="input-box">
					<label>Comment:</label>
					<textarea name="comment" disabled><?php echo $row['comment']; ?></textarea>					
				</div>	
             </fieldset>			
		</form>
        </div>	
	<?php  
}
/*if(isset($_POST['Back'])){
	header('location:view_customer_details.php');
	}*/
?>	
    </div>
</body>
</html>