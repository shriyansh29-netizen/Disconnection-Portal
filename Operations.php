<?php
$months = array(
   12 => "JAN",
   11 =>"FEB",
   10 =>"MAR",
   9 =>"APR",
   8 =>"MAY",
   7 => "JUN",
   6 => "JUL",
   5 => "AUG",
   4 => "SEP",
   3 => "OCT",
   2 => "NOV",
   1 => "DEC");
$year = array(
   "2025","2024","2023","2022","2021","2020","2019");
   
function uniqueSS($divName){
    $sql = "SELECT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `DIVISION_CODE` = '".$divName."'";
    try{
       $result = $conn->query($sql);
       echo $result;
        
      }
      catch (mysqli_sql_exception $e) {
         echo "Database error: " . $e->getMessage();             
      }
}

function queryRun($conn, $sql){
   $result = null;
    try{
        $result = $conn->query($sql);
        
    }
    catch (mysqli_sql_exception $e) {
            $message = $e->getMessage();
            echo "<script>console.log(".$message.")</script>";
    }
    
    return $result;
}

function validateLogin($username, $password){
    $sql = "SELECT * FROM `USERS_TABLE` WHERE `USERNAME` = '".$username."' AND `PASSWORD` = '".$password."'";
    $SERVERNAME = "localhost";  // Database host
    $USERNAME = "root";         // Database username
    $PASSWORD = "";             // Database password
    $DBNAME = "DISCPORT";  // Database name

    // Create connection
    $conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DBNAME);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    try{
      $result = $conn->query($sql);
   }
   catch (mysqli_sql_exception $e) {
         $message = $e->getMessage();
         echo "<script>console.log('PHP: " . addslashes($message) . "');</script>";
   }
   if ($result->num_rows > 0) {
    
      session_start();
      while($row = $result->fetch_assoc()) {
         $_SESSION['USERNAME'] = $row['USERNAME'];
         $_SESSION['PASSWORD'] = $row['PASSWORD'];
         $_SESSION['EMAIL'] = $row['EMAIL'];
         $_SESSION['PHONE_NO'] = $row['PHONE_NO'];
         $_SESSION['SUBSTATION'] = $row['SUBSTATION'];
         $_SESSION['SDO_CODE'] = $row['SDO_CODE'];
         $_SESSION['DIVISION_CODE'] = $row['DIVISION_CODE'];
         $_SESSION['CIRCLE_CODE'] = $row['CIRCLE_CODE'];
         $_SESSION['ZONE_CODE'] = $row['ZONE_CODE'];
         $_SESSION['DISCOM_CODE'] = $row['DISCOM_CODE'];
         $_SESSION['DESIGNATION_CODE'] = $row['DESIGNATION_CODE'];
         $_SESSION['DESIGNATION_NAME'] = $row['DESIGNATION_NAME'];
         
      }
      updatePermission($conn);
      updateUserLevelDetails($conn, $_SESSION['DESIGNATION_CODE']);
      return true;
   } else {
         echo "No results found.";
         return false;
      }
}

function updatePermission($conn)
{
   $designationCode =  $_SESSION['DESIGNATION_CODE'];
   $permissionArray = getPermissionArray($conn, $designationCode);
   //$uniquePermsissionPage = getUniquePermissionsPage($conn);
    
}

function updateUserLevelDetails($conn, $designationCode)
{
   $DESIGNATION_CODE = $_SESSION['DESIGNATION_CODE'];   
   $sql = "SELECT * FROM `HIERARCHY_LEVEL` WHERE `DESIGNATION_CODE` = '".$DESIGNATION_CODE."'";
    
   try{
      $result = $conn->query($sql);
   }
   catch (mysqli_sql_exception $e) {
         $message = $e->getMessage();
         echo "<script>console.log(".$message.")</script>";
   }
   while($row = $result->fetch_assoc()) {
      $_SESSION['LEVEL_NO'] = $row['LEVEL_NO'];
      $_SESSION['LEVEL_UNIT_CODE_NAME'] = $row['LEVEL_UNIT_CODE_NAME'];
      $LOWER_LEVEL_NO = 1;
      if($row['LEVEL_NO'] !=1){
         $LOWER_LEVEL_NO = $LEVEL_NO - 1;
      }
   }
}



function getPermissionArray($conn, $designationCode)
{
   $sql = "SELECT * FROM `PERMISSIONS` WHERE `DESIGNATION_CODE` = '".$designationCode."'";
   $permissionArray [] = null;
   $result = null;
   
   try{
         $result = $conn->query($sql);
   }
   catch(mysqli_sql_exception $e){
      $message = $e->getMessage();
      echo "<script>console.log(".$message.")</script>";
   }
   
   while ($row = $result->fetch_assoc()){
         $_SESSION[$row['PERMISSION_PAGE']] = $row['PERMISSION_VALUE'];
         //$permissionArray [] = $row;
         $permissionArray [$row['PERMISSION_PAGE']] = $row['PERMISSION_VALUE'];
   }
   return $permissionArray;
}

function getUniquePermissionsPage($conn){
   $sql = "SELECT DISTINCT `PERMISSION_PAGE` FROM `PERMISSIONS`";
   $permission_page [] = null;
   try{
      $result = $conn->query($sql);
   }
   catch(mysqli_sql_exception $e){
      $message = $e->getMessage();
      echo "<script>console.log(".$message.")</script>";
   }
   while($row = $result->fetch_assoc()){
      $permission_page [] = $row;
   }
   return $permission_page;
}

?>
