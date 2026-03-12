<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
    <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
        id="DA_btnBuscarCuenta" title="Mis cuentas">
        <i class="material-icons">search</i>M. cuentas
    </button>
    <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
        id="DA_btnBuscarOtrasCuentas" title="Otras cuentas">
        <i class="material-icons">search</i>O.
        cuentas
    </button>
    <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
        id="DA_btnAgregarCuenta" title="Agregar cuentas">
        <i class="material-icons">add</i>A.
        cuentas
    </button>
</div>

<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
    <p><small><strong>CUENTA DE PAGO:</strong></small></p>

    <div class="row" id="DA_contentListaCuentasBancarias">
        <?php if ($rsDocumentoCuentas != '') { ?>
        <?php foreach ($rsDocumentoCuentas as $itemCuenta) { ?>
        <div class="card">
            <div class="media media--80x80 float-right">
                <img class="img-space" src="<?= $itemCuenta['efi_url_imagen'] ?>" alt="" width="50">
            </div>
            <div class="primary-title">
                <div class="primary-text"><?= $itemCuenta['efi_nombre_legal'] ?></div>
                <div class="secondary-text"><?= $itemCuenta['efi_nombre_comercial'] ?></div>
            </div>
            <?php if ($itemCuenta['dre_tipo'] == 2) { ?>
            <div class="supporting-text"><strong>CCI</strong>:
                <?= $itemCuenta['drc_codigo_cuenta_interbancaria'] ?></div>
            <?php } else { ?>
            <div class="supporting-text">
                <?php if ($itemCuenta['drc_numero_cuenta'] == '') { ?>
                <strong> No tiene número de cuenta </strong>
                <?php } else { ?>
                <strong>Nro. Cta.</strong>: <?= $itemCuenta['drc_numero_cuenta'] ?>
                <?php } ?>
            </div>
            <?php } ?>
            <div class="actions">
                <div class="action-icons">
                    <i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
                        data-id="<?= $itemCuenta['dre_id'] ?>" title="Quitar la cuenta asignada">remove_circle_outline</i>
                    <i class="material-icons action-icon DA_btnEditarCuenta" role="button"
                        data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
                    <i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
                        data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php } else { ?>
        <p>No hay cuentas agregadas al documento:</p>
        <?php } ?>
    </div>
</div>

<script>
    var _idDocumento = '<?= $rsDcnDocumento['dcu_id'] ?>';
    var _ruc = '<?= $rsDcnDocumento['dcu_rte_numero'] ?>';
    var _tipoMoneda = "<?= $rsDcnDocumento['dcu_tim_id'] ?>";

    $('#DA_btnBuscarCuenta').click(function(e) {
        e.preventDefault();

        MainDialog({
            tipo: 'prompt',
            titulo: 'Buscar cuenta bancaria',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-cuenta-bancaria/',
                datos: {
                    ruc: _ruc,
                    idDocumento: _idDocumento,
                },
                success: function() {
                    UpdateMDL();

                    $('.AD_btnAdicionarCuenta').click(function(e) {
                        e.preventDefault();

                        var _idCuenta = $(this).data('id');
                        var _tipoCuenta = $('input[name="AD_iptTipoCuenta' +
                            _idCuenta + '"]:checked').val();

                        $.ajax({
                            method: 'POST',
                            url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
                            data: {
                                idDocumento: _idDocumento,
                                idCuenta: _idCuenta,
                                tipoCuenta: _tipoCuenta
                            }
                        }).done(function(data) {
                            if (data.status == 1) {
                                alert('Ya esta asignado la cuenta');
                            } else if (data.status == 2) {
                                $('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
                                AJS.dialog2("#BP_DialogPromptMedium")
                                    .hide();
                            }
                        });
                    });
                }
            },
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    visible: false
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar'
                }
            }
        });
    });

    $('#DA_btnBuscarOtrasCuentas').click(function(e) {
        e.preventDefault();

        MainDialog({
            tipo: 'prompt',
            titulo: 'Buscar cuentas sin RUC',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-otras-cuentas-bancarias/',
                datos: {
                    tipoMoneda: _tipoMoneda
                },
                success: function() {
                    UpdateMDL();

                    $('.AD_btnAdicionarOtraCuenta').click(function(e) {
                        e.preventDefault();

                        var _idCuenta = $(this).data('id');
                        var _tipoCuenta = $('input[name="AD_iptTipoCuenta' +
                            _idCuenta + '"]:checked').val();

                        $.ajax({
                            method: 'POST',
                            url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
                            data: {
                                idDocumento: _idDocumento,
                                idCuenta: _idCuenta,
                                tipoCuenta: _tipoCuenta
                            }
                        }).done(function(data) {
                            if (data.status == 1) {
                                alert('Ya esta asignado la cuenta');
                            } else if (data.status == 2) {
                                $('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
                                AJS.dialog2("#BP_DialogPromptMedium")
                                    .hide();
                            }
                        });
                    });
                }
            },
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    visible: false
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar'
                }
            }
        });
    });

    $('#DA_btnAgregarCuenta').click(function(e) {
        e.preventDefault();

        MainDialog({
            tipo: 'prompt',
            titulo: 'Agregar cuenta bancaria',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-agregar-cuenta-bancaria/',
                datos: {
                    ruc: _ruc,
                    idDocumento: _idDocumento
                },
                frmAjx: {
                    idFrm: '#DA_frmAgregarCuentaBancaria',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.DA_iptEntidadFinanciera !== undefined && data
                                .error.DA_iptEntidadFinanciera != '') {
                                SetErrMDL('#DA_iptEntidadFinanciera', false);
                            }
                            if (data.error.DA_iptTipoCuenta !== undefined && data.error
                                .DA_iptTipoCuenta != '') {
                                SetErrMDL('#DA_iptTipoCuenta', false);
                            }
                            if (data.error.DA_iptTipoMonenda !== undefined && data.error
                                .DA_iptTipoMonenda != '') {
                                SetErrMDL('#DA_iptTipoMonenda', false);
                            }
                            if (data.error.DA_iptNroCuenta !== undefined && data.error
                                .DA_iptNroCuenta != '') {
                                SetErrMDL('#DA_iptNroCuenta', false);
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
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar'
                }
            }
        });
    });

    $(document).on('click', '.DA_btnQuitarCuenta', function(e) {
        e.preventDefault();

        var _idDocumentoCuenta = $(this).data('id');

        MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: 'Esta por eliminar una asignación de cuenta bancaria. ¿Desea continuar con la acción?.',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    visible: true,
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/documentos/wsg/procesos-datos-adicionales-documento/quitar-cuenta-bancaria',
                            data: {
                                idDocumentoCuenta: _idDocumentoCuenta
                            }
                        }).done(function(jsn) {
                            $('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
                        });
                    }
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogCancelar'
                }
            }
        });
    });

    $(document).on('click', '.DA_btnEditarCuenta', function(e) {
        e.preventDefault();

        var _idDocumentoCuenta = $(this).data('id');

        MainDialog({
            tipo: 'prompt',
            titulo: 'Editar cuenta bancaria',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-editar-cuenta-bancaria/',
                datos: {
                    ruc: _ruc,
                    idDocumentoCuenta: _idDocumentoCuenta
                },
                frmAjx: {
                    idFrm: '#DA_frmEditarCuentaBancaria',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.DA_iptEntidadFinanciera !== undefined && data
                                .error.DA_iptEntidadFinanciera != '') {
                                SetErrMDL('#DA_iptEntidadFinanciera', false);
                            }
                            if (data.error.DA_iptTipoCuenta !== undefined && data.error
                                .DA_iptTipoCuenta != '') {
                                SetErrMDL('#DA_iptTipoCuenta', false);
                            }
                            if (data.error.DA_iptTipoMonenda !== undefined && data.error
                                .DA_iptTipoMonenda != '') {
                                SetErrMDL('#DA_iptTipoMonenda', false);
                            }
                            if (data.error.DA_iptNroCuenta !== undefined && data.error
                                .DA_iptNroCuenta != '') {
                                SetErrMDL('#DA_iptNroCuenta', false);
                            }
                        } else if (data.status == 2) {
                            $('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
                            AJS.dialog2("#BP_DialogPromptMedium").hide();
                        }
                    }
                },
                success: function() {
                    UpdateMDL();
                }
            },
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar'
                }
            }
        });
    });

    $(document).on('click', '.DA_btnEliminarCuenta', function(e) {
        e.preventDefault();

        var _idDocumentoCuenta = $(this).data('id');

        MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: 'Esta por eliminar esta cuenta bancaria. ¿Desea continuar?.',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    visible: true,
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/documentos/wsg/procesos-datos-adicionales-documento/eliminar-cuenta-bancaria',
                            data: {
                                idDocumentoCuenta: _idDocumentoCuenta
                            }
                        }).done(function(jsn) {
                            $('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
                        });
                    }
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogCancelar'
                }
            }
        });
    });
</script>