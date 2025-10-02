<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);

$a=$sql->check('teacher',['e_office'=>"$id"]);
if ($sql->check !=0) {
header("location:../../dashbord.php?off=list&delete=no");
exit();
}else{
	
	$sql->delete("e_office",$id);
header("location:../../dashbord.php?off=list&delete1=su");
}


