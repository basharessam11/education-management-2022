<?php

include "../sql.php";

$name=filter_var($_POST['name'], FILTER_SANITIZE_STRING);
$class=filter_var($_POST['class'], FILTER_SANITIZE_STRING);
$school=filter_var($_POST['school'], FILTER_VALIDATE_INT);
$material=filter_var($_POST['material'], FILTER_VALIDATE_INT);
$stage=filter_var($_POST['stage'], FILTER_VALIDATE_INT);
$e_office=filter_var($_POST['e_office'], FILTER_VALIDATE_INT);
$sex=filter_var($_POST['sex'], FILTER_VALIDATE_INT);
$date=filter_var($_POST['date'], FILTER_VALIDATE_INT);
$class_a=filter_var($_POST['class_a'], FILTER_VALIDATE_INT);

$max=filter_var($_POST['max'], FILTER_VALIDATE_INT);
$min=filter_var($_POST['min'], FILTER_SANITIZE_STRING);
$min1=filter_var($_POST['min1'], FILTER_SANITIZE_STRING);
$min2=filter_var($_POST['min2'], FILTER_SANITIZE_STRING);
$min3=filter_var($_POST['min3'], FILTER_SANITIZE_STRING);
$min4=filter_var($_POST['min4'], FILTER_SANITIZE_STRING);
$min5=filter_var($_POST['min5'], FILTER_SANITIZE_STRING);

$count=filter_var($_POST['count'], FILTER_VALIDATE_INT);
$count1=filter_var($_POST['count1'], FILTER_VALIDATE_INT);
$count2=filter_var($_POST['count2'], FILTER_VALIDATE_INT);
$count3=filter_var($_POST['count3'], FILTER_VALIDATE_INT);
$count4=filter_var($_POST['count4'], FILTER_VALIDATE_INT);
$count5=filter_var($_POST['count5'], FILTER_VALIDATE_INT);

if ($stage==="الرجاء الاختيار"or$school==="الرجاء الاختيار"or $class_a ==="الرجاء الاختيار"or $sex ==="الرجاء الاختيار"or $material ==="الرجاء الاختيار"or$date ==="الرجاء الاختيار") {
	header("location:../../dashbord.php?teac=add1&no=error");
}else{
	$sql->insert("teachar",["name"=>"$name","material_id"=>"$material","class"=>"$class","class_a"=>"$class_a","school_id"=>"$school","stage_id"=>"$stage","e_office_id"=>"$e_office","sex_id"=>"$sex","date_id"=>"$date","max"=>"$max","min"=>"$min","min1"=>"$min1","min2"=>"$min2","min3"=>"$min3","min4"=>"$min4","min5"=>"$min5","count"=>"$count","count1"=>"$count1","count2"=>"$count2","count3"=>"$count3","count4"=>"$count4","count5"=>"$count5"]);
	header("location:../../dashbord.php?teac=add1&add=su");
}

 

?>