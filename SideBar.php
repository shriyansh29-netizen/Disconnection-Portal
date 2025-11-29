<nav class="sub-header">
    <?php 
    $designationCode =  $_SESSION['DESIGNATION_CODE'];
    $permissionArray = getPermissionArray($conn, $designationCode);
    

    if(isset($permissionArray['UPLOAD_DATA'])){ 
          if($permissionArray['UPLOAD_DATA'] == 'Y'){
    ?>
    <button class="btn" onClick = "window.location.href='UploadCsvData.php'">UPLOAD DATA</button>
    <?php   }
    }
    ?>
    <?php 
    if(isset($permissionArray['CREATE_USER_PAGE'])){ 
          if($permissionArray['CREATE_USER_PAGE'] == 'Y') { 
    ?>
    <button class="btn" onClick = "window.location.href='CreateUser.php'">CREATE USER</button>
    <?php   }
    }
    ?>
    <!--<button class="btn" onClick = "window.location.href='AccountHistory.php'">ACCOUNT HISTORY</button>-->
    <?php 
    if(isset($permissionArray['ASSIGN_DEFAULTERS_LIST'])){ 
          if($permissionArray['ASSIGN_DEFAULTERS_LIST'] == 'Y') { 
    ?>
    <button class="btn" onClick = "window.location.href='CurrentMonthDefaulters.php'">UPLOAD CM DEFAULTERS</button>
    <?php   }
    }
    ?>
    <?php 
    if(isset($permissionArray['ATR_PAGE'])){ 
          if($permissionArray['ATR_PAGE'] == 'Y') { 
    ?>
    <button class="btn" onClick = "window.location.href='ATR_Page.php'">ATR PAGE</button>
    <?php   }
    }
    ?>
    
    <?php if(isset($permissionArray['REPORTS'])){ 
          if($permissionArray['REPORTS'] == 'Y') {?>
    <button class="btn" onClick = "window.location.href='Reports.php'">REPORTS </button>
    <?php   }
    }
    ?> 

    <?php if(isset($permissionArray['ATR_PAGE_VIEW_ONLY'])){ 
          if($permissionArray['ATR_PAGE_VIEW_ONLY'] == 'Y') {?>
    <button class="btn" onClick = "window.location.href='ViewATR.php'">VIEW ATR</button>
    <?php   }
    }
    ?> 
</nav>