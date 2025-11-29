<?php 
session_start();
include 'Connection.php';
include 'Operations.php';
include 'ConstVar.php';
include 'ReportsFunctions.php';

$unitCode = null;
if (isset($_POST['selUnit'])) {
    $unitCode = $_POST['selUnit']; 
}
if (isset($_GET['selUnit'])) {
    $unitCode = $_GET['selUnit']; 
}
$designationCode = $_SESSION['DESIGNATION_CODE'];

// Pagination setup
$rowsPerPage = 20;  
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $rowsPerPage;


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
$pageUrl = "/DP/ViewATR.php";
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
<?php 
$designationCode = $_SESSION['DESIGNATION_CODE'];
$substationUnits = getUniqueSS($conn, $designationCode); ?>

<form id="MainForm" method="POST" action="<?=$pageUrl?>" enctype="multipart/form-data">
   
<div class="content">
    <select id="substation" onchange="showSelectedValue()" name="unitName">
        <option value="" selected disabled>SELECT UNIT NAME</option>    
        <?php foreach($substationUnits as $substationUnit): ?>
            <option value="<?php echo $substationUnit; ?>"><?php echo $substationUnit; ?></option>
        <?php endforeach; ?>
    </select>
    <input type="hidden" name="selUnit" id="hiddenValue" value="<?= $unitCode?>">
    <?php if(!empty($unitCode)){ ?>
        <h3>Defaulters List - <?= $unitCode ?></h3>
            <div class="pagination" style="text-align: right; margin-right: auto;">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&selUnit=<?= $unitCode?>">Prev</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>&selUnit=<?= $unitCode?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&selUnit=<?= $unitCode?>">Next</a>
                <?php endif; ?>
            </div>
        <div class="table-section">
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
                $result = queryRun($conn, $sql);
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
                        if (empty($ATR)) { 
                            echo "ATR_PENDING";
                         } else {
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
        <?php } ?>    
        </div>
</div>
</form>

</body>
<script>
    function showSelectedValue() {
        var dropdown = document.getElementById("substation");
        var selectedValue = dropdown.value;
        document.getElementById("hiddenValue").value = selectedValue;
        document.getElementById("MainForm").submit();
    }
</script>
</html>
