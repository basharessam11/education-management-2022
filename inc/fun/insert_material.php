<?php
include"../sql.php";


$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$a=$sql->check('material',['name'=>"$name"]);
if ($sql->check <1) {
	$sql->insert("material",["name"=>"$name"]);
header("location:../../dashbord.php?mat=list&add=su");
}else{
	header("location:../../dashbord.php?mat=list&name=no");

}
