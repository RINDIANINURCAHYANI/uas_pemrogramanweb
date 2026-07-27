<?php

session_start();

include "../koneksi.php";


if($_SESSION['role']!="admin"){

header("../login.php");

}



$query=mysqli_query($conn,

"SELECT users.username,cv.*
FROM users
JOIN cv
ON users.id=cv.user_id"

);


?>


<!DOCTYPE html>

<html>

<head>

<title>
Admin
</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>


<div class="container">


<div class="card">


<h1>
Admin Dashboard
</h1>


<table>


<tr>

<th>User</th>
<th>Nama</th>
<th>Email</th>

</tr>



<?php while($d=mysqli_fetch_assoc($query)){ ?>


<tr>

<td>
<?=$d['username'];?>
</td>


<td>
<?=$d['nama'];?>
</td>


<td>
<?=$d['email'];?>
</td>


</tr>


<?php } ?>


</table>


<a class="btn"
href="../logout.php">

Logout

</a>


</div>

</div>


</body>

</html>