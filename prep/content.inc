<!-- Content for Prep notification widget on passon -->
<!-- Page Load Modal -->
<div class="modal fade" id="postSuccessModal" tabindex="-1" aria-labelledby="exampleModalLabel" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Prep Notification Success</h5>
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
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
         
         //check for a raid status notification creation or edit. 
         $Name = $editId = $rcv = $userp = $fileP = $mmlP ="";
         
         $editId = ($_POST["editId"]);
         $Name = ($_POST["Name"]);
         $rcv = ($_POST["rcv"]);
         $userP = ($_POST["userP"]);
         $fileP = ($_POST["fileP"]);
         $mmlP = ($_POST["mmlP"]);
         $deleteId = ($_POST["deleteId"]);
         $raid = ($_POST["raid"]);
         
         //check for a new raid noticication condition - no edit no comment no delete
         if ((empty($_POST["editId"])) && (empty($_POST["deleteId"]))) {
          $sql = "INSERT INTO prep ( csa_name,rcv_stat,userP_stat,fileP_stat,mmlp_stat,raid ) 
          VALUES ( '$Name','$rcv','$userP','$fileP','$mmlP','$raid');";
          $message = "New Prep Notice took place";
          
         } 
         //check for a Edit condition
         elseif ((!empty($_POST["editId"])) && (empty($_POST["deleteId"]))) {
           echo "edit conditions are met";
          $sql = "UPDATE prep 
          SET 
          csa_name = '$Name',
          rcv_stat = '$rcv',
          userP_stat = '$userP',
          fileP_stat = '$fileP',
          mmlp_stat = '$mmlP'
          WHERE 
          ( id = '$editId');";
          $message = "Edit of prep notice took place";
         }
         
         //check for Delete Post condition
         elseif ((!empty($_POST["deleteId"])) && (empty($_POST["editId"]))) {
          echo "delete prep notice conditions are met";
          $sql = "DELETE FROM prep WHERE id ='$deleteId';";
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
