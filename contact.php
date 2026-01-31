<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss coding forums</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?php 
      include 'partial/header.php';
      include 'partial/dbconnect.php';

    ?>
  <?php
    
  ?>
    

  <?php
    

    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']=="true"){

    $user_id=$_SESSION['sno'];
    //echo $_SERVER["REQUEST_METHOD"];
    if($_SERVER['REQUEST_METHOD']=='POST'){
      $fname=$_POST['fname'];
      $lname=$_POST['lname'];
      $address=$_POST['address'];
      $sql="INSERT INTO `contact` (`fname`, `lname`, `address`, `user_id`, `time`) 
      VALUES ('$fname', '$lname', '$address', '$user_id', current_timestamp())";
      $result=mysqli_query($conn,$sql);
      if($result){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>SuccessFul!</strong> Your details have been submitted.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
      }
    }
  echo '
    <div class="container my-3" style="min-height: 83vh; width: 700px;">
      <h2 class="text-center my-4">Contact Us</h2>
      <form class="row g-3" action="'.$_SERVER['REQUEST_URI'].'" method="post" >
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label" >First Name</label>
    <input type="text" class="form-control" id="fname" name="fname" required>
  </div>
  <div class="col-md-6">
    <label for="inputPassword4" class="form-label" >Last Name</label>
    <input type="text" class="form-control" id="lname" name="lname" required>
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label" >Address</label>
    <input type="text" class="form-control" id="address" name="address" placeholder="1234 Main St" required>
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label" name="address2">Address 2</label>
    <input type="text" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor">
  </div>
  <div class="col-md-6">
    <label for="inputCity" class="form-label" name="city" >City</label>
    <input type="text" class="form-control" id="inputCity">
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">State</label>
    <select id="inputState" class="form-select">
      <option selected>Karnataka</option>
      <option>Maharashtra</option>
      <option>Tamil Nadu</option>
    </select>
  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label">Zip</label>
    <input type="text" class="form-control" id="inputZip">
  </div>
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck">
        Check me out
      </label>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary" id="submitBtn" onclick="subFunction();">Submit</button>
  </div>
</form> ';
    }
    else{
      echo '
          <div class="container text-center my-5" style="min-height: 83vh;">
              <h1>Contact Us</h1>
              <p class="lead">Your not logged in.Please logg in to contact us.</p> 
          </div> ';
    }
?>

      
    </div>
     <?php 
      include 'partial/footer.php';
      ?>
      <script>
        let submitBtn = document.getElementById("submitBtn");
        let fname = document.getElementById("fname");
        let lname = document.getElementById("lname");
        let address = document.getElementById("address");

        function subFunction(){
          if(fname.value=='' || lname.value=='' || address.value==''){
            alert("Please fill all the details");
            submitBtn.preventDefault();
          }
        }
      </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>