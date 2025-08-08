<?php
include('database_connection.php');
$admin_table="CREATE TABLE zoho_admintable(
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


?>







