<?php
/*
 * VISTA: views/dictamenes/create.php
 * VERSIÓN COMPLETA con: 
 * 1. Diseño avanzado de 2 columnas (Metodología/Conclusiones/PDF)
 * 2. Integración de Campos Dinámicos (P4) en una nueva sección.
 * * Variables esperadas: $detalle_asignacion (desde DictamenesController)
 */
?>

<style>
    /* ---------------------------------- */
    /* --- ESTILOS DE DISEÑO Y ANIMACIÓN --- */
    /* ---------------------------------- */

    /* Colores (del header.php, para que no falten) */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --proceso-light: #E8F2FF;
        --proceso: #1E6FD9;
        --campos-dinamicos-bg: #f3f6ff; /* Nuevo fondo para campos */
    }
    .bg-fiscalia { 
        background-color: var(--fiscalia-blue) !important; 
    }
    .text-fiscalia { 
        color: var(--fiscalia-blue) !important; 
    }
    .btn-primary {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border: none;
    }
    .btn-primary:hover {
        opacity: 0.9;
    }

    /* Animación de fundido y deslizamiento */
    @keyframes fadeInSlideUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in {
        animation: fadeInSlideUp 0.5s ease-out;
    }

    /* * --- LÓGICA DE "NO-SCROLL" (Layout Flexible) --- */
    .form-row {
        align-items: stretch;
    }
    .form-column {
        display: flex;
        flex-direction: column;
    }
    .card-full-height {
        flex-grow: 1; 
        display: flex;
        flex-direction: column;
    }
    .card-body-flex {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .form-group-flex {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .textarea-flex {
        flex-grow: 1;
        min-height: 150px; 
    }

    /* * --- ESTILOS PARA "DROP ZONE" --- */
    .drop-zone {
        border: 2px dashed #d0d4db;
        border-radius: 8px;
        color: #6c757d;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-grow: 1; 
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: #fff;
    }
    .drop-zone--over {
        border-color: var(--proceso);
        background-color: var(--proceso-light);
    }
    .drop-zone__input {
        display: none; 
    }
    .drop-zone__prompt i {
        font-size: 2.5rem;
        color: var(--proceso);
        opacity: 0.8;
    }
    .drop-zone__prompt {
        font-size: 0.9rem;
    }
    .drop-zone__filename {
        font-weight: bold;
        color: var(--fiscalia-blue);
        font-size: 1rem;
        word-break: break-all;
    }
    
    /* Estilos específicos para el contenedor dinámico */
    #camposDinamicosContainer > .row {
        display: flex;
        flex-wrap: wrap;
    }
    #camposDinamicosContainer .form-group {
        margin-bottom: 1rem;
    }
</style>

