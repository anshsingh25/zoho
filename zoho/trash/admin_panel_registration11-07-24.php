<?php
include("panel.php");
$Name=$Phone=$email=$Address=$user_name=$password=$comment="";
$Name_error=$Phone_error=$email_error=$Address_error=$user_name_error=$password_error=$comment_error="";
include('database_connection.php');
if(!$_SESSION){
session_start();
}
/*$admin_table="CREATE TABLE zoho_admintable(
user_name varchar(100),
password varchar(50)

)";
$checking_table_connection=$connection->query($admin_table);
if(!$checking_table_connection){

 echo"TABLE NOT CREATED";
}
else{

 echo"TABLE CREATED SUCESSFULLY";
}
*/
if(isset($_POST['register'])){/*
  unset($_SESSION['user_name_client']);
   $_SESSION['user_name_admin']=$user_name;
    if(isset($_SESSION['user_name_admin'])){
    header('Location: admin_panel_registration.php');
    }*/
  
   if(empty($_POST['Name'])){
  $Name_error="Please enter name";
  }else{
  $Name=$_POST['Name'];
  }
   if(empty($_POST['Phone'])){
  $Phone_error="Please enter phone number";
  }else{
  $Phone=$_POST['Phone'];
  }
   if(empty($_POST['email'])){
  $email_error="Please enter email";
  }else{
  $email=$_POST['email'];
  }
   if(empty($_POST['Address'])){
  $Address_error="Please enter your Address";
  }else{
  $Address=$_POST['Address'];
  }
  if(empty($_POST['user_input_name'])){
  $user_name_error="Please enter user name";
  }else{
  $user_name=$_POST['user_input_name'];
  }
  if(empty($_POST['input_password'])){
  $password_error="please enter password";
  }else{
  $password=$_POST['input_password'];
  }
   if(empty($_POST['comment'])){
  $comment_error="Please input comment";
  }else{
  $comment=$_POST['comment'];
  }
  $select_query_for_name="SELECT * FROM zoho_admintable WHERE Name='$Name'";
  $connection_select_query_for_name=$connection->query($select_query_for_name); 
  if($connection_select_query_for_name){
    $select_query_for_phone="SELECT * FROM zoho_admintable WHERE Phone='$Phone'";
    $connection_select_query_for_phone=$connection->query($select_query_for_phone);
          if($connection_select_query_for_phone->num_rows != 0){
          echo"This phone number exists";
          }else{ 
	      $select_query_for_email="SELECT * FROM zoho_admintable WHERE email='$email'";
           $connection_select_query_for_email=$connection->query($select_query_for_email); 
                  if($connection_select_query_for_email->num_rows != 0){
                  echo"This email-id exists";
                  }else{ 
	                 $select_query_for_address="SELECT * FROM zoho_admintable WHERE Address='$Address'";
                     $connection_select_query_for_address=$connection->query($select_query_for_address); 
                           if($connection_select_query_for_address->num_rows != 0){
                           echo"This address exists";
                           }else{ 
                               $select_query_for_username="SELECT * FROM zoho_admintable WHERE user_name='$user_name'";
                               $connection_select_query_for_username=$connection->query($select_query_for_username); 
                                     if($connection_select_query_for_username->num_rows!=0){
                                     echo"This User name exists";
                                     }else{  
                                         $select_query_for_password="SELECT * FROM zoho_admintable WHERE password='$password'";
                                         $connection_select_query_for_password=$connection->query($select_query_for_password); 
                                                 if($connection_select_query_for_password->num_rows!=0){
		                                         echo "password EXISTS";
                                                 }else{
												  
			                                        $select_query_for_comment="SELECT * FROM zoho_admintable WHERE comment='$comment'";
                                                    $connection_select_query_for_comment=$connection->query($select_query_for_comment); 
                                                        if($connection_select_query_for_comment){
                                                          $insert_data_into_table="INSERT INTO zoho_admintable(Name,Phone,email,Address,user_name,password,comment)                               VALUES('$Name','$Phone','$email','$Address','$user_name','$password','$comment')";
                                                          $checking_insert_connection=$connection->query($insert_data_into_table);
                                                                    if(!$checking_insert_connection){
                                                                    echo"DATA NOT INSERTED";
                                                                    }else{
                                                                    echo"DATA INSERTED SUCESSFULLY";
																	}
                                                         }
					                               }
						               }   
				              }
                      }
        }

    }

}
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="form.css"/>
</head>

<body>
<form method="post" action="">
<div class="container">
<h3>REGISTRATION</h3>
<div>
<label>NAME:</label>
<input type="text" name="Name"></input><?php echo $Name_error ?>
</div>
<div>
<label>Phone:</label>
<input type="text" max-length="10" name="Phone" ></input><?php echo $Phone_error ?>
</div>
<div>
<label>Email:</label>
<input type="email" name="email"></input><?php echo $email_error ?>
</div>
<div>
<label>Address:</label>
<textarea name="Address"></textarea><?php echo $Address_error ?>
</div>
<div>
<label>USERNAME:</label>
<input type="text" name="user_input_name"></input><?php echo $user_name_error ?>
</div>
<div>
<label>PASSWORD:</label>
<input type="password" name="input_password"></input><?php echo $password_error ?>
</div>
<div>
<label>comment:</label>
<textarea type="text" name="comment"></textarea><?php echo $comment_error ?>
</div>
<input type="submit" value="register" name="register"></input>

</div>
</form>

</body>
</html>
