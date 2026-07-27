<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_cv"
);


if(!$conn){

    die("Database gagal terhubung");

}

?>