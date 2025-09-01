<style>
h1, h2, h3, h4, p{
	margin: 4px 0px;
}
 table{
 	width: 100%;
 	/*font-size: 0.750em;*/
 	/*font-family: 'Courier';*/
 	/*font-family: "Courier New", Courier, monospace;*/
 	/*font-family: "Times New Roman", Georgia, Serif;*/
 	font-family: verdana, arial, sans-serif;
 	/*font-family: "Lucida Console", Monaco, monospace;*/
 	/*text-transform: uppercase;*/
 	/*letter-spacing: 1.2pt; ojo*0.5pt*/ 
 	border-collapse: collapse;
 	margin-bottom: 10px;
 	/*font-weight: 400;*/
 }
 table > thead > tr > th{
 	border: 1px solid #000;
 	padding: 5px 2px;
 }
 table > tbody > tr > td{
 	padding: 5px;
 }
 table > tfoot > tr > td{
 	border-top: 1px solid #000;
 	padding: 5px;
 } 
 .pCnt{
 	line-height:0.8;
 }
 .th_header{
 	padding: 10px 5px;
 	border-top: 1px solid #000;
 	border-bottom: 1px solid #000;
 	text-align: center;
 }
 .tdAreaColaborador{
 	padding: 10px 5px;
 	border-bottom: 1px dashed #000;
 }
 .tdCntgPrd{
 	padding: 10px;
 	/*border-bottom: 1px dashed #000;*/
 	border-bottom: none;
 }
 .tdCntg{ 	
 	/*border-bottom: 1px solid #000;*/
 	border: none;
 }
 .tdNum{
 	text-align: right;
 }
 .tdCntr{
 	text-align: center;
 }
 .tdBdL{ 	
 	border-left: 1px solid #000;
 }
 .tdBdR{ 	
 	border-right: 1px solid #000;
 }
 .tdBdT{ 	
 	border-top: 1px solid #000;
 }
 .tdBdB{ 	
 	border-bottom: 1px solid #000;
 }
 .tdBdLR{ 	
 	border-left: 1px solid #000; 
 	border-right: 1px solid #000;
 }
 .tdBdTB{ 	
 	border-top: 1px solid #000; 
 	border-bottom: 1px solid #000;
 }
 .tdBdLRTB{ 	
 	border: 1px solid #000;
 }
 .tdFirma{
 	border-bottom: 1px dashed #000;
 }
 .firma{
 	margin-top: 20px;
 }
 .firma td{
 	text-align: center;
 }
 .firma .firmante{
 	border-top: 1px dashed #000;
 	padding: 10px 20px;
 }
</style>

