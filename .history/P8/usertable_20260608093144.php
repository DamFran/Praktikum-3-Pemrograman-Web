<?php  
$url = "https://jsonplaceholder.typicode.com/users";  
$response = file_get_contents($url);  
$users = json_decode($response);  
?>  
<table border="1" cellpadding="10">  
<tr>  
 <th>ID</th>  
 <th>Nama</th>  
 <th>Email</th>  
 <th>Kota</th>  
</tr>  
<?php foreach($users as $user){ ?>  
<tr>  
 <td><?= $user->id ?></td>  
 <td><?= $user->name ?></td>  
 <td><?= $user->email ?></td>  
 <td><?= $user->address->city ?></td>  
</tr>  
<?php } ?>  
</table>