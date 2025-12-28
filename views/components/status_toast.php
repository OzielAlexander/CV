<?php
// views/components/status_toast.php

if (isset($_GET['status']) && isset($_GET['msg'])): 
    $status = htmlspecialchars($_GET['status']);
    $message = htmlspecialchars(urldecode($_GET['msg']));
    
    // Determinar la clase de Bootstrap
    $toast_class = ($status === 'success') ? 'bg-success text-white' : 'bg-danger text-white';
    $toast_title = ($status === 'success') ? 'Éxito' : 'Error';
?>

<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1080;">
  <div id="statusToast" class="toast <?= $toast_class ?>" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
      <i class="bi bi-<?= ($status === 'success' ? 'check-circle-fill' : 'x-octagon-fill') ?> me-2"></i>
      <strong class="me-auto"><?= $toast_title ?></strong>
      <small>Ahora</small>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
      <?= $message ?>
    </div>
  </div>
</div>

<script>
    // JavaScript para mostrar el toast automáticamente en la carga de la página
    document.addEventListener('DOMContentLoaded', function () {
        const toastEl = document.getElementById('statusToast');
        if (toastEl) {
            const toast = new bootstrap.Toast(toastEl, {
                // Opcional: darle un pequeño retraso para que el usuario lo note
                autohide: true,
                delay: 5000 
            });
            toast.show();
        }
        
        // Opcional: Limpiar la URL después de mostrar el toast (sin recargar)
        if (window.history.replaceState) {
            const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + window.location.search.replace(/&status=[^&]*&msg=[^&]*/, "");
            window.history.replaceState({path: cleanUrl}, '', cleanUrl);
        }
    });
</script>

<?php endif; ?>