<div class="container-fluid">
    <div class="card shadow border-0">
        <div class="card-header bg-fiscalia text-white d-flex justify-content-between align-items-center py-2">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-person-check-fill me-2"></i>Asignar Perito a Solicitud de Materia</h5>
            <a href="index.php?controller=asignaciones" class="btn btn-light btn-sm"><i class="bi bi-x-lg me-1"></i>Cancelar</a>
        </div>
        <div class="card-body p-4" style="background-color: #f8f9fa;">
            
            <!-- Detalles de la Solicitud (Solo lectura) -->
            <div class="card mb-4 border-light shadow-sm">
                <div class="card-body p-3">
                    <h6 class="card-title text-fiscalia mb-3"><i class="bi bi-info-circle-fill me-2"></i>Detalles de la Solicitud</h6>
                    <div class="row">
                        <div class="col-md-3">
                             <p class="mb-0 small fw-bold">ID Sol. Materia:</p>
                             <p class="text-muted mb-0"><?= htmlspecialchars($solicitud_materia['id_sol_materia']) ?></p>
                        </div>
                        <div class="col-md-4">
                             <p class="mb-0 small fw-bold">Caso:</p>
                             <p class="text-muted mb-0"><?= htmlspecialchars($solicitud_materia['nomenclatura']) ?></p>
                        </div>
                         <div class="col-md-5">
                             <p class="mb-0 small fw-bold">Materia Requerida:</p>
                             <p class="text-muted mb-0 fw-bold"><?= htmlspecialchars($solicitud_materia['nombre_materia']) ?></p>
                         </div>
                         <div class="col-12 mt-2">
                              <p class="mb-0 small fw-bold">Descripción Requerida:</p>
                             <p class="text-muted mb-0 fst-italic">"<?= htmlspecialchars($solicitud_materia['descripcion_requerida']) ?>"</p>
                         </div>
                    </div>
                </div>
            </div>

            <form id="formAsignarPerito" action="index.php?controller=asignaciones&action=store" method="POST">
                
                <!-- Campo Oculto Esencial para saber qué solicitud se está asignando -->
                <input type="hidden" name="id_sol_materia" value="<?= htmlspecialchars($solicitud_materia['id_sol_materia']) ?>">

                <!-- Selección de Perito -->
                <div class="card mb-4 border-light shadow-sm">
                    <div class="card-body p-3">
                        <h6 class="card-title text-fiscalia mb-3"><i class="bi bi-person-lines-fill me-2"></i>Seleccionar Perito Disponible</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <label for="id_personal" class="form-label fw-bold">
                                    Perito(s) experto(s) en <?= htmlspecialchars($solicitud_materia['nombre_materia']) ?>:
                                </label>
                                <select class="form-select form-select-sm" name="id_personal" required>
                                    <option value="" selected disabled>-- Selecciona un perito de la lista --</option>
                                    <?php if (empty($peritos_disponibles)): ?>
                                        <option value="" disabled>*** No hay peritos activos registrados para esta materia ***</option>
                                    <?php else: ?>
                                        <?php foreach ($peritos_disponibles as $perito): ?>
                                            <option value="<?= $perito['id_personal'] ?>">
                                                <?= htmlspecialchars($perito['nombre_completo_con_num']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <?php if (empty($peritos_disponibles)): ?>
                                     <small class="text-danger d-block mt-1">
                                         <i class="bi bi-exclamation-triangle-fill"></i> Para asignar, primero debes registrar peritos para esta materia en la sección de Administración > Personal.
                                     </small>
                                <?php endif; ?>
                            </div>
                            <!-- Puedes añadir un campo de texto para 'observaciones de asignación' si lo necesitas -->
                            <!-- <div class="col-12 mt-3">
                                <label for="obs_asignacion" class="form-label fw-bold">Observaciones (Opcional):</label>
                                <textarea name="obs_asignacion" class="form-control form-control-sm" rows="2"></textarea>
                            </div> -->
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="index.php?controller=asignaciones" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i>Cancelar</a>
                    <!-- El botón de asignar se deshabilita si no hay peritos -->
                    <button type="submit" class="btn btn-primary" <?= empty($peritos_disponibles) ? 'disabled' : '' ?>> 
                        <i class="bi bi-check-circle-fill me-1"></i>Confirmar Asignación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
