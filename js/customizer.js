(function () {
  if (typeof wp === "undefined" || !wp.customize) {
    return;
  }

  function getLiveStyleSheet() {
    let styleEl = document.getElementById("pirulug-customizer-live-css");
    if (!styleEl) {
      styleEl = document.createElement("style");
      styleEl.id = "pirulug-customizer-live-css";
      document.head.appendChild(styleEl);
    }
    return styleEl;
  }

  const state = {
    light: {},
    dark: {},
    root: {},
  };

  function renderLiveCSS() {
    const rootEntries = Object.entries(state.root).concat(Object.entries(state.light));
    const darkEntries = Object.entries(state.dark);

    let css = "";
    if (rootEntries.length > 0) {
      css += ":root { " + rootEntries.map(function (kv) { return kv[0] + ": " + kv[1]; }).join("; ") + "; }\n";
    }
    if (darkEntries.length > 0) {
      css += 'html[data-theme="dark"] { ' + darkEntries.map(function (kv) { return kv[0] + ": " + kv[1]; }).join("; ") + "; }\n";
    }
    getLiveStyleSheet().textContent = css;
  }

  // Colores en vivo (Modo Claro y Modo Oscuro)
  if (typeof pirulugCustomizerMap !== "undefined") {
    ["light", "dark"].forEach(function (mode) {
      const group = pirulugCustomizerMap[mode] || {};
      Object.keys(group).forEach(function (settingId) {
        const cssVar = group[settingId].css_var;
        wp.customize(settingId, function (value) {
          value.bind(function (newVal) {
            state[mode][cssVar] = newVal;
            renderLiveCSS();
          });
        });
      });
    });
  }

  // Tamaño de fuente base
  wp.customize("pirulug_font_size_base", function (value) {
    value.bind(function (newVal) {
      state.root["--pr-font-size-base"] = newVal + "px";
      renderLiveCSS();
    });
  });

  // Redondeado de bordes
  wp.customize("pirulug_border_radius", function (value) {
    value.bind(function (newVal) {
      state.root["--pr-radius"] = newVal + "px";
      renderLiveCSS();
    });
  });

  // Ancho maximo del contenedor
  wp.customize("pirulug_container_max_width", function (value) {
    value.bind(function (newVal) {
      state.root["--pr-container-max-width"] = newVal;
      renderLiveCSS();
    });
  });

  // Ancho de columnas laterales
  wp.customize("pirulug_sidebar_width", function (value) {
    value.bind(function (newVal) {
      state.root["--pr-sidebar-width"] = newVal + "px";
      renderLiveCSS();
    });
  });

  // Caja destacada (Spotlight)
  wp.customize("pirulug_spotlight_title", function (value) {
    value.bind(function (newVal) {
      const el = document.querySelector(".pr-spotlight-box h3");
      if (el) el.textContent = newVal;
    });
  });

  wp.customize("pirulug_spotlight_text", function (value) {
    value.bind(function (newVal) {
      const el = document.querySelector(".pr-spotlight-box p");
      if (el) el.textContent = newVal;
    });
  });
})();
