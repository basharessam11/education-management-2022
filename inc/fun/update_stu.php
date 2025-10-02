<?php
include"../sql.php";
$id=filter_var($_POST['id'], FILTER_VALIDATE_INT);
$date = date("Y-m-d");
$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$countall=filter_var($_POST['countall'], FILTER_VALIDATE_INT);
$count_a=filter_var($_POST['count_a'], FILTER_VALIDATE_INT);
$avg_a=filter_var($_POST['avg_a'], FILTER_SANITIZE_STRING);
$count_b=filter_var($_POST['count_b'], FILTER_VALIDATE_INT);
$avg_b=filter_var($_POST['avg_b'], FILTER_SANITIZE_STRING);
$count_q=filter_var($_POST['count_q'], FILTER_VALIDATE_INT);
$user=filter_var($_POST['user'], FILTER_VALIDATE_INT);
$a=filter_var($_POST['a'], FILTER_VALIDATE_INT);
$b=filter_var($_POST['b'], FILTER_VALIDATE_INT);
$c=filter_var($_POST['c'], FILTER_VALIDATE_INT);
$d=filter_var($_POST['d'], FILTER_VALIDATE_INT);
$e=filter_var($_POST['e'], FILTER_VALIDATE_INT);
$f=filter_var($_POST['f'], FILTER_VALIDATE_INT);
$g=filter_var($_POST['g'], FILTER_VALIDATE_INT);
$h=filter_var($_POST['h'], FILTER_VALIDATE_INT);
$i=filter_var($_POST['i'], FILTER_VALIDATE_INT);
$j=filter_var($_POST['j'], FILTER_VALIDATE_INT);
$k=filter_var($_POST['k'], FILTER_VALIDATE_INT);
$l=filter_var($_POST['l'], FILTER_VALIDATE_INT);
$m=filter_var($_POST['m'], FILTER_VALIDATE_INT);
$n=filter_var($_POST['n'], FILTER_VALIDATE_INT);



	 $sql->update("student",$id,["date"=>"$date","name"=>"$name","countall"=>"$countall","count_a"=>"$count_a","avg_a"=>"$avg_a","count_b"=>"$count_b","avg_b"=>"$avg_b","count_q"=>"$count_q","a"=>"$a","b"=>"$b","c"=>"$c","d"=>"$d","e"=>"$e","f"=>"$f","g"=>"$g","h"=>"$h","i"=>"$i","j"=>"$j","k"=>"$k","l"=>"$l","m"=>"$m","n"=>"$n","user_id"=>"$user" ]);
header("location:../../dashbord.php?stu=edit&id=$id&add=su");

