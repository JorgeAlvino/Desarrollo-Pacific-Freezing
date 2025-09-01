<div class="mdl-grid mdl-grid--no-margin_ext">

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">        
    <h5>Documento N°: {{ rsDcnDocumento['dcu_id'] }} &boxh; Serie: {{ rsDcnDocumento['dcu_serie_numero'] }} </h5>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <h5 class="mdl-typography--text-right">
      {{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
    </h5>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid mdl-grid--no-margin_ext">

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Empresa remitente:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_nombre'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Dirección remitente:</strong></small></p>
				<p> {{rsDcnDocumento['dcu_rte_direccion'] }} </p>
    	</div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Estado remitente:</strong></small></p>
        <p>{{rsDcnDocumento['dcu_rte_estado'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Condición remitente:</strong></small></p>
        <p> {{ rsDcnDocumento['dcu_rte_condicion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Empresa Destinatario:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Área Destinatario:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Localidad Destinatario:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
   	<div class="mdl-grid mdl-grid--no-margin_ext">
          
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Fecha Recepción:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }} {# a las {{ rsDcnDocumento['dcu_hora_recepcion_format'] }} #}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Fecha Emisión:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Fecha Vencimiento:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Semana Vencimiento:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_semana_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Tipo de pago:</strong></small></p>
        <p>{{ rsDcnTipoPago['dtp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Forma de pago:</strong></small></p>
        <p>{{ rsDcnFormaPago['dfp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Moneda:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_descripcion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Monto:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Estado Sunat:</strong></small></p>
        <p>{{ rsDcnDocumentoSunat['dcs_consulta_xml_description'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--9-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Estado Cdr:</strong></small></p>
        <p>{{ rsDcnDocumentoSunat['dcs_contenido_cdr_description'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Descripción:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_descripcion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Observaciones:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_observacion'] }}</p>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
  	<hr/>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid mdl-grid--no-margin_ext">

  	 	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Complementos:</strong></small></p>
        {% if rsDocumentoComplementos != '' %}  
          {% for complemento in rsDocumentoComplementos %}
            <span class="mdl-chip">            
              <span class="mdl-chip__text">{{ complemento['cmp_nombre'] }}: <strong>{{ complemento['dcp_valor'] }}</strong> {% if  complemento['dcp_comentario'] != '' %} <a id="tt{{ complemento['dcp_id'] }}" class="">[+]</a>{% endif %} </span>
          	</span>
            {% if  complemento['dcp_comentario'] != '' %}
            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ complemento['dcp_id'] }}"> {{ complemento['dcp_comentario']}} </div>
            {% endif %}
          {% endfor %}
        {% endif %}
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid mdl-grid--no-margin_ext">

  	 	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Documento adjunto:</strong></small></p>
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
          <tbody>
            {% for archivo in rsDocumentoArchivo %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{archivo['dca_extension']}}</small></td>
              <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{archivo['file']}}" target="_blank">
                  <i class="material-icons">get_app</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>    
  </div>

</div>