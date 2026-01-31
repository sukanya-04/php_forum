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
        $id=$_GET['tid'];
        //$noresult=true;
        $sql="SELECT * FROM threads WHERE tid= $id";

        $result=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
           // $noresult=false;
            $title=$row['ttitle'];
            $desc=$row['tdescription'];
            $userid=$row['tuser_id'];
            $sql1="SELECT * FROM users WHERE sno=$userid";
            $result1=mysqli_query($conn,$sql1);
            $row1=mysqli_fetch_assoc($result1);
            $postedBy=$row1['user_email'];
        }
        
    ?>
    <?php 
        $showAlert=false;
        $method=$_SERVER['REQUEST_METHOD'];
        if($method=='POST'){
            $comment=$_POST['comment'];
            $comment=str_replace("<","&lt;",$comment);
            $comment=str_replace(">","&gt;",$comment);
            $sno=$_POST['sno'];
            $sql="INSERT INTO `comment` ( `cmt_content`, `tid`, `cmt_by`, `cmt_time`) 
                VALUES ( '$comment', '$id', '$sno', current_timestamp())";
            $result=mysqli_query($conn,$sql);
            $showAlert=true;
            if($showAlert){
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>SuccessFul!</strong> Your comment is added.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';

            }
        }
    ?>
    <div class="container my-4">
        <div class="mt-4 p-5 bg-info text-white rounded">
            <h1 class="display-4"><?php echo $title ?></h1>
            <p class="lead"><?php echo $desc  ?></p>
            <hr class="my-4">
            <p>Read Before You Write: Always read existing threads before posting to avoid repeating questions or points that have.
                Stay On Topic: Each thread is dedicated to a specific subject, so it's important to keep discussions relevant and on-topic.
                Be Concise and Clear: Posts should be succinct and easy to understand, avoiding excessive length that may lose readers' attention</p>
            <p><b>Posted by: <?php echo $postedBy; ?> </b></p>
        </div>

    </div>
    <?php 
    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']=="true"){

        echo '
        
            <div class="container">
                <h1 class="my-4 text-center">post a comment</h1>

                <form action="' .$_SERVER['REQUEST_URI'].'" method="post" >
                
                    <div class="mb-3">
                        <label for="comment" class="form-label">Type Your Comment</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                        <input type="hidden" name="sno" value="'.$_SESSION["sno"].'">

                    </div>
                    <button type="submit" class="btn btn-success">Post Comment</button>
                </form>

            </div> ';
    }
    else{
        echo '
                <div class="container text-center">
                    <h1>Post a comment</h1>
                    <p class="lead">Your not logged in.Please logg in to post a comment.</p> 
                </div>
            ';
    }

    ?>
    <div class="container my-4">
        <h1 class="my-4 text-center">Discussion</h1>
        <?php  
        $id=$_GET['tid'];
        $noresult=true;
        $sql="SELECT * FROM comment WHERE tid= $id";
        $result=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $noresult=false;
            $id=$row['tid'];
            $content=$row['cmt_content'];
            $cmt_time=$row['cmt_time'];
            $cmt_by=$row['cmt_by'];
            $sql2="SELECT * FROM users WHERE sno = $cmt_by";
            $result2=mysqli_query($conn,$sql2);
            $row2=mysqli_fetch_assoc($result2);
            echo'
                <div class="container d-flex  " style="width:400px;">
                <img src="https://static.vecteezy.com/system/resources/previews/024/983/914/non_2x/simple-user-default-icon-free-png.png" width="34px" alt="" class="my-3">
                <div class="media-body">
                    <P class="font-weight-bold my-0">'.$row2['user_email'].' at '.$cmt_time.'</p>
                    <p>'.$content.'</p>
                </div>
        </div>
            ';
        } 
        if($noresult){
            echo '
                    <div class="container my-4 text-center">
                        <p class="display-4">No Comment found</p>
                        <p class="lead">You can comment.If you are willing to comment.</p>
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