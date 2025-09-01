<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col">
        <h4>Configuraciones generales</h4>
    </div>
    <div
        class="mdl-grid mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-cell mdl-cell--12-col">
            <h5 style="text-align: center;">Cambiar contraseña</h5>
        </div>
        <div class="mdl-cell mdl-cell--12-col">
            <p style="text-align: justify;">
                Se recomienda usar una contraseña segura que no uses en ningún otro sitio.
            </p>
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
            <button
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored center-block"
                id="changePassword">
                Cambiar
            </button>
        </div>
    </div>
    <div style="display: none;"
        class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <form name="" id="" class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <h5>Temas</h5>
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <?php foreach ($rsTemas as $tema) { ?>
                <a class="lnkCambioTema" href="#" data-id="<?= $tema['tem_id'] ?>"><?= $tema['tem_hex'] ?></a>
                <?php } ?>
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-cel--4col-tablet mdl-cell-col-phone mdl-typography--text-right">
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="">Guadar</button>
            </div>
        </form>
    </div>
</div>
<script type="text/javascript" charset="utf-8">
    var startPage = function() {

        $('.lnkCambioTema').click(function(e) {
            var _idTema = $(this).data('id');

            $.ajax({
                method: 'POST',
                url: _urlPost,
                data: _dataPost
            }).done(function(jsn) {
                var rsp = $.parseJSON(jsn);

                if (rsp.status == 2) {
                    gregarItemAfter();
                } else if (rsp.status == 3) {}
            });
        });

        $('#changePassword').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Cambiar contraseña',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptSmall',
                contenido: {
                    url: '/main/wsg/procesos-configuraciones/contenido-cambiar-password',
                    datos: {},
                    frmAjx: {
                        idFrm: '#C_frmCambiarPassword',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.password_old !== undefined && data.error
                                    .password_old != '') {
                                    $('.password_old').text(data.error.password_old);
                                    SetErrMDL('#password_old', false);
                                }
                                if (data.error.password_new !== undefined && data.error
                                    .password_new != '') {
                                    $('.password_new').text(data.error.password_new);
                                    SetErrMDL('#password_new', false);
                                }
                                if (data.error.password_confirm !== undefined && data.error
                                    .password_confirm != '') {
                                    $('.password_confirm').text(data.error.password_confirm);
                                    SetErrMDL('#password_confirm', false);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptSmallActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptSmallCancelar'
                    }
                }
            });
        });
    }
</script>