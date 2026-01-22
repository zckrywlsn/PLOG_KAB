<!--
<button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
  Button with data-bs-target
</button>
-->

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Usefull Links</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div>
      These Links have been catagoized in to the following dropdowns
    </div>
    
    <div class="dropdown mt-3">
      <div class="d-grid gap-2">
        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
          GDPS
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <?php 
          ## builds the dropdoowns links based on what is in gdps_links.dat
            $lines = file('dat_files/gdps_links.dat');
            $count = 0;
            foreach($lines as $line) {
                $count += 1;
                $link = explode(",",$line);
                echo '<li><a class="dropdown-item" href="'.$link[0].'">'.$link[1].'</a></li>';
            }
          ?>
        </ul>
      </div>
    </div>
    
    <div class="dropdown mt-3">
      <div class="d-grid gap-2">
        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
          SACS
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <?php 
          ## builds the dropdoowns links based on what is in gdps_links.dat
            $lines = file('dat_files/sacs_links.dat');
            $count = 0;
            foreach($lines as $line) {
                $count += 1;
                $link = explode(",",$line);
                echo '<li><a class="dropdown-item" href="'.$link[0].'">'.$link[1].'</a></li>';
            }
          ?>
        </ul>
      </div>
    </div>
    
    <div class="dropdown mt-3">
      <div class="d-grid gap-2">
        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
          EXTERNAL
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <?php 
          ## builds the dropdoowns links based on what is in gdps_links.dat
            $lines = file('dat_files/external_links.dat');
            $count = 0;
            foreach($lines as $line) {
                $count += 1;
                $link = explode(",",$line);
                echo '<li><a class="dropdown-item" href="'.$link[0].'">'.$link[1].'</a></li>';
            }
          ?>
        </ul>
      </div>
    </div>
    
    <div class="dropdown mt-3">
      <div class="d-grid gap-2">
        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
          SYS1
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <?php 
          ## builds the dropdoowns links based on what is in gdps_links.dat
            $lines = file('dat_files/sys1_links.dat');
            $count = 0;
            foreach($lines as $line) {
                $count += 1;
                $link = explode(",",$line);
                echo '<li><a class="dropdown-item" href="'.$link[0].'">'.$link[1].'</a></li>';
            }
          ?>
        </ul>
      </div>
    </div>
    
    
    
  </div> <!-- offcanvas body -->
</div>




