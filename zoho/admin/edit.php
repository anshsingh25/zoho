	<?php
	$Name = $Phone = $email = $Address = $user_name = $password = $comment = "";
	$Name_error = $Phone_error = $email_error = $Address_error = $user_name_error = $password_error = $comment_error = "";
	 $exists_message2 =  $exists_message4 = "";
	// Include necessary files
	include("panel.php");
	include('database_connection.php');
	
	// Start session if not already started
	if(!$_SESSION){
	session_start(); 
	}

if(isset($_POST['update'])){
		
		$id=$_POST['edit'];
		
		if(empty($_POST['Name'])) {
			$Name_error = "Please enter name";
		} else {
			$Name = $_POST['Name'];
		}
	
		if(empty($_POST['Phone'])) {
			$Phone_error = "Please enter phone number";
		} else {
			$Phone = $_POST['Phone'];
		}
	
		if(empty($_POST['email'])) {
			$email_error = "Please enter email";
		} else {
			$email = $_POST['email'];
		}
	
		if(empty($_POST['Address'])) {
			$Address_error = "Please enter your Address";
		} else {
			$Address = $_POST['Address'];
		}
	
		if(empty($_POST['user_name'])) {
			$user_name_error = "Please enter user name";
		} else {
			$user_name = $_POST['user_name'];
		}
	/*
		if(empty($_POST['input_password'])) {
			$password_error = "Please enter password";
		} else {
			$password = md5($_POST['input_password']);
		}
	*/
		if(empty($_POST['comment'])) {
			$comment_error = "Please input comment";
		} else {
			$comment = $_POST['comment'];
		}
	
		 if(empty($Name_error) && empty($Phone_error) && empty($email_error) && 
		   empty($Address_error) && empty($user_name_error) && empty($comment_error)) {
			           $query_current_email = "SELECT email FROM zoho_admintable WHERE id='$id'";
        $result_current_email = $connection->query($query_current_email);

        if ($result_current_email->num_rows!=0) {
            $row_current_email = $result_current_email->fetch_assoc();
            $current_email = $row_current_email['email'];

            // Checking if the submitted email is different from the current email
            if ($email != $current_email) {
			      $select_query = "SELECT * FROM zoho_admintable WHERE Phone='$Phone' OR email='$email' OR Address='$Address' OR user_name='$user_name' OR password='$password' OR comment='$comment' ";
        $result = $connection->query($select_query);
                  
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();	 
                if($row['Phone'] == $Phone) {
                    $exists_message1="This phone number already exists.<br>";
                }
                if($row['email'] == $email) {
		?>			<script></script>
       
	   <?php
                }
                if($row['Address'] == $Address) {
                    $exists_message3= "This address already exists.<br>";
                }
                if($row['user_name'] == $user_name) {
                    $exists_message4= "This user name already exists.<br>";
						 
                }
                if($row['password'] == $password) {
                    $exists_message5= "This password already exists.<br>";
                }
             
			}
		}
			   
	   $query_for_updating_data = "UPDATE zoho_admintable SET 
									Name='$Name', Phone='$Phone', email='$email', 
									Address='$Address', user_name='$user_name', 
									comment='$comment' 
									WHERE id='$id' ";
		$checking_query_for_updating_data = $connection->query($query_for_updating_data);
			
		if($checking_query_for_updating_data){
			header('location:view_customer_details.php');
		} else {
			echo "Update failed";
		  }
		
	   }
	}
 }
		   
	?>
	
	<!DOCTYPE html>	
	<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
		<title>Registration Form</title>
		<link rel="stylesheet" href="edit-css.css" />
	</head>
	<body>
	
	<?php 
	// Check if ID is passed through GET
	if(isset($_GET['id'])){
		$id = $_GET['id'];
		$query_for_data = "SELECT * FROM zoho_admintable WHERE id='$id'";
		$query_for_checking_data = $connection->query($query_for_data);
		
		if($query_for_checking_data->num_rows != 0){
			// Fetch data and display form
			$row = $query_for_checking_data->fetch_assoc();
	?>
	
		<form method="post" action="">
			<div class="container">
				<h3>REGISTRATION</h3>
				<div>  
					<label>NAME:</label><span class="validation_message1"><?php echo $Name_error; ?></span>
					<input type="text" name="Name" value="<?php echo $row['Name']; ?>">
	
				</div>	
				<div>
					<label>Phone:</label><span class="validation_message1"><?php echo $Phone_error; ?></span>
					<input type="text" name="Phone" maxlength="10" value="<?php echo $row['Phone']; ?>">
				</div>
				<div>
					<label>Email:</label><span class="validation_message1"><?php echo $email_error; ?></span><span class="validation_message1"><?php echo $exists_message2; ?></span>
					<input type="email" name="email" value="<?php echo $row['email']; ?>">
				</div>
				<div>
					<label>Address:</label><span class="validation_message1"><?php echo $Address_error; ?>
					<textarea name="Address"><?php echo $row['Address']; ?></textarea>
				</div>
				<div>
					<label>USERNAME:</label><span class="validation_message1"><?php echo $user_name_error; ?></span>
					<input type="text" name="user_name" value="<?php echo $row['user_name']; ?>">
				</div>
				<div>
					<label>PASSWORD:</label><span class="validation_message1"><?php echo $password_error; ?></span>
					<input type="password" name="password" value="<?php echo $row['password']; ?>">
					<?php echo $password_error; ?>
				</div>
				<div>
					<label>COMMENT:</label><span class="validation_message1"><?php echo $comment_error; ?>
					<textarea name="comment"><?php echo $row['comment']; ?></textarea>
					<?php echo $comment_error; ?>
				</div>
				<input type="hidden" name="edit" value="<?php echo $id; ?>">
				<input type="submit" value="update" name="update">
			</div>
		</form>
	
	<?php   
		} else {
			echo "No Records Found";
		}
	}
	?>
	<?php

	
	
	/*
	if(isset($_POST['delete'])){
		
		$delete_query="DELTE FROM zoho_admintable WHERE id='$id'";
		$run_delete_query=$connection->query(delete_query);
		if($run_delete_query){
			echo"Data Deleted Successfully";
			}else{
				echo"Not  Deleted";
				}
		
		}
		   */
		   
	?>

	
	</body>
	</html>
