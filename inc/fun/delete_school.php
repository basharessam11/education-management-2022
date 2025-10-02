<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);

$a=$sql->check('teacher',['school'=>"$id"]);
if ($sql->check !=0) {
header("location:../../dashbord.php?school=list&delete=no");
exit();
}else{
	
	$sql->delete("school",$id);
header("location:../../dashbord.php?school=list&delete1=su");
}


