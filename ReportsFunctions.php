<?php
function getReportData($conn, $substation, $monthValue){
    $sql = "SELECT `ATR`, `SUBSTATION`,
            COUNT(ATR) AS ATR_COUNT FROM `actionable_data_may_2025` 
            WHERE `SUBSTATION` = '".$substation."' AND `MONTH_CNT` ".$monthValue." 
            GROUP BY `ATR`, `SUBSTATION`";
    try{
      $result = $conn->query($sql);
   }
   catch (mysqli_sql_exception $e) {
         $message = $e->getMessage();
         echo "<script>console.log('PHP: " . addslashes($message) . "');</script>";
   }
   $data = [];    
   while ($row = $result->fetch_assoc()){
        if(!isset($row['ATR']) || ($row['ATR']=="")){
            $atr = "NO_ATR";
        }
        else{
            $atr = $row['ATR'];
        }
        $count = $row['ATR_COUNT'];
        $data[$atr] = $count;
   } 
   return $data;   
}

function getUniqueSS($conn, $loggedInUserDesignationCode){
    $unitName = null;
    $data = null;
    if ($loggedInUserDesignationCode == 'EE'){
        $unitName = $_SESSION['DIVISION_CODE'];
        $sql = "SELECT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `DIVISION_CODE` = '".$unitName."'";
    }
    if ($loggedInUserDesignationCode == 'SDO'){
        $unitName = $_SESSION['SDO_CODE'];
        $sql = "SELECT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `SDO_CODE` = '".$unitName."'";
    }
    if ($loggedInUserDesignationCode == 'SE'){
        $unitName = $_SESSION['CIRCLE_CODE'];
        $sql = "SELECT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `CIRCLE_CODE` = '".$unitName."'";
    }
    if ($loggedInUserDesignationCode == 'CE'){
        $unitName = $_SESSION['ZONE_CODE'];
        $sql = "SELECT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `ZONE_CODE` = '".$unitName."'";
    }
    try{
        
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $data[] = $row['SUBSTATION'];  // Each $row is an associative array
            
        }
    }
    catch (mysqli_sql_exception $e) {
        $message =  $e->getMessage(); 
        echo "<script>console.log('PHP: " . addslashes($message) . "');</script>";            
    }
    return $data ;
}


function fetchReportUnits($conn) {
    $result = null;
    $DESIGNATION_CODE = null;
    $UNIT_NAMES = null;
    $DESIGNATION_CODE = $_SESSION['DESIGNATION_CODE'];
    $DESIGNATED_UNIT = null;
    

    if(isset($DESIGNATION_CODE) && $DESIGNATION_CODE == 'SDO'){
        $DESIGNATED_UNIT = $_SESSION['SDO_CODE'];
        $sql = "SELECT DISTINCT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE 
        `SDO_CODE` = '".$DESIGNATED_UNIT."'";
    }
    if(isset($DESIGNATION_CODE) && $DESIGNATION_CODE == 'EE'){
        $DESIGNATED_UNIT = $_SESSION['DIVISION_CODE'];
        $sql = "SELECT DISTINCT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE 
        `DIVISION_CODE` = '".$DESIGNATED_UNIT."'";
    }
    if(isset($DESIGNATION_CODE) && ($DESIGNATION_CODE == 'SE')){
        $DESIGNATED_UNIT = $_SESSION['CIRCLE_CODE'];
        $sql = "SELECT DISTINCT `DIVISION_CODE` FROM `HIERARCHY_MAPPING` WHERE 
        `CIRCLE_CODE` = '".$DESIGNATED_UNIT."'";
    }
    if(isset($DESIGNATION_CODE) && ($DESIGNATION_CODE == 'CE')){
        $DESIGNATED_UNIT = $_SESSION['ZONE_CODE'];
        $sql = "SELECT DISTINCT `DIVISION_CODE` FROM `HIERARCHY_MAPPING` WHERE 
        `ZONE_CODE` = '".$DESIGNATED_UNIT."'";
    }
    
    $result = queryRun($conn,$sql);
    while($row = $result->fetch_assoc()) {
        if($DESIGNATION_CODE == 'SE' || $DESIGNATION_CODE == 'CE'){
            $UNIT_NAMES[] = $row['DIVISION_CODE'];
        }
        if($DESIGNATION_CODE == 'SDO' || $DESIGNATION_CODE == 'EE'){
            $UNIT_NAMES[] = $row['SUBSTATION'];
        }
    }
    return $UNIT_NAMES;
}

function getATRcountData($result){
    $ATRarray = [];
    $ATRarray['DC'] = $ATRarray['BR'] = $ATRarray['PD'] = $ATRarray['NO_ATR'] = $ATRarray['WT'] = 0 ;
    while($row = $result->fetch_assoc()) {    
        if(isset($row['ATR']) && $row['ATR'] == 'DC'){
            $ATRarray['DC'] = $row['ATR_CNT'];
        }
        if(isset($row['ATR']) && $row['ATR'] == 'BR'){
            $ATRarray['BR'] = $row['ATR_CNT'];
        }
        if(isset($row['ATR']) && $row['ATR'] == 'WT'){
            $ATRarray['WT'] = $row['ATR_CNT'];    
        }
        if(isset($row['ATR']) && $row['ATR'] == 'PD'){
            $ATRarray['PD'] = $row['ATR_CNT'];
        }
        if(empty($row['ATR'])){
            $ATRarray['NO_ATR'] = $row['ATR_CNT'];
        }        
    }
    return $ATRarray;
}

function getSubstations($conn, $divisionUnit) {
    $sql = "SELECT DISTINCT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `DIVISION_CODE` = '".$divisionUnit."'";
    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
            $message = $e->getMessage();
         echo "<script>console.log(".$message.")</script>";
    }

    while($row = $result->fetch_assoc()) {        
            $UNIT_NAMES[] = $row['SUBSTATION'];
    }
    return $UNIT_NAMES;
}

?>