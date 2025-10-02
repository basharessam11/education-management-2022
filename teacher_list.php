<?php

if (isset($_GET['id'])) {
  ?>
         <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">اﻟﺘﻘﺎﺭﻳﺮ</h5>


    <a href="?teac=add1">
    <button type="button" style="float: left;" class="id btn btn-success" data-bs-toggle="modal" data-bs-target="#basicModal1" >
        اﺿﺎﻓﺔ ﺗﻘﺮﻳﺮ
          </button></a>
          <?php
          if (isset($_GET['name'])=="no") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert">
  ﻫﺬا اﻻﺳﻢ ﻣﻮﺟﻮﺩﻩ ﺑﺎﻟﻔﻌﻞ
</div>';
          }
           if (isset($_GET['add'])=="su") {
          echo '<br><br><div id="success-alert1" class="alert alert-success" role="alert">
  ﺗﻢ اﻻﺿﺎﻓﺔ ﺑﻨﺠﺎﺡ
</div>';
          }
                    if (isset($_GET['delete'])=="no") {
          echo '<br><br><div id="success-alert2" class="alert alert-danger" role="alert">
          ﻻ ﻳﻤﻜﻦ ﺣﺬﻑ ﻫﺬﻩ ﺑﺴﺒﺐ اﻧﻬﺎ ﻣﺪﺧﻠﻪ ﻓﻲ اﺣﺪ اﻟﺠﺪاﻭﻝ
          </div>';
          }
           if (isset($_GET['delete1'])=="su") {
          echo '<br><br><div id="success-alert3" class="alert alert-success" role="alert">
ﺗﻢ اﻟﺤﺬﻑ ﺑﻨﺠﺎﺡ</div>';
          }
          ?>

</div>
<!-- DataTable with Buttons -->
   <br>
    <table id="example" width="100%" class="datatables-basic table border-top">
      <thead>
        <tr>
    
          <th><center>ﺭﻗﻢ</center></th>
          <th><center>اﻻﺳﻢ</center> </th>
          <th><center>اﻟﻤﺮﺣﻠﺔ</center> </th>
          <th><center>اﻟﻔﺼﻞ</center> </th>
          <th><center>اﻟﻔﺼﻞ اﻟﺪﺭاﺳﻲ</center> </th>
          <th><center>اﻟﻌﺎﻡ اﻟﺪﺭاﺳﻲ</center> </th>
          <th><center>اﻟﻤﺎﺩﺓ</center> </th>
          <th><center>ﻋﺮﺽ</center></th>
        </tr>

      </thead>
   <tbody>
          <?php
          $id=$_GET['id'];
     $sql->selectall(" teachar   where school_id=$id");
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
            

 

    ?>
    <tr>
        
        <td><center><?=$x++?></center></td>
      <td><center><?=$row["name"]?></center></td>
      <td><center><?php
                      $stage=$row["stage_id"];
     $sql->select1(" stage"," where id= $stage");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>
     <td><center><?=$row["class"]?></center></td>
           <td><center><?php
                      $class_a=$row["class_a"];
     $sql->select1(" class_a"," where id= $class_a");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>
      <td><center><?php
                      $date=$row["date_id"];
     $sql->select1(" date"," where id= $date");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center>
                       </td>
<td><center><?php
                      $material=$row["material_id"];
     $sql->select1(" material"," where id= $material");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center>
                        </td>
                        <td>
                          <center>
          <a href="print_page.php?id=<?=$row["id"]?>">
         <button type="button" class="btn btn-success">
         
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
  <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"></path>
  <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"></path>
</svg>

              </button></a></center></td>
      </tr>
<?php
     }


      ?>

     </tbody>
    </table>
  </div>




<!--/ DataTable with Buttons -->
 <br>
  <br>
            
          </div>
          <!-- / Content -->
          <?php
}else{
  ?>
        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">اﻟﺘﻘﺎﺭﻳﺮ</h5>

<a href="?teac=add1">
    <button type="button" style="float: left;" class="id btn btn-success" data-bs-toggle="modal" data-bs-target="#basicModal1" >
        اﺿﺎﻓﺔ ﺗﻘﺮﻳﺮ
          </button></a>
          <?php
          if (isset($_GET['name'])=="no") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert">
  ﻫﺬا اﻻﺳﻢ ﻣﻮﺟﻮﺩﻩ ﺑﺎﻟﻔﻌﻞ
</div>';
          }
           if (isset($_GET['add'])=="su") {
          echo '<br><br><div id="success-alert1" class="alert alert-success" role="alert">
  ﺗﻢ اﻻﺿﺎﻓﺔ ﺑﻨﺠﺎﺡ
</div>';
          }
                    if (isset($_GET['delete'])=="no") {
          echo '<br><br><div id="success-alert2" class="alert alert-danger" role="alert">
          ﻻ ﻳﻤﻜﻦ ﺣﺬﻑ ﻫﺬﻩ ﺑﺴﺒﺐ اﻧﻬﺎ ﻣﺪﺧﻠﻪ ﻓﻲ اﺣﺪ اﻟﺠﺪاﻭﻝ
          </div>';
          }
           if (isset($_GET['delete1'])=="su") {
          echo '<br><br><div id="success-alert3" class="alert alert-success" role="alert">
ﺗﻢ اﻟﺤﺬﻑ ﺑﻨﺠﺎﺡ</div>';
          }
          ?>

</div>
<!-- DataTable with Buttons -->
   <br>
    <table id="example" class="datatables-basic table border-top">
      <thead>
        <tr>
    
          <th><center>الرقم</center></th>
          <th><center>الاسم</center> </th>
          <th><center>المرحلة</center> </th>
          <th><center>الفصل</center> </th>
          <th><center>الفصل الدراسي</center> </th>
          <th><center>العام الدراسي</center> </th>
          <th><center>المادة</center></th>
          <th><center>المكتب</center></th>
          <th><center>المدرسة</center></th>
          <th><center>عرض</center></th>
        </tr>

      </thead>
   <tbody>
          <?php
         
     $sql->selectall(" teachar ");
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
            

 

    ?>
    <tr>
        
        <td><center><?=$x++?></center></td>
      <td><center><?=$row["name"]?></center></td>
      <td><center><?php
                      $stage=$row["stage_id"];
     $sql->select1(" stage"," where id= $stage");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>
     <td><center><?=$row["class"]?></center></td>
           <td><center><?php
                      $class_a=$row["class_a"];
     $sql->select1(" class_a"," where id= $class_a");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>
      <td><center><?php
                      $date=$row["date_id"];
     $sql->select1(" date"," where id= $date");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>

<td><center><?php
                      $material=$row["material_id"];
     $sql->select1(" material"," where id= $material");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center>
                        </td>
                         <td><center><?php
                      $e_office=$row["e_office_id"];
     $sql->select1(" e_office"," where id= $e_office");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>
      <td><center><?php
                      $school=$row["school_id"];
     $sql->select1(" school"," where id= $school");
     while ($row1 = $sql->res1->fetch_assoc()) {
    echo$row1['name'];
     }?></center></td>
                        <td><center>
          <a href="print_page.php?id=<?=$row["id"]?>">
         <button type="button" class="btn btn-success">
         
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
  <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"></path>
  <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"></path>
</svg>

              </button></a></center></td>
      </tr>
<?php
     }


      ?>

     </tbody>
    </table>
  </div>




<!--/ DataTable with Buttons -->
 <br>
  <br>
            
          </div>
          <!-- / Content -->
  <?php
}
?>