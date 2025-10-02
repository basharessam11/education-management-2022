<?php
include"../sql.php";


$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$e_office=filter_var($_POST['e_office'], FILTER_VALIDATE_INT);
$user=filter_var($_POST['user'], FILTER_VALIDATE_INT);
$a=$sql->check('school',['name'=>"$name"]);

if ($sql->check <1) {
	$sql->check('school',['user_id'=>"$user"]);
	
	if ($sql->check <1) {
	$sql->insert("school",["name"=>"$name", "e_office_id"=>"$e_office", "user_id"=>"$user"]);
header("location:../../dashbord.php?school=list&add=su");
}else{
	 header("location:../../dashbord.php?school=list&user=no");
}
}else{
	 header("location:../../dashbord.php?school=list&name=no");

}
