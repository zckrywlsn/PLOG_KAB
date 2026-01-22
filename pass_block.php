  <div class="col-9">
      <div>
        <h3>Pass On:</h3>
      </div>
  <?php

    if (!isset ($_POST["search"])){
      $query = mysqli_real_escape_string($conn, $_POST["search"]);
    }else{
      $query = mysqli_real_escape_string($conn, $_POST["search"]);
      echo '
      <div class="alert alert-success" role="alert">
        Searching for : ' . $query . '
      </div>
      ';
    }
    
    $sql = "SELECT DISTINCT id FROM (SELECT reg_date,id,entry from posts UNION SELECT com_date,post_id,comment from comments ORDER BY reg_date DESC) sub WHERE entry LIKE '%".$query."%' ;";
    
  //finds the post id ordered by the most recent post or comment. 
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
          
          $post_sql = "SELECT reg_date, id, csa_name, classification, entry, post_type  FROM posts WHERE id LIKE '%". $row["id"]. "%';";
          $post_result = $conn->query($post_sql);
          $post_row = $post_result->fetch_assoc();
          
          $entry = nl2br($post_row["entry"]);
          $noquotesEntry = str_replace('"', "", $entry);
          $lessquotesEntry = str_replace('<-', "", $noquotesEntry); // i need to remember to make this a fucntion
          echo '
            <div class="card w-100">
              <div class="card-body">
                <h5 class="card-title">'.$post_row["post_type"].' <span class="badge bg-secondary"></span></h5>
                <div class="d-flex mb-2 text-muted justify-content-between">
                <div><b>'.$post_row["csa_name"].'</b></div>
                <div>'.$post_row["reg_date"].'</div>
                </div>
                <p class="card-text">'.str_ireplace($query, '<b style="background:yellow">'.$query."</b>", $entry ).'</p>
                <div class="btn-group-sm" role="group" aria-label="Basic outlined example">
                  <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit_modal" data-bs-getId="'.$row["id"].'" data-bs-getText="'.strip_tags($lessquotesEntry).'" data-bs-getTitle="'.$post_row["post_type"].'">Edit</button>
                  <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#comment_modal" data-bs-getId="'.$row["id"].'" data-bs-getTitle="'.$post_row["post_type"].'">Comment</button>
                  <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#delete_modal" data-bs-getId="'.$row["id"].'" data-bs-getTitle="'.$post_row["post_type"].'">DELETE</button>
                </div>';
                $commId = $row["id"];
                $com_sql = "SELECT com_date, com_id, com_csa, comment  FROM comments WHERE post_id LIKE '%". $commId ."%'";
                $com_result = $conn->query($com_sql);
                
              if ($com_result->num_rows > 0) {
                while($com_row = $com_result->fetch_assoc()) {
                   $comment = nl2br($com_row["comment"]);
                   $noquotesCom = str_replace('"', "", $comment);
                   $lessquotesCom = str_replace('<-', "", $noquotesCom);
                echo '
                 <div class="card-body">
                    <blockquote class="blockquote mb-0">
                      <p class="card-text">'.str_ireplace($query, '<b style="background:yellow">'.$query."</b>", $comment ).'</p>
                      <footer class="blockquote-footer">'.$com_row["com_csa"].' <cite title="Source Title"> ... '.$com_row["com_date"].'</cite></footer>
                    </blockquote>
                    <div class="btn-group-sm" role="group" aria-label="Basic outlined example">
                      <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit_comment_modal" data-bs-getId="'.$com_row["com_id"].'" data-bs-getText="'.strip_tags($lessquotesCom).'" data-bs-getTitle="'.$post_row["post_type"].'">Edit</button>
                    </div>
                  </div>';
                }
              }
                echo'
              </div>
            </div>
            '; 
        }
        
    } else {
        echo "0 results";
    }

    $conn->close(); //move to end!
  ?>
  </div>
 
 
