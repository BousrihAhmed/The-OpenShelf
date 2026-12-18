var loading_page = document.getElementById("Loading");
var loader = document.getElementById("Loader");
var background_music = document.getElementById("background_music");
var hover_sound1 = document.getElementById("hover_sound1");
var sound_page = document.getElementById("container_audio");
var hover_sound2 = document.getElementById("hover_sound2");
var letter = document.getElementById("Name_hover");
var switcher = document.getElementById("switcher");
var name_form = document.getElementById("username_form");
hover_sound1.volume = 0.5;
background_music.volume = 0.5;

window.addEventListener("load", loading);

function loading() {
  switcher.src = "Home.html";
  setTimeout(hideLoader, 500);
}

function hideLoader() {
  loader.className = loader.className + " finished";
  setTimeout(hideLoadingPage, 300);
}

function hideLoadingPage() {
  loading_page.className = loading_page.className + " finished";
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
  name_form.action = "php/Games.php";
  box.classList.add("side-mode");
}
function showMovies() {
  const box = document.getElementById("switcher_box");
  const iframe = document.getElementById("switcher");
  name_form.action = "php/Movies.php";
  box.classList.add("side-mode");
}
function showTvShows() {
  const box = document.getElementById("switcher_box");
  const iframe = document.getElementById("switcher");
  name_form.action = "php/Tv_Shows.php";
  box.classList.add("side-mode");
}
function showComicBooks() {
  const box = document.getElementById("switcher_box");
  const iframe = document.getElementById("switcher");
  name_form.action = "php/Comic_Books.php";
  box.classList.add("side-mode");
}

function showHome() {
  const box = document.getElementById("switcher_box");
  const iframe = document.getElementById("switcher");

  box.classList.remove("side-mode");
}
