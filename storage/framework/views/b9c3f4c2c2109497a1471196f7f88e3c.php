<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
<body>
      <script>
    function validateName() {
      let name = document.getElementById("name").value;
      let namePattern = /^[A-Za-z\s]+$/;

      if (!namePattern.test(name)) {
        document.getElementById("nameErr").innerHTML = "Name format is incorrect. Only letters and spaces allowed.";
        return false; 
      }
      else 
      {
      document.getElementById("nameErr").innerHTML = "";
      return true;
      }
    }

    function validateEmail()
    {
      let email=document.getElementById('email').value;
      let emailPattern=/^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,18}$/;

       if(!emailPattern.test(email))
       {  
           document.getElementById("emailErr").innerHTML="Email format is incorrect. Make sure it includes '@' and a domain.";
           return false ;
       }
       else 
       {
         document.getElementById('emailErr').innerHTML="";
         return true;
       }
    }
    function validNumber()
    {
      let number=document.getElementById('number').value;
      let numberPattern=/^01[0,1,2,5][0-9]{8}$/;
      if(!numberPattern.test(number))
    {
       document.getElementById('numberErr').innerHTML="Phone number should be 11 digits and start with 010, 011, 012, or 015.";
       return false;
    } 
    else{
      document.getElementById('numberErr').innerHTML="";
      return true;
    }
    
    }
  </script>
</body>
</html>

  <!-- book section --> 
  <section class="book_section layout_padding"> 
    <div class="container"> 
      <div class="heading_container"> 
        <h2>Book A Table</h2> 
      </div> 
      <div class="row"> 
        <div class="col-md-6"> 
          <div class="form_container"> 
            <form action="<?php echo e(route('book')); ?>" method="POST" onsubmit="return validateName()&& validNumber()&& validEmail()"> 
              <?php echo csrf_field(); ?>
              <div><input type="text" id="name" name="name" class="form-control" placeholder="Your Name" required/>
              <span style="color: red" id="nameErr"></span></div> 
              <div><input type="text" id="number" name="number" class="form-control" placeholder="Phone Number" required/>
              <span id="numberErr" style="color: red"></span></div> 
              <div><input type="email" id="emailErr" name="email" class="form-control" placeholder="Your Email" required />
              <span id="emailErr" style="color: red"></span></div> 
              <div> 
                <select name="num_person" class="form-control nice-select wide"  required> 
                  <option value="" disabled selected>How many persons?</option> 
                  <option value="2">2</option> 
                  <option value="3">3</option> 
                  <option value="4">4</option> 
                  <option value="5">5</option> 
                </select> 
              </div> 
              <div><input type="date" class="form-control" name="date_food" required></div> 
              <div class="btn_box"><button name="book">Book Now</button></div> 
            </form> 
          </div> 
        </div> 
        <div class="col-md-6"> 
          <div class="map_container "> 
            <div id="googleMap"></div> 
          </div> 
        </div> 
      </div> 
    </div> 
  </section> 
  <!-- end book section --> <?php /**PATH D:\xampp2\htdocs\fayoum\resources\views/masterBook.blade.php ENDPATH**/ ?>