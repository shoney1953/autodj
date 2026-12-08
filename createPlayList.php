<?php
session_start();
 $folders = $_SESSION['gdriveFolders'];
 $songs = $_SESSION['gdriveSongs'] ;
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

    <title>SBDC Robo DJ - Customize Playlist Counts</title>

  </head>
    
    <body>    
  <nav class="nav">
    <div class="container">
      <ul>
       <?php

   if (isset($_SESSION['username'])) {
    
      echo '<li><a href="logout.php">Logout</a></li>';
      echo '<li><a href="index.php" > Home</a></li>';
      echo '<li><a href="showdrive.php" onclick="getGPlaylist1()">Google Drive Songs</a></li>';
       echo '<li><a href="randomplaylist.php" onclick="getGPlaylist1()">Google Drive Playlists</a></li>';
       

   } 
    ?>
      </ul>
      
    </div>
</nav>

 <div class="container">
  <fieldset>
  <legend>Modify the number of songs for each music type to be included in the playlist (Min 0, Max 10) and click on Create Playlist below </legend>
    
     
              <form id="numDances">
      <div class="form-box6">

              <label for="numAmTango">  American Tangos <br><input type="number" min=0 max=10 name="numAmTango" id="numAmTango" class="inpBox"></label>

              <label for="numArgTango">  Argentine Tangos  <br><input type="number" min=0 max=10  name="numArgTango" id="numArgTango" class="inpBox" ></label>

              <label for="numBachata">  Bachatas <br><input type="number" min=0 max=10  name="numBachata" id="numBachata"class="inpBox"></label>

              <label for="numBolero">  Boleros <br><input type="number" min=0 max=10  name="numBolero" id="numBolero"class="inpBox"></label>
      
              <label for="numChaCha">  Cha Chas  <br><input type="number" min=0 max=10 name="numChaCha" id="numChaCha"class="inpBox"></label>

              <label for="numECoast">  East Coast Swings <br><input type="number" min=0 max=10  name="numECoast" id="numECoast" class="inpBox"></label>

              <label for="numFoxtrot">  Foxtrots <br><input type="number" min=0 max=10  name="numFoxtrot" id="numFoxtrot" class="inpBox"></label>
        
              <label for="numHustle">  Hustles <br><input type="number" min=0 max=10 name="numHustle" id="numHustle" class="inpBox"></label>
           
              <label for="numLineDance">  Line Dances  <br><input type="number" min=0 max=10  name="numLineDance" id="numLineDance" class="inpBox"></label>

              <label for="numMambo">  Mambos  <br><input type="number" min=0 max=10  name="numMambo" id="numMambo" class="inpBox"></label>
            
              <label for="numMerengue">  Merengues  <br><input type="number" min=0 max=10 name="numMerengue" id="numMerengue" class="inpBox"></label>
    
              <label for="numNightClub">  Night Club Two Steps <br><input type="number" min=0 max=10 name="numNightClub" id="numNightClub" class="inpBox" ></label>
          
           
              <label for="numPolka">  Polkas<br><input type="number" min=0 max=10 name="numPolka" id="numPolka" class="inpBox"></label>
     
              <label for="numQuickStep">  Quick Steps <br><input type="number" min=0 max=10 name="numQuickStep" id="numQuickStep" class="inpBox"></label>
            
            <label for="numRumba">  Rumbas <br><input type="number" min=0 max=10 name="numRumba" id="numRumba" class="inpBox"></label>
           
              <label for="numSalsa">  Salsas  <br><input type="number" min=0 max=10 name="numSalsa" id="numSalsa" class="inpBox"></label>
             
              <label for="numSamba">  Sambas <br><input type="number" min=0 max=10 name="numSamba" id="numSamba" class="inpBox"></label>
              
       
            <label for="numTwoStep">  Texas Two Steps  <br><input type="number" min=0 max=10 name="numTwoStep" id="numTwoStep" class="inpBox"></label>
        
            <label for="numVWaltz">  Viennese Waltzes   <br><input type="number" min=0 max=10 name="numVWaltz" id="numVWaltz" class="inpBox"></label>
       
            <label for="numWaltz">  Waltzes  <br><input type="number" min=0 max=10 name="numWaltz" id="numWaltz" class="inpBox"></label>
           
            <label for="numWCSwing">  West Coast Swings  <br><input type="number" min=0 max=10 name="numWCSwing" id="numWCSwing" class="inpBox"></label>
          

            <label for="numWPartner">  Western Partners <br><input type="number" min=0 max=10 name="numWPartner" id="numWPartner" class="inpBox"></label>
           

            <label for="numOldiesSlow"> Oldies Slow <br><input type="number" min=0 max=10 name="numOldiesSlow" id="numOldiesSlow" class="inpBox"></label>
           
             <label for="numOldiesFast"> Oldies Fast <br><input type="number" min=0 max=10 name="numOldiesFast" id="numOldiesFast" class="inpBox"></label>
           
         
            

      
       </div>
       <h4>Once you click on Create Playlist, you will be directed to Display Playlist. This process will be slow because it will be obtaining the duration for each song.</h4>
      <button class="submit-Btn" id="CreatePlaylistBtn" type="submit">Create Playlist</button>
 
            </form>
  </fieldset>  
  </div>
    </body>
        <?php
  require 'footer.php';
  ?> 
</html>
<script>
   var folderArray = <?php echo json_encode($folders); ?>;    
  var songArray = <?php echo json_encode($songs); ?>;

</script>
<script src="js/createPlayList.js"></script>