// Gestión de la Investigación Doctoral EVN — comportamiento de la interfaz (JavaScript sin dependencias)
(function () {
  'use strict';

  // Confirmación antes de acciones destructivas: <form data-confirmar="¿Seguro?">
  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.dataset.confirmar && !window.confirm(f.dataset.confirmar)) e.preventDefault();
  });

  // Copiar al portapapeles: <button data-copiar="texto">
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copiar]');
    if (!b) return;
    navigator.clipboard.writeText(b.dataset.copiar).then(function () {
      var t = b.textContent; b.textContent = 'Copiado ✓';
      setTimeout(function () { b.textContent = t; }, 1500);
    });
  });

  // Filtro instantáneo de tablas: <input data-filtrar="#idTabla">
  document.querySelectorAll('[data-filtrar]').forEach(function (inp) {
    var tabla = document.querySelector(inp.dataset.filtrar);
    if (!tabla) return;
    inp.addEventListener('input', function () {
      var q = inp.value.trim().toLowerCase();
      tabla.querySelectorAll('tbody tr').forEach(function (tr) {
        tr.style.display = !q || tr.textContent.toLowerCase().indexOf(q) >= 0 ? '' : 'none';
      });
    });
  });

  // Cuestionario: progreso, aviso de no respondidas y protección ante salida accidental
  var form = document.querySelector('form[data-cuestionario]');
  if (form) {
    var preguntas = Array.prototype.slice.call(form.querySelectorAll('.pregunta'));
    var barra = document.querySelector('.progreso .relleno');
    var texto = document.querySelector('.progreso small');
    var sensibles = form.querySelector('[name=acepta_sensibles]');
    var cambiado = false;

    var obligatorias = function () {
      // Las afirmaciones sobre datos sensibles son siempre facultativas.
      return preguntas.filter(function (p) { return p.dataset.sensible !== '1'; });
    };
    var actualizar = function () {
      var obl = obligatorias();
      var hechas = obl.filter(function (p) { return p.querySelector('input:checked'); }).length;
      var pc = obl.length ? Math.round(hechas * 100 / obl.length) : 0;
      if (barra) barra.style.width = pc + '%';
      if (texto) texto.textContent = hechas + ' de ' + obl.length + ' afirmaciones obligatorias respondidas (' + pc + ' %)';
    };
    form.addEventListener('change', function (e) {
      cambiado = true;
      var p = e.target.closest('.pregunta');
      if (p) p.classList.remove('falta');
      if (e.target === sensibles) {
        preguntas.forEach(function (q) {
          if (q.dataset.sensible === '1') {
            q.style.opacity = sensibles.checked ? '' : '.45';
            q.querySelectorAll('input').forEach(function (i) { i.disabled = !sensibles.checked; if (!sensibles.checked) i.checked = false; });
          }
        });
      }
      actualizar();
    });
    form.addEventListener('submit', function (e) {
      var faltan = obligatorias().filter(function (p) { return !p.querySelector('input:checked'); });
      faltan.forEach(function (p) { p.classList.add('falta'); });
      if (faltan.length) {
        e.preventDefault();
        faltan[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        alert('Faltan ' + faltan.length + ' afirmaciones por responder. Están resaltadas.');
        return;
      }
      cambiado = false;
    });
    window.addEventListener('beforeunload', function (e) { if (cambiado) { e.preventDefault(); e.returnValue = ''; } });
    if (sensibles) sensibles.dispatchEvent(new Event('change', { bubbles: true }));
    cambiado = false;
    actualizar();
  }

  // Consentimiento: mostrar campos del representante si la edad es 14–17
  var edad = document.querySelector('[data-edad-menor]');
  if (edad) {
    var bloque = document.getElementById('bloque-menor');
    var aviso = document.getElementById('aviso-edad');
    var min = parseInt(edad.dataset.min, 10), max = parseInt(edad.dataset.max, 10), admite = edad.dataset.admite === '1';
    var revisar = function () {
      var v = parseInt(edad.value, 10);
      var menor = v >= 14 && v <= 17;
      if (bloque) bloque.hidden = !(menor && admite);
      if (aviso) {
        var msg = '';
        if (!isNaN(v) && v < 14) msg = 'El cuestionario está dirigido a personas de 14 años en adelante.';
        else if (menor && !admite) msg = 'Esta aplicación está dirigida a personas de ' + min + ' a ' + max + ' años.';
        else if (!isNaN(v) && v > max) msg = 'Puedes responder; tus respuestas se usarán solo como contraste, fuera de la muestra principal (' + min + ' a ' + max + ' años).';
        aviso.textContent = msg; aviso.hidden = !msg;
      }
    };
    edad.addEventListener('input', revisar); revisar();
  }

  // Valoraciones de jueces: V de Aiken en vivo por fila (2 o más jueces se calculan en el servidor)
  document.querySelectorAll('[data-pestanas]').forEach(function (cont) {
    var botones = cont.querySelectorAll('[data-pestana]');
    botones.forEach(function (b) {
      b.addEventListener('click', function () {
        botones.forEach(function (x) { x.classList.add('sec'); });
        b.classList.remove('sec');
        document.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = p.dataset.panel !== b.dataset.pestana; });
      });
    });
  });
})();

// Abrir un <details> si el enlace apunta a él (p. ej. participantes#estados)
(function () {
  if (!location.hash) return;
  var d = document.querySelector(location.hash);
  if (d && d.tagName === 'DETAILS') { d.open = true; d.scrollIntoView(); }
})();

// Abrir los <details> que contienen el elemento enlazado (#doc-…)
(function(){ const h = location.hash && document.querySelector(location.hash); let p = h && h.parentElement; while (p) { if (p.tagName === 'DETAILS') p.open = true; p = p.parentElement; } if (h) h.scrollIntoView(); })();
