
<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$password=filter_var($_POST['password'], FILTER_SANITIZE_STRING);
$pr=filter_var($_POST['pr'], FILTER_VALIDATE_INT);

$a=$sql->check('user',['user_name'=>"$name" ,'id !'=>"$id"]);
if ($sql->check <1) {
	$sql->update("user",$id,["user_name"=>"$name",'password'=>"$password",'pr'=>"$pr"]);
header("location:../../dashbord.php?user=list&add=su");
}else{
	header("location:../../dashbord.php?user=list&name=no");

}