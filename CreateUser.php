<?php 
    session_start();
    include 'Connection.php'; 
    include 'Operations.php'; 
    include 'ConstVar.php';
    include 'CreateUserFunctions.php';
    $unitNames = fetchUnits($conn);
    $designationName = $_SESSION['LOWER_DESIGNATION_NAME'];
    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['unitName'])) { 
            $userName = $_POST['username'];
            $password = $_POST['password'];
            //$designation_name = $_POST['designation'];
            $unitName = $_POST['unitName'];
            $designation_code = $_SESSION['LOWER_DESIGNATION_CODE'];
            $senior_level_unit_code_name = $_SESSION['LEVEL_UNIT_CODE_NAME'];
            $senior_level_unit_value = $_SESSION[$senior_level_unit_code_name];
            $new_user_level_unit_code_name = $_SESSION['LOWER_LEVEL_UNIT_CODE_NAME'];
            $new_user_level_unit_value = $unitName;
            
            $sql = "INSERT INTO `USERS_TABLE` (`USERNAME`, `PASSWORD`, `DESIGNATION_NAME`, `DESIGNATION_CODE`,`"
                   .$senior_level_unit_code_name."`,`".$new_user_level_unit_code_name."`,`ACTIVE`) 
                    VALUES ('".$userName."','".$password."','".$designationName."','".$designation_code."','"
                    .$senior_level_unit_value."','".$new_user_level_unit_value."','Y')";
            try{
                $result = $conn->query($sql);
                echo "<script>alert('Record inserted successfully');</script>";
            }
            catch (mysqli_sql_exception $e) {
                    echo "DATABASE ERROR: " . $e->getMessage();
            }
        }
    }
 
?>

<!DOCTYPE html>
<html>
<head>
    <title>DISCONNECTION PORTAL</title>
    <link rel="stylesheet" type="text/css" href="Basic.css">
    <link rel="stylesheet" type="text/css" href="Header.css">
    <script src="Script.js"></script>
    
</head>
<body>

<?php include 'Header.php'; ?>
<?php include 'Sidebar.php'; ?>


<div class="content" >
    <div class="form-section">
        <form id="MainForm" method="POST" action = "/DP/CreateUser.php" enctype="multipart/form-data">
            <div id="CreateUser" class="CreateUser" >
                <input class="form-input" type="text" name="username" placeholder="USERNAME" >
                <input class="form-input" type="text" name="password" placeholder="PASSWORD" >
                <input class="form-input" type="text" name="designation" value= "<?= $designationName ?>" disabled>
                
                <select name="unitName">
                    <option value="" selected disabled>SELECT UNIT NAME</option>    
                    <?php foreach($unitNames as $unitName): ?>
                        <option value="<?php echo $unitName; ?>"><?php echo $unitName; ?></option>
                    <?php endforeach; ?>
                </select>

                <button class="btn btn-warning" type="submit" name="create_user">CREATE USER</button>
            </div>
        </form>
    </div>

    <div class="table-section">
        <h3>EXISTING USERS</h3>
        <table>
            <tr>
                <th>S.No</th>
                <th>User Name</th>
                <th>Phone No</th>
                <th>Designation</th>
                <th>Unit Name</th>
                <th>Delete</th>
                <th>Deactivate</th>
            
            </tr>
            <?php 
            $data = fetchUsers($conn, $_SESSION['LOWER_LEVEL_UNIT_CODE_NAME']);
            foreach ($data as $user) {
                if(isset($user)){
                                          
            ?>
            <?php //$i = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars('1') ?></td>
                <td><?= htmlspecialchars($user['USERNAME']) ?></td>
                <td><?= htmlspecialchars($user['PHONE_NO']) ?></td>
                <td><?= htmlspecialchars($user['DESIGNATION_NAME']) ?></td>
                <td><?= htmlspecialchars($user[$_SESSION['LOWER_LEVEL_UNIT_CODE_NAME']]) ?></td>
                <td><a class="btn btn-danger" href="?delete=<?= $row['id'] ?>">DELETE</a></td>
                <td><a class="btn btn-success" href="?deactivate=<?= $row['id'] ?>">DEACTIVATE</a></td>
            </tr>
            <?php }} ?>
        </table>
    </div>
</div>
</body>
</html>
