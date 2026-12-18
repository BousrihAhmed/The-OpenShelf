var loading_page = document.getElementById("Loading");
var loader = document.getElementById("Loader");
var background_music = document.getElementById("background_music");
var hover_sound1 = document.getElementById("hover_sound1");
var sound_page = document.getElementById("container_audio");
var hover_sound2 = document.getElementById("hover_sound2");
var letter = document.getElementById("Name_hover");
var switcher = document.getElementById("switcher");
hover_sound1.volume = 0.5;
background_music.volume = 0.5;

window.addEventListener("load", loading());

async function loading() {
  switcher.src = "Home.html";
  await new Promise((resolve) => setTimeout(resolve, 500));
  loader.classList.add("finished");

  await new Promise((resolve) => setTimeout(resolve, 300));
  loading_page.classList.add("finished");
}
function audio() {
  background_music.play();
  main_page();
}
function no_audio() {
  background_music.pause();
  background_music.currentTime = 0;
  main_page();
}
function hover_sound_1() {
  hover_sound1.pause();
  hover_sound1.currentTime = 0;
  hover_sound1.play();
}
function main_page() {
  sound_page.classList.add("finished");
}
function hover_sound_2() {
  hover_sound2.pause();
  hover_sound2.currentTime = 0;
  hover_sound2.play();
}

function showGames() {
  const box = document.getElementById("switcher_box");
  const iframe = document.getElementById("switcher");

  box.classList.add("side-mode");
}

function showCollection() {
  const box = document.getElementById("switcher_box");
  const iframe = document.getElementById("switcher");

  box.classList.remove("side-mode");
}

function loadGamesPage() {
  const iframe = document.getElementById("switcher");
  const name = document.getElementById("username").value.trim();

  if (!name) {
    alert("Enter a username first.");
    return;
  }
  try {
    if (typeof iframe.contentWindow.loadCollection === "function") {
      iframe.contentWindow.loadCollection(name);
    } else {
      alert("Pick a category (Games, Movies...) first.");
    }
  } catch (e) {
    alert(
      "Open this site through XAMPP (http://localhost/OpenShelf/), not as a file.",
    );
  }
}
