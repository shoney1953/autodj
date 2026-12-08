<?php
session_start();
 $folders = $_SESSION['gdriveFolders'];
 $songs = $_SESSION['gdriveSongs'] ;
  $playListArray = $_SESSION['editGoogleArray'];

 $danceType = '';
 $folderName = '';
 $folderIX = 0;
 $saveFolderIX = 0;
 $songNum = 1;
 $testSongNum = 1;
 $tempArray = [];
 $songArray = [];

 if (isset($_POST['addPlaylistSong'])) {
  if (isset($_POST['DanceType'])) {
   $danceType = strtoupper($_POST['DanceType']);

   foreach($folders as $folder) {
     if ($danceType === $folder['folderName']) {
      $saveFolderIX = $folderIX;
     }
     $folderIX++;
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
    <link rel="stylesheet" href="../css/style.css" />

    <title>SBDC Robo DJ - Add Songs to Current Playlist</title>

  </head>
    
    <body>    
  <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="../logout.php">Logout</a></li>';
      echo '<li><a href="../index.php" > Home</a></li>';
       echo '<li><a href="../randomplaylist.php" onclick="getGPlaylist1()">Google Drive Playlists</a></li>';
       

   } 
    ?>
      </ul>
      
    </div>
</nav>


<div class="playlist-container">

  <form method="POST" action="addGoogleSong.php">
  <table class="table_small">
    <thead>
      <tr>
        <?php
        echo "<th colspan='2'> Dance Type: ".$danceType." Songs</th>";
     
        echo '<input type="hidden"  name="dancetype" value="'.$danceType.'">';
        ?>
     </tr>
     <tr>
      <th>Select</th>
      <th>Song</th>
      </tr>
    </thead>
    <tbody>
<?php
  foreach ($songs as $song) {
   $_SESSION['tempSongArray'] = [];
    if ($song['songFolder'] === $saveFolderIX) {
      $selChk = 'selCHK'.$songNum;
     echo '<tr>';
     echo "<td><input type='checkbox' name='".$selChk."'></td>";
     $songTrunc = strstr($song['songName'], '.', true);
     echo "<td>".$songTrunc."</td>";
     echo '</tr>';
     $songNum++;
     array_push($songArray, $song);
    }
    
  }

  $_SESSION['tempSongArray'] = $songArray;
  ?>
  <tr>
    <td><button class="list-Btn" name="addSongs">Add Songs</button></td>
  </tr>
  </form>
    </tbody>
  </table>
  

</div>
</body>
    <?php
  require '../footer.php';
  ?>
</html>
