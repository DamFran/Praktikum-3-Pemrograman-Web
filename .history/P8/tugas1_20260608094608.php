<?php  
$url = "https://jsonplaceholder.typicode.com/posts";  
$response = file_get_contents($url);  
$products = json_decode($response);  
foreach($posts as $post) 
{  
echo $post->name; 
 echo "<br>"; 
}  
?> 