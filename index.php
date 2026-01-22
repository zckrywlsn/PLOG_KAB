<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="plogstyle.css">
  <title>PLOG V2</title>
</head>
<body style="background-color:#F5F5F5;">
    <div class="container-showcase">
      
       <?php
        include 'navbar.php';
        include 'offcanvas_linklist.php';
        include 'raid_capacity.php';
        include 'plog_functions.php';
       
      if (!isset ($_GET["page"])){
          echo '<div class="container-fluid"> <div class="row">';
            include 'status_block.php';
            include 'pass_block.php';
          echo '</div> </div>';
      }else{
       include $_GET["page"] . "content.inc";
      }
      include 'modals.php'
      ?> 
  
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



</body>
</html>