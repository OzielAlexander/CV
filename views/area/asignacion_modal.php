<div class="modal fade" id="assignPersonalModal" tabindex="-1" aria-labelledby="assignPersonalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="assignPersonalModalLabel">
                    <i class="bi bi-person-fill-gear me-2"></i>Asignar Personal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0">
                
                <div class="bg-light p-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">OFICINA SELECCIONADA</small>
                        <div class="fw-bold text-primary fs-5" id="servicio-nombre-display">Cargando...</div>
                    </div>
                    <div class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-2 rounded-pill">
                        <i class="bi bi-info-circle-fill me-1"></i> Gestión de Accesos
                    </div>
                </div>

                <div class="p-4">
                    <ul class="nav nav-pills nav-fill mb-4 bg-light p-1 rounded-3 border" id="personalAssignmentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-3 fw-bold" id="recepcion-tab" data-bs-toggle="pill" data-bs-target="#recepcion-pane" type="button" role="tab" aria-controls="recepcion-pane" aria-selected="true">
                                <i class="bi bi-headset me-2"></i>Recepción
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 fw-bold" id="bodega-tab" data-bs-toggle="pill" data-bs-target="#bodega-pane" type="button" role="tab" aria-controls="bodega-pane" aria-selected="false">
                                <i class="bi bi-box-seam me-2"></i>Bodega
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        
                        <div class="tab-pane fade show active" id="recepcion-pane" role="tabpanel" aria-labelledby="recepcion-tab">
                            <div class="card border-0 shadow-none bg-light rounded-3 mb-4">
                                <div class="card-body">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Asignar Nuevo Recepcionista</label>
                                    <form id="formRecepcion" method="POST" action="index.php?controller=area" class="d-flex gap-2">
                                        <input type="hidden" name="action" value="assign_recepcionista">
                                        <input type="hidden" name="id_servicio" id="recepcion-id-servicio-hidden">
                                        
                                        <select class="form-select form-select-lg" name="id_personal" required>
                                            <option value="">Cargando personal...</option>
                                        </select>
                                        <button class="btn btn-primary btn-lg px-4" type="submit">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Personal Asignado</h6>
                            <div id="recepcionistas-asignados-table" class="table-responsive">
                                <div class="text-center py-4 text-muted">
                                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                                    <div class="small">Cargando lista...</div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="bodega-pane" role="tabpanel" aria-labelledby="bodega-tab">
                            <div class="card border-0 shadow-none bg-light rounded-3 mb-4">
                                <div class="card-body">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Asignar Nuevo Bodeguero</label>
                                    <form id="formBodega" method="POST" action="index.php?controller=area" class="d-flex gap-2">
                                        <input type="hidden" name="action" value="assign_bodeguero">
                                        <input type="hidden" name="id_servicio" id="bodega-id-servicio-hidden">
                                        
                                        <select class="form-select form-select-lg" name="id_personal" required>
                                            <option value="">Cargando personal...</option>
                                        </select>
                                        <button class="btn btn-primary btn-lg px-4" type="submit">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Personal Asignado</h6>
                            <div id="bodegueros-asignados-table" class="table-responsive">
                                <div class="text-center py-4 text-muted">
                                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                                    <div class="small">Cargando lista...</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>