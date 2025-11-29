<!doctype html>

<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <title>Users Upload Page</title>
  </head>
  
  <body>
    <?php include 'Header.php'; ?>  
    <h1>Inserting Users Data From Csv to DB</h1>
    

    <?php

    if (isset($_POST["submit"])) {

      $servername = "localhost";  // Database host
      $username = "root";         // Database username
      $password = "";             // Database password
       // Database name

      // Create connection
      $conn = new mysqli($servername, $username, $password, "DISCPORT");

      // Check connection
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }
      echo "Connected successfully<br>";

      if (is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
          $filename = $_FILES['csv_file']['tmp_name'];
          $handle = fopen($filename, "r");
          $headers = fgetcsv($handle);
          
        // Specify column names to extract
        $columnsToExtract = ['USERNAME',
        'EMAIL',
        'PASSWORD', 
        'PHONE_NO',
        'SUBSTATION', 
        'SDO_CODE',
        'DIVISION_CODE', 
        'CIRCLE_CODE',
        'ZONE_CODE',
        'DISCOM_CODE', 
        'DESIGNATION_CODE',
        'DESIGNATION_NAME',
        'ACTIVE'];

            // Map header names to their indexes
            foreach ($headers as $index => $value) {
                if (str_contains($value,'USERNAME')) {
                    $headers[$index] = 'USERNAME';
                }
            } 
            $columnIndexes = [];
            
            foreach ($columnsToExtract as $colName) {
                $index = array_search($colName, $headers);
                if ($index !== false) {
                    $columnIndexes[$colName] = $index;
                }
                else {
                  var_dump($colName);
                  echo $colName." is not present<br>";
                }
            }
            $cnt = 1;
            while (($row = fgetcsv($handle)) !== FALSE) {
                $sD = [];
                foreach ($columnIndexes as $name => $i) {
                    $sD[$name] = $row[$i] ?? null;
                   // echo "variable is ".$name."-->   ".$sD[$name]."<br>";
                }
                               
                
                $sql = 
                "INSERT INTO `USERS_TABLE`(`USERNAME`, `EMAIL`,`PASSWORD`, `PHONE_NO`, `SUBSTATION`, `SDO_CODE`, `DIVISION_CODE`, 
                `CIRCLE_CODE`, `ZONE_CODE`, `DISCOM_CODE`, `DESIGNATION_CODE`, `DESIGNATION_NAME`, `ACTIVE`)
                VALUES (
                '$sD[USERNAME]',
                '$sD[EMAIL]',
                '$sD[PASSWORD]',
                '$sD[PHONE_NO]',
                '$sD[SUBSTATION]',
                '$sD[SDO_CODE]',
                '$sD[DIVISION_CODE]',
                '$sD[CIRCLE_CODE]',
                '$sD[ZONE_CODE]',
                '$sD[DISCOM_CODE]',
                '$sD[DESIGNATION_CODE]',
                '$sD[DESIGNATION_NAME]',
                '$sD[ACTIVE]') ";  
            try{
              $conn->query($sql);
            }
            catch (mysqli_sql_exception $e) {
              echo "<br>".$sql."<br>";
              echo "Database error: " . $e->getMessage();
            }
            
            }
          fclose($handle);
          echo "CSV file imported successfully.<br>";
          $conn->close();
          echo "Connection Closed<br>";
      } else {
          echo "Please upload a valid CSV file.";
      }
    }
      
    ?>

    <form action = "/DP/Users.php" method="post" enctype="multipart/form-data">
        <input type="file" name="csv_file" accept=".csv">
        <input type="submit" name="submit" value="Upload">
    </form>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  </body>
</html>