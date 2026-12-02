<?php
session_start();
 $folders = $_SESSION['gdriveFolders'];
 $songs = $_SESSION['gdriveSongs'] ;
 $playListArray = $_SESSION['editGoogleArray'];

 $songNum = 1;
 $songIX = 0;
 if (isset($_POST['editGoogleBtn'])) {

  foreach($playListArray as $song) {
    $delCHK = 'delCHK'.$songNum;
    $mvChk = 'mvCHK'.$songNum; 
    $mvto = 'mvTO'.$songNum;   
  
  if (isset($_POST["$delCHK"])) {
    
      $songIX = $songNum -1 ;
    array_splice($playListArray, $songIX, 1); // Start at index 1, remove 1 item
    $_SESSION['current_GooglePlaylist'] = json_encode($playListArray);
    $redirect = "Location: ".$_SESSION['editplaylisturl'];
    header($redirect);
     exit; 
    }
  if (isset($_POST["$mvChk"])) {

     $songIX = $songNum -1 ;
     $moveTo = $_POST["$mvto"] - 1;
     moveElement($playListArray, $songIX, $moveTo);
    $_SESSION['current_GooglePlaylist'] = json_encode($playListArray);
    $redirect = "Location: ".$_SESSION['editplaylisturl'];
    header($redirect);
     exit; 
  }
    $songNum++;
  }
 }
 function moveElement(array &$array, int $fromIndex, int $toIndex): void {
    $out = array_splice($array, $fromIndex, 1);
    array_splice($array, $toIndex, 0, $out);
}
?>