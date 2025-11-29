<?php
session_start();
include 'Operations.php';
include 'Connection.php';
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
$divCode = "DIV362691";
$discom = "MVVNL";

?>

<!DOCTYPE html>
<html>
<head>
    <script src="Script.js"></script>
    <link rel="stylesheet" type="text/css" href="Basic.css">
    <title>Disconnection Portal</title>
    
</head>
<body>

<?php include 'Header.php'; ?>
<?php include 'Sidebar.php'; ?>

<div class="content" >
    <div class="form-section">
        <form id="MainForm" method="POST" action = "/DP/AccountHistory.php" enctype="multipart/form-data">
            <div id="AccountHistory" class="AccountHistory" style="display: block">    
                <input class="form-input" type="number" name="AccountId" max = "9999999999" pattern="\d*" inputmode="numeric" placeholder="Account Id">
                <button class="btn "  type="Submit" name="Submit">SUBMIT</button>
            </div>    
        </form>
    </div>

    <div id="table-section" class="table-section" style="display:block">
        
        <h5>ACCOUNT ID 
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST"){
                echo (string)$_POST['AccountId']; }?></h5>
        <table>
            <tr>
                <th>S.No</th>
                <th>METER_BADGE_NO</th>
                <th>SERIAL</th>
                <th>RECORDED</th>
                <th>SOURCE</th>
                <th>CONS</th>
                <th>C.R.</th>
                <th>LAT</th>
                <th>LON</th>
                <th>MONTH YEAR</th>

            </tr>
            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST"){
                $accountId= (string)$_POST['AccountId'];
                $count = 1;
                for ($i = 0; $i < count($year); $i++) {
                    for ($j = 1; $j <= count($months); $j++) {
                        $tableName = "MASTER_".$discom."_".$divCode."_".$months[$j]."_".$year[$i];
                        $query = "SHOW TABLES LIKE '$tableName'";
                        $result = $conn->query($query);
                        if ($result && $result->num_rows > 0) {
                            $sql = "SELECT `ACCT_ID`,`LAT`,`LON`,`SERIAL_NBR`,`METER_BADGE_NO`,`MR_SOURCE_CD`,
                                    `MTR_NO_RECORDED`, `CLOSE_READING`, `CONSUMPTION_CURR_MNTH`
                                    FROM ".$tableName." WHERE `ACCT_ID` = '".$accountId."'";
                            $data = null;
                            try{
                                $result = $conn->query($sql);
                            }
                              catch (mysqli_sql_exception $e) {
                                 echo "Database error: " . $e->getMessage();
                            }
                            while ($row = $result->fetch_assoc()):?>
                            <tr>
                                <td><?= htmlspecialchars($count) ?></td>
                                <td><?= htmlspecialchars($row['METER_BADGE_NO']) ?></td>
                                <td><?= htmlspecialchars($row['SERIAL_NBR']) ?></td>
                                <td><?= htmlspecialchars($row['MTR_NO_RECORDED']) ?></td>
                                <td><?= htmlspecialchars($row['MR_SOURCE_CD']) ?></td>
                                <td><?= htmlspecialchars($row['CONSUMPTION_CURR_MNTH']) ?></td>
                                <td><?= htmlspecialchars($row['CLOSE_READING']) ?></td>
                                <td><?= htmlspecialchars($row['LAT']) ?></td>
                                <td><?= htmlspecialchars($row['LON']) ?></td>
                                <td><?= htmlspecialchars($months[$j]."_".$year[$i]) ?></td>
                            </tr>
                            <?php $count = $count +1;
                            endwhile; 
                        } 
                    }   
                 }
            }
            
            ?>
        </table>
    </div>
</div>




<script>
        function showDiv(divId) {
            if(divId === "AccountHistory")
            {
                console.log("Name is: OBSV " );
                let divs = document.querySelectorAll('.table-section');
                divs.forEach(div => div.style.display = 'block');
            }
            if(divId === "SubmitAcctId")
            {
                console.log("Name is: OBSV2 " );
                let divs = document.querySelectorAll('.table-section');
                divs.forEach(div => div.style.display = 'block');
            }
        }
    </script>

</body>
</html>
