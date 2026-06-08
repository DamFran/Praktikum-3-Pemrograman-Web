<?php 
$url = 
"https://openlibrary.org/search.json?q=php"; 
$response = 
file_get_contents($url); 
$data = 
json_decode($response); 
foreach($data->docs as $book) 
{ 
 echo $book->title; 
 echo "<br>"; 
} 
?> 