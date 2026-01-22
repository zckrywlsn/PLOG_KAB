<?php

//quick mysql connection
$servername = "localhost";
$username = "zckrywlsn";
$password = "password";
$DB = "csalog";
  
  // Check connection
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

?>