<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$e_office=filter_var($_POST['e_office'], FILTER_VALIDATE_INT);
$user=filter_var($_POST['user'], FILTER_VALIDATE_INT);
$a=$sql->check('school',['name'=>"$name" ,'id !'=>"$id"]);
if ($sql->check <1) {

	$sql->check('school',['user_id'=>"$user",'id !'=>"$id"]);
	
	if ($sql->check <1) {
	$sql->update("school",$id,["name"=>"$name", "e_office_id"=>"$e_office", "user_id"=>"$user"]);
header("location:../../dashbord.php?school=list&add=su");
}else{
	 header("location:../../dashbord.php?school=list&user=no");
}
		

}else{
	header("location:../../dashbord.php?school=list&name=no");

}
