        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">اﻟﻤﺪاﺭﺱ</h5>


    <button type="button" style="float: left;" class="id btn btn-success" data-bs-toggle="modal" data-bs-target="#basicModal1" >
         اﺿﺎﻓﺔ ﻣﺪﺭﺳﺔ
          </button>
          <?php
          if (isset($_GET['name'])=="no") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert"><center>
  ﻫﺬا اﻻﺳﻢ ﻣﻮﺟﻮﺩﻩ ﺑﺎﻟﻔﻌﻞ
</center></div>';
          }

                    if (isset($_GET['user'])=="no") {
          echo '<br><br><div id="success-alert" class="alert alert-danger" role="alert"><center>
  هذا المستخدم مستخدم بالفعل
</center></div>';
          }

           if (isset($_GET['add'])=="su") {
          echo '<br><br><div id="success-alert1" class="alert alert-success" role="alert"><center>
  ﺗﻢ اﻻﺿﺎﻓﺔ ﺑﻨﺠﺎﺡ
</center></div>';
          }
                    if (isset($_GET['delete'])=="no") {
          echo '<br><br><div id="success-alert2" class="alert alert-danger" role="alert"><center>
          ﻻ ﻳﻤﻜﻦ ﺣﺬﻑ ﻫﺬﻩ ﺑﺴﺒﺐ اﻧﻬﺎ ﻣﺪﺧﻠﻪ ﻓﻲ اﺣﺪ اﻟﺠﺪاﻭﻝ
          </center></div>';
          }
           if (isset($_GET['delete1'])=="su") {
          echo '<br><br><div id="success-alert3" class="alert alert-success" role="alert"><center>
ﺗﻢ اﻟﺤﺬﻑ ﺑﻨﺠﺎﺡ</center></div>';
          }

          ?>


</div>
<!-- DataTable with Buttons -->
   <br>
    <table id="example" width="100%" class="datatables-basic table border-top">
      <thead>
        <tr>
    
          <th><center>ﺭﻗﻢ</center></th>
          <th><center>اﺳﻢ المدرسة</center> </th>
          <th><center>اﺳﻢ المكتب</center> </th>
          
          <th><center>اﻟﺘﺤﻜﻢ</center> </th>
            <th><center>التقارير حسب المدارس</center> </th>
        </tr>

      </thead>
   <tbody>
          <?php

     $sql->selectall('school  ORDER BY id DESC ');
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {

 $e_office_id=$row['e_office_id'];
  $id=$row['id'];
      ?><tr>
        
        <td><center><?=$x++?></center></td>
      <td><center><?=$row["name"]?></center></td>
     <td><center> <?php    
      $sql->select1('e_office'," where id=$e_office_id ORDER BY id DESC ");
     while ($row1 = $sql->res1->fetch_assoc()) {
echo $row1['name'];
     }?></center></td>
     
      <td><center><button type="button" class="id btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal" besho="<?=$id?>">
          ﺗﻌﺪﻳﻞ
          </button>
          <button type="button" class="id btn btn-danger" data-bs-toggle="modal" data-bs-target="#basicModal2" besho="<?=$id?>" n="<?=$row["name"]?>">

          ﺣﺬﻑ
          </button>

          </center></td>
<td><center>
          <a href="?teac=pre&id=<?=$id?>">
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



 <!-- groub update -->
          <div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel1">تعديل المدرسة</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/update_school.php">
                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﺳﻢ المدرسة</label>
                      <input type="text" id="nameBasic" class="form-control" name="name" required=""  placeholder="اﻻﺳﻢ">
                   
                    </div>

                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">المكتب</label>
                                           <select name="e_office"  class="form-select" required >
            <option>اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                           <?php
                      $sql->selectall("e_office");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>


                   
                    </div>
                               <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﻟﻤﺴﺘﺨﺪﻣﻴﻦ</label>
                                           <select name="user"  class="form-select" required >
            <option>اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                           <?php
                      $sql->selectall("user where pr=3");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['user_name'].
                       '</option>';
                      }
                      ?>
          </select>
                   
                    </div>
                    <input class="val" type="hidden" name="material">
<input class="zz" type="hidden" name="id">

                   
                 
                
                  </div>
 
                 
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اﻏﻼﻕ</button>
                  <button type="submit" class="btn btn-primary">ﺣﻔﻆ</button>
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
                  <h5 class="modal-title" id="exampleModalLabel1">اﺿﺎﻓﺔ ﺑﻴﺎﻧﺎﺕ</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/insert_school.php">
                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﺳﻢ المدرسة</label>
                      <input type="text" id="nameBasic" class="form-control" name="name" required=""  placeholder="اﻻﺳﻢ">
                   
                    </div>
                   <div class="col mb-3">
                      <label for="nameBasic" class="form-label">المكتب</label>
                                           <select name="e_office"  class="form-select" required >
            <option>اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                           <?php
                      $sql->selectall("e_office");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      }
                      ?>
          </select>
                   
                    </div>
                                                   <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﻟﻤﺴﺘﺨﺪﻣﻴﻦ</label>
                                           <select name="user"  class="form-select" required >
            <option>اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                           <?php
                      $sql->selectall("user where pr=3");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['user_name'].
                       '</option>';
                      }
                      ?>
          </select>
                   
                    </div>

                    


                   


                   
                 
                
                  </div>
 
                 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اﻏﻼﻕ</button>
                  <button type="submit" class="btn btn-primary">ﺣﻔﻆ</button>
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
                  <h5 class="modal-title" id="exampleModalLabel1">ﺣﺬﻑ مدرسة </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/delete_school.php">
                    <div id="name" class=" col mb-3">
                      
                      
                    </div>
                    <input class="zz" type="hidden" name="id">
                  </div>
                 
                 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">اﻏﻼﻕ</button>
                  <button type="submit" class="btn btn-danger">ﺣﺬﻑ</button>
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
