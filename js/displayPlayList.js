const main = document.getElementById("main");

const playBtn = document.getElementById("play");
const prevBtn = document.getElementById("prev");
const nextBtn = document.getElementById("next");
const playCurrentBtn = document.getElementById("playCurrentBtn");
const progress = document.getElementById("progress");
const progressContainer = document.getElementById("progress-container");
const musicContainer = document.getElementById("music-container");
const audioSRC = document.getElementById("audioSRC");
const audioCntl = document.getElementById("acntl");
const musicName = document.getElementById("musictype");
const downloadPlyBtn = document.getElementById("downloadPlyBtn");
const box2id = document.getElementById("RANDOMPLAYLIST");
const message = new SpeechSynthesisUtterance();
var myVolume = message.volume;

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

box2id.addEventListener("click", function (event) {
  processBoxClick(event);
});
box2id.addEventListener("click", () => {
  box2id.classList.add("active");
  setTimeout(() => box2id.classList.remove("active"), 4000);
});
playCurrentBtn.addEventListener("click", function (event) {
  playListIX = 0;
  startPlayList();
});
function startPlayList() {
  audioPlay(playList[playListIX]);
}
async function audioPlay(playListItem) {
  musicName.innerText = `${playListItem[1].split(".")[0]}`;
  let announce = `The next song is a ${playListItem[0]}.`;
  setTextMessage(announce);
  speakText();

  let sourceUrl = `../stream.php?id=${playListItem[2]}&mimetype=${playListItem[3]}`;

  musicContainer.classList.add("play");
  playBtn.querySelector("i.fas").classList.remove("fa-play");
  playBtn.querySelector("i.fas").classList.add("fa-pause");
  audioSRC.src = sourceUrl;
  audioSRC.type = playListItem[3];
  try {
    // .play() is called synchronously, but returns a Promise
    await audioCntl.load();
  } catch (error) {
    console.error(
      "Audio Load Failed (e.g., blocked by browser autoplay policy):",
      error,
    );
  }
  try {
    await audioCntl.play();
  } catch (error) {
    console.error(
      "Audio playback Failed (e.g., blocked by browser autoplay policy):",
      error,
    );
  }
}
try {
  playList = JSON.parse(localStorage.googlePlaylist);

  playlistExist = 1;
} catch (e) {
  console.log("no playlist created yet");
}
if (playlistExist === 1) {
  console.log("playlist exists");
}
function processBoxClick(event) {
  if (event.target.tagName === "TD") {
    if (isNaN(event.target.textContent)) {
      return;
    }
    let ix = Number(event.target.textContent);

    playListIX = ix - 1;
    if (playListIX < 0) {
      playListIX = 0;
    }

    audioPlay(playList[playListIX]);
  }
}

audioCntl.addEventListener("ended", () => {
  playListIX++;
  if (playListIX >= playList.length) {
    return;
  }
  audioPlay(playList[playListIX]);
});
//           print playlist code
function playSong() {
  musicContainer.classList.add("play");
  playBtn.querySelector("i.fas").classList.remove("fa-play");
  playBtn.querySelector("i.fas").classList.add("fa-pause");
  audioCntl.play();
}
function pauseSong() {
  musicContainer.classList.remove("play");
  playBtn.querySelector("i.fas").classList.remove("fa-pause");
  playBtn.querySelector("i.fas").classList.add("fa-play");
  audioCntl.pause();
}
function updateProgress(e) {
  const { duration, currentTime } = e.srcElement;
  const progressPercent = (currentTime / duration) * 100;
  progress.style.width = `${progressPercent}%`;
}
function setProgress(e) {
  const width = this.clientWidth;
  const clickX = e.offsetX;
  const duration = audioCntl.duration;
  audioCntl.currentTime = (clickX / width) * duration;
}
function updateDuration() {
  const duration = audioCntl.duration;
  musictype.innerText += `  --   ${convertTime(duration)}`;
}
var convertTime = function (time) {
  var mins = Math.floor(time / 60);
  if (mins < 10) {
    mins = "0" + String(mins);
  }
  var secs = Math.floor(time % 60);
  if (secs < 10) {
    secs = "0" + String(secs);
  }

  return mins + ":" + secs;
};
playBtn.addEventListener("click", () => {
  const isPlaying = musicContainer.classList.contains("play");

  if (isPlaying) {
    pauseSong();
  } else {
    playSong();
  }
});
audioCntl.addEventListener("timeupdate", updateProgress);
audioCntl.addEventListener("durationchange", updateDuration);
nextBtn.addEventListener("click", nextSongInPlaylist);
prevBtn.addEventListener("click", prevSongInPlaylist);

function nextSongInPlaylist() {
  playListIX++;
  if (playListIX >= playList.length) {
    return;
  }

  audioPlay(playList[playListIX]);
}
function prevSongInPlaylist() {
  playListIX--;
  if (playListIX < 0) {
    return;
  }
  audioPlay(playList[playListIX]);
}
function setTextMessage(text) {
  message.text = text;
}
function speakText() {
  speechSynthesis.speak(message);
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

downloadPlyBtn.addEventListener("click", () => {
  // pipe the document to a blob
  let newDate = new Date(Date.now());
  const doc = new PDFDocument();

  doc.fontSize(14);

  doc.text(`Written: ${newDate.toDateString()} ${newDate.toTimeString()}`, 50);

  doc.text(`${playList.length} Songs generated from https://sbdcautodj.com `);
  doc.text(" ");

  doc.text(" #", 50);
  doc.moveUp(1);
  doc.text("Song Type", 75);
  doc.moveUp(1);
  doc.text("Song Name", 225);
  doc.moveUp(1);
  doc.text("Time", 500);
  doc.moveUp(1);
  doc.text(
    "______________________________________________________________",
    50,
  );

  playList.forEach((playEntry, playIndex) => {
    let songName = playEntry[1].split(".")[0];
    // const result = str.split("@")[0];
    let songType = playEntry[0];
    let duration = playEntry[4];
    let songLine;

    songLine = `${playIndex + 1}  ${songType}          ${songName}`;

    doc.text(`${playIndex + 1}`, 50);
    doc.moveUp(1);
    doc.text(`| ${songType}`, 75);
    doc.moveUp(1);
    doc.text(`| ${songName}`, 225);
    doc.moveUp(1);
    doc.text(`| ${duration}`, 500);
    doc.moveUp(1);
    doc.text(
      "______________________________________________________________",
      50,
    );
  });

  doc.end();
  var stream = doc.pipe(blobStream());

  stream.on("finish", function () {
    let blob;
    // get a blob you can do whatever you like with

    blob = stream.toBlob("application/pdf");
    const a = document.createElement("a");
    document.body.appendChild(a);
    a.style = "display: none";
    var url = window.URL.createObjectURL(blob);
    a.href = url;
    a.download = "randomsonglist.pdf";
    a.click();
    window.URL.revokeObjectURL(url);
  });
});
