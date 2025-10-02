<?php
include "inc/sql.php";
error_reporting(0);
?>
<!DOCTYPE html>


<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed " dir="rtl" data-theme="theme-default" data-assets-path="" data-template="vertical-menu-template">


<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>    <center>
        <?php
     $sql->selectall('name ');
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
      echo $row['name'];
}
      ?></center>
  </title>
    
    <meta name="description" content="Most Powerful &amp; Comprehensive Bootstrap 5 HTML Admin Dashboard Template built for developers!" />
    <meta name="keywords" content="dashboard, bootstrap 5 dashboard, bootstrap 5 design, bootstrap 5">
   
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://themeselection.com/demo/sneat-bootstrap-html-admin-template/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link href="css/css2.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->
    
    <!-- Helpers -->
    <script src="vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    

    
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="js/config.js"></script>
    
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async="async" src="js/gtag.js"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'GA_MEASUREMENT_ID');
    </script>
   

  <link rel="stylesheet" type="text/css" href="table/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" type="text/css" href="table/css/buttons.bootstrap5.min.css">
  <style type="text/css" class="init">


  </style>

  <script type="text/javascript" language="javascript" src="table/js/jquery-3.5.1.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/buttons.bootstrap5.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/jszip.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/pdfmake.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/vfs_fonts.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/buttons.html5.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/buttons.print.min.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/buttons.colVis.min.js"></script>



<body>

  <!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar  ">
  <div class="layout-container">
<?php

include "inc/des/menu.php";
?>


  <div class="container-xxl flex-grow-1 container-p-y">
<div class="card mb-4">
   <center><h5 class="card-header">اضافة تقديرات :</h5></center>   
      <br>
      <?php
       if (isset($_GET['add'])=="su") {
          echo '<br><br><div id="success-alert1" class="alert alert-success" role="alert">
  تم الاضافة بنجاح
</div>';
          }

          if (isset($_GET['no'])=="error") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert">
  الرجاء اكمال جميع الحقول واعادة المحاولة
</div>';
          }
      ?>
      <div class="card-body">
 
 <form action="inc/fun/insert_t.php" method="post">
      
          <div class="form-group">
        
                                  <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">اسم المعلم :</label><br>
          <div class="col-md-11">
          <input  type="text" name="name" class="form-control" id="exampleFormControlInput1"   placeholder="اسم المعلم">         
          </div>
        </div>
        <br>

        <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">الصف :</label><br>
          <div class="col-md-11">
            <input required=""  class="form-control" name="class" type="text"  placeholder="الصف" >
          </div>
        </div>
        <br>
 <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">مكتب التعليم :</label><br>
          <div class="col-md-11">
                     <select name="e_office" id="myInput" class="form-select" required=""  >
                      <option>الرجاء الاختيار</option>
                                           <?php
   
                       

                               $sql->selectall("e_office");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>
          </div>
        </div>
        <br>
<div class="ajax">
    <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">المدرسة :</label><br>
          <div class="col-md-11">
                     <select name="school"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
          </select>
          </div>
        </div>
        <br>


      <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">المادة :</label><br>
          <div class="col-md-11">
                     <select name="material"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
          </select>
          </div>
        </div>
        <br>
</div>
      <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">المرحلة :</label><br>
          <div class="col-md-11">
                     <select name="stage"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
                                           <?php
                      $sql->selectall("stage");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>
          </div>
        </div>
        <br>

     
              <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">الجنس :</label><br>
          <div class="col-md-11">
                     <select name="sex"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
                                           <?php
                      $sql->selectall("sex");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>
          </div>
        </div>
        <br>
                      <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">العام الدراسي :</label><br>
          <div class="col-md-11">
                     <select name="date"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
                                           <?php
                      $sql->selectall("date");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>
          </div>
        </div>
        <br>



        <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">الفصل الدراسي :</label><br>
          <div class="col-md-11">
                     <select name="class_a"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
                                           <?php
                      $sql->selectall("class_a");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>
          </div>
        </div>
        <br>

