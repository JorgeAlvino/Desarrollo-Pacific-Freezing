<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Vista Previa de Documento - {{ rsFctTipoDocumento['tdd_nombre']}}
    </h4>
  </div>
  
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--8-col">
      	<h3>{{ rsEmpresa['emp_razon_social'] }}</h3>
      	<br />
			{{ rsLocalidadPrincipal['eml_direccion'] }}
			{% if rsLocalidadSucursal != '' %}
				<br />
				Sucursal: {{ rsLocalidadSucursal['eml_direccion'] }}
			{% endif %}
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
      	<h4>R.U.C. {{ rsEmpresa['emp_ruc'] }}</h4>
      	<h4>FACTURA</h4>
      	<h4>N° {{ rsFctDocumentoSerie['dos_serie'] }} -</h4>
      </div>

    {% if esExportacion %}
    	<div class="mdl-cell mdl-cell--12-col">
    		<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext" border=1>
    			<tr>
    				<td class="mdl-data-table__cell--non-numeric" rowspan="2" colspan="4">
    					<p><b>Señor(es):</b> {{ rsCliente['cliente']}}</p>
	    				<p><b>Dirección:</b> {{ rsCliente['direccion'] }}</p>	    				
    				</td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Fecha:</b></td>
    			</tr>
    			<tr>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>R.U.C.:</b></td>
    			</tr>
    			<tr>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2">
    					<b>Guía N°:</b>
    					{% for itemGuia in rsGuias %}
			    		{% if itemGuia['tipo'] == 1 %}
			    			{{ itemGuia['guia'] }}, 
			    		{% endif %}
			    	{% endfor %}
    				</td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>N° Contenedor:</b> {{ rsPie['nro_contenedor'] }}</td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Condiciones de Venta:</b> {{ rsPie['condicion_venta'] }}</td>
    			</tr>
    			<tr>
    				<td class=""><b>Cantidad</b></td>
    				<td class="mdl-data-table__cell--non-numeric"><b>U. Medida</b></td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Descripción</b></td>
    				<td class=""><b>Precio Unitario</b></td>
    				<td class=""><b>Importe</b></td>
    			</tr>
    		 <tbody>
    		{% if listadoItems != '' %}
				  {% for item in listadoItems %}
				  <tr>
				    <td>{{ item['item_cantidad'] }}</td>
				    <td class="mdl-data-table__cell--non-numeric">{{ item['item_unidad_medida_descripcion'] }}</td>
				    <td class="mdl-data-table__cell--non-numeric" colspan="2">
				    	{{ item['item_producto_servicio'] }}
				    	{% if item['item_detalle_adicional'] != ''%}
				     	<br />
				     	<i>{{ item['item_detalle_adicional'] }}</i>
				     	{% endif %}
				    </td>
				    <td>{{ simboloMoneda }} {{ item['item_valor_unitario'] }}</td>
				    <td>{{ simboloMoneda }} {{ item['item_total'] }}</td>
				  </tr>
				  {% endfor %}
				  <tr>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				    <td colspan="2">&nbsp;</td>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				  </tr>
				  <tr>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				    <td colspan="2">&nbsp;</td>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				  </tr>
				  <tr>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				    <td colspan="2">&nbsp;</td>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				  </tr>
				  <tr>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				    <td colspan="2">&nbsp;</td>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				  </tr>
				  <tr>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				    <td colspan="2">&nbsp;</td>
				    <td>&nbsp;</td>
				    <td>&nbsp;</td>
				  </tr>
				{% else %}
				  <tr>
				    <td>---</td>
				    <td>---</td>
				    <td colspan="2">---</td>
				    <td>---</td>
				    <td>---</td>
				  </tr>
				{% endif %}
				</tbody>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Peso Neto:</b> {{ rsPie['peso_neto'] }}</td>
						<td class="mdl-data-table__cell--non-numeric"><b>Peso Bruto:</b> {{ rsPie['peso_bruto'] }}</td>
						<td class="mdl-data-table__cell--non-numeric" rowspan="2"><b>Empaque:</b> {{ rsPie['empaque'] }}</td>
						<td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
						<td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
					</tr>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Fecha de Embarque:</b> {{ rsPie['fecha_embarque'] }}</td>
						<td class="mdl-data-table__cell--non-numeric"><b>Vapor:</b> {{ rsPie['vapor'] }}</td>
						<td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
						<td>{{ simboloMoneda }} {{ rsTotales['operaciones_total'] }}</td>
					</tr>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="4">
							<b>Son:</b> <br/>{{ rsPie['total_letras'] }}
						</td>
						<td class="mdl-data-table__cell--non-numeric" colspan="2" rowspan="2">
							CANCELADA
						</td>
					</tr>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="4">
							{% if rsPie['observaciones'] != '' %}
				  			<b>Obs.:</b> <br/>{{ rsPie['observaciones'] }}
				  		{% else %}
				  			&nbsp;
				  		{% endif %}
						</td>
					</tr>

    		</table>
    	</div>

    {% else %}
    	<div class="mdl-cell mdl-cell--8-col">
    		<p>Sr.(es): {{ rsCliente['cliente']}}</p>
    		<p>Dirección: {{ rsCliente['direccion'] }}</p>
    		<p>RUC: {{ rsCliente['nro_documento_identidad'] }}</p>    		
    	</div>
    	<div class="mdl-cell mdl-cell--4-col">
    		<p>Fecha Emisión:</p>
    	{% for itemGuia in rsGuias %}
    		{% if itemGuia['tipo'] == 1 %}
    		<p>Guía Remisión N°: {{ itemGuia['guia'] }}</p>
    		{% endif %}
    		{% if itemGuia['tipo'] == 2 %}
    		<p>Guía Transportista N°: {{ itemGuia['guia'] }}</p>
    		{% endif %}
    		{% if itemGuia['tipo'] == 3 %}
    		<p>Otro Documento N°: {{ itemGuia['guia'] }}</p>
    		{% endif %}
    	{% endfor %}
    		<p>Orden N°: {{ rsPie['nro_orden'] }}</p>
    		<p>Tipo moneda: {{ terminacionMoneda }}</p>
    		{% if rsPie['condicion_venta'] != '' %}
    		<p>Condición de venta: {{ rsPie['condicion_venta'] }}</p>
    		{% endif %}
    	</div>

    	<div class="mdl-cell mdl-cell--12-col">
    		<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
				  <thead>
				    <tr>
				      <th class="">CANTIDAD</th>
				      <th class="mdl-data-table__cell--non-numeric">UNID. MEDIDA</th>
				      <th class="mdl-data-table__cell--non-numeric">DESCRIPCION</th>
				      <th class="">PREC. UNIT.</th>
				      <th class="">VALOR DE VENTA</th>
				    </tr>
				  </thead>
				  <tbody>
				  {% if listadoItems != '' %}
				    {% for item in listadoItems %}
				    <tr>
				      <td>{{ item['item_cantidad'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['item_unidad_medida_descripcion'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">
				      	{{ item['item_producto_servicio'] }}
				      	{% if item['item_detalle_adicional'] != ''%}
				      	<br />
				      	<i>{{ item['item_detalle_adicional'] }}</i>
				      	{% endif %}
				      </td>
				      <td>{{ simboloMoneda }} {{ item['item_valor_unitario'] }}</td>
				      <td>{{ simboloMoneda }} {{ item['item_total'] }}</td>
				    </tr>
				    {% endfor %}
				  {% else %}
				    <tr>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				    </tr>
				  {% endif %}
				  	<tr>
				  		<td class="mdl-data-table__cell--non-numeric">SON:</td>
				  		<td class="mdl-data-table__cell--non-numeric" colspan="4">{{ rsPie['total_letras'] }}</td>
				  		
				  	</tr>
				  	<tr>
				  		<td colspan="3" rowspan="{{ cntRowsTotales }}" class="mdl-data-table__cell--non-numeric" style="vertical-align: top;">				  		
				  		{% if rsPie['observaciones'] != '' %}
				  			Observación: {{ rsPie['observaciones'] }}
				  		{% else %}
				  			&nbsp;
				  		{% endif %}

				  		{% if rsTotales['operaciones_gratuitas'] != '0.00' %}
				  			<p>Valor de Venta de Operaciones Gratuitas: {{ simboloMoneda }} {{ rsTotales['operaciones_gratuitas'] }}</p>
				  			<p>TRANSFERENCIA GRATUITA DE UN BIEN Y/O SERVICIO PRESTADO GRATUITAMENTE</p>
				  		{% endif %}
				  		
				  		{%if rsCabecera['detraccion'] == 1%}
				  			<br />
				  			<p><b>OPERACIÓN SUJETA AL SPOT</b></p>
				  		{% endif %}
				  		</td>
				  		<td>&nbsp;</td>
				  		<td>&nbsp;</td>
				  	</tr>
				  	{% if rsTotales['operaciones_dscto_total'] != '0.00' %}
				  	<tr>
				  		<td>DSCTO TOTAL {{ rsAdicional['porcentaje_dscto_total'] }}%:</td>
				  		<td>{{ simboloMoneda }} {{ rsTotales['operaciones_dscto_total'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsTotales['operaciones_exoneradas'] != '0.00' %}
				  	<tr>
				  		<td>EXONERADAS:</td>
				  		<td>{{ simboloMoneda }} {{ rsTotales['operaciones_exoneradas'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsTotales['operaciones_inafectas'] != '0.00' %}
				  	<tr>
				  		<td>INAFECTAS:</td>
				  		<td>{{ simboloMoneda }} {{ rsTotales['operaciones_inafectas'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsAdicional['otros_cargos'] != '0.00'  and rsAdicional['otros_cargos'] != '' %}
				  	<tr>
				  		<td>OTROS CARGOS:</td>
				  		<td>{{ simboloMoneda }} {{ rsAdicional['otros_cargos'] }}</td>
				  	</tr>
				  	{% endif %}
				  	<tr>
				  		<td>GRAVADAS:</td>
				  		<td>{{ simboloMoneda }} {{ rsTotales['operaciones_gravadas'] }}</td>
				  	</tr>
				  	<tr>
				  		<td>I.G.V. {{ procentajeIGV }}%:</td>
				  		<td>{{ simboloMoneda }} {{ rsTotales['operaciones_igv'] }}</td>
				  	</tr>
				  	<tr>
				  		<td>TOTAL:</td>
				  		<td>{{ simboloMoneda }} {{ rsTotales['operaciones_total'] }}</td>
				  	</tr>
				  </tbody>
				</table>
				<div class="">
				{% if rsCabecera['detraccion'] == 1 %}

					<p><small>Detracción códigos bienes servicios:</small> {{ rsDetraccion['codigo_bienes_servicios_detraccion'] }}</p>
					<p><small>Detracción %:</small> {{ rsDetraccion['procentaje_detraccion'] }}</p>
					<p><small>Detracción monto:</small> {{ rsDetraccion['monto_detraccion'] }}</p>
					<p><small>Nro. Cuenta de banco de la nación:</small> {{ rsDetraccion['nro_cta_banco_nacion'] }}</p>

					{% if rsCabecera['tipo_operacion'] == 25 %}
						<p><small>matrícula de la embarcación:</small> {{ rsDetraccion['matricula_embarcacion'] }}</p>
						<p><small>Nombre de la embarcación:</small> {{ rsDetraccion['nombre_embarcacion'] }}</p>
						<p><small>Descripción de la especie:</small> {{ rsDetraccion['decripcion_especie_vendida'] }}</p>
						<p><small>Cantidad de la especie:</small> {{ rsDetraccion['cantidad_especie'] }}</p>
						<p><small>Fecha de descarga:</small> {{ rsDetraccion['fecha_descarga'] }}</p>
						<p><small>Lugar de descarga:</small> {{ rsDetraccion['lugar_descarga'] }}</p>
					{% endif %}

					{% if rsCabecera['tipo_operacion'] == 26 or rsCabecera['tipo_operacion'] == 27 %}
						{% if rsDetraccion['po_origen_direccion'] != '' %}
							<p><small>Lugar origen:</small> {{ rsDetraccion['po_origen_direccion'] }}</p>
						{% endif %}
						{% if rsDetraccion['po_destino_direccion'] != '' %}
							<p><small>Lugar destino:</small> {{ rsDetraccion['po_destino_direccion'] }}</p>
						{% endif %}
						{% if rsDetraccion['detalle_viaje'] != '' %}
							<p><small>Detalle del viaje:</small> {{ rsDetraccion['detalle_viaje'] }}</p>
						{% endif %}
						{% if rsDetraccion['vr_servicio_transporte'] != '' %}
							<p><small>Valor referencial servicio transporte:</small> {{ rsDetraccion['vr_servicio_transporte'] }}</p>
						{% endif %}
						{% if rsDetraccion['vr_carga_efectiva'] != '' %}
							<p><small>Valor referencial carga efectiva:</small> {{ rsDetraccion['vr_carga_efectiva'] }}</p>
						{% endif %}
						{% if rsDetraccion['vr_carga_util_nominal'] != '' %}
							<p><small>Valor referencial carga útil nominal:</small> {{ rsDetraccion['vr_carga_util_nominal'] }}</p>
						{% endif %}
						{% if rsDetraccion['configuracion_vehicular'] != '' %}
							<p><small>Configuración vehicular:</small> {{ rsDetraccion['configuracion_vehicular'] }}</p>
						{% endif %}
						{% if rsDetraccion['carga_util_vehiculo'] != '' %}
							<p><small>Carga útil vehículo:</small> {{ rsDetraccion['carga_util_vehiculo'] }}</p>
						{% endif %}
						{% if rsDetraccion['carga_efectiva_vehiculo'] != '' %}
							<p><small>Carga efectiva vehículo:</small> {{ rsDetraccion['carga_efectiva_vehiculo'] }}</p>
						{% endif %}
					{% endif %}


				{% endif %}

					
				</div>
    	</div>
    {% endif %}

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--colored" id="RD_btnEditarDocumento"> <i class="material-icons">mode_edit</i> Volver a editar Documento</button>
    	</div>
    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnGuardarDocumento"> <i class="material-icons">save</i> Guardar Documento</button>
    	</div>

    </div>
  </div>

</div>

<script type="text/javascript" charset="utf-8">
	var startPage = function(){
		$('#RD_btnEditarDocumento').click(function(e){
			e.preventDefault();
			location.href = '/#facturacion/registro-documento';
		});

		$('#RD_btnGuardarDocumento').click(function(e){

			$('#RD_btnGuardarDocumento').prop('disabled', true);
			$('#RD_btnEditarDocumento').prop('disabled', true);

			e.preventDefault();
			$.ajax({
	      method: 'POST',
	      url: '/facturacion/wsg/procesos-registro-documento/guardar-documento',
	      data: {}
	    })
	    .done(function(jsn){
	      if(jsn.status == 2)
	      {
	      	location.href = '/#facturacion/listado-documento';
	      }
	      else if(jsn.status == 1)
	      {
	        
	      }
	    });
		});
  }
</script>