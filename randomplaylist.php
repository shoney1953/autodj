<?php 
session_start();
require_once 'vendor/autoload.php';
require_once 'config/Database.php';
require_once 'models/User.php';
require_once 'models/Playlist.php';

require_once 'models/Google.php';
use Google\Client;
use Google\Service\Drive;

use function PHPSTORM_META\type;

$database = new Database();
$db = $database->connect();
$google = new Google($db);

$google->id = 2;
$google->read_single();

$client = new Google_Client();

$client->setApplicationName('SBDCROBODJ');
$client->setScopes(['https://www.googleapis.com/auth/drive']);
// $client->addScope(drive::DRIVE);
$client->setAuthConfig($google->servicekey); // <--- Using the database-sourced array here

$driveService = new Drive($client);
$row_count = 0;
$all_playlists = 0;
$num_playlists = 0;
$result = 0;
$playlistArray = [];
$allPlaylistArray = [];
$otherPlaylistArray = [];
$database = new Database();
$db = $database->connect();
$user = new User($db);
$playList = new Playlist($db);
$songNum = 1;
$_SESSION['googleplaylisturl'] = $_SERVER['REQUEST_URI']; 
if (isset($_SESSION['username'])) {

$result = $playList->getUserId($_SESSION['userid']);

$rowCount = $result->rowCount();
$num_playlists = $rowCount;

if ($rowCount > 0) {

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
    
        $playlist_item = array(
            'id' => $id,
            'name' => $name,
            'userid' => $userid,
            'datecreated' => $datecreated,
            'description' => $description,
            'jsonPlaylist' => $jsonPlaylist,
            'playlisttype' => $playlisttype,
            'duration' => $duration

        );
     
         if ($playlist_item['playlisttype'] === 'GOOGLE') {
            array_push($playlistArray, $playlist_item);
         }
  
    }
  $_SESSION['userGPlaylists'] = $playlistArray;  

}
$result = $playList->read();

$rowCount = $result->rowCount();
$all_playlists = $rowCount;

if ($rowCount > 0) {

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $playlist_item = array(
            'id' => $id,
            'name' => $name,
            'userid' => $userid,
            'username' => $username,
            'datecreated' => $datecreated,
            'description' => $description,
            'jsonPlaylist' => $jsonPlaylist,
            'playlisttype' => $playlisttype,
            'duration' => $duration

        );
   
        if ($playlist_item['playlisttype'] === 'GOOGLE') {
             array_push($allPlaylistArray, $playlist_item);
         if ($playlist_item['userid'] !== $_SESSION['userid']) {
           array_push($otherPlaylistArray, $playlist_item);
          }
        }

    }
  $_SESSION['allGPlaylists'] = $allPlaylistArray;  

}
 $folders = $_SESSION['gdriveFolders'];
 $songs = $_SESSION['gdriveSongs'] ;
 $randomArray = json_decode($_SESSION['current_GooglePlaylist']) ;

 $testArray = json_encode($randomArray);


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
    <link rel="stylesheet" href="css/style.css" />

    <title>SBDC Robo DJ - PLAYLISTS FROM GOOGLE SONGS</title>

  </head>
    
    <body>    
  <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="logout.php">Logout</a></li>';
      echo '<li><a href="index.php" > Home</a></li>';
      echo '<li><a href="showdrive.php"> Google Drive</a></li>';

   } 
    ?>
      </ul>
   
      <h4 class="warning">WARNING: Many Songs will NOT play in the browser FIREFOX</h4>
    </div>
</nav>
<div class="playlist-container" id="main">
  <fieldset>
  <legend>Google Playlist Options</legend>
  <div class="button-container3">
  
  <!-- <button id="randomBtn" class="list-Btn">Create New Playlist</button> -->
   <button class="list-Btn" ><a onclick="getGPlaylist1()" href="createPlayList.php">Customize and Create a New Playlist</a></button>
  <button class="list-Btn" ><a onclick="getGPlaylist1()" href="actions/displayPlayList.php">Display Current Playlist</a></button>
  <button class="list-Btn" ><a onclick="getGPlaylist1()" href="actions/editPlaylist.php">Edit Current Playlist</a></button>
  </div>
  </fieldset>
  <div id="notes">
  <h4 id="h1notes"></h4>
