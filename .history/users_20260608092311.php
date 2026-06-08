<?php 
$url = "https://jsonplaceholder.typicode.com/users";
$response = file_get_contents($url); 
$users = json_decode($response); 
foreach($users as $user) 
{ 
 echo $user->name; 
 echo "<br>"; 
} 
?>
