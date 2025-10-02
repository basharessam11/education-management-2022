<?php
include"../sql.php";


$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$password=filter_var($_POST['password'], FILTER_SANITIZE_STRING);
$pr=filter_var($_POST['pr'], FILTER_VALIDATE_INT);

$a=$sql->check('user',['user_name'=>"$name"]);
if ($sql->check <1) {
	$sql->insert("user",["user_name"=>"$name","password"=>"$password","pr"=>"$pr"]);
header("location:../../dashbord.php?user=list&add=su");

}else{
	header("location:../../dashbord.php?user=list&name=no");

}
