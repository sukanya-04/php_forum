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
        $cid=$_GET['cid'];
        $sql="SELECT * FROM idiscuss WHERE cid= $cid";
        $result=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $cname=$row['cname'];
            $cdes=$row['cdescription'];

        }
    ?>
    <?php 
        $showAlert=false;
        $method=$_SERVER['REQUEST_METHOD'];
        if($method=='POST'){
            $ttitle=$_POST['title'];
            $tdesc=$_POST['desc'];
            $sno=$_POST['sno'];
            $sql="INSERT INTO `threads` ( `ttitle`, `tdescription`, `tcat_id`, `tuser_id`, `time`) 
            VALUES ( '$ttitle', '$tdesc', '$cid', '$sno', current_timestamp())";
            $result=mysqli_query($conn,$sql);
            $showAlert=true;
            if($showAlert){
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>SuccessFul!</strong> Your Thread has been added.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';

            }
        }
    ?>
    <div class="container my-4">
        <div class="mt-4 p-5 bg-secondary text-white rounded" >
            <h1 class="display-4">Welcome <?php echo $cname ?> forum</h1>
            <p class="lead"><?php echo $cdes  ?></p>
            <hr class="my-4">
            <p>Read Before You Write: Always read existing threads before posting to avoid repeating questions or points that have.
                Stay On Topic: Each thread is dedicated to a specific subject, so it's important to keep discussions relevant and on-topic.
                Be Concise and Clear: Posts should be succinct and easy to understand, avoiding excessive length that may lose readers' attention</p>
            <a class="btn btn-success btn-lg" href="" role="button">Learn more</a>
        </div>

    </div>

    <?php
        if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']=="true"){

        
        echo '
            <div class="container">
                <h1 class="my-4 text-center">Start discussion</h1>

                <form action=" '.$_SERVER["REQUEST_URI"].'" method="post" >
                    <div class="mb-3">
                        <label for="title" class="form-label">Problem Title</label>
                        <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">keep it short</div>
                    </div>
                    <div class="mb-3">
                        <label for="desc" class="form-label">Ellaborate your concern</label>
                        <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
                        <input type="hidden" name="sno" value="'.$_SESSION['sno'].'">
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>

            </div> ';
        }
        else{
            echo '
                <div class="container text-center">
                    <h1>Start a Discussion</h1>
                    <p class="lead">Your not logged in.Please logg in to start a discussion.</p> 
                </div>
            ';
        }
        ?>
    <div class="container my-4">
        <h1 class="my-4 text-center">Browse Question</h1>
        <?php 
        $cid=$_GET['cid'];
        $noresult=true;
        $sql="SELECT * FROM threads WHERE tcat_id= $cid";
        $result=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $noresult=false;
            $title=$row['ttitle'];
            $desc=$row['tdescription'];
            $id=$row['tid'];
            $time=$row['time'];
            $tuser_id=$row['tuser_id'];
            $sql2="SELECT * FROM users where sno=$tuser_id";
            $result2=mysqli_query($conn,$sql2);
            $row2=mysqli_fetch_assoc($result2);
            echo'
                <div class="container d-flex" style="width:300px;">
                <img src="https://static.vecteezy.com/system/resources/previews/024/983/914/non_2x/simple-user-default-icon-free-png.png" width="34px" alt="" class="my-3 md-3">
                <div class="container">'.
                    
                   ' <h5 class="mt-0 "><a class="text-dark" href="thread.php?tid='.$id.'">'.$title.'</a></h5>
                    <p>'.$desc.'</p>
                </div>
        </div>
            '.'<P class=" my-1" style="text-align:right; font-weight:bold;">Asked by:'.$row2['user_email'].' at '.$time.'</p>';
        }
        if($noresult==true){
            echo '
                <div class="text-center bg-secondary  text-white rounded py-5">
                <h1 class="display-5">NO Threads Found</h1>
                <p class="text-center"><b>Be the first person to ask question</b></p>
                </div>
                ';
        }
    ?>
       
       
    </div>

   <?php 
      include 'partial/footer.php';
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>