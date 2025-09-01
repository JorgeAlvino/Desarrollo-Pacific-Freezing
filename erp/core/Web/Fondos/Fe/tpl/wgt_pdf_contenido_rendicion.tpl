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
                <h2 class="mdl-typography--text-left">Rendicion N°: {{ rsFondoRendicion['fre_codigo'] }}</h2>
            </td>
            <td width="50%" style="text-align: right;">
                <h2 class="mdl-typography--text-left">Fondo N°: {{ rsFondo['fon_codigo'] }}</h2>
            </td>
        </tr>
    </table>
    <hr>

    <table cellspacing="0" cellpadding="4" border="0" width="100%">
        <tr>
            <td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <tr>
                        <td><strong>EMPRESA:</strong> {{ rsEmpresa['emp_nombre'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>LOCALIDAD:</strong> {{ rsLocalidad['loc_nombre'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>ÁREA:</strong> {{ rsEmpresaArea['ema_area'] }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <tr>
                        <td><strong>USUARIO:</strong> {{ nombrePersonaFormat }}</td>
                    </tr>
                    <tr>
                        <td><strong>SEMANA:</strong> {{ rsPeriodoSemanaIso['pdi_numero'] }}
                            ({{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }} -
                            {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }})</td>
                    </tr>
                    <tr>
                        <td><strong>TIPO MONEDA:</strong> {{ rsFctTipoMoneda['tim_terminacion'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        {% if rsFondoRendicion['fre_nuevo_fondo'] == 1 %}
        <tr>
            <td width="50%">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <tr>
                        <td><strong>TOTAL INGRESOS:</strong> {{rsFctTipoMoneda['tim_simbolo']}} {{totalEntregado}}</td>
                    </tr>
                    <tr>
                        <td><strong>TOTAL EGRESOS:</strong> {{rsFctTipoMoneda['tim_simbolo']}} {{totalSustentos}}</td>
                    </tr>
                    <tr>
                        {% if totalSustentos == totalEntregado %}
                        {% elseif totalSustentos > totalEntregado %}
                        <td><strong>REEMBOLSO:</strong> {{rsFctTipoMoneda['tim_simbolo']}}
                            {{totalSustentos-totalEntregado}}</td>
                        {% elseif totalSustentos < totalEntregado %}
                        <td><strong>DEVOLVER:</strong> {{rsFctTipoMoneda['tim_simbolo']}}
                            {{totalEntregado-totalSustentos}}</td>
                        {% endif %}
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2"></td>
        </tr>

        <tr>
            <td colspan="2">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <thead>
                        <tr>
                            <th class="tdBdLRTB" nowrap colspan="6" style="text-align: center;">
                                CONTANCIA DE ENTREGA DE FONDOS
                            </th>
                        </tr>
                        <tr>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">FECHA</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">USUARIO</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">ARCHIVO</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">CODIGO</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">COMENTARIO</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">MONTO</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for pago in rsFondoRendicionArchivo %}
                        <tr style="text-align: center">
                            <td class="tdBdLR">{{pago['fecha_registro_format']}}</td>
                            <td class="tdBdLR">{{pago['persona_creador']}}</td>
                            <td class="tdBdLR">{{pago['tia_nombre']}}</td>
                            <td class="tdBdLR">{{pago['rar_codigo']}}</td>
                            <td class="tdBdLR" style="text-align: left;">{{pago['rar_observacion']}}</td>
                            <td class="tdBdLR" style="text-align: right;">{{rsFctTipoMoneda['tim_simbolo']}}
                                {{pago['rar_importe_entregado']}}</td>
                        </tr>
                        {% endfor %}
                        <tr>
                            <th class="tdNum tdBdLRTB" style="text-align: right" nowrap colspan="5">TOTAL INGRESOS:</th>
                            <td class="tdNum tdBdLRTB" nowrap>{{rsFctTipoMoneda['tim_simbolo']}} {{totalEntregado}}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2"></td>
        </tr>
        {% endif %}

        <tr>
            <td colspan="2">
                <table cellspacing="0" cellpadding="4" border="0" width="100%">
                    <thead>
                        {% if rsFondoRendicion['fre_nuevo_fondo'] == 1 %}
                        <tr>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">FECHA</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">SUSTENTO</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">NRO. DOC.</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">EMISOR NOMBRE</th>
                            <th class="tdBdLRTB" nowrap style="text-align: center;">PRECIO TOTAL CON IGV</th>
                        </tr>
                        {% else %}
                        <tr>
                            <th class="tdBdLRTB" nowrap rowspan="2">
                                <center>FECHA</center>
                            </th>
                            <th class="tdBdLRTB" nowrap rowspan="2">
                                <center>SUSTENTO</center>
                            </th>
                            <th class="tdBdLRTB" nowrap rowspan="2">
                                <center>NRO. DOC.</center>
                            </th>
                            <th class="tdBdLRTB" nowrap rowspan="2">
                                <center>EMISOR NOMBRE</center>
                            </th>
                            <th class="tdBdLRTB" nowrap rowspan="2">
                                <center>DESCRIPCION</center>
                            </th>
                            <th class="tdBdLRTB" nowrap colspan="2">
                                <center>PRECIO TOTAL CON IGV</center>
                            </th>
                        </tr>
                        <tr>
                            <th class="tdBdLRTB" nowrap>
                                <center>INGRESOS</center>
                            </th>
                            <th class="tdBdLRTB" nowrap>
                                <center>EGRESOS</center>
                            </th>
                        </tr>
                        {% endif %}
                    </thead>
                    <tbody>
                        {% if rsFondoRendicion['fre_nuevo_fondo'] == 1 %}
                        {% for itemFondo in rsFondoDetalle %}
                        <tr style="text-align: center">
                            <td class="tdBdLR">{% if itemFondo['fecha_registro_format'] != '' %}
                                {{ itemFondo['fecha_registro_format'] }} {% else %}- - -{% endif %}</td>
                            <td class="tdBdLR">{{ itemFondo['tdo_nombre'] }}</td>
                            <td class="tdBdLR">{% if itemFondo['dcu_serie_numero'] != '' %}
                                {{ itemFondo['dcu_serie_numero'] }} {% else %}- - -{% endif %}</td>
                            <td class="tdBdLR" style="text-align: left;">{% if itemFondo['dcu_rte_nombre'] != '' %}
                                {{ itemFondo['dcu_rte_nombre'] }} {% else %}- - -{% endif %}</td>
                            <td class="tdBdLR" style="text-align: right;">{{itemFondo['dcu_importe']}}</td>
                        </tr>
                        {% endfor %}
                        <tr>
                            <th class="tdNum tdBdLRTB" style="text-align: right" nowrap colspan="4">TOTAL EGRESOS:</th>
                            <td class="tdNum tdBdLRTB" nowrap>{{rsFctTipoMoneda['tim_simbolo']}} {{totalSustentos}}</td>
                        </tr>
                        {% else %}
                        {% for itemFondo in rsFondoDetalle %}
                        <tr>
                            <td class="tdBdLR">{% if itemFondo['fecha_registro_format'] != '' %}
                                {{ itemFondo['fecha_registro_format'] }} {% else %}- - -{% endif %}</td>
                            <td class="tdBdLR">{{ itemFondo['tdo_nombre'] }}</td>
                            <td class="tdBdLR">{% if itemFondo['dcu_serie_numero'] != '' %}
                                {{ itemFondo['dcu_serie_numero'] }} {% else %}- - -{% endif %}</td>
                            <td class="tdBdLR">{% if itemFondo['dcu_rte_nombre'] != '' %}
                                {{ itemFondo['dcu_rte_nombre'] }} {% else %}- - -{% endif %}</td>
                            <td class="tdBdLR">{{ itemFondo['fod_motivo'] }}</td>
                            <td class="tdBdLR" nowrap>{{ itemFondo['frd_monto_entregado'] }}</td>
                            <td class="tdBdLR" nowrap>{{ itemFondo['dcu_importe'] }}</td>
                        </tr>
                        {% if itemFondo['es_padre'] == 1 %}
                        {% for subItem in itemFondo['sub_items'] %}
                        <tr style="background-color: #EAEAE9;">
                            <td class="tdBdLR">{{ subItem['fecha_registro_format'] }}</td>
                            <td class="tdBdLR">{{ subItem['tdo_nombre'] }}</td>
                            <td class="tdBdLR">{{ subItem['dcu_serie_numero'] }}</td>
                            <td class="tdBdLR">{{ subItem['dcu_rte_nombre'] }}</td>
                            <td class="tdBdLR">{{ subItem['fod_motivo'] }}</td>
                            <td class="tdBdLR" nowrap>{{ subItem['frd_monto_entregado'] }}</td>
                            <td class="tdBdLR" nowrap>{{ subItem['dcu_importe'] }}</td>
                        </tr>
                        {% endfor %}
                        {% endif %}
                        {% endfor %}
                        <tr>
                            <th class="tdNum tdBdLRTB" style="text-align: right" nowrap colspan="5">TOTAL:</th>
                            <td class="tdNum tdBdLRTB" nowrap>{{ rsFctTipoMoneda['tim_simbolo'] }} {{ totalEntregado }}
                            </td>
                            <td class="tdNum tdBdLRTB" nowrap>{{ rsFctTipoMoneda['tim_simbolo'] }} {{ totalSustentos }}
                            </td>
                        </tr>
                        {% if totalPorDevolver > 0 %}
                        <tr style="background-color: #FA8E8E;">
                            <th class="tdNum tdBdLRTB" style="text-align: right" nowrap colspan="5">POR DEVOLVER:</th>
                            <td class="tdNum tdBdLRTB" nowrap colspan="2">{{ rsFctTipoMoneda['tim_simbolo'] }}
                                {{ totalPorDevolver }}</td>
                        </tr>
                        {% endif %}
                        {% endif %}
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
</body>
<html>