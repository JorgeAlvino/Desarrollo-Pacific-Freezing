<?php if (!$inhabilitar) { ?>
<form class="mdl-grid" name="frm" id="RF_frmRegistroFondo"
    action="/fondos/wsg/procesos-registro-fondo/guardar-fondo-nuevo" method="post">

    <div class="mdl-grid mdl-cell mdl-cell--12-col"
        style="background-color: #fff3cd; padding: 0.5rem; text-align: center;">
        <div style="margin: auto; align-items: center; display: flex;">
            <i class="material-icons">info</i>
            <span style="padding-left: 0.5rem;">
                Nuevos cambios en el módulo de fondos. Para descargar una guía haga
                <a href="svc/get-file/guia-fondos_nuevo_proceso.pdf">click aquí</a>
            </span>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet">
        <h4 class="mdl-typography--text-left">Registro de solicitud de fondo</h4>
    </div>

    <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet">
        <h4 class="mdl-typography--text-right"><?= $rsEmpresaEntornoTrabajo ?></h4>
    </div>

    <input type="hidden" name="RF_iptEmpresa" id="RF_iptEmpresa" value="<?= $idEmpresaEntornoTrabajo ?>">

    <div id="div1"
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">
            <input type="hidden" name="RF_iptIdFondoTemporal" id="RF_iptIdFondoTemporal" value="-1">
            <input type="hidden" name="RF_iptSemanaProgramacion" id="RF_iptSemanaProgramacion">
            <input type="hidden" name="RF_iptPeriodoSemanaAdjunto" id="RF_iptPeriodoSemanaAdjunto">

            <!-- Tipo de solicitud -->
            <div class="mdl-cell mdl-cell--7-col">
                <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="RF_iptTipoSolicitudFondo-1">
                        <input type="radio" id="RF_iptTipoSolicitudFondo-1" class="mdl-radio__button"
                            name="RF_iptTipoSolicitudFondo" value="1" checked>
                        <span class="mdl-radio__label">Programado</span>
                    </label>
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="RF_iptTipoSolicitudFondo-2">
                        <input type="radio" id="RF_iptTipoSolicitudFondo-2" class="mdl-radio__button"
                            name="RF_iptTipoSolicitudFondo" value="2">
                        <span class="mdl-radio__label">No programado</span>
                    </label>
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="RF_iptTipoSolicitudFondo-3">
                        <input type="radio" id="RF_iptTipoSolicitudFondo-3" class="mdl-radio__button"
                            name="RF_iptTipoSolicitudFondo" value="3">
                        <span class="mdl-radio__label">Reembolso</span>
                    </label>
                    <label class="mdl-textfield__label mdl-textfield__label-static-_ext"
                        for="RF_iptTipoSolicitudFondo">Tipo de solicitud:</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>

            <!-- Prioridad de la solicitud -->
            <div class="mdl-cell mdl-cell--5-col">
                <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="RF_iptPrioridad-1">
                        <input type="radio" id="RF_iptPrioridad-1" class="mdl-radio__button" name="RF_iptPrioridad"
                            value="2" disabled>
                        <span class="mdl-radio__label">Urgencia</span>
                    </label>
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="RF_iptPrioridad-2">
                        <input type="radio" id="RF_iptPrioridad-2" class="mdl-radio__button" name="RF_iptPrioridad"
                            value="3" disabled>
                        <span class="mdl-radio__label">Emergencia</span>
                    </label>
                    <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="RF_iptPrioridad">Prioridad
                        de la solicitud:</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>

            <!-- Motivo del fondo -->
            <div class="mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RF_iptMotivoCabecera"
                        id="RF_iptMotivoCabecera" disabled></textarea>
                    <label class="mdl-textfield__label" for="RF_iptMotivoCabecera">Motivo de la solicitud / Mínimo
                        40
                        caracteres: <span id="contador">0</span></label>
                    <span class="mdl-textfield__error">Ingrese el motivo</span>
                </div>
            </div>
        </div>
    </div>

    <div id="div2"
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div id="div_RF_iptLocalidad" class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RF_iptLocalidad" id="RF_iptLocalidad" readonly>
                        <!--<option value="0">Seleccione...</option>-->
                        <?php foreach ($rsLocalidades as $rsLocalidad) { ?>
                        	<?php if ($LocalidadActual[0] == $rsLocalidad['loc_id']) { ?>
                        		<option value="<?= $rsLocalidad['loc_id'] ?>" selected="selected"><?= $rsLocalidad['loc_nombre'] ?></option>
                        	<?php } ?>
                        <?php } ?>
                    </select>
                    <label class="mdl-textfield__label" for="RF_iptLocalidad">Localidad</label>
                    <span class="mdl-textfield__error">Seleccione la localidad</span>
                </div>
            </div>

            <div id="div_RF_iptEmpresaArea"
                class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RF_iptEmpresaArea" id="RF_iptEmpresaArea">
                        <option value="0">Seleccione...</option>
                        <?php foreach ($rsEmpresaAreas as $area) { ?>
                        <option value="<?= $area['id'] ?>" <?php if ($area['id'] == $personaEmpresaArea['ema_id']) { ?> selected
                            <?php } else { ?> <?php } ?>><?= $area['nombre'] ?></option>
                        <?php } ?>
                    </select>
                    <label class="mdl-textfield__label" for="RF_iptEmpresaArea">Área:</label>
                    <span class="mdl-textfield__error">Seleccione un área</span>
                </div>
            </div>

            <div id="div_RF_iptPeriodoSemana"
                class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RF_iptPeriodoSemana" id="RF_iptPeriodoSemana">
                        <option value="0">Seleccione...</option>
                        <?php foreach ($rsPeriodoSemanaPosteriores as $itemPeriodoSemana) { ?>
                        <option value="<?= $itemPeriodoSemana['pdi_id'] ?>">Semana
                            <?= $itemPeriodoSemana['pdi_numero'] ?>
                            (<?= $itemPeriodoSemana['pdi_fecha_inicio_format'] ?> -
                            <?= $itemPeriodoSemana['pdi_fecha_fin_format'] ?>)</option>
                        <?php } ?>
                    </select>
                    <label class="mdl-textfield__label" for="RF_iptPeriodoSemana">Semana</label>
                    <span class="mdl-textfield__error">Seleccione una semana</span>
                </div>
            </div>

            <div id="div_RF_iptTipoPago" class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label is-dirty">
                    <?php foreach ($rsPrpTipoPago as $item) { ?>
                    <?php if ($item['ptp_id'] == 1) { ?> 
                    <input type="hidden" name="RF_iptTipoPago" id="RF_iptTipoPago" value="<?= $item['ptp_id'] ?>">
                    <input class="mdl-textfield__input" type="text" value="<?= $item['ptp_nombre'] ?>" readonly>
                    <label class="mdl-textfield__label active" for="RF_iptTipoPago">Tipo Pago</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                    <?php } ?>
                    <?php } ?>
                </div>
            </div>

            <div id="div_RF_iptFormaPago" class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label is-dirty">
                    <?php foreach ($rsPrpFormaPago as $item) { ?>
                    <?php if ($item['pfp_id'] == 1) { ?> 
                    <input type="hidden" name="RF_iptFormaPago" id="RF_iptFormaPago" value="<?= $item['pfp_id'] ?>">
                    <input class="mdl-textfield__input" type="text" value="<?= $item['pfp_nombre'] ?>" readonly>
                    <label class="mdl-textfield__label active" for="RF_iptFormaPago">Forma Pago</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                    <?php } ?>
                    <?php } ?>
                </div>
            </div>

            <div id="div_RF_iptTipoMoneda" class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RF_iptTipoMoneda" id="RF_iptTipoMoneda">
                        <option value="0">Seleccione...</option>
                        <?php foreach ($rsFctTipoMoneda as $item) { ?>
                        <option value="<?= $item['tim_id'] ?>"><?= $item['tim_descripcion'] ?></option>
                        <?php } ?>
                    </select>
                    <label class="mdl-textfield__label" for="RF_iptTipoMoneda">Tipo Moneda</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>

        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">
            <div class="mdl-cell mdl-cell--12-col">
                <h5 class="mdl-typography--text-center">
                    Justificación del fondo
                </h5>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <label class="mdl-checkbox mdl-js-checkbox" for="nojustificacion">
                        <input type="checkbox" name="nojustificacion" id="nojustificacion" class="mdl-checkbox__input"
                            value="1">
                        <span class="mdl-checkbox__label">
                            No tengo archivo para justificar.
                        </span>
                    </label>
                </div>
            </div>


            <div id="div_nojustificacion" class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RF_iptObservacionNoJustificacion"
                        id="RF_iptObservacionNoJustificacion"></textarea>
                    <label class="mdl-textfield__label" for="RF_iptObservacionNoJustificacion">Observación</label>
                    <span class="mdl-textfield__error" id="error_RF_iptObservacionNoJustificacion"></span>
                </div>
            </div>

            <div id="div_RF_iptArchivoJustificar" class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet">
            	
            	<label for="RF_iptArchivoJustificar" class="ui fluid primary icon button looping pulsating transition">
					<i class="file code icon"></i>
					Subir Justificación
				</label>
				<input name="RF_iptArchivoJustificar" id="RF_iptArchivoJustificar" type="file" class="ui invisible error file input"/>
				<input type="hidden" name="RF_iptArchivoJustificar_File" id="RF_iptArchivoJustificar_File" value="" />
				<input type="hidden" name="RF_iptArchivoJustificar_Name" id="RF_iptArchivoJustificar_Name" value="" />
				<input type="hidden" name="RF_iptArchivoJustificar_Ext" id="RF_iptArchivoJustificar_Ext" value="" />
            	
            	
                <!--<input name="RF_iptArchivoJustificar" id="RF_iptArchivoJustificar" type="file">-->
            </div>
            <div id="div_cntArchivosCargados" class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
                    <?= $listadoArchivosCargados ?>
                </table>
            </div>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp ">
        <div class="mdl-grid mdl-grid--no-margin_ext">
            <div id="div_RF_iptMotivo" class="mdl-cell mdl-cell--7-col mdl-cell--12-col-tablet">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RF_iptMotivo" id="RF_iptMotivo" type="text">
                    <label class="mdl-textfield__label" for="RF_iptMotivo">Motivo</label>
                    <span class="mdl-textfield__error">Ingrese el motivo con mínimo 2 palabras</span>
                </div>
            </div>

            <div id="div_RF_iptMonto" class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RF_iptMonto" id="RF_iptMonto" type="number" step="any"
                        min="0">
                    <label class="mdl-textfield__label" for="RF_iptMonto">Monto estimado</label>
                    <span class="mdl-textfield__error">Ingrese el monto</span>
                </div>
            </div>

            <div id="div_RF_iptAgregarItemSustento"
                class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-typography--text-center mdl-cell--middle ">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RF_btnAgregarItem">
                    <i class="material-icons">add_box</i> Agregar Item
                </button>
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored "
                    id="RF_btnAdjuntarDocumento">
                    <i class="material-icons">note_add</i> Agregar Sustento
                </button>
            </div>

            <div id="gridListadoFondoDetalle"></div>
            <div id="gridListadoFondoReposicionDetalle"></div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet">
                <h4 class="mdl-typography--text-left">
                    <button type="button" id="RF_btnVolverListadoFondos"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                        <i class="material-icons">arrow_back</i> Volver
                    </button>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet">
                <h4 class="mdl-typography--text-right">
                    <button type="submit"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                        <i class="material-icons">save</i> Guardar fondo
                    </button>
                </h4>
            </div>
        </div>
    </div>
</form>
<div class="ui basic modal" id="modalAlertPlanillaFile">
	<div class="ui icon header">
		<i class="archive icon"></i>
		Aviso
	</div>
	<div class="content">
		<p>No estas subiendo un archivo tipo Movilidad. Continuar de todas formas?</p>
	</div>
	<div class="actions">
		<div class="ui red basic cancel inverted button">
			<i class="remove icon"></i>
			No
		</div>
		<div class="ui green ok inverted button">
			<i class="checkmark icon"></i>
			Yes
		</div>
	</div>
</div>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var dataSourceListadoFondoDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/fondos/wsg/procesos-registro-fondo/lista-fondo-detalle/",
                dataType: "jsonp",
                type: 'post'
            }
        },
        pageSize: 40,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "id",
                fields: {
                    motivo: {
                        type: "string",
                        editable: false
                    },
                    monto: {
                        type: "enums",
                        editable: false
                    }
                }
            }
        }
    });

    var dataSourceListadoFondoReposicionDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/fondos/wsg/procesos-registro-fondo/lista-fondo-reposicion-detalle/",
                dataType: "jsonp",
                type: 'post'
            }
        },
        pageSize: 40,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "id",
                fields: {
                    motivo: {
                        type: "string",
                        editable: false
                    },
                    monto: {
                        type: "enums",
                        editable: false
                    }
                }
            }
        }
    });

    var grid = $("#gridListadoFondoDetalle").kendoGrid({
        dataSource: dataSourceListadoFondoDetalle,
        height: 480,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        columns: [{
            field: "&nbsp;",
            width: "50px",
            template: "#= tool #",
            sortable: false
        }, {
            field: "motivo",
            title: 'Motivo',
            width: '700px'
        }, {
            field: "monto",
            title: 'Monto',
            width: '150px'
        }],
        dataBound: function() {
            UpdateMDL();
            $('.RF_linkQuitarItem').click(function(e) {
                e.preventDefault();
                _urlPost = $(this).attr('href');
                _idItem = $(this).data('iditem');
                _dataPost = {
                    idItem: _idItem
                };

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea quitar este Item?.',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: _urlPost,
                                    data: _dataPost
                                }).done(function(jsn) {
                                    dataSourceListadoFondoDetalle.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.RF_linkEditarItem').click(function(e) {
                e.preventDefault();

                _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Editar item',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/fondos/wsg/procesos-registro-fondo/contenido-editar-item-registro-fondo/',
                        datos: {
                            idItem: _idItem
                        },
                        frmAjx: {
                            idFrm: '#RF_frmRegistroFondoEditarItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.RF_iptMotivoEdit !== undefined &&
                                        data.error.RF_iptMotivoEdit != '') {
                                        SetErrMDL('#RF_iptMotivoEdit', false);
                                    }
                                    if (data.error.RF_iptMontoEdit !== undefined &&
                                        data
                                        .error.RF_iptMontoEdit != '') {
                                        SetErrMDL('#RF_iptMontoEdit', false);
                                    }
                                    if (data.error.error_valor_ingresado !==
                                        undefined && data.error
                                        .error_valor_ingresado !=
                                        '') {
                                        alert(data.error.error_valor_ingresado);
                                    }
                                }
                                if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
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

        }
    }).data("kendoGrid");

    var grid = $("#gridListadoFondoReposicionDetalle").kendoGrid({
        dataSource: dataSourceListadoFondoReposicionDetalle,
        height: 480,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        columns: [{
            field: "&nbsp;",
            width: "50px",
            template: "#= tool #",
            sortable: false,
        }, {
            field: 'emisor',
            title: 'Emisor',
            //width: '700px',
            sortable: false,
        }, {
            field: 'motivo',
            title: 'Motivo',
            //width: '700px',
            sortable: false,
        }, {
            field: 'monto_simbolo',
            title: 'Monto',
            //width: '150px'
        }, {
            field: 'tipo_documento',
            title: 'Documento',
            //width: '150px'
        }],
        dataBound: function() {
            UpdateMDL();
            $('.RF_linkQuitarItem').click(function(e) {
                e.preventDefault();
                _urlPost = $(this).attr('href');
                _idItem = $(this).data('iditem');
                _dataPost = {
                    idItem: _idItem
                };

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea quitar este Item?.',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: _urlPost,
                                    data: _dataPost
                                }).done(function(jsn) {
                                    dataSourceListadoFondoReposicionDetalle
                                        .read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.RF_linkEditarItem').click(function(e) {
                e.preventDefault();

                _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Editar item',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/fondos/wsg/procesos-registro-fondo/contenido-editar-item-registro-fondo/',
                        datos: {
                            idItem: _idItem
                        },
                        frmAjx: {
                            idFrm: '#RF_frmRegistroFondoEditarItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.RF_iptMotivoEdit !== undefined &&
                                        data.error.RF_iptMotivoEdit != '') {
                                        SetErrMDL('#RF_iptMotivoEdit', false);
                                    }
                                    if (data.error.RF_iptMontoEdit !== undefined &&
                                        data
                                        .error.RF_iptMontoEdit != '') {
                                        SetErrMDL('#RF_iptMontoEdit', false);
                                    }
                                    if (data.error.error_valor_ingresado !==
                                        undefined && data.error
                                        .error_valor_ingresado !=
                                        '') {
                                        alert(data.error.error_valor_ingresado);
                                    }
                                }
                                if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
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

        }
    }).data("kendoGrid");

/*    $("#RF_iptArchivoJustificar").kendoUpload({
        async: {
            saveUrl: "/fondos/wsg/procesos-registro-fondo/cargar-justificacion/",
            removeUrl: "/fondos/wsg/procesos-registro-fondo/remover-justificacion/",
            autoUpload: true
        },
        multiple: false,
        showFileList: true,
        remove: onRemove,
        localization: {
            select: "Subir justificación"
        },
        select: function(e) {
            $.each(e.files, function(index, value) {
                if (value.extension != '.pdf' && value.extension != '.PDF' && value.extension !=
                    '.png' && value.extension != '.PNG' &&
                    value.extension != '.jpg' && value.extension != '.JPG' && value.extension !=
                    '.docx' && value.extension != '.DOCX' &&
                    value.extension != '.xlsx' && value.extension != '.XLSX') {
                    MainDialog({
                        tipo: 'alert',
                        titulo: 'Advertencia!',
                        contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .png, .jpg, .docx o .xlsx',
                        idDialog: '#BP_DialogAlert',
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogAceptar',
                                click: function() {
                                    console.log('hizo click en aceptar');
                                }
                            }
                        }
                    });
                    e.preventDefault();
                    return false;
                }
            });
        },
        success: function(e) {
            if (e.operation == 'upload') {
                if (e.response.status == 1) {
                    alert("Solo puede subir un máximo de 3MB en archivos.");
                } else if (e.response.status == 2) {
                    agregarArchivo();
                }
            } else if (e.operation == 'remove') {}
            
            if(e.XMLHttpRequest['response'] != ''){
            	
            	jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
            	
            	$("#RF_iptArchivoJustificar_Tmp").val(jsnFileName['file']);
            	$("#RF_iptArchivoJustificar_Name").val(jsnFileName['nombre']);
            	$("#RF_iptArchivoJustificar_Ext").val(jsnFileName['extencion']);
            	
            }
        }
    });
    
    function onRemove(e) {
    	
    	var files = e.files;
    	
    	$("#RD_iptArchivoTmp").val('');
    	$("#RD_iptArchivoNombreUpload").val('');
    	$("#RD_iptArchivoExtUpload").val('');
    	
    }
*/

	SubirArchivosTemporales($("#RF_iptArchivoJustificar"), 0);		// Filtros -> 0: sin filtro, 1 : filtro de imagenes, 2: filtro de archivos

    function agregarArchivo() {
        $.ajax({
            method: 'POST',
            url: '/fondos/wsg/procesos-registro-fondo/agregar-justificacion',
            data: {

            }
        }).done(function(jsn) {
            if (jsn.status == 1) {
                console.log(jsn.error);
                if (jsn.error.error_falta_archivo !== undefined && jsn.error.error_falta_archivo !=
                    '') {
                    alert(jsn.error.error_falta_archivo);
                }
                if (jsn.error.maxSize !== undefined && jsn.error.maxSize != '') {
                    alert(jsn.error.maxSize);
                }
            } else if (jsn.status == 2) {
                $(".k-upload-files > li").remove();

                $('#cntArchivosCargados').load(
                    '/fondos/wsg/procesos-registro-fondo/cargar-lista-archivos', {},
                    function(response, status, xhr) {
                        if (status == 'success') {
                            UpdateMDL();
                        }
                    });
            }
        });
    }

    $(document).on('click', '.RD_btnBorrarArchivo', function(e) {
        e.preventDefault();
        var _archivo = $(this).data('nombrearchivo');
        MainDialog({
            tipo: 'confirm',
            titulo: '¡Confirmar!',
            contenido: 'Esta por eliminar el archivo. ¿Desea procesar la acción?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/fondos/wsg/procesos-registro-fondo/borrar-justificacion',
                            data: {
                                archivo: _archivo
                            }
                        }).done(function(jsn) {
                            $('#cntArchivosCargados').load(
                                '/fondos/wsg/procesos-registro-fondo/cargar-lista-archivos'
                            );
                        });
                    }
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogCancelar'
                }
            }
        });
    });

    $(document).on('click', '.RD_btnBorrarGlosa', function(e) {
        e.preventDefault();

        var _glosa = $(this).data('codigoglosa');

        MainDialog({
            tipo: 'confirm',
            titulo: '¡Confirmar!',
            contenido: 'Esta por eliminar esta descripción. ¿Desea continuar?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/documentos/wsg/procesos-registro-documento/borrar-glosa',
                            data: {
                                glosa: _glosa
                            }
                        }).done(function(jsn) {
                            $('#cntGlosaAdjuntarDocumento').load(
                                '/documentos/wsg/procesos-registro-documento/cargar-lista-glosas'
                            );
                        });
                    }
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogCancelar'
                }
            }
        });
    });

    $("#nojustificacion").on('change', function() {
        if ($(this).is(':checked')) {
            $('#div_RF_iptArchivoJustificar').fadeOut();
            $('#div_cntArchivosCargados').fadeOut();
            $('#div_nojustificacion').fadeIn();
        } else {
            $('#div_RF_iptArchivoJustificar').fadeIn();
            $('#div_cntArchivosCargados').fadeIn();
            $('#div_nojustificacion').fadeOut();
        }
    });

    var startPage = function() {
        $('#RF_btnAdjuntarDocumento').hide();
        $('#gridListadoFondoReposicionDetalle').hide();
        $('#div_nojustificacion').fadeOut();

        document.getElementsByClassName('k-dropzone')[0].classList.add('mdl-typography--text-center');
        document.getElementsByClassName('k-button k-upload-button')[0].style.margin = '0';

        document.querySelectorAll('input[type=radio][name="RF_iptTipoSolicitudFondo"]').forEach(
            tipoSolicitud => tipoSolicitud.addEventListener('change', function(e) {
                console.log(tipoSolicitud.value);
                if (tipoSolicitud.value == 1) { // Programado
                    // Resetea el contador a 0
                    $("#contador").html(0);
                    // Resetea los campos
                    RtrMDL('#RF_iptMotivoCabecera');
                    RtrMDL('#RF_iptPrioridad-1');
                    RtrMDL('#RF_iptPrioridad-2');
                    // Desabilita los campos
                    SetDsblMDL('#RF_iptPrioridad-1', false);
                    SetDsblMDL('#RF_iptPrioridad-2', false);
                    SetDsblMDL('#RF_iptMotivoCabecera', false);
                    // Habilita el campo
                    ClsDsblMDL('#RF_iptPeriodoSemana', false);

                    $('#div_RF_iptMonto').show();
                    $('#gridListadoFondoDetalle').show();
                    $('#gridListadoFondoReposicionDetalle').hide();
                    $('#RF_btnAdjuntarDocumento').hide();
                    $('#RF_btnAgregarItem').show();
                    $('#div_RF_iptMotivo').removeClass('mdl-cell--9-col mdl-cell--6-col-tablet');
                    $('#div_RF_iptMotivo').addClass('mdl-cell--7-col mdl-cell--12-col-tablet');
                    $('#div_RF_iptAgregarItemSustento').removeClass(
                        'mdl-cell--3-col mdl-cell--2-col-tablet'
                    );
                    $('#div_RF_iptAgregarItemSustento').addClass(
                        'mdl-cell--2-col mdl-cell--3-col-tablet'
                    );
                } else if (tipoSolicitud.value == 2) { //Inmediato
                    // Habilita los campos
                    ClsDsblMDL('#RF_iptPrioridad-1', false);
                    ClsDsblMDL('#RF_iptPrioridad-2', false);

                    $('input[name="RF_iptPrioridad"]').click(function(e) {
                        // Habilita el campo
                        ClsDsblMDL('#RF_iptMotivoCabecera', false);
                        // Desabilita el campo
                        SetDsblMDL('#RF_iptPeriodoSemana', false);
                        // Código para el contador de caracteres
                        $(document).on('keyup', function(e) {
                            var contador = $("#RF_iptMotivoCabecera").val().length;
                            $("#contador").html(contador);
                        });

                    });

                    $('#div_RF_iptMonto').show();
                    $('#gridListadoFondoDetalle').show();
                    $('#gridListadoFondoReposicionDetalle').hide();
                    $('#RF_btnAdjuntarDocumento').hide();
                    $('#RF_btnAgregarItem').show();
                    $('#div_RF_iptMotivo').removeClass('mdl-cell--9-col mdl-cell--6-col-tablet');
                    $('#div_RF_iptMotivo').addClass('mdl-cell--7-col mdl-cell--12-col-tablet');
                    $('#div_RF_iptAgregarItemSustento').removeClass(
                        'mdl-cell--3-col mdl-cell--2-col-tablet'
                    );
                    $('#div_RF_iptAgregarItemSustento').addClass(
                        'mdl-cell--2-col mdl-cell--3-col-tablet'
                    );
                } else if (tipoSolicitud.value == 3) { //Reposición
                    //Resetea los campos
                    RtrMDL('#RF_iptMotivoCabecera');
                    RtrMDL('#RF_iptPrioridad-1');
                    RtrMDL('#RF_iptPrioridad-2');
                    //Deshabilita los campos
                    SetDsblMDL('#RF_iptPrioridad-1', false);
                    SetDsblMDL('#RF_iptPrioridad-2', false);
                    SetDsblMDL('#RF_iptPeriodoSemana', false);
                    //Habilita los campos
                    ClsDsblMDL('#RF_iptMotivoCabecera', false);
                    // Código para el contador de caracteres
                    $(document).on('keyup', function(e) {
                        var contador = $("#RF_iptMotivoCabecera").val().length;
                        $("#contador").html(contador);
                    });

                    $('#div_RF_iptMonto').hide();
                    $('#gridListadoFondoDetalle').hide();
                    $('#gridListadoFondoReposicionDetalle').show();
                    $('#RF_btnAdjuntarDocumento').show();
                    $('#RF_btnAgregarItem').hide();
                    $('#div_RF_iptMotivo').removeClass('mdl-cell--7-col mdl-cell--12-col-tablet');
                    $('#div_RF_iptMotivo').addClass('mdl-cell--9-col mdl-cell--6-col-tablet');
                    $('#div_RF_iptAgregarItemSustento').removeClass(
                        'mdl-cell--2-col mdl-cell--3-col-tablet'
                    );
                    $('#div_RF_iptAgregarItemSustento').addClass('mdl-cell--3-col mdl-cell--2-col-tablet');
                }
            })
        );

        $('#RF_btnAgregarItem').click(function(e) {
            e.preventDefault();

            var _RF_iptMotivo = $('#RF_iptMotivo').val();
            var _RF_iptMonto = $('#RF_iptMonto').val();

            $.ajax({
                method: 'POST',
                url: '/fondos/wsg/procesos-registro-fondo/agregar-item-fondo',
                data: {
                    RF_iptMotivo: _RF_iptMotivo,
                    RF_iptMonto: _RF_iptMonto
                }
            }).done(function(jsn) {
                var rsp = $.parseJSON(jsn);

                if (rsp.status == 2) {
                    var dataMsjAgregarItem = {
                        message: 'El item ha sido Agregado correctamente!'
                    };
                    var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

                    mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

                    RtrMDL('#RF_iptMotivo', false);
                    RtrMDL('#RF_iptMonto', false);

                    dataSourceListadoFondoDetalle.read();
                } else if (rsp.status == 1) {
                    if (rsp.error.RF_iptMotivo !== undefined && rsp.error.RF_iptMotivo != '') {
                        SetErrMDL('#RF_iptMotivo', false);
                    }
                    if (rsp.error.RF_iptMonto !== undefined && rsp.error.RF_iptMonto != '') {
                        SetErrMDL('#RF_iptMonto', false);
                    }
                    if (rsp.error.error_valor_ingresado !== undefined && rsp.error
                        .error_valor_ingresado != '') {
                        alert(rsp.error.error_valor_ingresado);
                    }
                }
            });
        });

        $('#RF_frmRegistroFondo').ajaxForm({
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    if (data.error.RF_iptPrioridad !== undefined && data.error.RF_iptPrioridad !=
                        '') {
                        alert('Ingrese una prioridad');
                    }
                    if (data.error.RF_iptMotivoCabecera !== undefined && data.error
                        .RF_iptMotivoCabecera != '') {
                        SetErrMDL('#RF_iptMotivoCabecera', false);
                    }
                    if (data.error.RF_iptMotivoCabecera_2 !== undefined && data.error
                        .RF_iptMotivoCabecera_2 != '') {
                        SetErrMDL('#RF_iptMotivoCabecera', false);
                    }
                    if (data.error.RF_iptLocalidad !== undefined && data.error.RF_iptLocalidad !=
                        '') {
                        SetErrMDL('#RF_iptLocalidad', false);
                    }
                    if (data.error.RF_iptEmpresaArea !== undefined && data.error
                        .RF_iptEmpresaArea !=
                        '') {
                        SetErrMDL('#RF_iptEmpresaArea', false);
                    }
                    if (data.error.RF_iptPeriodoSemana !== undefined && data.error
                        .RF_iptPeriodoSemana != '') {
                        SetErrMDL('#RF_iptPeriodoSemana', false);
                    }
                    if (data.error.error_semana_programacion !== undefined && data.error
                        .error_semana_programacion != '') {
                        alert(data.error.error_semana_programacion);
                    }
                    if (data.error.RF_iptTipoPago !== undefined && data.error.RF_iptTipoPago !=
                        '') {
                        SetErrMDL('#RF_iptTipoPago', false);
                    }
                    if (data.error.RF_iptFormaPago !== undefined && data.error.RF_iptFormaPago !=
                        '') {
                        SetErrMDL('#RF_iptFormaPago', false);
                    }
                    if (data.error.RF_iptTipoMoneda !== undefined && data.error.RF_iptTipoMoneda !=
                        '') {
                        SetErrMDL('#RF_iptTipoMoneda', false);
                    }
                    if (data.error.listaFondoDetalle !== undefined && data.error
                        .listaFondoDetalle !=
                        '') {
                        alert('Ingrese al menos un item al fondo.');
                    }
                    if (data.error.RF_iptObservacionNoJustificacion !== undefined && data.error.RF_iptObservacionNoJustificacion != '') {
                        //alert('Ingrese al menos un documento como justificación del fondo.');
                        SetErrMDL('#RF_iptObservacionNoJustificacion', false); 
                        $("#error_RF_iptObservacionNoJustificacion").text(data.error.RF_iptObservacionNoJustificacion);
                        alert(data.error.RF_iptObservacionNoJustificacion);
                    }
                }
                if (data.status == 2) {
                    location.href = '/#fondos/listado-fondos';
                }
            }
        });

        $('#RF_btnVolverListadoFondos').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/listado-fondos';
        });

        $('#RF_btnAdjuntarDocumento').click(function(e) {
            e.preventDefault();
            var _idItem = $(this).data('iditem');
            var _fondoIdSemanaProgramacionItem = $(this).data('fondoidsemanaprogramacionitem');
            var _localidad = $('#RF_iptLocalidad').val();
            var _area = $('#RF_iptEmpresaArea').val();
            var _formaPago = $('#RF_iptFormaPago').val();
            var _tipoPago = $('#RF_iptTipoPago').val();
            var _moneda = $('#RF_iptTipoMoneda').val();
            var _tipoFondo = $('#RF_iptTipoSolicitudFondo-3').val();
            var _motivo = $('#RF_iptMotivo').val();
            var _empresa = $('#RF_iptEmpresa').val();
            var _idFondoTemporal = $('#RF_iptIdFondoTemporal').val();
            var _semanaProgramacion = $('#RF_iptSemanaProgramacion').val();
            var _idPeriodoSemanaAdjunto = $('#RF_iptPeriodoSemanaAdjunto').val();

            //Crearemos un fondo en estado -1, significa que es temporal hasta subir todos los documentos
            $.ajax({
                type: 'POST',
                url: '/fondos/wsg/procesos-registro-fondo/guardar-fondo-temporal',
                data: {
                    RF_iptTipoSolicitudFondo: _tipoFondo,
                    RF_iptLocalidad: _localidad,
                    RF_iptEmpresaArea: _area,
                    RF_iptFormaPago: _formaPago,
                    RF_iptTipoPago: _tipoPago,
                    RF_iptTipoMoneda: _moneda,
                    RF_iptMotivo: _motivo,
                    RF_iptEmpresa: _empresa,
                    RF_iptIdFondoTemporal: _idFondoTemporal,
                    RF_iptSemanaProgramacion: _semanaProgramacion,
                    RF_iptPeriodoSemana: _idPeriodoSemanaAdjunto
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status == 1) { //Error porque no llenó los campos necesario
                        if (response.error.RF_iptLocalidad !== undefined && response.error
                            .RF_iptLocalidad != '') {
                            SetErrMDL('#RF_iptLocalidad', false);
                        }
                        if (response.error.RF_iptEmpresaArea !== undefined && response.error
                            .RF_iptEmpresaArea != '') {
                            SetErrMDL('#RF_iptEmpresaArea', false);
                        }
                        if (response.error.RF_iptFormaPago !== undefined && response.error
                            .RF_iptFormaPago != '') {
                            SetErrMDL('#RF_iptFormaPago', false);
                        }
                        if (response.error.RF_iptTipoPago !== undefined && response.error
                            .RF_iptTipoPago != '') {
                            SetErrMDL('#RF_iptTipoPago', false);
                        }
                        if (response.error.RF_iptTipoMoneda !== undefined && response.error
                            .RF_iptTipoMoneda != '') {
                            SetErrMDL('#RF_iptTipoMoneda', false);
                        }
                        if (response.error.RF_iptMotivo !== undefined && response.error
                            .RF_iptMotivo != '') {
                            SetErrMDL('#RF_iptMotivo', false);
                        }
                    } else if (response.status == 2) { //Lleno los campos necesarios
                        $('#RF_iptIdFondoTemporal').val(response.id_fondo_temporal);
                        $('#RF_iptSemanaProgramacion').val(response.semana_programacion);
                        $('#RF_iptPeriodoSemanaAdjunto').val(response.id_periodo_semana);
                        MainDialog({
                            tipo: 'prompt',
                            titulo: 'Adjuntar documento',
                            tipoContenido: 'ajax',
                            idDialog: '#BP_DialogPromptXlarge',
                            contenido: {
                                url: '/fondos/wsg/procesos-modificar-fondo/contenido-adjuntar-documento-rendicion/',
                                datos: {
                                    idFondoTemporal: $('#RF_iptIdFondoTemporal')
                                        .val(),
                                    semanaProgramacion: $(
                                            '#RF_iptSemanaProgramacion')
                                        .val(),
                                    idPeriodoSemana: $(
                                            '#RF_iptPeriodoSemanaAdjunto')
                                        .val(),
                                    area: _area,
                                    localidad: _localidad,
                                    moneda: _moneda,
                                    formaPago: _formaPago,
                                    tipoPago: _tipoPago,
                                    motivo: _motivo,
                                },
                                frmAjx: {
                                    idFrm: '#MF_frmAdjuntarDocumento',
                                    success: function(data) {
                                    	let _nameEmpresa = $("#RD_iptNameEmpresa").val();
                                    	let _nameLocalidad = $("#RD_iptNameLocalidad").val();
                                    
                                     ClsErrMDL('#RD_iptMovilidadIdTrabajador', false);
                                     ClsErrMDL('#RD_iptMovilidadNombreTrabajador', false);
                                     ClsErrMDL('#RD_iptMovilidadAreaTrabajador', false);
                                     ClsErrMDL('#RD_iptMovilidadCargoTrabajador', false);
														
														if (data.status == 1) {
															if (data.error.RD_iptEmpresa !== undefined && data.error.RD_iptEmpresa != '') {
																SetErrMDL('#RD_iptEmpresa',false);
															}
															if (data.error.RD_iptEmpresaArea !== undefined && data.error.RD_iptEmpresaArea != '') {
																SetErrMDL('#RD_iptEmpresaArea',false);
															}
															if (data.error.RD_iptLocalidad !== undefined && data.error.RD_iptLocalidad != '') {
																SetErrMDL('#RD_iptLocalidad',false);
															}
															if (data.error.RD_iptClaseDocumento !== undefined && data.error.RD_iptClaseDocumento != '') {
																SetErrMDL('#RD_iptClaseDocumento',false);
															}
															if (data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento != '') {
																SetErrMDL('#RD_iptTipoDocumento',false);
															}
															if (data.error.RD_iptTipoMotivo !== undefined && data.error.RD_iptTipoMotivo != '') {
																SetErrMDL('#RD_iptTipoMotivo',false);
															}
															if (data.error.RD_iptFechaRecepcion !== undefined && data.error.RD_iptFechaRecepcion != '') {
																SetErrMDL('#RD_iptFechaRecepcion',true, true);
															}
															if (data.error.RD_iptNumeroIdentidadRemitente !== undefined && data.error.RD_iptNumeroIdentidadRemitente !='') {
																SetErrMDL('#RD_iptNumeroIdentidadRemitente',false);
															}
															if (data.error.RD_iptSerieDocumento !== undefined && data.error.RD_iptSerieDocumento != '') {
																SetErrMDL('#RD_iptSerieDocumento',false);
															}
															if (data.error.RD_iptNumeroDocumento !== undefined && data.error.RD_iptNumeroDocumento != '') {
																SetErrMDL('#RD_iptNumeroDocumento',false);
															}
															if (data.error.RD_iptNumeroSuministroDocumento !== undefined && data.error.RD_iptNumeroSuministroDocumento !='') {
																SetErrMDL('#RD_iptNumeroSuministroDocumento',false);
															}
															if (data.error.RD_iptNumeroReciboDocumento !== undefined && data.error.RD_iptNumeroReciboDocumento !='') {
																SetErrMDL('#RD_iptNumeroReciboDocumento',false);
															}
															if (data.error.RD_iptFechaEmision !== undefined && data.error.RD_iptFechaEmision != '') {
																SetErrMDL('#RD_iptFechaEmision',true, true);
															}
															if (data.error.RD_iptFechaVencimiento !== undefined && data.error.RD_iptFechaVencimiento != '') {
																SetErrMDL('#RD_iptFechaVencimiento',true, true);
															}
															if (data.error.RD_iptFechaVencimientoOrden !== undefined && data.error.RD_iptFechaVencimientoOrden != '') {
																SetErrMDL('#RD_iptFechaVencimientoOrden',true, true);
															}
															if (data.error.RD_ipPeriodoFacturacionDocumento !== undefined && data.error.RD_ipPeriodoFacturacionDocumento !='') {
																SetErrMDL('#RD_ipPeriodoFacturacionDocumento',false);
															}
															if (data.error.RD_iptReferencia !== undefined && data.error.RD_iptReferencia != '') {
																SetErrMDL('#RD_iptReferencia',false);
															}
															if (data.error.RD_iptTipoMoneda !== undefined && data.error.RD_iptTipoMoneda != '') {
																SetErrMDL('#RD_iptTipoMoneda',false);
															}
															if (data.error.RD_iptImporte !== undefined && data.error.RD_iptImporte != '') {
																SetErrMDL('#RD_iptImporte', false);
															}
															if (data.error.RD_iptTipoPago !== undefined && data.error.RD_iptTipoPago != '') {
																SetErrMDL('#RD_iptTipoPago', false);
															}
															if (data.error.RD_iptFormaPago !== undefined && data.error.RD_iptFormaPago != '') {
																SetErrMDL('#RD_iptFormaPago', false);
															}
															if (data.error.error_semana_programacion !== undefined && data.error.error_semana_programacion != '') {
																alert(data.error.error_semana_programacion);
															}
															if (data.error.RD_iptEstadoDocumento !== undefined && data.error.RD_iptEstadoDocumento != '') {
																SetErrMDL('#RD_iptEstadoDocumento',false);
															}
															if (data.error.RD_iptContiene !== undefined && data.error.RD_iptContiene != '') {
																SetErrMDL('#RD_iptContiene',false);
															}
															if (data.error.RD_iptObservacion !== undefined && data.error.RD_iptObservacion != '') {
																SetErrMDL('#RD_iptObservacion', false);
															}
															if (data.error.listaDocumentoDetalle !== undefined && data.error.listaDocumentoDetalle != '') {
																alert(data.error.listaDocumentoDetalle);
															}
															if (data.error.error_falta_archivo !== undefined && data.error.error_falta_archivo != '') {
																alert(data.error.error_falta_archivo);
															}
															if (data.error.error_documento_existente !== undefined && data.error.error_documento_existente != '') {
																alert(data.error.error_documento_existente);
															}
															if(data.error.RD_iptMovilidadIdTrabajador !== undefined && data.error.RD_iptMovilidadIdTrabajador != ''){
																SetErrMDL('#RD_iptMovilidadIdTrabajador', false);
																SetErrMDL('#RD_iptMovilidadNombreTrabajador', false);
																SetErrMDL('#RD_iptMovilidadAreaTrabajador', false);
																SetErrMDL('#RD_iptMovilidadCargoTrabajador', false);
																
																$('#RD_InfoMovilidadDniTrabajador').transition({
																	animation: "flash"
																});
																$('#RD_InfoMovilidadDniTrabajador').transition({
																	animation: "glow"
																});
															}
														} else if (data.status == 2) {
															
															if(data.alert !== null){
																
																if(data.alert.error_falta_archivo !== undefined && data.alert.error_falta_archivo != ''){
																	$.toast({
																		class: 'warning',
																		displayTime: 5000,
																		position: 'top attached',
																		title: 'Aviso',
																		message: data.alert.error_falta_archivo
																	});
																}
																
															}
															
															//console.log('success');
															dataSourceListadoFondoDetalle.read();
															dataSourceListadoFondoReposicionDetalle.read();
															RtrMDL('#RF_iptMotivo');
														}
											
                                    }
                                },
                                success: function() {
                                    UpdateMDL();
                                }
                            },
                            botones: {
                                aceptar: {
                                    idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                                    texto: 'Registrar',
                                    visible: true,
                                },
                                cancelar: {
                                    idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                                    texto: 'Cerrar'
                                }
                            }
                        });
                    }
                },
            });
        });
    }
    
    //------------------------------------------------------------------------------------------------------------------------------------------------//
    
    
