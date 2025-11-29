<?php session_start(); ?>
<?php include 'ConstVar.php'; ?>
<?php include 'Connection.php'; ?>
<?php include 'DCSGReportFunctions.php'; ?>
<?php 
    $sql = "SELECT `ACCT_ID`, `NAME`, `ADDRESS`, `PAY_DATE`, `PAY_AMT`, `TOTAL_OUTSTANDING`, `INSTALLATION_DATE`, 
    `SUBSTATION` , `CURRENT_ASSESSMENT`
    FROM `".$masterDataTableName."` WHERE `TOTAL_OUTSTANDING` > 10000  ORDER BY `TOTAL_OUTSTANDING`" ;

    $data = null;
    $DBNAME = "DISCPORT";
    $conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DBNAME);

    try{
        $mainResult = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        echo "Database error: " . $e->getMessage();
    }
    $cnt = 1;
    while ($mainRow = $mainResult->fetch_assoc()):
            
        $ACCT_ID = $mainRow['ACCT_ID'];
        $NAME = $mainRow['NAME'];
        $ADDRESS = $mainRow['ADDRESS'];
        $PAY_DATE = $mainRow['PAY_DATE'];
        $PAY_AMT = $mainRow['PAY_AMT'];
        $TOTAL_OUTSTANDING = $mainRow['TOTAL_OUTSTANDING'];
        $INSTALLATION_DATE = $mainRow['INSTALLATION_DATE'];
        $SUBSTATION = $mainRow['SUBSTATION'];
        $CURRENT_ASSESSMENT = $mainRow['CURRENT_ASSESSMENT'];
        $RATIO = 0;
        $MONTH_CNT = 1;
        $ATR = null;
        $EXTRA = null;
        if(tableExists($prevActionableDataTableName,$conn)){
            $sql = "SELECT * FROM `".$prevActionableDataTableName."` WHERE `ACCT_ID` = '".$ACCT_ID."'";
            try{
                $result = $conn->query($sql);
            }
            catch (mysqli_sql_exception $e) {
                echo "<script>console.log". $e->getMessage().";</script>";
            }
            $message  = "haha  <br>";
            if ($row = $result->fetch_assoc()){
                //print_r($row);
                $LM_PAY_DATE = $row['PAY_DATE'];
                $LM_PAY_AMT = $row['PAY_AMT'];
                $LM_TOTAL_OUTSTANDING = $row['TOTAL_OUTSTANDING'];
                $LM_INSTALLATION_DATE = $row['INSTALLATION_DATE'];
                $LM_SUBSTATION = $row['SUBSTATION'];
                $LM_CURRENT_ASSESSMENT = $row['CURRENT_ASSESSMENT'];
                $LM_RATIO = 0;
                $LM_MONTH_CNT = $row['MONTH_CNT'];
                $LM_ATR = $row['ATR'];
                $MONTH_CNT = $LM_MONTH_CNT + 1;
                
                $pay_ratio = 0;
                $PAY_DATE = DateTime::createFromFormat('d-M-Y', $PAY_DATE);
                $PAY_DATE_MONTH = $PAY_DATE->format('m');
                $PAY_DATE_YEAR = $PAY_DATE->format('Y');
                if((($PAY_DATE_YEAR == $CURRENT_YEAR) && ($CURRENT_MONTH-$PAY_DATE_MONTH)==1) || 
                        (($PAY_DATE_YEAR < $CURRENT_YEAR) && ($CURRENT_MONTH-$PAY_DATE_MONTH)==-11)){
                            $pay_ratio =(float)$PAY_AMT/($TOTAL_OUTSTANDING-(float)$CURRENT_ASSESSMENT);
                            if($pay_ratio > 0.25){
                                $MONTH_CNT = 1;
                                
                            }
                            
                        }
                $ATR = $LM_ATR;        
            }
        }


                
        if (!is_null($PAY_DATE) && $PAY_DATE !== ''){
            $PAY_DATE = $mainRow['PAY_DATE'];
            $PAY_DATE = DateTime::createFromFormat('d-M-Y', $PAY_DATE);
            
            $PAY_DATE_MONTH = $PAY_DATE->format('m');
            $PAY_DATE_YEAR = $PAY_DATE->format('Y');
            $PAY_DATE = $mainRow['PAY_DATE'];
            $sqlIns = "INSERT INTO `".$actionableDataTableName."`(`ACCT_ID`, `NAME`, `ADDRESS`, `PAY_DATE`, `PAY_AMT`, `TOTAL_OUTSTANDING`,
                    `INSTALLATION_DATE`, `SUBSTATION`, `CURRENT_ASSESSMENT`, `RATIO`, `ATR`, `MONTH_CNT`, `EXTRA`) VALUES 
                    ('$ACCT_ID', '$NAME', '$ADDRESS', '$PAY_DATE', $PAY_AMT, $TOTAL_OUTSTANDING, '$INSTALLATION_DATE',
                    '$SUBSTATION', '$CURRENT_ASSESSMENT', $RATIO, '$ATR', $MONTH_CNT, '$EXTRA')";
            if((($PAY_DATE_YEAR == $CURRENT_YEAR) && ($CURRENT_MONTH-$PAY_DATE_MONTH)>=3) || 
                (($PAY_DATE_YEAR < $CURRENT_YEAR) && ($CURRENT_MONTH-$PAY_DATE_MONTH)>-9)){
                try{
                        $conn->query($sqlIns);
                        
                    }
                catch (mysqli_sql_exception $e) {
                    echo "<script>console.log". $e->getMessage().";</script>";
                }    
            }    
        }
    endwhile;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Disconnection Portal</title>
    <link rel="stylesheet" type="text/css" href="Basic.css">
    <script src="Script.js"></script>
</head>
<body>


<?php include 'Header.php'; ?>
<?php include 'Sidebar.php'; ?>


<div class="content" >
    
    <div class="table-section">
        <h3>Defaulters List</h3>
        <table>
            <tr>
                <th>S.NO</th>
                <th>ACCT_ID</th>
                <th>NAME</th>
                <th>ADDRESS</th>
                <th>PAY_DATE</th>
                <th>PAY_AMT</th>
                <th>TOTAL_OUTSTANDING</th>
                <th>ATR</th>
                <th>MONTH_CNT</th>
            </tr>
            <?php //$i = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                 
            </tr>
            <?php //endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>
