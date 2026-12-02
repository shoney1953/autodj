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

 $playListArray = $_SESSION['editGoogleArray'];

 $songArray = $_SESSION['tempSongArray'];
 $songNum = 1;
$tempArray = [];

 if (isset($_POST['addSongs'])) {

 foreach($songArray as $song) {
   $selChk = 'selCHK'.$songNum;
   if (isset($_POST["$selChk"])) {
    $tempArray = [];
    array_push($tempArray, $_POST['dancetype'], $song['songName'], $song['fileId'], $song['mimeType']);
    getSongDuration($song, $driveService, $tempArray);
    array_push($playListArray, $tempArray);


   }
   $songNum++;
 }
     $_SESSION['editGoogleArray'] = $playListArray;
    $_SESSION['current_GooglePlaylist'] = json_encode($playListArray);
    $redirect = "Location: ".$_SESSION['editplaylisturl'];
    header($redirect);
    exit;
 }
function getSongDuration(array &$song, Drive $driveService, array &$tempArray) {

$fileId = $song['fileId'];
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

     $tempArray[4] = $fileInfo['playtime_string'];
     $tempArray[5] =  $fileInfo['playtime_seconds'];

} else {
    echo "Could not determine duration: ".$song[1]."";
}

}
?>