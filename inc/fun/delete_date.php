<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);

$a=$sql->check('teachar',['date_id'=>"$id"]);
if ($sql->check !=0) {
header("location:../../dashbord.php?date=list&delete=no");
exit();
}else{
	
	$sql->delete("date",$id);
header("location:../../dashbord.php?date=list&delete1=su");
}


