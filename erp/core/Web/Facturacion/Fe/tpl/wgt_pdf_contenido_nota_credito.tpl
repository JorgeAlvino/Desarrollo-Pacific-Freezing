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
			      	<h3>NOTA DE CRÉDITO ELECTRÓNICA</h3>
			      	<h3>N° {{rsFctDocumento['doc_dos_serie']}} - {{ rsFctDocumento['doc_codigo'] }}</h3>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td width="70%" valign="top">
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
					<tr><td><strong>Fecha emisión:</strong> {{ rsFctDocumento['doc_fecha_emision_format'] }}</td></tr>
				{% for itemGuia in rsGuias %}
				  {% if itemGuia['dog_tipo'] == 1 %}
				  <tr><td><strong>Guía remisión N°:</strong> {{ itemGuia['dog_serie'] }}</td></tr>
				  {% endif %}
				  {% if itemGuia['dog_tipo'] == 2 %}
				  <tr><td><strong>Guía Transportista N°:</strong> {{ itemGuia['dog_serie'] }}</td></tr>
				  {% endif %}
				{% endfor %}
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
					<tr>
						<td><strong>Documento que modifica:</strong><br /> {{ rsFctDocumentoAfectado['doc_serie_codigo'] }}</td>
						<td><strong>Fecha de emisión del documento:</strong><br /> {{ rsFctDocumentoAfectado['doc_fecha_emision_format'] }}</td>
						<td><strong>Motivo del documento:</strong><br /> {{ rsFctTipoNotaCredito['tnc_descripcion'] }}</td>
					</tr>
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
			<td class="tdCntr" colspan="2">
			{% if imageDataUrlBarCode != '' %}
				<p><img src="{{ imageDataUrlBarCode }}" width="200" /></p>
				
			{% endif %}
				<p>Representación impresa de la nota de crédito electrónica, esta puede ser consultada en : {{ sunatUrlConsulta }}</p>
				<p>Autorizado mediante resolución de intendencia {{ sunatAutorizacionResolucion }}</p>
			</td>
		</tr>
	</table>

</body>
</html>