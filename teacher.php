

  <div class="container-xxl flex-grow-1 container-p-y">
<div class="card mb-4">
      <h5 class="card-header">اضافة تقديرات :</h5>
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