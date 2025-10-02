        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">المراحل التعليمية</h5>


    <button type="button" style="float: left;" class="id btn btn-success" data-bs-toggle="modal" data-bs-target="#basicModal1" >
         اضافة مرحلة
          </button>
          <?php
          if (isset($_GET['name'])=="no") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert">
  هذا الاسم موجوده بالفعل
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
    
          <th><center>رقم</center></th>
          <th><center>المرحلة</center> </th>
          <th><center>التحكم</center> </th>
        </tr>

      </thead>
   <tbody>
          <?php
     $sql->selectall('stage ORDER BY id DESC ');
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
      echo '<tr>
        
        <td><center>'.$x++.'</center></td>
      <td><center>'.$row["name"].'</center></td>
      <td><center><button type="button" class="id btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal" besho="'.$row["id"].'">
          تعديل
          </button>
          <button type="button" class="id btn btn-danger" data-bs-toggle="modal" data-bs-target="#basicModal2" besho="'.$row["id"].'" n="'.$row["name"].'">
          حذف
          </button></center></td>
        
      </tr>';
     }


      ?>

     </tbody>
    </table>
  </div>



 <!-- groub update -->
          <div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel1">تعديل المرحلة التعليمية</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="اغلاق"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/update_stage.php">
                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">الاسم</label>
                      <input type="text" id="nameBasic" class="form-control" name="name" required=""  placeholder="الاسم">
                      <input class="zz" type="hidden" name="id">
                    </div>
                  </div>
                 
                 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اغلاق</button>
                  <button type="submit" class="btn btn-primary">حفظ</button>
</form>
                </div>
              </div>
            </div>
          </div>
       


      <!-- group insert -->
          <div class="modal fade" id="basicModal1" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel1">اضافة مرحلة تعليمية</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="اغلاق"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/insert_stage.php">
                    <div class="col mb-3">
                     <label for="nameBasic" class="form-label">الاسم</label>
                      <input type="text" id="nameBasic" class="form-control" name="name" required=""  placeholder="الاسم">
                   
                    </div>
                  </div>
                 
                 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اغلاق</button>
                  <button type="submit" class="btn btn-primary">حفظ</button>
</form>
                </div>
              </div>
            </div>
          </div>


 <!-- group delete -->
          <div class="modal fade" id="basicModal2" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel1">حذف المرحلة التعليمية</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="اغلاق"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/delete_stage.php">
                    <div id="name" class=" col mb-3">
                      
                      
                    </div>
                    <input class="zz" type="hidden" name="id">
                  </div>
                 
                 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اغلاق</button>
                  <button type="submit" class="btn btn-danger">حذف</button>
</form>
                </div>
              </div>
            </div>
          </div>

<!--/ DataTable with Buttons -->
 <br>
  <br>
            
          </div>
          <!-- / Content -->