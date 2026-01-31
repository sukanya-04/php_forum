<?php
session_start();
include 'dbconnect.php';

echo '
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">iDiscuss</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Top Categories
      
          </a>
          <ul class="dropdown-menu">';

            $sql="SELECT * FROM idiscuss LIMIT 3";
            $result=mysqli_query($conn,$sql);
            while($row=mysqli_fetch_assoc($result)){
              $cid=$row['cid'];
            echo '<li><a class="dropdown-item" href="threadlist.php?cid='.$cid.'">'.$row['cname'].'</a></li> ';

            }
          echo '
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link active "aria-current="page" href="contact.php">contact</a>
        </li>
      </ul>';
      if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']=="true"){
        echo '
          <form class="d-flex" role="search" action="search.php" method="get">
        <input class="form-control me-2" type="search" placeholder="Search" name="search" aria-label="Search"/>
        <button class="btn btn-success" type="submit">Search</button>
        <p class="text-light my-0 mx-2"> Welcome '.$_SESSION['useremail'].' </p>
        <a href="partial/logout.php" class="btn btn-outline-success ml-2">Logout</a>

      </form>
        ';
      }else{

        echo '
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-success" type="submit">Search</button>
      </form>
      <div class="ms-3">
        <button class="btn btn-outline-success ml-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
        <button class="btn btn-outline-success ms-2" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</button>
      </div> ';
      }
      echo '
    </div>
  </div>
</nav> ';

 include 'partial/loginModal.php';
 include 'partial/signupModal.php';

 if(isset($_GET['signupsuccess']) && $_GET['signupsuccess']=="true"){
    echo '
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>Success!</strong> Now you can login.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div> '; 
  }
?>