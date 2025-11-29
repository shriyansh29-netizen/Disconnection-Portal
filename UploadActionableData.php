<?php session_start(); ?>
<?php include 'ConstVar.php'; ?>
<?php include 'Connection.php'; ?>
<?php 
    $sql = "SELECT `ACCT_ID`, `NAME`, `ADDRESS`, `SUPPLY_TYPE`, `PAY_DATE`, `PAY_AMT`, `TOTAL_OUTSTANDING`, `INSTALLATION_DATE`, 
    `SUBSTATION` , `CURRENT_ASSESSMENT`
    FROM `MASTER_MVVNL_DIV362691_FEB_2025` WHERE `TOTAL_OUTSTANDING` > 10000  ORDER BY `TOTAL_OUTSTANDING`" ;

    $data = null;
    $DBNAME = "DISCPORT";
    $conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DBNAME);

    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        echo "Database error: " . $e->getMessage();
    }
    $cnt = 1;
    
    while ($row = $result->fetch_assoc()):
            
        $ACCT_ID = $row['ACCT_ID'];
        $NAME = $row['NAME'];
        $ADDRESS = $row['ADDRESS'];
        $SUPPLY_TYPE = $row['SUPPLY_TYPE'];
        $PAY_DATE = $row['PAY_DATE'];
        $PAY_AMT = $row['PAY_AMT'];
        $TOTAL_OUTSTANDING = $row['TOTAL_OUTSTANDING'];
        $INSTALLATION_DATE = $row['INSTALLATION_DATE'];
        $SUBSTATION = $row['SUBSTATION'];
        $CURRENT_ASSESSMENT = $row['CURRENT_ASSESSMENT'];
        $RATIO = 0;
        $MONTH_CNT = 1;
        $ATR = null;
        $EXTRA = null;
        $flagIns = true;
        $starts = ['3', '4', '7'];
            foreach ($starts as $ch) {
                if (str_starts_with($SUPPLY_TYPE, $ch)) {
                    $flagIns = false;
                    break;
                }
            }
                
        if (!is_null($PAY_DATE) && $PAY_DATE !== '' && $flagIns){
                       
            $PAY_DATE = DateTime::createFromFormat('d-M-Y', $PAY_DATE);
            
            $PAY_DATE_MONTH = $PAY_DATE->format('m');
            $PAY_DATE_YEAR = $PAY_DATE->format('Y');
            $PAY_DATE = $row['PAY_DATE'];
            
            $sqlIns = "INSERT INTO `".$actionableDataTableName."`(`ACCT_ID`, `NAME`, `ADDRESS`, `PAY_DATE`, `PAY_AMT`, `TOTAL_OUTSTANDING`,
                    `INSTALLATION_DATE`, `SUBSTATION`, `CURRENT_ASSESSMENT`, `RATIO`, `ATR`, `MONTH_CNT`, `EXTRA`) VALUES 
                    ('$ACCT_ID', '$NAME', '$ADDRESS', '$PAY_DATE', $PAY_AMT, $TOTAL_OUTSTANDING, '$INSTALLATION_DATE',
                    '$SUBSTATION', '$CURRENT_ASSESSMENT', $RATIO, '$ATR', $MONTH_CNT, '$EXTRA')";
            if((($PAY_DATE_YEAR == $CURRENT_YEAR) && ($CURRENT_MONTH-$PAY_DATE_MONTH)>=3) || 
                (($PAY_DATE_YEAR < $CURRENT_YEAR) && ($CURRENT_MONTH-$PAY_DATE_MONTH)>-9)){
                try{
                        $conn->query($sqlIns);
                        //echo $ACCT_ID."--";
                    }
                catch (mysqli_sql_exception $e) {
                    echo "Database error: " . $e->getMessage();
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
