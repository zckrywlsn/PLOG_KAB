
<div class="row">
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

  if (empty($_POST["inputid"])) {
    $inputidTypeErr = "Type is required";
  } else {
    $inputid = ($_POST["inputid"]);
  }
 
  if (empty($_POST["PassOn"])) {
    $PassOnErr = "Passon please";
  } else {
    $PassOn = mysqli_real_escape_string($conn, $_POST["PassOn"]); //accounts for special characters
    //$PassOn = nl2br($Pass_On); //accounts for new lines and break points
  }
  
}

if ((empty($nameErr)) && (empty($ClassiErr)) && (empty($inputTypeErr)) && (empty($PassOnErr))) {
  $sql = "INSERT INTO comments ( csa_name,entry,postid ) 
  VALUES ( '$Name','$PassOn','$inputid' );";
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
</div>