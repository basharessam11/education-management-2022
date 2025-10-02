<?php
include"../sql.php";

$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);

$a=$sql->check('teachar',['material_id'=>"$id"]);
if ($sql->check !=0) {
header("location:../../dashbord.php?mat=list&delete=no");
exit();
}else{
	
	$sql->delete("material",$id);
header("location:../../dashbord.php?mat=list&delete1=su");
}

