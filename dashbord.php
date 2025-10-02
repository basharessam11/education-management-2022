<?php
error_reporting(0);
session_start();
if (!isset($_SESSION['login'])) {
header("location:index.php");
}else{
include "inc/des/header.php";

include "inc/des/menu.php";
$log=$_SESSION['login'];
$sql->selectall("user where user_name = '$log'");
while ($row = $sql->res->fetch_assoc()) {
$pr=$row['pr'];
}
if ($pr==1) {
  if (isset($_GET)) {
  //customer
  if ($_GET['mat']=="list") {
    include "matrial.php";
  }
  if ($_GET['school']=="list") {
    include "school.php";
  }
  if ($_GET['class']=="list") {
    include "class.php";
  }
    if ($_GET['date']=="list") {
    include "date.php";
  }
      if ($_GET['user']=="list") {
    include "user.php";
  }
    if ($_GET['stg']=="list") {
    include "stage.php";
  }
      if ($_GET['dash']=="list") {
    include "chart.php";
  }
    if ($_GET['teac']=="pre") {
    include "teacher_list.php";
  }
  if ($_GET['teac']=="add1") {
    include "teacher.php";
  }
  if ($_GET['off']=="list") {
    include "e_office.php";
  }
  if ($_GET['set']=="list") {
    include "setting.php";
  }
    if ($_GET['school1']=="list") {
    include "school1.php";
  }
      if ($_GET['school3']=="list") {
    include "school3.php";
  }
    if ($_GET['stu']=="b") {
    include "list_b.php";
  }
}
}elseif ($pr==2) { 
if ($_GET['teac']=="add") {
    include "teacher.php";
  }

  if ($_GET['office']=="list") {
    include "office.php";
  }
    if ($_GET['school1']=="list") {
    include "school1.php";
  }
      if ($_GET['school3']=="list") {
    include "school3.php";
  }
    if ($_GET['stu']=="b") {
    include "list_b.php";
  }
  

}elseif ($pr==3) { 
if ($_GET['stu']=="add") {
    include "add_stu.php";
  }
  if ($_GET['stu']=="b") {
    include "list_b.php";
  }
if ($_GET['stu']=="edit") {
    include "edit_stu.php";
  }
  if ($_GET['sch']=="list") {
    include "school2.php";
  }
  

}

include "inc/des/footer.php";
}







?>