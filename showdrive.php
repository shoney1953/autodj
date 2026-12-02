<?php 
session_start();
$_SESSION['gdriveFolders'] = [];
$_SESSION['gdriveSongs'] = [];

require_once 'vendor/autoload.php';

require_once 'config/Database.php';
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
// $_SESSION['gdriveService'] = $driveService;
// File ID of the specific Google Drive file you want to access

$fileId = '16CkCoOboTQgXrxN7myoeIcprgZAC9hgz'; //mpeg
$mimetype = 'audio/mpeg';

$folders = [];
$folderNum = 0;
$filesList = [];
$folderNames = [];
// var_dump($_SERVER['HTTP_USER_AGENT']);
/**
 * Lists all files inside a specific Google Drive folder.
 */
function listFilesInFolder(string $folderId, Drive $driveService) {
    try {
   
        $filesList = [];
        $pageToken = null;

        do {
            // Build parameters for the query
            $optParams = [
                // Filter by parent folder and exclude trashed items
                'q' => sprintf("'%s' in parents and trashed = false", $folderId),
                // Request only required fields to save bandwidth
                'fields' => 'nextPageToken, files(id, name, mimeType)', 
                'pageSize' => 100, // Maximum is 1000
                'pageToken' => $pageToken,
                'supportsAllDrives' => true, // Essential if using Shared Drives
                'includeItemsFromAllDrives' => true
            ];

            // Execute the API call
            $response = $driveService->files->listFiles($optParams);
            
            // Collect the files
            foreach ($response->getFiles() as $file) {
      
                $filesList[] = [
                    'id' => $file->getId(),
                    'name' => $file->getName(),
                    'mimeType' => $file->getMimeType()
                    
                ];
            }

            // Capture page token for large directories
            $pageToken = $response->getNextPageToken();

        } while ($pageToken != null);

        return $filesList;

    } catch (Exception $e) {
        echo 'An error occurred: ' . $e->getMessage();
        return [];
    }
}


// --- Example Usage ---

// $targetFolderId = '1O9rqFRhgcrEXE-LAu3adJAxsMJ_FJAa8'; // argentine tango
$targetFolderId = '1aUkrXqG4PBM2HJ5-9ZkbocBUVBgCtdE9'; // top shared ROBODJ folder
$files = listFilesInFolder($targetFolderId, $driveService);
$subFolderId = '';
$subFolderFiles = [];
$songs = [];
$folderIndex = 0;

foreach ($files as $file) {

    if ($file['mimeType'] === 'application/vnd.google-apps.folder') {
      $tempFolder = ["folderName" => strtoupper($file['name']), "folderId" => $file['id']];
      array_push($folders, $tempFolder);
      
    }

   }

foreach ($folders as $folderName => $val) {
  $folderNames[$folderName] = $val['folderName'];
}

array_multisort($folderNames, SORT_ASC, $folders);

$folderNum = 0;
foreach ($folders as $folder) {
      $subFolderId = $folder['folderId'];
      $tempArray = [];
      $subFolderFiles = listFilesInFolder($subFolderId, $driveService);
      foreach ($subFolderFiles as $subFile) {
          $tempArray = ["songFolder" => $folderNum, "songName" => $subFile['name'], "mimeType" => $subFile['mimeType'], "fileId" => $subFile['id']];
    
          array_push($songs, $tempArray) ;
       
      }
 $folderNum++;
}

$_SESSION['gdriveFolders'] = $folders;
$_SESSION['gdriveSongs'] = $songs;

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

    <title>SBDC Robo DJ - MUSIC ON GDRIVE</title>

  </head>
    
    <body>    
  <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="logout.php">Logout</a></li>';
      echo '<li><a href="index.php" > Home</a></li>';
       echo '<li><a href="randomplaylist.php" onclick="getGPlaylist1()">Google Drive Playlists</a></li>';
       

   } 
    ?>
      </ul>
      
      <h4 class="warning">WARNING: Many Songs will NOT play in the browser FIREFOX</h4>
    </div>
</nav>


<div class="main2" id="main">

 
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
      $source = '<source id="audioSRC" src="stream.php?id='.$fileId.'&mimetype='.$mimetype.'" type="'.$mimetype.'">';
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
  require 'footer.php';
  ?> 
</html>
<script>
    var folderArray = <?php echo json_encode($folders); ?>;
  var songArray = <?php echo json_encode($songs); ?>;

function getGPlaylist1() {

  var request = new XMLHttpRequest();
  try {
    request.open("POST", "actions/getGPlaylist.php", true);
    request.setRequestHeader("Content-type", "application/json");
    request.send(localStorage.googlePlaylist);
  } catch (exception) {
    console.log("no existing playlist");
    alert("no existing playlist");
  }
}
</script>
   <script src="js/showdrive.js"></script>

