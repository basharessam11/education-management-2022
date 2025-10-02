
<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);

$a=$sql->check('date',['name'=>"$name"]);
if ($sql->check <1) {
	$sql->update("date",$id,["name"=>"$name" ,'id !'=>"$id"]);
header("location:../../dashbord.php?date=list&add=su");
}else{
	header("location:../../dashbord.php?date=list&name=no");

}