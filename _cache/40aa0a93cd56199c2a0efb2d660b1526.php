<?php if (!$verDocumento) { ?>
<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>El Documento no puede ser mostrado, porque no pertenece a su empresa.</h4>
    </div>
</div>
<script type="text/javascript">
    var startPage = function() {
    	// -------------- Datos Session - Modulo ---------------------- //
  		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
  		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
  		$("#Session_Modulo").text('<?= $SessionModulo ?>');
  		
    }
</script>
<?php } elseif ($rsDcnDocumento['dcu_version'] == 1) { ?>
<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>El Documento no puede ser mostrado en esta sección</h4>
    </div>
</div>
<script type="text/javascript">
    var startPage = function() {
    	// -------------- Datos Session - Modulo ---------------------- //
  		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
  		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
  		$("#Session_Modulo").text('<?= $SessionModulo ?>');
    }
</script>
<?php } else { ?>
<div class="mdl-grid mdl-grid--no-margin_ext">

    <style>
        fieldset {
            margin-bottom: 16px !important;
        }
        
	.k-widget{
		width: 100%;
	}

    </style>

    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-left">
            <?php if ($rsCondicionEliminar == true) { ?>
            	<?php if ($rsPropietario == true) { ?>
            	<button type="button"
                	class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                	id="VD_btnEliminarDocumento"><i class="material-icons">delete</i> Eliminar Documento</button>
            	<?php } ?>
            <?php } ?>

            <?php if ($rsDcnDocumento['dcu_cdo_id'] != constant('ID_CLASIFICACION_NOTAS')) { ?>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VD_btnAdjuntarNotas"><i class="material-icons">remove_red_eye</i> Ver notas</button>
            <?php } ?>
            
            
            <?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR_PLANTA')) { ?>
            	
            	<button type="button"
                	class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                	id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
                
                
            <?php } ?>

            <?php if (($rsPropietario == true)) { ?>
	            <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO')) { ?> <!-- ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO = 11 -> Si el documento es del tipo "Recibo por honorario electrónico" -->
	            <button type="button"
	                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
	                id="VD_btnEditarDocumento"><i class="material-icons">edit</i> Editar</button>
	            <?php } else { ?>
		            <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 1) { ?>  <!-- Si el documento en el regimen está en estado ninguno (1)-->
		            <button type="button"
		                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
		                id="VD_btnEditarDocumento"><i class="material-icons">edit</i> Editar</button>
		            <?php } ?>
            	<?php } ?>
            <?php } else { ?>
	            <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 1 && $rsCondicionEditor == true) { ?>
	            <button type="button"
	                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
	                id="VD_btnEditarDocumento"><i class="material-icons">edit</i> Editar</button>
	            <?php } ?>
            <?php } ?>

            <?php if ($rsDcnDocumento['dcu_tdo_id'] == 3) { ?>
            	<?php if ($rsPropietario) { ?>
            	<button type="button"
	                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
    	            id="LD_linkRegularizarDocumento"><i class="material-icons">note_add</i> Regularizar Documento</button>
            	<?php } ?>
            <?php } ?>

            <?php if ($rsCondicionFormateo == true) { ?>
            	<?php if ($PermisoFormatear == 1) { ?>
            	<button type="button"
                	class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                	id="VD_btnFormatearDocumento"><i class="exclamation triangle icon"></i> Formatear Documento</button>
            	<?php } ?>
            <?php } ?>

            <?php if (($rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] != '')) { ?>
            <button id="saveButtonXML"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i
                    class="material-icons">save</i> Guardar documento</button>
            <form class="" name="frm" id="RD_frmDocumento"
                action="/documentos/wsg/procesos-registro-documento/actualizar-documento" method="post">
                <input type="hidden" id="RD_iptTipoDocumento" name="RD_iptTipoDocumento">
                <input type="hidden" id="dcu_id" name="dcu_id" value="<?= $rsDcnDocumento['dcu_id'] ?>">
                <input type="hidden" name="RD_iptJsonDocumento" id="RD_iptJsonDocumento" value="" />

                <?php if (($rsPropietario == true)) { ?>
                <input name="RD_iptDocumentoXml" id="RD_iptDocumentoXml" type="file">
                <?php } ?>

                <!--Factura electrónica-->
                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_ELECTRONICA')) { ?>
                <input type="hidden" id="RD_iptEmpresa" name="RD_iptEmpresa">
                <input type="hidden" id="RD_iptNombreDocumento" name="RD_iptNombreDocumento">
                <input type="hidden" id="RD_iptNumeroIdentidadRemitente" name="RD_iptNumeroIdentidadRemitente">
                <input type="hidden" id="RD_iptNombreRemitente" name="RD_iptNombreRemitente">
                <input type="hidden" id="RD_iptDireccionRemitente" name="RD_iptDireccionRemitente">
                <input type="hidden" id="RD_iptEstadoRemitente" name="RD_iptEstadoRemitente">
                <input type="hidden" id="RD_iptCondicionRemitente" name="RD_iptCondicionRemitente">
                <input type="hidden" id="RD_iptSerieDocumento" name="RD_iptSerieDocumento">
                <input type="hidden" id="RD_iptNumeroDocumento" name="RD_iptNumeroDocumento">
                <input type="hidden" id="RD_iptFechaEmision" name="RD_iptFechaEmision">
                <input type="hidden" id="RD_iptFechaVencimiento" name="RD_iptFechaVencimiento">
                <input type="hidden" id="RD_iptTipoMoneda" name="RD_iptTipoMoneda">
                <input type="hidden" id="RD_iptImporte" name="RD_iptImporte">
                <?php } ?>
                <!--Recibo honorario electrónico-->
                <?php if (($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO'))) { ?>
                <input type="hidden" id="RD_iptEmpresa" name="RD_iptEmpresa">
                <input type="hidden" id="RD_iptNombreDocumento" name="RD_iptNombreDocumento">
                <input type="hidden" id="RD_iptNumeroIdentidadRemitente" name="RD_iptNumeroIdentidadRemitente">
                <input type="hidden" id="RD_iptNombreRemitente" name="RD_iptNombreRemitente">
                <input type="hidden" id="RD_iptDireccionRemitente" name="RD_iptDireccionRemitente">
                <input type="hidden" id="RD_iptEstadoRemitente" name="RD_iptEstadoRemitente">
                <input type="hidden" id="RD_iptCondicionRemitente" name="RD_iptCondicionRemitente">
                <input type="hidden" id="RD_iptSerieDocumento" name="RD_iptSerieDocumento">
                <input type="hidden" id="RD_iptNumeroDocumento" name="RD_iptNumeroDocumento">
                <input type="hidden" id="RD_iptFechaEmision" name="RD_iptFechaEmision">
                <input type="hidden" id="RD_iptFechaVencimiento" name="RD_iptFechaVencimiento">
                <input type="hidden" id="RD_iptReferencia" name="RD_iptReferencia">
                <input type="hidden" id="RD_iptTipoMoneda" name="RD_iptTipoMoneda">
                <input type="hidden" id="RD_iptImporte" name="RD_iptImporte">
                <?php } ?>
                <!--Nota de crédito electrónica / Nota de débito electrónica-->
                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA')) { ?>
                <input type="hidden" id="RD_iptEmpresa" name="RD_iptEmpresa">
                <input type="hidden" id="RD_iptNombreDocumento" name="RD_iptNombreDocumento">
                <input type="hidden" id="RD_iptNumeroIdentidadRemitente" name="RD_iptNumeroIdentidadRemitente">
                <input type="hidden" id="RD_iptNombreRemitente" name="RD_iptNombreRemitente">
                <input type="hidden" id="RD_iptDireccionRemitente" name="RD_iptDireccionRemitente">
                <input type="hidden" id="RD_iptEstadoRemitente" name="RD_iptEstadoRemitente">
                <input type="hidden" id="RD_iptCondicionRemitente" name="RD_iptCondicionRemitente">
                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA')) { ?>
                <input type="hidden" id="RD_iptTipoNotaCredito" name="RD_iptTipoNotaCredito">
                <?php } ?>
                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA')) { ?>
                <input type="hidden" id="RD_iptTipoNotaDebito" name="RD_iptTipoNotaDebito">
                <?php } ?>
                <input type="hidden" id="RD_iptSerieDocumento" name="RD_iptSerieDocumento">
                <input type="hidden" id="RD_iptNumeroDocumento" name="RD_iptNumeroDocumento">
                <input type="hidden" id="RD_iptFechaEmision" name="RD_iptFechaEmision">
                <input type="hidden" id="RD_iptTipoMoneda" name="RD_iptTipoMoneda">
                <input type="hidden" id="RD_iptImporte" name="RD_iptImporte">
                <?php } ?>
            </form>
            <?php } ?>

        </h4>
    </div>

    <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--6-col-phone">
        <h4 class="mdl-typography--text-right">
            <!--<?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
                <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnDescargarConstancia"> <i class="material-icons">get_app</i> Constancia de pago</button>
                <?php } ?>-->
            <button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnGuias" ><i class="material-icons">remove_red_eye</i> Guias de Remision</button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VD_btnDescargarXml" <?php if ($rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '') { ?> disabled
                <?php } ?>><i class="material-icons">get_app</i> Descargar xml</button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VD_btnVistaPrevia" <?php if ($rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '') { ?> disabled
                <?php } ?>><i class="material-icons">remove_red_eye</i> Vista Previa</button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VD_btnVolver"> <i class="material-icons">arrow_back</i>Volver</button>
        </h4>
    </div>

    <?php if ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO')) { ?>
    <div
        class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-left">
                    Documento N° <?= $rsDcnDocumento['dcu_id'] ?> &boxh; Serie: <label
                        id="label_iptSerieNumeroDocumento"><?= $rsDcnDocumento['dcu_serie_numero'] ?></label>
                    <?php if ($rsDcnDocumento['dcu_formateo'] == 1) { ?> <p style="color: orange; font-weight: bold;"> || EL
                        DOCUMENTO FUE FORMATEADO || <?php } ?></p>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-right">
                    <?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
                </h4>
            </div>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Emisor</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR RUC:</strong></small>
                    <p id="label_iptNumeroIdentidadRemitente"> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR NOMBRE:</strong></small>
                    <p id="label_iptNombreRemitente"> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
                    <p id="label_iptDireccionRemitente"> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR ESTADO:</strong></small></p>
                    <p id="label_iptEstadoRemitente"><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
                    <p id="label_iptCondicionRemitente"> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Cliente</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE RUC:</strong></small></p>
                    <p><?= $rsEmpresa['emp_ruc'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
                    <p><?= $rsEmpresa['emp_nombre'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
                    <p><?= $rsEmpresa['emp_direccion'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE AREA:</strong></small></p>
                    <p><?= $rsEmpresaArea['ema_area'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
                    <p><?= $rsLocalidad['loc_nombre'] ?></p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Documento</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA EMISIÓN:</strong></small></p>
                    <p id="label_iptFechaEmision"><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
                    <p id="label_iptFechaVencimiento"><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
                    <p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
                        (<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
                        <?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>TIPO DE PAGO:</strong></small></p>
                    <p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FORMA DE PAGO:</strong></small></p>
                    <p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE TOTAL:</strong></small></p>
                    <p id="label_importe_total"><?= $rsTipoMoneda['tim_simbolo'] ?>
                        <span><?= $rsDcnDocumento['dcu_importe'] ?></span>
                    </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NOTA CRÉDITO / DÉBITO:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') { ?> <p style="color: #2EA40C; font-weight: bold;">
                        CONTIENE
                        <?php } else { ?>
                    <p style="color: red; font-weight: bold;"> NO CONTIENE <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>LETRA / FACTURA NEGOCIABLE:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_MANUAL')) { ?>
                    <p style="color: red; font-weight: bold;"> NO APLICA </p>
                    <?php } else { ?>
                    <?php if ($rsDcnDocumento['dcu_contiene'] == 1) { ?>
                    <p style="color: red; font-weight: bold;"> NO CONTIENE </p>
                    <?php } elseif ($rsDcnDocumento['dcu_contiene'] == 2) { ?>
                    <p style="color: #2EA40C; font-weight: bold;"> LETRA </p>
                    <?php } elseif ($rsDcnDocumento['dcu_contiene'] == 3) { ?>
                    <p style="color: #2EA40C; font-weight: bold;"> FACTURA NEGOCIABLE </p>
                    <?php } ?>
                    <?php } ?>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>OBSERVACIONES:</strong></small>
                        <?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
                    <div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $rsDcnDocumento['dcu_observacion'] ?>"><?= $rsDcnDocumento['dcu_observacion'] ?></div>
                    <?php } else { ?>
                    <h6>- - -</h6>
                    <?php } ?>
                </div>
                
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>

                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_ELECTRONICA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO')) { ?>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>ESTADO SUNAT:</strong></small></p>
                    <p><?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '') { ?>
                        <?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1) { ?>
                    <p style="color: #2EA40C; font-weight: bold;"> <?php } else { ?>
                    <p style="color: red; font-weight: bold;"> <?php } ?>
                        <?= $rsDcnDocumentoSunat['dcs_consulta_xml_description'] ?></p> <?php } else { ?> No contiene.
                    <?php } ?>
                    </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>ESTADO CDR:</strong></small></p>
                    <p><?php if ($rsDcnDocumentoSunat['dcs_contenido_cdr_description'] != '') { ?>
                    <p style="color: #2EA40C; font-weight: bold;">
                        <?= $rsDcnDocumentoSunat['dcs_contenido_cdr_description'] ?>
                    </p> <?php } else { ?> - - - <?php } ?></p>
                </div>
                <?php } ?>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>ESTADO DEL DOCUMENTO:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
                    <p style="color: green; font-weight: bold;"> DOCUMENTO PAGADO</p>
                    <?php } else { ?>
                    <p style="color: red; font-weight: bold;"> DOCUMENTO NO PAGADO </p>
                    <?php } ?>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información adicional</legend>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA REGISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>HORA REGISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
                </div>
            </fieldset>

            <?php if ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Régimen</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>RÉGIMEN:</strong></small></p>
                    <p>DETRACCIÓN</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE NETEADO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
                </div>
            </fieldset>
            <?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Régimen</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>RÉGIMEN:</strong></small></p>
                    <p>RETENCIÓN</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NÚMERO PAGO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_nro_pago'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pago'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO NETEADO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
                </div>
            </fieldset>
            <?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Régimen</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>RÉGIMEN:</strong></small></p>
                    <p>PERCEPCIÓN</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_importe'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO INCREMENTADO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO NETEADO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
                </div>
            </fieldset>
            <?php } ?>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Archivos adjuntos</legend>
                <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <?php if (empty($rsDocumentoArchivo)) { ?>
                    <p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
                    <?php } else { ?>
                    <div class="mdl-grid mdl-grid--no-margin_ext">
                        <?php foreach ($rsDocumentoArchivo as $archivo) { ?>
                        <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
                                style="background-color: #FFF4D2;" <?php } ?>>
                                <center>
                                    <div class="primary-title">
                                        <?php if ($archivo['tia_nombre'] != '') { ?>
                                        <div class="primary-text">
                                            <u><strong><?= $archivo['tia_nombre'] ?>:
                                                    <?= $archivo['dca_codigo'] ?></strong></u>
                                            <?php if ($archivo['dca_observacion'] != '') { ?>
                                            <a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
                                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                                for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <?php } ?>
                                        <?php if (($archivo['dca_fecha_registro'] != '')) { ?>
                                        <strong><?= $archivo['dca_fecha_registro'] ?></strong>
                                        <?php } ?>
                                        <div class="secondary-text">
                                            <?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
                                        </div>
                                    </div>
                                    <!--<div class="supporting-text"></div>-->
                                    <div class="actions border-top">
                                        <div class="action-buttons">
                                            <a class="mdl-button mdl-js-button mdl-button--icon"
                                                href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
                                                data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
                                                <i class="material-icons">get_app</i>
                                            </a>
                                            <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
                                                data-idarchivo="<?= $archivo['dca_id'] ?>">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </div>
                                    </div>
                                </center>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </fieldset>

            <!--AQUI EMPIEZA PANTALLA NUEVA DE FRACCION-->

            <!--Primera Columna-->
            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></div>
                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 2) { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?> ( <?= $detraccion ?> %)
                </div>
                <?php } else { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00 ( 0.00 %)</div>
                <?php } ?>

                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 3) { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?></div>
                <?php } else { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00</div>
                <?php } ?>

            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total a pagar: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe_neto'] ?>
                </div>

            </div>

            <!--Segunda Columna-->
            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento">Vencimiento</label><br>
                <div class="ui input">
                    <input name="RR_iptVencimiento" class="mdl-textfield__input" id="RR_iptVencimiento" type="date">
                    <span class="mdl-textfield__error">Ingrese la fecha de vencimiento</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento"><i class="calendar icon"></i>Sm Nro</label><br>
                <div class="ui input">
                    <input type="text" class="mdl-textfield__input" name="RD_iptSem" id="RD_iptSem" disabled>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptPorcentaje">%</label><br>
                <div class="ui fluid input">
                    <input type="number" class="mdl-textfield__input" name="RR_iptPorcentaje" id="RR_iptPorcentaje">
                    <span class="mdl-textfield__error">Ingrese el porcentaje</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptInmporte">Importe</label><br>
                <div class="ui fluid input">
                    <input type="text" class="mdl-textfield__input" name="RR_iptInmporte" id="RR_iptInmporte">
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--6-col-tablet mdl-cell--12-col-phone"><br>
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnAgregarOrden">Agregar</button>
            </div>

            <!--Tercera Columna-->
            <div class="mdl-cell mdl-cell--12-col"
                style="border-top: 1px solid #0E30B3; border-bottom: 1px solid #0E30B3;">
                <div id="gridListadoDocumentoOrdenes" style="display: block;"></div>
                <div id="gridListadoDocumentoOrdenesPrevio" style=" display: none;"></div>
            </div><br>

            <!--Cuarta Columna-->
            <div class="mdl-cell mdl-cell--10-col mdl-cell--10-col-tablet mdl-cell--12-col-phone">
                <div>Saldo a pagar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $saldo ?></strong></div>
                <div>Saldo a fraccionar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?><input type="text"
                            style="border: 0; background-color: white;" name="RD_iptSaldoFracc" id="RD_iptSaldoFracc"
                            value="0.00" disabled></strong></div>

            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--12-col-phone">
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnGuardarOrden">Guardar Cambios</button>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet mdl-cell--12-col-phone">
                <hr>
            </div>

            <!--TERMINA LA PANTALLA NUEVA-->
        </div>

        <div id="ListadoItem"></div>
            
    </div>

    <div
        class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
            <div
                class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
                    cuentas</button>
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
                    cuentas</button>
            </div>
            <?php } ?>
			 
				<div id="seccion_data_adicional">
					<div>
                        <p><small><strong>Datos adicionales:</strong></small></p>
                        <div class="ui fluid blue icon button" onclick="modalActualizarInformacionOrden(<?= $rsDcnDocumento['dcu_id'] ?>);"><i class="plus icon"></i>Actualizar Información</div>
					</div>
					
					 <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	                <hr>
	            	</div>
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
                                    data-id="<?= $itemCuenta['dre_id'] ?>"
                                    title="Quitar la cuenta asignada">remove_circle_outline</i>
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

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($rsPersonaCreador['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $rsPersonaCreador['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $rsPersonaCreador['prs_nombres_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_paterno_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
                        <?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
                        <?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>

                <?php if (!empty($listaPersonaAcciones)) { ?>
                <?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $personaAccion['prs_nombres_format'] ?>
                            <?= $personaAccion['prs_apellido_paterno_format'] ?>
                            <?= $personaAccion['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
                        <?= $personaAccion['dca_fecha_registro_format'] ?> a las
                        <?= $personaAccion['dca_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>
                <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
    <div
        class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-left">
                    Documento N° <?= $rsDcnDocumento['dcu_id'] ?>
                    <?php if ($rsDcnDocumento['dcu_formateo'] == 1) { ?> <p style="color: orange; font-weight: bold;"> || EL
                        DOCUMENTO FUE FORMATEADO || <?php } ?></p>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-right">
                    <?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
                </h4>
            </div>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Emisor</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR RUC:</strong></small>
                    <p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR NOMBRE:</strong></small>
                    <p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
                    <p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR ESTADO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
                    <p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Cliente</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE RUC:</strong></small></p>
                    <p><?= $rsEmpresa['emp_ruc'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
                    <p><?= $rsEmpresa['emp_nombre'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
                    <p><?= $rsEmpresa['emp_direccion'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE AREA:</strong></small></p>
                    <p><?= $rsEmpresaArea['ema_area'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
                    <p><?= $rsLocalidad['loc_nombre'] ?></p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Documento</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA EMISIÓN:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
                    <p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
                        (<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
                        <?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>TIPO DE PAGO:</strong></small></p>
                    <p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FORMA DE PAGO:</strong></small></p>
                    <p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE TOTAL:</strong></small></p>
                    <p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NÚMERO SUMINISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_numero_suministro'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NÚMERO RECIBO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_numero_recibo'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>PERIODO FACTURACIÓN:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_periodo_facturacion'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>REFERENCIA:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_referencia'] != '') { ?> <?= $rsDcnDocumento['dcu_referencia'] ?> <?php } else { ?>
                        No
                        contiene. <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NOTA CRÉDITO / DÉBITO:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') { ?> <p style="color: #2EA40C; font-weight: bold;">
                        CONTIENE
                        <?php } else { ?>
                    <p style="color: red; font-weight: bold;"> NO CONTIENE <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>OBSERVACIONES:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
                    <div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $rsDcnDocumento['dcu_observacion'] ?>"><?= $rsDcnDocumento['dcu_observacion'] ?></div>
                    <?php } else { ?>
                    <h6>- - -</h6>
                    <?php } ?>
                </div>
                
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo_pago'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>ESTADO DEL DOCUMENTO:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
                    <p style="color: green; font-weight: bold;"> DOCUMENTO PAGADO</p>
                    <?php } else { ?>
                    <p style="color: red; font-weight: bold;"> DOCUMENTO NO PAGADO </p>
                    <?php } ?>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información adicional</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA REGISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>HORA REGISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Archivos adjuntos</legend>
                <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <?php if (empty($rsDocumentoArchivo)) { ?>
                    <p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
                    <?php } else { ?>
                    <div class="mdl-grid mdl-grid--no-margin_ext">
                        <?php foreach ($rsDocumentoArchivo as $archivo) { ?>
                        <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
                                style="background-color: #FFF4D2;" <?php } ?>>
                                <center>
                                    <div class="primary-title">
                                        <?php if ($archivo['tia_nombre'] != '') { ?>
                                        <div class="primary-text">
                                            <u><strong><?= $archivo['tia_nombre'] ?>:
                                                    <?= $archivo['dca_codigo'] ?></strong></u>
                                            <?php if ($archivo['dca_observacion'] != '') { ?>
                                            <a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
                                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                                for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
                                            <?php } ?>
                                        </div>
                                        <?php } ?>
                                        <?php if (($archivo['dca_fecha_registro'] != '')) { ?>
                                        <strong><?= $archivo['dca_fecha_registro'] ?></strong>
                                        <?php } ?>
                                        <div class="secondary-text">
                                            <?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
                                        </div>
                                    </div>
                                    <!--<div class="supporting-text"></div>-->
                                    <div class="actions border-top">
                                        <div class="action-buttons">
                                            <a class="mdl-button mdl-js-button mdl-button--icon"
                                                href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
                                                data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
                                                <i class="material-icons">get_app</i>
                                            </a>
                                            <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
                                                data-idarchivo="<?= $archivo['dca_id'] ?>">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </div>
                                    </div>
                                </center>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </fieldset>

            <!--AQUI EMPIEZA PANTALLA NUEVA DE FRACCION-->

            <!--Primera Columna-->
            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></div>
                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 2) { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?> ( <?= $detraccion ?> %)</div>
                <?php } else { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00 ( 0.00 %)</div>
                <?php } ?>

                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 3) { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?></div>
                <?php } else { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00</div>
                <?php } ?>

            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total a pagar: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_neto'] ?>
                </div>

            </div>

            <!--Segunda Columna-->
            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento">Vencimiento</label><br>
                <div class="ui input">
                    <input name="RR_iptVencimiento" class="mdl-textfield__input" id="RR_iptVencimiento" type="date">
                    <span class="mdl-textfield__error">Ingrese la fecha de vencimiento</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento"><i class="calendar icon"></i>Sm Nro</label><br>
                <div class="ui input">
                    <input type="text" class="mdl-textfield__input" name="RD_iptSem" id="RD_iptSem" disabled>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptPorcentaje">%</label><br>
                <div class="ui fluid input">
                    <input type="number" class="mdl-textfield__input" name="RR_iptPorcentaje" id="RR_iptPorcentaje">
                    <span class="mdl-textfield__error">Ingrese el porcentaje</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptInmporte">Importe</label><br>
                <div class="ui fluid input">
                    <input type="text" class="mdl-textfield__input" name="RR_iptInmporte" id="RR_iptInmporte">
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--6-col-tablet mdl-cell--12-col-phone"><br>
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnAgregarOrden">Agregar</button>
            </div>

            <!--Tercera Columna-->
            <div class="mdl-cell mdl-cell--12-col"
                style="border-top: 1px solid #0E30B3; border-bottom: 1px solid #0E30B3;">
                <div id="gridListadoDocumentoOrdenes" style="display: block;"></div>
                <div id="gridListadoDocumentoOrdenesPrevio" style=" display: none;"></div>
            </div><br>

            <!--Cuarta Columna-->
            <div class="mdl-cell mdl-cell--10-col mdl-cell--10-col-tablet mdl-cell--12-col-phone">
                <div>Saldo a pagar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $saldo ?></strong></div>
                <div>Saldo a fraccionar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?><input type="text"
                            style="border: 0; background-color: white;" name="RD_iptSaldoFracc" id="RD_iptSaldoFracc"
                            value="0.00" disabled></strong></div>

            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--12-col-phone">
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnGuardarOrden">Guardar Cambios</button>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet mdl-cell--12-col-phone">
                <hr>
            </div>

        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
            <div
                class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
                    cuentas</button>
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
                    cuentas</button>
            </div>
            <?php } ?>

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
                        <?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
                        <div class="actions">
                            <div class="action-icons">
                                <i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
                                    data-id="<?= $itemCuenta['dre_id'] ?>"
                                    title="Quitar la cuenta asignada">remove_circle_outline</i>
                                <i class="material-icons action-icon DA_btnEditarCuenta" role="button"
                                    data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
                                <i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
                                    data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                    <?php } else { ?>
                    <p>No hay cuentas agregadas al documento:</p>
                    <?php } ?>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($rsPersonaCreador['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $rsPersonaCreador['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $rsPersonaCreador['prs_nombres_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_paterno_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
                        <?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
                        <?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>

                <?php if (!empty($listaPersonaAcciones)) { ?>
                <?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $personaAccion['prs_nombres_format'] ?>
                            <?= $personaAccion['prs_apellido_paterno_format'] ?>
                            <?= $personaAccion['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
                        <?= $personaAccion['dca_fecha_registro_format'] ?> a las
                        <?= $personaAccion['dca_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>
                <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
    <div
        class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-left">
                    Documento N° <?= $rsDcnDocumento['dcu_id'] ?> <?php if ($rsDcnDocumento['dcu_numero'] != '') { ?> &boxh;
                    Número: <?= $rsDcnDocumento['dcu_numero'] ?> <?php } ?>
                    <?php if ($rsDcnDocumento['dcu_formateo'] == 1) { ?> <p style="color: orange; font-weight: bold;"> || EL
                        DOCUMENTO FUE FORMATEADO || <?php } ?></p>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-right">
                    <?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
                </h4>
            </div>

            <?php if ($rsDcnDocumento['dcu_tdo_id'] != constant('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO')) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Emisor</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR DOC. IDENTIDAD:</strong></small>
                    <p><?php if ($rsDcnDocumento['dcu_rte_numero'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_numero'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR NOMBRE:</strong></small>
                    <p><?php if ($rsDcnDocumento['dcu_rte_nombre'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_rte_direccion'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_direccion'] ?>
                        <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR ESTADO:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_rte_estado'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_estado'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_rte_condicion'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_condicion'] ?>
                        <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>
            </fieldset>
            <?php } ?>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Cliente</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE RUC:</strong></small></p>
                    <p><?= $rsEmpresa['emp_ruc'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
                    <p><?= $rsEmpresa['emp_nombre'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
                    <p><?= $rsEmpresa['emp_direccion'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE AREA:</strong></small></p>
                    <p><?= $rsEmpresaArea['ema_area'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
                    <p><?= $rsLocalidad['loc_nombre'] ?></p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Documento</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA EMISIÓN:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
                    <p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
                        (<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
                        <?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
                </div>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>TIPO DE PAGO:</strong></small></p>
                    <p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FORMA DE PAGO:</strong></small></p>
                    <p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE TOTAL:</strong></small></p>
                    <p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></p>
                </div>

                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO')) { ?>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CÓDIGO CDA:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_codigo_cda'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NRO. SOLICITUD:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_numero_recibo'] != '') { ?> <?= $rsDcnDocumento['dcu_numero_recibo'] ?>
                        <?php } else { ?>
                    <p>- - -</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NRO. SUCE:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_numero_suce'] != '') { ?> <?= $rsDcnDocumento['dcu_numero_suce'] ?>
                        <?php } else { ?>
                    <p>- - -</p> <?php } ?></p>
                </div>
                <?php } ?>



                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_TRIBUTO')) { ?>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>TIPO MOTIVO:</strong></small></p>
                    <p><?php if ($rsDcnTipoMotivo['dtm_descripcion'] != '') { ?> <?= $rsDcnTipoMotivo['dtm_descripcion'] ?>
                        <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>
                <?php } ?>



                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>PORCENTAJE IGV:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_porcentaje_igv'] != '') { ?> <?= $rsDcnDocumento['dcu_porcentaje_igv'] ?>
                        <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO PORCENTAJE IGV:</strong></small></p>
                    <p><?php if ($rsDcnDocumento['dcu_monto_porcentaje_igv'] != '') { ?>
                        <?= $rsDcnDocumento['dcu_monto_porcentaje_igv'] ?> <?php } else { ?>
                    <p style="color: red;">No contiene.</p> <?php } ?></p>
                </div>
                <?php } ?>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>REFERENCIA:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_referencia'] != '') { ?>
                    <div id="<?= $rsDcnDocumento['dcu_referencia'] ?>" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $rsDcnDocumento['dcu_referencia'] ?>"><?= $rsDcnDocumento['dcu_referencia'] ?></div>
                    <?php } else { ?>
                    <h6>- - -</h6>
                    <?php } ?>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>OBSERVACIONES:</strong></small>
                        <?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
                    <div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $rsDcnDocumento['dcu_observacion'] ?>"><?= $rsDcnDocumento['dcu_observacion'] ?></div>
                    <?php } else { ?>
                    <h6>- - -</h6>
                    <?php } ?>
                </div>
                
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo_pago'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>
				
            </fieldset>

            <?php if ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Regimén</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>RÉGIMEN:</strong></small></p>
                    <p>DETRACCIÓN</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE NETEADO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
                </div>
            </fieldset>
            <?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Regimén</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>RÉGIMEN:</strong></small></p>
                    <p>RETENCIÓN</p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>NÚMERO PAGO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_nro_pago'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pago'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO NETEADO:</strong></small></p>
                    <p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
                </div>
            </fieldset>
            <?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4) { ?>
            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Regimén</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>RÉGIMEN:</strong></small></p>
                    <p>PERCEPCIÓN</p>
                </div>
            </fieldset>
            <?php } ?>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Archivos adjuntos</legend>
                <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <?php if (empty($rsDocumentoArchivo)) { ?>
                    <p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
                    <?php } else { ?>
                    <div class="mdl-grid mdl-grid--no-margin_ext">
                        <?php foreach ($rsDocumentoArchivo as $archivo) { ?>
                        <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
                                style="background-color: #FFF4D2;" <?php } ?>>
                                <center>
                                    <div class="primary-title">
                                        <?php if ($archivo['tia_nombre'] != '') { ?>
                                        <div class="primary-text">
                                            <u><strong><?= $archivo['tia_nombre'] ?>:
                                                    <?= $archivo['dca_codigo'] ?></strong></u>
                                            <?php if ($archivo['dca_observacion'] != '') { ?>
                                            <a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
                                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                                for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
                                            <?php } ?>
                                        </div>
                                        <?php } ?>
                                        <?php if (($archivo['dca_fecha_registro'] != '')) { ?>
                                        <strong><?= $archivo['dca_fecha_registro'] ?></strong>
                                        <?php } ?>
                                        <div class="secondary-text">
                                            <?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
                                        </div>
                                    </div>
                                    <!--<div class="supporting-text"></div>-->
                                    <div class="actions border-top">
                                        <div class="action-buttons">
                                            <a class="mdl-button mdl-js-button mdl-button--icon"
                                                href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
                                                data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
                                                <i class="material-icons">get_app</i>
                                            </a>
                                            <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
                                                data-idarchivo="<?= $archivo['dca_id'] ?>">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </div>
                                    </div>
                                </center>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </fieldset>

            <!--AQUI EMPIEZA PANTALLA NUEVA DE FRACCION-->

            <!--Primera Columna-->
            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></div>
                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 2) { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?> ( <?= $detraccion ?> %)</div>
                <?php } else { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00 ( 0.00 %)</div>
                <?php } ?>

                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 3) { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?></div>
                <?php } else { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00</div>
                <?php } ?>

            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total a pagar: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_neto'] ?>
                </div>

            </div>

            <!--Segunda Columna-->
            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento">Vencimiento</label><br>
                <div class="ui input">
                    <input name="RR_iptVencimiento" class="mdl-textfield__input" id="RR_iptVencimiento" type="date">
                    <span class="mdl-textfield__error">Ingrese la fecha de vencimiento</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento"><i class="calendar icon"></i>Sm Nro</label><br>
                <div class="ui input">
                    <input type="text" class="mdl-textfield__input" name="RD_iptSem" id="RD_iptSem" disabled>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptPorcentaje">%</label><br>
                <div class="ui fluid input">
                    <input type="number" class="mdl-textfield__input" name="RR_iptPorcentaje" id="RR_iptPorcentaje">
                    <span class="mdl-textfield__error">Ingrese el porcentaje</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptInmporte">Importe</label><br>
                <div class="ui fluid input">
                    <input type="text" class="mdl-textfield__input" name="RR_iptInmporte" id="RR_iptInmporte">
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--6-col-tablet mdl-cell--12-col-phone"><br>
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnAgregarOrden">Agregar</button>
            </div>

            <!--Tercera Columna-->
            <div class="mdl-cell mdl-cell--12-col"
                style="border-top: 1px solid #0E30B3; border-bottom: 1px solid #0E30B3;">
                <div id="gridListadoDocumentoOrdenes" style="display: block;"></div>
                <div id="gridListadoDocumentoOrdenesPrevio" style=" display: none;"></div>
            </div><br>

            <!--Cuarta Columna-->
            <div class="mdl-cell mdl-cell--10-col mdl-cell--10-col-tablet mdl-cell--12-col-phone">
                <div>Saldo a pagar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $saldo ?></strong></div>
                <div>Saldo a fraccionar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?><input type="text"
                            style="border: 0; background-color: white;" name="RD_iptSaldoFracc" id="RD_iptSaldoFracc"
                            value="0.00" disabled></strong></div>

            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--12-col-phone">
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnGuardarOrden">Guardar Cambios</button>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet mdl-cell--12-col-phone">
                <hr>
            </div>

            <!--TERMINA LA PANTALLA NUEVA-->
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
            <div
                class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
                    cuentas</button>
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
                    cuentas</button>
            </div>
            <?php } ?>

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
                        <?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
                        <div class="actions">
                            <div class="action-icons">
                                <i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
                                    data-id="<?= $itemCuenta['dre_id'] ?>"
                                    title="Quitar la cuenta asignada">remove_circle_outline</i>
                                <i class="material-icons action-icon DA_btnEditarCuenta" role="button"
                                    data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
                                <i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
                                    data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                    <?php } else { ?>
                    <p>No hay cuentas agregadas al documento:</p>
                    <?php } ?>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($rsPersonaCreador['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $rsPersonaCreador['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $rsPersonaCreador['prs_nombres_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_paterno_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
                        <?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
                        <?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>

                <?php if (!empty($listaPersonaAcciones)) { ?>
                <?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $personaAccion['prs_nombres_format'] ?>
                            <?= $personaAccion['prs_apellido_paterno_format'] ?>
                            <?= $personaAccion['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
                        <?= $personaAccion['dca_fecha_registro_format'] ?> a las
                        <?= $personaAccion['dca_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>
                <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_NOTAS')) { ?>
    <div
        class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-left">
                    Documento N° <?= $rsDcnDocumento['dcu_id'] ?> &boxh; Serie: <label
                        id="label_iptSerieNumeroDocumento"><?= $rsDcnDocumento['dcu_serie_numero'] ?></label>
                    <?php if ($rsDcnDocumento['dcu_formateo'] == 1) { ?> <p style="color: orange; font-weight: bold;"> || EL
                        DOCUMENTO FUE FORMATEADO || <?php } ?></p>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-right">
                    <?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
                </h4>
            </div>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Emisor</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR RUC:</strong></small>
                    <p id="label_iptNumeroIdentidadRemitente"> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR NOMBRE:</strong></small>
                    <p id="label_iptNombreRemitente"> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
                    <p id="label_iptDireccionRemitente"> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR ESTADO:</strong></small></p>
                    <p id="label_iptEstadoRemitente"><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
                    <p id="_iptCondicionRemitente"> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Cliente</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE RUC:</strong></small></p>
                    <p><?= $rsEmpresa['emp_ruc'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
                    <p><?= $rsEmpresa['emp_nombre'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
                    <p><?= $rsEmpresa['emp_direccion'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE AREA:</strong></small></p>
                    <p><?= $rsEmpresaArea['ema_area'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
                    <p><?= $rsLocalidad['loc_nombre'] ?></p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información del Documento</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA EMISIÓN:</strong></small></p>
                    <p id="label_iptFechaEmision"><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
                </div>

                <?php if ($rsDcnDocumento['dcu_tdo_id'] == 15 || $rsDcnDocumento['dcu_tdo_id'] == 16) { ?>
                
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>TIPO NOTA CRÉDITO:</strong></small></p>
                    <p><?= $rsFctTipoNotaCredito['tnc_descripcion'] ?></p>
                </div>
                <?php } else { ?>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>TIPO NOTA DÉBITO:</strong></small></p>
                    <p><?= $rsFctTipoNotaDebito['tnd_descripcion'] ?></p>
                </div>
                <?php } ?>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>IMPORTE TOTAL:</strong></small></p>
                    <p id="label_importe_total"><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?>
                    </p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>SALDO APLICABLE:</strong></small></p>
                    <p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_aplicable'] ?></p>
                </div>

                <?php if ($rsDcnDocumento['dcu_importe_aplicado'] != '') { ?>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>MONTO APLICADO:</strong></small></p>
                    <p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_aplicado'] ?></p>
                </div>
                <?php } ?>

                <?php if ($rsDcnDocumento['dcu_tdo_id'] == 15 || $rsDcnDocumento['dcu_tdo_id'] == 17) { ?>
                
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>ESTADO SUNAT:</strong></small></p>
                    <p><?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '') { ?>
                        <?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1) { ?>
                    <p style="color: #2EA40C; font-weight: bold;"> <?php } else { ?>
                    <p style="color: red; font-weight: bold;"> <?php } ?>
                        <?= $rsDcnDocumentoSunat['dcs_consulta_xml_description'] ?></p> <?php } else { ?> No contiene.
                    <?php } ?>
                    </p>
                </div>
                <?php } ?>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>OBSERVACIONES:</strong></small></p>
                    <?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
                    <div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $rsDcnDocumento['dcu_observacion'] ?>"><?= $rsDcnDocumento['dcu_observacion'] ?></div>
                    <?php } else { ?>
                    <h6>- - -</h6>
                    <?php } ?>
                </div>
                
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo_pago'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>
				
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Información adicional</legend>
                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>FECHA REGISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
                </div>

                <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>HORA REGISTRO:</strong></small></p>
                    <p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
                </div>
            </fieldset>

            <fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <legend>Archivos adjuntos</legend>
                <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <?php if (empty($rsDocumentoArchivo)) { ?>
                    <p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
                    <?php } else { ?>
                    <div class="mdl-grid mdl-grid--no-margin_ext">
                        <?php foreach ($rsDocumentoArchivo as $archivo) { ?>
                        <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
                                style="background-color: #FFF4D2;" <?php } ?>>
                                <center>
                                    <div class="primary-title">
                                        <?php if ($archivo['tia_nombre'] != '') { ?>
                                        <div class="primary-text">
                                            <u><strong><?= $archivo['tia_nombre'] ?>:
                                                    <?= $archivo['dca_codigo'] ?></strong></u>
                                            <?php if ($archivo['dca_observacion'] != '') { ?>
                                            <a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
                                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                                for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
                                            <?php } ?>
                                        </div>
                                        <?php } ?>
                                        <?php if (($archivo['dca_fecha_registro'] != '')) { ?>
                                        <strong><?= $archivo['dca_fecha_registro'] ?></strong>
                                        <?php } ?>
                                        <div class="secondary-text">
                                            <?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
                                        </div>
                                    </div>
                                    <!--<div class="supporting-text"></div>-->
                                    <div class="actions border-top">
                                        <div class="action-buttons">
                                            <a class="mdl-button mdl-js-button mdl-button--icon"
                                                href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
                                                data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
                                                <i class="material-icons">get_app</i>
                                            </a>
                                            <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
                                                data-idarchivo="<?= $archivo['dca_id'] ?>">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </div>
                                    </div>
                                </center>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </fieldset>

            <!--AQUI EMPIEZA PANTALLA NUEVA DE FRACCION-->

            <!--Primera Columna-->
            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></div>
                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 2) { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?> ( <?= $detraccion ?> %)</div>
                <?php } else { ?>
                <div>Detracción: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00 ( 0.00 %)</div>
                <?php } ?>

                <?php if ($rsDcnDocumento['dcu_tipo_regimen'] == 3) { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?>
                    <?= $rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'] ?></div>
                <?php } else { ?>
                <div>Retenciones totales: <?= $rsTipoMoneda['tim_simbolo'] ?> 0.00</div>
                <?php } ?>

            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">

                <div>Importe total a pagar: <?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_neto'] ?>
                </div>

            </div>

            <!--Segunda Columna-->
            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento">Vencimiento</label><br>
                <div class="ui input">
                    <input name="RR_iptVencimiento" class="mdl-textfield__input" id="RR_iptVencimiento" type="date">
                    <span class="mdl-textfield__error">Ingrese la fecha de vencimiento</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptVencimiento"><i class="calendar icon"></i>Sm Nro</label><br>
                <div class="ui input">
                    <input type="text" class="mdl-textfield__input" name="RD_iptSem" id="RD_iptSem" disabled>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptPorcentaje">%</label><br>
                <div class="ui fluid input">
                    <input type="number" class="mdl-textfield__input" name="RR_iptPorcentaje" id="RR_iptPorcentaje">
                    <span class="mdl-textfield__error">Ingrese el porcentaje</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">
                <label for="RR_iptInmporte">Importe</label><br>
                <div class="ui fluid input">
                    <input type="text" class="mdl-textfield__input" name="RR_iptInmporte" id="RR_iptInmporte">
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--6-col-tablet mdl-cell--12-col-phone"><br>
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnAgregarOrden">Agregar</button>
            </div>

            <!--Tercera Columna-->
            <div class="mdl-cell mdl-cell--12-col"
                style="border-top: 1px solid #0E30B3; border-bottom: 1px solid #0E30B3;">
                <div id="gridListadoDocumentoOrdenes" style="display: block;"></div>
                <div id="gridListadoDocumentoOrdenesPrevio" style=" display: none;"></div>
            </div><br>

            <!--Cuarta Columna-->
            <div class="mdl-cell mdl-cell--10-col mdl-cell--10-col-tablet mdl-cell--12-col-phone">
                <div>Saldo a pagar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $saldo ?></strong></div>
                <div>Saldo a fraccionar: <strong><?= $rsTipoMoneda['tim_simbolo'] ?><input type="text"
                            style="border: 0; background-color: white;" name="RD_iptSaldoFracc" id="RD_iptSaldoFracc"
                            value="0.00" disabled></strong></div>

            </div>

            <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--12-col-phone">
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                    id="LD_btnGuardarOrden">Guardar Cambios</button>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet mdl-cell--12-col-phone">
                <hr>
            </div>

            <!--TERMINA LA PANTALLA NUEVA-->
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($rsPersonaCreador['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $rsPersonaCreador['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $rsPersonaCreador['prs_nombres_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_paterno_format'] ?>
                            <?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
                        <?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
                        <?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>

                <?php if (!empty($listaPersonaAcciones)) { ?>
                <?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
                <div class="mdl-list__item mdl-list__item--three-line">
                    <span class="mdl-list__item-primary-content">
                        <?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
                        <i class="material-icons mdl-list__item-avatar"
                            style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
                        <?php } else { ?>
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <?php } ?>
                        <span><?= $personaAccion['prs_nombres_format'] ?>
                            <?= $personaAccion['prs_apellido_paterno_format'] ?>
                            <?= $personaAccion['prs_apellido_materno_format'] ?></span>
                        
                    <?php if ($personaAccion['dca_comentario'] != '') { ?>
                    <div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                        for="<?= $personaAccion['dca_comentario'] ?>">
                        <?= $personaAccion['dca_comentario'] ?>
                    </div>
                    <?php } ?>
                    <span class="mdl-list__item-text-body">
                        <small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
                        <?= $personaAccion['dca_fecha_registro_format'] ?> a las
                        <?= $personaAccion['dca_hora_registro_format'] ?>
                    </span>
                    </span>
                </div>
                <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php } ?>
</div>


<div id="demo-toast-example" class="mdl-js-snackbar mdl-snackbar">
  <div class="mdl-snackbar__text"></div>
  <button class="mdl-snackbar__action" type="button"></button>
</div>

<div class="ui large modal" id="modalActualizarInformacionOrden" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center active" data-tab="ActualizarInformacion">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Actualizar Información
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="ActualizarInformacion" style="width: 100%; height: calc(100%);">

			<h5 class="ui dividing header">Datos a Actualizar</h5>

			<form class="ui form" id="formActualizarInformacion">

                <input type="hidden" name="dcu_id" data-validation="empty">

                <div class="two fields">
                    <div class="required field">
                        <select id="TipoDocumento" class="ui tiny vertically fitted raised segment" name="dcu_type" data-validation="empty" data-error="Seleccione Tipo"></select>
                    </div>
                     <div class="required field">
                        <select id="DestinoOperacion" class="ui tiny vertically fitted raised segment" name="dcu_destino" data-validation="empty" data-error="Seleccione Destino Operación"></select>
                    </div>
                </div>

                <div class="two fields">
                    <div class="required field">
                        <select id="CuentaContable" class="ui tiny vertically fitted raised segment" name="dcu_cuenta_contable" data-validation="empty" data-error="Seleccione Cuenta Contable"></select>
                    </div>
                </div>

			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
				<i class="save icon"></i>Registrar
			</div>
		</div>
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>

<div class="ui large modal" id="modalRegistroItem" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
    <div class="header">
       Modificar Item
    </div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">



        <!--<div class="ui raised horizontal fluid card">
            <div class="content">
                <div class="ui right floated green small label">Activo</div>
                <div class="header" id="itemHeader">Small Header</div>
                <div class="description">
                    <div class="ui blue basic label" id="itemUnidad">Unidad: </div>
                    <div class="ui blue basic label" id="ItemCantidad">Cantidad: </div>
                </div>
            </div>
            <div class="extra content">
                <span class="left floated like">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemPrecioUnitario"><i class="dollar sign icon"></i> Precio Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorUnitario"><i class="dollar sign icon"></i> Valor Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorVenta"><i class="dollar sign icon"></i> Valor Venta: </div>
                    </div>
              
                </span>

                <span class="right floated star">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemIgv"><i class="percent icon"></i> IGV: </div>
                        <div class="ui basic teal label" id="itemTipoAfectacion">Tipo Afectación: </div>
                    </div>

                </span>
            </div>
        </div>-->

        <h5 class="ui horizontal left aligned divider header" style="background: transparent;">
            <i class="caret square down outline icon"></i>
            Actualizar Datos
        </h5>

        <form class="ui form" id="formActualizarItem">

            <input type="hidden" name="dcu_item_id" data-validation="" data-optional="true" data-error="Seleccione Item" placeholder="Item...">
            <input type="hidden" name="dcu_item__dcu_id" value="<?= $rsDcnDocumento['dcu_id'] ?>" data-validation="empty" data-error="Seleccione Documento" placeholder="Documento...">

            <div class="required field">
                <label>Descripción</label>
                <div class="ui fluid input">
                    <input type="text" name="dcu_item_descripcion" data-validation="empty" placeholder="Descripción...">
                </div>
            </div>

            <div class="two fields">
                <div class="required field">
                    <label>Unidad</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_unidad" data-validation="empty" placeholder="Unidad...">
                    </div>
                </div>
                <div class="required field">
                    <label>Cantidad</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_cantidad" data-validation="empty" placeholder="Cantidad...">
                    </div>
                </div>
            </div>

            <div class="three fields">
                <div class="required field">
                    <label>Valor Unitario</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_valor_unitario" data-validation="empty" placeholder="Valor Unitario...">
                    </div>
                </div>
                <div class="required field">
                    <label>Precio Unitario</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_precio_unitario" data-validation="empty" placeholder="Precio Unitario...">
                    </div>
                </div>
                <div class="required field">
                    <label>Valor Venta</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_valor_venta" data-validation="empty" placeholder="Valor Venta...">
                    </div>
                </div>
            </div>

            <div class="two fields">
                <div class="required field">
                    <label>IGV</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_igv" data-validation="empty" placeholder="IGV...">
                    </div>
                </div>
                <div class="required field">
                    <label>Tipo Afectación IGV</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_tipo_afectacion" data-validation="empty" placeholder="Tipo Afectación IGV...">
                    </div>
                </div>
            </div>

             <h5 class="ui horizontal left aligned divider header" style="background: transparent;">
                <i class="caret square down outline icon"></i>
                Asignar Datos
            </h5>

            <div class="two fields">
                <div class="required field">
                    <select id="CuentaDocumento" class="ui tiny vertically fitted raised segment" name="dcu_item__cnt_id" data-validation="empty" data-error="Seleccione Cuenta"></select>
                </div>
                <div class="required field">
                    <select id="CentroCostos" class="ui tiny vertically fitted raised segment" name="dcu_item__ecc_id" data-validation="empty" data-error="Seleccionar Centro de Costo"></select>
                </div>
            </div>

            <div class="field">
                <button type="submit" class="ui fluid blue right labeled icon button"> <i class="plus icon"></i> Actualizar Datos </button>
            </div>

        </form>

	</div>
	<div class="actions">
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>

<div class="ui large modal" id="modalVerItem" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
    <div class="header">
       Ver Item
    </div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">

        <div class="ui raised horizontal fluid card">
            <div class="content">
                <div class="ui right floated green small label">Activo</div>
                <div class="header" id="itemHeader">Small Header</div>
                <div class="description">
                    <div class="ui blue basic label" id="itemUnidad">Unidad: </div>
                    <div class="ui blue basic label" id="ItemCantidad">Cantidad: </div>
                </div>
            </div>
            <div class="extra content">
                <span class="left floated like">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemPrecioUnitario"><i class="dollar sign icon"></i> Precio Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorUnitario"><i class="dollar sign icon"></i> Valor Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorVenta"><i class="dollar sign icon"></i> Valor Venta: </div>
                    </div>
              
                </span>

                <span class="right floated star">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemIgv"><i class="percent icon"></i> IGV: </div>
                        <div class="ui basic teal label" id="itemTipoAfectacion">Tipo Afectación: </div>
                    </div>

                </span>
            </div>
        </div>

	</div>
	<div class="actions">
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>



<script type="text/javascript">
    kendo.culture("es-PE");
    var _token = '<?= $token ?>';
    var _idDocumento = '<?= $rsDcnDocumento['dcu_id'] ?>';
    var _ruc = '<?= $rsDcnDocumento['dcu_rte_numero'] ?>';
    var _NombreArchivo = '<?= $rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] ?>';

   

    var startPage = function() {

        TableKendo({
            variable: 'Item',
            input: $("#ListadoItem" ),
            height: "500px",
            url: '/documentos/wsg/procesos-listado-documento/listado-item',
            template: '<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?> <a class="ui blue icon label" onclick="modalRegistroItem();"><i class="plus icon"></i> Nuevo Item</a>'+
                      '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'Item'" + ');"><i class="file excel icon"></i> Listado Excel</a> <?php } ?>',
            parameterMap: function(options){
                
                let params = JSON.stringify($.makeArray(options));
                
                options = {};
                
                return options;
            },
            fields: {
                id: 'dcu_item_id',
                fields: {
                }
            },
            columns: [
                {
                    title: "",
                    headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
                    headerAttributes: { style: "text-align: center;"},
                    sticky: true, stickable: true,
                    columns: [
                        {
                            field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
                            headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
                            template: '<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>'+
                                      '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarItem(#= dcu_item_id #);"><i class="edit outline icon"></i></a>'+
                                      '<?php } ?>'+
                                      '<a class="ui green icon label" data-content="Ver" data-variation="tiny green" data-position="left center" onclick="modalVerItem(#= dcu_item_id #);"><i class="eye icon"></i></a>',
                            hidden: false, sortable: false, filterable: false
                        }
                    ]
                },
                {
                    title: "Listado Items",
                    headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Items</div>',
                    headerAttributes: { style: "background: white; text-align: center; color: blue;"},
                    columns: [
                        {
                            field: "dcu_item_descripcion", title: 'Descripción', width: 300, attributes:{ style: "text-align: center;" },
                            headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
                            hidden: false, sortable: false, filterable: true
                        },
                        { 
                            field: "", title: 'Considerar Excel',width: 150, attributes:{ style: " text-align: center;" },
                            headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Considerar Excel</div>',
                            template: '<div class="ui teal fitted toggle checkbox" onchange="CambiarEstadoItem($(this),#= dcu_item_id #);"><input type="checkbox" # if (dcu_item_estado == "Activo") { # checked # } # ><label></label></div>',
                            hidden: false, sortable: false, filterable: false
                        }
                    ]
                    
                }
            ],
            dataBound: function (e) {
                UpdateMDL();

                $('.label.icon').popup();
                
            }
            
        });

    	// -------------- Datos Session - Modulo ---------------------- //
  		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
  		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
  		$("#Session_Modulo").text('<?= $SessionModulo ?>');

        $(".k-upload").css("background-color", "transparent");
        $(".k-upload").css("border", "0px");
        $(".k-upload").css("font-size", "1.07142rem");

        $('#saveButtonXML').hide();

		
		// $("#D_iptCuenta").kendoDropDownList({
			
			
		// 	template: '<ul class="demo-list-two mdl-list"><li class="mdl-list__item mdl-list__item--two-line"><span class="mdl-list__item-primary-content"><span class="material-icons-outlined"> </span><span>#= cnt_descripcion #</span><span class="mdl-list__item-sub-title">Cuenta: #= cnt_codigo #</span></span></li></ul>',
		// 	filter: "contains",
		// 	optionLabel: '-Seleccione-',
		// 	dataTextField: "cnt_descripcion",
		// 	dataValueField: "cnt_id",
		// 	open: onOpen,
		// 	height: 520,
		// 	dataSource: {
		// 		transport: {
		// 			read: {
		// 				dataType: "json",
		// 				url: "/documentos/wsg/procesos-datos-adicionales-documento/listado-cuentas",
		// 			}
		// 		}
		// 	}
		// });
		
		function onOpen() {
               $("#error-D_iptCuenta").text('');
            };
	

		function convertValues(value) {
            var data = {};

            value = $.isArray(value) ? value : [value];

            for (var idx = 0; idx < value.length; idx++) {
                data["values[" + idx + "]"] = value[idx];
            }

            return data;
        }

        $('.VD_btnVerArchivo').click(function(e) {

            var _idArchivo = $(this).data('idarchivo');

            MainDialog({
                tipo: 'prompt',
                titulo: 'Ver archivo',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-ver-documento/contenido-ver-archivo/',
                    datos: {idArchivo: _idArchivo},
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                    }
                }
            });
        });

        $('.VD_btnVerFondo').click(function(e) {

            var _idFondoDetalle = $(this).data('idfondodetalle');
            var _idFondo = $(this).data('idfondo');

            MainDialog({
                tipo: 'prompt',
                titulo: 'Ver fondo',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-ver-documento/contenido-ver-fondo/',
                    datos: {idFondo: _idFondo, idFondoDetalle: _idFondoDetalle},
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                    }
                }
            });
        });

        $('#VD_btnVolver').click(function(e) {
            e.preventDefault();
            var _idKey = $(this).data('idkey');

            var cookies = document.cookie.split(';');
            for (i in cookies) {
                busca = cookies[i].search("ordenpago");
                if (busca > -1) {
                    cookie = cookies[i];
                }
            }
            var idOrdenPago = cookie.substring(cookie.indexOf("=") + 1);
            location.href = '/#documentos/ver-documento/' + _idDocumento + '-' + idOrdenPago;
        });

        $('#VD_btnVistaPrevia').click(function(e) {

            MainDialog({
                tipo: 'prompt',
                titulo: 'Vista previa del documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
                    datos: {nombreArchivoXml: _NombreArchivo, idDocumento: _idDocumento},
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                    }
                }
            });
        });
        
		$('#VD_btnGuias').click(function(e) {
			e.preventDefault();
        	location.href = '/#documentos/listado-documento-nuevo-guias/' + _idDocumento;
        });
        
        $('#VD_btnNuevo').click(function(e) {

            MainDialog({
                tipo: 'prompt',
                titulo: 'Nueva ventana',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-nuevo/',
                    //url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
                    datos: {nombreArchivoXml: _NombreArchivo, idDocumento: _idDocumento},
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                    }
                }
            });

        });

        $('#VD_btnDescargarXml').click(function(e) {
            e.preventDefault();

            $.fileDownload('/documentos/wsg/procesos-listado-documento/get-documento-xml', {
                data:{idDocumento: _idDocumento},
                httpMethod: "POST"
            });
        });

        $('#VD_btnDescargarConstancia').click(function(e) {
            e.preventDefault();

            $.fileDownload('/programacion/wsg/procesos-listado-ordenes-pago/get-constancia-pago', {
                data:{idDocumento: _idDocumento},
                httpMethod: "POST"
            });
        });

        $('#VD_btnAdjuntarNotas').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Buscar notas crédito / débito',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento/contenido-buscar-notas/',
                    datos: {idDocumento: _idDocumento, ruc: _ruc},
                    success: function() {
                        UpdateMDL();

                        $('.LD_btnVerDocumento').click(function(e) {
                            e.preventDefault();

                            var _idDocumento = $(this).data('idnota');

                            MainDialog({
                                tipo: 'prompt',
                                titulo: 'Ver documento',
                                tipoContenido: 'ajax',
                                idDialog: '#BP_DialogPromptXlarge',
                                contenido: {
                                    url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
                                    datos: {idDocumento: _idDocumento},
                                    success: function() {
                                        UpdateMDL();
                                    }
                                },
                                botones: {
                                    aceptar: {
                                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                                        visible: false
                                    },
                                    cancelar: {
                                        idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                                        texto: 'Cerrar'
                                    }
                                }
                            });
                        });

                        $('.LD_btnAsignarNota').click(function(e) {
                            e.preventDefault();

                            var _idNota = $(this).data('idnota');
                            var _idDocumento = $(this).data('iddocumento');

                            MainDialog({
                                tipo: 'prompt',
                                titulo: 'Aplicar nota crédito / débito',
                                tipoContenido: 'ajax',
                                idDialog: '#BP_DialogPromptSmall',
                                contenido: {
                                    url: '/documentos/wsg/procesos-listado-documento/contenido-aplicar-nota',
                                    datos: {idDocumento: _idDocumento, idNota: _idNota},
                                    frmAjx: {
                                        idFrm: '#AN_frmAplicarNota',
                                        success: function(data) {
                                            if (data.status == 1) {
                                                if (data.error !==
                                                    undefined && data
                                                    .error != '') {
                                                    alert(data.error);
                                                }
                                            } else if (data.status == 2) {
                                                location.reload();
                                                AJS.dialog2(
                                                    "#BP_DialogPromptMedium"
                                                ).hide();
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
                                        idCancelar: '#BP_btnDialogPromptSmallCancelar',
                                        texto: 'Cerrar'
                                    }
                                }
                            });
                        });

                        $('.LD_btnQuitarNota').click(function(e) {
                            e.preventDefault();

                            var _idNota = $(this).data('idnota');
                            var _idDocumento = $(this).data('iddocumento');

                            MainDialog({
                                tipo: 'prompt',
                                titulo: 'Quitar nota crédito / débito',
                                tipoContenido: 'ajax',
                                idDialog: '#BP_DialogPromptSmall',
                                contenido: {
                                    url: '/documentos/wsg/procesos-listado-documento/contenido-quitar-nota',
                                    datos: {idDocumento: _idDocumento, idNota: _idNota},
                                    frmAjx: {
                                        idFrm: '#QN_frmQuitarNota',
                                        success: function(data) {
                                            if (data.status == 1) {
                                                if (data.error !==
                                                    undefined && data
                                                    .error != '') {
                                                    alert(data.error);
                                                }
                                            } else if (data.status == 2) {
                                                location.reload();
                                                AJS.dialog2(
                                                    "#BP_DialogPromptMedium"
                                                ).hide();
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
                                        idCancelar: '#BP_btnDialogPromptSmallCancelar',
                                        texto: 'Cerrar'
                                    }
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

        $('#VD_btnFraccionarDocumento').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Detalle de fraccionamiento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento/contenido-fraccionar-documento/',
                    datos: {idDocumento: _idDocumento},
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false,
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                    }
                }
            });
        });

        $('#VD_btnCalculosContables').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Cálculos contables',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-calculos-contables',
                    datos: {idDocumento: _idDocumento},
                    frmAjx: {
                        idFrm: '#LC_frmCalculosContables',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.DA_iptImporteDet !== undefined && data.error
                                    .DA_iptImporteDet != '') {
                                    SetErrMDL('#DA_iptImporteDet', false);
                                }
                                if (data.error.DA_iptPorcentajeDet !== undefined && data.error
                                    .DA_iptPorcentajeDet != '') {
                                    SetErrMDL('#DA_iptPorcentajeDet', false);
                                }
                                if (data.error.DA_iptMontoDet !== undefined && data.error
                                    .DA_iptMontoDet != '') {
                                    SetErrMDL('#DA_iptMontoDet', false);
                                }
                                if (data.error.DA_iptImporteTotalDet !== undefined && data.error
                                    .DA_iptImporteTotalDet != '') {
                                    SetErrMDL('#DA_iptImporteTotalDet', false);
                                }
                                <?php if ($rsTipoMoneda['tim_id'] != constant('ID_TIPO_MONEDA_POR_DEFECTO')) { ?>
                                if (data.error.DA_iptValorCambioDet !== undefined && data.error
                                    .DA_iptValorCambioDet != '') {
                                    SetErrMDL('#DA_iptValorCambioDet', false);
                                }
                                if (data.error.DA_iptMontoCambioDet !== undefined && data.error
                                    .DA_iptMontoCambioDet != '') {
                                    SetErrMDL('#DA_iptMontoCambioDet', false);
                                }
                                if (data.error.DA_iptImporteCambioDet !== undefined && data
                                    .error.DA_iptImporteCambioDet != '') {
                                    SetErrMDL('#DA_iptImporteCambioDet', false);
                                }
                                <?php } ?>
                                if (data.error.DA_iptNroPagoRet !== undefined && data.error
                                    .DA_iptNroPagoRet != '') {
                                    SetErrMDL('#DA_iptNroPagoRet', false);
                                }
                                if (data.error.DA_iptImportePagoRet !== undefined && data.error
                                    .DA_iptImportePagoRet != '') {
                                    SetErrMDL('#DA_iptImportePagoRet', false);
                                }
                                if (data.error.DA_iptPorcentajeRet !== undefined && data.error
                                    .DA_iptPorcentajeRet != '') {
                                    SetErrMDL('#DA_iptPorcentajeRet', false);
                                }
                                if (data.error.DA_iptImporteRet !== undefined && data.error
                                    .DA_iptImporteRet != '') {
                                    SetErrMDL('#DA_iptImporteRet', false);
                                }
                                if (data.error.DA_iptPorcentajePer !== undefined && data.error
                                    .DA_iptPorcentajePer != '') {
                                    SetErrMDL('#DA_iptPorcentajePer', false);
                                }
                                if (data.error.DA_iptImportePer !== undefined && data.error
                                    .DA_iptImportePer != '') {
                                    SetErrMDL('#DA_iptImportePer', false);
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

        $('#VD_btnFormatearDocumento').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por formatear el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                    method: 'POST',
                                    url: '/documentos/wsg/procesos-listado-documento-cuota/formatear-documento-nuevo',
                                    data: {idDocumento: _idDocumento}
                                })
                                .done(function(jsn) {
                                    location.reload()
                                    //dataSourceListadoDocumentoOrdenes.read();
                                });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('#VD_btnEliminarDocumento').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por eliminar el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                    method: 'POST',
                                    url: '/documentos/wsg/procesos-listado-documento-cuota/eliminar-documento-nuevo',
                                    data: {idDocumento: _idDocumento}
                                })
                                .done(function(jsn) {
                                    location.href =
                                        '/#documentos/listado-documentos-nuevos';
                                });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('#VD_btnLibroCompras').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Libro compras',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptSmall',
                contenido: {
                    url: '/documentos/wsg/procesos-ver-documento/contenido-libro-compras',
                    datos: {idDocumento: _idDocumento},
                    frmAjx: {
                        idFrm: '#LD_frmLibroCompras',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.VD_iptCodigoLibro !== undefined && data.error
                                    .VD_iptCodigoLibro != '') {
                                    SetErrMDL('#VD_iptCodigoLibro', false);
                                }
                                if (data.error.VD_iptCorrelativoLibro !== undefined && data
                                    .error.VD_iptCorrelativoLibro != '') {
                                    SetErrMDL('#VD_iptCorrelativoLibro', false);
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

        $('#DA_btnBuscarCuenta').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Buscar cuenta bancaria',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-cuenta-bancaria/',
                    datos: {ruc: _ruc, idDocumento: _idDocumento},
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
                                    data: {idDocumento: _idDocumento, idCuenta: _idCuenta, tipoCuenta: _tipoCuenta}
                                })
                                .done(function(data) {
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
		
		$('#D_typeAsign').click(function(e){
			$.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-type-documento',
                data: {idDocumento: _idDocumento, type: $('#D_Type').val(), cuenta: $("#D_iptCuenta").val()}
            })
            .done(function(data) {
            	
            	var error = data.error;
            	
            	if(data.status == 1){
            		$.each(error, function(index, value){
            			
            			$("#error-"+index).text(value);
            			SetErrMDL('#'+index, false);
            		});
            	}
            	
            	if(data.status == 2){
            		
            		var snackbarContainer = document.querySelector('#demo-toast-example');
            		var data = {message: 'Actualizado con exito'};
            		
            		snackbarContainer.MaterialSnackbar.showSnackbar(data);
            		
            	}
    
            });
		});
		
        var _tipoMoneda = "<?= $rsDcnDocumento['dcu_tim_id'] ?>";

        $('#DA_btnBuscarOtrasCuentas').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Buscar cuentas sin RUC',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-otras-cuentas-bancarias/',
                    datos: {tipoMoneda: _tipoMoneda},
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
                                    data: {idDocumento: _idDocumento, idCuenta: _idCuenta, tipoCuenta: _tipoCuenta}
                                })
                                .done(function(data) {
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
                    datos: {ruc: _ruc, idDocumento: _idDocumento},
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
                                    data: {idDocumentoCuenta: _idDocumentoCuenta}
                                })
                                .done(function(jsn) {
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
                    datos: {ruc: _ruc, idDocumentoCuenta: _idDocumentoCuenta},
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
                                    data: {idDocumentoCuenta: _idDocumentoCuenta}
                                })
                                .done(function(jsn) {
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

    }

    $('#saveButtonXML').click(function() {
        $('#RD_frmDocumento').submit();
    });

    $("#RD_iptDocumentoXml").kendoUpload({
            async: {
                //parece se puede borrar
                saveUrl: "/documentos/wsg/procesos-registro-documento/cargar-documento-xml/",
                removeUrl: "/documentos/wsg/procesos-registro-documento/remover-documento-xml/",
                autoUpload: true
            },
            multiple: false,
            showFileList: true,
            localization: {
                select: "Reemplazar archivo"
            },
            select: function(e) {
                $.each(e.files, function(index, value) {
                    var _extension = value.extension;
                    if (_extension.toLowerCase() != '.xml') {
                        MainDialog({
                            tipo: 'alert',
                            titulo: 'Advertencia!',
                            contenido: 'Solo se pueden adjuntar archivos con extensión .xml',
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

                //var _idTipoDocumento = $('#RD_iptTipoDocumento').val();
                var _idTipoDocumento = <?= $rsDcnDocumento['dcu_tdo_id'] ?>;
                console.log("linea2769:" + _idTipoDocumento);

                if (e.operation == 'upload') {
                    $.ajax({
                            method: 'POST',
                            url: '/documentos/wsg/procesos-registro-documento/procesar-documento-xml',
                            data: {idTipoDocumento : _idTipoDocumento}
                        })
                        .done(function(jsn) {
                                console.log(jsn);

                                <?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_ELECTRONICA')) { ?>
                                if (jsn.status == 2) {
                                    console.log(jsn.documento);
                                    //clearAllErrorFrm();
                                    $('#saveButtonXML').show();

                                    var jsnDoc = jsn.documento;

                                    SetValMDL('#RD_iptTipoDocumento', _idTipoDocumento);
                                    console.log("Id tipo documento: " + _idTipoDocumento);
                                    // FACTURA ELECTRÓNICA
                                    if (_idTipoDocumento == 1) {
                                        $('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));
                                        if (jsnDoc.emisor.ruc != <?= $rsDcnDocumento['dcu_rte_numero'] ?>) {
                                        $("#label_iptNumeroIdentidadRemitente").empty();
                                        $("#label_iptNumeroIdentidadRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_numero'] ?></del><br>" + jsnDoc.emisor.ruc);
                                        $("#label_iptNumeroIdentidadRemitente").css("color", "orange");
                                        SetValMDL("#RD_iptNumeroIdentidadRemitente", jsnDoc.emisor.ruc);
                                    }

                                    if (jsnDoc.emisor.razon_social != '<?= $rsDcnDocumento['dcu_rte_nombre'] ?>') {
                                    $("#label_iptNombreRemitente").empty();
                                    $("#label_iptNombreRemitente").append('<del><?= $rsDcnDocumento['dcu_rte_nombre'] ?></del><br>' + jsnDoc.emisor.razon_social);
                                    $("#label_iptNombreRemitente").css("color", "orange");
                                    SetValMDL("#RD_iptNombreRemitente", jsnDoc.emisor.razon_social);
                                }

                                if (jsnDoc.emisor.direccion != "<?= $rsDcnDocumento['dcu_rte_direccion'] ?>") {
                                $("#label_iptDireccionRemitente").empty();
                                $("#label_iptDireccionRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_direccion'] ?></del><br>" + jsnDoc.emisor.direccion);
                                $("#label_iptDireccionRemitente").css("color", "orange");
                                SetValMDL("#RD_iptDireccionRemitente", jsnDoc.emisor.direccion);
                            }

                            if (jsnDoc.emisor.estado != "<?= $rsDcnDocumento['dcu_rte_estado'] ?>") {
                            $("#label_iptEstadoRemitente").empty();
                            $("#label_iptEstadoRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_estado'] ?></del><br>" + jsnDoc.emisor.estado);
                            $("#label_iptEstadoRemitente").css("color", "orange"); SetValMDL(
                                "#RD_iptEstadoRemitente", jsnDoc.emisor.estado);
                        }

                    if (jsnDoc.emisor.condicion != "<?= $rsDcnDocumento['dcu_rte_condicion'] ?>") {
                    $("#label_iptCondicionRemitente").empty();
                    $("#label_iptCondicionRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_condicion'] ?></del><br>" + jsnDoc.emisor.condicion);
                    $("#label_iptCondicionRemitente").css("color", "orange");
                    SetValMDL("#RD_iptCondicionRemitente", jsnDoc.emisor.condicion);
                }

                var serie_numero = jsnDoc.serie + "-" + jsnDoc.numero;
                if (serie_numero != "<?= $rsDcnDocumento['dcu_serie_numero'] ?>") {
                $("#label_iptSerieNumeroDocumento").empty();
                $("#label_iptSerieNumeroDocumento").append("<del><?= $rsDcnDocumento['dcu_serie_numero'] ?></del> " + serie_numero);
                $("#label_iptSerieNumeroDocumento").css("color", "orange");
                SetValMDL("#RD_iptSerieNumeroDocumento", serie_numero);
            }

            if (jsnDoc.fecha_emision != "<?= $rsDcnDocumento['dcu_fecha_emision_format'] ?>") {
            $("#label_iptFechaEmision").empty();
            $("#label_iptFechaEmision").append("<del><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></del><br>" + jsnDoc.fecha_emision);
            $("#label_iptFechaEmision").css("color", "orange");
            SetValMDL("#RD_iptFechaEmision", jsnDoc.fecha_emision);
        }

        if (jsnDoc.fecha_vencimiento != "<?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?>") {
        $("#label_iptFechaVencimiento").empty();
        $("#label_iptFechaVencimiento").append("<del><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></del><br>" + jsnDoc.fecha_vencimiento);
        $("#label_iptFechaVencimiento").css("color", "orange"); SetValMDL("#RD_iptFechaVencimiento", jsnDoc
            .fecha_vencimiento);
    }

    if (jsnDoc.tipo_moneda == <?= $rsTipoMoneda['tim_id'] ?> && jsnDoc.importe == <?= $rsDcnDocumento['dcu_importe'] ?>) {
    SetValMDL("#RD_iptTipoMoneda", jsnDoc.tipo_moneda);
    SetValMDL("#RD_iptImporte", jsnDoc.importe);
    }
    else {
        simbolo = "S/";
        if (jsnDoc.tipo_moneda == 2) {
            simbolo = "$";
        }
        $("#label_importe_total").empty();
        $("#label_importe_total").append("<?= $rsTipoMoneda['tim_simbolo'] ?> <span><?= $rsDcnDocumento['dcu_importe'] ?></span><br>" + simbolo + " " + jsnDoc.importe + "<br>La moneda y/o monto no son iguales al documento base");
        $("#label_importe_total").css("color", "red");
        $('#saveButtonXML').hide();
    }

    SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
    SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
    }
    else if (jsn.tipo_documento == 11) { // RECIBO POR HONORARIO ELECTRÓNICO 
        $('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));
        if (jsnDoc.emisor.ruc != <?= $rsDcnDocumento['dcu_rte_numero'] ?>) {
        $("#label_iptNumeroIdentidadRemitente").empty();
        $("#label_iptNumeroIdentidadRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_numero'] ?></del><br>" + jsnDoc.emisor.ruc);
        $("#label_iptNumeroIdentidadRemitente").css("color", "orange");
        SetValMDL("#RD_iptNumeroIdentidadRemitente", jsnDoc.emisor.ruc);
    }

    if (jsnDoc.emisor.razon_social != '<?= $rsDcnDocumento['dcu_rte_nombre'] ?>') {
    $("#label_iptNombreRemitente").empty();
    $("#label_iptNombreRemitente").append('<del><?= $rsDcnDocumento['dcu_rte_nombre'] ?></del><br>' + jsnDoc.emisor.razon_social);
    $("#label_iptNombreRemitente").css("color", "orange");
    SetValMDL("#RD_iptNombreRemitente", jsnDoc.emisor.razon_social);
    }

    if (jsnDoc.emisor_direccion != "<?= $rsDcnDocumento['dcu_rte_direccion'] ?>") {
    $("#label_iptDireccionRemitente").empty();
    $("#label_iptDireccionRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_direccion'] ?></del><br>" + jsnDoc.emisor_direccion);
    $("#label_iptDireccionRemitente").css("color", "orange");
    SetValMDL("#RD_iptDireccionRemitente", jsnDoc.emisor_direccion);
    }

    if (jsnDoc.emisor.estado != "<?= $rsDcnDocumento['dcu_rte_estado'] ?>") {
    $("#label_iptEstadoRemitente").empty();
    $("#label_iptEstadoRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_estado'] ?></del><br>" + jsnDoc.emisor.estado);
    $("#label_iptEstadoRemitente").css("color", "orange");
    SetValMDL("#RD_iptEstadoRemitente", jsnDoc.emisor.estado);
    }

    if (jsnDoc.emisor.condicion != "<?= $rsDcnDocumento['dcu_rte_condicion'] ?>") {
    $("#label_iptCondicionRemitente").empty();
    $("#label_iptCondicionRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_condicion'] ?></del><br>" + jsnDoc.emisor.condicion);
    $("#label_iptCondicionRemitente").css("color", "orange");
    SetValMDL("#RD_iptCondicionRemitente", jsnDoc.emisor.condicion);
    }

    var serie_numero = jsnDoc.serie + "-" + jsnDoc.numero;
    if (serie_numero != "<?= $rsDcnDocumento['dcu_serie_numero'] ?>") {
    $("#label_iptSerieNumeroDocumento").empty();
    $("#label_iptSerieNumeroDocumento").append("<del><?= $rsDcnDocumento['dcu_serie_numero'] ?></del> " + serie_numero);
    $("#label_iptSerieNumeroDocumento").css("color", "orange");
    SetValMDL("#RD_iptSerieNumeroDocumento", serie_numero);
    }

    if (jsnDoc.fecha_emision != "<?= $rsDcnDocumento['dcu_fecha_emision_format'] ?>") {
    $("#label_iptFechaEmision").empty();
    $("#label_iptFechaEmision").append("<del><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></del><br>" + jsnDoc.fecha_emision);
    $("#label_iptFechaEmision").css("color", "orange");
    SetValMDL("#RD_iptFechaEmision", jsnDoc.fecha_emision);
    }

    if (jsnDoc.fecha_vencimiento == undefined) {
        $("#label_iptFechaVencimiento").empty();
        $("#label_iptFechaVencimiento").append("<?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?><br>Fecha no definida en el XML<br>Se usará la fecha ya existente");
        $("#label_iptFechaVencimiento").css("color", "orange");
        SetValMDL("#RD_iptFechaVencimiento", "<?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?>");
    } else {
        if (jsnDoc.fecha_vencimiento != "<?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?>") {
        $("#label_iptFechaVencimiento").empty();
        $("#label_iptFechaVencimiento").append("<del><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></del><br>" + jsnDoc.fecha_vencimiento);
        $("#label_iptFechaVencimiento").css("color", "orange");
        SetValMDL("#RD_iptFechaVencimiento", jsnDoc.fecha_vencimiento);
    }
    }

    if (jsnDoc.tipo_moneda == <?= $rsTipoMoneda['tim_id'] ?> && jsnDoc.sub_total == <?= $rsDcnDocumento['dcu_importe'] ?>) {
    SetValMDL("#RD_iptTipoMoneda", jsnDoc.tipo_moneda);
    SetValMDL("#RD_iptImporte", jsnDoc.sub_total);
    }
    else {
        simbolo = "S/";
        if (jsnDoc.tipo_moneda == 2) {
            simbolo = "$";
        }
        $("#label_importe_total").empty();
        $("#label_importe_total").append("<?= $rsTipoMoneda['tim_simbolo'] ?> <span><?= $rsDcnDocumento['dcu_importe'] ?></span><br>" + simbolo + " " + jsnDoc.sub_total + "<br>La moneda y/o monto no son iguales al documento base");
        $("#label_importe_total").css("color", "red");
        $('#saveButtonXML').hide();
    }

    SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
    SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);

    /* SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
    SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
    SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor_direccion);
    SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
    SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
    SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
    SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
    SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision);
    SetValMDL('#RD_iptFechaVencimiento', jsnDoc.fecha_vencimiento);
    SetValMDL('#RD_iptReferencia', jsnDoc.concepto);
    SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
    SetValMDL('#RD_iptImporte', jsnDoc.sub_total); */
    }
    else if (jsn.tipo_documento == 15 || jsn.tipo_documento ==
        17) { // NOTA DE CREDITO ELECTRÓNICA O NOTA DE DÉBIDO ELECTRÓNICA                                
        $('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));
        if (jsnDoc.emisor.ruc != <?= $rsDcnDocumento['dcu_rte_numero'] ?>) {
        $("#label_iptNumeroIdentidadRemitente").empty();
        $("#label_iptNumeroIdentidadRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_numero'] ?></del><br>" + jsnDoc.emisor.ruc);
        $("#label_iptNumeroIdentidadRemitente").css("color", "orange");
        SetValMDL("#RD_iptNumeroIdentidadRemitente", jsnDoc.emisor.ruc);
    }

    if (jsnDoc.emisor.razon_social != '<?= $rsDcnDocumento['dcu_rte_nombre'] ?>') {
    $("#label_iptNombreRemitente").empty();
    $("#label_iptNombreRemitente").append('<del><?= $rsDcnDocumento['dcu_rte_nombre'] ?></del><br>' + jsnDoc.emisor.razon_social);
    $("#label_iptNombreRemitente").css("color", "orange");
    SetValMDL("#RD_iptNombreRemitente", jsnDoc.emisor.razon_social);
    }

    if (jsnDoc.emisor.direccion != "<?= $rsDcnDocumento['dcu_rte_direccion'] ?>") {
    $("#label_iptDireccionRemitente").empty();
    $("#label_iptDireccionRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_direccion'] ?></del><br>" + jsnDoc.emisor.direccion);
    $("#label_iptDireccionRemitente").css("color", "orange");
    SetValMDL("#RD_iptDireccionRemitente", jsnDoc.emisor.direccion);
    }

    if (jsnDoc.emisor.estado != "<?= $rsDcnDocumento['dcu_rte_estado'] ?>") {
    $("#label_iptEstadoRemitente").empty();
    $("#label_iptEstadoRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_estado'] ?></del><br>" + jsnDoc.emisor.estado);
    $("#label_iptEstadoRemitente").css("color", "orange");
    SetValMDL("#RD_iptEstadoRemitente", jsnDoc.emisor.estado);
    }

    if (jsnDoc.emisor.condicion != "<?= $rsDcnDocumento['dcu_rte_condicion'] ?>") {
    $("#label_iptCondicionRemitente").empty();
    $("#label_iptCondicionRemitente").append("<del><?= $rsDcnDocumento['dcu_rte_condicion'] ?></del><br>" + jsnDoc.emisor.condicion);
    $("#label_iptCondicionRemitente").css("color", "orange");
    SetValMDL("#RD_iptCondicionRemitente", jsnDoc.emisor.condicion);
    }

    var serie_numero = jsnDoc.serie + "-" + jsnDoc.numero;
    if (serie_numero != "<?= $rsDcnDocumento['dcu_serie_numero'] ?>") {
    $("#label_iptSerieNumeroDocumento").empty();
    $("#label_iptSerieNumeroDocumento").append("<del><?= $rsDcnDocumento['dcu_serie_numero'] ?></del> " + serie_numero);
    $("#label_iptSerieNumeroDocumento").css("color", "orange");
    SetValMDL("#RD_iptSerieNumeroDocumento", serie_numero);
    }

    if (jsnDoc.fecha_emision != "<?= $rsDcnDocumento['dcu_fecha_emision_format'] ?>") {
    $("#label_iptFechaEmision").empty();
    $("#label_iptFechaEmision").append("<del><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></del><br>" + jsnDoc.fecha_emision);
    $("#label_iptFechaEmision").css("color", "orange");
    SetValMDL("#RD_iptFechaEmision", jsnDoc.fecha_emision);
    }

    if (jsnDoc.tipo_moneda == <?= $rsTipoMoneda['tim_id'] ?> && jsnDoc.importe == <?= $rsDcnDocumento['dcu_importe'] ?>) {
    SetValMDL("#RD_iptTipoMoneda", jsnDoc.tipo_moneda);
    SetValMDL("#RD_iptImporte", jsnDoc.importe);
    }
    else {
        simbolo = "S/";
        if (jsnDoc.tipo_moneda == 2) {
            simbolo = "$";
        }
        $("#label_importe_total").empty();
        $("#label_importe_total").append("<?= $rsTipoMoneda['tim_simbolo'] ?> <span><?= $rsDcnDocumento['dcu_importe'] ?></span><br>" + simbolo + " " + jsnDoc.importe + "<br>La moneda y/o monto no son iguales al documento base");
        $("#label_importe_total").css("color", "red");
        $('#saveButtonXML').hide();
    }

    SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
    SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);

    /* SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
    SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
    SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
    SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
    SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor.direccion);
    SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
    SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
    if(jsn.tipo_documento == 15) {
        SetValMDL('#RD_iptTipoNotaCredito', jsnDoc.tipo_nota_credito_id);
    } else if(jsn.tipo_documento == 17) {
        SetValMDL('#RD_iptTipoNotaDebito', jsnDoc.tipo_nota_debito_id);
    }
    SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
    SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
    SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision);
    SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
    SetValMDL('#RD_iptImporte', jsnDoc.importe); */
    }
    }
    else if (jsn.status == 1) {
        var _errorText = jsn.error;

        MainDialog({
            tipo: 'alert',
            titulo: 'Advertencia!',
            contenido: _errorText,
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
    }
    <?php } ?>



    });
    } else if (e.operation == 'remove') {
        $("#label_iptNumeroIdentidadRemitente").empty();
        $("#label_iptNumeroIdentidadRemitente").append("<?= $rsDcnDocumento['dcu_rte_numero'] ?>");
        $("#label_iptNumeroIdentidadRemitente").css("color", "black");

        $("#label_iptNombreRemitente").empty();
        $("#label_iptNombreRemitente").append('<?= $rsDcnDocumento['dcu_rte_nombre'] ?>');
        $("#label_iptNombreRemitente").css("color", "black");

        $("#label_iptDireccionRemitente").empty();
        $("#label_iptDireccionRemitente").append("<?= $rsDcnDocumento['dcu_rte_direccion'] ?>");
        $("#label_iptDireccionRemitente").css("color", "black");

        $("#label_iptSerieNumeroDocumento").empty();
        $("#label_iptSerieNumeroDocumento").append("<?= $rsDcnDocumento['dcu_serie_numero'] ?>");
        $("#label_iptSerieNumeroDocumento").css("color", "black");

        $("#label_iptFechaEmision").empty();
        $("#label_iptFechaEmision").append("<?= $rsDcnDocumento['dcu_fecha_emision_format'] ?>");
        $("#label_iptFechaEmision").css("color", "black");

        $("#label_iptFechaVencimiento").empty();
        $("#label_iptFechaVencimiento").append("<?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?>");
        $("#label_iptFechaVencimiento").css("color", "black");

        $("#label_importe_total").empty();
        $("#label_importe_total").append("<?= $rsTipoMoneda['tim_simbolo'] ?> <span><?= $rsDcnDocumento['dcu_importe'] ?></span>");
        $("#label_importe_total").css("color", "black");

        $('#saveButtonXML').hide();
        //clearFrm();
        //clearAllErrorFrm();
        SetDsblMDL('#RD_iptFechaVencimiento', false);
        //_RD_iptFechaVencimiento.enable(false);
        SetDsblMDL('#RD_iptConsultarSunat', false);
        SetDsblMDL('#RD_iptEstadoDocumento', false);
        SetDsblMDL('#RD_btnVistaPrevia', false);
        SetDsblMDL('#RD_iptTipoPago', false);
        SetDsblMDL('#RD_iptFormaPago', false);
        SetDsblMDL('#RD_iptObservacion', false);
    }
    }
    });

    $('#RD_frmDocumento').ajaxForm({
        dataType: 'json',
        success: function(data) {

            //clearAllErrorFrm();

            if (data.status == 1) {
                if (data.error.RD_iptClaseDocumento !== undefined && data.error.RD_iptClaseDocumento !=
                    '') {
                    SetErrMDL('#RD_iptClaseDocumento', false);
                }
                if (data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento != '') {
                    SetErrMDL('#RD_iptTipoDocumento', false);
                }
                if (data.error.RD_iptFechaRecepcion !== undefined && data.error.RD_iptFechaRecepcion !=
                    '') {
                    SetErrMDL('#RD_iptFechaRecepcion', true, true);
                }
                if (data.error.RD_iptEmpresa !== undefined && data.error.RD_iptEmpresa != '') {
                    SetErrMDL('#RD_iptEmpresa', false);
                }
                if (data.error.RD_iptEmpresaArea !== undefined && data.error.RD_iptEmpresaArea != '') {
                    SetErrMDL('#RD_iptEmpresaArea', false);
                }
                if (data.error.RD_iptLocalidad !== undefined && data.error.RD_iptLocalidad != '') {
                    SetErrMDL('#RD_iptLocalidad', false);
                }
                if (data.error.RD_iptTipoMotivo !== undefined && data.error.RD_iptTipoMotivo != '') {
                    SetErrMDL('#RD_iptTipoMotivo', false);
                }
                if (data.error.RD_iptNumeroIdentidadRemitente !== undefined && data.error
                    .RD_iptNumeroIdentidadRemitente != '') {
                    SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
                }
                if (data.error.RD_iptNombreRemitente !== undefined && data.error.RD_iptNombreRemitente !=
                    '') {
                    SetErrMDL('#RD_iptNombreRemitente', false);
                }
                if (data.error.RD_iptDireccionRemitente !== undefined && data.error
                    .RD_iptDireccionRemitente != '') {
                    SetErrMDL('#RD_iptDireccionRemitente', false);
                }
                if (data.error.RD_iptEstadoRemitente !== undefined && data.error.RD_iptEstadoRemitente !=
                    '') {
                    SetErrMDL('#RD_iptEstadoRemitente', false);
                }
                if (data.error.RD_iptCondicionRemitente !== undefined && data.error
                    .RD_iptCondicionRemitente != '') {
                    SetErrMDL('#RD_iptCondicionRemitente', false);
                }
                if (data.error.RD_iptTipoNotaCredito !== undefined && data.error.RD_iptTipoNotaCredito !=
                    '') {
                    SetErrMDL('#RD_iptTipoNotaCredito', false);
                }
                if (data.error.RD_iptTipoNotaDebito !== undefined && data.error.RD_iptTipoNotaDebito !=
                    '') {
                    SetErrMDL('#RD_iptTipoNotaDebito', false);
                }
                if (data.error.RD_iptSerieDocumento !== undefined && data.error.RD_iptSerieDocumento !=
                    '') {
                    SetErrMDL('#RD_iptSerieDocumento', false);
                }
                if (data.error.RD_iptNumeroDocumento !== undefined && data.error.RD_iptNumeroDocumento !=
                    '') {
                    SetErrMDL('#RD_iptNumeroDocumento', false);
                }
                if (data.error.RD_iptNumeroSuministroDocumento !== undefined && data.error
                    .RD_iptNumeroSuministroDocumento != '') {
                    SetErrMDL('#RD_iptNumeroSuministroDocumento', false);
                }
                if (data.error.RD_iptNumeroReciboDocumento !== undefined && data.error
                    .RD_iptNumeroReciboDocumento != '') {
                    SetErrMDL('#RD_iptNumeroReciboDocumento', false);
                }
                if (data.error.RD_iptCodigoCdaDocumento !== undefined && data.error
                    .RD_iptCodigoCdaDocumento != '') {
                    SetErrMDL('#RD_iptCodigoCdaDocumento', false);
                }
                if (data.error.RD_iptFechaEmision !== undefined && data.error.RD_iptFechaEmision != '') {
                    SetErrMDL('#RD_iptFechaEmision', true, true);
                }
                if (data.error.RD_iptFechaVencimiento !== undefined && data.error.RD_iptFechaVencimiento !=
                    '') {
                    SetErrMDL('#RD_iptFechaVencimiento', true, true);
                }
                if (data.error.RD_ipPeriodoFacturacionDocumento !== undefined && data.error
                    .RD_ipPeriodoFacturacionDocumento != '') {
                    SetErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
                }
                if (data.error.RD_iptCodigoCdaDocumento !== undefined && data.error
                    .RD_iptCodigoCdaDocumento != '') {
                    SetErrMDL('#RD_iptCodigoCdaDocumento', false);
                }
                if (data.error.RD_iptReferencia !== undefined && data.error.RD_iptReferencia != '') {
                    SetErrMDL('#RD_iptReferencia', false);
                }
                if (data.error.RD_iptTipoMoneda !== undefined && data.error.RD_iptTipoMoneda != '') {
                    SetErrMDL('#RD_iptTipoMoneda', false);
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
                if (data.error.RD_iptPeriodoSemana !== undefined && data.error.RD_iptPeriodoSemana != '') {
                    SetErrMDL('#RD_iptPeriodoSemana', false);
                }
                if (data.error.error_semana_programacion !== undefined && data.error
                    .error_semana_programacion != '') {
                    alert(data.error.error_semana_programacion);
                }
                if (data.error.RD_iptEstadoDocumento !== undefined && data.error.RD_iptEstadoDocumento !=
                    '') {
                    SetErrMDL('#RD_iptEstadoDocumento', false);
                }
                if (data.error.RD_iptContiene !== undefined && data.error.RD_iptContiene != '') {
                    SetErrMDL('#RD_iptContiene', false);
                }
                if (data.error.RD_iptObservacion !== undefined && data.error.RD_iptObservacion != '') {
                    SetErrMDL('#RD_iptObservacion', false);
                }
                //agregago
                if (data.error.RD_iptFechaVencimientoOrden !== undefined && data.error
                    .RD_iptFechaVencimientoOrden != '') {
                    SetErrMDL('#RD_iptFechaVencimientoOrden', true, true);
                }
                //termina
                if (data.error.error_falta_archivo !== undefined && data.error.error_falta_archivo != '') {
                    alert(data.error.error_falta_archivo);
                }
                if (data.error.error_documento_existente !== undefined && data.error
                    .error_documento_existente != '') {
                    alert(data.error.error_documento_existente);
                }
            }
            if (data.status == 2) {
                //location.href = '/#documentos/listado-documentos-nuevos';
                location.reload();
            }
        }
    });

    var dataSourceListadoDocumentoOrdenes = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/documentos/wsg/procesos-listado-documento-cuota/listado-documento-nuevo/<?= $rsDcnDocumento['dcu_id'] ?>",
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
                var object = {};
                object.params = JSON.stringify($.makeArray(options));
                _parameterMap = object;
                return object;
            }
        },
        pageSize: 100,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "id_cuota",
                fields: {
                    //f_vencimiento: {type: "date", editable: false},
                    //semana: {type: "enums", editable: false},
                    //nombre_proveedor: {type: "string", editable: false},
                    //importe: {type: "enums", editable: false},
                    //f_registro: {type: "date", editable: false},
                    //h_registro: {type: "date", editable: false}
                }
            }
        },

    });

    var dataSourceListadoDocumentoOrdenesPrevio = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/documentos/wsg/procesos-listado-documento-cuota/listado-documento-previo/<?= $rsDcnDocumento['dcu_id'] ?>",
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
                var object = {};
                object.params = JSON.stringify($.makeArray(options));
                _parameterMap = object;
                return object;
            }
        },
        pageSize: 100,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "id_cuota",
                fields: {
                    //f_vencimiento: {type: "date", editable: false},
                    //semana: {type: "enums", editable: false},
                    //nombre_proveedor: {type: "string", editable: false},
                    //importe: {type: "enums", editable: false},
                    //f_registro: {type: "date", editable: false},
                    //h_registro: {type: "date", editable: false}
                }
            }
        },

    });

    var gridPagos = $("#gridListadoDocumentoOrdenes").kendoGrid({
        dataSource: dataSourceListadoDocumentoOrdenes,
        height: 350,
        filterable: false,
        resizable: true,
        scrollable: true,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 1,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        columns: [
            { field: "", width: "15px", template: "#= tool #", sortable: false },
            { field: "documento", title: 'Documento', width: '50px', sortable: false, filterable: false },
            {
                field: "orden_pago",
                title: 'Orden de pago',
                width: "40px",
                sortable: false,
                filterable: false
            },
            { field: "importe", title: 'Importe', width: "35px", sortable: false, filterable: false },
            { field: "retenido", title: 'Retención', width: '30px', sortable: false, filterable: false },
            { field: "semana", title: 'Sem.', width: "18px", sortable: false, filterable: false },
            {
                field: "vencimiento",
                title: 'Vencimiento',
                width: "40px",
                sortable: false,
                filterable: false
            },
            {
                field: "estado",
                title: 'Estado',
                width: "40px",
                template: "#= tpl_estado #",
                filterable: false
            },
            { field: "", width: "15px", template: "#= tool_icon #", sortable: false },
        ],
        dataBound: function() {
            UpdateMDL();

            $('.LD_linkEditarDocumentoNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Editar semana de programación',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/documentos/wsg/procesos-listado-documento/contenido-editar-orden',
                        datos: {idOrden: _idOrden},
                        frmAjx: {
                            idFrm: '#AC_frmEditarOrden',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error !== undefined && data.error != '') {
                                        if (data.error.AC_iptIdOrden !== undefined &&
                                            data.error.AC_iptIdOrden != '') {
                                            alert(data.error.AC_iptIdOrden);
                                        }
                                        if (data.error.RD_iptFechaProgramacion !==
                                            undefined && data.error
                                            .RD_iptFechaProgramacion != '') {
                                            alert(data.error.RD_iptFechaProgramacion);
                                        }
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
                            idCancelar: '#BP_btnDialogPromptSmallCancelar',
                            texto: 'Cerrar'
                        }
                    }
                });
            });

            $('.LD_linkAnularDocumentoNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por dividir el documento. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-listado-documento-cuota/anular-documento-nuevo',
                                        data: {idOrden: _idOrden}
                                    })
                                    .done(function(jsn) {
                                        var rsp = $.parseJSON(jsn);
                                        $('#gridListadoDocumentoOrdenes').fadeOut();
                                        $('#gridListadoDocumentoOrdenesPrevio')
                                            .fadeIn();
                                        SetValMDL('#RD_iptSaldoFracc', rsp
                                            .importeFracc);
                                        dataSourceListadoDocumentoOrdenesPrevio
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

            $('.LD_linkAplicarRetencionNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cálculos contables',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-calculos-contables-nuevo',
                        datos: {idOrden: _idOrden},
                        frmAjx: {
                            idFrm: '#LC_frmCalculosContablesNuevo',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.DA_iptImporteDet !== undefined &&
                                        data.error.DA_iptImporteDet != '') {
                                        SetErrMDL('#DA_iptImporteDet', false);
                                    }
                                    if (data.error.DA_iptPorcentajeDet !== undefined &&
                                        data.error.DA_iptPorcentajeDet != '') {
                                        SetErrMDL('#DA_iptPorcentajeDet', false);
                                    }
                                    if (data.error.DA_iptMontoDet !== undefined && data
                                        .error.DA_iptMontoDet != '') {
                                        SetErrMDL('#DA_iptMontoDet', false);
                                    }
                                    if (data.error.DA_iptImporteTotalDet !==
                                        undefined && data.error.DA_iptImporteTotalDet !=
                                        '') {
                                        SetErrMDL('#DA_iptImporteTotalDet', false);
                                    }
                                    <?php if ($rsTipoMoneda['tim_id'] != constant('ID_TIPO_MONEDA_POR_DEFECTO')) { ?>
                                    if (data.error.DA_iptValorCambioDet !== undefined &&
                                        data.error.DA_iptValorCambioDet != '') {
                                        SetErrMDL('#DA_iptValorCambioDet', false);
                                    }
                                    if (data.error.DA_iptMontoCambioDet !== undefined &&
                                        data.error.DA_iptMontoCambioDet != '') {
                                        SetErrMDL('#DA_iptMontoCambioDet', false);
                                    }
                                    if (data.error.DA_iptImporteCambioDet !==
                                        undefined && data.error
                                        .DA_iptImporteCambioDet != '') {
                                        SetErrMDL('#DA_iptImporteCambioDet', false);
                                    }
                                    <?php } ?>
                                    if (data.error.DA_iptNroPagoRet !== undefined &&
                                        data.error.DA_iptNroPagoRet != '') {
                                        SetErrMDL('#DA_iptNroPagoRet', false);
                                    }
                                    if (data.error.DA_iptImportePagoRet !== undefined &&
                                        data.error.DA_iptImportePagoRet != '') {
                                        SetErrMDL('#DA_iptImportePagoRet', false);
                                    }
                                    if (data.error.DA_iptPorcentajeRet !== undefined &&
                                        data.error.DA_iptPorcentajeRet != '') {
                                        SetErrMDL('#DA_iptPorcentajeRet', false);
                                    }
                                    if (data.error.DA_iptImporteRet !== undefined &&
                                        data.error.DA_iptImporteRet != '') {
                                        SetErrMDL('#DA_iptImporteRet', false);
                                    }
                                    if (data.error.DA_iptPorcentajePer !== undefined &&
                                        data.error.DA_iptPorcentajePer != '') {
                                        SetErrMDL('#DA_iptPorcentajePer', false);
                                    }
                                    if (data.error.DA_iptImportePer !== undefined &&
                                        data.error.DA_iptImportePer != '') {
                                        SetErrMDL('#DA_iptImportePer', false);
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

            $('.LD_linkRetrocederDocumentoNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por retroceder al estado "Verificado" la letra. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-listado-documento-cuota/retroceder-documento-nuevo',
                                        data: {idOrden: _idOrden}
                                    })
                                    .done(function(jsn) {
                                        dataSourceListadoDocumentoOrdenes.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LD_linkDeshacerRetencionNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por deshacer la retencion. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-listado-documento-cuota/deshacer-retencion-nuevo',
                                        data: {idOrden: _idOrden}
                                    })
                                    .done(function(jsn) {
                                        location.reload()
                                        //dataSourceListadoDocumentoOrdenes.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LD_linkAplicarDetraccionNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cálculos contables',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-calculos-contables',
                        datos: {idDocumento: _idDocumento, idOrden: _idOrden, tipoRegimen: 2},
                        frmAjx: {
                            idFrm: '#LC_frmCalculosContables',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.DA_iptImporteDet !== undefined &&
                                        data.error.DA_iptImporteDet != '') {
                                        SetErrMDL('#DA_iptImporteDet', false);
                                    }
                                    if (data.error.DA_iptPorcentajeDet !== undefined &&
                                        data.error.DA_iptPorcentajeDet != '') {
                                        SetErrMDL('#DA_iptPorcentajeDet', false);
                                    }
                                    if (data.error.DA_iptMontoDet !== undefined && data
                                        .error.DA_iptMontoDet != '') {
                                        SetErrMDL('#DA_iptMontoDet', false);
                                    }
                                    if (data.error.DA_iptImporteTotalDet !==
                                        undefined && data.error.DA_iptImporteTotalDet !=
                                        '') {
                                        SetErrMDL('#DA_iptImporteTotalDet', false);
                                    }
                                    <?php if ($rsTipoMoneda['tim_id'] != constant('ID_TIPO_MONEDA_POR_DEFECTO')) { ?>
                                    if (data.error.DA_iptValorCambioDet !== undefined &&
                                        data.error.DA_iptValorCambioDet != '') {
                                        SetErrMDL('#DA_iptValorCambioDet', false);
                                    }
                                    if (data.error.DA_iptMontoCambioDet !== undefined &&
                                        data.error.DA_iptMontoCambioDet != '') {
                                        SetErrMDL('#DA_iptMontoCambioDet', false);
                                    }
                                    if (data.error.DA_iptImporteCambioDet !==
                                        undefined && data.error
                                        .DA_iptImporteCambioDet != '') {
                                        SetErrMDL('#DA_iptImporteCambioDet', false);
                                    }
                                    <?php } ?>
                                    if (data.error.DA_iptNroPagoRet !== undefined &&
                                        data.error.DA_iptNroPagoRet != '') {
                                        SetErrMDL('#DA_iptNroPagoRet', false);
                                    }
                                    if (data.error.DA_iptImportePagoRet !== undefined &&
                                        data.error.DA_iptImportePagoRet != '') {
                                        SetErrMDL('#DA_iptImportePagoRet', false);
                                    }
                                    if (data.error.DA_iptPorcentajeRet !== undefined &&
                                        data.error.DA_iptPorcentajeRet != '') {
                                        SetErrMDL('#DA_iptPorcentajeRet', false);
                                    }
                                    if (data.error.DA_iptImporteRet !== undefined &&
                                        data.error.DA_iptImporteRet != '') {
                                        SetErrMDL('#DA_iptImporteRet', false);
                                    }
                                    if (data.error.DA_iptPorcentajePer !== undefined &&
                                        data.error.DA_iptPorcentajePer != '') {
                                        SetErrMDL('#DA_iptPorcentajePer', false);
                                    }
                                    if (data.error.DA_iptImportePer !== undefined &&
                                        data.error.DA_iptImportePer != '') {
                                        SetErrMDL('#DA_iptImportePer', false);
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

            $('.LD_linkDeshacerDetraccionNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por deshacer la retencion. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-listado-documento-cuota/deshacer-detraccion-nuevo',
                                        data: {idOrden: _idOrden}
                                    })
                                    .done(function(jsn) {
                                        location.reload()
                                        //dataSourceListadoDocumentoOrdenes.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LD_linkAplicarPercepcionNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('idorden');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cálculos contables',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-calculos-contables',
                        datos: {idDocumento: _idDocumento, idOrden: _idOrden, tipoRegimen: 4},
                        frmAjx: {
                            idFrm: '#LC_frmCalculosContables',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.DA_iptImporteDet !== undefined &&
                                        data.error.DA_iptImporteDet != '') {
                                        SetErrMDL('#DA_iptImporteDet', false);
                                    }
                                    if (data.error.DA_iptPorcentajeDet !== undefined &&
                                        data.error.DA_iptPorcentajeDet != '') {
                                        SetErrMDL('#DA_iptPorcentajeDet', false);
                                    }
                                    if (data.error.DA_iptMontoDet !== undefined && data
                                        .error.DA_iptMontoDet != '') {
                                        SetErrMDL('#DA_iptMontoDet', false);
                                    }
                                    if (data.error.DA_iptImporteTotalDet !==
                                        undefined && data.error.DA_iptImporteTotalDet !=
                                        '') {
                                        SetErrMDL('#DA_iptImporteTotalDet', false);
                                    }
                                    <?php if ($rsTipoMoneda['tim_id'] != constant('ID_TIPO_MONEDA_POR_DEFECTO')) { ?>
                                    if (data.error.DA_iptValorCambioDet !== undefined &&
                                        data.error.DA_iptValorCambioDet != '') {
                                        SetErrMDL('#DA_iptValorCambioDet', false);
                                    }
                                    if (data.error.DA_iptMontoCambioDet !== undefined &&
                                        data.error.DA_iptMontoCambioDet != '') {
                                        SetErrMDL('#DA_iptMontoCambioDet', false);
                                    }
                                    if (data.error.DA_iptImporteCambioDet !==
                                        undefined && data.error
                                        .DA_iptImporteCambioDet != '') {
                                        SetErrMDL('#DA_iptImporteCambioDet', false);
                                    }
                                    <?php } ?>
                                    if (data.error.DA_iptNroPagoRet !== undefined &&
                                        data.error.DA_iptNroPagoRet != '') {
                                        SetErrMDL('#DA_iptNroPagoRet', false);
                                    }
                                    if (data.error.DA_iptImportePagoRet !== undefined &&
                                        data.error.DA_iptImportePagoRet != '') {
                                        SetErrMDL('#DA_iptImportePagoRet', false);
                                    }
                                    if (data.error.DA_iptPorcentajeRet !== undefined &&
                                        data.error.DA_iptPorcentajeRet != '') {
                                        SetErrMDL('#DA_iptPorcentajeRet', false);
                                    }
                                    if (data.error.DA_iptImporteRet !== undefined &&
                                        data.error.DA_iptImporteRet != '') {
                                        SetErrMDL('#DA_iptImporteRet', false);
                                    }
                                    if (data.error.DA_iptPorcentajePer !== undefined &&
                                        data.error.DA_iptPorcentajePer != '') {
                                        SetErrMDL('#DA_iptPorcentajePer', false);
                                    }
                                    if (data.error.DA_iptImportePer !== undefined &&
                                        data.error.DA_iptImportePer != '') {
                                        SetErrMDL('#DA_iptImportePer', false);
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


        }

    }).data("kendoGrid");

    var gridPagosPrevio = $("#gridListadoDocumentoOrdenesPrevio").kendoGrid({
        dataSource: dataSourceListadoDocumentoOrdenesPrevio,
        height: 350,
        filterable: false,
        resizable: true,
        scrollable: true,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 1,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        columns: [
            { field: "", width: "15px", template: "#= tool #", sortable: false },
            { field: "documento", title: 'Documento', width: '60px', sortable: false, filterable: false },
            {
                field: "orden_pago",
                title: 'Orden de pago',
                width: "45px",
                sortable: false,
                filterable: false
            },
            { field: "importe", title: 'Importe', width: "40px", sortable: false, filterable: false },
            { field: "semana", title: 'Sem.', width: "18px", sortable: false, filterable: false },
            {
                field: "vencimiento",
                title: 'Vencimiento',
                width: "50px",
                sortable: false,
                filterable: false
            },
            {
                field: "estado",
                title: 'Estado',
                width: "40px",
                template: "#= tpl_estado #",
                filterable: false
            },
            { field: "", width: "15px", template: "#= tool_icon #", sortable: false },
        ],
        dataBound: function() {
            UpdateMDL();

            $('.LD_linkQuitarDocumentoNuevo').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por quitar la orden. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-listado-documento-cuota/quitar-documento-nuevo/<?= $rsDcnDocumento['dcu_id'] ?>',
                                        data: {idKey: _idKey}
                                    })
                                    .done(function(jsn) {
                                        var rsp = $.parseJSON(jsn);
                                        /*$('#gridListadoDocumentoOrdenes').fadeOut();
                                        $('#gridListadoDocumentoOrdenesPrevio').fadeIn();*/
                                        SetValMDL('#RD_iptSaldoFracc', rsp
                                            .importeFracc);
                                        dataSourceListadoDocumentoOrdenesPrevio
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
        }
    }).data("kendoGrid");

    $('#LD_btnGuardarOrden').click(function(e) {
        e.preventDefault();

        $.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-listado-documento-cuota/guardar-documento-nuevo/<?= $rsDcnDocumento['dcu_id'] ?>',
                data: {
                    RR_iptVencimiento: $('#RR_iptVencimiento').val(),
                    RR_iptInmporte: $('#RR_iptInmporte').val(),
                }
            })
            .done(function(jsn) {
                //var rsp = $.parseJSON(jsn);
                if (jsn.status == 1) {
                    if (jsn.error.error_guardar !== undefined && jsn.error.error_guardar != '') {
                        alert(jsn.error.error_guardar);
                    }
                } else if (jsn.status == 2) {
                    var dataMsjAgregar = {message: 'Se guardo correctamente!'};            
                    var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

                    mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregar);

                    RtrMDL('#RR_iptVencimiento', false);
                    RtrMDL('#RR_iptInmporte', false);
                    $('#gridListadoDocumentoOrdenes').fadeIn();
                    $('#gridListadoDocumentoOrdenesPrevio').fadeOut();
                    //dataSourceListadoDocumentoOrdenes.read();
                    location.reload();
                }
            });
    });

    $('#LD_btnAgregarOrden').click(function(e) {
        e.preventDefault();

        $.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-listado-documento-cuota/agregar-documento-nuevo/<?= $rsDcnDocumento['dcu_id'] ?>',
                data: {
                    RR_iptVencimiento: $('#RR_iptVencimiento').val(),
                    RR_iptInmporte: parseFloat($('#RR_iptInmporte').val()),
                }
            })
            .done(function(jsn) {
                //var rsp = $.parseJSON(jsn);
                if (jsn.status == 1) {
                    if (jsn.error.error_valor_ingresado !== undefined && jsn.error.error_valor_ingresado !=
                        '') {
                        alert(jsn.error.error_valor_ingresado);
                    }
                } else if (jsn.status == 2) {
                    var dataMsjAgregar = {message: 'Se agrego correctamente!'};            
                    var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

                    mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregar);

                    RtrMDL('#RR_iptVencimiento', true);
                    RtrMDL('#RR_iptInmporte', true);
                    $('#gridListadoDocumentoOrdenes').fadeOut();
                    $('#gridListadoDocumentoOrdenesPrevio').fadeIn();
                    SetValMDL('#RD_iptSaldoFracc', jsn.importeFracc);
                    dataSourceListadoDocumentoOrdenesPrevio.read();
                }
            });
    });

    $('#RD_btnBuscarSemana').click(function(e) {
        e.preventDefault();
        buscarSemana();
    });

    $('#RR_iptVencimiento').change(function() {

        var _fecha = $('#RR_iptVencimiento').val();

        $.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-ver-documento/ver-semana',
                data: {fecha: _fecha}
            })
            .done(function(jsn) {
                if (jsn.status == 1) {
                    if (jsn.error != '') {
                        $('.RD_iptSemPro').html(jsn.error);
                        //SetErrMDL('#RD_iptSemPro', false);
                    }
                }
                if (jsn.status == 2) {
                    if (jsn.data != '') {
                        SetValMDL('#RD_iptSem', jsn.data);
                    }
                }
            });
    });

    $('#RR_iptPorcentaje').change(function() {

        var _porcentaje = $('#RR_iptPorcentaje').val();

        $.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-ver-documento/calcular-importe',
                data: {porcentaje: _porcentaje, idDocumento: _idDocumento}
            })
            .done(function(jsn) {
                if (jsn.status == 1) {
                    if (jsn.error != '') {
                        $('.RR_iptInmporte').html(jsn.error);
                        //SetErrMDL('#RD_iptSemPro', false);
                    }
                }
                if (jsn.status == 2) {
                    if (jsn.data != '') {
                        SetValMDL('#RR_iptInmporte', jsn.data);
                    }
                }
            });
    });

    $('#VD_btnEditarDocumento').click(function(e) {
        e.preventDefault();
        location.href = '/#documentos/modificar-documento-nuevo/' + _idDocumento;
    });

    $('#LD_linkRegularizarDocumento').click(function(e) {
        var _idDocumento = '<?= $rsDcnDocumento['dcu_id'] ?>';
        e.preventDefault();

        MainDialog({
            tipo: 'prompt',
            titulo: 'Regularizar documento',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptXlarge',
            contenido: {
                url: '/documentos/wsg/procesos-listado-documento/contenido-regularizar-documento/',
                datos: {idDocumento: _idDocumento},
                frmAjx: {
                    idFrm: '#MD_frmRegularizarDocumento',
                    success: function(data) {
                        if (data.status == 1) {
                        	
                        	$.each(data.error, function(index, value){
                        		$.toast({
                        			class: 'error',
                        			message: value,
                        			displayTime: 5000,
                        		});
                        	});
                        
                        	
                            if (data.error.RD_iptTipoDocumento !== undefined && data.error
                                .RD_iptTipoDocumento != '') {
                                SetErrMDL('#RD_iptTipoDocumento', false);
                            }
                            if (data.error.error_tipo_documento !== undefined && data.error
                                .error_tipo_documento != '') {
                                alert(data.error.error_tipo_documento);
                            }
                            if (data.error.RD_iptSerieDocumento !== undefined && data.error
                                .RD_iptSerieDocumento != '') {
                                SetErrMDL('#RD_iptSerieDocumento', false);
                            }
                            if (data.error.RD_iptNumeroDocumento !== undefined && data.error
                                .RD_iptNumeroDocumento != '') {
                                SetErrMDL('#RD_iptNumeroDocumento', false);
                            }
                            if (data.error.RD_iptFechaEmision !== undefined && data.error
                                .RD_iptFechaEmision != '') {
                                SetErrMDL('#RD_iptFechaEmision', true, true);
                            }
                            if (data.error.RD_iptFechaVencimiento !== undefined && data.error
                                .RD_iptFechaVencimiento != '') {
                                SetErrMDL('#RD_iptFechaVencimiento', true, true);
                            }
                            if (data.error.RD_iptEstadoDocumento !== undefined && data.error
                                .RD_iptEstadoDocumento != '') {
                                SetErrMDL('#RD_iptEstadoDocumento', false);
                            }
                            if (data.error.RD_iptContiene !== undefined && data.error
                                .RD_iptContiene != '') {
                                SetErrMDL('#RD_iptContiene', false);
                            }
                        } else if (data.status == 2) {
                            mainDataSourceListadoDocumentosFinancieros.read();
                            $.toast({
                            	class: 'success',
                            	message: 'Completo',
                            	displayTime: 5000,
                            });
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
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                    texto: 'Cerrar'
                }
            }
        });
    });

    function buscarSemana() {

        var _fecha = $('#RR_iptVencimiento').val();

        $.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-ver-documento/ver-semana',
                data: {fecha: _fecha}
            })
            .done(function(jsn) {
                if (jsn.status == 1) {
                    if (jsn.error != '') {
                        $('.RD_iptSemPro').html(jsn.error);
                        //SetErrMDL('#RD_iptSemPro', false);
                    }
                }
                if (jsn.status == 2) {
                    if (jsn.data != '') {
                        SetValMDL('#RD_iptSem', jsn.data);
                    }
                }
            });
    }


 /* -------- */

 

    function modalFuncionalidadActualizarInformacion(){

		$("#modalActualizarInformacionOrden #menuRegistro .item").tab({
			ignoreFirstLoad: false,
            autoTabActivation: 'ActualizarInformacion',
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

                console.log({tabPath, parameterArray, historyEvent});

				switch(tabPath){
					case 'ActualizarInformacion':

                        FormValidation({ form: $('#modalActualizarInformacionOrden #formActualizarInformacion'), url: '/documentos/wsg/procesos-documento-starsoft/registro-datos', table: 'Documento', modal: $("#modalActualizarInformacionOrden"),
                        rules: { type: { identifier  : 'dcu_type', rules: [ { type   : 'empty' } ] },  destino: { identifier  : 'dcu_destino', rules: [ { type   : 'empty' } ] } }, closeModal: true, clear: true });

                        kendoDropDownList({ input: $("#modalActualizarInformacionOrden #TipoDocumento"), text: 'texto', value: 'value', dataSource: [{texto: 'Bienes', value: 1}, {texto: 'Servicio', value: 2 }], option: "-Seleccione-", label: "Tipo Documento"});
                        kendoDropDownList({ input: $("#modalActualizarInformacionOrden #DestinoOperacion"), text: 'texto', value: 'value', dataSource:[{texto: 'OP. GRAV. DEST. GRAV.', value: '001'},{texto: 'OP. GRAV. DEST. MIXTO', value: '002'},{texto: 'OP. GRAV. DEST. NO GRA', value: '003'}, {texto: 'OPER. NO GRAVADAS', value: '004'}, {texto: 'IMPORTACIÓN', value: '005'}] , option: "-Seleccione-", label: "Destino Operación" });

                        kendoDropDownList({ input: $("#modalActualizarInformacionOrden #CuentaContable"), text: 'doc_cunt_cnt_descripcion', value: 'doc_cunt_cnt_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'DocumentoCuentaContable' , option: "-Seleccione-", label: "Cuenta Contable" });

					break;
					
				}
			}
		});

	}

    function modalActualizarInformacionOrden(id){
		
		// let loading = $('#ContenedorPrincipalVentas').dimmer({
		// 	closable: true,
		// 	displayLoader: true,
		// 	loaderVariation: 'slow blue medium elastic',
		// 	loaderText: 'Cargando...'
		// }).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/documentos/wsg/procesos-documento-starsoft/seleccionar-datos-starsoft',
			data: { id: id, table: 'Documento'}
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalActualizarInformacionOrden").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

						modalFuncionalidadActualizarInformacion();

                        $("#modalActualizarInformacionOrden input[name='dcu_id']").val(_idDocumento);

                        if(jsn.datosDocumento['dcu_type']){

                            let type =  $('#modalActualizarInformacionOrden #formActualizarInformacion select[name="dcu_type"]').data("kendoDropDownList");

                            type.value(jsn.datosDocumento['dcu_type']);

                        }

                        if(jsn.datosDocumento['dcu_destino']){

                            let destino = $('#modalActualizarInformacionOrden #formActualizarInformacion select[name="dcu_destino"]').data("kendoDropDownList");

                            destino.value(jsn.datosDocumento['dcu_destino']);

                        }

                        if(jsn.datosDocumento['dcu_cuenta_contable']){

                            let cuentaContable = $('#modalActualizarInformacionOrden #formActualizarInformacion select[name="dcu_cuenta_contable"]').data("kendoDropDownList");

                            if(!cuentaContable.dataSource.data().some(item => item.value === jsn.datosDocumento['dcu_cuenta_contable'])){

                                cuentaContable.dataSource.add({ doc_cunt_cnt_descripcion: jsn.datosDocumento['doc_cunt_cnt_descripcion'], doc_cunt_cnt_id: jsn.datosDocumento['doc_cunt_cnt_id']});
                                cuentaContable.value(jsn.datosDocumento['doc_cunt_cnt_id']);

                            }  

                        }

					},
					onHidden: function(){
						
						$(this).find('#formActualizarInformacion').form('clear');

                        $("#modalActualizarInformacionOrden #menuRegistro .item").tab('cache remove', 'ActualizarInformacion');

                        let type =  $('#modalActualizarInformacionOrden #formActualizarInformacion select[name="dcu_type"]').data("kendoDropDownList");
                        type.value(-1);

                        let destino = $('#modalActualizarInformacionOrden #formActualizarInformacion select[name="dcu_destino"]').data("kendoDropDownList");

                        destino.value(-1);

                        let cuentaContable = $('#modalActualizarInformacionOrden #formActualizarInformacion select[name="dcu_cuenta_contable"]').data("kendoDropDownList");

					    cuentaContable.value(-1);
						
					},
					onApprove: function(e){
						
						$(this).find('#formActualizarInformacion').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			//loading.dimmer('hide');
			
		});
		
	}

    function modalFuncionalidadItem(){

        kendoDropDownList({ input: $("#modalRegistroItem #CuentaDocumento"), text: 'cnt_descripcion', value: 'cnt_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'Cuenta' , option: "-Seleccione-", label: "Cuenta Documento" });
        kendoDropDownList({ input: $("#modalRegistroItem #CentroCostos"), text: 'ecc_descripcion', value: 'ecc_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'CentroCosto', option: "-Seleccione-", label: "Centro Costos" });

        FormValidation({ form: $('#modalRegistroItem #formActualizarItem'), url: '/documentos/wsg/procesos-listado-documento/registro-item', modal: $("#modalRegistroItem"), grid: $("#ListadoItem"), 
        clear: true, rules: { cuenta: { identifier  : 'dcu_item__cnt_id', rules: [ { type   : 'empty' } ] }, centroCosto: { identifier  : 'dcu_item__ecc_id', rules: [ { type   : 'empty' } ] } } });

    }

    function modalRegistroItem(){
		
		$("#modalRegistroItem").dimmer('show');
		
		$("#modalRegistroItem").modal({
			autofocus: false,
			closable: false,
			onShow: function(){
				
				modalFuncionalidadItem();

			},
			onVisible: function(){
				
				$("#modalRegistroItem").dimmer('hide');
				
			},
			onApprove: function(){

				return false;

			}
			
		}).modal('show');
		
	}

    function modalEditarItem(id){

        let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');

        $.ajax({
			method: 'post',
			url: '/documentos/wsg/procesos-listado-documento/seleccionar-item',
			data: { id: id }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroItem").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

                        $("#modalRegistroItem").dimmer('show');

                        modalFuncionalidadItem();

                        $(this).find('#formActualizarItem').form('clear');

						let formActualizarItems = $(this).find('#formActualizarItem').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formActualizarItems, function(index, element){
			
							$('#modalRegistroItem #formActualizarItem').form('set value', element.name, jsn.datos[element.name]);

						});

                        if(jsn.datos['dcu_item__cnt_id']){

                            let Cuenta = $('#modalRegistroItem #formActualizarItem select[name="dcu_item__cnt_id"]').data("kendoDropDownList");

                            if(!Cuenta.dataSource.data().some(item => item.value === jsn.datos['dcu_item__cnt_id'])){

                                Cuenta.dataSource.add({ cnt_descripcion: jsn.datos['cnt_descripcion'], cnt_id: jsn.datos['cnt_id']});
                                Cuenta.value(jsn.datos['cnt_id']);

                            }  

                        }

                        if(jsn.datos['dcu_item__ecc_id']){

                            let centroCosto = $('#modalRegistroItem #formActualizarItem select[name="dcu_item__ecc_id"]').data("kendoDropDownList");

                            if(!centroCosto.dataSource.data().some(item => item.value === jsn.datos['dcu_item__ecc_id'])){

                                centroCosto.dataSource.add({ ecc_descripcion: jsn.datos['ecc_descripcion'], ecc_id: jsn.datos['ecc_id']});
                                centroCosto.value(jsn.datos['ecc_id']);

                            }  

                        }

					},
					onVisible: function(){

						$("#modalRegistroItem").dimmer('hide');
					},
					onHide: function(){
						
						$("#modalRegistroItem").dimmer('show');

					},
					onHidden: function(){

                        modalLimpiarItem();

					},
					onApprove: function(e){
						
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});

    }

    function modalLimpiarItem(){

		$("#modalRegistroItem").dimmer('hide');

		//----- form principal del contrato ----//
		
		$('#modalRegistroItem #formActualizarItem').form('clear');
		$('#modalRegistroItem #formActualizarItem').form('set as clean');

        $('#modalRegistroItem #formActualizarItem input[name="dcu_item__dcu_id"]').val(_idDocumento);

        $("#modalRegistroItem #formActualizarItem #CuentaDocumento").data('kendoDropDownList').destroy();
        $("#modalRegistroItem #formActualizarItem #CuentaDocumento").closest('.field').find('label').remove();

        $("#modalRegistroItem #formActualizarItem #CentroCostos").data('kendoDropDownList').destroy();
        $("#modalRegistroItem #formActualizarItem #CentroCostos").closest('.field').find('label').remove();

	}

    function modalVerItem(id){

        let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');

        $.ajax({
			method: 'post',
			url: '/documentos/wsg/procesos-listado-documento/seleccionar-item',
			data: { id: id }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalVerItem").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

                        $("#modalVerItem").dimmer('show');

                        $("#modalVerItem #itemHeader").text(jsn.datos.dcu_item_descripcion);
                        $("#modalVerItem #itemUnidad").text('Unidad: ' + jsn.datos.dcu_item_unidad);
                        $("#modalVerItem #ItemCantidad").text('Cantidad: ' + jsn.datos.dcu_item_cantidad);

                        $("#modalVerItem #itemPrecioUnitario").html('<i class="dollar sign icon"></i> Precio Unitario: ' + jsn.datos.dcu_item_precio_unitario);
                        $("#modalVerItem #itemValorUnitario").html('<i class="dollar sign icon"></i> Valor Unitario: ' + jsn.datos.dcu_item_valor_unitario);
                        $("#modalVerItem #itemValorVenta").html('<i class="dollar sign icon"></i> Valor Venta: ' + jsn.datos.dcu_item_valor_venta);

                        $("#modalVerItem #itemIgv").html('<i class="percent icon"></i> IGV: ' + jsn.datos.dcu_item_igv);
                        $("#modalVerItem #itemTipoAfectacion").text('Tipo Afectación: ' + jsn.datos.dcu_item_tipo_afectacion);

					},
					onVisible: function(){

						$("#modalVerItem").dimmer('hide');
					},
					onHide: function(){
						
						$("#modalVerItem").dimmer('show');

					},
					onHidden: function(){

					},
					onApprove: function(e){
						
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');

        });
    }

    function CambiarEstadoItem(_checkbox, _id){
		
		_checkbox.checkbox('set disabled');
		
		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-listado-documento/cambiar-estado',
			data: {id: _id , estado : _checkbox.find('input').prop('checked') }
			
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				_checkbox.find('input').prop('checked', !_checkbox.find('input').prop('checked'));
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			_checkbox.checkbox('set enabled');
			
		});
		
	}


    /* -------- */

    function kendoDropDownList(objeto){
		
		if (objeto.input.data("kendoDropDownList")) {
			console.log('Ya existe el kendoDropDownList '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoDropDownList({
			autoClose: false,
			enable: (objeto.enable) ? objeto.enable : true ,
			filter: "contains",
			fillMode: "flat",
			rounded: "large",
            autoBind: false,
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
			optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
            value: 0,
			dataSource: 
			(objeto.dataSource) ? 
				objeto.dataSource 
			: 
			{ transport: 
				{ read: { 
					url: objeto.url, 
					dataType: "jsonp",
					type:'post'
                    }, 
					parameterMap: function(options){
						
						let params = JSON.stringify($.makeArray(options));
						options = {};
						options.params = params;
                        options.table = objeto.table;
						
						return options;
					} 
				}, 
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
                schema: {
					data: 'data',
					total: 'count'
				}
			},
			label: (objeto.label) ? { content: objeto.label } : false,
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});
		
		objeto.input.data("kendoDropDownList").wrapper.css('margin', 0);
	}

    function kendoMultiSelect(objeto){
		
		if (objeto.input.data("kendoMultiSelect")) {
			console.log('Ya existe el kendoMultiSelect '+ objeto.input.attr('id'));
			return false;
		}
	
		objeto.input.kendoMultiSelect({
			autoClose: false,
			enable: (objeto.enable) ? objeto.enable : true ,
			filter: "contains",
			fillMode: "flat",
            rounded: "large",
			autoBind: false,
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
            optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			placeholder: objeto.placeholder,
			dataSource: 
			(objeto.dataSource) ? 
				objeto.dataSource 
			: 
			{ transport: 
				{ read: { 
					url: objeto.url, 
					dataType: "jsonp",
					type:'post'
                    }, 
					parameterMap: function(options){
						
						let params = JSON.stringify($.makeArray(options));
						options = {};
						options.params = params;
                        options.table = objeto.table;
						
						return options;
					} 
				}, 
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
                schema: {
					data: 'data',
					total: 'count'
				}
			},
			label: (objeto.label) ? { content: objeto.label } : false,
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});

		objeto.input.data("kendoMultiSelect").wrapper.css('margin', 0);
		
	} // kendo Ui - Jquery

	function FormValidation(objeto){  // fomantic Ui - semantic
		
		objeto.form.form({
			on: 'change',
			preventLeaving: true,
			inline: true,
			fields: objeto.rules,
			keyboardShortcuts: false,
			onSuccess: function(event, fields) {
				event.preventDefault(); // Prevenir el envío del formulario

				let loading = objeto.modal.dimmer({
					closable: true,
					displayLoader: true,
					loaderVariation: 'slow blue medium elastic',
					loaderText: 'Cargando...'
				}).dimmer('show');
				
				$.ajax({
					method: 'post',
					url: objeto.url,
					data: { datos: JSON.stringify(fields), table: objeto.table } 
				}).done(function(jsn){
					
					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					if(jsn.status == 1){

						objeto.form.form('add prompt', jsn.field, 'El valor ingresado ya existe');
					}
					
					if(jsn.status == 2){
						
						(!objeto.closeModal && objeto.closeModal != false) ?  objeto.modal.modal('hide') : '';
						(objeto.grid && objeto.grid.data('kendoGrid')) ? objeto.grid.data('kendoGrid').dataSource.read() : ''; 
						(objeto.view && objeto.view.data('kendoListView')) ? objeto.view.data('kendoListView').dataSource.read() : ''; 
						(!objeto.clear && objeto.clear != false) ? objeto.form.form('clear') : '';

						(objeto.success) ? objeto.success(jsn) : '';
						
					}
					
					loading.dimmer('hide');
					
				});
				
			},
			onFailure: function(formErrors, fields) {
	
				$.toast({
					class: 'warning',
					message: 'Error de datos',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				return false; // Prevenir el envío del formulario
			},
			text: {
				and				   : 'y'
			},
			prompt: {
			  range                : '{name} debe estar en un rango de {min} a {max}',
			  maxValue             : '{name} debe tener un valor máximo de {ruleValue}',
			  minValue             : '{name} debe tener un valor mínimo de {ruleValue}',
			  empty                : '{name} debe tener un valor',
			  checked              : '{name} debe ser comprobado',
			  email                : '{name} debe ser un correo electrónico válido',
			  url                  : '{name} debe ser una url válida',
			  regExp               : '{name} no está formateado correctamente',
			  integer              : '{name} debe ser un número entero',
			  decimal              : '{name} debe ser un número decimal',
			  number               : '{name} debe ser un número',
			  is                   : '{name} debe ser \'{ruleValue}\'',
			  isExactly            : '{name} debe ser exactamente \'{ruleValue}\'',
			  not                  : '{name} no se puede establecer en \'{ruleValue}\'',
			  notExactly           : '{name} no puede ser exactamente igual a \'{ruleValue}\'',
			  contain              : '{name} no puede contener \'{ruleValue}\'',
			  containExactly       : '{name} no puede contener exactamente \'{ruleValue}\'',
			  doesntContain        : '{name} debe contener \'{ruleValue}\'',
			  doesntContainExactly : '{name} debe contener exactamente \'{ruleValue}\'',
			  minLength            : '{name} debe tener al menos {ruleValue} caracteres',
			  exactLength          : '{name} debe tener exactamente {ruleValue} caracteres',
			  maxLength            : '{name} no puede tener más de {ruleValue} caracteres',
			  size                 : '{name} debe tener una longitud entre {min} y {max} caracteres',
			  match                : '{name} debe coincidir con el campo {ruleValue}',
			  different            : '{name} debe tener un valor diferente al campo {ruleValue}',
			  creditCard           : '{name} debe ser un número de tarjeta de crédito válido',
			  minCount             : '{name} debe tener al menos {ruleValue} opciones',
			  exactCount           : '{name} debe tener exactamente {ruleValue} opciones',
			  maxCount             : '{name} debe tener {ruleValue} o menos opciones',
			  addErrors            : '{name}: {error}'
			}
		});
		
		let formValues = objeto.form.serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
		$.each(formValues, function(index, element){
			
			let validation = objeto.form.find('[name="'+element.name+'"]').data('validation'); // recibir las validaciones asignadas en data-validation
			
			(validation) ? objeto.form.form('add rule', element.name, validation.replace(/\s+/g, "").split(',')) : ''; // asignar las validaciones al form
			
			let optional = objeto.form.find('[name="'+element.name+'"]').data('optional'); // verificar si tiene el data-optional
			
			(optional) ? objeto.form.form('add rule', element.name, { optional: true }) : ''; // asignar el atributo optional dentro del form validation
			
		});

		objeto.form.on('keydown', 'input', function (event) {
			if (event.key === 'Enter') {
				event.preventDefault(); // Evita el envío del formulario
				
			}
		});

	}

    function ExcelKendoGrid(variable){
		
		$("#Listado"+variable).data("kendoGrid").saveAsExcel();
		
	}
	
	function TableKendo(data){
		
		if ($("#Listado"+data.variable).data("kendoGrid")) {
			console.log('Ya existe el Kendo Grid '+ data.variable);
			return false;
			
		}
		
		kendo.culture("es-PE");
		
		data.input.kendoGrid({
			autoBind: (data.autoBind !== '') ? data.autoBind : true,
			toolbar: (data.template) ? [{ template: data.template }] : '',
			excel: {
				allPages: true,
				filterable: true,
				filename: "Name.xlsx" 
				
			},
			excelExport: function(e) {
				var sheet = e.workbook.sheets[0];
				sheet.title = 'Registros '+data.variable;
				
			},
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: data.url,
						dataType: "jsonp",
						type:'post'
						
					},
					parameterMap: data.parameterMap
				},
				pageSize: 50,//100
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
				schema: {
					data: 'data',
					total: 'count',
					model: data.fields
				},
			}),
			detailInit: (data.detailInit) ? data.detailInit : '',
			columns: data.columns,
			height: data.height,
			filterable: {
				messages: {
					info: "Filtrar Lista:", // sets the text on top of the Filter menu
					filter: "Filtrar", // sets the text for the "Filter" button
					clear: "Limpiar", // sets the text for the "Clear" button
					isTrue: "custom is true", // sets the text for "isTrue" radio button
					isFalse: "custom is false", // sets the text for "isFalse" radio button
					and: "Y",
					or: "O"
					
				},
				operators: {
					string: {
						eq: "Igual a",
						neq: "No es igual a",
						startswith: "Empieza con",
						contains: "Contiene",
						endswith: "Termina con"
						
					},
					number: {
						eq: "Igual a",
						neq: "No es igual a",
						gte: "Es mayor o igual a",
						gt: "Es mayor que",
						lte: "Es menor o igual que",
						lt: "Es menor que"
						
					},
					date: {
						eq: "Es igual a",
						neq: "No es igual a",
						gte: "Es después o igual a",
						gt: "Es después",
						lte: "Es anterior o igual a",
						lt: "Es anterior a"
						
					},
					enums: {
						eq: "Es igual a",
						neq: "No es igual a"
						
					}
					
				}
				
			},
			groupable: (data.groupable) ? { messages: { empty: "Arrastre o Seleccione" } } : false,
			scrollable: {
				endless: true
			},
			sortable: {
				mode: "multiple",
				allowUnsort: true
			},
			pageable: {
				refresh: true,
				previousNext: false,
				numeric: false,
				messages: {
					display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'	
				}
			},
			columnMenu: {
				autoSize: true,
				componentType: "modern",
				messages: {
					columns: "Elegir Columnas",
					filter: "Filtros",
					apply: "Aplicar",
					reset: "Limpiar",
					sortAscending: "Orden Ascendente (asc)",
					sortDescending: "Orden Descendente (desc)",
					and: "Y",
					or: "O"
					
				}
				
			},
			reorderable: (data.reorderable) ?  { rows : { clickMoveClick: true } } : false,
			rowReorder: function(e) {

				$.toast({
					message: 'Reordenaste una fila',
					class : 'teal',
					className: {
						toast: 'ui message'
					}
				});
			
			},
			dataBound: data.dataBound
			
		}).data("kendoGrid");
		
		data.input.find('table').css('min-width', '100%');
		data.input.find('.k-toolbar-item').css('width', '100%');
		
	} // Kendo Ui - Jquery

</script>

<?php } ?>