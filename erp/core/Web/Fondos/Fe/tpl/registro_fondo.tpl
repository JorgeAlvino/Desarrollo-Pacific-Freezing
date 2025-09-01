{% if !inhabilitar %}

<form class="mdl-grid" name="frm" id="RF_frmRegistroFondo" action="/fondos/wsg/procesos-registro-fondo/guardar-fondo" method="post">
	
	<div class="mdl-cell mdl-cell--6-col">
    <h4 class="mdl-typography--text-left">Registro de solicitud de fondo</h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col">
    <h4 class="mdl-typography--text-right">    	
    	{{ rsEmpresaEntornoTrabajo }}
    </h4>
  </div>

  <input type="hidden" class="mdl-textfield__input" name="RF_iptEmpresa" id="RF_iptEmpresa" type="text" value="{{ idEmpresaEntornoTrabajo }}">

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
	  <div class="mdl-grid mdl-grid--no-margin_ext">

	  	<div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">          
          <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RF_iptTipoSolicitudFondo-1">
            <input type="radio" id="RF_iptTipoSolicitudFondo-1" class="mdl-radio__button" name="RF_iptTipoSolicitudFondo" value="1" checked>
            <span class="mdl-radio__label">Programado</span>
          </label>

          <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RF_iptTipoSolicitudFondo-2">
            <input type="radio" id="RF_iptTipoSolicitudFondo-2" class="mdl-radio__button" name="RF_iptTipoSolicitudFondo" value="2">
            <span class="mdl-radio__label">No programado</span>
          </label>

          <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="RF_iptTipoSolicitudFondo">Tipo de solicitud:</label>
      	  <span class="mdl-textfield__error">Seleccione una opción</span>          
        </div>
      </div>

	  	<div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">          
          <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RF_iptPrioridad-1">
            <input type="radio" id="RF_iptPrioridad-1" class="mdl-radio__button" name="RF_iptPrioridad" value="2" disabled>
            <span class="mdl-radio__label">Urgencia</span>
          </label>

          <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RF_iptPrioridad-2">
            <input type="radio" id="RF_iptPrioridad-2" class="mdl-radio__button" name="RF_iptPrioridad" value="3" disabled>
            <span class="mdl-radio__label">Emergencia</span>
          </label>

          <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="RF_iptPrioridad">Prioridad de la solicitud:</label>
      	  <span class="mdl-textfield__error">Seleccione una opción</span>          
        </div>
      </div>
  
      <div class="mdl-cell mdl-cell--12-col">
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
	        <textarea class="mdl-textfield__input" type="text" rows= "1"  name="RF_iptMotivoCabecera" id="RF_iptMotivoCabecera" disabled></textarea>
	        <label class="mdl-textfield__label" for="RF_iptMotivoCabecera">Motivo de la solicitud / Mínimo 40 caracteres: <span id="contador">0</span></label>
	        <span class="mdl-textfield__error">Ingrese el motivo</span>
	      </div>
	    </div>

	  </div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

		  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name=" RF_iptLocalidad" id="RF_iptLocalidad">
		        <option value="0">Seleccione...</option>
		      {% for rsLocalidad in rsLocalidades %}
		        <option value="{{ rsLocalidad['loc_id'] }}"{% if idLocalidad == rsLocalidad['loc_id'] %} selected="selected"{% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
		      {% endfor %}
		      </select>
		      <label class="mdl-textfield__label" for="RF_iptLocalidad">Localidad</label>
        	<span class="mdl-textfield__error">Seleccione la localidad</span>
		    </div>
		  </div>

		  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name="RF_iptEmpresaArea" id="RF_iptEmpresaArea">
		        <option value="0">Seleccione...</option>
		        {% for area in rsEmpresaAreas %}
		        <option value="{{ area['id'] }}" {% if area['id'] == personaEmpresaArea['ema_id'] %} selected {% else %} {% endif %}>{{ area['nombre'] }}</option>
		        {% endfor %}
		      </select>
		      <label class="mdl-textfield__label" for="RF_iptEmpresaArea">Área:</label>
		      <span class="mdl-textfield__error">Seleccione un área</span>
		    </div>
		  </div>

		  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name="RF_iptPeriodoSemana" id="RF_iptPeriodoSemana">
		      <option value="0">Seleccione...</option>
		      {% for itemPeriodoSemana in rsPeriodoSemanaPosteriores %}
		        <option value="{{ itemPeriodoSemana['pdi_id'] }}">Semana {{ itemPeriodoSemana['pdi_numero'] }} ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} - {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
		      {% endfor %}
		      </select>
		      <label class="mdl-textfield__label" for="RF_iptPeriodoSemana">Semana</label>
		      <span class="mdl-textfield__error">Seleccione una semana</span>
		    </div>
		  </div>

		  <div class="mdl-cell mdl-cell--4-col">
		    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name="RF_iptTipoPago" id="RF_iptTipoPago">
		        <option value="0">Seleccione...</option>
		      {% for item in rsPrpTipoPago %}
		        <option value="{{ item['ptp_id'] }}">{{ item['ptp_nombre'] }}</option>
		      {% endfor %}
		      </select>
		    	<label class="mdl-textfield__label" for="RF_iptTipoPago">Tipo Pago</label>
		      <span class="mdl-textfield__error">Seleccione una opción</span>
		    </div>
		  </div>

		  <div class="mdl-cell mdl-cell--4-col">
		    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name="RF_iptFormaPago" id="RF_iptFormaPago">
		        <option value="0">Seleccione...</option>
		      {% for item in rsPrpFormaPago %}
		        <option value="{{ item['pfp_id'] }}">{{ item['pfp_nombre'] }}</option>
		      {% endfor %}
		      </select>
		      <label class="mdl-textfield__label" for="RF_iptFormaPago">Forma Pago</label>
		      <span class="mdl-textfield__error">Seleccione una opción</span>
		    </div>
		  </div>

			<div class="mdl-cell mdl-cell--4-col">
		    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		      <select class="mdl-textfield__input" name="RF_iptTipoMoneda" id="RF_iptTipoMoneda">
		        <option value="0">Seleccione...</option>
		      {% for item in rsFctTipoMoneda %}
		        <option value="{{ item['tim_id'] }}">{{ item['tim_descripcion'] }}</option>
		      {% endfor %}
		      </select>
		      <label class="mdl-textfield__label" for="RF_iptTipoMoneda">Tipo Moneda</label>
		      <span class="mdl-textfield__error">Seleccione una opción</span>
		    </div>
		  </div>

		</div>
	</div>
    
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
    <div class="mdl-grid">

      <div class="mdl-cell mdl-cell--8-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RF_iptMotivo" id="RF_iptMotivo" type="text">
          <label class="mdl-textfield__label" for="RF_iptMotivo">Motivo</label>
          <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RF_iptMonto" id="RF_iptMonto" type="text">
          <label class="mdl-textfield__label" for="RF_iptMonto">Monto estimado</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RF_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>
      </div>

  		<div id="gridListadoFondoDetalle"></div>

  		<div class="mdl-cell mdl-cell--6-col">
		    <h4 class="mdl-typography--text-left">
		  		<button type="button" id="RF_btnVolverListadoFondos" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"> <i class="material-icons">arrow_back</i>Volver</button>
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col">
		    <h4 class="mdl-typography--text-right">
		    	<button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">save</i> Guardar fondo</button> 
		    </h4>
		  </div>

    </div>
  </div>
</form>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var dataSourceListadoFondoDetalle = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/fondos/wsg/procesos-registro-fondo/lista-fondo-detalle/",
        dataType: "jsonp",
        type:'post'
      }
    },
    pageSize: 40,
    schema: {
      data: 'data',
      total: 'count',
      model: {
        id: "id",
        fields: 
        {
        	motivo: {type: "string", editable: false},
          monto: {type: "enums", editable: false}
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
    columns: [
      { field: "&nbsp;", width: "50px", template: "#= tool #", sortable: false },
      { field: "motivo", title: 'Motivo', width: '700px'},
      { field: "monto", title: 'Monto', width: '150px'}      
    ],
    dataBound: function () {
      UpdateMDL();

      $('.RF_linkQuitarItem').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idItem = $(this).data('iditem');
        _dataPost = {idItem: _idItem};
        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea quitar este Item?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: _dataPost
                })
                .done(function(jsn){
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

      $('.RF_linkEditarItem').click(function(e){
        e.preventDefault();

        _idItem = $(this).data('iditem');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Editar item',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/fondos/wsg/procesos-registro-fondo/contenido-editar-item-registro-fondo/',
            datos: {idItem: _idItem},
            frmAjx:{
              idFrm: '#RF_frmRegistroFondoEditarItem',
              success: function (data)
              {
                if (data.status == 1)
                {
                	if(data.error.RF_iptMotivoEdit !== undefined && data.error.RF_iptMotivoEdit != '')
                    {
                      SetErrMDL('#RF_iptMotivoEdit', false);
                    }
                    if(data.error.RF_iptMontoEdit !== undefined && data.error.RF_iptMontoEdit != '')
                    {
                      SetErrMDL('#RF_iptMontoEdit', false);
                    }
                    if(data.error.error_valor_ingresado !== undefined && data.error.error_valor_ingresado != '')
					{
					  alert(data.error.error_valor_ingresado);
					}
                }

                if(data.status == 2)
                {
                  dataSourceListadoFondoDetalle.read();
                }
              }
            },
            success: function()
            {
              UpdateMDL();
            }
          },
          botones: 
          {
            aceptar: 
            {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              visible: true
            },
            cancelar: 
            {
              idCancelar: '#BP_btnDialogPromptMediumCancelar'
            }
          }
        });
      });

    }
  }).data("kendoGrid");

  var startPage = function() {

  	$('input[name="RF_iptTipoSolicitudFondo"]').click(function(e){
      var _tipoSolicitud = $(this).val();

      if(_tipoSolicitud == 1) // Programado
      {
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
      }
      else // Inmediato
      {
      	// Habilita los campos
      	ClsDsblMDL('#RF_iptPrioridad-1', false);
      	ClsDsblMDL('#RF_iptPrioridad-2', false);

      	$('input[name="RF_iptPrioridad"]').click(function(e){		      
		      // Habilita el campo
		      ClsDsblMDL('#RF_iptMotivoCabecera', false);
		      // Desabilita el campo
		      SetDsblMDL('#RF_iptPeriodoSemana', false);
		      // Código para el contador de caracteres
		  		$(document).on('keyup', function (e) {
						var contador = $("#RF_iptMotivoCabecera").val().length;
						$("#contador").html(contador);
					});

		    });
      }

    });

    $('#RF_btnAgregarItem').click(function(e){
      e.preventDefault();

      var _RF_iptMotivo = $('#RF_iptMotivo').val();
      var _RF_iptMonto = $('#RF_iptMonto').val();

      $.ajax({
        method: 'POST',
        url: '/fondos/wsg/procesos-registro-fondo/agregar-item-fondo',
        data: 
        {
          RF_iptMotivo: _RF_iptMotivo,
          RF_iptMonto: _RF_iptMonto
        }
      })
      .done(function(jsn){
        var rsp = $.parseJSON(jsn);
          
        if(rsp.status == 2)
        {
          var dataMsjAgregarItem = {message: 'El item ha sido Agregado correctamente!'};            
          var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

          mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

          RtrMDL('#RF_iptMotivo', false);
          RtrMDL('#RF_iptMonto', false);
              
          dataSourceListadoFondoDetalle.read();
        }
        else if(rsp.status == 1)
        {
          if(rsp.error.RF_iptMotivo !== undefined && rsp.error.RF_iptMotivo != '')
          {
            SetErrMDL('#RF_iptMotivo', false);
          }
          if(rsp.error.RF_iptMonto !== undefined && rsp.error.RF_iptMonto != '')
          {
            SetErrMDL('#RF_iptMonto', false);
          }
          if(rsp.error.error_valor_ingresado !== undefined && rsp.error.error_valor_ingresado != '')
          {
            alert(rsp.error.error_valor_ingresado);
          }
        }
      });
    });

    $('#RF_frmRegistroFondo').ajaxForm({
        dataType: 'json',
        success: function (data){
          if(data.status == 1)
          {
          	if(data.error.RF_iptPrioridad !== undefined && data.error.RF_iptPrioridad != '')
            {
              alert('Ingrese una prioridad');
            }
            if(data.error.RF_iptMotivoCabecera !== undefined && data.error.RF_iptMotivoCabecera != '')
            {
              SetErrMDL('#RF_iptMotivoCabecera', false);
            }
            if(data.error.RF_iptMotivoCabecera_2 !== undefined && data.error.RF_iptMotivoCabecera_2 != '')
            {
            	SetErrMDL('#RF_iptMotivoCabecera', false);
            }
          	if(data.error.RF_iptLocalidad !== undefined && data.error.RF_iptLocalidad != '')
            {
              SetErrMDL('#RF_iptLocalidad', false);
            }
            if(data.error.RF_iptEmpresaArea !== undefined && data.error.RF_iptEmpresaArea != '')
            {
              SetErrMDL('#RF_iptEmpresaArea', false);
            }
            if(data.error.RF_iptPeriodoSemana !== undefined && data.error.RF_iptPeriodoSemana != '')
            {
              SetErrMDL('#RF_iptPeriodoSemana', false);
            }
            if(data.error.error_semana_programacion !== undefined && data.error.error_semana_programacion != '')
            {
              alert(data.error.error_semana_programacion);
            }
            if(data.error.RF_iptTipoPago !== undefined && data.error.RF_iptTipoPago != '')
            {
              SetErrMDL('#RF_iptTipoPago', false);
            }
            if(data.error.RF_iptFormaPago !== undefined && data.error.RF_iptFormaPago != '')
            {
              SetErrMDL('#RF_iptFormaPago', false);
            }
            if(data.error.RF_iptTipoMoneda !== undefined && data.error.RF_iptTipoMoneda != '')
            {
              SetErrMDL('#RF_iptTipoMoneda', false);
            }            
            if(data.error.listaFondoDetalle !== undefined && data.error.listaFondoDetalle != '')
            {
              alert('Ingrese al menos un item al fondo.');
            }
          }
          if (data.status == 2)
          {
          	location.href = '/#fondos/listado-fondos';
          }
        }
      });
			
    $('#RF_btnVolverListadoFondos').click(function(e){
      e.preventDefault();
      location.href = '/#fondos/listado-fondos';
    });
  }
</script>
{% else %}
    <div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>Registre sus fondos en la nueva empresa.</h4>
    </div> 
    </div>  
    <script type="text/javascript">
        var startPage = function(){}
    </script>
{% endif %}