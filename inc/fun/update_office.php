<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$material=filter_var($_POST['material'], FILTER_SANITIZE_STRING);
$sex=filter_var($_POST['sex'], FILTER_VALIDATE_INT);
$user=filter_var($_POST['user'], FILTER_VALIDATE_INT);

$a=$sql->check('e_office',['name'=>"$name" ,'id !'=>"$id"]);
if ($sql->check <1) {
		$sql->update("e_office",$id,["name"=>"$name","material_id"=>"$material","user_id"=>"$user","sex"=>"$sex"]);

header("location:../../dashbord.php?off=list&add=su");

}else{
	header("location:../../dashbord.php?off=list&name=no");

}
