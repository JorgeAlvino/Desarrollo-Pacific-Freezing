<style>
/*@page {
  size: A4;
  margin: 0;
}
@media print {
  html, body {
    width: 210mm;
    height: 297mm;
  }
  
}*/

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
 	border-bottom: 1px solid #000;
 	border-top: 1px solid #000;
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
<table cellspacing="0" cellpadding="1" border="0"  width="100%">
	<tr>
		<td width="75%">
			<strong>{{ rsEmpresa['emp_nombre'] }}</strong>
			<br />
			{{ rsLocalidadPrincipal['eml_direccion'] }}
			{% if rsLocalidadSucursal != '' %}
				<br />
				Sucursal: {{ rsLocalidadSucursal['eml_direccion'] }}
			{% endif %}
		</td>
		<td width="25%">
			<table cellspacing="0" cellpadding="1" border="1" width="100%">
				<tr>
					<td align="center">
						R.U.C. {{ rsEmpresa['emp_ruc'] }}
						<br />
						COMPROBANTE DE RETENCIÓN
						<br />
						N° {{ rsRetencion['cre_serie_codigo'] }}
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			SEÑOR (ES): {{ rsRetencion['cre_cli_nombre'] }}
		</td>
	</tr>
	<tr>
		<td colspan="2">
			RUC: {{ rsRetencion['cre_cli_nro_documento'] }}
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table cellspacing="0" cellpadding="1" border="0"  width="100%">
				<tr>
					<td width="18%">FECHA DE EMISIÓN:</td>
					<td width="20%">
						<table cellspacing="0" cellpadding="1" border="1" width="100%">
							<tr>
								<td align="center">Día<br />{{ rsRetencion['cre_fecha_emision_format']['d'] }}</td>
								<td align="center">Mes<br />{{ rsRetencion['cre_fecha_emision_format']['m'] }}</td>
								<td align="center">Año<br />{{ rsRetencion['cre_fecha_emision_format']['y'] }}</td>
							</tr>
						</table>
					</td>
					<td width="12%">&nbsp;</td>					
					<td width="25%">MONEDA: {{ rsTipoMoneda['tim_codigo'] }}</td>					
					<td width="25%">TIPO DE CAMBIO: {{ rsRetencion['cre_monto_cambio'] }}</td>					
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table cellspacing="0" cellpadding="1" border="1"  width="100%">
				<thead>
					<tr>
						<th align="center" colspan="4">COMPROBANTE DE PAGO QUE DAN ORIGEN A LA RETENCIÓN</th>
						<th align="center" rowspan="2">MONTO DEL PAGO</th>
						<th align="center" rowspan="2">IMPORTE RETENIDO</th>
					</tr>
					<tr>
						<th align="center">TIPO</th>
						<th align="center">SERIE</th>
						<th align="center">NÚMERO CORRELATIVO</th>
						<th align="center">FECHA EMISIÓN</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="6">
							<table cellspacing="0" cellpadding="2" border="0"  width="100%">
							{% if listadoItems != '' %}
								{% for item in listadoItems %}
								<tr>
									<td class="tdCntg" border="0">{{ item['crd_tdd_codigo'] }}</td>
									<td class="tdCntg">{{ item['crd_serie'] }}</td>
									<td class="tdCntg" align="center">{{ item['crd_codigo'] }}</td>
									<td class="tdCntg" align="center">{{ item['crd_fecha_emision_format'] }}</td>
									<td class="tdCntg" align="right">{{ item['crd_importe_bruto_soles'] }}</td>
									<td class="tdCntg" align="right">{{ item['crd_importe_soles'] }}</td>
								</tr>
								{% endfor %}
							{% endif %}
							{% if totalRestantes > 0 %}
							{% for i in 1..totalRestantes %}
								<tr>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
								</tr>
							{% endfor %}
							{% endif %}
							</table>
						</td>
					</tr>					
					<tr>
						<td colspan="5">SON: {{ rsRetencion['cre_importe_total_retenido_letras'] }}</td>
						<td align="right">{{ rsRetencion['cre_importe_total_retenido'] }}</td>
					</tr>
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			{% if rsLocalidadSucursal != '' %}				
				{{ rsLocalidadSucursal['eml_fct_autorizacion'] }}
			{% else %}
				{{ rsLocalidadPrincipal['eml_fct_autorizacion'] }}
			{% endif %}
		</td>
		<td align="right"><strong>Proveedor</strong></td>
	</tr>
