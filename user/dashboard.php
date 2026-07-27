<?php

session_start();

include "../koneksi.php";


if($_SESSION['role']!="user"){

header("../login.php");

}



$id=$_SESSION['id'];



$query=mysqli_query($conn,

"SELECT * FROM cv 
WHERE user_id='$id'"

);


$data=mysqli_fetch_assoc($query);


?>


<!DOCTYPE html>

<html>

<head>

<title>
Dashboard User
</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>


<div class="container">


<div class="card">


<h2>
Halo, <?= $_SESSION['username'];?>
</h2>


<img class="foto"
src="../assets/img/<?=$data['foto'];?>">


<h1>
<?=$data['nama'];?>
</h1>



<p>
Email : <?=$data['email'];?>
</p>


<p>
Telepon : <?=$data['telepon'];?>
</p>


<p>
Alamat : <?=$data['alamat'];?>
</p>


<hr>


<h2>
Pendidikan
</h2>

<p>
<?=$data['pendidikan'];?>
</p>



<h2>
Skill
</h2>


<p>
<?=$data['skill'];?>
</p>



<h2>
Pengalaman
</h2>


<p>
<?=$data['pengalaman'];?>
</p>


<a class="btn"
href="../logout.php">

Logout

</a>


</div>


</div>


</body>

</html>