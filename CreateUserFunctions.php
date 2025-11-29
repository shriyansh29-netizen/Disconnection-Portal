<?php 
//session_start();
include 'Connection.php'; 
include 'ConstVar.php';


function fetchUnits($conn) {
    $result = null;
    $DESIGNATION_CODE = null;
    $LOWER_LEVEL_NO = null;
    $DESIGNATION_CODE = $_SESSION['DESIGNATION_CODE'];
    
    $LEVEL_NO = $_SESSION['LEVEL_NO'];
    $LOWER_LEVEL_NO = $LEVEL_NO - 1;
    $LEVEL_UNIT_CODE_NAME = $_SESSION['LEVEL_UNIT_CODE_NAME'];

    $sql = "SELECT * FROM `HIERARCHY_LEVEL` WHERE `LEVEL_NO` = ".$LOWER_LEVEL_NO;
        
    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        $message = $e->getMessage();
        echo "<script>console.log(".$message.")</script>";
    }
    $LOWER_LEVEL_UNIT_CODE_NAME = null;
    while($row = $result->fetch_assoc()) {
        $LOWER_DESIGNATION_NAME = $row['DESIGNATION_NAME'];
        $_SESSION['LOWER_DESIGNATION_NAME'] = $row['DESIGNATION_NAME'];
        
        
        $LOWER_DESIGNATION_CODE = $row['DESIGNATION_CODE'];
        $_SESSION['LOWER_DESIGNATION_CODE'] = $row['DESIGNATION_CODE'];
        
        $LOWER_LEVEL_UNIT_CODE_NAME = $row['LEVEL_UNIT_CODE_NAME'];
        $_SESSION['LOWER_LEVEL_UNIT_CODE_NAME'] = $row['LEVEL_UNIT_CODE_NAME'];
        
    }
    $senior_level_unit_code_name = $_SESSION['LEVEL_UNIT_CODE_NAME'];
    $senior_level_unit_value = $_SESSION[$senior_level_unit_code_name];

    $sql = "SELECT DISTINCT `".$LOWER_LEVEL_UNIT_CODE_NAME."` FROM `HIERARCHY_MAPPING` WHERE `"
            .$senior_level_unit_code_name."` = '".$senior_level_unit_value."'";
    
    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        $message = $e->getMessage();
        echo "<script>console.log(".$message.")</script>";
    }

    while($row = $result->fetch_assoc()) {
        $UNIT_NAMES[] = $row[$LOWER_LEVEL_UNIT_CODE_NAME];
    }
    return $UNIT_NAMES;
}

/*
*/


function fetchUsers($conn, $new_user_level_unit_code_name){
    $loggedInUser_level_unit_code_name = $_SESSION['LEVEL_UNIT_CODE_NAME'];
    $senior_level_unit_code_name = $_SESSION['LEVEL_UNIT_CODE_NAME'];
    $loggedInUser_level_unit_value = $_SESSION[$senior_level_unit_code_name];
    $lower_designation_code = $_SESSION['LOWER_DESIGNATION_CODE'];
    $sql = "SELECT `USERNAME`, `PHONE_NO`, `DESIGNATION_NAME`, `".$new_user_level_unit_code_name."` FROM `USERS_TABLE` 
        WHERE `".$loggedInUser_level_unit_code_name."` = '".$loggedInUser_level_unit_value."' AND
        `DESIGNATION_CODE` = '".$lower_designation_code."'";
    
    $data [] = null;
    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        $message = $e->getMessage();
        echo "<script>console.log(".$message.")</script>";
    }
    
    while($row = $result->fetch_assoc()) {
        $data [] = $row ;        
    }
    return $data;
    
}
?>
