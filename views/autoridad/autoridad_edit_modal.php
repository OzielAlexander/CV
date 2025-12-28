<?php
// views/autoridad/autoridad_edit_modal.php
?>
<div class="modal fade" id="editAutoridadModal" tabindex="-1" aria-labelledby="editAutoridadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEditAutoridad" method="POST">
                <input type="hidden" name="action" value="update_autoridad">

                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editAutoridadModalLabel">Editar Autoridad: <span id="edit_nombre_display"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div id="edit_dynamic_content">
                        <div class="text-center py-4">
                            <div class="spinner-border text-warning" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="mt-2">Cargando datos de la autoridad...</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>