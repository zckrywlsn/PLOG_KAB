<div class="col-md-6 col-md-offset-3">
    <div class="alert alert-success" role="alert">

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

// define variables and set to empty values
$nameErr = $ClassiErr = $inputTypeErr = $PassOnErr = "";
$Name = $Class = $inputType = $PassOn = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
  if (empty($_POST["Name"])) {
    $nameErr = "Name is required";
  } else {
    $Name = ($_POST["Name"]);
  }

  if (empty($_POST["Class"])) {
    $ClassiErr = "Class is required";
  } else {
    $Class = ($_POST["Class"]);
  }

  if (empty($_POST["inputType"])) {
    $inputTypeErr = "Type is required";
  } else {
    $inputType = ($_POST["inputType"]);
  }
 
  if (empty($_POST["PassOn"])) {
    $PassOnErr = "Passon please";
  } else {
    $PassOn = mysqli_real_escape_string($conn, $_POST["PassOn"]); //accounts for special characters
  }
  
}

if ((empty($nameErr)) && (empty($ClassiErr)) && (empty($inputTypeErr)) && (empty($PassOnErr))) {
  $sql = "INSERT INTO posts ( csa_name,classification,entry,post_type ) 
  VALUES ( '$Name','$Class','$PassOn','$inputType' );";
  echo "this took place";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

} else {
  echo "there is missing info";
}

$conn->close(); //move to end!

?>

      <div>
        <p>Return to Work !</p>
        <a class="btn btn-default btn-lrg" href="index.php" role="button">Plog</a> 
      </div>
  </div>
  
  <div class="modal hide fade" id="myModal">
    <div class="modal-header">
        <a class="close" data-dismiss="modal">×</a>
        <h3>Modal header</h3>
    </div>
    <div class="modal-body">
        <p>One fine body…</p>
    </div>
    <div class="modal-footer">
        <a href="index.php" class="btn btn-primary">PLOG</a>
    </div>
</div>
  
  
</div>

<script type="text/javascript">
    $(window).on('load', function() {
        $('#myModal').modal('show');
    });
</script>
