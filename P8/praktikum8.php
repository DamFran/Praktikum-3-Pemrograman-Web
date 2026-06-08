<?php  
$url =  
"https://openlibrary.org/search.json?q=database";  
$response =  
file_get_contents($url);  
$data =  
json_decode($response);  
for($i=0;$i<10;$i++)  
{  
 echo ($i+1).". ";  
 echo $data->docs[$i]->title;  
 echo "<br>";  
}  
?>