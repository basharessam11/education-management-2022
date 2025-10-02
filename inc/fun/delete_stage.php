<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);

$a=$sql->check('teachar',['stage_id'=>"$id"]);
if ($sql->check !=0) {
header("location:../../dashbord.php?stg=list&delete=no");
exit();
}else{
	
	$sql->delete("stage",$id);
header("location:../../dashbord.php?stg=list&delete1=su");
}

