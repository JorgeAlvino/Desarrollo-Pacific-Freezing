<style>
    h1,
    h2,
    h3,
    h4,
    p {
        margin: 4px 0px;
    }

    table {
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

    table>thead>tr>th {
        border: 1px solid #000;
        padding: 5px 2px;
    }

    table>tbody>tr>td {
        padding: 5px;
    }

    table>tfoot>tr>td {
        border-top: 1px solid #000;
        padding: 5px;
    }

    .pCnt {
        line-height: 0.8;
    }

    .th_header {
        padding: 10px 5px;
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
        text-align: center;
    }

    .tdAreaColaborador {
        padding: 10px 5px;
        border-bottom: 1px dashed #000;
    }

    .tdCntgPrd {
        padding: 10px;
        /*border-bottom: 1px dashed #000;*/
        border-bottom: none;
    }

    .tdCntg {
        /*border-bottom: 1px solid #000;*/
        border: none;
    }

    .tdNum {
        text-align: right;
    }

    .tdCntr {
        text-align: center;
    }

    .tdBdL {
        border-left: 1px solid #000;
    }

    .tdBdR {
        border-right: 1px solid #000;
    }

    .tdBdT {
        border-top: 1px solid #000;
    }

    .tdBdB {
        border-bottom: 1px solid #000;
    }

    .tdBdLR {
        border-left: 1px solid #000;
        border-right: 1px solid #000;
    }

    .tdBdTB {
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
    }

    .tdBdLRTB {
        border: 1px solid #000;
    }

    .tdFirma {
        border-bottom: 1px dashed #000;
    }

    .firma {
        margin-top: 20px;
    }

    .firma td {
        text-align: center;
    }

    .firma .firmante {
        border-top: 1px dashed #000;
        padding: 10px 20px;
    }
</style>

<html>

<body>
    <table cellspacing="0" cellpadding="4" border="0" width="100%">
        <tr>
            <td width="50%" style="text-align: left;">
                <h2 class="mdl-typography--text-left">Documento N°: {{ rsDcnDocumento['dcu_id'] }}</h2>
            </td>
            <td width="50%" style="text-align: right;">
                <!--<h2 class="mdl-typography--text-left">Fondo N°: {{ rsFondo['fon_codigo'] }}</h2>-->
                <h2 class="mdl-typography--text-left">{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span></h2>
                
            </td>
        </tr>
    </table>
    <hr>

    <table cellspacing="0" cellpadding="4" border="0" width="100%">
        <tr>
            <td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <tr>
                        <td><strong>EMPRESA RUC:</strong> {{ rsEmpresa['emp_ruc'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>EMPRESA NOMBRE:</strong> {{ rsEmpresa['emp_nombre'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>EMPRESA DIRECCION:</strong> {{ rsEmpresa['emp_direccion'] }} </td>
                    </tr>
                    <tr>
                    	<td><strong>EMPRESA AREA:</strong> {{ rsEmpresaArea['ema_area'] }} </td>
                    </tr>
                    <tr>
                    	<td><strong>EMPRESA LOCALIDAD:</strong> {{ rsLocalidad['loc_nombre'] }} </td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <tr>
                        <td><strong>FECHA REGISTRO:</strong> {{ rsDcnDocumento['dcu_fecha_recepcion_format'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>HORA REGISTRO:</strong> {{ rsDcnDocumento['dcu_hora_recepcion_format'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>TIPO DE PAGO:</strong> {% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %} </td>
                    </tr>
                    <tr>
                        <td><strong>FORMA DE PAGO:</strong> {% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %} </td>
                    </tr>
                    <tr>
                        <td><strong>IMPORTE TOTAL:</strong> {{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }} </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
        	<td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <tr>
                        <td><strong>APELLIDOS / NOMBRES TRABAJADOR:</strong> {{ PersonaTrabajador['prs_apellido_paterno'] }} {{ PersonaTrabajador['prs_apellido_materno'] }} {{ PersonaTrabajador['prs_nombres'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>DNI:</strong> {{ PersonaTrabajador['prs_doi_numero'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>AREA:</strong> {{ PersonaAreaTrabajador['ema_area'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>CARGO:</strong> {{ PersonaCargoTrabajador['emc_cargo'] }} </td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                	 <tr>
                        <td><strong>PERIODO:</strong> {{ Periodo['prd_periodo'] }} </td>
                    </tr>
                    <tr>
                        <td><strong>SEMANA PROGRAMACION:</strong> 
                        {% if rsDcnDocumento['dcu_estado'] == constant("DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS") %}
                        	<p style="color: red; font-weight: bold;"> NO APLICA </p> 
                        {% else %}
                        	{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %}
                        		{{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }}
                        		
                        		({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) 
                        	{% else %} 
                        		<p style="color: red;">No contiene.</p> 
                        	{% endif %} 
                        {% endif %}</td>
                    </tr>
                    <tr>
                        <td><strong>CODIGO FONDO:</strong> {{ rsFondo['fon_codigo'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>SEMANA SUSTENTO:</strong> {{ rsPeriodoSemanaIsoSustento['pdi_numero'] }} 
                        	({{ rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] }} - {{ rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] }})
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <thead>
                    	<tr>
							<th class="tdBdLRTB" colspan="3" style="text-align: center;">FECHA
								DE GASTO</th>
							<th class="tdBdLRTB" colspan="2" style="text-align: center;">
								DESPLAZAMIENTO</th>
							<th class="tdBdLRTB" colspan="2" style="text-align: center;">MONTO
								GASTADO POR:</th>
						</tr>
                        <tr>
                        	 <th class="tdBdLRTB" nowrap >
                                <center>DIA</center>
                            </th>
                            <th class="tdBdLRTB" nowrap >
                                <center>MES</center>
                            </th>
                            <th class="tdBdLRTB" nowrap >
                                <center>AÑO</center>
                            </th>
                            <th class="tdBdLRTB" nowrap >
                                <center>MOTIVO</center>
                            </th>
                            <th class="tdBdLRTB" nowrap >
                                <center>DESTINO</center>
                            </th>
                            <th class="tdBdLRTB" nowrap >
                                <center>VIAJE</center>
                            </th>
                            <th class="tdBdLRTB" nowrap >
                                <center>DIA</center>
                            </th>
                        </tr>
                        
                    </thead>
                    <tbody>
                    	{% for itemDocumentoDetalle in listaDocumentoDetalle %}
						<tr>
							<td class="tdBdLR" nowrap>
								{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_dia'] }}</td>
							<td class="tdBdLR" nowrap>
								{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_mes'] }}</td>
							<td class="tdBdLR" nowrap>
								{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_año'] }}</td>
							<td class="tdBdLR" nowrap>
								{{ itemDocumentoDetalle['ddd_movilidad_motivo_desplazamiento'] }}</td>
							<td class="tdBdLR" nowrap>
								{{ itemDocumentoDetalle['ddd_movilidad_destino'] }}</td>
							<td class="tdBdLR" nowrap>{{ rsTipoMoneda['tim_simbolo'] }}
								{{ itemDocumentoDetalle['ddd_movilidad_importe_gastado'] }}</td>
							<td class="tdBdLR" nowrap>
								{{ itemDocumentoDetalle['ddd_movilidad_importe_gastado_dia'] }}</td>
						</tr>
						{% endfor %}
						<tr>
                            <th class="tdNum tdBdLRTB" style="text-align: right" nowrap colspan="5">TOTAL:</th>
                            <td class="tdNum tdBdLRTB" nowrap>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }} 
                            </td>
                            <td class="tdNum tdBdLRTB" nowrap></td>
                        </tr>
                       
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <br>
    <br>
    <br>
    <p style="text-align: center;"><b>______________________________</b></p>
    <p style="text-align: center;"><b>{{ PersonaTrabajador['prs_apellido_paterno'] }} {{ PersonaTrabajador['prs_apellido_materno'] }} {{ PersonaTrabajador['prs_nombres'] }}</b></p>
</body>
<html>