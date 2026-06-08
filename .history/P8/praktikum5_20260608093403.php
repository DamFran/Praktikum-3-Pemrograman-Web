<?php 
$negara = "indonesia"; 
$url = "https://restcountries.com/v3.1/name/".$negara; $response = file_get_contents($url); 
$data = json_decode($response); 
echo "Negara : ". 
$data[0]->name->common; 
echo "<br>"; 
echo "Populasi : ". 
number_format( 
$data[0]->population 
); 
?> 
