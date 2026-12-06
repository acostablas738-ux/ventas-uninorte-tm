<div id="modalmantenimiento" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0" style="border-radius: 12px;">
            <form method="post" id="usuario_form">
                <div class="modal-header bg-light" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="modal-title font-weight-bold text-dark" id="mdltitulo"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <input type="hidden" id="usu_id" name="usu_id">

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-secondary" for="usu_nom">Nombre *</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0" id="usu_nom" name="usu_nom" placeholder="Ingrese Nombre" required style="border-radius: 8px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-secondary" for="usu_sesion">Usuario (Sesión) *</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0" id="usu_sesion" name="usu_sesion" placeholder="Ingrese Usuario" required style="border-radius: 8px;">
                    </div>

                    <div class="form-group mb-2">
                        <label class="form-label font-weight-bold text-secondary" for="usu_clave" id="lbl_clave">Contraseña *</label>
                        <input type="password" class="form-control form-control-lg bg-light border-0" id="usu_clave" name="usu_clave" placeholder="Ingrese Contraseña" style="border-radius: 8px;">
                    </div>
                </div>

                <div class="modal-footer border-top-0 p-3">
                    <button type="button" class="btn btn-light px-4" data-dismiss="modal" style="border-radius: 8px; font-weight: 500;">Cerrar</button>
                    <button type="submit" name="action" id="btnGuardar" value="add" class="btn btn-primary px-4 shadow-sm" style="border-radius: 8px; font-weight: 500; background-color: #007bff;">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>