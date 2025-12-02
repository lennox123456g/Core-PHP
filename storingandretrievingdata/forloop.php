<?php

for ($i = 0; $i < 3; $i++){
    echo $products[$i];
}


//FOR EACH LOOP OF ARRAYS
foreach ($products as $current){
    echo $current;
}

 $products[0] = 'Tires';
 $products[1] = 'Oil';
 $products[2] = 'Spark Plugs';
// If $products does not already exist, the first line will create a new array with just one element. 
//The subsequent lines add values to the array. The array is dynamically resized as you add 
//elements to it. This resizing capability is not present in many other programming languages

//incorporating a key 
foreach ( $prices as $key => $value){
    echo $key."-".$value;

}

//USING THE EACH CONSTRUCT 
while ($element = each($prices)){
    echo $element['key']."-". $element['value'];
}


