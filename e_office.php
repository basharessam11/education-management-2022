         <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">ﻣﻜﺎﺗﺐ اﻟﺘﻌﻠﻴﻢ</h5>


    <button type="button" style="float: left;" class="id btn btn-success" data-bs-toggle="modal" data-bs-target="#basicModal1" >
         اﺿﺎﻓﺔ ﻣﻜﺘﺐ
          </button>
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
                     if (isset($_GET['nam'])=="su") {
          echo '<br><br><div id="success-alert1" class="alert alert-success" role="alert">
ﺗﻢ ﺗﻐﻴﻴﺮ اﺳﻢ اﻟﻤﻮﻗﻊ ﺑﻨﺠﺎﺡ
</div>';
          }
          ?>


</div>
<!-- DataTable with Buttons -->
   <br>
    <table id="example" width="100%" class="datatables-basic table border-top">
      <thead>
        <tr>
    
          <th><center>ﺭﻗﻢ</center></th>
          <th><center>اﺳﻢ اﻟﻤﻜﺘﺐ</center> </th>
          <th><center>الجنس</center> </th>
          <th><center>اﻟﺘﺤﻜﻢ</center> </th>
        </tr>

      </thead>
   <tbody>
          <?php
          if($pr==1){
            $sql->selectall('e_office ORDER BY id DESC ');
          }elseif ($pr==2) {
            $sql->selectall('e_office where user_id=$user_id ORDER BY id DESC ');
          }
     
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
     
     ?>
     <tr>
        
        <td><center><?=$x++?></center></td>
      <td><center><?=$row["name"]?></center></td>
      <td><center><?php
     $sex=$row["sex"];
if ($sex==1) {
  echo 'بنين';
}else{
  echo 'بنات';
}
     ?></center> </td>
     
      <td><center><button type="button" class="id btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal" besho="<?=$row["id"]?>">
          ﺗﻌﺪﻳﻞ
          </button>
          <button type="button" class="id btn btn-danger" data-bs-toggle="modal" data-bs-target="#basicModal2" besho="<?=$row["id"]?>" n="<?=$row["name"]?>">

          ﺣﺬﻑ
          </button>

          </center></td>
          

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
                  <h5 class="modal-title" id="exampleModalLabel1">ﺗﺤﺪﻳﺚ اﻟﺒﻴﺎﻧﺎﺕ</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/update_office.php">
                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﺳﻢ اﻟﻤﻜﺘﺐ</label>
                      <input type="text" id="nameBasic" class="form-control" name="name" required=""  placeholder="اﻻﺳﻢ">
                   
                    </div>
                       <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﻟﻤﺴﺘﺨﺪﻣﻴﻦ</label>
                                           <select name="user"  class="form-select" required >
            <option>اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                           <?php
                      $sql->selectall("user where pr=2");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['user_name'].
                       '</option>';
                      }
                      ?>
          </select>
                   
                    </div>
                                           <div class="col mb-3">
                      <label for="nameBasic" class="form-label">الجنس</label>
                                           <select name="sex"  class="form-select" required >
                                      <option >اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                      <option value="1">بنين</option> 
                                      <option value="2">بنات</option>
          </select>
                   
                    </div>
<?php

                         $sql->selectall('material');
        
          while ($row = $sql->res->fetch_assoc()) {
     
            echo '              <div style="float:right" class="form-check">
      <input class="mat form-check-input" onclick="data()" type="checkbox" value="'.$row['id'].'">
        <label class="form-check-label" for="flexCheckDefault">
          <b>'.$row['name'].'</b>
      </label>
      </div>';
     }
                    ?>
                
<input class="zz" type="hidden" name="id">
<input class="val" type="hidden" name="material">
                   
                 
                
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
<form method="post" action="inc/fun/insert_office.php">
                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﺳﻢ اﻟﻤﻜﺘﺐ</label>
                      <input type="text" id="nameBasic" class="form-control" name="name" required=""  placeholder="اﻻﺳﻢ">
                   
                    </div>
                    <div class="col mb-3">
                      <label for="nameBasic" class="form-label">اﻟﻤﺴﺘﺨﺪﻣﻴﻦ</label>
                                           <select name="user"  class="form-select" required >
            <option>اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                           <?php
                      $sql->selectall("user where pr=2");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['user_name'].
                       '</option>';
                      }
                      ?>
          </select>
                   
                    </div>
                        <div class="col mb-3">
                      <label for="nameBasic" class="form-label">الجنس</label>
                                           <select name="sex"  class="form-select" required >
                                      <option >اﻟﺮﺟﺎء اﻻﺧﺘﻴﺎﺭ</option>
                                      <option value="1">بنين</option> 
                                      <option value="2">بنات</option>
          </select>
                   
                    </div>

                    <?php

                         $sql->selectall('material');
        
          while ($row = $sql->res->fetch_assoc()) {
     
            echo '              <div style="float:right" class="form-check">
      <input class="mat form-check-input" onclick="data()" type="checkbox" value="'.$row['id'].'">
        <label class="form-check-label" for="flexCheckDefault">
          <b>'.$row['name'].'</b>
      </label>
      </div>';
     }
                    ?>

                    <input class="val" type="hidden" name="material">


                   
                 
                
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
                  <h5 class="modal-title" id="exampleModalLabel1">ﺣﺬﻑ اﻟﻤﻜﺘﺐ اﻟﺘﻌﻠﻴﻤﻲ</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
<form method="post" action="inc/fun/delete_office.php">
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
                             <script>
      
  function data(){
  var Brand= get_filter('mat');


  function get_filter(class_name){
    var filter=[];

    $('.'+class_name+':checked').each(function(){
      filter.push($(this).val())
    })
    $(".val").val(filter)
  }
}


                  
                 </script>