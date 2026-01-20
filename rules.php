<?php




function checktemp($vitalData){

    $value=$vitalData['value'];

    if($value > 99.5){
        $vitalData['status'] ='HIGH';
        $vitalData['message'] ='Fever detected';
    }
    elseif($value < 97){
        $vitalData['status'] = 'LOW';
        $vitalData['message'] = 'Low body temperature';

    }
     else {
        
        $vitalData['status'] = 'NORMAL';
        $vitalData['message'] = 'Temperature is normal';
    }

    return $vitalData;
    
}



function checkpulse($vitalData){

$value=$vitalData['value'];

  if ($value > 100) {
        $vitalData['status'] = 'HIGH';
        $vitalData['message'] = 'Pulse rate high';

}
 elseif ($value < 60) {
        
        $vitalData['status'] = 'LOW';
        $vitalData['message'] = 'Pulse rate low';
}

 else {
       
        $vitalData['status'] = 'NORMAL';
        $vitalData['message'] = 'Pulse is normal';
 }

 return $vitalData;

}


function checkBp($vitalData){

$value=$vitalData['value'];

 $parts = explode('/', $value);
    $systolic = (int)$parts[0];   
    $diastolic = (int)$parts[1];

    if ($systolic > 140 || $diastolic > 90) {
        
        $vitalData['status'] = 'HIGH';
        $vitalData['message'] = 'High blood pressure detected';
    } 
    elseif ($systolic < 90 || $diastolic < 60) {
        
        $vitalData['status'] = 'LOW';
        $vitalData['message'] = 'Low blood pressure detected';
    } 
    else {
        
        $vitalData['status'] = 'NORMAL';
        $vitalData['message'] = 'Blood pressure is normal';
    }
      return $vitalData;


}





?>