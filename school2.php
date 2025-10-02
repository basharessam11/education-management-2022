        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">التقارير</h5>



          <?php
          if (isset($_GET['name'])=="no") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert">
  هذه المادة موجوده بالفعل
</div>';
          }
           if (isset($_GET['add'])=="su") {
          echo '<br><br><div id="success-alert1" class="alert alert-success" role="alert">
  تم الاضافة بنجاح
</div>';
          }
                    if (isset($_GET['delete'])=="no") {
          echo '<br><br><div id="success-alert2" class="alert alert-danger" role="alert">
          لا يمكن حذف هذه بسبب انها مدخله في احد الجداول
          </div>';
          }
           if (isset($_GET['delete1'])=="su") {
          echo '<br><br><div id="success-alert3" class="alert alert-success" role="alert">
تم الحذف بنجاح</div>';
          }
          ?>

</div>
<!-- DataTable with Buttons -->
   <br>
    <table id="example" width="100%" class="datatables-basic table border-top">
      <thead>
        <tr>
    
          <th style="padding: 17px 16px 15px 1px;"><center>رقم</center></th>
          <th style="padding: 17px 16px 15px 1px;"><center>عدد الطلاب الكلي</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>عدد الحضور</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>نسبة الحضور</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>عدد الغياب</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>نسبة الغياب</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>عدد الطلاب الذين ليس لديهم اختبار</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>التاريخ</center> </th>
          <th style="padding: 17px 16px 15px 1px;"><center>الحالة</center> </th>

          <th style="padding: 17px 16px 15px 1px;"><center>الطلاب الغائبين</center> </th>

        </tr>
      </thead>
   <tbody>
          <?php
     $sql->selectall("student where user_id=$user_id ORDER BY id DESC ");
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
     
?><tr>
        
        <td><center><?=$x++?></center></td>
      <td><center><?=$row["countall"]?></center></td>
      <td><center><?=$row["count_a"]?></center></td>
      <td><center><?=$row["avg_a"]?></center></td>
      <td><center><?=$row["count_b"]?></center></td>
      <td><center><?=$row["avg_b"]?></center></td>
      <td><center><?=$row["count_q"]?></center></td>
     <td><center><?=$row["date"]?></center></td>
     <td style="padding: 17px 16px 15px 1px;"><center><?php
              $status=$row["status"];
              if ($status==1) {
                echo '<div class="alert alert-primary">مراجعة</div>';
              }elseif ($status==2) {
                echo '<div class="alert alert-success">مقبول</div>';
              }elseif ($status==3) {
                echo '<div class="alert alert-danger">مرفوض</div>';
              }
               ?></center></td>
                  <td><center>
          <a href="?stu=b&id=<?=$row["id"]?>">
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
    <br>
  </div>



<!--/ DataTable with Buttons -->
 <br>
  <br>
            
          </div>
          <!-- / Content -->