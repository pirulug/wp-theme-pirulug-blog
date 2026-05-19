// Funcion para cambiar de pestanas en el Hit Ranking (muestra/oculta elementos estaticos)
function switchRanking(period) {
  document.getElementById("pr-tab-today").classList.remove("pr-active");
  document.getElementById("pr-tab-week").classList.remove("pr-active");
  document.getElementById("pr-tab-month").classList.remove("pr-active");
  document.getElementById("pr-tab-year").classList.remove("pr-active");

  document.getElementById("pr-tab-" + period).classList.add("pr-active");

  document.getElementById("pr-ranking-today").style.display = "none";
  document.getElementById("pr-ranking-week").style.display = "none";
  document.getElementById("pr-ranking-month").style.display = "none";
  document.getElementById("pr-ranking-year").style.display = "none";

  document.getElementById("pr-ranking-" + period).style.display = "table-row-group";
}

// Mostrar un panel de avisos/notificaciones en lugar de una ventana de alerta
function showNotification(msg) {
  const notifBar = document.getElementById("pr-notif-bar");
  const notifText = document.getElementById("pr-notif-text");
  if (notifBar && notifText) {
    notifText.innerText = "[SISTEMA] " + msg;
    notifBar.style.display = "block";
    notifBar.scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

function closeNotification() {
  const notifBar = document.getElementById("pr-notif-bar");
  if (notifBar) {
    notifBar.style.display = "none";
  }
}

// Envio de votos del modulo de encuesta
function submitVote() {
  document.getElementById("pr-bar-typescript").style.display = "block";
  document.getElementById("pr-bar-python").style.display = "block";
  document.getElementById("pr-bar-rust").style.display = "block";

  document.getElementById("pr-btn-votar").style.display = "none";
  document.getElementById("pr-poll-msg").style.display = "block";

  showNotification("Su voto ha sido registrado de manera segura en la sesion local.");
}

// Funciones para el manejo de cookies
function setCookie(name, value, days) {
  const date = new Date();
  date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
  const expires = "; expires=" + date.toUTCString();
  document.cookie = name + "=" + value + expires + "; path=/";
}

function getCookie(name) {
  const nameEQ = name + "=";
  const ca = document.cookie.split(";");
  for (let i = 0; i < ca.length; i++) {
    let c = ca[i];
    while (c.charAt(0) === " ") {
      c = c.substring(1, c.length);
    }
    if (c.indexOf(nameEQ) === 0) {
      return c.substring(nameEQ.length, c.length);
    }
  }
  return null;
}

// Aplica el tema guardado o detecta el del sistema (auto)
function applyTheme() {
  let theme = getCookie("pr_theme");
  if (!theme) {
    theme = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
  }
  document.documentElement.setAttribute("data-theme", theme);
  updateThemeButton(theme);
}

// Actualiza el texto del boton segun el tema activo
function updateThemeButton(theme) {
  const themeBtn = document.getElementById("pr-theme-toggle");
  if (themeBtn) {
    if (theme === "dark") {
      themeBtn.innerHTML = "<span>Modo Claro</span>";
    } else {
      themeBtn.innerHTML = "<span>Modo Oscuro</span>";
    }
  }
}

// Cambia el tema y guarda en cookies
function toggleTheme() {
  const currentTheme = document.documentElement.getAttribute("data-theme") || "light";
  const newTheme = currentTheme === "dark" ? "light" : "dark";

  document.documentElement.setAttribute("data-theme", newTheme);
  setCookie("pr_theme", newTheme, 365);
  updateThemeButton(newTheme);
}

// Inicializar el tema al cargar la pagina
document.addEventListener("DOMContentLoaded", applyTheme);
