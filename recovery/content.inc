<div class="container">
    <div class="row">
      <div>
        <h3>Recovery History</h3>
      </div>
             <div class="row">
               <div class="border bg-light">
                 <span class="badge bg-secondary">RAID PROC</span>
                <div class="chart-container">
                <canvas id="MMMChart"></canvas>
                </div>
                <p class="text-center"></p>
                </div>
              </div>
              <div class="row">
               <div class="border bg-light">
                 <span class="badge bg-secondary">DISCRETE PROC</span>
                <div class="chart-container">
                <canvas id="DDDChart"></canvas>
                </div>
                <p class="text-center"></p>
                </div>
              </div>
    </div>
</div>
<?php 
//grabs name of file and path seperately 
  $eventpath = (glob("recovery/S*",GLOB_BRACE));
  $eventnames = array_map('basename', glob("recovery/S*", GLOB_BRACE));
  
  //creates an array to pass javascript to build the chart
  foreach ($eventpath as $path) {
    $mdpsize = explode(",", getLineWithString($path,"MDP"));
    $mdparray[] = $mdpsize[1];
 
    $abcsize = explode(",", getLineWithString($path,"ABC"));
    $abcarray[] = $abcsize[1];
        
    $dvdsize = explode(",", getLineWithString($path,"DVD"));
    $dvdarray[] = $dvdsize[1];
        
    $xmppsize = explode(",", getLineWithString($path,"XMPP"));
    $xmpparray[] = $xmppsize[1];
        
    $mp3size = explode(",", getLineWithString($path,"MP3"));
    $mp3array[] = $mp3size[1];
}
   
   
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  var eventnames = <?php echo json_encode($eventnames); ?>;
  var mdpdata = <?php echo json_encode($mdparray); ?>;
  var abcdata = <?php echo json_encode($abcarray); ?>;
  var dvddata = <?php echo json_encode($dvdarray); ?>;
  var xmppdata = <?php echo json_encode($xmpparray); ?>;
  var mp3data = <?php echo json_encode($mp3array); ?>;
  
  const ctx1 = document.getElementById('MMMChart');
  const ctx2 = document.getElementById('DDDChart');
  const events = ['S001', 'S002', 'S003', 'S004', 'S005', 'S006', 'S007', 'S008', 'S009', 'S010', 'S011'];
  const dataMDP = ["12", "19", "3", "5", "2", "3","4","5","6","7","8"];

  new Chart(ctx1, {
    type: 'line',
    data: {
      labels: eventnames,
      datasets: [{
        label: 'MDP',
        data: mdpdata,
        borderWidth: 2,
        tension: 0.1
      },
      {
        label: 'ABC',
        data: abcdata,
        borderWidth: 2,
        tension: 0.1
      },
      {
        label: 'DVD',
        data: dvddata,
        borderWidth: 2,
        tension: 0.1
      },
      {
        label: 'XMPP',
        data: xmppdata,
        borderWidth: 2, 
        tension: 0.1
      },      
      {
        label: 'MP3',
        data: mp3data,
        borderWidth: 2,
        tension: 0.1
      }      
      ]
    },
    options: {
      aspectRatio: 4,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
    new Chart(ctx2, {
    type: 'line',
    data: {
      labels: eventnames,
      datasets: [{
        label: 'MDP',
        data: dataMDP,
        borderWidth: 1
      },
      {
        label: 'GDP',
        data: [10, 10,10,10],
        borderWidth: 1
      },
      {
        label: 'XMP',
        data: [10, 15, 5, 1, 2, 30,3,5,7,0,1],
        borderWidth: 1   
      }]
    },
    options: {
      aspectRatio: 4,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
  
</script>