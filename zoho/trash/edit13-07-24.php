<?php
$Name = $Phone = $email = $Address = $user_name = $password = $comment = "";
$Name_error = $Phone_error = $email_error = $Address_error = $user_name_error = $password_error = $comment_error = "";

// Include necessary files
include("panel.php");
include('database_connection.php');

// Start session if not already started
if(!$_SESSION){
session_start(); 
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Registration Form</title>
    <link rel="stylesheet" href="form.css"/>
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
                <label>NAME:</label>
                <input type="text" name="Name" value="<?php echo $row['Name']; ?>">
                <?php echo $Name_error; ?>
            </div>
            <div>
                <label>Phone:</label>
                <input type="text" name="Phone" maxlength="10" value="<?php echo $row['Phone']; ?>">
                <?php echo $Phone_error; ?>
            </div>
            <div>
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo $row['email']; ?>">
                <?php echo $email_error; ?>
            </div>
            <div>
                <label>Address:</label>
                <textarea name="Address"><?php echo $row['Address']; ?></textarea>
                <?php echo $Address_error; ?>
            </div>
            <div>
                <label>USERNAME:</label>
                <input type="text" name="user_name" value="<?php echo $row['user_name']; ?>">
                <?php echo $user_name_error; ?>
            </div>
            <div>
                <label>PASSWORD:</label>
                <input type="password" name="password" value="<?php echo $row['password']; ?>">
                <?php echo $password_error; ?>
            </div>
            <div>
                <label>Comment:</label>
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
// Handle form submission
if(isset($_POST['update'])){
	$id=$row['id'];
   $Name = $_POST['Name'];
    $Phone = $_POST['Phone'];
    $email = $_POST['email'];
    $Address = $_POST['Address'];
    $user_name = $_POST['user_name'];
    $password = $_POST['password'];
    $comment = $_POST['comment'];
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
