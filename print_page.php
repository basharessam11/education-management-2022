<?php
include "inc/sql.php";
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

    <title>    
              <?php
     $sql->selectall('name ');
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
      echo $row['name'];
}
      ?>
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
<script src="vendor/js/print.js"></script>
    <!-- Page CSS -->
    
    <!-- Helpers -->
    <script src="vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
   
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="js/config.js"></script>
    




  <link rel="stylesheet" type="text/css" href="table/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" type="text/css" href="table/css/buttons.bootstrap5.min.css">
  <style type="text/css" class="init">


  </style>

  <script type="text/javascript" language="javascript" src="table/js/jquery-3.5.1.js"></script>
  <script type="text/javascript" language="javascript" src="table/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>

  






<body>

  <!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar  ">
  <div class="layout-container">

          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <center><h5 class="card-title" >تقارير بالبيانات</h5></center>

</div>
<!-- DataTable with Buttons -->
  
    <table  class="datatables-basic table border-top">
      <thead>


      </thead>
   <tbody>
          <?php
     
          $id=$_GET['id'];
     $sql->selectall(" teachar where id='$id'");
   
     while ($row = $sql->res->fetch_assoc()) {
         $name=$row['name'];
            $material=$row["material_id"];
            $class=$row['class'];
            $class_a=$row['class_a'];
            $school=$row['school_id'];
            $stage=$row["stage_id"];
            $date=$row['date_id'];
            $e_office=$row['e_office_id'];
            $sex=$row['sex_id'];
            $min=$row['min'];
            $min1=$row['min1'];
            $min2=$row['min2'];
            $min3=$row['min3'];
            $min4=$row['min4'];
            $min5=$row['min5'];
            $count=$row['count'];
           $count1=$row['count1'];
            $count2=$row['count2'];
            $count3=$row['count3'];
            $count4=$row['count4'];
            $count5=$row['count5'];
                 $sql->selectall(" material where id = $material");
     while ($row1 = $sql->res->fetch_assoc()) {
     $material1=$row1['name'];
     }
     $sql->selectall(" stage where id=$stage");
     while ($row2 = $sql->res->fetch_assoc()) {
     $stage1=$row2['name'];
     }
     $sql->selectall(" class_a where id=$class_a");
     while ($row3 = $sql->res->fetch_assoc()) {
     $class_a1=$row3['name'];
     }
     $sql->selectall(" date where id=$date");
     while ($row4 = $sql->res->fetch_assoc()) {
     $date1=$row4['name'];
     }
     $sql->selectall(" e_office where id=$e_office");
     while ($row5 = $sql->res->fetch_assoc()) {
     $e_office1=$row5['name'];
     $sexa=$row5['sex'];
     if ($row5['sex']==1) {
     $sexa="بنين";
     }else{
      $sexa="بنات";
     }
     }
          $sql->selectall(" sex where id=$sex");
     while ($row6 = $sql->res->fetch_assoc()) {
     $sex1=$row6['name'];
     }
      $sql->selectall(" school where id = $school");
     while ($row1 = $sql->res->fetch_assoc()) {
     $school1=$row1['name'];
     }

        
          
          
          

      echo '<tr>
        <th><center> id</center></th>
        <td><center>'.$row['id'].'</center></td>
        </tr>
        <tr>
            <th><center>اﻻﺳﻢ</center> </th>
        <td><center>'.$name.'</center></td>
        </tr>
                <tr>
            <th><center>اﻟﻤﺎﺩﺓ</center> </th>
        <td><center>'.$material1.'</center></td>
        </tr>
        <tr>
         <tr>
            <th><center>الجنس</center> </th>
        <td><center>'.$sexa.'</center></td>
        </tr>
        <th><center>اﻟﻔﺼﻞ</center> </th>
        <td><center>'.$class.'</center></td>
        </tr>
        <tr>
            <th><center>اﻟﻔﺼﻞ اﻟﺪﺭاﺳﻲ</center> </th>
        <td><center>'.$class_a1.'</center></td>
        </tr>
        <tr>
          <th><center>اﻟﻤﺪﺭﺳﺔ</center> </th>
        <td><center>'.$school1.'</center></td>
        </tr>
        <tr>
            <th><center>اﻟﻤﺮﺣﻠﺔ</center> </th>
        <td><center>'.$stage1.'</center></td>
        </tr>
        <tr>
                    <th><center>العام الدراسي</center> </th>
                <td><center>'.$date1.'</center></td>
                </tr>
                <tr>
                    <th><center>المكتب</center> </th>
                <td><center>'.$e_office1.'</center></td>
                </tr>
        <tr>
      <th><center><b>اﻟﺠﻨﺲ</b></center> </th>
      <td><center>'.$sex1.'</center></td>
      
      </tr>
';
      }

    

      ?>

     </tbody>
    </table>
  </div>

<script src="js/Chart.min.js"></script>
<center><canvas id="myChart" style="width:100%;max-width:600px"></canvas></center>
  <!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
  <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
    <div class="mb-2 mb-md-0">
      © <script>
      document.write(new Date().getFullYear())
      </script>
       <a href="https://www.facebook.com/basharessam11" target="_blank" class="footer-link fw-bolder">❤️ made with  by  bashar essam </a>
    </div>

  </div>
</footer>
<script>
var xValues = [0,"<?php echo $min; ?>", "<?php echo $min1; ?>", "<?php echo $min2; ?>", "<?php echo $min3; ?>", "<?php echo $min4; ?>","<?php echo $min5; ?>"];
var yValues = [0,<?php echo $count; ?>,<?php echo $count1; ?>, <?php echo $count2; ?>, <?php echo $count3; ?>, <?php echo $count4; ?>,<?php echo $count5; ?>,];
var barColors = [0,"red", "green","blue","orange","brown","yellow"];

new Chart("myChart", {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    legend: {display: false},
    title: {
      display: true,
      text: "الرسم البياني لنسبة الطلاب"
    }
  }
});



</script>
            
          </div>
          <!-- / Content -->


          
          <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
   

<!-- / Footer -->

  
  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->

  <script src="vendor/libs/popper/popper.js"></script>
  <script src="vendor/js/bootstrap.js"></script>
  <script src="vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  
  <script src="vendor/libs/hammer/hammer.js"></script>
  <script src="vendor/libs/i18n/i18n.js"></script>
  <script src="vendor/libs/typeahead-js/typeahead.js"></script>
  
  <script src="vendor/js/menu.js"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="vendor/libs/apex-charts/apexcharts.js"></script>

  <!-- Main JS -->
  <script src="js/main.js"></script>

  <!-- Page JS -->
  <script src="js/dashboards-crm.js"></script>
<script >

  setTimeout(
  function() 
  {
    window.print();
  }, 1000);
</script>
</body>



<!-- Mirrored from themeselection.com/demo/sneat-bootstrap-html-admin-template/html/vertical-menu-template/dashboards-crm.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 06 Feb 2022 00:21:27 GMT -->
</html>

