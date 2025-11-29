<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <h1>Inserting Data From Csv to DB</h1>
    

    <?php
    include 'Validations.php';
    include 'Queries.php';
    include 'Connection.php'; 

    if (isset($_POST["submit"])) {

      //$DBNAME = "MASTERDATA";
      $conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DBNAME);

      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }
      echo "Connected successfully<br>";

      if (is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
          $filename = $_FILES['csv_file']['tmp_name'];
          
          $originalFilename = $_FILES['csv_file']['name'];
          $end = strpos($originalFilename, ".");
          $originalFilename = substr($originalFilename, 0, $end);
          echo "Uploaded file name: " . $originalFilename;
          $handle = fopen($filename, "r");
          $headers = fgetcsv($handle);

          
        $sqlCreateTable = "CREATE TABLE ".$originalFilename." (
            `S_NO` int(10) NOT NULL,
            `ACCT_ID` varchar(255) NOT NULL,
            `MOBILE_NO` varchar(255) NOT NULL,
            `NAME` varchar(255) NOT NULL,
            `ADDRESS` varchar(255) NOT NULL,
            `SUPPLY_TYPE` varchar(255) NOT NULL,
            `SANC_LOAD` int(5) NOT NULL,
            `DOC` varchar(255) NOT NULL,
            `CON_STATUS` varchar(255) NOT NULL,
            `OPR_FLG` varchar(2) NOT NULL,
            `INSTALLATION_DATE` varchar(255) NOT NULL,
            `LAT` varchar(10) NOT NULL,
            `LON` varchar(10) NOT NULL,
            `SERIAL_NBR` varchar(255) NOT NULL,
            `METER_BADGE_NO` varchar(255) NOT NULL,
            `MTR_MAKE` varchar(255) NOT NULL,
            `MR_SOURCE_CD` varchar(255) NOT NULL,
            `MTR_NO_RECORDED` varchar(255) NOT NULL,
            `MTR_MAKE_RECORDED` varchar(255) NOT NULL,
            `CLOSE_READING` varchar(255) NOT NULL,
            `CONSUMPTION_CURR_MNTH` varchar(255) NOT NULL,
            `SBM_MACHINE_ID` varchar(255) NOT NULL,
            `LAST_BILL_DATE` varchar(255) NOT NULL,
            `CURRENT_ASSESSMENT` varchar(255) NOT NULL,
            `PAY_AMT` varchar(255) NOT NULL,
            `PAY_DATE` varchar(255) NOT NULL,
            `TOTAL_OUTSTANDING` varchar(255) NOT NULL,
            `SUBSTATION` varchar(255) NOT NULL,
            `FEEDER` varchar(25) NOT NULL,
            `EXTRA` varchar(255) NOT NULL,
            `EXTRA2` varchar(255) NOT NULL,
            PRIMARY KEY (`S_NO`),
            UNIQUE KEY `ACCOUNT_ID` (`ACCT_ID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ";  

        try{
            $conn->query($sqlCreateTable); 
        }
        catch (mysqli_sql_exception $e) {
            echo "<br>".$sql."<br>";
            echo "Database error: " . $e->getMessage();
            }
          
        // Specify column names to extract
        $columnsToExtract = columnsToExtract();
        
            // Map header names to their indexes
            $columnIndexes = [];
            foreach ($headers as $index => $value) {
                
              if (str_contains($value,'ACCT_ID')) {
                  $headers[$index] = 'ACCT_ID';
              }
              
          }
          
          foreach ($columnsToExtract as $colName) {
                $index = array_search($colName, $headers);
                if ($index !== false) {
                    $columnIndexes[$colName] = $index;
                }
                else {
                  if ($colName == 'LON'){
                    $index = array_search('LONGITUDE', $headers);
                    if ($index !== false) {
                        $columnIndexes[$colName] = $index;
                    }
                    $index = array_search('LONGTIUDE', $headers);
                    if ($index !== false) {
                        $columnIndexes[$colName] = $index;
                    }
                  }

                  if ($colName == 'LAT'){
                    
                    $index = array_search('LATITUDE', $headers);
                    if ($index !== false) {
                        $columnIndexes[$colName] = $index;
                    }
                 }
                  if ($colName == 'PAY_AMT'){
                      
                    $index = array_search('LAST_PAY_AMT', $headers);
                    if ($index !== false) {
                        $columnIndexes[$colName] = $index;
                    }
                }
                  if ($colName == 'PAY_DATE'){
                        
                    $index = array_search('LAST_PAY_DATE', $headers);
                    if ($index !== false) {
                        $columnIndexes[$colName] = $index;
                    }
                }
              }
          }
          
            
            $cnt = 1;
            while (($row = fgetcsv($handle)) !== FALSE) {
                $sD = [];
                foreach ($columnIndexes as $name => $i) {
                    $sD[$name] = $row[$i] ?? null;
                   
                }   
                         
                if (rowUploadValidation($sD)){
                                
                    $insSql = insQuery($originalFilename, $sD, $cnt);
                   try{
                      $conn->query($insSql);
                    }
                    catch (mysqli_sql_exception $e) {
                       echo "Database error: " . $e->getMessage();
                       echo "<br> account id is ".$sD['ACCT_ID']." <br>";
                       //echo "<br> query is ".$insSql." <br>";
                    }
                    $cnt=$cnt + 1;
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

    <form action = "/DP/UploadMaster.php" method="post" enctype="multipart/form-data">
        <input type="file" name="csv_file" accept=".csv">
        <input type="submit" name="submit" value="Upload">
    </form>


    
  </body>
</html>