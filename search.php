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
    <div class="searchResults my-4" style="min-height:90vh; text-align:center">
        <h1>Search Results for<em>"<?php echo $_GET['search'];  ?> "</em></h1>
        
        <?php
            $noresult=true;
            $query= $_GET['search'];
            //ALTER TABLE threads ADD FULLTEXT(`ttitle`,`tdescription`);
            $sql="SELECT * FROM `threads` WHERE MATCH(ttitle,tdescription) against ('$query')";
            $result=mysqli_query($conn,$sql);
            while($row=mysqli_fetch_assoc($result)){
                $noresult=false;
                $title=$row['ttitle'];
                $tdes=$row['tdescription'];
                $tid=$row['tid'];
                $url="thread.php?tid=".$tid;
                
                //display results
                echo '
                    <div class="result my-3">
                        <h1><a href="'.$url.'" class="text-dark">'.$title.'</a></h1>
                        <p>'.$tdes.'</p>
                    </div>
                ';
            }
            if($noresult){
                echo'
                    <div class="container my-4">
                        <p class="display-4">No Result found</p>
                        <p class="lead">Suggestion does not matched.Make sure you entered is correct.</p>
                    </div>
                ';
            }
        ?>
        <!--Search results-->
        
    </div>

     <?php 
      include 'partial/footer.php';
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>