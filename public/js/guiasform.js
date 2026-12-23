/* ============================================================
   gr-selects.js  —  Módulo reutilizable de paneles de búsqueda
   ============================================================ */
(function (window, $) {
  "use strict";

  // Evita doble inicialización si el script se carga más de una vez
  if (window.GRSelects) return;

  /* ============================================================
     MAPA DE RELACIONES: inputId → campos que rellena
     ============================================================ */
  const GR_RELACIONES = {
    grEmpresaTransporte: {
      direccion: "grDireccionEmpresa",
      ruc: "grRucEmpresa",
    },
    grAlmacenOrigen: {
      direccion: "grDireccionOrigen",
    },
    grAlmacenDestino: {
      direccion: "grDireccionDestino",
    },
    grRucDestinatario: {
      direccion: "grDireccionDest",
      ruc: "grRucDestinatario",
    },
    grConductor: {
      licencia: "grLicencia",
    },
    grMarca: {
      placa: "grPlaca",
    },
  };

  /* ============================================================
     CERRAR TODOS LOS PANELES
     ============================================================ */
  function grCerrarTodosLosPaneles() {
    document.querySelectorAll(".gr-panel-search").forEach((p) => p.remove());
    document
      .querySelectorAll(".gr-btn-search.gr-abierto")
      .forEach((b) => b.classList.remove("gr-abierto"));
  }

  /* ============================================================
     CARGAR DATOS DEL BACKEND (sin caché)
     Backend: { success: true, datos: [ {...}, {...} ] }
     ============================================================ */
  async function grCargarDatos(tipo) {
    try {
      const formData = new FormData();
      formData.append("tipo", tipo);

      const response = await fetch(RUTA + "movimientos/buscar", {
        method: "POST",
        body: formData,
      });

      const json = await response.json();

      // Acepta varios formatos
      if (Array.isArray(json)) {
        return json;
      }

      if (json.success && Array.isArray(json.datos)) {
        return json.datos;
      }

      if (Array.isArray(json.datos)) {
        return json.datos;
      }

      console.warn("Formato no reconocido:", tipo, json);
      return [];
    } catch (error) {
      console.error("Error al cargar datos de tipo " + tipo + ":", error);
      return [];
    }
  }

  /* ============================================================
     ABRIR PANEL DE BÚSQUEDA
     ============================================================ */
  async function grAbrirPanel(boton) {
    const panelId = boton.dataset.panel;
    const inputId = boton.dataset.target;
    const tipo = boton.dataset.tipo;
    const fieldRow = boton.closest(".gr-field-row");

    // Si ya está abierto, cerrar
    if (boton.classList.contains("gr-abierto")) {
      grCerrarTodosLosPaneles();
      return;
    }

    grCerrarTodosLosPaneles();
    boton.classList.add("gr-abierto");

    // Crear panel con "Cargando..."
    const panel = document.createElement("div");
    panel.className = "gr-panel-search";
    panel.id = panelId;

    panel.innerHTML = `
      <div class="gr-panel-search-buscar">
        <input type="text" placeholder="🔍 Buscar..." autocomplete="off">
      </div>
      <div class="gr-panel-search-lista">
        <div class="gr-panel-search-vacio">Cargando...</div>
      </div>
    `;

    fieldRow.appendChild(panel);

    // Focus al buscador
    setTimeout(() => panel.querySelector("input").focus(), 50);

    // 👇 Traer datos del backend CADA VEZ
    const datos = await grCargarDatos(tipo);

    const lista = panel.querySelector(".gr-panel-search-lista");
    grRenderizarLista(lista, datos, inputId, boton);

    // Filtro en vivo (sobre los datos ya cargados)
    panel.querySelector("input").addEventListener("input", function () {
      const q = this.value.toLowerCase().trim();
      const filtrados = datos.filter(
        (d) =>
          (d.nombre && d.nombre.toLowerCase().includes(q)) ||
          (d.codigo && d.codigo.toLowerCase().includes(q)),
      );
      grRenderizarLista(lista, filtrados, inputId, boton);
    });

    // Cerrar con ESC
    panel.querySelector("input").addEventListener("keydown", function (e) {
      if (e.key === "Escape") grCerrarTodosLosPaneles();
    });
  }

  /* ============================================================
     RENDERIZAR LISTA DE OPCIONES
     ============================================================ */
  function grRenderizarLista(contenedor, datos, inputId, boton) {
    contenedor.innerHTML = "";

    if (datos.length === 0) {
      contenedor.innerHTML =
        '<div class="gr-panel-search-vacio">Sin resultados</div>';
      return;
    }

    datos.forEach((d) => {
      const item = document.createElement("div");
      item.className = "gr-panel-search-item";

      const codigo = d.codigo || d.id || "";
      const nombre = d.nombre || d.descripcion || "";

      item.innerHTML = `
        <span class="gr-codigo">${codigo}</span>
        <span class="gr-nombre">${nombre}</span>
      `;

      item.addEventListener("click", () =>
        grSeleccionarOpcion(d, inputId, boton),
      );
      contenedor.appendChild(item);
    });
  }

  /* ============================================================
     SELECCIONAR UNA OPCIÓN
     ============================================================ */
  function grSeleccionarOpcion(dato, inputId, boton) {
    const input = document.getElementById(inputId);

    const nombre = dato.nombre || dato.descripcion || "";

    if (input) input.value = nombre;

    // Rellenar campos relacionados
    grRellenarCamposRelacionados(dato, inputId);

    grCerrarTodosLosPaneles();
  }

  /* ============================================================
     RELLENAR CAMPOS RELACIONADOS
     ============================================================ */
  function grRellenarCamposRelacionados(dato, inputId) {
    const relaciones = GR_RELACIONES[inputId];

    if (!relaciones) return;

    Object.keys(relaciones).forEach((campo) => {
      const idDestino = relaciones[campo];
      const valor = dato[campo];

      if (idDestino && valor !== undefined) {
        const input = document.getElementById(idDestino);
        if (input) input.value = valor;
      }
    });
  }

  /* ============================================================
     HANDLERS DELEGADOS (no se duplican al regenerar HTML)
     ============================================================ */
  function onDocClick(e) {
  // Cerrar modal (delegado: funciona con botones nuevos)
  if (e.target.closest("#grCerrarModal, #grBtnCerrarModal")) {
    e.preventDefault();
    $("#vistadocumento").fadeOut();
    grCerrarTodosLosPaneles();
    return;
  }

  // Click en un botón de búsqueda
  const btn = e.target.closest(".gr-btn-search");
  if (btn) {
    e.stopPropagation();
    grAbrirPanel(btn);
    return;
  }

  // Click fuera de un field-row → cerrar paneles
  if (!e.target.closest(".gr-field-row")) {
    grCerrarTodosLosPaneles();
  }
}

  function onDocKeydown(e) {
    if (e.key === "Escape") {
      grCerrarTodosLosPaneles();
      if (typeof window.grCerrarModal === "function") {
        window.grCerrarModal();
      }
    }
  }

  /* ============================================================
     INICIALIZACIÓN IDEMPOTENTE
     ============================================================ */
  let initialized = false;

  function init() {
    if (initialized) return;
    initialized = true;

    // Delegación: un solo listener sirve para botones presentes y futuros
    document.addEventListener("click", onDocClick);
    document.addEventListener("keydown", onDocKeydown);

    // Modal (con namespace .gr para no acumular listeners)
    $("#grCerrarModal,#grBtnCerrarModal")
      .off("click.gr")
      .on("click.gr", function (e) {
        e.preventDefault();
        $("#vistadocumento").fadeOut();
      });
  }

  /* ============================================================
     API PÚBLICA
     ============================================================ */
  window.GRSelects = {
    init,
    cerrarPaneles: grCerrarTodosLosPaneles,
    reabrir: function () {
      // Útil si por alguna razón quieres re-enlazar (no suele ser necesario)
      initialized = false;
      init();
    },
    destroy: function () {
      grCerrarTodosLosPaneles();
      document.removeEventListener("click", onDocClick);
      document.removeEventListener("keydown", onDocKeydown);
      $("#grCerrarModal,#grBtnCerrarModal").off("click.gr");
      initialized = false;
    },
  };

  // Auto-inicializa al cargar el script (si el DOM ya está listo)
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})(window, jQuery);