<?php
session_start();
if(isset($_SESSION['user_name_admin'])) {
?>
   <div class="popup_message_for_session"><?php echo $_SESSION['user_name_admin'] . " Login Successfully"; ?></div>
   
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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Untitled Document</title>
    <link rel="stylesheet" href="panel.css"/>
</head>

<body>
    <div class="header">
        <i class="login"><a href="admin_panel_login.php">Login</a></i>
        <i class="logout"><a href="logout.php">Logout</a></i>    
		</div>
    <div id="left">
        <i class="adminpanel" style="font-size:20px;"><b>Dashboard</b></i>
        <hr/>
        <i class="home"><a href="home.php">HOME</a></i>
        <ul class="dropdown">
          <li>
                <hr/>
              <i>Customer <span class='arrow-icon-for-dropdown'> &#129171;</span></i>
              <div class="dropdown-content">
          <li><i><a href="admin_panel_registration.php">Add Customer</a></i></li>
                    <li><i><a href="view_customer_details.php">View Customer</a></i></li>
                </div>
            </li>
        </ul>
    </div>
    <div id="right">
        <!-- Content for the right side -->
    </div>
</body>
</html>
