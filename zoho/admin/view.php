<?php
/*$Name=$Phone=$email=$Address=$user_name=$password=$comment="";
$Name_error=$Phone_error=$email_error=$Address_error=$user_name_error=$password_error=$comment_error=""; */
include('database_connection.php');
include('panel.php');

if(!$_SESSION){
session_start();
}

if(isset($_SESSION['user_name_admin'])) {
     /*echo "<script>alert('Welcome ".$_SESSION['user_name_admin']." to view menu');</script>";*/
	/*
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

    if(empty($_POST['user_input_name'])) {
        $user_name_error = "Please enter user name";
    } else {
        $user_name = $_POST['user_input_name'];
    }

    if(empty($_POST['input_password'])) {
        $password_error = "Please enter password";
    } else {
        $password = $_POST['input_password'];
    }

    if(empty($_POST['comment'])) {
        $comment_error = "Please input comment";
    } else {
        $comment = $_POST['comment'];
    }

    // Check if all fields are valid
    if(empty($Name_error) && empty($Phone_error) && empty($email_error) && 
       empty($Address_error) && empty($user_name_error) && empty($password_error) && empty($comment_error)) {
        
        // Check if phone, email, address, username, password already exist
        $select_query = "SELECT * FROM zoho_admintable WHERE Phone='$Phone' OR email='$email' OR Address='$Address' OR user_name='$user_name' OR password='$password' OR comment='$comment'";
        $result = $connection->query($select_query);

        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                if($row['Phone'] == $Phone) {
                    $exists_message1="This phone number already exists.<br>";
                }
                if($row['email'] == $email) {
                    $exists_message2="This email-id already exists.<br>";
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
                if($row['comment'] == $comment) {
                    $exists_message6= "This comment already exists.<br>";
                }
            }
        }
	}

	*/
	
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>View Accountant</title>
<link rel="stylesheet" href="edit-css.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<?PHP
	if(isset($_GET['id'])){
		$id = $_GET['id'];
		$query_for_data = "SELECT * FROM zoho_admintable WHERE id='$id'";
		$query_for_checking_data = $connection->query($query_for_data);
		
		if($query_for_checking_data->num_rows != 0){
			// Fetch data and display form
			$row = $query_for_checking_data->fetch_assoc();
?>
<div class="container">
	<form method="post" action="">			
				<h3>Accountant Details</h3>
				<div>  
					<label>Name:</label>
					<input type="text" name="Name" value="<?php echo $row['Name']; ?>" disabled>
	
				</div>	
				<div>
					<label>Phone:</label>
					<input type="text" name="Phone" maxlength="10" value="<?php echo $row['Phone']; ?>" disabled>
				</div>
				<div>
					<label>Email:</label>
					<input type="email" name="email" value="<?php echo $row['email']; ?>" disabled>
				</div>
				<div>
					<label>Address:</label>
					<textarea name="Address" disabled><?php echo $row['Address']; ?></textarea>
				</div>
				<div>
					<label>Username:</label>
					<input type="text" name="user_name" value="<?php echo $row['user_name']; ?>" disabled>
				</div>
				<div>
					<label>Password:</label>
					<input type="password" name="password" value="<?php echo $row['password']; ?>" disabled>					
				</div>
				<div>
					<label>Comment:</label>
					<textarea name="comment" disabled><?php echo $row['comment']; ?></textarea>					
				</div>
				<input type="submit" value="Back" name="Back">
		</form>
        </div>
	<?php
	}
  }
}
if(isset($_POST['Back'])){
	header('location:view_customer_details.php');
	}
?>
</div>
</body>
</html>