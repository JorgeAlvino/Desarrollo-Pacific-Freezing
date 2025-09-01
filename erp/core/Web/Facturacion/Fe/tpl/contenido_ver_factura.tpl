<div class="mdl-grid">
  
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
      	<h5>INFORMACIÓN DEL DOCUMENTO NRO: {{ rsFctDocumento['doc_id'] }}</h5>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
      	<small><strong>Registrado por:</strong></small>
        <div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
            {% if rsPersonaCreador['prs_foto_perfil'] == 1 %}              
              <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
              <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}              
              <span>{{ rsPersonaCreador['prs_nombres'] }} {{ rsPersonaCreador['prs_apellido_paterno'] }} {{ rsPersonaCreador['prs_apellido_materno'] }}</span>
              <span class="mdl-list__item-text-body">
                {{rsPersonaCreador['ema_area']}} - {{rsPersonaCreador['emc_cargo']}}
                <br/>
                <small><strong>Fecha de acción:</strong></small>
                {{rsFctDocumento['doc_fecha_registro_format']}} {{rsFctDocumento['doc_hora_registro_format']}}
              </span>
            </span>
          </div>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
      	<small><strong>Aprobado por:</strong></small>
        <div class="mdl-list">
        {%if rsFctDocumento['doc_estado'] >= 2 %}
        {%for itemAprobacion in rsAprobaciones %}
          <div class="mdl-list">
            <div class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">
              {% if itemAprobacion['persona']['prs_foto_perfil'] == 1 %}              
	              <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ itemAprobacion['persona']['prs_id'] }}.png) center center;"></i>
	            {% else %} 
	              <i class="material-icons mdl-list__item-avatar">person</i>
	            {% endif %}
                <span>{{ itemAprobacion['persona']['prs_nombres'] }} {{ itemAprobacion['persona']['prs_apellido_paterno'] }} {{ itemAprobacion['persona']['prs_apellido_materno'] }}</span>
                <span class="mdl-list__item-text-body">
                  {{itemAprobacion['persona']['ema_area']}} - {{itemAprobacion['persona']['emc_cargo']}}
                  <br/>
                  <small><strong>Fecha de acción:</strong></small>
                  {{itemAprobacion['fecha_aprobacion_format']}} {{itemAprobacion['hora_aprobacion_format']}}
                </span>
              </span>
            </div>
          </div>  
        {%endfor%}
        {%endif%}
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
      	Fecha de registro: {{rsFctDocumento['doc_fecha_registro_format']}} {{rsFctDocumento['doc_hora_registro_format']}}
      </div>
      <div class="mdl-cell mdl-cell--4-col">
      	<span class="mdl-float-left-_ext">Estado del documento:&nbsp;</span><span class="mdl-float-left-_ext">{{ rsFctDocumento['doc_estado_color'] }} {{ rsFctDocumento['doc_estado_format'] }}</span>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
      	<span class="mdl-float-left-_ext">Envio a Sunat:&nbsp;</span><span class="mdl-float-left-_ext">{{ rsFctDocumento['doc_estado_sunat_color'] }} {{ rsFctDocumento['doc_estado_sunat_format'] }}</span>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
      	<hr />
      </div>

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
      	<h4>R.U.C. {{ rsEmpresa['emp_ruc']}}</h4>
      	<h4>FACTURA</h4>
      	<h4>N° {{rsFctDocumento['doc_dos_serie']}} - {{ rsFctDocumento['doc_codigo'] }}</h4>
      </div>

    {% if esExportacion %}
    	<div class="mdl-cell mdl-cell--12-col">
    		<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext" border=1>
    			<tr>
    				<td class="mdl-data-table__cell--non-numeric" rowspan="2" colspan="4">
    					<p><b>Señor(es):</b> {{ rsFctDocumento['doc_cli_nombre'] }}</p>
	    				<p><b>Dirección:</b> {{ rsFctDocumento['doc_cli_direccion'] }}</p>	    				
    				</td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Fecha:</b> {{ rsFctDocumento['doc_fecha_emision_format'] }}</td>
    			</tr>
    			<tr>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>R.U.C.:</b></td>
    			</tr>
    			<tr>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2">
    					<b>Guía N°:</b>
    				{% for itemGuia in rsGuias %}
			    		{% if itemGuia['dog_tipo'] == 1 %}
			    			{{ itemGuia['dog_serie'] }}, 
			    		{% endif %}
			    	{% endfor %}
    				</td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>N° Contenedor:</b> {{ rsFctDocumento['doc_nro_contenedor'] }}</td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Condiciones de Venta:</b> {{ rsFctDocumento['doc_condicion_venta'] }}</td>
    			</tr>
    			<tr>
    				<td class=""><b>Cantidad</b></td>
    				<td class="mdl-data-table__cell--non-numeric"><b>U. Medida</b></td>
    				<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Descripción</b></td>
    				<td class=""><b>Precio Unitario</b></td>
    				<td class=""><b>Importe</b></td>
    			</tr>
    		 <tbody>
    		{% if rsFctDocumento['detalle'] != '' %}
				  {% for item in rsFctDocumento['detalle'] %}
				  <tr>
				    <td>{{ item['dod_cantidad'] }}</td>
				    <td class="mdl-data-table__cell--non-numeric">{{ item['tun_descripcion'] }}</td>
				    <td class="mdl-data-table__cell--non-numeric" colspan="2">
				    	{{ item['dod_art_descripcion'] }}
				     	{% if item['dod_adicional'] != '' %}
				     	<br />
				     	<i>{{ item['dod_adicional'] }}</i>
				     	{% endif %}
				    </td>
				    <td>{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_valor_unitario'] }}</td>
				    <td>{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_total'] }}</td>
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
						<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Peso Neto:</b> {{ rsFctDocumento['doc_peso_neto'] }}</td>
						<td class="mdl-data-table__cell--non-numeric"><b>Peso Bruto:</b> {{ rsFctDocumento['doc_peso_bruto'] }}</td>
						<td class="mdl-data-table__cell--non-numeric" rowspan="2"><b>Empaque:</b> {{ rsFctDocumento['doc_empaque'] }}</td>
						<td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
						<td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
					</tr>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="2"><b>Fecha de Embarque:</b> {{ rsFctDocumento['doc_fecha_embarque_format'] }}</td>
						<td class="mdl-data-table__cell--non-numeric"><b>Vapor:</b> {{ rsFctDocumento['doc_vapor'] }}</td>
						<td><b>TOTAL</b></td>
						<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total'] }}</td>
					</tr>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="4">
							<b>Son:</b> <br/>{{ rsFctDocumento['doc_total_letra'] }}
						</td>
						<td class="mdl-data-table__cell--non-numeric" colspan="2" rowspan="2">
							&nbsp;
						</td>
					</tr>
					<tr>
						<td class="mdl-data-table__cell--non-numeric" colspan="4">
							{% if rsFctDocumento['doc_observacion'] != '' %}
				  			<b>Obs.:</b> <br/>{{ rsFctDocumento['doc_observacion'] }}
				  		{% else %}
				  			&nbsp;
				  		{% endif %}
						</td>
					</tr>

    		</table>
    	</div>

    {% else %}

    	<div class="mdl-cell mdl-cell--8-col">
    	{% if rsFctDocumento['doc_cli_id'] == 0 %}
    		<p>Sr.(es): {{ rsFctDocumento['doc_cli_nombre']}}</p>
    		<p>Dirección: {{ rsFctDocumento['doc_cli_direccion'] }}</p>
    		<p>RUC: {{ rsFctDocumento['doc_cli_nro_documento'] }}</p>    		
    	{% else %}
    		<p>Sr.(es): {{ rsFctDocumento['cli_razon_social']}}</p>
    		<p>Dirección: {{ rsFctDocumento['cli_direccion'] }}</p>
    		<p>RUC: {{ rsFctDocumento['cli_tdi_numero'] }}</p>    		
    	{% endif %}
    	</div>
    	<div class="mdl-cell mdl-cell--4-col">
    		<p>Fecha Emisión: {{ rsFctDocumento['doc_fecha_emision_format'] }}</p>
    	{% for itemGuia in rsGuias %}
    		{% if itemGuia['dog_tipo'] == 1 %}
    		<p>Guía Remisión N°: {{ itemGuia['dog_serie'] }}</p>
    		{% endif %}
    		{% if itemGuia['dog_tipo'] == 2 %}
    		<p>Guía Transportista N°: {{ itemGuia['dog_serie'] }}</p>
    		{% endif %}
    		{% if itemGuia['dog_tipo'] == 3 %}
    		<p>Otro Documento N°: {{ itemGuia['dog_serie'] }}</p>
    		{% endif %}
    	{% endfor %}
    		<p>Orden N°: {{ rsFctDocumento['doc_orden_compra_nro'] }}</p>
    		<p>Tipo moneda: {{ rsFctDocumento['tim_terminacion'] }}</p>
    		{% if rsFctDocumento['doc_condicion_venta'] != '' %}
    		<p>Condición de venta: {{ rsFctDocumento['doc_condicion_venta'] }}</p>
    		{% endif %}
    	</div>
    	{% if rsFctDocumento['doc_deduccion_anticipo'] == 1 %}
    	<div class="mdl-cell mdl-cell--12-col">
    		<strong>Anticipo</strong>:  
    		{% for itemAnticipo in rsFctDocumento['anticipos'] %}
    			{{ itemAnticipo['tdd_nombre'] }} Nro.: {{ itemAnticipo['doa_doc_serie_codigo'] }}. 
    		{% endfor %}
    	</div>
    	{% endif %}

    	<div class="mdl-cell mdl-cell--12-col">
    		<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
				  <thead>
				    <tr>
				      <th class="" nowrap>CANTIDAD</th>
				      <th class="mdl-data-table__cell--non-numeric" nowrap>UNID. MEDIDA</th>
				      <th class="mdl-data-table__cell--non-numeric" nowrap>DESCRIPCION</th>
				      <th class="" nowrap>PREC. UNIT.</th>
				      <th class="" nowrap>VALOR DE VENTA</th>
				    </tr>
				  </thead>
				  <tbody>
				  {% if rsFctDocumento['detalle'] != '' %}
				    {% for item in rsFctDocumento['detalle'] %}
				    <tr>
				      <td>{{ item['dod_cantidad'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['tun_descripcion'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">
				      	{{ item['dod_art_descripcion'] }}
				      	{% if item['dod_adicional'] != '' %}
				      	<br />
				      	<i>{{ item['dod_adicional'] }}</i>
				      	{% endif %}
				    	</td>
				      <td>{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_valor_unitario'] }}</td>
				      <td>{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_total'] }}</td>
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
				  		<td class="mdl-data-table__cell--non-numeric" colspan="4">{{ rsFctDocumento['doc_total_letra'] }}</td>
				  	</tr>
				  	<tr>
				  		<td class="mdl-data-table__cell--non-numeric" colspan="3" rowspan="{{ cntRowsTotales }}" style="vertical-align: top;">
				  		{% if rsFctDocumento['doc_observacion'] != '' %}
				  			<p>Observación: {{ rsFctDocumento['doc_observacion'] }}</p>
				  		{% else %}
				  			&nbsp;
				  		{% endif %}

				  		{% if rsFctDocumento['doc_total_gratuitas'] > 0 %}
					  		<p>Valor de Venta de Operaciones Gratuitas: {{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_gratuitas'] }}</p>
					  		<p>TRANSFERENCIA GRATUITA DE UN BIEN Y/O SERVICIO PRESTADO GRATUITAMENTE</p>
				  		{% endif %}

				  		{% if rsFctDocumento['doc_detraccion'] == 1 %}
				  			<br />
				  			<p><b>OPERACIÓN SUJETA AL SPOT</b></p>
				  		{% endif %}
				  		</td>
				  		<td>&nbsp;</td>
				  		<td>&nbsp;</td>
				  	</tr>
				  	{% if rsFctDocumento['doc_dscto_total'] != '0.00' %}
				  	<tr>
				  		<td>DSCTO TOTAL {{ rsFctDocumento['doc_dscto_procentaje'] }}%:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_dscto_total'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsFctDocumento['doc_total_exoneradas'] != '0.00' %}
				  	<tr>
				  		<td>EXONERADAS:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_exoneradas'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsFctDocumento['doc_total_inafectas'] != '0.00' %}
				  	<tr>
				  		<td>INAFECTAS:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_inafectas'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsFctDocumento['doc_otros_cargos'] != '0.00'  and rsFctDocumento['doc_otros_cargos'] != '' %}
				  	<tr>
				  		<td>OTROS CARGOS:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_otros_cargos'] }}</td>
				  	</tr>
				  	{% endif %}
				  	<tr>
				  		<td>GRAVADAS:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_gravadas'] }}</td>
				  	</tr>
				  	<tr>
				  		<td>I.G.V. {{ procentajeIGV }}%:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_igv'] }}</td>
				  	</tr>
				  	{% if rsFctDocumento['doc_total_anticipos'] != '0.00'  and rsFctDocumento['doc_total_anticipos'] != '' %}
				  	<tr>
				  		<td>ANTICIPOS:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_anticipos'] }}</td>
				  	</tr>
				  	{% endif %}
				  	<tr>
				  		<td>TOTAL:</td>
				  		<td>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total'] }}</td>
				  	</tr>
				  </tbody>
				</table>
				<div class="">
				{% if rsFctDocumento['doc_detraccion'] == 1 %}
					<p><small>Detracción códigos bienes servicios:</small> {{ rsFctDocumento['cbs_codigo'] }} - {{ rsFctDocumento['cbs_descripcion'] }}</p>
					<p><small>Detracción %:</small> {{ rsFctDocumento['doc_detraccion_procentaje'] }}</p>
					<p><small>Detracción monto:</small> {{ rsFctDocumento['doc_detraccion_monto'] }}</p>
					<p><small>Nro. Cuenta de banco de la nación:</small> {{ rsFctDocumento['doc_detraccion_nro_cuenta'] }}</p>

					{% if rsFctDocumento['doc_cto_id'] == 25 %}
						<p><small>matrícula de la embarcación:</small> {{ rsFctDocumento['doc_detraccion_matricula_embarcacion'] }}</p>
						<p><small>Nombre de la embarcación:</small> {{ rsFctDocumento['doc_detraccion_nombre_embarcacion'] }}</p>
						<p><small>Descripción de la especie:</small> {{ rsFctDocumento['doc_detraccion_descripcion_especie'] }}</p>
						<p><small>Cantidad de la especie:</small> {{ rsFctDocumento['doc_detraccion_cantidad_especie'] }}</p>
						<p><small>Fecha de descarga:</small> {{ rsFctDocumento['doc_detraccion_fecha_descarga_format'] }}</p>
						<p><small>Lugar de descarga:</small> {{ rsFctDocumento['doc_detraccion_lugar_descarga'] }}</p>
					{% endif %}


					{% if rsFctDocumento['doc_cto_id'] == 26 or rsFctDocumento['doc_cto_id'] == 27 %}
						{% if rsFctDocumento['doc_detraccion_punto_origen'] != '' %}
							<p><small>Lugar origen:</small> {{ rsFctDocumento['doc_detraccion_punto_origen'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_punto_destino'] != '' %}
							<p><small>Lugar destino:</small> {{ rsFctDocumento['doc_detraccion_punto_destino'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_detalle_viaje'] != '' %}
							<p><small>Detalle del viaje:</small> {{ rsFctDocumento['doc_detraccion_detalle_viaje'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_valref_servicio_transporte'] != '' %}
							<p><small>Valor referencial servicio transporte:</small> {{ rsFctDocumento['doc_detraccion_valref_servicio_transporte'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_valref_carga_efectiva'] != '' %}
							<p><small>Valor referencial carga efectiva:</small> {{ rsFctDocumento['doc_detraccion_valref_carga_efectiva'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_valref_carga_util_nominal'] != '' %}
							<p><small>Valor referencial carga útil nominal:</small> {{ rsFctDocumento['doc_detraccion_valref_carga_util_nominal'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_configuracion_vehicular'] != '' %}
							<p><small>Configuración vehicular:</small> {{ rsFctDocumento['doc_detraccion_configuracion_vehicular'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_carga_util_tm'] != '' %}
							<p><small>Carga útil vehículo:</small> {{ rsFctDocumento['doc_detraccion_carga_util_tm'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_carga_efectiva_tm'] != '' %}
							<p><small>Carga efectiva vehículo:</small> {{ rsFctDocumento['doc_detraccion_carga_efectiva_tm'] }}</p>
						{% endif %}
						{% if rsFctDocumento['doc_detraccion_valor_referencial_tm'] != '' %}
							<p><small>Valor referencial por TM:</small> {{ rsFctDocumento['doc_detraccion_valor_referencial_tm'] }}</p>
						{% endif %}

					{% endif %}
				{% endif %}

				</div>
    	</div>
    {% endif %}
{% if tipo == 1 %}
    	<div class="mdl-cell mdl-cell--6-col">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="LD_btnVolver"> <i class="material-icons">undo</i>Volver</button>
    		{#<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--colored" id="RD_btnEditarDocumento"> <i class="material-icons">mode_edit</i> Editar</button>#}
    	</div>
{% endif %}


{% if tipo == 2 %}
    	<div class="mdl-cell mdl-cell--6-col">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--colored" id="RD_btnEditarDocumento"> <i class="material-icons">mode_edit</i> Volver a editar</button>
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="LD_btnIrLista"> <i class="material-icons">view_list</i> Ir a la lista</button>
    	</div>
{% endif %}

    </div>
  </div>

</div>
{% if tipo == 1 %}
<script type="text/javascript" charset="utf-8">
	var startPage = function(){
		$('#LD_btnVolver').click(function(e){
			e.preventDefault();
			location.href = '/#facturacion/listado-documento';
		});
		$('#RD_btnEditarDocumento').click(function(e){
			e.preventDefault();
			location.href = '/#facturacion/modificar-documento/' + {{ rsFctDocumento['doc_id'] }};
		});
  }
</script>
{% endif %}
{% if tipo == 2 %}
<script type="text/javascript" charset="utf-8">
	var startPage = function(){
		$('#RD_btnEditarDocumento').click(function(e){
			e.preventDefault();
			location.href = '/#facturacion/modificar-documento/' + {{ rsFctDocumento['doc_id'] }};
		});

		$('#LD_btnIrLista').click(function(e){
			e.preventDefault();
			location.href = '/#facturacion/listado-documento/';
		});
  }
</script>
{% endif %}