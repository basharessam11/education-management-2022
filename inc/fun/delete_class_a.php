<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);

$a=$sql->check('teachar',['class_a'=>"$id"]);
if ($sql->check !=0) {
header("location:../../dashbord.php?class=list&delete=no");
exit();
}else{
	
	$sql->delete("class_a",$id);
header("location:../../dashbord.php?class=list&delete1=su");
}


