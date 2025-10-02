<?php
include"../sql.php";


$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$a=$sql->check('date',['name'=>"$name"]);
if ($sql->check <1) {
	$sql->insert("date",["name"=>"$name"]);
header("location:../../dashbord.php?date=list&add=su");

}else{
	header("location:../../dashbord.php?date=list&name=no");

}
echo "hhh";