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
        border-bottom: 1px solid #000;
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
    <table cellspacing="0" cellpadding="4">
        <tr>
            <td style="text-align: center;">
                <h2 class="mdl-typography--text-left">LIQUIDACIÓN DE GASTOS N° {{rsFondo['fon_codigo']}}</h2>
            </td>
        </tr>
    </table>

    <hr>

    <table cellspacing="0" cellpadding="4" width="100%">
        <tr>
            <td>
                <table cellspacing="0" cellpadding="4">
                    <tr>
                        <td><strong>EMPRESA:</strong> {{rsEmpresa['emp_nombre']}}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr></tr>

        <tr>
            <table cellspacing="0" cellpadding="4" width="100%">
                <thead>
                    <tr>
                        <th class="tdBdLRTB" style="text-align: center; width: 15%;">FECHA</th>
                        <th class="tdBdLRTB" style="text-align: center; width: 15%;">RECIBO</th>
                        <th class="tdBdLRTB" style="text-align: center; width: 30%;">RAZÓN</th>
                        <th class="tdBdLRTB" style="text-align: center; width: 30%;">DESCRIPCIÓN</th>
                        <th class="tdBdLRTB" style="text-align: center; width: 10%;">
                            {% if rsFctTipoMoneda['tim_id'] == constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
                            SOLES
                            {% else %}
                            DÓLARES
                            {% endif %}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    {% for documento in rsDocumento %}
                    <tr style="text-align: center">
                        <td class="tdBdLR" style="width: 15%;">{{documento['dcu_fecha_registro']}}</td>
                        <td class="tdBdLR" style="width: 15%;">{{documento['dcu_serie_numero']}}</td>
                        <td class="tdBdLR" style="width: 30%;">{{documento['dcu_rte_nombre']}}</td>
                        <td class="tdBdLR" style="width: 30%;">{{documento['fod_motivo']}}</td>
                        <td class="tdBdLR" style="text-align: right; width: 10%; padding: auto;">
                            {{documento['dcu_importe_neto']}}</td>
                    </tr>
                    {% endfor %}
                    <tr>
                        <td class="tdBdLR" colspan="4" style="text-align: right;">TOTAL</td>
                        <td class="tdBdLR" style="text-align: right;">{{montoTotalDocumentos}}</td>
                    </tr>
                </tbody>
            </table>
        </tr>
    </table>
</body>
<html>