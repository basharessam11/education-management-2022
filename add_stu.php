<?php
                                           $name=$_SESSION['login'];
                                               $sql->selectall("user where user_name ='$name' ");
                                                while ($row=$sql->res->fetch_assoc()) {
                                              $id=$row['id'];
                                              $pr=$row['pr'];
                                                             }
                                                            
                                                 
                                                     
                                                            
?>


  <div class="container-xxl flex-grow-1 container-p-y">
<div class="card mb-4">
      <h5 class="card-header">اضافة تقارير :</h5>
      <hr>
   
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
 
 <form action="inc/fun/insert_stu.php" method="post">
      
          <div class="form-group">


        <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">عدد الطلاب الكلي :</label><br>
          <div class="col-md-12">
          <input  type="text" name="countall"  required="" class="to form-control" id="exampleFormControlInput1"   placeholder="عدد الطلاب الكلي">         
          </div>
        </div>
        <br>

        <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">عدد الحضور :</label><br>
          <div class="col-md-12">
          <input  type="text" name="count_a" required="" class="c1 form-control" id="exampleFormControlInput1"   placeholder="عدد الحضور">         
          </div>
        </div>
        <br>
                <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">نسبة الحضور :</label><br>
          <div class="col-md-12">
          <input  type="text" name="avg_a" required="" class="av1 form-control" id="exampleFormControlInput1"   placeholder="نسبة الحضور">         
          </div>
        </div>
        <br>

                <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">عدد الغياب :</label><br>
          <div class="col-md-12">
          <input  type="text" name="count_b" required="" class="c2 form-control" id="exampleFormControlInput1"   placeholder="عدد الغياب">         
          </div>
        </div>
        <br>
                <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">نسبة الغياب :</label><br>
          <div class="col-md-12">
          <input  type="text" name="avg_b" required="" class="av2 form-control" id="exampleFormControlInput1"   placeholder="نسبة الغياب">         
          </div>
        </div>
        <br>
        <div class="mb-12 row">
          <label  class="col-md-4 col-form-label">عدد الطلاب الذين ليس لديهم اختبار :</label><br>
          <div class="col-md-12">
          <input  type="text" class="bec form-control" required="" name="count_q" id="exampleFormControlInput1"   placeholder="عدد الطلاب الذين ليس لديهم اختبار">         
          </div>
        </div>
        <br>
        <hr>

        <label  class="col-md-12 col-form-label">اسماء الطلاب الغائبين :</label><br>

 <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">اسم الطالب :</label><br>
          <div class="col-md-12">
          <input  type="text" class="name form-control"  id="exampleFormControlInput1"   placeholder="اسم الطالب">         
          </div>
        </div>
        <br>
 <div class="mb-12 row">
          <label  class="col-md-2 col-form-label">سبب الغياب :</label><br>
          <div class="col-md-12">
          <input  type="text" class="bbb form-control"  id="exampleFormControlInput1"   placeholder="سبب الغياب">         
          </div>
        </div>
        <br>
<div class="mb-12 row">
          <label  class="col-md-2 col-form-label">الاجراء المتخذ :</label><br>
          <div class="col-md-12">
          <input  type="text" class="set form-control"  id="exampleFormControlInput1"   placeholder="الاجراء المتخذ">         
          </div>
        </div>
        <br>
      <div class="mb-4 row">
          
          <div class="col-md-4">
          <input  type="button" onclick="add()" class="btn-success form-control" id="exampleFormControlInput1"  value="اضافة الطالب">         
          </div>
        </div>
        <br>
              <div class="mb-12 row">
          
          <div class="col-md-12 no" style="display: none;">
          <table class="table" >
            <thead>
              <th><center>اسم الطالب</center></th>
              <th><center>سبب الغياب</center></th>
              <th><center>الاجراء المتخذ</center></th>
            </thead>
            <tbody>

              
            </tbody>
          </table>
          </div>
        </div>
<br>



<hr>
         <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    ملف سير الاختبارات :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 160px ;" name="a" type="checkbox" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>


         <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    جدول الاختبارات :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 140px;" type="checkbox" name="b" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>



                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    اللجنة الخاصة بالاختبارات حضوريا :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 245px ;" type="checkbox" name="c" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>

                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    اللجنة الخاصة بالاختبارات عن بعد :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 243px ;" type="checkbox" name="d" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>
                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
   تهيئة قاعة الاختبار وفق الاجراءات :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 240px ;" type="checkbox" name="e" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>
                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
   توزيع الطلاب على القاعات وفق الاجراءات :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 296px ;" type="checkbox" name="f" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>
                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    دخول الطلاب في الوقت المحدد :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 237px ;" type="checkbox" name="g" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>
                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    توزيع الملاحظين على اللجان :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 212px ;" type="checkbox" name="h" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>
                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
   تشكيل لجان التصحيح والرصد والمراجعة :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 277px ;" type="checkbox" name="i" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>         <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    الالتزام بالوقت وفق جدول الاختبارات :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 253px ;" type="checkbox" name="j" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>

                 <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    الاشراف على الاختبار قبل الوقت وبعده :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 266px ;" type="checkbox" name="k" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>

                         <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    تنظيم اللجان وفق الدليلين التنظيمي والاجرائي :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 311px ;" type="checkbox" name="l" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>

                         <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    توعية الطلاب بالمحافظة على الكتب الدراسية :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 308px ;" type="checkbox" name="m" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>

                         <div class="mb-12 row">
          
          <div class="col-md-12">
            <div style="float: right;" class="form-group">
              <label class="form-check-label" for="flexCheckDefault">
    الاحتفاظ بنماذج اجابات الطلاب على ملفات pdf :
  </label>
            </div>
            <center><div style="" class="form-group">
              <input class="form-check-input" value="1"  style="margin: 0 0 0 318px ;" type="checkbox" name="n" id="flexCheckDefault">
            </div></center>   
          </div>
        </div>
        <hr>
        <br>

        <input type="hidden" value="<?= $id?>" name="user">
      <input type="hidden" name="name" class="ddd">
      <button class=" form-control btn btn-success"  type="submit" >حفظ</button>
         </form>
      </div>
    </div>
    </div>
 <script>


  $(".c1").keyup(function() {
       var to= $(".to").val();
   var c1= $(".c1").val();
   var c2= to -c1;
   $(".c2").val(c2)
   var x= c1*100/to;

   var z= c2*100/to;

    $(".av1").val(x+"%")
    $(".av2").val(z+"%")
  });

  


  var array =[];
  function add(){

        
   var name= $(".name").val();
   var bec= $(".bbb").val();
   var set= $(".set").val();

$(".no").show()

   $("tbody").append('<tr><td><center>'+name+'</center></td><td><center>'+bec+'</center></td><td><center>'+set+'</center><td></tr>')
   var z=name +"*"+bec+"*"+set+"/";



   array.push(z)
     $(".ddd").val(array)
     $(".name").val("");
     $(".bbb").val("");
     $(".set").val("");
  }
</script>
