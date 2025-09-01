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
 	letter-spacing: 1.2pt; /*ojo*0.5pt*/ 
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
 	/*border-bottom: 1px dashed #000;*/
 }
 .tdCntgPrd{
 	padding: 10px;
 	/*border-bottom: 1px dashed #000;*/
 	border-bottom: none;
 }
 .tdCntg{
 	padding: 10px;
 	/*border-bottom: 1px solid #000;*/
 	border-bottom: none;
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
<table cellspacing="0" cellpadding="1" border="1"  width="100%"> 
	<tr>		
		<td align="center" colspan="4"><strong>REGISTRO DE ENTREGA DE UNIFORMES Y EQUIPOS DE PROTECCION PERSONAL Y DE EMERGENCIA</strong></td>
	</tr>
	<tr>
		<td align="center" width="30%">RAZÓN SOCIAL:</td>
		<td align="center" width="12%">RUC:</td>
		<td align="center" width="43%">DOMICILIO:</td>
		<td align="center" rowspan="5" width="15%">
			<img src="{{ constant(BASE_WEB_ROOT) }}/img/logo_cp.png">
			<br />
			<strong>PEDIDO N°: {{ rsPedido['ped_codigo'] }}</strong>
		</td>
	</tr>
	<tr>
		<td align="center" valign="middle"><strong>{{rsEmpresaOrigen['emp_nombre']}}</strong></td>
		<td align="center" valign="middle"><strong>{{rsEmpresaOrigen['emp_ruc']}}</strong></td>
		<td valign="middle"><strong>{{rsEmpresaOrigen['emp_direccion']}}</strong></td>
	</tr>
	<tr>
		<td colspan="3" align="center">ACTIVIDAD</td>
	</tr>
	<tr>
		<td colspan="3" align="">ELABORACIÓN Y CONSERVACIÓN DE PESCADO, CRUSTACEOS Y MARISCOS</td>
	</tr>
	<tr>
		<td colspan="2" align="" width="50%"><strong>EQUIPOS DE PROTECCION PERSONAL</strong> ...... </td>
		<td align="" width="35%"><strong>EQUIPOS DE EMERGENCIA</strong> ...... </td>
	</tr>
	<tr>
		<td colspan="2" align="" width="50%"><b>ÁREA: {{rsPersonaEncargado['ema_area']}}</b></td>
		<td colspan="2" align="" width="50%"><strong>SUPERVISOR: {{ rsPersonaEncargado['prs_nombres'] }} {{ rsPersonaEncargado['prs_apellido_paterno'] }} {{ rsPersonaEncargado['prs_apellido_materno'] }}</strong></td>
	</tr>
</table>

<table border="0" width="100%" cellpadding="4" cellspacing="0">
	<tr><td>&nbsp;</td></tr>
</table>

<table border="0" width="100%" cellpadding="4" cellspacing="0">
	<thead>
		<tr>
			<th class="th_header" width="56%">Código - Producto</th>
			<th class="th_header" width="14%">Cantidades</th>
			<th class="th_header" width="15%">Fecha entrega</th>
			<th class="th_header" width="15%">Firma</th>
		</tr>
	</thead>	
	<tbody>
	{% for itemDetalleAgrupado in rsPedidoDetalleAgrupado %}
		<tr>
			<td class="tdAreaColaborador" colspan="4"><strong>{{ itemDetalleAgrupado['colaborador'] }} - {{ itemDetalleAgrupado['nro_dni'] }}</strong></td>
		</tr>
		{% for itemDetalle in itemDetalleAgrupado['pedidos'] %}			
			<tr>
				<td class="tdCntg" width="56%">{{ itemDetalle['articulo_codigo'] }} - {{ itemDetalle['articulo_nombre'] }}</td>
				<td class="tdCntg tdNum" width="14%">{{ itemDetalle['det_cantidad'] }}</td>
				<td class="tdCntg tdCntr" width="15%">{{ fechaEntrega }}</td>
				<td class="tdCntg tdFirma" width="15%">&nbsp;</td>
			</tr>
		{%endfor%}
	{%endfor%}
	</tbody>
</table>

<table class="firma">	
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="30%">&nbsp;</td>
		<td width="40%">
			..................................................<br />
			<span class="firmante">Responsable del registro</span><br />
			{{ rsPersonaEncargado['prs_nombres'] }} {{ rsPersonaEncargado['prs_apellido_paterno'] }} {{ rsPersonaEncargado['prs_apellido_materno'] }}<br />
			{{ rsPersonaEncargado['prs_doi_numero'] }}			
		</td>
		<td width="30%">&nbsp;</td>
	</tr>
</table>
</body>
<html>