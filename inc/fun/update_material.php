<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);

$a=$sql->check('material',['name'=>"$name"  ,'id !'=>"$id"]);
if ($sql->check <1) {
	$sql->update("material",$id,["name"=>"$name"]);
header("location:../../dashbord.php?mat=list&add=su");
}else{
	header("location:../../dashbord.php?mat=list&name=no");

}