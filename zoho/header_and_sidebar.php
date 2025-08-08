<?php
session_start(); 
if(isset($_SESSION['user_name_client'])) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="stylesheet" href="style_header_and_sidebar.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
 <div class="header">
 <!--<span class="login"><a href="admin_panel_login.php">Login</a></span>-->
 <div class="panel_logo"><p>Crm Admin</p></div>
 <!--<span class="logout"><a href="logout1.php">Logout</a></span>-->
 </div>
    <div class="admin-panel">
        <!-- Sidebar -->
        <div class="sidebar">
           <!-- <h2></h2> -->
            <ul>
				
                <li><a href="home.php">Details</a></li>
                <li><a href="job.php">Job</a></li>
                <li><a href="logout1.php">Logout</a></li>
                
				
			  
            </ul>
        </div>
        
        <!-- Main Content -->
         <!--<div class="main-content">-->
          <!--  <header> -->
               <!-- <h1>Welcome, Admin!</h1>-->

				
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

}/* elseif(isset($_SESSION['user_name_client'])){
?>
   <div class="popup_message_for_session"> <?php echo $_SESSION['user_name_client'] . " Login Successfully";?></div>
<?php
} else {
    header('Location: admin_panel_login.php');
    exit;
}*/
?>
