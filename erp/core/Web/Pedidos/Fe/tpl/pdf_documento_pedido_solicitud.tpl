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
			<p class="pCnt">Pedido N°: <strong>{{rsPedidoSolicitud['ped_codigo']}}</strong></p>
			<p class="pCnt">{{rsEmpresaOrigen['emp_nombre']}}</p>
			<p class="pCnt">Realizado el: {{rsPedidoSolicitud['ped_fecha_registro_format']}} {{rsPedidoSolicitud['ped_hora_registro_format']}}</p>			
			<p class="pCnt">Solicitado por: <strong>{{rsUsuarioPersona['prs_nombres']}} {{rsUsuarioPersona['prs_apellido_paterno']}} {{rsUsuarioPersona['prs_apellido_materno']}}</strong></p>
		{%for personaSub in rsPersonasSup %}
			<p class="pCnt">Aprobado por: <strong>{{ personaSub['prs_nombres'] }} {{ personaSub['prs_apellido_paterno'] }} {{ personaSub['prs_apellido_materno'] }}</strong></p>
          {#<div class"mdl-list">
            <div class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">
                <i class="material-icons mdl-list__item-avatar">person</i>
                <span>{{ personaSub['prs_nombres'] }} {{ personaSub['prs_apellido_paterno'] }} {{ personaSub['prs_apellido_materno'] }}</span>
                <span class="mdl-list__item-text-body">
                  {{personaSub['ema_area']}} - {{personaSub['emc_cargo']}}
                  <br/>
                  <small><strong>Aprobado el:</strong></small>
                  {{personaSub['aprobacion_fecha_format']}} {{personaSub['aprobacion_hora_format']}}
                </span>
              </span>
            </div>
          </div>  #}
    {%endfor%}
		</td>
		<td width="50%" align="right" valign="top">
			<p class="pCnt">Solicitud de atención N°: <strong>{{rsPedidoSolicitud['pes_codigo']}}</strong></p>
			<p class="pCnt">Realizado el: {{rsPedidoSolicitud['fecha_creacion_format']}} {{rsPedidoSolicitud['hora_creacion_format']}}</p>
			{#<p class="pCnt">Operador:  {{rsUsuarioOperador['prs_codigo']}} </p>#}
		</td>
	</tr>
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
</table>
<table border="0" width="100%">
	<thead>
		<tr>
			<th class="th_header" rowspan="2" width="40%">Código - Producto</th>
			<th class="th_header" rowspan="2" width="10%">U.Med.</th>
			<th class="th_header" rowspan="2" width="20%">C. Costos</th>
			<th class="th_header" colspan="3" width="30%">Cantidades</th>
		</tr>
		<tr>
			<th class="th_header" width="10%">Solicitado</th>
			<th class="th_header" width="10%">Atendido</th>
			<th class="th_header" width="10%">Entregar</th>
		</tr>
	</thead>	
	<tbody>
	{%for itemDetalleAgrupado in rsPedidoDetalleAgrupado%}
		<tr>
			<td class="tdAreaColaborador" colspan="6"><strong>{{ itemDetalleAgrupado['colaborador'] }}</strong></td>
		</tr>
		{% for itemDetalle in itemDetalleAgrupado['pedidos'] %}			
			<tr>
				<td class="tdCntg" width="40%">{{ itemDetalle['art_codigo'] }} {{ itemDetalle['art_nombre_format'] }} {% if itemDetalle['art_nombre_antiguo_format'] != '' %} - <i>{{ itemDetalle['art_nombre_antiguo_format'] }}</i>{% endif %}</td>
				<td class="tdCntg tdCntr" width="10%">{{ itemDetalle['art_unidad_codigo'] }}</td>
				<td class="tdCntg" width="20%"> {{ itemDetalle['centro_costos']['codigo'] }} {{ itemDetalle['centro_costos']['descripcion'] }}</td>
				<td class="tdCntg tdNum" width="10%">{{ itemDetalle['pdd_cantidad'] }}</td>
				<td class="tdCntg tdNum" width="10%">{{ itemDetalle['pdd_cantidad_atendido'] }}</td>
				<td class="tdCntg tdNum" width="10%"><strong>{{ itemDetalle['psd_pdd_atendido'] }}</strong></td>
			</tr>
		{%endfor%}
	{%endfor%}
	</tbody>
	<tfoot>
		<tr>
		{% if rsPedidoSolicitud['ped_motivo'] != '' %}
			<td colspan="7">Referencia: {{rsPedidoSolicitud['ped_motivo']}}</td>
		{% endif %}
		{% if rsPedidoSolicitud['ped_comentario'] != '' %}
			<td colspan="7">Comentario: {{rsPedidoSolicitud['ped_comentario']}}</td>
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
		<td width="33%">
			<span class="firmante">Solicitado Por</span><br />		
			{{rsUsuarioPersona['prs_nombres']}} {{rsUsuarioPersona['prs_apellido_paterno']}} {{rsUsuarioPersona['prs_apellido_materno']}}<br />
			{{rsUsuarioPersona['prs_doi_numero']}}		
		</td>
		<td width="33%">&nbsp;</td>
		<td width="33%">
			<span class="firmante">Recogido Por</span><br />		
			{{rsUsuarioPersonaColector['prs_nombres']}} {{rsUsuarioPersonaColector['prs_apellido_paterno']}} {{rsUsuarioPersonaColector['prs_apellido_materno']}}<br />
			{{rsUsuarioPersonaColector['prs_doi_numero']}}		
		</td>
	</tr>
</table>
</body>
<html>