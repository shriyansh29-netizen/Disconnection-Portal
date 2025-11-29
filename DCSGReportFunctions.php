<?php
include 'Connection.php';
include 'ConstVar.php'; 

function tableExists($tableName,$conn){
    $sql = "SHOW TABLES LIKE '$tableName'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        return true;
    } else {
        return false;
    }
}

function createTable($handle, $conn, $originalFilename){
    $headers = fgetcsv($handle);
    $jvunl = "jawaharpur_vidyut_utapadan_nigam_ltd";
    $sql = "CREATE TABLE `$originalFilename` ( ";

            foreach ($headers as $column) {
                if (str_contains($column, "Time Block")){
                  $column = "Time Block";
                }
                $col = preg_replace('/[^a-zA-Z0-9_]/', '_', $column);
                if (str_contains($col, $jvunl)){
                    $col = str_replace($jvunl, "JVUNL", $col);
                }
                $sql .= "`$col` VARCHAR(255), ";
            }

            $sql = rtrim($sql, ', ') . ")";
            try{
                $conn->query($sql); 
            }
            catch (mysqli_sql_exception $e) {
                echo "<br>".$sql."<br>";
                echo "Database error: " . $e->getMessage();
            }
}


function insertTable($handle, $conn, $originalFilename){
    $headers = fgetcsv($handle);
    $jvunl = "jawaharpur_vidyut_utapadan_nigam_ltd";
    $columns = [];
    $columnNames = [];
            foreach ($headers as $column) {
                if (str_contains($column, "Time Block")){
                  $column = "Time Block";
                }
                
                $column = preg_replace('/[^a-zA-Z0-9_]/', '_', $column);
                if (str_contains($column, $jvunl)){
                    $column = str_replace($jvunl, "JVUNL", $column);
                }
                $columns[] = '`' . $column . '`';
                $columnNames[] =  $column;
            }
            //print_r($columnNames);
                        
            $cnt = 1;
            while (($row = fgetcsv($handle)) !== FALSE) {
                $values = [];
                foreach ($row as $value) {
                  $escapedValue = $conn->real_escape_string($value); // or use PDO prepare/bind
                  $values[] = "'" . $escapedValue . "'";
                }
                $insertSQL = "INSERT INTO `$originalFilename` (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $values) . ")";
                try{
                  $conn->query($insertSQL);   
                }
                catch (mysqli_sql_exception $e) {
                    echo "Database error: " . $e->getMessage();
                    return false;  
                }
            }
            return true;
          
   
}

function isEmptyTable($tableName, $conn){
    $sql = "SELECT * FROM `".$tableName."`";
    $result = null;
    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        $message = $e->getMessage();
        echo "<script>console.log(" . json_encode($message) . ");</script>";
    }
    $row = $result->fetch_assoc();

    if (empty($row)) {
        $message =  "Table is empty.";
        echo "<script>console.log(" . json_encode($message) . ");</script>";
        return true;
    } else {
        $message =  "Table is not empty. " ;
        echo "<script>console.log(" . json_encode($message) . ");</script>";
        return false;
    }
}

function truncateTable($tableName, $conn){
    $sql = "DELETE FROM `".$tableName."`";
    try{
        $result = $conn->query($sql);
        $message = $tableName." TABLE IS DELETED <br>";
        echo "<script>console.log(" . json_encode($message) . ");</script>";
        return true;
    }
    catch (mysqli_sql_exception $e) {
        $message = $e->getMessage();
        echo "<script>console.log(" . json_encode($message) . ");</script>";
        return false;
    }
}

function getColumnNames($tableName, $dataBase,$conn){
    //$sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = '".$tableName."'
            //AND TABLE_SCHEMA = '".$dataBase."'";
    $sql = "SELECT * FROM ".$tableName." LIMIT 1";        
    $result = null;        
    try{
        $result = $conn->query($sql);
    }
    catch (mysqli_sql_exception $e) {
        echo "Database error: " . $e->getMessage();
    }
    $columns = [];
    if ($result) {
        
        $finfo = $result->fetch_fields();
        foreach ($finfo as $field) {
            $columns[] = $field->name;
            
        }
    }
    
    return ($columns);
}

?>   