function SubirArchivosTemporales(input, type){   // Recibe el input file y las filtraciones de archivo
	
	var extensions = [
		[],									// Valor "0" Sin filtros que acepte cualquier tipo de archivos
		[".jpg",".png", ".jpeg"],			// Valor "1" Filtro Extensiones Imagenes
		[".pdf", ".xml", ".doc", ".xlsx"]	// Valor "2" Filtro Extensiones Archivos
	];
	
	const id = input.attr('id');
	
	input.kendoUpload({
		async: {
			saveUrl: "/main/wsg/procesos-subir-archivos/cargar-archivos/",				// Ruta donde se procesa y se carga el archivo
			removeUrl: "/main/wsg/procesos-subir-archivos/remover-archivos/",				// Ruta donde se remueve el archivo
			autoUpload: true                    
		},
		validation: {
			allowedExtensions: extensions[type],	// Extensiones permitidos segun el valor de la variable "type"
		},
		multiple: true,
		dropZone: input.parent(),
		localization: {
			select: "Seleccione o arrastre aquí el archivo a actualizar.",
			uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.",
			invalidFileExtension: "Error, Subir archivos con las siguientes extensiones: "+extensions[type],
			uploadSuccess: "Se cargó con exito."
		},
		error: function(e){
			console.log('error');
		},
		select: function(e){
			console.log(e);
		},
		remove: function(e){

			 let _fileArchivoNombreUpload = $('#'+id+'_Name').val().split(',');
			 let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
			 let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
			 
			 let indice = _fileArchivoNombreUpload.indexOf(e.files[0].name);
			 
			 _fileArchivoNombreUpload.splice(indice, 1);
			 _fileArchivoExtUpload.splice(indice, 1);
			 _fileArchivoTmp.splice(indice, 1);
			 
			 $('#'+id+'_Name').val(_fileArchivoNombreUpload);
			 $('#'+id+'_Ext').val(_fileArchivoExtUpload);
			 $('#'+id+'_File').val(_fileArchivoTmp);
			 
			 console.log('remove');
			 
		},
		upload: function(e){
			console.log('upload');
		},
		complete: function(e){
			console.log('complete');
		},
		success: function (e){
			
			if(e.operation === 'upload'){
				
				jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);

				//-------------------------------------------------Nombres----------------------------------------------------------------------------------//
				
				var _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
				
				(_fileArchivoNombreUpload != '') ? _fileArchivoNombreUpload.push(jsnFileName['nombre']) : _fileArchivoNombreUpload = jsnFileName['nombre'];
				
				$('#'+id+'_Name').val(_fileArchivoNombreUpload);
				
				//-------------------------------------------------Extensiones-------------------------------------------------------------------------------//
				
				var _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
				
				(_fileArchivoExtUpload != '') ? _fileArchivoExtUpload.push(jsnFileName['extencion']) : _fileArchivoExtUpload = jsnFileName['extencion'];
				
				$('#'+id+'_Ext').val(_fileArchivoExtUpload);
				
				//--------------------------------------------------Archivos--------------------------------------------------------------------------------//
				
				var _fileArchivoTmp = $('#'+id+'_File').val().split(',');
				
				(_fileArchivoTmp != '') ? _fileArchivoTmp.push(jsnFileName['file']) : _fileArchivoTmp = jsnFileName['file'];
				
				$('#'+id+'_File').val(_fileArchivoTmp);
				
				//------------------------------------------------------------------------------------------------------------------------------------------//
				
				$.toast({
					class: 'success',
					showIcon: 'check',
					message: '<small>'+e.files[0].name+'</small>',
					showProgress: 'bottom',
					classProgress: 'black'
				});
			}
			
			if(e.operation === 'remove'){
				
				$.toast({
					class: 'warning',
					showIcon: 'trash',
					message: '<small>'+e.files[0].name+'</small>',
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			console.log('success');
			
		}
	});
	
	$(".k-dropzone").hide(); // ocultar la dropzone donde se sube los archivos, esto se usa cuando tenemos el diseño de semantic.
}
    
    
    
    
    
</script>
<?php } else { ?>
<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>Registre sus fondos en la nueva empresa.</h4>
    </div>
</div>
<script type="text/javascript">
    var startPage = function() {}
</script>
<?php } ?>