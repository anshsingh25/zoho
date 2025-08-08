<?php
$user_name=$password=$valid_message="";
$user_name_error=$password_error="";
include('database_connection.php');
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
  if(empty($_POST['user_input_name'])){
  $user_name_error="Please enter user name";
  }else{
  $user_name=$_POST['user_input_name'];
  }
  if(empty($_POST['input_password'])){
  $password_error="please enter password";
  }else{
	$pass=md5($_POST['input_password']);
  $password=md5($_POST['input_password']);
  }
  $select_query = "SELECT * FROM zoho_admintable WHERE user_name='$user_name' AND password='$password' AND id=1 ";
  $connection_select_query=$connection->query($select_query); 
 if($connection_select_query->num_rows>0){
 session_start();
  $_SESSION['user_name_admin'] = $user_name;
  if(isset($_SESSION['user_name_admin'])){ 
 /* header('Location: panel.php'); */
 header('location:view_customer_details.php');
  }
 }else{
    $valid_message="PLEASE INPUT VALID DETAILS";
 }

}


?>

<!DOCTYPE HTML>
<html>
<head>
<link rel="stylesheet" href="master_login_form.css">
<title>ZOHO CRM ADMIN PANEL</title>
</head>
<body>
<em class="master_logo"><img src="../img/master_form_logo_img.png"></em>
<form action="" method="post">
  <fieldset>
    <div class="container">
      <h3>Admin Login</h3>
      <div class="container-lite">
        <div> 
          <!--<label>USERNAME:</label>-->
          <input type="text" name="user_input_name" placeholder="username or email">
          </input>
          <span class="validation_message1"><?php echo $user_name_error ?></span> </div>
        <div> 
          <!--<label>PASSWORD:</label>-->
          <input type="password" name="input_password" placeholder="password">
          </input>
          <span class="validation_message1"><?php echo $password_error ?></span> </div>
      </div>
      <input type="submit" value="login now" name="submit">
      </input>
      <span class="valid_message"><?php echo $valid_message ?></span> </div>
  </fieldset>
</form>
</body>
</html>