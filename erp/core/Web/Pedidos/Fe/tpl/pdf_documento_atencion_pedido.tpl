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
  /* ... the rest of the rules ... */
}*/

 table{
 	width: 100%;
 	font-size: 0.750em;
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
 	border-bottom: 1px dashed #000;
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
<table>
	<tr>
		<td width="50%" align="left" valign="top">
			<p class="pCnt">Pedido N°: <strong>{{rsPedidoAtencion['ped_codigo']}}</strong></p>
			<p class="pCnt">{{rsEmpresaOrigen['emp_nombre']}}</p>
			<p class="pCnt">Realizado el: {{rsPedidoAtencion['ped_fecha_registro_format']}} {{rsPedidoAtencion['ped_hora_registro_format']}}</p>
		{% if contieneFiscalizado %}
			{% if rsPersonaApoderado %}
			<p class="pCnt">Solicitado por: <strong>{{rsPersonaApoderado['prs_nombres']}} {{rsPersonaApoderado['prs_apellido_paterno']}} {{rsPersonaApoderado['prs_apellido_materno']}}</strong></p>
			{% else %}
			<p class="pCnt">Solicitado por: <strong>{{rsUsuarioPersona['prs_nombres']}} {{rsUsuarioPersona['prs_apellido_paterno']}} {{rsUsuarioPersona['prs_apellido_materno']}}</strong></p>
			{% endif %}
		{% else %}
			{% if rsPedidoAtencion['ped_equipo_emergencia'] == 1 %}
			<p class="pCnt">Solicitado por: <strong>{{rsPersonaEncargado['prs_nombres']}} {{rsPersonaEncargado['prs_apellido_paterno']}} {{rsPersonaEncargado['prs_apellido_materno']}}</strong></p>
			{% else %}
			<p class="pCnt">Solicitado por: <strong>{{rsUsuarioPersona['prs_nombres']}} {{rsUsuarioPersona['prs_apellido_paterno']}} {{rsUsuarioPersona['prs_apellido_materno']}}</strong></p>
			{% endif %}
		{% endif %}
		</td>
		<td width="50%" align="right" valign="top">
			<p class="pCnt">Orden de atención N°: <strong>{{rsPedidoAtencion['pea_codigo']}}</strong></p>
			<p class="pCnt">Realizado el: {{rsPedidoAtencion['fecha_creacion_format']}} {{rsPedidoAtencion['hora_creacion_format']}}</p>
			<p class="pCnt">Operador:  {{rsUsuarioOperador['prs_codigo']}} {# {{rsUsuarioOperador['prs_nombres']}} {{rsUsuarioOperador['prs_apellido_paterno']}} {{rsUsuarioOperador['prs_apellido_materno']}} #}</p>
		</td>
	</tr>
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
</table>
<table border="0" width="100%">
	<thead>
		<tr>
			<th class="th_header" rowspan="2" width="44%">Código - Producto</th>
			<th class="th_header" rowspan="2" width="10%">U.Med.</th>
			<th class="th_header" colspan="2" width="24%">Cantidades</th>
			<th class="th_header" rowspan="2" width="22%">C. Costos</th>
		</tr>
		<tr>
			<th class="th_header" width="12%">Solicitado</th>
			<th class="th_header" width="12%">Atendido</th>
		</tr>
	</thead>	
	<tbody>
	{%for itemDetalleAgrupado in rsPedidoDetalleAgrupado%}
		<tr>
			<td class="tdAreaColaborador" colspan="5"><strong>{{ itemDetalleAgrupado['colaborador'] }}</strong></td>
		</tr>
		{% for itemDetalle in itemDetalleAgrupado['pedidos'] %}
			{#<tr>
				<td class="tdCntgPrd" colspan="5">{{ itemDetalle['art_codigo'] }} {{ itemDetalle['art_nombre_format'] }}</td>				
			</tr>#}
			<tr>
				<td class="tdCntg" width="44%">{{ itemDetalle['art_codigo'] }} {{ itemDetalle['art_nombre_format'] }} {% if itemDetalle['art_nombre_antiguo_format'] != '' %} - <i>{{ itemDetalle['art_nombre_antiguo_format'] }}</i>{% endif %}</td>
				<td class="tdCntg tdCntr" width="10%">{{ itemDetalle['art_unidad_codigo'] }}</td>
				<td class="tdCntg tdNum" width="12%">{{ itemDetalle['pdd_cantidad'] }}</td>
				<td class="tdCntg tdNum" width="12%">{{ itemDetalle['pad_pdd_atendido'] }}</td>
				<td class="tdCntg" width="22%"> {{ itemDetalle['centro_costos']['codigo'] }} {{ itemDetalle['centro_costos']['descripcion'] }}</td>
			</tr>
		{%endfor%}
	{%endfor%}
	</tbody>
	<tfoot>
		<tr>
		{% if rsPedidoAtencion['ped_motivo'] != '' %}
			<td colspan="7">Referencia: {{rsPedidoAtencion['ped_motivo']}}</td>
		{% endif %}
		{% if rsPedidoAtencion['ped_comentario'] != '' %}
			<td colspan="7">Comentario: {{rsPedidoAtencion['ped_comentario']}}</td>
		{% endif %}
		</tr>
	</tfoot>
</table>

<table class="firma">	
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="33%">&nbsp;</td>
		<td width="33%">&nbsp;</td>
		<td width="33%">
	{% if contieneFiscalizado %}
			<span class="firmante">Recibí conforme</span><br />
	{% else %}
			<span class="firmante">Recibí conforme</span><br />
		{% if rsPedidoAtencion['ped_equipo_emergencia'] == 1 %}
			{{rsPersonaEncargado['prs_nombres']}} {{rsPersonaEncargado['prs_apellido_paterno']}} {{rsPersonaEncargado['prs_apellido_materno']}}<br />
			{{rsPersonaEncargado['prs_doi_numero']}}
		{% else %}
			{{rsUsuarioPersona['prs_nombres']}} {{rsUsuarioPersona['prs_apellido_paterno']}} {{rsUsuarioPersona['prs_apellido_materno']}}<br />
			{{rsUsuarioPersona['prs_doi_numero']}}
		{% endif %}
	{% endif %}
		</td>
	</tr>
</table>
</body>
<html>