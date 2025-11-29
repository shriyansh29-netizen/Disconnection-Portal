<?php
    $CURRENT_DATE = date("d-m-Y");
    $CURRENT_MONTH = date("m");
    $CURRENT_YEAR = date("Y");
    $CURRENT_MONTH_NAME = date("M");
    $PREV_MONTH_NAME = date("M", strtotime('-1 month'));
    $PREV_YEAR  = date('Y', strtotime('-1 month'));
    $actionableDataTableName = "ACTIONABLE_DATA_".$CURRENT_MONTH_NAME."_".$CURRENT_YEAR;
    $prevActionableDataTableName = "ACTIONABLE_DATA_".$PREV_MONTH_NAME."_".$PREV_YEAR;
    $DISCOM = "MVVNL";
    $DIVCODE = "362691";
    $masterDataTableName = "MASTER_".$DISCOM."_DIV".$DIVCODE."_".$PREV_MONTH_NAME."_".$PREV_YEAR;
?>