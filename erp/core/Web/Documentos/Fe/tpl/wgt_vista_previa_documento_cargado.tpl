{% if textError != '' %}
    <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col">
            {{ textError }}
        </div>
    </div>
{% else %}
    {% if rsDocumento['tipo_documento'] == '01' %} {# FACTURA ELECTRÓNICA #}
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--8-col">
                <h4>{{ rsDocumento['emisor']['razon_social'] }}</h4>
                <br/>
                {{ rsDocumento['emisor']['direccion'] }}		
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
                <h4>R.U.C. {{ rsDocumento['emisor']['ruc'] }}</h4>
                <h4>FACTURA ELECTRÓNICA</h4>
                <h4>N° {{rsDocumento['serie_numero'] }}</h4>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <p>Sr.(es): {{ rsDocumento['cliente']['nombre_empresa']}}</p>
                <p>RUC: {{ rsDocumento['cliente']['ruc'] }}</p>
                <p>Forma de pago: {{ rsDocumento['forma_pago'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col">
                <p>Fecha Emisión: {{ rsDocumento['fecha_emision'] }}</p>
                <p>Tipo moneda: {{ rsDocumento['tipo_moneda'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric">DESCRIPCION</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>U. MEDIDA</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>CANTIDAD</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>P. UNITARIO</th>				      
                            <th class="mdl-data-table__cell--non-numeric" nowrap>IGV UNITARIO</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>TOTAL ITEM</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% if rsDocumento['items'] != '' %}
                        {% for item in rsDocumento['items'] %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric">
                            {{ item['descripcion'] }}
                            {% if item['dod_adicional'] != '' %}
                            <br />
                            <i>{{ item['dod_adicional'] }}</i>
                            {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ item['unidad_medida'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ item['cantidad'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['valor_unitario'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['igv_unitario'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['total_item'] }}</td>
                        </tr>
                        {% endfor %}
                    {% else %}
                        <tr>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                        </tr>
                    {% endif %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="6">SON: {{ rsDocumento['monto_letras'] }}</td>
                        </tr>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="4" rowspan="8" style="vertical-align: top;">
                            {% if rsDocumento['detraccion_letras'] == 1 %}
                                <p><b>OPERACIÓN SUJETA AL SPOT</b></p>
                                <div class="mdl-grid">
                                    <div class="mdl-cell mdl-cell--4-col">
                                        <p>DET. CÓDIGO BIEN:</p>
                                        <p>DET. CUENTA:</p>
                                        <p>DET. PORCENTAJE:</p>
                                        <p>DET. MONTO:</p>
                                        <p>DET. MEDIO PAGO:</p>
                                    </div>
                                    <div class="mdl-cell mdl-cell--6-col">
                                        <p>{{ rsDocumento['detraccion_codigo_bien'] }}</p>
                                        <p>{{ rsDocumento['detraccion_cuenta_banco'] }}</p>
                                        <p>{{ rsDocumento['detraccion_porcentaje'] }}%</p>
                                        <p>S/. {{ rsDocumento['detraccion_monto_total'] }}</p>
                                        <p>{{ rsDocumento['detraccion_medio_pago'] }}</p>
                                    </div>
                                </div>				  			
                            {% endif %}
                            </td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr style="margin-top: 100%;">
                            <td>DSCTO TOTAL 0{{ rsFctDocumento['doc_dscto_procentaje'] }}%:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} 0.00</td>
                        </tr>
                        <tr>
                            <td>EXONERADAS:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['operaciones_exoneradas'] }}</td>
                        </tr>
                        <tr>
                            <td>INAFECTAS:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['operaciones_inafectas'] }}</td>
                        </tr>
                        <tr>
                            <td>OTROS CARGOS:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['otros_cargos'] }}</td>
                        </tr>
                        <tr>
                            <td>GRAVADAS:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['operaciones_gravadas'] }}</td>
                        </tr>
                        <tr>
                            <td>I.G.V. {{ procentajeIGV }}%:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['igv_total'] }}</td>
                        </tr>
                        <tr>
                            <td>TOTAL:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['importe_total'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {% if rsDocumento['cuotas'] is not empty%}
                <div class="mdl-cell mdl-cell--6-col" style="margin-left: auto; margin-right: auto;">
                    <br>
                    <table>
                        <caption>CUOTAS</caption>
                        <thead>
                            <tr>
                                <td style="text-align: center;">Nro de cuota</td>
                                <td style="text-align: center;">Fecha de vencimiento</td>
                                <td style="text-align: center;">Tipo de moneda</td>
                                <td style="text-align: center;">Monto de cuota</td>
                            </tr>
                        </thead>
                        <tbody>
                            {% for cuota in rsDocumento['cuotas'] %}
                                <tr>
                                    <td style="text-align: center;">{{cuota['numero_cuota']}}</td>
                                    <td style="text-align: center;">{{cuota['fecha_pago']}}</td>
                                    <td style="text-align: center;">{{cuota['moneda']}}</td>
                                    <td style="text-align: center;">{{cuota['monto']}}</td>
                                </tr>
                            {% endfor %}
                        </tbody>
                    </table>
                </div>
            {% endif %}
        </div>
    {% elseif rsDocumento['tipo_documento'] == 'R1' %} {# RECIBO POR HONORARIO ELECTRÓNICO #}
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--8-col">
                <h4>{{ rsDocumento['emisor']['razon_social'] }}</h4>
                <br/>
                {{ rsDocumento['emisor_direccion'] }}		
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
                <h4>R.U.C. {{ rsDocumento['emisor']['ruc'] }}</h4>
                <h4>RECIBO POR HONORARIO ELECTRÓNICO</h4>
                <h4>N° {{ rsDocumento['serie_numero'] }}</h4>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <p>Sr.(es): {{ rsDocumento['cliente']['nombre_empresa']}}</p>
                <p>RUC: {{ rsDocumento['cliente']['ruc'] }}</p>
                <p>Forma de pago: {{ rsDocumento['forma_pago'] }}</p>
            </div>
            
            <div class="mdl-cell mdl-cell--4-col">
                <p>Fecha Emisión: {{ rsDocumento['fecha_emision'] }}</p>
                <p>Tipo moneda: {{ rsDocumento['moneda_codigo'] }}</p>
            </div>
            
            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric">CONCEPTO</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>U. MEDIDA</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['concepto'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>ZZ</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['moneda_simbolo'] }} {{ rsDocumento['sub_total'] }}</td>
                        </tr>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="3">SON: {{ rsDocumento['monto_letras'] }}</td>
                        </tr>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="1" rowspan="8" style="vertical-align: top;"></td>
                        </tr>
                        <tr>
                            <td>SUB TOTAL:</td>
                            <td>{{ rsDocumento['moneda_simbolo'] }} {{ rsDocumento['sub_total'] }}</td>
                        </tr>
                        <tr>
                            <td>RETENCIÓN {{ rsDocumento['retencion_porcentaje'] }}%:</td>
                            <td>{{ rsDocumento['moneda_simbolo'] }} {{ rsDocumento['retencion_monto'] }}</td>
                        </tr>
                        <tr>
                            <td>TOTAL:</td>
                            <td>{{ rsDocumento['moneda_simbolo'] }} {{ rsDocumento['total'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {% if rsDocumento['cuotas'] is not empty%}
                <div class="mdl-cell mdl-cell--6-col" style="margin-left: auto; margin-right: auto;">
                    <br>
                    <table>
                        <caption>CUOTAS</caption>
                        <thead>
                            <tr>
                                <td style="text-align: center;">Nro de cuota</td>
                                <td style="text-align: center;">Fecha de vencimiento</td>
                                <td style="text-align: center;">Tipo de moneda</td>
                                <td style="text-align: center;">Monto de cuota</td>
                            </tr>
                        </thead>
                        <tbody>
                            {% for cuota in rsDocumento['cuotas'] %}
                                <tr>
                                    <td style="text-align: center;">{{cuota['numero_cuota']}}</td>
                                    <td style="text-align: center;">{{cuota['fecha_pago']}}</td>
                                    <td style="text-align: center;">{{cuota['moneda']}}</td>
                                    <td style="text-align: center;">{{cuota['monto']}}</td>
                                </tr>
                            {% endfor %}
                        </tbody>
                    </table>
                </div>
            {% endif %}

        </div>
    {% elseif rsDocumento['tipo_documento'] == '07' %} {# NOTA DE CRÉDITO ELECTRÓNICA #}
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--8-col">
                <h4>{{ rsDocumento['emisor']['razon_social'] }}</h4>
                <br/>
                {{ rsDocumento['emisor']['direccion'] }}		
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
                <h4>R.U.C. {{ rsDocumento['emisor']['ruc'] }}</h4>
                <h4>NOTA DE CRÉDITO ELECTRÓNICA</h4>
                <h4>N° {{rsDocumento['serie_numero'] }}</h4>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <p>Sr.(es): {{ rsDocumento['cliente']['nombre_empresa']}}</p>
                <p>RUC: {{ rsDocumento['cliente']['ruc'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col">
                <p>Fecha Emisión: {{ rsDocumento['fecha_emision'] }}</p>
                <p>Tipo moneda: {{ rsDocumento['tipo_moneda'] }}</p>
                <p>Tipo nota de crédito: {{ rsDocumento['tipo_nota_credito_descripcion'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric">DESCRIPCION</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>U. MEDIDA</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>CANTIDAD</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>P. UNITARIO</th>				      
                            <th class="mdl-data-table__cell--non-numeric" nowrap>IGV UNITARIO</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>TOTAL ITEM</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% if rsDocumento['items'] != '' %}
                        {% for item in rsDocumento['items'] %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric">
                            {{ item['descripcion'] }}
                            {% if item['dod_adicional'] != '' %}
                            <br />
                            <i>{{ item['dod_adicional'] }}</i>
                            {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ item['unidad_medida'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ item['cantidad'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['valor_unitario'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['igv_unitario'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['total_item'] }}</td>
                        </tr>
                        {% endfor %}
                    {% else %}
                        <tr>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                        </tr>
                    {% endif %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="6">SON: {{ rsDocumento['monto_letras'] }}</td>
                        </tr>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="4" rowspan="8" style="vertical-align: top;">
                            {% if rsDocumento['doc_afectado'] != "" %}
                                <div class="mdl-grid">
                                    <div class="mdl-cell mdl-cell--4-col">
                                        <p>DOCUMENTO AFECTADO:</p>
                                    </div>
                                    <div class="mdl-cell mdl-cell--6-col">
                                        <p>{{ rsDocumento['doc_afectado'] }}</p>
                                    </div>
                                </div>				  			
                            {% endif %}
                            </td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr style="margin-top: 100%;">
                            <td>TOTAL:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['importe_total'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    {% elseif rsDocumento['tipo_documento'] == '08' %} {# NOTA DE DÉBITO ELECTRÓNICA #}
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--8-col">
                <h4>{{ rsDocumento['emisor']['razon_social'] }}</h4>
                <br/>
                {{ rsDocumento['emisor']['direccion'] }}		
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
                <h4>R.U.C. {{ rsDocumento['emisor']['ruc'] }}</h4>
                <h4>NOTA DE DÉBITO ELECTRÓNICA</h4>
                <h4>N° {{rsDocumento['serie_numero'] }}</h4>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <p>Sr.(es): {{ rsDocumento['cliente']['nombre_empresa']}}</p>
                <p>RUC: {{ rsDocumento['cliente']['ruc'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col">
                <p>Fecha Emisión: {{ rsDocumento['fecha_emision'] }}</p>
                <p>Tipo moneda: {{ rsDocumento['tipo_moneda'] }}</p>
                <p>Tipo nota de crédito: {{ rsDocumento['tipo_nota_debito_descripcion'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric">DESCRIPCION</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>U. MEDIDA</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>CANTIDAD</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>P. UNITARIO</th>				      
                            <th class="mdl-data-table__cell--non-numeric" nowrap>IGV UNITARIO</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>TOTAL ITEM</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% if rsDocumento['items'] != '' %}
                        {% for item in rsDocumento['items'] %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric">
                            {{ item['descripcion'] }}
                            {% if item['dod_adicional'] != '' %}
                            <br />
                            <i>{{ item['dod_adicional'] }}</i>
                            {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ item['unidad_medida'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ item['cantidad'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['valor_unitario'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['igv_unitario'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsDocumento['simbolo_moneda'] }} {{ item['total_item'] }}</td>
                        </tr>
                        {% endfor %}
                    {% else %}
                        <tr>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                            <td>---</td>
                        </tr>
                    {% endif %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="6">SON: {{ rsDocumento['monto_letras'] }}</td>
                        </tr>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="4" rowspan="8" style="vertical-align: top;">
                            {% if rsDocumento['doc_afectado'] != "" %}
                                <div class="mdl-grid">
                                    <div class="mdl-cell mdl-cell--4-col">
                                        <p>DOCUMENTO AFECTADO:</p>
                                    </div>
                                    <div class="mdl-cell mdl-cell--6-col">
                                        <p>{{ rsDocumento['doc_afectado'] }}</p>
                                    </div>
                                </div>				  			
                            {% endif %}
                            </td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr style="margin-top: 100%;">
                            <td>TOTAL:</td>
                            <td>{{ rsDocumento['simbolo_moneda'] }} {{ rsDocumento['importe_total'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    {% else %}
        NO HAY PARA MOSTRAR
    {% endif %}
{% endif %}