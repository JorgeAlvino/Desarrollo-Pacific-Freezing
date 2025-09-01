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
      	<h4>BOLETA DE VENTA</h4>
      	<h4>N° {{ rsFctDocumentoSerie['dos_serie'] }} -</h4>
      </div>

    	<div class="mdl-cell mdl-cell--8-col">
    		<p>Sr.(es): {{ rsCliente['cliente']}}</p>
    		<p>Dirección: {{ rsCliente['direccion'] }}</p>
    		{% if rsCliente['tipo_documento_identidad'] == 2%}
    		<p>DNI: {{ rsCliente['nro_documento_identidad'] }}</p>
    		{% else %}
    		<p>RUC: {{ rsCliente['nro_documento_identidad'] }}</p>    		
    		{% endif %}
    	</div>
    	<div class="mdl-cell mdl-cell--4-col">
    		<p>Fecha Emisión:</p>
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
    	</div>

    	<div class="mdl-cell mdl-cell--6-col">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--colored" id="RD_btnEditarDocumento"> <i class="material-icons">mode_edit</i> Volver a editar Documento</button>
    	</div>
    	<div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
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