</table>

{% if totalRegistros > 10 %}
<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
{% else %}
<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
{% endif %}

<table cellspacing="0" cellpadding="1" border="0"  width="100%">
	<tr>
		<td width="75%">
			<strong>{{ rsEmpresa['emp_nombre'] }}</strong>
			<br />
			{{ rsLocalidadPrincipal['eml_direccion'] }}
			{% if rsLocalidadSucursal != '' %}
				<br />
				Sucursal: {{ rsLocalidadSucursal['eml_direccion'] }}
			{% endif %}
		</td>
		<td width="25%">
			<table cellspacing="0" cellpadding="1" border="1" width="100%">
				<tr>
					<td align="center">
						R.U.C. {{ rsEmpresa['emp_ruc'] }}
						<br />
						COMPROBANTE DE RETENCIÓN
						<br />
						N° {{ rsRetencion['cre_serie_codigo'] }}
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			SEÑOR (ES): {{ rsRetencion['cre_cli_nombre'] }}
		</td>
	</tr>
	<tr>
		<td colspan="2">
			RUC: {{ rsRetencion['cre_cli_nro_documento'] }}
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table cellspacing="0" cellpadding="1" border="0"  width="100%">
				<tr>
					<td width="18%">FECHA DE EMISIÓN:</td>
					<td width="20%">
						<table cellspacing="0" cellpadding="1" border="1" width="100%">
							<tr>
								<td align="center">Día<br />{{ rsRetencion['cre_fecha_emision_format']['d'] }}</td>
								<td align="center">Mes<br />{{ rsRetencion['cre_fecha_emision_format']['m'] }}</td>
								<td align="center">Año<br />{{ rsRetencion['cre_fecha_emision_format']['y'] }}</td>
							</tr>
						</table>
					</td>
					<td width="12%">&nbsp;</td>					
					<td width="25%">MONEDA: {{ rsTipoMoneda['tim_codigo'] }}</td>					
					<td width="25%">TIPO DE CAMBIO: {{ rsRetencion['cre_monto_cambio'] }}</td>					
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table cellspacing="0" cellpadding="1" border="1"  width="100%">
				<thead>
					<tr>
						<th align="center" colspan="4">COMPROBANTE DE PAGO QUE DAN ORIGEN A LA RETENCIÓN</th>
						<th align="center" rowspan="2">MONTO DEL PAGO</th>
						<th align="center" rowspan="2">IMPORTE RETENIDO</th>
					</tr>
					<tr>
						<th align="center">TIPO</th>
						<th align="center">SERIE</th>
						<th align="center">NÚMERO CORRELATIVO</th>
						<th align="center">FECHA EMISIÓN</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="6">
							<table cellspacing="0" cellpadding="2" border="0"  width="100%">
							{% if listadoItems != '' %}
								{% for item in listadoItems %}
								<tr>
									<td class="tdCntg" border="0">{{ item['crd_tdd_codigo'] }}</td>
									<td class="tdCntg">{{ item['crd_serie'] }}</td>
									<td class="tdCntg" align="center">{{ item['crd_codigo'] }}</td>
									<td class="tdCntg" align="center">{{ item['crd_fecha_emision_format'] }}</td>
									<td class="tdCntg" align="right">{{ item['crd_importe_bruto_soles'] }}</td>
									<td class="tdCntg" align="right">{{ item['crd_importe_soles'] }}</td>
								</tr>
								{% endfor %}
							{% endif %}
							{% if totalRestantes > 0 %}
							{% for i in 1..totalRestantes %}
								<tr>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
								</tr>
							{% endfor %}
							{% endif %}
							</table>
						</td>
					</tr>					
					<tr>
						<td colspan="5">SON: {{ rsRetencion['cre_importe_total_retenido_letras'] }}</td>
						<td align="right">{{ rsRetencion['cre_importe_total_retenido'] }}</td>
					</tr>
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			{% if rsLocalidadSucursal != '' %}				
				{{ rsLocalidadSucursal['eml_fct_autorizacion'] }}
			{% else %}
				{{ rsLocalidadPrincipal['eml_fct_autorizacion'] }}
			{% endif %}
		</td>
		<td align="right"><strong>Sunat</strong></td>
	</tr>
