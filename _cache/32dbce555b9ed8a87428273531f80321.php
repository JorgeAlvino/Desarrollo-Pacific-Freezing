<form class="mdl-grid" name="OP_frmModificarOrdenPago" id="OP_frmModificarOrdenPago" action="/programacion/wsg/procesos-modificar-orden-pago/actualizar-orden-pago" method="post">
	<input type="hidden" class="mdl-textfield__input" name="OP_iptIdOrdenPago" id="OP_iptIdOrdenPago" type="text" value="<?= $rsPrpOrdenPago['pop_id'] ?>">

  <div class="mdl-cell mdl-cell--12-col">
    <h4>Modificar orden de pago | <?= $rsEmpresaEntornoTrabajo ?> | <?= $rsPeriodoActual['prd_periodo'] ?></h4>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">

    	<input type="hidden" class="mdl-textfield__input" name="OP_iptIdEmpresaOrdenPago" id="OP_iptIdEmpresaOrdenPago" type="text" value="<?= $idEmpresaEntornoTrabajo ?>">
    	<input type="hidden" class="mdl-textfield__input" name="OP_iptIdPeriodoOrdenPago" id="OP_iptIdPeriodoOrdenPago" type="text" value="<?= $rsPeriodoActual['prd_id'] ?>">

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptLocalidadOrdenPago" id="OP_iptLocalidadOrdenPago">
            <option value="0">Seleccione...</option>
          <?php foreach ($rsLocalidad as $item) { ?>
            <option value="<?= $item['loc_id'] ?>" <?php if ($rsPrpOrdenPago['pop_loc_id'] == $item['loc_id']) { ?> selected="selected" <?php } ?>><?= $item['loc_nombre'] ?></option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OP_iptLocalidadOrdenPago">Localidad</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name="OP_iptSemanaOrdenPago" id="OP_iptSemanaOrdenPago">
		      	<option value="0">Seleccione...</option>
		      	<?php foreach ($rsPeriodoSemanaPosteriores as $item) { ?>
		        <option value="<?= $item['pdi_id'] ?>" <?php if ($rsPrpOrdenPago['pop_pdi_id'] == $item['pdi_id']) { ?> selected="selected" <?php } ?>>Semana <?= $item['pdi_numero'] ?> (<?= $item['pdi_fecha_inicio_format'] ?> - <?= $item['pdi_fecha_fin_format'] ?>)</option>
		        <?php } ?>
		      </select>
		      <label class="mdl-textfield__label" for="OP_iptSemanaOrdenPago">Semana Orden</label>
		      <span class="mdl-textfield__error">Seleccione una opción</span>
		    </div>
			</div>      

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptTipoPago" id="OP_iptTipoPago">
            <option value="0">Seleccione...</option>
          <?php foreach ($rsPrpTipoPago as $item) { ?>
            <option value="<?= $item['ptp_id'] ?>" <?php if ($rsPrpOrdenPago['pop_ptp_id'] == $item['ptp_id']) { ?> selected="selected" <?php } ?>><?= $item['ptp_nombre'] ?></option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OP_iptTipoPago">Tipo pago</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptFormaPago" id="OP_iptFormaPago">
            <option value="0">Seleccione...</option>
          <?php foreach ($rsPrpFormaPago as $item) { ?>
            <option value="<?= $item['pfp_id'] ?>" <?php if ($rsPrpOrdenPago['pop_pfp_id'] == $item['pfp_id']) { ?> selected="selected" <?php } ?>><?= $item['pfp_nombre'] ?></option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OP_iptFormaPago">Forma pago</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptEntidadFinanciera" id="OP_iptEntidadFinanciera">
            <option value="0">Seleccione...</option>
          <?php foreach ($rsEntidadFinanciera as $item) { ?>
            <option value="<?= $item['efi_id'] ?>" <?php if ($rsPrpOrdenPago['pop_efi_id'] == $item['efi_id']) { ?> selected="selected" <?php } ?>><?= $item['efi_nombre_comercial'] ?></option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OP_iptEntidadFinanciera">Entidad Financiera</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptTipoMoneda" id="OP_iptTipoMoneda">
            <option value="0">Seleccione...</option>
          <?php foreach ($rsFctTipoMoneda as $item) { ?>
            <option value="<?= $item['tim_id'] ?>" <?php if ($rsPrpOrdenPago['pop_tim_id'] == $item['tim_id']) { ?> selected="selected" <?php } ?>><?= $item['tim_descripcion'] ?></option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OP_iptTipoMoneda">Tipo Moneda</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

  	</div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">

    	<div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptTipoProceso" id="OP_iptTipoProceso" <?php if ($rsPrpOrdenPago['pop_efi_id'] == 9 || $rsPrpOrdenPago['pop_efi_id'] == 2) { ?> disabled <?php } ?>>
            <option value="0">Seleccione...</option>
          <?php foreach ($rsPrpTipoProceso as $item) { ?>
            <option value="<?= $item['tip_id'] ?>" <?php if ($rsPrpOrdenPago['pop_tip_id'] == $item['tip_id']) { ?> selected="selected" <?php } ?> ><?= $item['tip_abreviacion'] ?> - <?= $item['tip_nombre'] ?></option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OP_iptTipoProceso">Tipo de proceso</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <input class="mdl-textfield__input" name="OP_iptFechaProceso" id="OP_iptFechaProceso" type="text" value="<?= $rsPrpOrdenPago['pop_fecha_proceso'] ?>" disabled>
          <label class="mdl-textfield__label" for="OP_iptFechaProceso">Fecha proceso</label>
          <span class="mdl-textfield__error">Ingrese la fecha</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="OP_iptHoraProceso" id="OP_iptHoraProceso" disabled>
            <option value="A">Seleccione...</option>
            <option value="B" <?php if ($rsPrpOrdenPago['pop_hora_proceso'] == 'B') { ?> selected="selected" <?php } ?>>B / 11:00 a.m.</option>
            <option value="C" <?php if ($rsPrpOrdenPago['pop_hora_proceso'] == 'C') { ?> selected="selected" <?php } ?>>C / 03:00 P.m.</option>
            <option value="D" <?php if ($rsPrpOrdenPago['pop_hora_proceso'] == 'D') { ?> selected="selected" <?php } ?>>D / 07:00 P.m.</option>
          </select>
          <label class="mdl-textfield__label" for="OP_iptHoraProceso">Hora de proceso</label>
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
    	
    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    		<span>Cuenta de débito:</span>
    	</div>

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
    		<input type="hidden" name="OP_iptIdCuentaBancaria" id="OP_iptIdCuentaBancaria" type="text" value="<?= $rsPrpOrdenPago['pop_ddc_id'] ?>">
    		<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="OP_btnBuscarCuenta"><i class="material-icons">search</i></button>
    		<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="OP_btnAgregarCuenta"><i class="material-icons">add</i></button>
    	</div>

    	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone" id="OP_contentCuentaDebito">
    		<?php if ($rsDcnDestinatarioCuenta != '') { ?>
        <ul class="demo-list-two mdl-list">
					<li class="mdl-list__item mdl-list__item--three-line">
						<span class="mdl-list__item-primary-content">
							<div>
								<i class="material-icons mdl-list__item-avatar">account_balance</i>
								<small><?= $rsEntidadFinancieraRow['efi_nombre_comercial'] ?> (<?= $rsTipoCuenta['tcu_nombre'] ?> - <?= $rsFctTipoMonedaRow['tim_codigo'] ?>) / <strong><?= $rsLocalidadRow['loc_nombre'] ?></strong></small>
							</div>

					    <span class="mdl-list__item-text-body">
					    	<strong>Nro. Cuenta</strong>: <?= $rsDcnDestinatarioCuenta['ddc_numero_cuenta'] ?>
					    	<br>
					    	<?php if ($rsDcnDestinatarioCuenta['ddc_observacion'] != '') { ?>
					      <small><i><?= $rsDcnDestinatarioCuenta['ddc_observacion'] ?></i></small>
					      <?php } ?>
					    </span>
					  </span>

				    <span class="mdl-list__item-secondary-content"></span>
				  </li>
				</ul>
				<?php } else { ?>
					<p>No hay cuenta de débito asignada a esta orden de pago:</p>
				<?php } ?>
    	</div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
    	  <div id="gridPagosOrdenPago" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--6-col">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="OP_btnVolver"> <i class="material-icons">undo</i>Volver</button>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Actualizar Orden Pago</button>
      </div>
    </div>
  </div>

</form>

<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar">
    <button type="button" id="OP_btnAgregarPagos" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Agregar Pago</button>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var dataSourceListadoPagosOrdenPago = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/programacion/wsg/procesos-modificar-orden-pago/lista-pagos-orden-pago/<?= $rsPrpOrdenPago['pop_id'] ?>/",
        dataType: "jsonp",
        type:'post'
      },
      parameterMap: function (options) {
        var object = {};
        object.params = JSON.stringify($.makeArray(options));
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
        id: "id_pago",
        fields: {
					f_vencimiento: {type: "date", editable: false},
					semana: {type: "enums", editable: false},
					nombre_proveedor: {type: "string", editable: false},
        	codigo_proveedor: {type: "string", editable: false},
        	serie_documento: {type: "string", editable: false},
        	numero_documento: {type: "string", editable: false},					
					tipo_pago: {type: "string", editable: false},
					forma_pago: {type: "string", editable: false},
					tipo_moneda: {type: "string", editable: false},
					banco: {type: "string", editable: false},
					area: {type: "string", editable: false},
					localidad: {type: "string", editable: false},
					es_adelanto: {type: "string", editable: false},
					importe: {type: "enums", editable: false},
					//f_registro: {type: "date", editable: false},
					//h_registro: {type: "date", editable: false}
		    }
      }
    }
  });

  var grid = $("#gridPagosOrdenPago").kendoGrid({
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: dataSourceListadoPagosOrdenPago,
    height: 200,
    sortable: true,
    pageable: {
      refresh: true,
      buttonCount: 5
    },
    columns: [
    	//{ field: "id_pago", title: '#', width: '50px', filterable: false},
    	{ field: "", width: "45px", template: "#= tool #", sortable: false},
			{ field: "f_vencimiento", title: 'F. Venci.', width: '100px', format:"{0:dd/MM/yyyy}", filterable: false},
			{ field: "semana", title: 'Sem.', width:'70px', filterable: false},
			{ field: "nombre_proveedor", title: 'Nombre Remitente', width: '180px', filterable: false},
			{ field: "codigo_proveedor", title: 'RUC/DNI', width: '120px', filterable: true},
			{ field: "serie_documento", title: 'Serie', width: '70px', filterable: false},
			{ field: "numero_documento", title: 'Número', width: '90px', filterable: false},
			//{ field: "es_adelanto", title: 'Cuotas?', width: '80px', filterable: false},
			{ field: "tipo_pago", title: 'T. pago', width: '100px', filterable: false },
			{ field: "forma_pago", title: 'F. pago', width:'120px', filterable: false },
			{ field: "tipo_moneda", title: 'Moneda', width: '80px', filterable: false},
			{ field: "importe", title: 'Importe', width:'100px', filterable: false},
			{ field: "banco", title: 'Banco', width:'80px', filterable: false},
			{ field: "tipo_cuenta", title: 'T. Cuenta', width:'90px', filterable: false},
			{ field: "area", title: 'Área',width: '120px', filterable: false},      
			{ field: "localidad", title: 'Localidad', width: '100px', filterable: false}
			//{ field: "f_registro", title: 'F. Registro', width: '100px', format: "{0:dd/MM/yyyy}", filterable: false}
			//{ field: "h_registro", title: 'H. Registro',width:'100px', format:"{0:t}", filterable: false}
    ],
    dataBound: function () {
      UpdateMDL();

      $('.OP_linkQuitarItemOrdenPago').click(function(e){
        e.preventDefault();

        var _idOrdenPagoItem = $(this).data('idordenpagoitem');

        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por quitar el pago de la orden de pago. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/programacion/wsg/procesos-modificar-orden-pago/eliminar-pago-orden-pago',
                  data: {idOrdenPagoItem: _idOrdenPagoItem}
                })
                .done(function(jsn){
                  if(jsn.status == 1)
                  {
                    MainDialog({
                      tipo: 'alert',
                      titulo: 'Advertencia!',
                      contenido: jsn.error,
                      idDialog: '#BP_DialogAlert',
                      botones: {
                        aceptar: {
                          idAceptar: '#BP_btnDialogAceptar',
                          click: function(){
                            //console.log('hizo click en aceptar');
                          }            
                        }
                      }
                    });
                  }

                  dataSourceListadoPagosOrdenPago.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.OP_linkVistaItemOrdenPago').click(function(e){
      	e.preventDefault();

      	var _idProgramacionItem = $(this).data('idpago');

      	MainDialog({
      		tipo: 'prompt',
      		titulo: 'Resumen de pago',
      		tipoContenido: 'ajax',
      		idDialog: '#BP_DialogPromptXlarge',
      		contenido:{
      			url: '/programacion/wsg/procesos-listado-programacion-detalle/ver-programacion-item',
      			datos: {idProgramacionItem: _idProgramacionItem},
      			success: function(){
      				UpdateMDL();
      			}
      		},
      		botones:{
      			aceptar:{      				
      				idAceptar: '#BP_btnDialogPromptXlargeActualizar',
      				visible: false
      			},
      			cancelar:{
      				idCancelar: '#BP_btnDialogPromptXlargeCancelar',
      				texto: 'Cerrar'
      			}
      		}
      	});
      });

    }
  }).data("kendoGrid");

  var startPage = function() {

  	$('#OP_iptTipoProceso').change(function(){

  		var _idTipoProceso = $(this).val();

  		if(_idTipoProceso == 1) // Si es Inmediato
  		{
  			RtrMDL('#OP_iptHoraProceso');
  			RtrMDL('#OP_iptFechaProceso');

  			SetDsblMDL('#OP_iptHoraProceso', false);
	  		SetDsblMDL('#OP_iptFechaProceso', false);
	  		_OP_iptFechaProceso.enable(false);
  		}
  		else if(_idTipoProceso == 2) // Si es hora
  		{
  			RtrMDL('#OP_iptHoraProceso');
  			RtrMDL('#OP_iptFechaProceso');

  			ClsDsblMDL('#OP_iptHoraProceso', false);
	  		SetDsblMDL('#OP_iptFechaProceso', false);
	  		_OP_iptFechaProceso.enable(false);
  		}
  		else if(_idTipoProceso == 3) // Si es fecha
  		{
  			RtrMDL('#OP_iptHoraProceso');
  			RtrMDL('#OP_iptFechaProceso');

	  		SetDsblMDL('#OP_iptHoraProceso', false);
	  		ClsDsblMDL('#OP_iptFechaProceso', false);
	  		_OP_iptFechaProceso.enable(true);
  		}
  		else // Si es seleccione
  		{
  			RtrMDL('#OP_iptHoraProceso');
  			RtrMDL('#OP_iptFechaProceso');

  			SetDsblMDL('#OP_iptHoraProceso', false);
	  		SetDsblMDL('#OP_iptFechaProceso', false);
	  		_OP_iptFechaProceso.enable(false);
  		}
  	});

  	$('#OP_iptFechaProceso').kendoDatePicker({
      culture: "es-PE",
      format: "dd/MM/yyyy",
      timeFormat: "HH:mm",
      change: function(){                   
        SetKdDtMDL('#OP_iptFechaProceso');
        ClsErrMDL('#OP_iptFechaProceso');
      },
      open: function(e) {
        ClsErrMDL('#OP_iptFechaProceso', true, true);
      }
    });

    var _OP_iptFechaProceso = $("#OP_iptFechaProceso").data("kendoDatePicker");

  	$('#OP_iptTipoPago').change(function (){
  		var _idTipoPago = $(this).val();
  		$('#OP_iptFormaPago').load('/documentos/wsg/procesos-registro-documento/lista-forma-pagos', {idTipoPago: _idTipoPago}, function(response, status, xhr){
        if(status == 'success')
        {
          SetValMDL('#OP_iptFormaPago', 0, false);
        }
      });
  	});

  	$('#OP_frmModificarOrdenPago').ajaxForm({
      dataType: 'json',
      success: function (data){
        if(data.status == 1)
        {
          if(data.error.OP_iptSemanaOrdenPago !== undefined && data.error.OP_iptSemanaOrdenPago != '')
          {
            SetErrMDL('#OP_iptSemanaOrdenPago', false);
          }
          if(data.error.OP_iptLocalidadOrdenPago !== undefined && data.error.OP_iptLocalidadOrdenPago != '')
          {
            SetErrMDL('#OP_iptLocalidadOrdenPago', false);
          }
          if(data.error.OP_iptTipoPago !== undefined && data.error.OP_iptTipoPago != '')
          {
            SetErrMDL('#OP_iptTipoPago', false);
          }
          if(data.error.OP_iptFormaPago !== undefined && data.error.OP_iptFormaPago != '')
          {
            SetErrMDL('#OP_iptFormaPago', false);
          }
          if(data.error.OP_iptEntidadFinanciera !== undefined && data.error.OP_iptEntidadFinanciera != '')
          {
            SetErrMDL('#OP_iptEntidadFinanciera', false);
          }
          if(data.error.OP_iptTipoMoneda !== undefined && data.error.OP_iptTipoMoneda != '')
          {
            SetErrMDL('#OP_iptTipoMoneda', false);
          }
          if (data.error.OP_iptTipoProceso !== undefined && data.error.OP_iptTipoProceso != '')
          {
          	if (data.error.RD_iptPeriodoSemanaCuota !== undefined && data.error.RD_iptPeriodoSemanaCuota != '') 
	          {
	          	SetErrMDL('#RD_iptPeriodoSemanaCuota', false);
	          }
          	else if (data.error.RD_iptImporteCuota !== undefined && data.error.RD_iptImporteCuota != '') 
	          {
	          	SetErrMDL('#RD_iptImporteCuota', false);
	          }
	          else if (data.error.RD_iptPorcentaje !== undefined && data.error.RD_iptPorcentaje != '') 
	          {
	          	SetErrMDL('#RD_iptPorcentaje', false);
	          }
          }
          else
          {
          	SetErrMDL('#OP_iptTipoProceso', false);
          }
        }
        if(data.status == 2){
          location.href = '/#programacion/listado-ordenes-pago';
        }
      }
    });

  	 $('#OP_frmModificarOrdenPago').ajaxForm({
      dataType: 'json',
      success: function (data){
        if(data.status == 1)
        {
          if(data.error.OP_iptLocalidadOrdenPago !== undefined && data.error.OP_iptLocalidadOrdenPago != '')
          {
            SetErrMDL('#OP_iptLocalidadOrdenPago', false);
          }
          if(data.error.OP_iptSemanaOrdenPago !== undefined && data.error.OP_iptSemanaOrdenPago != '')
          {
            SetErrMDL('#OP_iptSemanaOrdenPago', false);
          }
          if(data.error.OP_iptTipoPago !== undefined && data.error.OP_iptTipoPago != '')
          {
            SetErrMDL('#OP_iptTipoPago', false);
          }
          if(data.error.OP_iptFormaPago !== undefined && data.error.OP_iptFormaPago != '')
          {
            SetErrMDL('#OP_iptFormaPago', false);
          }
          if(data.error.OP_iptEntidadFinanciera !== undefined && data.error.OP_iptEntidadFinanciera != '')
          {
            SetErrMDL('#OP_iptEntidadFinanciera', false);
          }
          if(data.error.OP_iptTipoMoneda !== undefined && data.error.OP_iptTipoMoneda != '')
          {
            SetErrMDL('#OP_iptTipoMoneda', false);
          }
        }
        if(data.status == 2){
          location.href = '/#programacion/listado-ordenes-pago';
        }
      }
    });
  
    $('#OP_btnAgregarPagos').click(function(e){
      e.preventDefault();
      MainDialog({
        tipo: 'prompt',
        titulo: 'Lista de pagos pendientes',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido: {
          url: '/programacion/wsg/procesos-modificar-orden-pago/listado-pagos-registrados/',
          datos: {idOrdenPago: <?= $rsPrpOrdenPago['pop_id'] ?> },
          frmAjx:{
            idFrm: '#OP_frmAgregarPagosOrdenPago',
            success: function (data){
              if (data.status == 1){
              	console.log('here');
              }

              if(data.status == 2)
              {
                dataSourceListadoPagosOrdenPago.read();
              }
            }
          },
          success: function(){
            UpdateMDL();

            var dataSourceListaPagos = new kendo.data.DataSource({
					    transport: {
					      read: {
						      url: "/programacion/wsg/procesos-registro-orden-pago/lista-pagos-pendientes/",
						      dataType: "jsonp",
						      type:'post'
						    },
						    parameterMap: function (options) {
					        var object = {};
					        object.params = JSON.stringify($.makeArray(options));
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
							    id: "id_pago",
							    fields: {
							      f_vencimiento: {type: "date", editable: false},
										semana: {type: "enums", editable: false},
										nombre_proveedor: {type: "string", editable: false},
					        	codigo_proveedor: {type: "string", editable: false},
					        	serie_documento: {type: "string", editable: false},
					        	numero_documento: {type: "string", editable: false},					
										tipo_pago: {type: "string", editable: false},
										forma_pago: {type: "string", editable: false},
										tipo_moneda: {type: "string", editable: false},
										banco: {type: "string", editable: false},
										area: {type: "string", editable: false},
										localidad: {type: "string", editable: false},
										es_adelanto: {type: "string", editable: false},
										importe: {type: "enums", editable: false},
							    }
							  }
							},
							<?php if ($params != '') { ?>
							  <?php if ($params['page'] != '') { ?>
							    page: <?= $params['page'] ?>,
							  <?php } ?>
							  <?php if ($params['sort'] != '') { ?>
							    sort: <?= $params['sort'] ?>,
							  <?php } ?>
							  <?php if ($params['filter'] != '') { ?>
							    filter: <?= $params['filter'] ?>,
							  <?php } ?>
							<?php } ?>
						});

            var gridPagos = $("#gridListadoPagosParaOrdenPago").kendoGrid({
						  dataSource: dataSourceListaPagos,
						  height: 500,
						  filterable:
						  {
					      messages: 
					      {
					      	info: "Filtrar Lista:",
					        filter: "Filtrar",
					        clear: "Limpiar",
									isTrue: "custom is true",
					        isFalse: "custom is false",
					        and: "Y",
					        or: "O"
					      },
					      operators:
					      {
					        string:
					        {
					          eq: "Igual a",
					          neq: "No es igual a",
					          startswith: "Empieza con",
					          contains: "Contiene",
					          endswith: "Termina con"
					        },
					        number:
					        {
					          eq: "Igual a",
					      	  neq: "No es igual a",
					          gte: "Es mayor o igual a",
					          gt: "Es mayor que",
					      	  lte: "Es menor o igual que",
					          lt: "Es menor que"
					        },
					        date:
					        {
					          eq: "Es igual a",
					          neq: "No es igual a",
					          gte: "Es después o igual a",
					          gt: "Es después",
					          lte: "Es anterior o igual a",
					          lt: "Es anterior a"
					        },
					      	enums:
					      	{
					      	  eq: "Es igual a",
					          neq: "No es igual a"
					        }
					      }
					    },
						  resizable: true,
					    scrollable:true,    
					    sortable: {
					      mode: "multiple",
					      allowUnsort: true
					    },
						  pageable: {
						    refresh: true,
						    buttonCount: 5,
						    messages: {
					        display: "Listando {0}-{1} de {2} registros"
					      }
						  },
						  autoBind: true,
              persistSelection: true,
              change: onChange,
						  columns: [
					      { selectable: true, width: "50px" },
							  //{ field: "id_pago", title: 'Id', width: '50px', filterable: false},
							  { field: "f_vencimiento", title: 'F. Venci.', width: '110px', format:"{0:dd/MM/yyyy}", filterable: false},
							  { field: "semana", title: 'Sem.', width:'90px', filterable: true},
					      { field: "nombre_proveedor", title: 'Nombre Remitente', width: '180px', filterable: true},
					      { field: "codigo_proveedor", title: 'RUC/DNI', width: '130px', filterable: true},
					      { field: "serie_documento", title: 'Serie', width: '80px', filterable: false},
					      { field: "numero_documento", title: 'Número', width: '100px', filterable: false},
					      //{ field: "es_adelanto", title: 'Cuotas?', width: '80px', filterable: false},
					      { field: "tipo_pago", title: 'T. pago', width: '120px', filterable: { ui: tipoPagoFiltro } },
					      { field: "forma_pago", title: 'F. pago', width:'130px', filterable: { ui: formaPagoFiltro } },
					      { field: "tipo_moneda", title: 'Moneda', width: '110px', filterable: { ui: monedaFiltro } },
					      { field: "importe", title: 'Importe', width:'100px', filterable: false},
					      { field: "banco", title: 'Banco', width:'100px', filterable: { ui: bancoFiltro } },
					      { field: "tipo_cuenta", title: 'T. Cuenta', width:'90px', filterable: false},
					      { field: "area", title: 'Área',width: '120px', filterable: true},      
					      { field: "localidad", title: 'Localidad', width: '120px', filterable: { ui: localidadFiltro } },
					      //{ field: "f_registro", title: 'F. Registro', width: '120px', format: "{0:dd/MM/yyyy}", filterable: true}
					      //{ field: "h_registro", title: 'H. Registro',width:'100px', format:"{0:t}", filterable: false}		      
					    ],
							dataBound: function () {
							 	UpdateMDL();
							}
						}).data("kendoGrid");
          }
        },
        botones: {
        	aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            visible: true,
            texto: 'Agregar',
            click: function(){
            	console.log('click en agregar');
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar'
          }
        }
      });
    });

    function onChange(arg) 
    {
      $('#OP_iptIdsPagos').val(this.selectedKeyNames().join(","));
    }

    function bancoFiltro(element) {
	    element.kendoDropDownList({      
	      dataSource:{
	        transport: {
	          read: {
	            dataType: "json",
	            url: "/programacion/wsg/procesos-listado-programacion-detalle/json-bancos/"
	          }
	        }
	      },
	      dataTextField: "name",
	      dataValueField: "id",
	      optionLabel: "-- Seleccione --"
	    });
	  }

    function localidadFiltro(element) {
	    element.kendoDropDownList({      
	      dataSource:{
	        transport: {
	          read: {
	            dataType: "json",
	            url: "/programacion/wsg/procesos-registro-orden-pago/json-localidades/"
	          }
	        }
	      },
	      dataTextField: "name",
	      dataValueField: "id",
	      optionLabel: "-- Seleccione --"
	    });
	  }

	  function tipoPagoFiltro(element) {
	    element.kendoDropDownList({      
	      dataSource:{
	        transport: {
	          read: {
	            dataType: "json",
	            url: "/programacion/wsg/procesos-registro-orden-pago/json-tipos-pago/"
	          }
	        }
	      },
	      dataTextField: "name",
	      dataValueField: "id",
	      optionLabel: "-- Seleccione --"
	    });
	  }

	  function formaPagoFiltro(element) {
	    element.kendoDropDownList({      
	      dataSource:{
	        transport: {
	          read: {
	            dataType: "json",
	            url: "/programacion/wsg/procesos-registro-orden-pago/json-formas-pago/"
	          }
	        }
	      },
	      dataTextField: "name",
	      dataValueField: "id",
	      optionLabel: "-- Seleccione --"
	    });
	  }

	  function monedaFiltro(element) {
	    element.kendoDropDownList({      
	      dataSource:{
	        transport: {
	          read: {
	            dataType: "json",
	            url: "/programacion/wsg/procesos-registro-orden-pago/json-monedas/"
	          }
	        }
	      },
	      dataTextField: "name",
	      dataValueField: "id",
	      optionLabel: "-- Seleccione --"
	    });
	  }

    $('#OP_btnVolver').click(function(e){
      e.preventDefault();
      location.href = '/#programacion/listado-ordenes-pago';
    });

    $('#OP_frmRegistroOrdenPago').ajaxForm({
      dataType: 'json',
      success: function (data){
        if(data.status == 1)
        {
          if(data.error.OP_iptEmpresa !== undefined && data.error.OP_iptEmpresa != '')
          {
            SetErrMDL('#OP_iptEmpresa', false);
          }
        }
        if (data.status == 2){
          location.href = '/#programacion/listado-ordenes-pago';
        }
      }
    });

    var _idEmpresa =' <?= $idEmpresaEntornoTrabajo ?> ';
    var _fechaProcesoFormat = '<?= $fechaProcesoFormat ?>';

    $('#OP_btnBuscarCuenta').click(function(e){
    	e.preventDefault();

    	MainDialog({
        tipo: 'prompt',
        titulo: 'Buscar cuenta de débito bancaria',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {        	
          url: '/programacion/wsg/procesos-registro-orden-pago/contenido-buscar-cuenta-bancaria/',
          datos: {idEmpresa: _idEmpresa},
          success: function(){
            UpdateMDL();
            
            $('.OP_btnAdicionarCuenta').click(function(e){
            	e.preventDefault();

            	var _idCuenta = $(this).data('idcuenta');
            	var _idTipoMoneda = $(this).data('idtipomoneda');
            	var _idEntidadFinanciera = $(this).data('identidadfinanciera');

            	SetValMDL('#OP_iptIdCuentaBancaria', _idCuenta);
            	SetValMDL('#OP_iptIdTipoMoneda', _idTipoMoneda);
            	SetValMDL('#OP_iptIdEntidadFinanciera', _idEntidadFinanciera);

            	if(_idEntidadFinanciera == 2) // Si es BCP
				  		{
				  			// Resetear valores
				  			RtrMDL('#OP_iptTipoProceso');
				  			RtrMDL('#OP_iptFechaProceso');
				  			RtrMDL('#OP_iptHoraProceso');

				  			// Asignar valores
				  			SetValMDL('#OP_iptTipoProceso', 3); // Fecha
				  			SetValMDL('#OP_iptFechaProceso', _fechaProcesoFormat, true);

				  			// Desactivar propiedad "Disabled"
				  			ClsDsblMDL('#OP_iptTipoProceso', false);
				  			ClsDsblMDL('#OP_iptFechaProceso', false);
				  			_OP_iptFechaProceso.enable(true);

				  			// Activar propiedad "Disabled" para el combo box OP_iptHoraProceso
				  			SetDsblMDL('#OP_iptHoraProceso', false);

				  			// Activar propiedad "Disabled" para opciones del combo box
				  			$('#OP_iptTipoProceso option[value="'+1+'"]').attr("disabled", true); // Inmediato
				  			$('#OP_iptTipoProceso option[value="'+2+'"]').attr("disabled", true); // Hora 			
							}
				  		else if(_idEntidadFinanciera == 5) // Si es BBVA
				  		{
				  			RtrMDL('#OP_iptTipoProceso');
				  			RtrMDL('#OP_iptFechaProceso');
				  			RtrMDL('#OP_iptHoraProceso');

								ClsDsblMDL('#OP_iptTipoProceso', false);
				  		}
				  		else if(_idEntidadFinanciera == 7) // Si es Interbank
				  		{
				  			RtrMDL('#OP_iptTipoProceso');
				  			RtrMDL('#OP_iptFechaProceso');
				  			RtrMDL('#OP_iptHoraProceso');

								SetDsblMDL('#OP_iptTipoProceso', false);
				  			SetDsblMDL('#OP_iptFechaProceso', false);
				  			SetDsblMDL('#OP_iptHoraProceso', false);
				  			_OP_iptFechaProceso.enable(false);
				  		}
				  		else if(_idEntidadFinanciera == 9) // Si es Scotiabank
				  		{
				  			RtrMDL('#OP_iptTipoProceso');
				  			RtrMDL('#OP_iptFechaProceso');
				  			RtrMDL('#OP_iptHoraProceso');

								SetDsblMDL('#OP_iptTipoProceso', false);
				  			SetDsblMDL('#OP_iptFechaProceso', false);
				  			SetDsblMDL('#OP_iptHoraProceso', false);
				  			_OP_iptFechaProceso.enable(false);
				  		}
				  		else // Si es seleccione
				  		{
				  			console.log('error');
				  		}

            	$('#OP_contentCuentaDebito').load('/programacion/wsg/procesos-registro-orden-pago/listado-cuenta-bancaria-asignada',{idCuenta: _idCuenta});
            	AJS.dialog2("#BP_DialogPromptMedium").hide();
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

    $('#OP_btnAgregarCuenta').click(function(e){
    	e.preventDefault();

    	MainDialog({
        tipo: 'prompt',
        titulo: 'Agregar cuenta de débito bancaria',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/programacion/wsg/procesos-registro-orden-pago/contenido-agregar-cuenta-bancaria/',
          data: {idEmpresa: _idEmpresa},
          frmAjx:{
            idFrm: '#OP_frmAgregarCuentaBancaria',
            success: function (data){
              if (data.status == 1)
              {
              	if(data.error.OP_iptLocalidad !== undefined && data.error.OP_iptLocalidad != '')
                {
                  SetErrMDL('#OP_iptLocalidad', false);
                }
              	if(data.error.OP_iptEntidadFinanciera !== undefined && data.error.OP_iptEntidadFinanciera != '')
                {
                  SetErrMDL('#OP_iptEntidadFinanciera', false);
                }
              	if(data.error.OP_iptTipoCuenta !== undefined && data.error.OP_iptTipoCuenta != '')
                {
                  SetErrMDL('#OP_iptTipoCuenta', false);
                }
              	if(data.error.OP_iptTipoMoneda !== undefined && data.error.OP_iptTipoMoneda != '')
                {
                  SetErrMDL('#OP_iptTipoMoneda', false);
                }
              	if(data.error.OP_iptNumeroCuenta !== undefined && data.error.OP_iptNumeroCuenta != '')
                {
                  SetErrMDL('#OP_iptNumeroCuenta', false);
                }
              }
              else if(data.status == 2)
              {
               // dataSourceDetallePedido.read();
              }
            }
          },
          success: function(){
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

</script>