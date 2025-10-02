        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            

<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title" style="float: right;">الغياب</h5>



</div>
<!-- DataTable with Buttons -->
   <br>
    <table id="example" width="100%" class="datatables-basic table border-top">
      <thead>
        <tr>
    
          <th><center>رقم</center></th>
          <th><center>اسم الطالب</center> </th>
          <th><center>سبب الغياب</center> </th>
          <th><center>الاجراء المتخذ</center> </th>

        </tr>

      </thead>
   <tbody>
          <?php
          $id=$_GET['id'];
     $sql->selectall("student where id=$id ORDER BY id DESC  ");
     $x=1;
     while ($row = $sql->res->fetch_assoc()) {
     $a=explode("/", $row['name']);

      for ($i=0; $i <count($a)-1 ; $i++) { 
        $e=explode("*", $a[$i]);
       
       echo '<tr>
        
        <td><center>'.$x++.'</center></td>
      <td><center>'.str_replace(",", " ", $e[0]) .'</center></td>
      <td><center>'.$e[1].'</center></td>
      <td><center>'.$e[2].'</center></td>


      </tr>';
      }
     
      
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