</table>



<table cellspacing="0" cellpadding="1" border="0"  width="100%">
	<tr>
		<td width="75%">
			<strong>{{ rsEmpresa['emp_nombre'] }}</strong>
			<br />
			{{ rsLocalidadPrincipal['eml_direccion'] }}
			{% if rsLocalidadSucursal != '' %}
				<br />
				Sucursal: {{ rsLocalidadSucursal['eml_direccion'] }}
			{% endif %}
		</td>
		<td width="25%">
			<table cellspacing="0" cellpadding="1" border="1" width="100%">
				<tr>
					<td align="center">
						R.U.C. {{ rsEmpresa['emp_ruc'] }}
						<br />
						COMPROBANTE DE RETENCIÓN
						<br />
						N° {{ rsRetencion['cre_serie_codigo'] }}
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			SEÑOR (ES): {{ rsRetencion['cre_cli_nombre'] }}
		</td>
	</tr>
	<tr>
		<td colspan="2">
			RUC: {{ rsRetencion['cre_cli_nro_documento'] }}
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table cellspacing="0" cellpadding="1" border="0"  width="100%">
				<tr>
					<td width="18%">FECHA DE EMISIÓN:</td>
					<td width="20%">
						<table cellspacing="0" cellpadding="1" border="1" width="100%">
							<tr>
								<td align="center">Día<br />{{ rsRetencion['cre_fecha_emision_format']['d'] }}</td>
								<td align="center">Mes<br />{{ rsRetencion['cre_fecha_emision_format']['m'] }}</td>
								<td align="center">Año<br />{{ rsRetencion['cre_fecha_emision_format']['y'] }}</td>
							</tr>
						</table>
					</td>
					<td width="12%">&nbsp;</td>					
					<td width="25%">MONEDA: {{ rsTipoMoneda['tim_codigo'] }}</td>					
					<td width="25%">TIPO DE CAMBIO: {{ rsRetencion['cre_monto_cambio'] }}</td>					
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table cellspacing="0" cellpadding="1" border="1"  width="100%">
				<thead>
					<tr>
						<th align="center" colspan="4">COMPROBANTE DE PAGO QUE DAN ORIGEN A LA RETENCIÓN</th>
						<th align="center" rowspan="2">MONTO DEL PAGO</th>
						<th align="center" rowspan="2">IMPORTE RETENIDO</th>
					</tr>
					<tr>
						<th align="center">TIPO</th>
						<th align="center">SERIE</th>
						<th align="center">NÚMERO CORRELATIVO</th>
						<th align="center">FECHA EMISIÓN</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="6">
							<table cellspacing="0" cellpadding="2" border="0"  width="100%">
							{% if listadoItems != '' %}
								{% for item in listadoItems %}
								<tr>
									<td class="tdCntg" border="0">{{ item['crd_tdd_codigo'] }}</td>
									<td class="tdCntg">{{ item['crd_serie'] }}</td>
									<td class="tdCntg" align="center">{{ item['crd_codigo'] }}</td>
									<td class="tdCntg" align="center">{{ item['crd_fecha_emision_format'] }}</td>
									<td class="tdCntg" align="right">{{ item['crd_importe_bruto_soles'] }}</td>
									<td class="tdCntg" align="right">{{ item['crd_importe_soles'] }}</td>
								</tr>
								{% endfor %}
							{% endif %}
							{% if totalRestantes > 0 %}
							{% for i in 1..totalRestantes %}
								<tr>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
									<td class="tdCntg">&nbsp;</td>
								</tr>
							{% endfor %}
							{% endif %}
							</table>
						</td>
					</tr>					
					<tr>
						<td colspan="5">SON: {{ rsRetencion['cre_importe_total_retenido_letras'] }}</td>
						<td align="right">{{ rsRetencion['cre_importe_total_retenido'] }}</td>
					</tr>
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			{% if rsLocalidadSucursal != '' %}				
				{{ rsLocalidadSucursal['eml_fct_autorizacion'] }}
			{% else %}
				{{ rsLocalidadPrincipal['eml_fct_autorizacion'] }}
			{% endif %}
		</td>
		<td align="right"><strong>Emisor - Agente de Retención</strong></td>
	</tr>
</table>
</body>
<html>