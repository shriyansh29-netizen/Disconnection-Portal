<?php session_start(); ?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" type="text/css" href="Basic.css">
    <link rel="stylesheet" type="text/css" href="Header.css">

    
    <title>Upload Data Portal</title>
  </head>
  <body>
    

    <?php
    include 'Connection.php';
    include 'Operations.php';
    include 'Header.php';
    
     
    include 'Sidebar.php';
    include 'DCSGReportFunctions.php';
    //include 'Queries.php';
    
    include 'ConstVar.php';
    
    ?>
    
    <form action = "/DP/UploadCsvData.php" method="post" enctype="multipart/form-data" class = "content">
        <input type="file" name="csv_file" accept=".csv">
        <input type="submit" name="submit" value="Upload">
    </form>
    <?php
      
    if (isset($_POST["submit"])) {

      if (is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
          $filename = $_FILES['csv_file']['tmp_name'];
          
          $originalFilename = $_FILES['csv_file']['name'];
          $end = strpos($originalFilename, ".");
          $originalFilename = substr($originalFilename, 0, $end);
          echo "Uploaded file name: " . $originalFilename;
          $handle = fopen($filename, "r");
          //$headers = fgetcsv($handle);
          

          if(!tableExists($originalFilename, $conn)){
              createTable($handle, $conn, $originalFilename);
          }  
          $columnNames[] = null;
          if(isEmptyTable($originalFilename, $conn)){
            insertTable($handle,$conn, $originalFilename);
          }
          else {
            truncateTable($originalFilename, $conn);
            insertTable($handle,$conn, $originalFilename);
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

    
   
  </body>
</html>