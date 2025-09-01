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
 .mt0{
 	margin-top: 0px;
 }
 .pt0{
 	padding-top: 0px;
 }
 .vt0{
 	vertical-align: top;
 }
</style>
<html>
<body>

	<table cellspacing="0" cellpadding="4" border="0"  width="100%">
		<tr>
			<td width="20%" valign="bottom">
    		<img src="/img/empresas/{{ rsEmpresaOrigen['emp_id'] }}.png" height="100" />
    	</td>
	  	<td width="50%" align="center" class="vt0">
	  		<h2 class="pt0">{{ rsEmpresaOrigen['emp_razon_social'] }}</h2>
				<p>{{ rsEmpresaAreaOrigen['ema_area'] }}</p>
				{% if rsServicio['ser_pds_id'] > 0 %}
			    <!--<p><small><strong>Semana de solicitud del servicio</strong></small></p>-->
			    <p>Semana N°: {{ rsPeriodoSemana['pds_numero'] }} (De {{ rsPeriodoSemana['pds_fecha_inicio_format'] }} al {{ rsPeriodoSemana['pds_fecha_fin_format'] }})</p>
			  {% endif %}
	    </td>
	   	<td width="30%"  class="vt0">
			  <h3 class="pt0">SOLICITUD DE SERVICIO</h3>
			  <h3>N° {{ rsServicio['ser_codigo'] }} </h3>
			  <p><small><strong>Realizado el:</strong></small> {{ rsServicio['ser_fecha_registro_format'] }} a las {{ rsServicio['ser_hora_registro_format'] }}</p>
			</td>
		</tr>
		<tr>
			<td colspan="3" width="100%">
				<hr />
			</td>
		</tr>
		<tr>
			<td colspan="3" width="100%">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
					<tr>
						<td>
							<p><strong>Hecho por:</strong></p>
							<p>{{ rsUsuarioPersona['prs_nombres'] }} {{ rsUsuarioPersona['prs_apellido_paterno'] }} {{ rsUsuarioPersona['prs_apellido_materno'] }}</p>
              <p><small>{{rsUsuarioPersona['ema_area']}} - {{rsUsuarioPersona['emc_cargo']}}</small></p>
						</td>
				{%if listaPersonaAcciones is not empty %}		        
		      {%for personaAccion in listaPersonaAcciones %}
		      	<td>
							<p><strong>{{ personaAccion['sea_tipo_format'] }} por:</strong></p>
							<p>{{ personaAccion['prs_nombres'] }} {{ personaAccion['prs_apellido_paterno'] }} {{ personaAccion['prs_apellido_materno'] }}</p>
              <p><small>El {{personaAccion['sea_fecha_registro_format']}} {{personaAccion['sea_hora_registro_format']}}</small></p>
						</td>
		      {%endfor%}
		    {%endif%}
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3" width="100%">
				<hr />
			</td>
		</tr>
		<tr>
			<td colspan="3" width="100%">
				<small><strong>Comentario:</strong></small>
        <p>{{ rsServicio['ser_comentario']|nl2br }}</p>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table cellspacing="0" cellpadding="4" border="0" width="100%">
				  <thead>
				    <tr>
				      <th class="tdBdLRTB" width="40%"><strong>SERVICIO</strong></th>
				      <th class="tdBdLRTB" width="20%"><strong>COD. C. COSTO</strong></th>
				      <th class="tdBdLRTB" width="20%"><strong>C. COSTO</strong></th>
				      <th class="tdBdLRTB" width="10%"><strong>MONEDA</strong></th>
				      <th class="tdBdLRTB" width="10%"><strong>IMPORTE</strong></th>
				    </tr>
				  </thead>
				  <tbody>
				  {% if rsServicioDetalle != '' %}
				    {% for itemServicio in rsServicioDetalle %} 
				    <tr>
				      <td class="tdBdLR">
				      	{{ itemServicio['sed_itm_nombre'] }}
                {% if itemServicio['sed_comentario'] != '' %}
                  <br />
                  <small><i>{{ itemServicio['sed_comentario'] }}</i></small>
                {% endif %}
				      </td>
				      <td class="tdCntr tdBdLR">{{ itemServicio['ecc_codigo'] }}</td>
				      <td class="tdBdLR">{{ itemServicio['ecc_descripcion'] }}</td>
				      <td class="tdNum tdBdLR">{{ itemServicio['tim_descripcion'] }}</td>
				      <td class="tdNum tdBdLR">{{ itemServicio['sed_itm_precio'] }}</td>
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

						<tr>
							<td class="tdBdLR tdBdB">&nbsp;</td>
							<td class="tdBdLR tdBdB">&nbsp;</td>
							<td class="tdBdLR tdBdB">&nbsp;</td>
							<td class="tdBdLR tdBdB">&nbsp;</td>
							<td class="tdBdLR tdBdB">&nbsp;</td>
						</tr>
				  	
				  </tbody>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3" width="100%">
				<hr />
			</td>
		</tr>
	</table>
</body>
<html>