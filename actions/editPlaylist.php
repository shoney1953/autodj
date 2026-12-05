<?php
session_start();
require_once '../vendor/autoload.php';
use Google\Client;
use Google\Service\Drive;

use function PHPSTORM_META\type;
require_once '../config/Database.php';
require_once '../models/Google.php';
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
$_SESSION['editplaylisturl'] = $_SERVER['REQUEST_URI']; 

$playListArray = [];
if (isset($_SESSION['current_GooglePlaylist'])) 
{
  $playListArray = json_decode($_SESSION['current_GooglePlaylist']) ;
  
} else {
  $playListArray = [];
}

$_SESSION['editGoogleArray'] = $playListArray;
 $folders = $_SESSION['gdriveFolders'];
 $songs = $_SESSION['gdriveSongs'] ;
 $songNum = 1;
 $playListDuration = 0;
 $durationDisplay = 0;

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.2/css/all.min.css"/>
    <link rel="stylesheet" href="../css/style.css" />

    <title>SBDC Robo DJ - PLAYLISTS FROM GOOGLE SONGS</title>

  </head>
       
  <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="../logout.php">Logout</a></li>';
      echo '<li><a href="../index.php" > Home</a></li>';
      echo '<li><a href="../randomplaylist.php">Return to Google Playlists</a></li>';

   } 
    ?>
      </ul>
 
    </div>
</nav>
<body>
  <div class="playlist-container">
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
      <div class="button-container2" id="buttonContainer2">
     <fieldset>
    <legend>Edit Current Playlist</legend>   
    <form action="editGooglePlayList.php" method="POST">
    <table>
      <thead>
        <tr>
        <th>Num</th>
        <th>Delete</th>
        <th>Move / Move to</th>
  
        <th>Dance Type</th>
        <th>Song Name</th>
        <th>Duration</th>
        </tr>
      </thead>
      <tbody>
    <?php
    if (count($playListArray) > 0) {

    foreach ($playListArray as $song) {
        $delChk = 'delCHK'.$songNum;
        $mvChk = 'mvCHK'.$songNum; 
        $mvto = 'mvTO'.$songNum;   
        $max = count($playListArray) + 1;
      echo "<tr>";
      echo "<td>".$songNum."</td>";
      echo "<td><input type='checkbox' name='".$delChk."'></td>";
      echo "<td><input type='checkbox' name='".$mvChk."'> <input type='number' name='".$mvto."' min='1' max='".$max."'></td>";
      // echo "<td><input type='number' name='".$mvto."' min='1' max='".$max."'></td>";
      echo "<td>".$song[0]."</td>";
      echo "<td>".strstr($song[1],".",true)."</td>";
      $dur = 0;
      if (count($song) > 4) {
        $dur = $song[4];
        $durationDisplay = $durationDisplay + $song[5];
      }
      echo "<td>".$dur."</td>";
    
      echo "</tr>";
       $songNum++;

      }
          $durationDisplay = round(($durationDisplay / 60), 2);

    } else {
      echo '<h1> No Current Playlist</h1>';
    }
     $jsonArray = json_encode($playListArray);
     echo '<input type="hidden" id="phpArray" value="'.htmlspecialchars($jsonArray).'">';
        echo '<tr>';
    echo "<td><button class='list-Btn' name='editGoogleBtn'>Process Playlist</button></td>";
    echo "<td> </td>";
    echo "<td> </td>";
    echo "<td>Total Minutes: </td>";
    echo "<td>".$durationDisplay."</td>";
    echo "</tr>";
    ?>
      </tbody>
    </table>
     </form>
      </fieldset>
        <fieldset>
    <legend>Add Songs to Playlist</legend>
    <form action="addPlaylistSongs.php" method="POST" id="addSongForm">
      <label for="DanceType">Dance Type</label>
    <!-- <input name="DanceType" type="text"> -->
     <select name="DanceType">
    <option value="" disabled selected>Select an option...</option>
    <?php foreach ($folders as $folder): ?>
        <option value="<?= htmlspecialchars($folder['folderName']) ?>"><?= htmlspecialchars($folder['folderName']) ?></option>
    <?php endforeach; ?>
</select>
  <button class="list-Btn" name="addPlaylistSong">Submit</button>
  <div id="addSongListDiv" >

  </div>
    </form>
  </fieldset>
  </div>

  </div>

      </body>
    <?php
  require '../footer.php';
  ?> 
</html>
<script>
  

    var folderArray = <?php echo json_encode($folders); ?>;
  var songArray = <?php echo json_encode($songs); ?>;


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
function getGPlaylist1() {
  var request = new XMLHttpRequest();
  try {
    request.open("POST", "actions/getGPlaylist.php", false);
    request.setRequestHeader("Content-type", "application/json");
    request.send(localStorage.googlePlaylist);
  } catch (exception) {
    console.log("no existing playlist");
    alert("no existing playlist");
  }
}

</script>
<!-- <script src="js/editGPlaylist.js"></script> -->