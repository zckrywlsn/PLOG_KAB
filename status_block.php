
<div class="col-3">
  <h3 class="alert-heading"> Prep Status: </h3>
  <div class="alert alert-light" role="alert">
    <ol class="list-group list-group-flush">
    <?php readLastUpdated(); ?>
    </ol>
  </div>
  <h3 class="alert-heading"> Raid Status: </h3>
  <div class="alert alert-light" role="alert">
    
<form class="row" action="index.php?page=prep/" method="post">
  <div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="rcv" name="rcv">
    <label class="form-check-label" for="flexSwitchCheckDefault">Receving</label>
  </div>
  <div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="userP" name="userP">
    <label class="form-check-label" for="flexSwitchCheckDefault">User Prep</label>
  </div>
  <div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="fileP" name="fileP">
    <label class="form-check-label" for="flexSwitchCheckDefault">File Prep</label>
  </div>
  <div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="mmlP" name="mmlP">
    <label class="form-check-label" for="flexSwitchCheckDefault">MML</label>
  </div>

  <div>
    <label for="validationCustom04" class="form-label"></label>
    <select class="form-select" id="raid"  name="raid" required>
      <option selected disabled value="">Choose...RAID</option>
       <?php readRaidDat(); ?>
    </select>
    <div class="invalid-feedback">
      Please select a RAID.
    </div>
  </div>
  <div>
    <label for="validationCustom04" class="form-label"></label>
    <select class="form-select" id="Name" name="Name" required>
      <option selected disabled value="">Choose...CSA</option>
      <?php readCsaDat(); ?>
    </select>
    <div class="invalid-feedback">
      Please select a CSA.
    </div>
  </div>
  <div class="p-3"> 
  <button type="submit" class="btn btn-outline-secondary">Start New Notice</button>
  </div>
</form>
</div>

<?php
    $servername = "localhost";
    $username = "zckrywlsn";
    $password = "password";
    $DB = "csalog";
    $conn = new mysqli($servername, $username, $password, $DB);
    
    $stat_sql = "SELECT csa_name, rcv_stat, userP_stat, fileP_stat, mmlp_stat, stat_date, raid, id from prep WHERE stat_date > DATE_SUB(NOW(), INTERVAL 30 MINUTE) ORDER BY stat_date DESC;";
    
  //finds the post id ordered by the most recent post or comment. 
    $stat_result = $conn->query($stat_sql);
    
    if ($stat_result->num_rows > 0) {
        // output data of each row
        while($stat_row = $stat_result->fetch_assoc()) {
          if ( (empty($stat_row["rcv_stat"])) || (empty($stat_row["userP_stat"])) || (empty( $stat_row["fileP_stat"])) || (empty( $stat_row["mmlp_stat"]))) {
          echo '
          <div class="alert alert-secondary" role="alert">
            <div class="d-flex justify-content-between">
            <b>Raid # is: '.$stat_row["raid"].'</b>';
            
            if (!empty($stat_row["rcv_stat"])) {
            echo '
            <button class="btn btn-success btn-sm">R</button>
            ';
            }
            if (!empty($stat_row["userP_stat"])) {
            echo '
            <button class="btn btn-success btn-sm">U</button>
            ';
            }            
            
            if (!empty($stat_row["fileP_stat"])) {
            echo '
            <button class="btn btn-success btn-sm">F</button>
            ';
            }
            if (!empty($stat_row["mmlp_stat"])) {
            echo '
            <button class="btn btn-success btn-sm">M</button>
            ';
            }             
            echo'
            <div>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#status_modal" 
                    data-bs-raid="'.$stat_row["raid"].'" 
                    data-bs-getrcv="'.$stat_row["rcv_stat"].'"
                    data-bs-getuserP="'.$stat_row["userP_stat"].'"
                    data-bs-getfileP="'.$stat_row["fileP_stat"].'"
                    data-bs-getmmlP="'.$stat_row["mmlP_stat"].'"
                    data-bs-editId="'.$stat_row["id"].'">Update</button>
            </div>
            </div>
            Last updated by '.$stat_row["csa_name"].' @ '.$stat_row["stat_date"].'
          </div>
          ';
        }
        
          if ( (!empty($stat_row["rcv_stat"])) && (!empty($stat_row["userP_stat"])) && (!empty( $stat_row["fileP_stat"])) && (!empty( $stat_row["mmlp_stat"]))) {
            echo '<div class="alert alert-success" role="alert">
                    <b>Raid # '.$stat_row["raid"].'</b> Was last Preped: '.$stat_row["stat_date"].' by: '.$stat_row["csa_name"].'
                  </div>';
          }
      }
    }
?>

</div>

