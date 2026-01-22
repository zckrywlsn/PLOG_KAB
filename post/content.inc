
<!-- Post Content.inc with Page Load Modal -->
<div class="modal fade" id="postSuccessModal" tabindex="-1" aria-labelledby="exampleModalLabel" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Mysql Entry Success</h5>
      </div>
      <div class="modal-body">
        <?php
        //quick mysql connection
        $servername = "localhost";
        $username = "zckrywlsn";
        $password = "password";
        $DB = "csalog";
        
        try {
           $conn = new mysqli($servername, $username, $password, $DB);
        } catch (Exception $e) {
           echo '
            <div class="container">
              <div class="alert alert-danger" role="alert">
                NO MYSQL CONNECTION!!!! —check it out!
              </div>
            </div>
           ';
        }
        
        $Name = $Class = $title = $editId = $commentId = $deleteId = $passOn = $commenteditId = ""; 
        
        $Name = ($_POST["Name"]);
        $Class = ($_POST["Class"]);
        $title = ($_POST["inputType"]);
        $editId = ($_POST["editId"]);
        $commentId = ($_POST["commentId"]);
        $deleteId = ($_POST["deleteId"]);
        $commenteditId = ($_POST["commenteditId"]);
        $PassOn = mysqli_real_escape_string($conn, $_POST["PassOn"]);
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
         
         //check for a Post condition - no edit no comment no delete
         if ((empty($_POST["editId"])) && (empty($_POST["commentId"])) && (empty($_POST["commenteditId"])) && (empty($_POST["deleteId"]))) {
          $sql = "INSERT INTO posts ( csa_name,classification,entry,post_type ) 
          VALUES ( '$Name','$Class','$PassOn','$title' );";
          $message = "Post took place";
          
         } 
         //check for a Comment condition
         elseif ((!empty($_POST["commentId"])) && (empty($_POST["editId"])) && (empty($_POST["commenteditId"])) && (empty($_POST["deleteId"]))) {
           echo "comment conditions are met";
          $sql = "INSERT INTO comments ( com_csa,comment,post_id ) 
          VALUES ( '$Name','$PassOn','$commentId');";
          $message = "Comment took place";
         
         }
         //check for a Edit condition
         elseif ((!empty($_POST["editId"])) && (empty($_POST["commentId"])) && (empty($_POST["commenteditId"])) && (empty($_POST["deleteId"]))) {
           echo "edit conditions are met";
          $sql = "UPDATE posts 
          SET 
          csa_name = '$Name',
          classification = '$Class',
          entry = '$PassOn',
          post_type = '$title'
          WHERE 
          ( id = '$editId');";
          $message = "Edit took place";
         
         }
         //check for a Comment Edit condition
         elseif ((!empty($_POST["commenteditId"])) && (empty($_POST["editId"])) && (empty($_POST["commentId"])) && (empty($_POST["deleteId"]))) {
           echo "comment edit conditions are met";
          $sql = "UPDATE comments 
          SET 
          com_csa = '$Name',
          comment = '$PassOn'
          WHERE 
          ( com_id = '$commenteditId');";
          $message = "Comment Edit took place";
         
         }
         //check for Delete Post condition
         elseif ((!empty($_POST["deleteId"])) && (empty($_POST["commentId"])) && (empty($_POST["commenteditId"])) && (empty($_POST["editId"]))) {
          echo "delete post conditions are met";
          $sql = "DELETE FROM posts WHERE id ='$deleteId';";
          $comsql = "DELETE FROM comments WHERE post_id ='$deleteId';";
          $conn->query($comsql);
          $message = "Post Deleted";
         }
        
        }
        
       if ($conn->query($sql) === TRUE) {
            echo "<p> ". $message ."</p>";
            echo "<p> Record updated successfully:  " . $editId . $commentId . $deleteId . "</p>";
            
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
      
        ?>
      </div>
      <div class="modal-footer">
        
        <a class="btn btn-success" href="index.php" role="button">PLOG</a>
      </div>
    </div>
  </div>
</div>

<script>
    window.onload = () => {
      const myModal = new bootstrap.Modal('#postSuccessModal');
      myModal.show();
    }
</script>
