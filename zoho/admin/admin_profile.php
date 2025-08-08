<?php
include("panel.php");
include('database_connection.php');
if(!$_SESSION){
session_start();
}
if(isset($_POST['submit'])) {
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // Validate form inputs
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = 'All fields are required.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match.';
    } else {
        // Get current password from the database
        $stmt = $connection->prepare("SELECT password FROM zoho_admintable WHERE id=1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $storedPassword = $row['password'];

            // Verify the current password
            if (!password_verify($currentPassword, $storedPassword)) {
                $error = 'Current password is incorrect.';
            } else {
                // Hash the new password
                $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update the password in the database
                $updateStmt = $connection->prepare("UPDATE users SET password = ? WHERE username = ?");
                $updateStmt->bind_param("ss", $newPasswordHash, $username);
                if ($updateStmt->execute()) {
                    $success = 'Password changed successfully.';
                } else {
                    $error = 'Failed to update the password.';
                }
            }
        } else {
            $error = 'User not found.';
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assignment_styling.css">
    <title>Change Password</title>
</head>
<body>
<div class="container">
  <fieldset>
    <h2 style="margin-left:0px; text-align:center; margin-bottom:10px; padding-top:9px; padding-bottom:5px;">Change Password</h2>
    <?php if (isset($success)): ?>
        <p style="color: green;"><?php echo $success; ?></p>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="POST" action="">
        <label for="currentPassword"></label>
        <input type="password" name="currentPassword" id="currentPassword" placeholder="Current Password" required><br><br>
        
        <label for="newPassword"></label>
        <input type="password" name="newPassword" id="newPassword" placeholder="New Password" required><br><br>
        
        <label for="confirmPassword"></label>
        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm Password" required><br><br>
        
        <button type="submit" name="submit" id="submit"><p style="text-align:center;">Change Password</p></button>
    </form>
    </fieldset>
    </div>
</body>
</html>
