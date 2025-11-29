<?php 
session_start();
include 'Connection.php';
include 'Operations.php';
include 'ConstVar.php';

$DBNAME = "DISCPORT";  // Database name
$designationCode = $_SESSION['DESIGNATION_CODE'];
$atrPagePermission = $_SESSION['ATR_PAGE'];
$unitCode = null;

if (!empty($designationCode) && $designationCode == 'JE') {
    $unitCode = $_SESSION['SUBSTATION'];
}

// Pagination setup
$rowsPerPage = 20;  
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $rowsPerPage;

// Create connection
$conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DBNAME);

// Get total row count for pagination
$sqlCount = "SELECT COUNT(*) AS total FROM `".$actionableDataTableName."` WHERE `SUBSTATION` = '".$unitCode."'";
$totalResult = $conn->query($sqlCount);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rowsPerPage);

// Main query with LIMIT
$sql = "SELECT `ACCT_ID`, `NAME`, `ADDRESS`, `PAY_DATE`, `PAY_AMT`, `TOTAL_OUTSTANDING`, 
               `INSTALLATION_DATE`, `SUBSTATION`, `CURRENT_ASSESSMENT`, `MONTH_CNT`, `ATR`
        FROM `".$actionableDataTableName."` 
        WHERE `SUBSTATION` = '".$unitCode."' 
        ORDER BY `TOTAL_OUTSTANDING` DESC 
        LIMIT $rowsPerPage OFFSET $offset";

$data = null;
$pageUrl = "/DP/ATR_Page.php";
if ($page > 1){    
    $pageUrl = $pageUrl."?page=".$page;
} 

?>

<!DOCTYPE html>
<html>
<head>
    <title>Disconnection Portal</title>
    <link rel="stylesheet" type="text/css" href="Basic.css">
    <link rel="stylesheet" type="text/css" href="Header.css">
    <script src="Script.js"></script>
</head>
<body>

<?php include 'Header.php'; ?>
<?php include 'Sidebar.php'; ?>

<form id="MainForm" method="POST" action="<?=$pageUrl?>" enctype="multipart/form-data">
<div class="content">
    <div class="table-section">
        <h3>Defaulters List    
        <button class="btn" type="Submit" name="SubmitATR">SUBMIT ATR</button></h3>
        <div class="pagination" style="text-align: right; margin-right: auto;">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" <?= ($i == $page) ? 'style="font-weight:bold;"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Next</a>
            <?php endif; ?>
        </div>
        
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
            <?php   
            try {
                $result = $conn->query($sql);
            } catch (mysqli_sql_exception $e) {
                echo "Database error: " . $e->getMessage();
            }
            $cnt = $offset + 1;
            while ($row = $result->fetch_assoc()):
                $ATR = $row['ATR'];
            ?>
            <tr>
                <td><?= htmlspecialchars($cnt) ?></td>
                <td><?= htmlspecialchars($row['ACCT_ID']) ?></td>
                <td><?= htmlspecialchars($row['NAME']) ?></td>
                <td><?= htmlspecialchars($row['ADDRESS']) ?></td>
                <td><?= htmlspecialchars($row['PAY_DATE']) ?></td>
                <td><?= htmlspecialchars($row['PAY_AMT']) ?></td>
                <td><?= htmlspecialchars($row['TOTAL_OUTSTANDING']) ?></td>
                <td>
                    <?php 
                    if (isset($_POST[$row['ACCT_ID']]) && isset($_POST[$row['ACCT_ID']."checkbox"])) { 
                        $ATR = $_POST[$row['ACCT_ID']];
                        echo $ATR;
                        $sqlIns = "UPDATE `".$actionableDataTableName."` 
                                   SET `ATR` = '".$ATR."' 
                                   WHERE `ACCT_ID` = '".$row['ACCT_ID']."'";
                        try {
                            $conn->query($sqlIns);
                        } catch (mysqli_sql_exception $e) {
                            echo "Database error: " . $e->getMessage();
                        }
                    } elseif (empty($ATR)) { ?>   
                        <select name="<?= htmlspecialchars($row['ACCT_ID']) ?>" id="<?= htmlspecialchars($row['ACCT_ID']) ?>">
                            <option value="" selected disabled>SELECT ATR</option>    
                            <option value="DC">DISCONNECTED</option>
                            <option value="BR">BR REQUIRED</option>
                            <option value="PD">PD IN PROGRESS</option>
                            <option value="WT">WRONG TAGGING</option>
                        </select><br>
                        <input type="checkbox" name="<?= htmlspecialchars($row['ACCT_ID']) ?>checkbox" value="Y"><br>
                    <?php } else {
                        echo $ATR;
                    } ?>
                </td>
                <td><?= htmlspecialchars($row['MONTH_CNT']) ?></td>
            </tr>
            <?php 
            $cnt++;
            endwhile; 
            ?>
        </table>
    </div>
</div>
</form>

</body>
</html>