<html>
<body>

	<table cellspacing="0" cellpadding="4" border="0"  width="100%">
		<tr>
			<td width="70%">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
    			<tr>
    				<td width="20%">
    					<img src="/img/empresas/{{ rsEmpresa['emp_id'] }}.png" height="100" />
    				</td>
	    			<td width="80%" align="center">
	    				<h2>{{ rsEmpresa['emp_razon_social'] }}</h2>
			      	<br />
							<small>{{ rsLocalidadPrincipal['eml_direccion'] }}</small>
							{% if rsLocalidadSucursal != '' %}
								<br />
								<small>Sucursal: {{ rsLocalidadSucursal['eml_direccion'] }}</small>
							{% endif %}
	    			</td>
	    		</tr>
	    	</table>				
			</td>
			<td width="30%">
				<table cellspacing="0" cellpadding="4" border="1" width="100%">
					<tr>
						<td align="center">
							<h3>R.U.C. {{ rsEmpresa['emp_ruc']}}</h3>
			      	<h3>FACTURA ELECTRÓNICA</h3>
			      	<h3>N° {{rsFctDocumento['doc_dos_serie']}} - {{ rsFctDocumento['doc_codigo'] }}</h3>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	{% if esExportacion %}
		<tr>
			<td colspan="2">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
    			<tr>
    				<td class="tdBdLRTB" rowspan="2" colspan="4">
    					<table cellspacing="0" cellpadding="4" border="0" width="100%">
    						<tr><td><b>Señor(es) <small>(Messrs)</small>:</b> {{ rsFctDocumento['doc_cli_nombre'] }}</td></tr>
	    					<tr><td><b>Dirección <small>(Address)</small>:</b> {{ rsFctDocumento['doc_cli_direccion'] }}</td></tr>
	    				</table>
    				</td>
    				<td class="tdBdLRTB" colspan="2"><b>Fecha <small>(Date)</small>:</b> {{ rsFctDocumento['doc_fecha_emision_format'] }}</td>
    			</tr>
    			<tr>
    				<td class="tdBdLRTB" colspan="2"><b>R.U.C.:</b></td>
    			</tr>
    			<tr>
    				<td class="tdBdLRTB" colspan="2">
    					<b>Guía N° <small>(Guide N°)</small>:</b>
    				{% for itemGuia in rsGuias %}
			    		{% if itemGuia['dog_tipo'] == 1 %}
			    			{{ itemGuia['dog_serie'] }}, 
			    		{% endif %}
			    	{% endfor %}
    				</td>
    				<td class="tdBdLRTB" colspan="2"><b>N° Contenedor <small>(Container N°)</small>:</b> {{ rsFctDocumento['doc_nro_contenedor'] }}</td>
    				<td class="tdBdLRTB" colspan="2"><b>Condiciones de Venta <small>(Sales Condition)</small>:</b> {{ rsFctDocumento['doc_condicion_venta'] }}</td>
    			</tr>
    			<tr>
    				<td class="tdBdLRTB tdCntr"><b>Cantidad<br /><small>Quantity</small></b></td>
    				<td class="tdBdLRTB tdCntr"><b>U. Medida<br /><small>Unit</small></b></td>
    				<td class="tdBdLRTB tdCntr" colspan="2"><b>Descripción<br /><small>Description of Goods</small></b></td>
    				<td class="tdBdLRTB tdCntr"><b>Precio Unitario<br /><small>Unit Price</small></b></td>
    				<td class="tdBdLRTB tdCntr"><b>Importe<br /><small>Amount</small></b></td>
    			</tr>
    		 <tbody>
    		{% if rsFctDocumento['detalle'] != '' %}
				  {% for item in rsFctDocumento['detalle'] %}
				  <tr>
				    <td class="tdBdLR tdNum">{{ item['dod_cantidad'] }}</td>
				    <td class="tdBdLR">{{ item['tun_descripcion'] }}</td>
				    <td class="tdBdLR" colspan="2">
				    	{{ item['dod_art_descripcion'] }}
				     	{% if item['dod_adicional'] != '' %}
				     	<br />
				     	<i>{{ item['dod_adicional'] }}</i>
				     	{% endif %}
				    </td>
				    <td class="tdBdLR tdNum" nowrap>{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_valor_unitario'] }}</td>
				    <td class="tdBdLR tdNum" nowrap>{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_total'] }}</td>
				  </tr>
				  {% endfor %}
				{% else %}
				  <tr>
				    <td>---</td>
				    <td>---</td>
				    <td colspan="2">---</td>
				    <td>---</td>
				    <td>---</td>
				  </tr>
				{% endif %}
				{% if cntRowsItems > 0 %}
					{% for i in 1..cntRowsItems %}
						<tr>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR" colspan="2">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
						</tr>
						{% endfor %}
					{% endif %}
				</tbody>
					<tr>
						<td class="tdBdLRTB" colspan="2"><b>Peso Neto <small>(Net Weight)</small>:</b> {{ rsFctDocumento['doc_peso_neto'] }}</td>
						<td class="tdBdLRTB"><b>Peso Bruto <small>(Gross Weight)</small>:</b> {{ rsFctDocumento['doc_peso_bruto'] }}</td>
						<td class="tdBdLRTB" rowspan="2"><b>Empaque <small>(Packing)</small>:</b> {{ rsFctDocumento['doc_empaque'] }}</td>
						<td class="tdBdLRTB">&nbsp;</td>
						<td class="tdBdLRTB">&nbsp;</td>
					</tr>
					<tr>
						<td class="tdBdLRTB" colspan="2"><b>Fecha de Embarque <small>(Shipement Date)</small>:</b> {{ rsFctDocumento['doc_fecha_embarque_format'] }}</td>
						<td class="tdBdLRTB"><b>Vapor <small>(Vessel)</small>:</b> {{ rsFctDocumento['doc_vapor'] }}</td>
						<td class="tdBdLRTB"><b>TOTAL</b></td>
						<td class="tdBdLRTB tdNum" nowrap>{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total'] }}</td>
					</tr>
					<tr>
						<td class="tdBdLRTB" colspan="4">
							<b>Son <small>(Said)</small>:</b> <br/>{{ rsFctDocumento['doc_total_letra'] }}
						</td>
						<td class="tdBdLRTB" colspan="2" rowspan="2">
							&nbsp;
						</td>
					</tr>
					<tr>
						<td class="tdBdLRTB" colspan="4">
						{% if rsFctDocumento['doc_observacion'] != '' %}
				  		<b>Obs.:</b> <br/>{{ rsFctDocumento['doc_observacion'] }}
				  	{% else %}
				  		&nbsp;
				  	{% endif %}
						</td>
					</tr>

    		</table>
			</td>
		</tr>
	{% else %}
		<tr>
			<td width="70%">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
				{% if rsFctDocumento['doc_cli_id'] == 0 %}
					<tr><td><strong>Sr.(es):</strong> {{ rsFctDocumento['doc_cli_nombre']}}</td></tr>
			  	<tr><td><strong>Dirección:</strong> {{ rsFctDocumento['doc_cli_direccion'] }}</td></tr>
			  	<tr><td><strong>RUC:</strong> {{ rsFctDocumento['doc_cli_nro_documento'] }}</td></tr>
				{% else %}
					<tr><td><strong>Sr.(es):</strong> {{ rsFctDocumento['cli_razon_social']}}</td></tr>
			  	<tr><td><strong>Dirección:</strong> {{ rsFctDocumento['cli_direccion'] }}</td></tr>
			  	<tr><td><strong>RUC:</strong> {{ rsFctDocumento['cli_tdi_numero'] }}</td></tr>
				{% endif %}
				</table>
			</td>
			<td width="30%">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
					<tr><td><strong>Fecha Emisión:</strong> {{ rsFctDocumento['doc_fecha_emision_format'] }}</td></tr>
				{% for itemGuia in rsGuias %}
				  {% if itemGuia['dog_tipo'] == 1 %}
				  <tr><td><strong>Guía Remisión N°:</strong> {{ itemGuia['dog_serie'] }}</td></tr>
				  {% endif %}
				  {% if itemGuia['dog_tipo'] == 2 %}
				  <tr><td><strong>Guía Transportista N°:</strong> {{ itemGuia['dog_serie'] }}</td></tr>
				  {% endif %}
				  {% if itemGuia['dog_tipo'] == 3 %}
				  <tr><td><strong>Otros documentos N°:</strong> {{ itemGuia['dog_serie'] }}</td></tr>
				  {% endif %}
				{% endfor %}
				  <tr><td><strong>Orden N°:</strong> {{ rsFctDocumento['doc_orden_compra_nro'] }}</td></tr>
				  <tr><td><strong>Tipo moneda:</strong> {{ rsFctDocumento['tim_terminacion'] }}</td></tr>
				  {% if rsFctDocumento['doc_condicion_venta'] != '' %}
				  <tr><td><strong>Condición de venta:</strong> {{ rsFctDocumento['doc_condicion_venta'] }}</td></tr>
				  {% endif %}
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
				  <thead>
				    <tr>
				      <th class="tdBdLRTB" width="13%"><strong>CANTIDAD</strong></th>
				      <th class="tdBdLRTB" width="13%"><strong>U.MEDIDA</strong></th>
				      <th class="tdBdLRTB" width="46%"><strong>DESCRIPCIÓN</strong></th>
				      <th class="tdBdLRTB" width="13%"><strong>P.UNITARIO</strong></th>
				      <th class="tdBdLRTB" width="15%"><strong>IMPORTE</strong></th>
				    </tr>
				  </thead>
				  <tbody>
				  {% if rsFctDocumento['detalle'] != '' %}
				    {% for item in rsFctDocumento['detalle'] %}
				    <tr>
				      <td class="tdNum tdBdLR">{{ item['dod_cantidad'] }}</td>
				      <td class="tdCntr tdBdLR">{{ item['tun_descripcion'] }}</td>
				      <td class="tdBdLR">
				      	{{ item['dod_art_descripcion'] }}
				      	{% if item['dod_adicional'] != '' %}
				      	<br />
				      	<i>{{ item['dod_adicional'] }}</i>
				      	{% endif %}
				    	</td>
				      <td class="tdNum tdBdLR">{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_valor_unitario'] }}</td>
				      <td class="tdNum tdBdLR">{{ rsFctDocumento['tim_simbolo'] }} {{ item['dod_total'] }}</td>
				    </tr>
				    {% endfor %}
				  {% else %}
				    <tr>
				      <td class="tdBdLR">---</td>
				      <td class="tdBdLR">---</td>
				      <td class="tdBdLR">---</td>
				      <td class="tdBdLR">---</td>
				      <td class="tdBdLR">---</td>
				    </tr>
				  {% endif %}

					{% if cntRowsItems > 0 %}
					{% for i in 1..cntRowsItems %}
						<tr>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
							<td class="tdBdLR">&nbsp;</td>
						</tr>
						{% endfor %}
					{% endif %}
				  	<tr>
				  		<td class="tdNum tdBdL tdBdT tdBdB"><strong>SON:</strong></td>
				  		<td class="tdBdR tdBdT tdBdB" colspan="4">{{ rsFctDocumento['doc_total_letra'] }}</td>
				  	</tr>
				  	<tr>
				  		<td class="" colspan="3" rowspan="{{ cntRowsTotales }}" style="vertical-align: top;">
				  		{% if rsFctDocumento['doc_observacion'] != '' %}
				  			<p><strong>Observación:</strong> {{ rsFctDocumento['doc_observacion'] }}</p>
				  		{% else %}
				  			&nbsp;
				  		{% endif %}

				  		{% if rsFctDocumento['doc_total_gratuitas'] > 0 %}
					  		<p>Valor de Venta de Operaciones Gratuitas: {{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_gratuitas'] }}</p>
					  		<p>TRANSFERENCIA GRATUITA DE UN BIEN Y/O SERVICIO PRESTADO GRATUITAMENTE</p>
				  		{% endif %}
				  		
				  		{% if rsFctDocumento['doc_detraccion'] == 1 %}
				  			<br />
				  			<p><strong>OPERACIÓN SUJETA AL SPOT</strong></p>
				  		{% endif %}
				  		</td>
				  		<td>&nbsp;</td>
				  		<td>&nbsp;</td>
				  	</tr>
				  	{% if rsFctDocumento['doc_dscto_total'] != '0.00' %}
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>DSCTO TOTAL {{ rsFctDocumento['doc_dscto_procentaje'] }}%:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_dscto_total'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsFctDocumento['doc_total_exoneradas'] != '0.00' %}
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>EXONERADAS:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_exoneradas'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsFctDocumento['doc_total_inafectas'] != '0.00' %}
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>INAFECTAS:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_inafectas'] }}</td>
				  	</tr>
				  	{% endif %}
				  	{% if rsFctDocumento['doc_otros_cargos'] != '0.00'  and rsFctDocumento['doc_otros_cargos'] != '' %}
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>OTROS CARGOS:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_otros_cargos'] }}</td>
				  	</tr>
				  	{% endif %}
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>GRAVADAS:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total_gravadas'] }}</td>
				  	</tr>
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>I.G.V. {{ procentajeIGV }}%:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_igv'] }}</td>
				  	</tr>
				  	<tr>
				  		<td class="tdNum tdBdLRTB"><strong>TOTAL:</strong></td>
				  		<td class="tdNum tdBdLRTB">{{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total'] }}</td>
				  	</tr>
				  </tbody>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				{% if rsFctDocumento['doc_detraccion_procentaje'] != '' %}
					<p><strong>OPERACIÓN SUJETA AL SPOT</strong></p>
				{% endif %}
				{% if rsFctDocumento['doc_detraccion_nro_cuenta'] != '' %}
					<p><strong>Nro. Cuenta de banco de la nación: {{ rsFctDocumento['doc_detraccion_nro_cuenta'] }}</small></p>
				{% endif %}

				{# {% if rsFctDocumento['doc_detraccion_procentaje'] != '' %}
					<p><small>Detracción %:</small> {{ rsFctDocumento['doc_detraccion_procentaje'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_monto'] != '' %}
					<p><small>Detracción monto:</small> {{ rsFctDocumento['doc_detraccion_monto'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_valor_referencial'] != '' %}
					<p><small>Detracción valor referencial:</small> {{ rsFctDocumento['doc_detraccion_valor_referencial'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_codigo_bien_servicio'] != '' %}
					<p><small>Detracción códigos bienes servicios:</small> {{ rsFctDocumento['cbs_codigo'] }} - {{ rsFctDocumento['cbs_descripcion'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_nro_cuenta'] != '' %}
					<p><small>Nro. Cuenta de banco de la nación:</small> {{ rsFctDocumento['doc_detraccion_nro_cuenta'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_embarcacion'] != '' %}
					<p><small>Nombre y matrícula de la embarcación:</small> {{ rsFctDocumento['doc_detraccion_embarcacion'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_tipo_cantidad_especie'] != '' %}
					<p><small>Descripción del tipo y cantidad de la especie vendida:</small> {{ rsFctDocumento['doc_detraccion_tipo_cantidad_especie'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_lugar_descarga'] != '' %}
					<p><small>Lugar de descarga:</small> {{ rsFctDocumento['doc_detraccion_lugar_descarga'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_fecha_descarga'] != '' %}
					<p><small>Fecha de descarga:</small> {{ rsFctDocumento['doc_detraccion_fecha_descarga_format'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_nro_mtc'] != '' %}
					<p><small>Nro de registro MTC:</small> {{ rsFctDocumento['doc_detraccion_nro_mtc'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_configuracion_vehicular'] != '' %}
					<p><small>Configuración vehicular:</small> {{ rsFctDocumento['doc_detraccion_configuracion_vehicular'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_punto_origen'] != '' %}
					<p><small>Punto de origen:</small> {{ rsFctDocumento['doc_detraccion_punto_origen'] }}</p>
					{% endif %}
					{% if rsFctDocumento['doc_detraccion_punto_destino'] != '' %}
					<p><small>Punto de destino:</small> {{ rsFctDocumento['doc_detraccion_punto_destino'] }}</p>
					{% endif %}  #}
			</td>
		</tr>
	{% endif %}

		<tr>
			<td class="tdCntr" colspan="2">
			{% if imageDataUrlBarCode != '' %}
				<p><img src="{{ imageDataUrlBarCode }}" /></p>
				
			{% endif %}
				<p>Representación impresa de la factura electrónica, esta puede ser consultada en : {{ sunatUrlConsulta }}</p>
				<p>Autorizado mediante resolución de intendencia {{ sunatAutorizacionResolucion }}</p>
			</td>
		</tr>
	</table>

</body>
<html>