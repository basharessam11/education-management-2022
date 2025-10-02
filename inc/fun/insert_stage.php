<?php
include"../sql.php";


$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$a=$sql->check('stage',['name'=>"$name"]);
if ($sql->check <1) {
	$sql->insert("stage",["name"=>"$name"]);
header("location:../../dashbord.php?stg=list&add=su");
}else{
	header("location:../../dashbord.php?stg=list&name=no");

}
