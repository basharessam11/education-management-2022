<?php
include"../sql.php";


$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$a=$sql->check('class_a',['name'=>"$name"]);
if ($sql->check <1) {
	$sql->insert("class_a",["name"=>"$name"]);
header("location:../../dashbord.php?class=list&add=su");
}else{
	header("location:../../dashbord.php?class=list&name=no");

}
