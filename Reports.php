<?php 
    session_start();
    include 'Connection.php';
    include 'Operations.php'; 
    include 'ConstVar.php';
    include 'CreateUserFunctions.php';
    include 'ReportsFunctions.php';
    $unitNames = fetchReportUnits($conn);
    $designationName = null;
        
?>

<!DOCTYPE html>
<html>
<head>
    <title>DISCONNECTION PORTAL</title>
    <link rel="stylesheet" type="text/css" href="Basic.css">
    <link rel="stylesheet" type="text/css" href="Header.css">
    <link rel="stylesheet" type="text/css" href="Button.css">
    <script src="Script.js"></script>
    
</head>
<body>

<?php include 'Header.php'; ?>
<?php include 'Sidebar.php'; ?>
<nav class="sub-sub-header">
<form method="POST" action="/DP/Reports.php">
    <div class="dropdown">
        <button type="button">SELECT UNITS ▼</button>
        <div class="dropdown-content">
            <?php foreach($unitNames as $unitName): ?>          
                <label><input type="checkbox" name="options[]" value="<?php echo $unitName; ?>"><?php echo $unitName; ?></label>
            <?php endforeach; ?>  
        </div>
    </div>
    <button type="submit" value = "submit">GENERATE REPORT</button>
</form>
</nav>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['options'])) {
    $curMonATR = [];
    $preMonATR = [];
    
    $DESIGNATION_CODE = $_SESSION['DESIGNATION_CODE'];    
    if(isset($DESIGNATION_CODE) && ($DESIGNATION_CODE == 'SDO' || $DESIGNATION_CODE == 'EE')){   
        $substationUnits = $_POST['options']; 
?>       
    <table>
        <caption>Report Date <?= $CURRENT_DATE ?></caption>
        <tr>
            <th>SUBSTATION</th>
            <th>ATR TYPE</th>
            <th>CURRENT MONTH</th>
            <th>PREVIOUS MONTH</th>  
        </tr>
<?php
    foreach ($substationUnits as $substation) {
        $curMonthATRsql = "SELECT `ATR`, COUNT(*) AS ATR_CNT FROM `".$actionableDataTableName.
        "` WHERE `SUBSTATION` = '".$substation."'  AND `MONTH_CNT` = '1' GROUP BY `ATR`";
        $preMonthATRsql = "SELECT `ATR`, COUNT(*) AS ATR_CNT FROM `".$actionableDataTableName.
        "` WHERE `SUBSTATION` = '".$substation."'  AND `MONTH_CNT` > 1 GROUP BY `ATR`";
        
        $resultCurMonth = queryRun($conn,$curMonthATRsql); 
        $curMonATR = getATRcountData($resultCurMonth);
        $resultPreMonth = queryRun($conn,$preMonthATRsql);
        $preMonATR = getATRcountData($resultPreMonth);
        
?>
        <tr>
            <td rowspan="6"><?= $substation ?></td>
            <td>Disconnected</td>
            <td><?= $curMonATR['DC']; ?></td>
            <td><?= $preMonATR['DC']; ?></td>
            
        </tr>
        <tr>
            <td>PD in progress</td>
            <td><?= $curMonATR['PD']; ?></td>
            <td><?= $preMonATR['PD']; ?></td>
        </tr>
        <tr>
            <td>BR Required</td>
            <td><?= $curMonATR['BR']; ?></td>
            <td><?= $preMonATR['BR']; ?></td>
        </tr>
        <tr>
            <td>Wrong Tagging</td>
            <td><?= $curMonATR['WT'] ?></td>
            <td><?= $preMonATR['WT'] ?></td>
        </tr>
        <tr>
            <td>ATR Pending</td>
            <td><?= $curMonATR['NO_ATR'] ?></td>
            <td><?= $preMonATR['NO_ATR'] ?></td>
        </tr>
        <tr>
            <td>Total</td>
            <td><?= $curMonATR['NO_ATR'] + $curMonATR['BR'] + $curMonATR['DC'] + $curMonATR['PD'] + $curMonATR['WT'] ;?></td>
            <td><?= $preMonATR['NO_ATR'] + $preMonATR['BR'] + $preMonATR['DC'] + $preMonATR['PD'] + $preMonATR['WT'] ;?></td>
        </tr>
        <BR>
        
        <?php 
    }
    }

    if(isset($DESIGNATION_CODE) && ($DESIGNATION_CODE == 'CE' || $DESIGNATION_CODE == 'SE')){   
        foreach ($_POST['options'] as $divisionUnit) {
            $substationUnits = getSubstations($conn, $divisionUnit);
        
    ?>       
        <table>
            <caption>Report Date - <?= $CURRENT_DATE ?> :  Division - <?= $divisionUnit ?></caption>
            <tr>
                <th>SUBSTATION</th>
                <th>ATR TYPE</th>
                <th>CURRENT MONTH</th>
                <th>PREVIOUS MONTH</th>  
            </tr>
    <?php
        foreach ($substationUnits as $substation) {
            $curMonthATRsql = "SELECT `ATR`, COUNT(*) AS ATR_CNT FROM `".$actionableDataTableName.
            "` WHERE `SUBSTATION` = '".$substation."'  AND `MONTH_CNT` = '1' GROUP BY `ATR`";
            $preMonthATRsql = "SELECT `ATR`, COUNT(*) AS ATR_CNT FROM `".$actionableDataTableName.
            "` WHERE `SUBSTATION` = '".$substation."'  AND `MONTH_CNT` > 1 GROUP BY `ATR`";
            
            $resultCurMonth = queryRun($conn,$curMonthATRsql); 
            $curMonATR = getATRcountData($resultCurMonth);
            $resultPreMonth = queryRun($conn,$preMonthATRsql);
            $preMonATR = getATRcountData($resultPreMonth);
    ?>
            <tr>
                <td rowspan="6"><?= $substation ?></td>
                <td>Disconnected</td>
                <td><?= $curMonATR['DC']; ?></td>
                <td><?= $preMonATR['DC']; ?></td>
                
            </tr>
            <tr>
                <td>PD in progress</td>
                <td><?= $curMonATR['PD']; ?></td>
                <td><?= $preMonATR['PD']; ?></td>
            </tr>
            <tr>
                <td>BR Required</td>
                <td><?= $curMonATR['BR']; ?></td>
                <td><?= $preMonATR['BR']; ?></td>
            </tr>
            <tr>
                <td>Wrong Tagging</td>
                <td><?= $curMonATR['WT'] ?></td>
                <td><?= $preMonATR['WT'] ?></td>
            </tr>
            <tr>
                <td>ATR Pending</td>
                <td><?= $curMonATR['NO_ATR'] ?></td>
                <td><?= $preMonATR['NO_ATR'] ?></td>
            </tr>
            <tr>
                <td>Total</td>
                <td><?= $curMonATR['NO_ATR'] + $curMonATR['BR'] + $curMonATR['DC'] + $curMonATR['PD'] + $curMonATR['WT'] ;?></td>
                <td><?= $preMonATR['NO_ATR'] + $preMonATR['BR'] + $preMonATR['DC'] + $preMonATR['PD'] + $preMonATR['WT'] ;?></td>
            </tr>
            <BR>
            
            <?php 
        }
        }
    }
}
         ?>
    </table>

</body>
</html>
