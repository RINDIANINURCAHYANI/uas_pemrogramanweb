<?php

session_start();

include "koneksi.php";


$error="";


if(isset($_POST['login'])){


$username=$_POST['username'];

$password=$_POST['password'];



$query=mysqli_query($conn,

"SELECT * FROM users 
WHERE username='$username'
AND password='$password'"

);



$data=mysqli_fetch_assoc($query);



if($data){


$_SESSION['id']=$data['id'];

$_SESSION['username']=$data['username'];

$_SESSION['role']=$data['role'];



if($data['role']=="admin"){


header("Location: Admin/index.php");


}else{


header("Location:user/dashboard.php");


}


exit();



}else{


$error="Username atau password salah";


}


}



?>


<!DOCTYPE html>
<html>

<head>

<title>
Login CV
</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>


<body>


<div class="login-box">


<h1>
CV Portfolio
</h1>


<p>
Login System
</p>



<?php if($error){ ?>

<div class="error">
<?=$error?>
</div>

<?php } ?>



<form method="POST">


<input 
type="text"
name="username"
placeholder="Username"
required>



<input 
type="password"
name="password"
placeholder="Password"
required>



<button name="login">

LOGIN

</button>


</form>


</div>


</body>

</html>