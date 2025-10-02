<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);

$a=$sql->check('stage',['name'=>"$name"  ,'id !'=>"$id"]);
if ($sql->check <1) {
	$sql->update("stage",$id,["name"=>"$name"]);
header("location:../../dashbord.php?stg=list&add=su");
}else{
	header("location:../../dashbord.php?stg=list&name=no");

}