<div class="mb-3 row">
          <label  class="col-md-2 col-form-label">درجة الاختبار التحريري :</label><br>
          <div class="col-md-11">
            <input reqeduir=""  class="max form-control" name="max"  type="number"   placeholder="0" required=""  >
            <input class="min form-control" type="hidden" value="اكبر من 0 الي 0"  name="min">
            <input class="min1 form-control" type="hidden" value="اكبر من 0 الي 0"  name="min1">
            <input class="min2 form-control" type="hidden" value="اكبر من 0 الي 0"  name="min2">
            <input class="min3 form-control" type="hidden" value="اكبر من 0 الي 0"  name="min3">
            <input class="min4 form-control" type="hidden" value="اكبر من 0 الي 0"  name="min4">
            <input class="min5 form-control" type="hidden" value="اكبر من 0 الي 0"  name="min5">
          </div>
        </div>
        <br>


     <table class="table">
      <thead>
        <tr>
          <th><center>فئات الطلاب</center></th>
          <th><center>عدد الطلاب</center> </th>          
       
        </tr>

      </thead>
      <tbody class="table-border-bottom-0">
        <tr>
        
          <td><center ><input class="min form-control" type="text" value="اقل من 0" disabled="" required="" name="min"></center></td>
          <td><center><input class="form-control" type="text"   placeholder="0" required=""  name="count"></center></td>
        </tr>
        <tr>
        
          <td><center ><input class="min1 form-control" type="text" value="اكبر من 0 الي 0" disabled="" name="min1"></center></td>
          <td><center><input class="form-control" type="text" required=""   placeholder="0"   name="count1"></center></td>
        </tr>
        <tr>
        
          <td><center ><input class="min2 form-control" type="text" value="اكبر من 0 الي 0" disabled="" name="min2"></center></td>
          <td><center><input class="form-control" type="text"   placeholder="0" reqeduir=""  name="count2"></center></td>
        </tr>
        <tr>
        
          <td><center ><input class="min3 form-control" type="text" value="اكبر من 0 الي 0" disabled="" name="min3"></center></td>
          <td><center><input class="form-control" type="text" required=""  placeholder="0"   name="count3"></center></td>
        </tr>
        <tr>
        
          <td><center ><input class="min4 form-control" type="text" value="اكبر من 0 الي 0" disabled="" name="min4"></center></td>
          <td><center><input class="form-control" type="text"   placeholder="0" required=""  name="count4"></center></td>
        </tr>
                <tr>
        
          <td><center ><input class="min5 form-control" type="text" value="اكبر من 0 الي 0" disabled="" name="min5"></center></td>
          <td><center><input class="form-control" type="text"   placeholder="0" required=""  name="count5"></center></td>
        </tr>
      </tbody>
    </table>


   

         


      </div>
      <button class=" form-control btn btn-success" type="submit" >حفظ</button>
         </form>
      </div>
    </div>
    </div>
<script>
  $(".max").keyup(function() {
   var max = $(".max").val() ;
   var min  = max / 2;
   var total = min / 5;
   var min1= min+total;
   var min2= min1+total;
   var min3= min2+total;
   var min4=min3 + total; 
   var min5=min4 + total; 

   $(".min").val("اقل من "+min);
   $(".min1").val("اكبر من " + min +" الي " +min1);
   $(".min2").val("اكبر من " + min1 +" الي " +min2);
   $(".min3").val("اكبر من " + min2 +" الي " +min3);
   $(".min4").val("اكبر من " + min3 +" الي " +min4);
   $(".min5").val("اكبر من " + min4 +" الي " +min5);

     });



  
 $(".nav-item").hide()

$(document).ready(function(){
 
  $("#myInput").on("change", function() {
    var value = $("#myInput").val()

    $.post('inc/fun/ajax.php' , {

  
      office : value
     

    } , function(data){
      console.log(data)
      $(".ajax").html(data)
      
    });


  });
});


</script>
<?php
include "inc/des/footer.php";
?>