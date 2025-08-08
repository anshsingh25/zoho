<?PHP
$user_name=$password=$pass=$valid_message="";
$user_name_error=$password_error="";
include('admin/database_connection.php');
/*if(!$_SESSION){
session_start();
}*/
 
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
if(isset($_POST['submit'])){

  if(isset($_SESSION['user_name_admin'])){
  unset($_SESSION['user_name_admin']);
  }
  if(empty($_POST['user_input_name'])){
  $user_name_error="Please enter user name";
  }else{
  $user_name=$_POST['user_input_name'];
  }
  if(empty($_POST['input_password'])){
  $password_error="please enter password";
  }else{
  $password=md5($_POST['input_password']);
  }
  $select_query="SELECT * FROM zoho_admintable WHERE user_name='$user_name' AND password='$password' AND id>1 ";
  $connection_select_query=$connection->query($select_query); 
 if($connection_select_query->num_rows>0){
	 $row=$connection_select_query->fetch_assoc();
	 if(!$_SESSION){
session_start();
}
  $_SESSION['user_name_client']=$user_name;
    if(isset($_SESSION['user_name_client'])){
    header('Location: home.php');
    }
  /*else{
	    if(isset($_SESSION['user_name_admin'])){
        header('Location:view_customer_details.php');
          }
	 */}
 
 else{
     $valid_message="PLEASE INPUT VALID DETAILS";
    }
  
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link rel="stylesheet" href="adminlogin_form.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ZOHO CRM</title>
</head>
<body>
<div class="container">
<form action="" method="post">
  <fieldset>   
      <h3>Accountant Login</h3>
      <div class="container-lite">
        <div> 
          <!--<label>USERNAME:</label>-->
          <input class="email-input" type="text" name="user_input_name" placeholder="User ID or Email address" value="<?php echo $user_name?>">
          </input>
          <span class="validation_message1"><?php echo $user_name_error ?></span> </div>
        <div> 
          <!--<label>PASSWORD:</label>-->
          <input class="password-input" type="password" name="input_password" placeholder="Password">
          </input>
          <span class="validation_message1"><?php echo $password_error ?></span> </div>
          <p><a class="forgotpassword-txt" href="#"> Forgot password?</a></p>
      </div>
      <input type="submit" name="submit" placeholder="Login Now" value="login now">
      </input>
      <span class="valid_message"><?php echo $valid_message ?></span> 
  </fieldset>
  </div>
</form>
</body>
</html>