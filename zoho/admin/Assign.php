<?php
include('database_connection.php');
include('panel.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link rel="stylesheet" href="assignment_styling.css"/>
</head>

<body>
<div class="container">
    <table>
        <tr>
            <td>Admin:</td>
            <td>
                <select name="Admin">
                <option disabled selected value></option>
                    <?php 
                    $sql = "SELECT * FROM zoho_admintable";
                    $connect_sql = $connection->query($sql);

                    while ($row = $connect_sql->fetch_assoc()) {
                    ?>
                        <option value="<?php echo $row['user_name']; ?>"><?php echo $row['user_name']; ?></option>
                    <?php 
                    } 
                    ?>
                </select>
            </td>
        </tr>
        
        <tr>
            <td>Customer:</td>
            <td>
                <select name="Customer">
                <option disabled selected value></option>
                    <?php 
                    $sql_2 = "SELECT * FROM zoho_client";
                    $connect_sql_2 = $connection->query($sql_2);

                    while ($row_customer = $connect_sql_2->fetch_assoc()) {
                    ?>
                        <option value="<?php echo $row_customer['user_name']; ?>"><?php echo $row_customer['user_name']; ?></option>
                    <?php 
                    } 
                    ?>
                </select>
            </td>
        </tr>
    </table>
    <input type="submit" value="assign" name="Assign">
</div>
</body>
</html>
