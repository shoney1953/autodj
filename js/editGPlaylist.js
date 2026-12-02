function getAudioDuration(playlist, index, total, src) {
  const audio = new Audio();
  audio.src = src;
  audio.addEventListener("loadedmetadata", () => {
    var duration = audio.duration;
    total = total + duration;
    playlist[index].push(convertTime(duration));
  });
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
