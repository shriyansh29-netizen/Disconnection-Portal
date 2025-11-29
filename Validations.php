<?php

function rowUploadValidation($row){
    $CON_STATUS = $row['CON_STATUS'];
    $CONNECTION_TYPE = $row['CONNECTION_TYPE'];
    if(str_contains($CONNECTION_TYPE,'POSTPAID')){    
        if (str_contains($CON_STATUS,'Service')) {
            return true;
        }
        if (str_contains($CON_STATUS,'TD') && !str_contains($CON_STATUS,'Migrated')){
            return true;
        }
    }
    return false;
    
}

function removeSplCharacters($val){
    $val = str_replace("'", "", $val);
    return $val;
}

function columnsToExtract(){
    $columnsToExtract = ['ACCT_ID',
        'MOBILE_NO', 
        'NAME',
        'ADDRESS', 
        'SUPPLY_TYPE',
        'LOAD', 
        'DOC',
        'CON_STATUS',
        'CONNECTION_TYPE', 
        'INSTALLATION_DATE',
        'LAT', 
        'LON', 
        'SERIAL_NBR',
        'METER_BADGE_NO',
        'MTR_MAKE',
        'MR_SOURCE_CD',
        'MTR_NO_RECORDED',
        'MTR_MAKE_RECORDED',
        'CLOSE_READING',
        'CONSUMPTION_CURR_MNTH',
        'SBM_MACHINE_ID',
        'LAST_BILL_DATE', 
        'CURRENT_ASSESSMENT',
        'PAY_AMT',
        'PAY_DATE',
        'TOTAL_OUTSTANDING',
        'SUBSTATION',
        'FEEDER'];
        return $columnsToExtract;

}


?>
