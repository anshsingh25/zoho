<?php
include('database_connection.php');
include('panel.php');
  
  
$Name=$Phone=$email=$Address=$user_name=$password=$comment="";
$Name_error=$Phone_error=$email_error=$Address_error=$user_name_error=$password_error=$comment_error="";

if(!$_SESSION){
session_start();
}

/*
echo "sessioncheck: ".$_SESSION['user_name_admin'];
*/

if(isset($_POST['edit'])){
header('location:edit.php');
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
<title>Untitled Document</title>
<link rel="stylesheet" href="view_customer_details_css.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
<div class='table'>
  <h4 style="color:red;text-align:center;">View Customer</h4>
  <table>
    <?PHP
$query_for_selectingdata_form_table="SELECT * FROM zoho_admintable";
$connection_checking_for_query=$connection->query($query_for_selectingdata_form_table);

?>
    <thead>
      <tr>
        <th>id</th>
        <th>Name</th>
        <th>Phone</th>
        <th>email</th>
        <th>user_name</th>
        <th>View</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody>
      <?PHP
if($connection_checking_for_query->num_rows>0){
    while($row=$connection_checking_for_query->fetch_assoc()) {

?>
      <tr>
        <td><?PHP echo $row['id']; ?></td>
        <td><?PHP echo $row['Name']; ?></td>
        <td><?PHP echo $row['Phone']; ?></td>
        <td><?PHP echo $row['email']; ?></td>
        <td><?PHP echo $row['user_name']; ?></td>
        <td><form method="post">
            <a href="view.php?id=<?php echo $row['id'];?>">
            <button class="view" type="submit" name="view">View</a></button>
          </form></td>
        <td><form method="post">
            <a href="edit.php?id=<?php echo $row['id'];?>">
            <button class="edit" type="submit" name="edit">Edit</a></button>
          </form></td>
        <td><form method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button class="delete" type="submit" name="delete" onclick="return confirm('Are you sure you want to delete ?')">Delete</button>
          </form></td>
      </tr>
      <?php
	}
}else{
 echo "No records Found";
}
?>
    </tbody>
  </table>
</div>
</body>
</html>
<?php
   }
elseif(isset($_SESSION['user_name_client'])){
     header('Location:home.php');
 } 
 else {
    header('Location:index.php');
    exit;
 }
if(isset($_POST['delete'])){
	$id=$_POST['id'];
	
 $delete_query="DELETE FROM zoho_admintable WHERE id='$id' ";
  $run_delete_query=$connection->query($delete_query);
	

	
}

if(isset($_POST['view'])){
header('location:view.php');
}

	
?>
