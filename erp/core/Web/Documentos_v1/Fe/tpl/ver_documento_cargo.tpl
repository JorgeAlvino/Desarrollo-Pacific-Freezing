{% if !verCargo %}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
    <h4>El Documento no puede ser mostrado, consulte al administrador del sistema.</h4>
  </div> 
</div>  
<script type="text/javascript">
  var startPage = function(){}
</script>
{% else %}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <h4>Nro Cargo N°: {{ rsDocumentoCargo['dcc_codigo'] }}</h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="{{ rsPedido['ped_tipo_class'] }}">Estado</span>: <span>{{ rsDocumentoCargo['dcc_estado_format'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
      	<p><small><strong>Remitente:</strong></small></p>
      	<div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{ rsPersonaRemitente['prs_nombres'] }} {{ rsPersonaRemitente['prs_apellido_paterno'] }} {{ rsPersonaRemitente['prs_apellido_materno'] }}</span>
              <span class="mdl-list__item-text-body">
                {{rsPersonaRemitente['ema_area']}} - {{rsPersonaRemitente['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
      	<p><small><strong>Destinatario:</strong></small></p>
      	<div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{ rsPersonaDestinatario['prs_nombres'] }} {{ rsPersonaDestinatario['prs_apellido_paterno'] }} {{ rsPersonaDestinatario['prs_apellido_materno'] }}</span>
              <span class="mdl-list__item-text-body">
                {{rsPersonaDestinatario['ema_area']}} - {{rsPersonaDestinatario['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
      	<p><small><strong>Registrado el:</strong></small></p>
      	<p>{{ rsDocumentoCargo['dcc_fecha_registro_format'] }} a las {{ rsDocumentoCargo['dcc_hora_registro_format'] }}</p>
      </div>
      
      {% if rsDocumentoCargo['dcc_observacion'] != '' %}
      <div class="mdl-cell mdl-cell--12-col">
      	<p><small><strong>Comentario:</strong></small></p>
      	<p>{{ rsDocumentoCargo['dcc_observacion'] }}</p>
      </div>
      {% endif %}

      <div class="mdl-cell mdl-cell--12-col">
      	<table class="mdl-data-table mdl-js-data-table" width="100%">
          <thead>
            <tr>
            <th class="">&nbsp;</th>
            <th class="mdl-data-table__cell--non-numeric">Serie/Código</th>
            <th class="mdl-data-table__cell--non-numeric">Documento</th>
            <th class="mdl-data-table__cell--non-numeric">RUC/DNI</th>
            <th class="mdl-data-table__cell--non-numeric">Persona/Empresa</th>
            <th class="">Importe</th>
            <th class="mdl-data-table__cell--non-numeric">Empresa</th>
            <th class="mdl-data-table__cell--non-numeric">Área</th>
          </tr>
          </thead>
          <tbody>
          {% for itemDetalle in rsDcnDocumentosCargoDetalle %}
            <tr>
            	<td class="mdl-data-table__cell--non-numeric"><a class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored VC_linkVistaDocumento" href="#" data-iddocumento="{{ itemDetalle['dcu_id'] }}"><i class="material-icons">find_in_page</i></a></td>
            	<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['dcu_serie'] }} - {{ itemDetalle['dcu_numero'] }}</td>
            	<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['tdo_nombre'] }}</td>
            	<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['dcu_rte_numero'] }}</td>
            	<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['dcu_rte_nombre'] }}</td>
            	<td class="">{{ itemDetalle['dcu_importe'] }}</td>
            	<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['emp_nombre'] }}</td>
            	<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['ema_area'] }}</td>
            </tr>
          {% endfor %}
        	</tbody>
        </table>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
      	<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="VC_btnVolver"> <i class="material-icons">undo</i>Volver</button>
      </div>

    </div>
  </div>
</div>
<script type="text/javascript">
  var startPage = function(){
  	
  	// -------------- Datos Session - Modulo ---------------------- //
  	$("#Session_Permiso").text('{{ SessionPermiso }}');
  	$("#Session_SubModulo").text('{{ SessionSubModulo }}');
  	$("#Session_Modulo").text('{{ SessionModulo }}');

  	$('.VC_linkVistaDocumento').click(function(e){
  		e.preventDefault();
  		var _idDocumento = $(this).data('iddocumento');
        MainDialog({
          tipo: 'prompt',
          titulo: 'Vista documento',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptXlarge',
          contenido:{
            url: '/documentos/wsg/procesos-modificar-cargo/vista-documento',
            datos: {idDocumento: _idDocumento},
            success: function(){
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

  	$('#VC_btnVolver').click(function(e){
      e.preventDefault();
      location.href = '/#documentos/listado-cargos-documento';
    });
  }
</script>

{% endif %}