<div class="container-fluid animate-fade-in">
    <?php if (isset($detalle_asignacion) && $detalle_asignacion): 
        // Variables PHP necesarias para el JS y el formulario
        $id_asignacion = htmlspecialchars($detalle_asignacion['id_asignacion'] ?? '');
        $id_solicitud = htmlspecialchars($detalle_asignacion['id_solicitud'] ?? '');
        $id_personal = htmlspecialchars($detalle_asignacion['id_personal'] ?? '');
        $fecha_asignacion = htmlspecialchars($detalle_asignacion['fecha_asignacion'] ?? '');
        $id_materia = htmlspecialchars($detalle_asignacion['id_materia'] ?? ''); // ID de la materia clave
    ?>
        
        <form id="formNuevoDictamen" action="peritajesindex.php?controller=dictamenes&action=store" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="id_solicitud" value="<?= $id_solicitud ?>"> 
            <input type="hidden" name="id_perito_asignado" value="<?= $id_personal ?>">
            <input type="hidden" name="id_asignacion" value="<?= $id_asignacion ?>">
            <input type="hidden" name="fecha_asignacion" value="<?= $fecha_asignacion ?>">
            
            <input type="hidden" id="id_materia_asignada" value="<?= $id_materia ?>">

            <div class="card shadow border-0">
                <div class="card-header bg-fiscalia text-white d-flex flex-wrap justify-content-between align-items-center py-2">
                    
                    <div>
                        <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-pencil-square me-2"></i>Elaborar Nuevo Dictamen</h5>
                        <div class="d-flex gap-3 mt-1 small">
                            <span><strong>Asignación ID:</strong> <?= $id_asignacion ?></span>
                            <span><strong>Materia ID:</strong> <?= $id_materia ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-2 mt-md-0">
                        <a href="peritajesindex.php?controller=dictamenes" class="btn btn-light btn-sm me-2"><i class="bi bi-x-lg me-1"></i>Cancelar y Volver</a>
                        <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-circle-fill me-1"></i>Guardar Dictamen</button>
                    </div>
                </div>

                <div class="card-body p-3" style="background-color: #f8f9fa;">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-lg-12 form-column">
                            <div class="card shadow-sm border-light bg-light p-3">
                                <h6 class="card-title text-fiscalia mb-3"><i class="bi bi-journal-check me-2"></i>Datos Específicos por Materia</h6>
                                <div class="row g-3" id="camposDinamicosContainer">
                                    <div class="col-12">
                                        <p class="text-info"><i class="bi bi-arrow-clockwise me-2"></i>Cargando configuración de campos...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 form-row">

                        <div class="col-lg-5 form-column">
                            <div class="card card-full-height shadow-sm border-light">
                                <div class="card-body card-body-flex p-3">
                                    <h6 class="card-title text-fiscalia mb-3"><i class="bi bi-paperclip me-2"></i>Documento y Metadata</h6>
                                    
                                    <div class="mb-3">
                                        <label for="fecha_elaboracion" class="form-label fw-bold">Fecha de Elaboración</label>
                                        <input type="date" class="form-control" id="fecha_elaboracion" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    
                                    <div class="form-group-flex">
                                        <label class="form-label fw-bold">Subir Documento PDF (*)</label>
                                        <div class="drop-zone">
                                            <span class="drop-zone__prompt">
                                                <i class="bi bi-cloud-arrow-up-fill d-block mb-2"></i>
                                                Arrastra y suelta el PDF aquí o haz clic
                                            </span>
                                            <input type="file" name="documento_pdf" class="drop-zone__input" accept=".pdf" required>
                                            <div class="drop-zone__filename mt-2" style="display: none;"></div> 
                                        </div>
                                        <small class="text-muted mt-2">El archivo PDF es obligatorio para finalizar el dictamen.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7 form-column">
                            <div class="card card-full-height shadow-sm border-light">
                                <div class="card-body card-body-flex p-3">
                                    <h6 class="card-title text-fiscalia mb-3"><i class="bi bi-file-earmark-richtext me-2"></i>Contenido del Dictamen</h6>

                                    <div class="form-group-flex mb-3" style="flex-grow: 2;">
                                        <label for="metodologia_usada" class="form-label fw-bold">Metodología Utilizada</label>
                                        <textarea class="form-control textarea-flex" id="metodologia_usada" name="metodologia_usada" required placeholder="Describe la metodología empleada..."></textarea>
                                    </div>
                                    
                                    <div class="form-group-flex" style="flex-grow: 3;">
                                        <label for="conclusiones" class="form-label fw-bold">Conclusiones</label>
                                        <textarea class="form-control textarea-flex" id="conclusiones" name="conclusiones" required placeholder="Describe las conclusiones del dictamen..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div> 
                </div> 
            </div> 
        </form>
    <?php else: ?>
        <div class="alert alert-danger animate-fade-in">
            <h4 class="alert-heading">Error de Carga</h4>
            <p>No se pudieron cargar los detalles de la asignación. Por favor, vuelve a la lista de dictámenes e inténtalo de nuevo.</p>
            <hr>
            <a href="peritajesindex.php?controller=dictamenes" class="btn btn-danger"><i class="bi bi-arrow-left-circle me-1"></i>Volver a la lista</a>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // =======================================================
    // I. LÓGICA DE CARGA DE CAMPOS DINÁMICOS (P4)
    // =======================================================

    const idMateria = document.getElementById('id_materia_asignada').value;
    const camposContainer = document.getElementById('camposDinamicosContainer');
    // Ruta corregida al controlador
    const baseUrl = 'peritajesindex.php?controller=dictamenes&action=getFormularioDinamico'; 

    if (idMateria && idMateria !== "0") {
        cargarCamposDinamicos(idMateria);
    } else {
        camposContainer.innerHTML = '<div class="col-12"><p class="alert alert-warning mb-0">Esta asignación no tiene una materia válida para cargar campos dinámicos.</p></div>';
    }

    function cargarCamposDinamicos(id) {
        fetch(baseUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id_materia=${id}`
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Respuesta de red no satisfactoria');
            }
            return response.json();
        })
        .then(data => {
            camposContainer.innerHTML = '<div class="row g-3"></div>'; // Limpiar y crear el contenedor row
            const rowContainer = camposContainer.querySelector('.row');

            if (data.success && data.campos.length > 0) {
                data.campos.forEach(campo => {
                    rowContainer.appendChild(crearElementoDeCampo(campo));
                });
            } else if (data.success && data.campos.length === 0) {
                 rowContainer.innerHTML = '<div class="col-12"><p class="alert alert-info mb-0">No hay campos de datos específicos definidos para esta materia. Continúe con el dictamen.</p></div>';
            } else {
                rowContainer.innerHTML = `<div class="col-12"><p class="alert alert-danger mb-0">Error al cargar campos: ${data.error || 'Desconocido'}</p></div>`;
            }
        })
        .catch(error => {
            console.error('Error en la petición AJAX:', error);
            camposContainer.innerHTML = '<div class="col-12"><p class="alert alert-danger mb-0">Hubo un problema de conexión al cargar los campos.</p></div>';
        });
    }

    /**
     * Función para generar el elemento HTML basado en la configuración de la BD.
     */
    function crearElementoDeCampo(campo) {
        // Usamos col-md-6 para un layout de 2 columnas dentro de la sección dinámica
        const divCol = document.createElement('div');
        divCol.className = 'col-md-6'; 

        const divGroup = document.createElement('div');
        divGroup.className = 'form-group';

        const label = document.createElement('label');
        const labelText = campo.nombre_campo.replace(/_/g, ' ')
                                              .replace(/\b\w/g, l => l.toUpperCase()); 
        label.textContent = labelText + (campo.es_obligatorio == 1 ? ' (*)' : '');
        label.setAttribute('for', campo.nombre_campo);
        label.className = 'form-label';
        divGroup.appendChild(label);

        let inputElement;
        const inputClasses = 'form-control form-control-sm';

        switch (campo.tipo_dato) {
            case 'TEXT':
                inputElement = document.createElement('textarea');
                inputElement.className = inputClasses;
                inputElement.setAttribute('rows', '2');
                break;
            case 'NUMERIC':
            case 'DECIMAL':
                inputElement = document.createElement('input');
                inputElement.setAttribute('type', 'number');
                inputElement.setAttribute('step', campo.tipo_dato === 'DECIMAL' ? '0.01' : '1');
                inputElement.className = inputClasses;
                break;
            case 'DATE':
                inputElement = document.createElement('input');
                inputElement.setAttribute('type', 'date');
                inputElement.className = inputClasses;
                break;
            case 'BOOLEAN':
                inputElement = document.createElement('select');
                inputElement.className = inputClasses;
                inputElement.innerHTML = `
                    <option value="">Seleccione...</option>
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                `;
                break;
            case 'STRING':
            default:
                inputElement = document.createElement('input');
                inputElement.setAttribute('type', 'text');
                inputElement.className = inputClasses;
                break;
        }

        // Atributos comunes
        inputElement.setAttribute('id', campo.nombre_campo);
        // CRÍTICO: Agrupa los datos para el controlador
        inputElement.setAttribute('name', 'campos_dinamicos[' + campo.nombre_campo + ']'); 
        if (campo.placeholder) {
            inputElement.setAttribute('placeholder', campo.placeholder);
        }
        if (campo.es_obligatorio == 1) {
            inputElement.setAttribute('required', 'required');
        }

        divGroup.appendChild(inputElement);
        divCol.appendChild(divGroup);
        return divCol;
    }
    
    // =======================================================
    // II. LÓGICA DE DROP ZONE (Tu código original)
    // =======================================================
    
    document.querySelectorAll(".drop-zone__input").forEach(inputElement => {
        const dropZoneElement = inputElement.closest(".drop-zone");
        const promptElement = dropZoneElement.querySelector(".drop-zone__prompt");
        const filenameElement = dropZoneElement.querySelector(".drop-zone__filename");

        // Click en la zona abre el selector de archivo
        dropZoneElement.addEventListener("click", e => {
            // Evitar que el clic en botones o enlaces internos active el input
            if (e.target.closest('button') || e.target.closest('a')) return;
            inputElement.click();
        });

        // Selección de archivo mediante el input
        inputElement.addEventListener("change", e => {
            if (inputElement.files.length) {
                 if (inputElement.files[0].type === 'application/pdf') {
                    updateDropZone(dropZoneElement, inputElement.files[0]);
                 } else {
                    alert("Solo se permiten archivos PDF.");
                    inputElement.value = ''; // Limpiar la selección
                    // Opcional: Llamar a una función para resetear la dropZone a su estado inicial
                 }
            }
        });

        // Drag and Drop: Dragover (Entrar)
        dropZoneElement.addEventListener("dragover", e => {
            e.preventDefault();
            dropZoneElement.classList.add("drop-zone--over");
        });

        // Drag and Drop: Dragleave / Dragend (Salir)
        ["dragleave", "dragend"].forEach(type => {
            dropZoneElement.addEventListener(type, e => {
                dropZoneElement.classList.remove("drop-zone--over");
            });
        });

        // Drag and Drop: Drop (Soltar)
        dropZoneElement.addEventListener("drop", e => {
            e.preventDefault();
            if (e.dataTransfer.files.length) {
                 if (e.dataTransfer.files[0].type === 'application/pdf') {
                     // Asignar el archivo arrastrado al input file
                    inputElement.files = e.dataTransfer.files; 
                    updateDropZone(dropZoneElement, e.dataTransfer.files[0]);
                 } else {
                     alert("Por favor, arrastra solo archivos PDF.");
                 }
            }
            dropZoneElement.classList.remove("drop-zone--over");
        });
        
        /**
         * Actualiza la interfaz de la drop zone
         */
        function updateDropZone(dropZoneElement, file) {
            const promptElement = dropZoneElement.querySelector(".drop-zone__prompt");
            const filenameElement = dropZoneElement.querySelector(".drop-zone__filename");

            promptElement.style.display = "none";
            filenameElement.style.display = "block";
            filenameElement.innerHTML = `<i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>${file.name}`;
        }
    });

    // =======================================================
    // III. MISCELÁNEOS
    // =======================================================
    
    // Pre-llenar la fecha de elaboración con el día de hoy
    if (document.getElementById('fecha_elaboracion')) {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('fecha_elaboracion').value = today;
    }
});
</script>