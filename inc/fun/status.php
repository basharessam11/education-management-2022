<?php
include"../sql.php";
$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$get=filter_var($_POST['get'], FILTER_VALIDATE_INT);
$status=filter_var($_POST['status'], FILTER_VALIDATE_INT);



print_r($_POST);
	 $sql->update("student",$id,["status"=>$status ]);
header("location:../../dashbord.php?school3=list&id=$get&add=su");

