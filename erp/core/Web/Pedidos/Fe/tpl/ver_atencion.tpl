<div class="mdl-grid">
	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--6-col">
        <h4>Ficha de Atención N°: {{ rsPedidoAtencion['pea_codigo'] }} </h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">      	
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Nro de pedido N°:</strong></small>
        <h5>{{ rsPedidoAtencion['ped_codigo'] }}</h5>
        <h6>{{ rsPedidoAtencion['emp_nombre'] }}</h6>
        <p>Realizado el: {{ rsPedidoAtencion['ped_fecha_registro_format'] }}</p>
        <br />
        <small><strong>Solicitado por:</strong></small>
        <div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{rsUsuarioPersona['prs_nombres']}} {{rsUsuarioPersona['prs_apellido_paterno']}} {{rsUsuarioPersona['prs_apellido_materno']}}</span>
              <span class="mdl-list__item-text-body">
                {{rsUsuarioPersona['ema_area']}} - {{rsUsuarioPersona['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Orden de antecion N°:</strong></small>
        <h5>{{ rsPedidoAtencion['pea_codigo'] }}</h5>
        <h6>{{ rsPedidoAtencion['emp_nombre'] }}</h6>
        <p>Realizado el: {{ rsPedidoAtencion['pea_fecha_creacion_format'] }}</p>
        <br />
        <small><strong>Atendido por:</strong></small>
        <div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{rsUsuarioOperador['prs_nombres']}} {{rsUsuarioOperador['prs_apellido_paterno']}} {{rsUsuarioOperador['prs_apellido_materno']}} </span>
              <span class="mdl-list__item-text-body">
                {{rsUsuarioOperador['ema_area']}} - {{rsUsuarioOperador['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <table class="mdl-data-table mdl-js-data-table" width="100%">
          <thead>
            <tr>
            <th class="mdl-data-table__cell--non-numeric">Código</th>
            <th class="mdl-data-table__cell--non-numeric">Producto</th>
            <th class="mdl-data-table__cell--non-numeric">U.Medida</th>
            <th class="mdl-data-table__cell--non-numeric">Solicitado</th>
            <th class="mdl-data-table__cell--non-numeric">Atendido</th>
            <th class="mdl-data-table__cell--non-numeric">C.Costos</th>
          </tr>
          </thead>
          <tbody>
					{%for itemDetalleAgrupado in rsPedidoAtencionDetalleAgrupado%}
						<tr>
							<td class="mdl-data-table__cell--non-numeric" colspan="6"><strong>{{ itemDetalleAgrupado['colaborador'] }}</strong></td>
						</tr>
						{% for itemDetalle in itemDetalleAgrupado['pedidos'] %}							
							<tr>
								<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['art_codigo'] }}</td>
								<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['art_nombre_format'] }} {% if itemDetalle['art_nombre_antiguo_format'] != '' %} - <i>{{ itemDetalle['art_nombre_antiguo_format'] }}</i>{% endif %}</td>
								<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['art_unidad_codigo'] }}</td>
								<td>{{ itemDetalle['pdd_cantidad'] }}</td>
								<td>{{ itemDetalle['pad_pdd_atendido'] }}</td>
								<td class="mdl-data-table__cell--non-numeric"> {{ itemDetalle['centro_costos']['codigo'] }} - {{ itemDetalle['centro_costos']['descripcion'] }}</td>
							</tr>
						{%endfor%}
					{%endfor%}
					</tbody>
        </table>      	
      </div>

      <div class="mdl-cell mdl-cell--6-col">
				<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect" id="VA_btnVolver"> <i class="material-icons">keyboard_return</i> Retornar</button>
			</div>
			<div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
				<button id="VA_btnImprimirAtencion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" data-url="{{ rsPedidoAtencion['file_pdf'] }}"><i class="material-icons">picture_as_pdf</i> Ver PDF</button>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	var startPage = function(){
		$('#VA_btnVolver').click(function(e){
			e.preventDefault();
			location.href = '/#pedidos/listado-atencion';
		});

		$('#VA_btnImprimirAtencion').click(function(e){
			e.preventDefault();

			var _linkDescargaPdf = '/svc/get-file/file-orden_atencion-' + $(this).data('url') + '//inline';

      if(_linkDescargaPdf !== undefined || _linkDescargaPdf != '')
      {
        newWindow = window.open(_linkDescargaPdf, '_blank');
        
        if (newWindow == null || typeof(newWindow)=='undefined')
        {
          MainDialog({
            tipo: 'alert',
            titulo: 'Advertencia!',
            contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="'+_linkDescargaPdf+'" target="_blank">Link de impresión</a>',
            idDialog: '#BP_DialogAlert',
            botones: {
              aceptar: {
        	      idAceptar: '#BP_btnDialogAceptar'
              }
            }
          });                
        }
        else
        {  
          newWindow.focus();
        }
      }
		});
	}
</script>