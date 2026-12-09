var songToPlay = "";
var folderToPlay = "";
var folderNumToPlay = 0;
var songsFromFolder = [];
var songFolderIX = 0;
var songTitles = [];
var tempArray = [];
var indexStart = 0;
var danceArray = [];
var boxHTML = "";
let playList = [];
let playList2 = [];
let tempPlayList = [];
let playlistExist = 0;
let maxCount = 0;
let totalSongs = 0;
let songNum = 0;
let playListHtml = "";
let playListIX = 0;
let j = 0;
let i = 0;

songArray.forEach(createSongTitles);
function createSongTitles(song, index) {
  if (song.songFolder === indexStart) {
    tempArray.push(song);
  }
  if (song.songFolder !== indexStart) {
    songTitles.push(tempArray);
    tempArray = [];
    tempArray.push(song);
    indexStart++;
  }
}

songTitles.push(tempArray);
const popUp = document.getElementById("popUp");
const form = document.getElementById("numDances");
const creatPlaylistBtn = document.getElementById("createPlayistBtn");

const Dance = function (name, songTitles, numPerRandomList, category, btn) {
  this.danceType = name;
  this.songTitles = songTitles;
  this.numPerRandomList = numPerRandomList;
  this.currentSong = 0;
  this.category = category;
  this.numberOfSongs = this.songTitles.length;
  this.btn = btn;
};
Dance.prototype.setBtn = function () {
  this.btn = document.getElementById(this.btn);

  // this.btn.innerText += ` (${this.numberOfSongs})  `;
  danceArray.push(this);
};
Dance.prototype.selectRandomSong = function () {
  let maxv = this.numberOfSongs - 1;
  this.currentSong = Math.floor(Math.random() * maxv);
  return this.currentSong;
};
Dance.prototype.playTheList = function () {
  removeplayListListeners();
  addGeneraListeners();
  this.currentSong = this.selectRandomSong();
  this.setSongName();
  playSong();
};
Dance.prototype.setSongName = function () {
  folder = this.folder;
  file = this.file;
  hdrType = this.danceType;
  song = this.songTitles[this.currentSong];

  let announce = `The next song is a ${hdrType}.`;
  setTextMessage(announce);
  speakText();

  loadSong(folder, file, song);
};

function startPlayList() {
  audioPlay(playList[playListIX]);
}
// create classes for all dances
americanTango = new Dance(
  "American Tango",
  songTitles[0],
  3,
  "ballroom",
  "AMERICANTANGObtn",
);

americanTango.setBtn();
argentineTango = new Dance(
  "Argentine Tango",
  songTitles[1],
  3,
  "Latin",
  "ARGENTINETANGObtn",
);
argentineTango.setBtn();

bachata = new Dance("Bachata", songTitles[2], 3, "Latin", "BACHATAbtn");
bachata.setBtn();
bolero = new Dance("Bolero", songTitles[3], 0, "Latin", "BOLERObtn");
bolero.setBtn();
chacha = new Dance("Cha Cha", songTitles[4], 4, "Latin", "CHACHAbtn");
chacha.setBtn();
ecs = new Dance(
  "East Coast Swing",
  songTitles[5],
  4,
  "Swing",
  "EASTCOASTSWINGbtn",
);
ecs.setBtn();
foxtrot = new Dance("Foxtrot", songTitles[6], 4, "Ballroom", "FOXTROTbtn");
foxtrot.setBtn();
hustle = new Dance("Hustle", songTitles[7], 4, "Ballroom", "HUSTLEbtn");
hustle.setBtn();

linedance = new Dance(
  "Line Dance",
  songTitles[8],
  2,
  "Special",
  "LINEDANCEbtn",
);
linedance.setBtn();
mambo = new Dance("Line Dance", songTitles[9], 2, "Ballroom", "MAMBObtn");
mambo.setBtn();
merengue = new Dance("Merengue", songTitles[10], 2, "Latin", "MERENGUEbtn");
merengue.setBtn();
nightclubtwostep = new Dance(
  "Nightclub Two Step",
  songTitles[11],
  4,
  "Ballroom",
  "NIGHTCLUBTWOSTEPbtn",
);
nightclubtwostep.setBtn();
oldiesfast = new Dance(
  "Oldies Fast",
  songTitles[12],
  1,
  "Special",
  "OLDIESFASTbtn",
);

oldiesfast.setBtn();

oldiesslow = new Dance(
  "Oldies Slow",
  songTitles[13],
  1,
  "Special",
  "OLDIESSLOWbtn",
);

oldiesslow.setBtn();
polka = new Dance("Polka", songTitles[14], 1, "Ballroom", "POLKAbtn");
polka.setBtn();
quickstep = new Dance(
  "Quickstep",
  songTitles[15],
  1,
  "Ballroom",
  "QUICKSTEPbtn",
);
quickstep.setBtn();
rumba = new Dance("Rumba", songTitles[16], 4, "Latin", "RUMBAbtn");
rumba.setBtn();
salsa = new Dance(
  "Salsa",
  songTitles[17],
  2,
  "Latin",
  "music",
  "atango",
  "SALSAbtn",
);
salsa.setBtn();
samba = new Dance("Samba", songTitles[18], 1, "Latin", "SAMBAbtn");
samba.setBtn();
twostep = new Dance("Two Step", songTitles[19], 3, "Western", "TWOSTEPbtn");
twostep.setBtn();
viennesewaltz = new Dance(
  "Viennese Waltz",
  songTitles[20],
  1,
  "Ballroom",
  "VIENNESEWALTZbtn",
);
viennesewaltz.setBtn();
waltz = new Dance("Waltz", songTitles[21], 4, "Ballroom", "WALTZbtn");
waltz.setBtn();

