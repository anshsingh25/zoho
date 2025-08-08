<?php
session_start(); 
if(isset($_SESSION['user_name_admin'])) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="stylesheet" href="panel.css"/>
</head>
<body>
 <div class="header">
 <!--<span class="login"><a href="admin_panel_login.php">Login</a></span>-->
 <em class="panel_logo"><img src="../../img/master_form_logo_img.png"></em>
 <span class="logout"><a href="logout.php">Logout</a></span>
 </div>
    <div class="admin-panel">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="#">Dashboard</a></li>
                <li><a href="home.php">Home</a></li>
				<div class="dropdown-head">
                <li><a href="#">Customers</a></li>
				<div class="dropdown-list">
                <li><a href="admin_panel_registration.php">Add New Users</a></li>
                <li><a href="view_customer_details.php">View users</a></li>
				</div>
			  </div>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
          <!--  <header>
                <h1>Welcome, Admin!</h1>-->

				
          <!--  </header>
            <div class="content">
                <!-- Admin panel content goes here -->
				
                <!--<p>This is the admin panel. Replace this with actual content.</p>-->
				
           <!-- </div>-->
        </div>
		
    </div>
</body>
</html>

   
   
   
   
    <?php // echo  $_SESSION['user_name_admin'] . " Login Successfully"; ?> 
    
	<!-- <div class="popup_message_for_session"> 
   </div> --> 
   
<?php
} elseif(isset($_SESSION['user_name_client'])){
?>
   <div class="popup_message_for_session"> <?php echo $_SESSION['user_name_client'] . " Login Successfully";?></div>
<?php
} else {
    header('Location: admin_panel_login.php');
    exit;
}
?>