</div>
  <!-- <div class="form-box"> -->
     <div class="button-container2">
    <?php

            
          if ($num_playlists > 0) {
            echo '<fieldset>';
            echo '<legend>Your Saved Playlists Click on ID for Description</legend>';
            echo '<table>';
  
            echo '<thead>';
 
            echo '<tr>';
            echo '<th>Make Current?</th>';
            echo '<th>Del?</th>';
            echo '<th>ID</th>';
            echo '<th>Playlist Name</th>';
            echo '<th>Description</th>';
            echo '<th>Duration</th>';
            echo '<th>Date Created</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            echo '<form method="POST" action="actions/processGPlaylists.php">';
            foreach ($playlistArray as $playlist) {
                $dp = 'delCHK'.$playlist["id"];
                $mc = "mcCHK".$playlist['id'];
                $pd = 'viewGlist.php?id=';
                 $pd .= $playlist["id"];
                  echo '<tr>';
                   echo "<td title='check to make current'><input type='checkbox' name='".$mc."'></td>";
                  echo "<td title='check to delete'><input type='checkbox' name='".$dp."'></td>";
                   echo '<td title="click to display playlist songs"><a href="'.$pd.'">'.$playlist['id'].'</a></td>';
                  echo '<td>'.$playlist['name'].'</td>';
                  echo '<td>'.$playlist['description'].'</td>';
                  echo '<td>'.$playlist['duration'].'</td>';
                  echo '<td>'.substr($playlist['datecreated'],0,10).'</td>';
                  echo '</tr>';
            }
            echo '<tr><td colspan="7"><button class="list-Btn" type="submit" name="SubmitGProcessPlaylist">Process Playlist(s)</button></td></tr>';
            echo '</form>';
         
            echo '</tbody>';
            echo '</table>';
               echo '</fieldset>';
       
          }
           if ($num_playlists > 0) {
                        echo '<fieldset>';
            echo '<legend>Other Saved Playlists Click on ID for Description</legend>'; 
            echo '<table>';

            echo '<thead>';
   
            echo '<tr>';
            echo '<th>Owner</th>';
            echo '<th>ID</th>';
            echo '<th>Make Current?</th>';
            echo '<th>Playlist Name</th>';            
          echo '<th>Description</th>';
          echo '<th>Duration</th>';
            echo '<th>Date Created</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            echo '<form method="POST" action="actions/processGPlaylists.php">';
            foreach ($otherPlaylistArray as $aplaylist) {
                $mc = "mcCHK".$aplaylist['id'];
                $pd = 'viewGlist.php?id=';
                 $pd .= $aplaylist["id"];
                  echo '<tr>';
                  echo '<td>'.$aplaylist['username'].'</td>';
                  echo '<td title="click to display playlist"><a href="'.$pd.'">'.$aplaylist['id'].'</a></td>';
                   echo "<td title='check to make current playlist'><input type='checkbox' name='".$mc."'></td>";
                  echo '<td>'.$aplaylist['name'].'</td>';
                  echo '<td>'.$aplaylist['description'].'</td>';
                   echo '<td>'.$aplaylist['duration'].'</td>';
                  echo '<td>'.substr($aplaylist['datecreated'],0,10).'</td>';

                  echo '</tr>';
            }
            echo '<tr><td colspan="7"><button class="list-Btn" type="submit" name="SubmitGProcessPlaylist">Process Playlist(s)</button></td></tr>';
            echo '</form>';
            
            echo '</tbody>';
            echo '</table>';
                echo '</fieldset>';
       
          }
             
  ?>
  </div>
</div>

</div>

  </body>
    <?php
  require 'footer.php';
  ?> 
</html>
<script>
    var folderArray = <?php echo json_encode($folders); ?>;
    
  var songArray = <?php echo json_encode($songs); ?>;
  // update the javascript version of the playlist in case duration was added
  window.addEventListener("load", function () {
    console.log('window loaded');

  getGPlaylist1();
   
});
</script>
<script src="js/randomplaylist.js"></script>
<script src="https://github.com/devongovett/pdfkit/releases/download/v0.10.0/pdfkit.standalone.js"></script>
<script src="https://github.com/devongovett/blob-stream/releases/download/v0.1.3/blob-stream.js"></script>