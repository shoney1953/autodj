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

$client->setApplicationName('SBDCROBODJ');
$client->setScopes(['https://www.googleapis.com/auth/drive']);
// $client->addScope(drive::DRIVE);
$client->setAuthConfig($google->servicekey); // <--- Using the database-sourced array here

$driveService = new Drive($client);

$user = new User($db);
$playList = new Playlist($db);
$playlistArray = [];
$playlistFound = 0;
$totDuration = 0;

if (isset($_POST['SubmitSaveGPlaylist'])) {
 
  if (isset($_SESSION['current_GooglePlaylist'])) {
      
    $jsonPlaylist = $_SESSION['current_GooglePlaylist'];
    $playlistArray = json_decode(($jsonPlaylist));
    foreach ($playlistArray as &$song) {
      if (count($song) < 5) {
      getSongDuration($song, $driveService);
       }
       $totDuration = $totDuration + $song[5];
    }

    $jsonPlaylist = json_encode($playlistArray);
    $_SESSION['current_GooglePlaylist'] = $jsonPlaylist;

    $playlistFound = 1;
if (isset($_POST['playlistName'])) {
  $playList->name = $_POST['playlistName'];
} else {
  $playList->name = 'noplaylistspecified';
}
 if (isset($_POST['description'])) {
  $playList->description = $_POST['description'];
} 
$playList->playlisttype = "GOOGLE";
$playList->userid = $_SESSION['userid'];
$playList->jsonPlaylist = $_SESSION['current_GooglePlaylist'];
$playList->duration = round(($totDuration/60), 2);
$playList->create();
$playlistArray = json_decode($playList->jsonPlaylist);
  }
}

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
 $folders = $_SESSION['gdriveFolders'];
 $songs = $_SESSION['gdriveSongs'] ;


?>
<!DOCTYPE html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.2/css/all.min.css"
    />
    <link rel="stylesheet" href="../css/style.css" />

    <title>Saved Playlist</title>
  </head>

<body>
   <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="../logout.php">Logout</a></li>';
      echo '<li><a href="../index.php" > Home</a></li>';

      echo '<li><a href="../showdrive.php"> Google Drive Song Lists</a></li>';
      echo '<li><a href="../randomplaylist.php"> Back to Playlists</a></li>';
    
   } 
    ?>
      </ul>
   
      <h4 class="warning">WARNING: Many Songs will NOT play in the browser FIREFOX</h4>
    </div>
</nav>
  <div class='content'>
    <br>

    <h3>Saving Playlist</h3>
    

  <?php
  if ($playlistFound) {
     echo '<h1>'.$playList->name.' Playlist Saved </h1>';
  } else {
    echo '<h1> No Playlist Found </h1>';
  }
  ?>

  </div>
</body>

<?php
  require '../footer.php';
  ?> 
  </html>