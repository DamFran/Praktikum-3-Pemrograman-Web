<?php  
$url = "https://jsonplaceholder.typicode.com/posts";  
$response = file_get_contents($url);  
$products = json_decode($response);  
foreach($posts as $post) 
{  
 echo "<h3>".$post->title."</h3>";  
 echo "Harga : $".$product->price;  
 echo "<hr>";  
}  
?> 