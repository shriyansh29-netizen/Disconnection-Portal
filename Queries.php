<?php
//include 'Validations.php';
function insQuery($tableName, $sD, $cnt){
    $MTR_MAKE_RECORDED = null;
    $MTR_MAKE_RECORDED = $sD['MTR_MAKE_RECORDED'];
    $SERIAL_NBR = $sD['SERIAL_NBR'];
    $MTR_MAKE = $sD['MTR_MAKE'];
    $DOC = $sD['DOC'];
    $INSTALLATION_DATE = $sD['INSTALLATION_DATE'];
    $LAST_BILL_DATE = $sD['LAST_BILL_DATE'];
    $PAY_DATE = $sD['PAY_DATE'];
    $TOTAL_OUTSTANDING = (float)$sD['TOTAL_OUTSTANDING']; 

    $MTR_MAKE = removeSplCharacters($MTR_MAKE);
    $MTR_MAKE_RECORDED = removeSplCharacters($MTR_MAKE_RECORDED);
    $SERIAL_NBR = removeSplCharacters($SERIAL_NBR);

    $sql =  "INSERT INTO ".$tableName." (`S_NO`,`ACCT_ID`, `MOBILE_NO`, `NAME`, `ADDRESS`, `SUPPLY_TYPE`, `SANC_LOAD`, 
            `DOC`, `CON_STATUS`, `INSTALLATION_DATE`, `LAT`, `LON`, `SERIAL_NBR`, `METER_BADGE_NO`, `MTR_MAKE`, 
            `MR_SOURCE_CD`, `MTR_NO_RECORDED`, `MTR_MAKE_RECORDED`, `CLOSE_READING`, `CONSUMPTION_CURR_MNTH`, 
            `SBM_MACHINE_ID`, `LAST_BILL_DATE`,  `CURRENT_ASSESSMENT`, 
            `PAY_AMT`, `PAY_DATE`, `TOTAL_OUTSTANDING`, `SUBSTATION`, `FEEDER`, `EXTRA`, `EXTRA2`) 
            VALUES (
            $cnt,
            '$sD[ACCT_ID]',
            '$sD[MOBILE_NO]',
            '$sD[NAME]',
            '$sD[ADDRESS]',
            '$sD[SUPPLY_TYPE]',
            $sD[LOAD],
            '$DOC',
            '$sD[CON_STATUS]',
            '$INSTALLATION_DATE',
            '$sD[LAT]',
            '$sD[LON]',
            '$SERIAL_NBR',
            '$sD[METER_BADGE_NO]',
            '$MTR_MAKE',
            '$sD[MR_SOURCE_CD]',
            '$sD[MTR_NO_RECORDED]',
            '$MTR_MAKE_RECORDED',
            '$sD[CLOSE_READING]',
            
            '$sD[CONSUMPTION_CURR_MNTH]',
            '$sD[SBM_MACHINE_ID]',
            '$LAST_BILL_DATE',
            '$sD[CURRENT_ASSESSMENT]',
            '$sD[PAY_AMT]',
            '$PAY_DATE',
            '$sD[TOTAL_OUTSTANDING]',
            '$sD[SUBSTATION]',
            '$sD[FEEDER]',
            'ABCD',
            'ABCD') ";  
    return $sql;
            
}



?>