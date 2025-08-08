<?php



 // Start session at the beginning



include("panel.php");

include('database_connection.php');

if(!$_SESSION){

session_start();

}

/*

if(isset($_SESSION['user_name_client'])){

  header('Location: home.php');    

  }*/

// Initialize variables

$Name = $Phone = $email = $Address = $user_name = $password = $comment = $valid_message = "";

$Name_error = $Phone_error = $email_error = $Address_error = $user_name_error = $password_error = $comment_error = "";

$exists_message1 = $exists_message2 = $exists_message3 = $exists_message4 = $exists_message5 = $exists_message6 = $exists_message7 = "";

if(isset($_POST['register'])) {

    // Validate inputs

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

        $password = md5($_POST['input_password']);
        $pass = md5($_POST['input_password']);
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

        $select_query = "SELECT * FROM zoho_admintable WHERE Phone='$Phone' OR email='$email' OR user_name='$user_name' OR password='$password' ";

        $result = $connection->query($select_query);



        if($result->num_rows > 0) {

            while($row = $result->fetch_assoc()) {

                if($row['Phone'] == $Phone) {

                    $exists_message1="This phone number already exists.<br>";

                }

                if($row['email'] == $email) {

                    $exists_message2="This email-id already exists.<br>";

                }

                if($row['user_name'] == $user_name) {

                    $exists_message4= "This user name already exists.<br>";

                }

                if($row['password'] == $password) {

                    $exists_message5= "This password already exists.<br>";

                }

            }

        } else {

            // Insert data into database

            $insert_data_into_table = "INSERT INTO zoho_admintable (Name, Phone, email, Address, user_name, password, comment) 

                                       VALUES ('$Name', '$Phone', '$email', '$Address', '$user_name', '$password', '$comment')";

            $insert_result = $connection->query($insert_data_into_table);



            if($insert_result) {

	    /*  header('location:view_customer_details.php');*/
			   
			   
           $to = $email;
          $subject = 'This is a test email';
          $message = 'Hello, John! username:'.$user_name. 'and password:'.md5($pass).'please click on this click to login: <a href="https://ftp.aatifmalik.co.uk/zoho/customer/admin_panel_login.php">login</a> ' ;
          
		  $query_for_email="SELECT email FROM zoho_admintable WHERE id=1";
		  $run_email_query=$connection->query($query_for_email);
		  if($run_email_query->num_rows>0){
			  while($email_variable=$run_email_query->fetch_assoc()){
				  $from=$email_variable['email'];
			  
			  }
           if(mail($to, $subject, $message, $from)){
			   header('location:view_customer_details.php');
			   }else{
				   
				   echo"Mail Not Sent to User";
				   }
		  }

/*
		       $valid_message="DATA INSERTED SUCCESSFULLY";			   

   	          echo $valid_message;
*/
            } else {

               $valid_message="DATA NOT INSERTED";

   	           $valid_message;

            }

        }

    }

}



$connection->close(); // Close database connection

?>



<!DOCTYPE html>

<html>

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

    <title>Registration Form</title>

    <link rel="stylesheet" href="adminregistration_form.css"/>

</head>

<body>

    <form method="post" action="">

    <fieldset>

        <div class="container">

            <h3>REGISTRATION</h3><span class="valid_message"><?php echo $valid_message ?></span>

            <div class="input-box">

                <label>NAME:</label><span class="validation_message1"><?php echo $Name_error; ?></span>

                <input type="text" name="Name" value="<?php echo htmlspecialchars($Name); ?>">

                

            </div>

            <div class="input-box">

                <label>Phone:</label><span class="validation_message1"><?php echo $Phone_error; ?></span><span class="validation_message1"><?php echo $exists_message1; ?></span>

                <input type="text" name="Phone" maxlength="10" value="<?php echo htmlspecialchars($Phone); ?>">

                

            </div>

            <div class="input-box">

                <label>Email:</label><span class="validation_message1"><?php echo $email_error; ?></span><span class="validation_message1"><?php echo $exists_message2; ?></span>

                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

                

            </div>

           <div class="input-box">

                <label>Address:</label><span class="validation_message1"><?php echo $Address_error; ?></span><span class="validation_message1"><?php echo $exists_message3; ?></span>

                <textarea name="Address"><?php echo htmlspecialchars($Address); ?></textarea>

                

            </div>

            <div class="input-box">

                <label>USERNAME:</label><span class="validation_message1"><?php echo $user_name_error; ?></span><span class="validation_message1"><?php echo $exists_message4; ?></span>

                <input type="text" name="user_input_name" value="<?php echo htmlspecialchars($user_name); ?>">

                

            </div>

            <div class="input-box">

                <label>PASSWORD:</label><span class="validation_message1"><?php echo $password_error; ?></span><span class="validation_message1"><?php echo $exists_message5; ?></span>

                <input type="password" name="input_password" value="<?php echo htmlspecialchars($password); ?>">

                

            </div>

            <div class="input-box">

                <label>comment:</label><span class="validation_message1"><?php echo $comment_error; ?></span><span class="validation_message1"><?php echo $exists_message6; ?></span>

                <textarea name="comment"><?php echo htmlspecialchars($comment); ?></textarea>

                

            </div>

			<a href="admin_panel_registration.php"><input type="button" class="cancel" value="Cancel" name="cancel"></a>

            <input type="submit" value="Register" name="register">

        </div>

        </fieldset>

    </form>

</body>

</html>

