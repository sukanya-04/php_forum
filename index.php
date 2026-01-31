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
  <!--slider starts here-->
    <div id="carouselExampleIndicators" class="carousel slide">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://www.sourcesplash.com/i/71db7d02c181" height="600" width="500" class="d-block w-100 "  alt="...">
      </div>
      <div class="carousel-item">
        <img src="https://www.sourcesplash.com/i/a56f782e545c" height="600" class="d-block w-100 " alt="...">
      </div>
      <div class="carousel-item">
        <img src="https://www.sourcesplash.com/i/4a73d3e4b513" height="600" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
</div>

<!--Categories-->
    <div class="container my-3">
      <h2 class="text-center">iDiscuss - Categories</h2>
      <div class="row">
        <?php
          //fetching rows
          $sql="SELECT * FROM idiscuss";
          $result=mysqli_query($conn,$sql);
          while($row = mysqli_fetch_assoc($result)){
            $cat=$row['cname'];
            $desc=$row['cdescription'];
            $cid=$row['cid'];
            echo'
              <div class="col-md-4 my-2">
                <div class="card " style="width: 18rem;">
                  <img src="https://api.sourcesplash.com/i/random?w=200'.$cid.'&h=200'.$cid.'" class="card-img-top" alt="...">
                  <div class="card-body ">
                    <h5 class="card-title"><a href="threadlist.php?cid=' . $cid .'">' . $cat .'</a></h5>
                    <p class="card-text">'.substr($desc,0,90).'...</p>
                    <a href="threadlist.php?cid=' . $cid .'" class="btn btn-primary">View Threads</a>
                  </div>
                </div>
              </div>
            ';

          }

          ?>

      </div>
    </div>
     <?php 
      include 'partial/footer.php';
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>