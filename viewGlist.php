<?php
session_start();

$allPlaylists = $_SESSION['allGPlaylists'];

$songlistArray = [];
$songNumber = 0;
$numGet = 0;
$pidCompare = 0;
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.2/css/all.min.css"
    />
    <link rel="stylesheet" href="css/style.css" />

    <title>Selected Google Playlist</title>
  </head>
  <body>


 <nav class="nav">
       <div class="container">
       <ul>
        <li><a href="index.php">Return Home</a></li>
        <?php
           if (isset($_SESSION['username'])) {
    
    
      echo '<li><a href="showdrive.php" >Show Google Songs</a></li>';
      echo '<li><a href="actions/displayPlaylist.php" >Back to Google Playlists</a></li>';

   } 
   ?>
      </ul>
  </div>
</nav>

    <br><br>


       <div class="content">
              <form id="viewForm" name="viewForm" action="actions/editSongList.php">
      <?php 
      
  
       echo '<div class="button-container2">';
       echo '<div class="form-box">';
       foreach ($allPlaylists as $playlist) {
   
       if (is_string($_GET['id'])){
            $numGet = (int)$_GET['id'];
       } else {
           $numGet = $_GET['id'];
       }
       if (is_string($playlist['id'])) {
         $pidCompare = (int)$playlist['id'];
       } else {
        $pidCompare = $playlist['id'];
       }
        if ($pidCompare === $numGet) {
   
          $songlistArray = json_decode($playlist['jsonPlaylist']);

          echo '<table class="table-small">';
          echo '<thead>';
          echo '<tr>';
  
          echo '<th>Playlist Name: '.$playlist['name'].'</th>';
          echo '<th>Description: '.$playlist['description'].'</th>';  
          echo '<th colspan="2">Created: '.substr($playlist['datecreated'],0,10).'</th>';
          echo '</tr>';
          echo '<tr>';
          echo '<th>Song Number</th>';
          // echo '<th>Delete?</th>';
          echo '<th>Dance Type</th>';
          echo '<th>Song Name</th>';
           echo '<th>Duration</th>';
          echo '</tr>';
          echo '</thead>';
          echo '<tbody>';
          foreach ($songlistArray as $song) {
           $songNumber++;
           $delCHK = "del".$songNumber;
           echo '<tr>';
          echo '<td>'.$songNumber.'</td>';
          //  echo '<td><input type="checkbox" name="'.$delCHK.'">';

           echo '<td>'.$song[0].'</td>';
           echo '<td>'.strstr($song[1],".",true).'</td>';
           $duration = 0;
           if (count($song) > 4) {
            $duration = $song[4];
           }
           echo '<td>'.$duration.'</td>';
           echo '</tr>';
          }
           echo '</tbody>';
          echo '</table>';
          // echo '<button id="submitEdit" name="submitEdit" type="submit">Submit Edits</button>';
        }
       }
      ?>
       </div>
           </div>
          </form>
    </div>
</div>

</body>
</html>