<?php

function validateVital($vitalData, $ruleFunction) {
    
    
    
    $result = $ruleFunction($vitalData);
    
    
    return $result;

}

?>
