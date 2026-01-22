<?php 

function readCsaDat() {
  ## builds the list items for csa drop downs
 
    $lines = file('dat_files/csa_user.dat');
    $count = 0;
    foreach($lines as $line) {
        $count += 1;
        $raid = explode(",",$line);
        echo '
          <option>'. $raid[0] .'</option>';
    }
}

function readLastUpdated() {
  ## builds the list items for csa drop downs
 
    $lines = file('dat_files/lastupdated.dat');
    $count = 0;
    foreach($lines as $line) {
        $count += 1;
        $raid = explode(",",$line);
        echo '<li class="list-group-item">'.$raid[0].'</li>';
    }
}

function readRaidDat() {
  ## builds the list items for csa drop downs
    $lines = 0;
    $line = 0;
    $lines = file('dat_files/raid.dat');
    $count = 0;
    foreach($lines as $line) {
        $count += 1;
        $raid = explode(",",$line);
        echo '
          <option>'. $raid[0] .'</option>';
    }
}

function getLineWithString($fileName, $str) {
  $lines = file($fileName);
  foreach ($lines as $lineNumber => $line) {
      if (strpos($line, $str) !== false) {
          return $line;
      }
  }
  return -1;
}

?>