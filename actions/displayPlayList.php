<?php 
session_start();
require_once '../vendor/autoload.php';
require_once '../config/Database.php';
require_once '../models/User.php';
require_once '../models/Playlist.php';

require_once '../models/Google.php';
use Google\Client;
use Google\Service\Drive;

use function PHPSTORM_META\type;

$database = new Database();
$db = $database->connect();
$google = new Google($db);

$google->id = 2;
$google->read_single();

$client = new Google_Client();
$durationSeconds = 0;
$client->setApplicationName('SBDCROBODJ');
$client->setScopes(['https://www.googleapis.com/auth/drive']);
// $client->addScope(drive::DRIVE);
$client->setAuthConfig($google->servicekey); // <--- Using the database-sourced array here

$driveService = new Drive($client);
$_SESSION['displayplaylisturl'] = $_SERVER['REQUEST_URI']; 

$playlistArray = [];
 $songNum = 1;
$randomArray = [];
$randomArray = json_decode($_SESSION['current_GooglePlaylist']) ;

function getSongDuration(array &$song, Drive $driveService) {

$fileId = $song[2];
// 1. Download the MP3 stream from Google Drive
$response = $driveService->files->get($fileId, [
    'alt' => 'media'
]);

// 2. Write contents to a temporary file
$tempFile = tempnam(sys_get_temp_dir(), 'gdrive_mp3_');
file_put_contents($tempFile, $response->getBody()->getContents());

// 3. Analyze the file with getID3
$getID3 = new \getID3();
$fileInfo = $getID3->analyze($tempFile);

// 4. Clean up the temporary file
unlink($tempFile);

// 5. Extract duration
if (isset($fileInfo['playtime_seconds'])) {
   
    array_push($song, $fileInfo['playtime_string']);
    array_push($song, $fileInfo['playtime_seconds']);
    
} else {
    echo "Could not determine duration: ".$song[1]."";
}

}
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
    <link rel="stylesheet" href="../css/style.css" />

    <title>SBDC Robo DJ - Current Playlist</title>

  </head>
    
    <body>    
  <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="../logout.php">Logout</a></li>';
      echo '<li><a href="../index.php" > Home</a></li>';
      echo '<li><a href="../randomplaylist.php">Return to Google Playlists</a></li>';
      echo '<li><a href="../showdrive.php"> Google Drive</a></li>';

   } 
    ?>
      </ul>
   
      <h4 class="warning">WARNING: Many Songs will NOT play in the browser FIREFOX</h4>
    </div>
</nav>

<div class="playlist-container" id="main">
  

  <div class="button-container4">
    <button id="playCurrentBtn" class="list-Btn">Play Current Playlist</button>
  <button id="downloadPlyBtn" class="list-Btn">Print Current Playlist to PDF</button>
  <button class="list-Btn" ><a onclick="getGPlaylist1()" href="editPlaylist.php">Edit Playlist</a></button>
   

      <fieldset>
    <legend>SAVE CURRENT PLAYLIST</legend>   

  <form method="POST" action="savePlaylistGoogle.php">
  
  <label for="playlistName">New Playlist Name  </label>
  <input type="text" name="playlistName" required>

  <label for="description">Description  </label>
  <input type="text" name="description">
  
  <button class="list-Btn" type="submit" name="SubmitSaveGPlaylist" onclick="getGPlaylist1()">Save Current Playlist</button>

  </form>          
   </fieldset>


  </div>
    <fieldset>
    <legend>Current Playlist Loaded (Click on number to play individual Song)</legend>   
  </fieldset>
<div id='startplaylist'>
  <?php
     echo '<div id="RANDOMPLAYLIST" class="box">';
          echo '<table>';
          echo '<thead>';

          echo '<tr>';
          echo '<th>NUM</th>';
          echo '<th>Dance</th>';
          echo '<th>Song</th>';
          echo '<th>Duration</th>';
          echo '</tr>';
          echo '</thead>';
          echo '<tbody>';
          $setDuration = 0;
          if (count($randomArray) > 0) {
          foreach ($randomArray as &$song) {
           
               if (count($song) < 5) {
                  getSongDuration($song, $driveService);
                  $setDuration = 1;
               }
               if (count($song) > 4 ) {
                  $durationSeconds = $durationSeconds + $song[5];
               }
                  
               
             
                echo '<tr>';
                echo '<td title="click on number to play">'.$songNum.'</td>';
                echo '<td>'.$song[0].'</td>';
                echo '<td>'.strstr($song[1],".",true).'</td>';
                if (count($song) > 4 ) {
                  echo '<td>'.$song[4].'</td>';
                }
                echo '</tr>';
                $songNum++;
          }
          echo '<tr>';
          echo '<td>Duration:</td>';
          echo '<td>'.round(($durationSeconds/60),2).'</td>';
          echo '<td>Minutes</td>';
          echo '</tr>';

          echo '</tbody>';
          echo '</table>';
          echo '</div>';
          
          if ($setDuration === 1) {
            $_SESSION['current_GooglePlaylist'] = json_encode($randomArray);
            
          }
        $jsonArray = json_encode($randomArray);
         echo '<input type="hidden" id="phpArray" value="'.htmlspecialchars($jsonArray).'">';
          } else  {
            echo '<h1> No playlist in memory</h1>';
          }

  ?>
</div>
</div>
<div id="music-container" class="music-container-noImage">
      <!-- <h4 id="musictype">Music Type</h4> -->
    <div class=" ">
   <h4 id="musictype">Now Playing</h4>
        <div class="progress-container" id="progress-container">
          
          <div class="progress" id="progress"></div>
        </div>
    </div>
      <audio id="acntl">
      <?php
      $source = '<source id="audioSRC">';
       echo $source;
      ?>
    </audio>
   
      <div class="navigation">
        <button id="prev" class="action-btn">
          <i class="fas fa-backward"></i>
        </button>
        <button id="play" class="action-btn">
          <i class="fas fa-play"></i>
        </button>
        <button id="next" class="action-btn">
          <i class="fas fa-forward"></i>
        </button>
      </div>
 
    </div>
  </body>
    <?php
  require '../footer.php';
  ?> 
</html>
<script>
  document.addEventListener("visibilitychange", () => {
  if (document.visibilityState === "hidden") {
    putGPlaylist1();
    // Use sendBeacon so the browser finishes the request even if the tab closes
    navigator.sendBeacon("/log-exit", JSON.stringify({ time: Date.now() }));
  }
});
  function putGPlaylist1() {
    console.log('inside putPlayGlist1');
    var passedArray = document.getElementById('phpArray').value;
    localStorage.googlePlaylist = passedArray;
    console.log(localStorage.googlePlaylist);
  }
</script>
<script src="../js/displayPlayList.js"></script>
<script src="https://github.com/devongovett/pdfkit/releases/download/v0.10.0/pdfkit.standalone.js"></script>
<script src="https://github.com/devongovett/blob-stream/releases/download/v0.1.3/blob-stream.js"></script>
