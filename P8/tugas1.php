<?php  
$url = "https://jsonplaceholder.typicode.com/posts";  
$response = file_get_contents($url);  
$posts = json_decode($response);  
foreach($posts as $post) 
{  
echo $post->id; 
 echo "<br>"; 
 echo $post->title; 
 echo "<br>"; 
 echo $post->body; 
 echo "<br>"; 
}  
?> 