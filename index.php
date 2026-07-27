<?php

include "koneksi.php";


$q=mysqli_query($conn,

"SELECT cv.*
FROM cv
WHERE user_id=3"

);


$data=mysqli_fetch_assoc($q);


?>


<!DOCTYPE html>

<html>

<head>

<title>
CV <?=$data['nama'];?>
</title>


<link rel="stylesheet" href="assets/css/style.css">

</head>


<body>


<div class="cv">


<img src="assets/img/<?=$data['foto'];?>">


<h1>
<?=$data['nama'];?>
</h1>


<h3>
Web Developer
</h3>



<div class="card">


<h2>
Kontak
</h2>


<p>
<?=$data['email'];?>
</p>

<p>
<?=$data['telepon'];?>
</p>

<p>
<?=$data['alamat'];?>
</p>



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



</div>


</div>


</body>

</html>