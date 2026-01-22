<div class="container">
    <div class="row justify-content-between gap-3">
      <?php 
      ## builds the chart containers based on what is in raid_capacity.dat
        $lines = file('dat_files/raid_capacity.dat');
        $count = 0;
        foreach($lines as $line) {
            $count += 1;
            $raid = explode(",",$line);
            echo '
              <div class="col-1">
               <div class="p-2 border bg-light">
                <div class="chart-container">
                <canvas id="'.$raid[0].'"></canvas>
                </div>
                <p class="text-center">'.$raid[0].'</p>
                </div>
              </div>';
        }
      ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"> </script>

<script>
//collects php varaible $lines to build the chart function 
  var passedArray = <?php echo json_encode($lines); ?>;
  
  for(var i = 0; i < passedArray.length; i++){ 
    let myArray = passedArray[i].split(",");
    let volume = myArray[0];
    let free = myArray[1];
    let used = myArray[2];
    
  new Chart(volume, {
    type: 'doughnut',
    data: {
      datasets: [{
        data: [used,free],
        borderWidth: 1
      }]
    },
  });
    
  }

</script>