
    <div class="mb-3 row">
          <label  class="col-md-2 col-form-label">المدرسة :</label><br>
          <div class="col-md-11">
                     <select name="school"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
                                           <?php
include"../sql.php";
                                                    $id=$_POST['office'];
                                
                                                          print_r($_POST);
                                            $sql->selectall("school where e_office_id = $id");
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
          <label  class="col-md-2 col-form-label">المادة :</label><br>
          <div class="col-md-11">
                     <select name="material"  class="form-select" required=""  >
            <option>الرجاء الاختيار</option>
                                           <?php
                                          
                                                            

                                            $sql->selectall("e_office where id =  $id");
                                                while ($row=$sql->res->fetch_assoc()) {
                                                        
                                                     $a=  explode(",", $row['material_id']);
                                                     $b="id= ". implode(" or id= ", $a);
                                                     
                                                             }

                                              $sql->selectall("material where $b");
                      while ($row=$sql->res->fetch_assoc()) {
                       echo '<option value="'.$row['id'].'">'.$row['name'].
                       '</option>';
                      
                    }
                      ?>
          </select>
          </div>
        </div>
        <br>
