<?php
include 'vitals.php';    
include 'rules.php';   
include 'validate.php';  
include 'scanner.php'; 


foreach ($vitals as $vital) {
    
    $result = null;
    
    
    
    switch ($vital['vital_type']) {
        
        case 'Temperature':
            
            $result = validateVital($vital, 'checktemp');
            break;
            
        case 'Pulse':
          
            $result = validateVital($vital, 'checkpulse');
            break;
            
        case 'BP':
          
            $result = validateVital($vital, 'checkBp');
            break;
    }
    
    
    
    
    echo "Patient: " . $result['patient_name'] . "<br>";
    echo "Vital: " . $result['vital_type'] . "<br>";
    echo "Value: " . $result['value'] . "<br>";
    echo "Status: " . $result['status'] . "<br>";
    echo "Message: " . $result['message'] . "<br>";
    echo "-------------------------------<br><br>";
}




echo "Project Files:<br>";
scanFolder(__DIR__);


?>