wcs = new Dance(
  "West Coast Swing",
  songTitles[22],
  4,
  "Swing",
  "WESTCOASTSWINGbtn",
);
wcs.setBtn();

westernpartner = new Dance(
  "Western Partner",
  songTitles[23],
  2,
  "Western",

  "WESTERNPARTNERbtn",
);
westernpartner.setBtn();
form.addEventListener("submit", (event) => {
  // Prevent the page from refreshing
  event.preventDefault();

  // Pass the form element into FormData
  const formData = new FormData(event.target);

  // Convert to a standard JavaScript object
  const data = Object.fromEntries(formData.entries());
  console.log(data);
  updateCounts();
  createPlaylist();

  let currentLocation = window.location;

  const index = currentLocation.href.lastIndexOf("/");

  let header = currentLocation.href.substring(0, index);
  let displayUrl = `${header}/actions/displayPlayList.php`;

  window.location.href = displayUrl;
});
function updateCounts() {
  americanTango.numPerRandomList = numAmTango.value;
  argentineTango.numPerRandomList = numArgTango.value;
  bachata.numPerRandomList = numBachata.value;
  bolero.numPerRandomList = numBolero.value;
  chacha.numPerRandomList = numChaCha.value;
  ecs.numPerRandomList = numECoast.value;
  foxtrot.numPerRandomList = numFoxtrot.value;
  hustle.numPerRandomList = numHustle.value;
  linedance.numPerRandomList = numLineDance.value;
  mambo.numPerRandomList = numMambo.value;
  merengue.numPerRandomList = numMerengue.value;
  nightclubtwostep.numPerRandomList = numNightClub.value;
  polka.numPerRandomList = numPolka.value;
  quickstep.numPerRandomList = numQuickStep.value;
  rumba.numPerRandomList = numRumba.value;
  salsa.numPerRandomList = numSalsa.value;
  samba.numPerRandomList = numSamba.value;
  twostep.numPerRandomList = numTwoStep.value;
  viennesewaltz.numPerRandomList = numVWaltz.value;
  waltz.numPerRandomList = numWaltz.value;
  wcs.numPerRandomList = numWCSwing.value;
  westernpartner.numPerRandomList = numWPartner.value;
  oldiesslow.numPerRandomList = numOldiesSlow.value;
  oldiesfast.numPerRandomList = numOldiesFast.value;
}
function setCounts() {
  numAmTango.value = americanTango.numPerRandomList;
  numArgTango.value = argentineTango.numPerRandomList;
  numBachata.value = bachata.numPerRandomList;
  numBolero.value = bolero.numPerRandomList;
  numChaCha.value = chacha.numPerRandomList;
  numECoast.value = ecs.numPerRandomList;
  numFoxtrot.value = foxtrot.numPerRandomList;
  numHustle.value = hustle.numPerRandomList;
  numLineDance.value = linedance.numPerRandomList;
  numMambo.value = mambo.numPerRandomList;
  numMerengue.value = merengue.numPerRandomList;
  numNightClub.value = nightclubtwostep.numPerRandomList;
  numPolka.value = polka.numPerRandomList;
  numQuickStep.value = quickstep.numPerRandomList;
  numRumba.value = rumba.numPerRandomList;
  numSalsa.value = salsa.numPerRandomList;
  numSamba.value = samba.numPerRandomList;
  numTwoStep.value = twostep.numPerRandomList;
  numVWaltz.value = viennesewaltz.numPerRandomList;
  numWaltz.value = waltz.numPerRandomList;
  numWCSwing.value = wcs.numPerRandomList;
  numWPartner.value = westernpartner.numPerRandomList;
  numOldiesSlow.value = oldiesslow.numPerRandomList;
  numOldiesFast.value = oldiesfast.numPerRandomList;
}
function createPlaylist() {
  let totalSongs = 0;
  let duration = 0;

  for (i = 0; i < danceArray.length; i++) {
    let maxCount = danceArray[i].numPerRandomList;

    if (danceArray[i].numberOfSongs === 0) {
      maxCount = 0;
    }

    for (j = 0; j < maxCount; j++) {
      let songIndex = danceArray[i].selectRandomSong();

      fullname = songTitles[songIndex];

      tempPlayList[totalSongs] = [
        danceArray[i].danceType,
        danceArray[i].songTitles[songIndex].songName,
        danceArray[i].songTitles[songIndex].fileId,
        danceArray[i].songTitles[songIndex].mimeType,
      ];

      totalSongs++;
    }
  }
  //
  j = 0;

  for (i = 0; i < tempPlayList.length - 1; i++) {
    if (tempPlayList[i][2] != tempPlayList[i + 1][2]) {
      playList2[j] = tempPlayList[i];
      j++;
    }
  }
  shuffle(playList2);
  playList = playList2;

  if (!window.localStorage) alert("Sorry, you're using an ancient browser");
  else {
    localStorage.googlePlaylist = JSON.stringify(playList);
  }
  getGPlaylist1();
  // window.location.reload();
  // h1notes.innerHTML =
  //   "New Playlist Created - Go to display -- will be slow at first obtaining duration of each song.";
}

function shuffle(array) {
  var currentIndex = array.length,
    temporaryValue,
    randomIndex;

  // While there remain elements to shuffle...
  while (0 !== currentIndex) {
    // Pick a remaining element...
    randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex -= 1;

    // And swap it with the current element.
    temporaryValue = array[currentIndex];

    array[currentIndex] = array[randomIndex];
    array[randomIndex] = temporaryValue;
  }

  return array;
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
setCounts();
