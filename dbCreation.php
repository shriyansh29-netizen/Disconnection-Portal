<?php
    $servername = "localhost";  // Database host
    $username = "root";         // Database username
    $password = "";             // Database password
    $dbname = "OBSV";  // Database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully<br>";
    
    /*$sql = "CREATE TABLE obsv.master_mvvnl_div362691_mar_2025 AS SELECT * FROM test.master_mvvnl_div362691_mar_2025";

        try{
            $conn->query($sql);
            
          }
          catch (mysqli_sql_exception $e) {
             echo "Database error: " . $e->getMessage();
             echo "<br> account id is ".$sD['ACCT_ID']." <br>";
             
          }*/

    //function uniqueSS($divName){
    $divName = 'DIV362691';
        $sql = "SELECT `SUBSTATION` FROM `HIERARCHY_MAPPING` WHERE `DIVISION_CODE` = '".$divName."'";
      
        try{
           $result = $conn->query($sql);
           //echo $result;
           if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;  // Each $row is an associative array
                
            }
            print_r($data) ;
        }
            
          }
          catch (mysqli_sql_exception $e) {
             echo "Database error: " . $e->getMessage();             
          }

    //}
    
    $conn->close();

    echo "Connection Closed<br>";

?>