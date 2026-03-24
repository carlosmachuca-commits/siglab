/* =======================================================
   SIGLAB - SCRIPTS FRONTEND (main.js)
   ======================================================= */

// Funcionalidad para ocultar/mostrar fechas en el formulario de reservas
// Funcionalidad para ocultar/mostrar fechas en el formulario de reservas
function toggleFechas() {
    let tipo = document.getElementById("tipo_reserva") ? document.getElementById("tipo_reserva").value : null;
    if(!tipo) return;
    let divDia = document.getElementById("div_dia");
    let divFecha = document.getElementById("div_fecha");
    let inputDia = document.getElementById("input_dia");
    let inputFechaInicio = document.getElementById("input_fecha_inicio");
    let inputFechaFin = document.getElementById("input_fecha_fin");

    if (tipo === 'semestral') {
        divDia.style.display = "block"; divFecha.style.display = "none";
        inputDia.required = true; 
        if(inputFechaInicio) inputFechaInicio.required = false; 
        if(inputFechaFin) inputFechaFin.required = false;
    } else {
        divDia.style.display = "none"; divFecha.style.display = "block";
        inputDia.required = false; 
        if(inputFechaInicio) inputFechaInicio.required = true; 
        if(inputFechaFin) inputFechaFin.required = true;
    }
}

// Funcionalidad para ocultar/mostrar inputs en la barra de filtros
function toggleFiltroFila() {
    let tipoElement = document.getElementById("f_tipo_filtro");
    if(!tipoElement) return;
    
    let tipo = tipoElement.value;
    let filtroDia = document.getElementById("filtro_dia");
    let filtroFecha = document.getElementById("filtro_fecha");

    if (tipo === 'eventual') {
        filtroDia.style.display = "none";
        filtroFecha.style.display = "block";
    } else {
        filtroDia.style.display = "block";
        filtroFecha.style.display = "none";
    }
}

// Funcionalidad de Asistente Inteligente para la capacidad del laboratorio
function verificarCapacidad() {
    let selectLab = document.getElementById("id_laboratorio");
    let inputInscritos = document.getElementById("inscritos");
    let alertaDiv = document.getElementById("alerta_capacidad");

    if (!selectLab || !inputInscritos || !alertaDiv) return;

    // Obtener qué laboratorio eligió y cuánta capacidad tiene
    let opcionSeleccionada = selectLab.options[selectLab.selectedIndex];
    let capacidadMax = parseInt(opcionSeleccionada.getAttribute("data-capacidad"));
    let inscritos = parseInt(inputInscritos.value);

    // Si ya eligió lab, ya puso número, y el número es mayor a la capacidad...
    if (capacidadMax > 0 && !isNaN(inscritos) && inscritos > capacidadMax) {
        // Mostramos la advertencia amarilla
        alertaDiv.style.display = "block";
        alertaDiv.innerHTML = `<i class="bi bi-exclamation-triangle-fill text-warning"></i> ¡Aviso! Estás metiendo <b>${inscritos}</b> alumnos en un lab de <b>${capacidadMax}</b>. Verifica si es correcto.`;
    } else {
        // Todo está en orden, ocultamos la alerta
        alertaDiv.style.display = "none";
    }
} // <--- ¡Esta es la llave que faltaba para cerrar verificarCapacidad!

// --- FUNCIONES PARA EDITAR / REPROGRAMAR RESERVAS ---

function toggleFechasEdit() {
    let tipo = document.getElementById("edit_tipo_reserva").value;
    let divDia = document.getElementById("edit_div_dia");
    let divFecha = document.getElementById("edit_div_fecha");
    let inputDia = document.getElementById("edit_dia");
    let inputFecha = document.getElementById("edit_fecha");

    if (tipo === 'semestral') {
        divDia.style.display = "block"; divFecha.style.display = "none";
        inputDia.required = true; inputFecha.required = false;
    } else {
        divDia.style.display = "none"; divFecha.style.display = "block";
        inputDia.required = false; inputFecha.required = true;
    }
}

function abrirModalEditar(id_reserva, id_lab, id_ciclo, tipo, dia, fecha, h_inicio, h_fin) {
    // Llenamos los campos ocultos
    document.getElementById('edit_id_reserva').value = id_reserva;
    document.getElementById('edit_id_ciclo').value = id_ciclo;
    
    // Llenamos los selects y horas
    document.getElementById('edit_id_laboratorio').value = id_lab;
    document.getElementById('edit_tipo_reserva').value = tipo;
    document.getElementById('edit_hora_inicio').value = h_inicio;
    document.getElementById('edit_hora_fin').value = h_fin;

    // Ejecutamos el visualizador de fechas
    toggleFechasEdit();

    // Llenamos la fecha o el día dependiendo del tipo
    if (tipo === 'semestral') {
        document.getElementById('edit_dia').value = dia;
    } else {
        document.getElementById('edit_fecha').value = fecha;
    }

    // Usamos Bootstrap para mostrar la ventana mágica
    var modal = new bootstrap.Modal(document.getElementById('modalEditarReserva'));
    modal.show();
}