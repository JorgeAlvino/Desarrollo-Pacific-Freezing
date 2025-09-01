<div class="mdl-grid mdl-grid--no-margin_ext">
  {% if rsDcnDocumento['dcu_cdo_id'] == 1  AND rsDcnDocumento['dcu_version'] == 2 %} {# DOCUMENTO FINANCIERO VERSION 2#}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }} &boxh; Serie: {{ rsDcnDocumento['dcu_serie_numero'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR RUC:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_numero'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_nombre'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
				<p> {{rsDcnDocumento['dcu_rte_direccion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{{rsDcnDocumento['dcu_rte_estado'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p> {{ rsDcnDocumento['dcu_rte_condicion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN ORDEN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoSustentoOrden['pdi_numero'] }} ({{ rsPeriodoSemanaIsoOrdenInicio }} - {{ rsPeriodoSemanaIsoOrdenFin }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PAGO EN CUOTAS:</strong></small></p>
      	<p>No aplica.</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NOTA CRÉDITO/DÉBITO:</strong></small></p>
      	{% if rsDcnDocumento['dcu_nota_dcu_id'] != '' %} <p style="color: #2EA40C; font-weight: bold;"> CONTIENE {% else %} <p style="color: red; font-weight: bold;"> NO CONTIENE {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsOrdenPago['op_importe'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>LETRA / FACTURA NEGOCIABLE:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_tdo_id'] == 5 %} No aplica. {% else %} {% if rsDcnDocumento['dcu_contiene'] == 1 %} No contiene. {% elseif rsDcnDocumento['dcu_contiene'] == 2 %} Letra {% elseif rsDcnDocumento['dcu_contiene'] == 3  %} Factura Negociable {% endif %} {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_observacion'] != '' %} {{ rsDcnDocumento['dcu_observacion'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      {% if rsDcnDocumento['dcu_tdo_id'] == 1 %} {# FACTURA ELECTRÓNICA #}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>ESTADO SUNAT:</strong></small></p>
        <p>{% if rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '' %} {% if rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1 %} <p style="color: #2EA40C; font-weight: bold;"> {% else %} <p style="color: red; font-weight: bold;"> {% endif %} {{ rsDcnDocumentoSunat['dcs_consulta_xml_description'] }}</p> {% else %} No contiene. {% endif %}</p>
      </div>          

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>ESTADO CDR:</strong></small></p>
        <p>{% if rsDcnDocumentoSunat['dcs_contenido_cdr_description'] != '' %} <p style="color: #2EA40C; font-weight: bold;">{{ rsDcnDocumentoSunat['dcs_contenido_cdr_description'] }}</p> {% else %} No contiene. {% endif %}</p>
      </div>
      {% endif %}

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><u><a href="#">{{ rsFondo['fon_codigo'] }}</a></u></p> 
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MOTIVO:</strong></small></p>
        <p>{{ rsFondoDetalle['fod_motivo'] }}</p>
      </div>
      {% endif %}

      {% if rsDcnDocumentoRegimen != '' %}
      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>
  		{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}
  		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>RÉGIMEN:</strong></small></p>
        <p>DETRACCIÓN</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PORCENTAJE:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE NETEADO:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
      </div>

 			{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}
 			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>RÉGIMEN:</strong></small></p>
	      <p>RETENCIÓN</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>NÚMERO PAGO:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_nro_pago'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>IMPORTE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_monto_pago'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>PORCENTAJE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>MONTO NETEADO:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
	    </div>

   		{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}
   		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>RÉGIMEN:</strong></small></p>
        <p>PERCEPCIÓN</p>
      </div>
   		{% endif %}
    {% endif %}
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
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

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Documento adjunto:</strong></small></p>
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
          <tbody>
            {% for archivo in rsDocumentoArchivo %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{archivo['dca_extension']}}</small></td>
              <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{ archivo['file'] }}" target="_blank">
                  <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>ACCIONES:</strong></small></p>

				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
						<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
						{% else %}
						<i class="material-icons mdl-list__item-avatar">person</i>
						{% endif %}
						<span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
						{#<span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>#}
						{% if personaAccion['dca_comentario'] != '' %}
						<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
						<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
							{{ personaAccion['dca_comentario'] }}
						</div>
						{% endif %}
						<span class="mdl-list__item-text-body">
							<small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
							{{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
						</span>
					</span>
				</div>

				{%if listaPersonaOrdenesAcciones is not empty %}
					{%for personaAccion in listaPersonaOrdenesAcciones %}
					<div class="mdl-list__item mdl-list__item--three-line">
						<span class="mdl-list__item-primary-content">
							{% if personaAccion['prs_foto_perfil'] == 1 %}
							<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
							{% else %}
							<i class="material-icons mdl-list__item-avatar">person</i>
							{% endif %}
							<span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
							{#<span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>#}
							{% if personaAccion['opa_comentario'] != '' %}
							<div id="{{ personaAccion['opa_comentario'] }}" class="icon material-icons">textsms</div>
							<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['opa_comentario'] }}">
								{{ personaAccion['opa_comentario'] }}
							</div>
							{% endif %}
							<span class="mdl-list__item-text-body">
								<small><strong>{{ personaAccion['opa_tipo_format'] }} el</strong></small>
								{{personaAccion['opa_fecha_registro_format']}} a las {{personaAccion['opa_hora_registro_format']}}
							</span>
						</span>
					</div>
					{%endfor%}
				{%endif%}
			</div>
	  </div>
  </div>
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 1 AND rsDcnDocumento['dcu_version'] == 1 %} {# DOCUMENTO FINANCIERO VERSION 1#}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }} &boxh; Serie: {{ rsDcnDocumento['dcu_serie_numero'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR RUC:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_numero'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_nombre'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
				<p> {{rsDcnDocumento['dcu_rte_direccion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{{rsDcnDocumento['dcu_rte_estado'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p> {{ rsDcnDocumento['dcu_rte_condicion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PAGO EN CUOTAS:</strong></small></p>
      	<p>No aplica.</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NOTA CRÉDITO/DÉBITO:</strong></small></p>
      	{% if rsDcnDocumento['dcu_nota_dcu_id'] != '' %} <p style="color: #2EA40C; font-weight: bold;"> CONTIENE {% else %} <p style="color: red; font-weight: bold;"> NO CONTIENE {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>LETRA / FACTURA NEGOCIABLE:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_tdo_id'] == 5 %} No aplica. {% else %} {% if rsDcnDocumento['dcu_contiene'] == 1 %} No contiene. {% elseif rsDcnDocumento['dcu_contiene'] == 2 %} Letra {% elseif rsDcnDocumento['dcu_contiene'] == 3  %} Factura Negociable {% endif %} {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_observacion'] != '' %} {{ rsDcnDocumento['dcu_observacion'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      {% if rsDcnDocumento['dcu_tdo_id'] == 1 %} {# FACTURA ELECTRÓNICA #}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>ESTADO SUNAT:</strong></small></p>
        <p>{% if rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '' %} {% if rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1 %} <p style="color: #2EA40C; font-weight: bold;"> {% else %} <p style="color: red; font-weight: bold;"> {% endif %} {{ rsDcnDocumentoSunat['dcs_consulta_xml_description'] }}</p> {% else %} No contiene. {% endif %}</p>
      </div>          

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>ESTADO CDR:</strong></small></p>
        <p>{% if rsDcnDocumentoSunat['dcs_contenido_cdr_description'] != '' %} <p style="color: #2EA40C; font-weight: bold;">{{ rsDcnDocumentoSunat['dcs_contenido_cdr_description'] }}</p> {% else %} No contiene. {% endif %}</p>
      </div>
      {% endif %}

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><u><a href="#">{{ rsFondo['fon_codigo'] }}</a></u></p> 
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MOTIVO:</strong></small></p>
        <p>{{ rsFondoDetalle['fod_motivo'] }}</p>
      </div>
      {% endif %}

      {% if rsDcnDocumentoRegimen != '' %}
      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>
  		{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}
  		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>RÉGIMEN:</strong></small></p>
        <p>DETRACCIÓN</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PORCENTAJE:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE NETEADO:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
      </div>

 			{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}
 			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>RÉGIMEN:</strong></small></p>
	      <p>RETENCIÓN</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>NÚMERO PAGO:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_nro_pago'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>IMPORTE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_monto_pago'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>PORCENTAJE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>MONTO NETEADO:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
	    </div>

   		{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}
   		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>RÉGIMEN:</strong></small></p>
        <p>PERCEPCIÓN</p>
      </div>
   		{% endif %}
    {% endif %}
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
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

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Documento adjunto:</strong></small></p>
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
          <tbody>
            {% for archivo in rsDocumentoArchivo %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{archivo['dca_extension']}}</small></td>
              <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{ archivo['file'] }}" target="_blank">
                  <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

	   	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Acciones:</strong></small></p>

        <div class="mdl-list__item mdl-list__item--three-line">
	        <span class="mdl-list__item-primary-content">
	        	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
	          <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	          <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	          {% if personaAccion['dca_comentario'] != '' %}
			     	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		      		{{ personaAccion['dca_comentario'] }}
		      	</div>
	      		{% endif %}
	          <span class="mdl-list__item-text-body">
	            <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	            {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	          </span>
	        </span>
	      </div>

      {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	      <div class="mdl-list__item mdl-list__item--three-line">
		      <span class="mdl-list__item-primary-content">
		        {% if personaAccion['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		        <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		        <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		        {% if personaAccion['dca_comentario'] != '' %}
			    	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			     	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			     		{{ personaAccion['dca_comentario'] }}
			     	</div>
			     	{% endif %}
		        <span class="mdl-list__item-text-body">
		          <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		          {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		        </span>
		      </span>
		    </div>
	      {%endfor%}
	    {%endif%}
      </div>
	  </div>
  </div>
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 2 %} {# DOCUMENTO INTERNO #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA REGISTRO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA REGISTRO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><u><a href="#">{{ rsFondo['fon_codigo'] }}</a></u></p> 
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MOTIVO:</strong></small></p>
        <p>{{ rsFondoDetalle['fod_motivo'] }}</p>
      </div>
      {% endif %}
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--12-col">
        <table class="mdl-data-table mdl-js-data-table" width="100%">
          <thead>
          	<tr>
            	<th class="mdl-data-table__cell--non-numeric" colspan = "3" style="text-align: center;">FECHA DE GASTO</th>
	            <th class="mdl-data-table__cell--non-numeric" colspan = "2" style="text-align: center;">DESPLAZAMIENTO</th>
	            <th class="mdl-data-table__cell--non-numeric" colspan = "2" style="text-align: center;">MONTO GASTADO POR:</th>
           	</tr>
            <tr>
            	<th class="mdl-data-table__cell--non-numeric" nowrap>DIA</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>MES</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>AÑO</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>MOTIVO</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>DESTINO</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>VIAJE</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>DIA</th>
           	</tr>
          </thead>
          <tbody>
          {% for itemDocumentoDetalle in listaDocumentoDetalle %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_dia'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_mes'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_año'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDocumentoDetalle['ddd_movilidad_motivo_desplazamiento'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDocumentoDetalle['ddd_movilidad_destino'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsTipoMoneda['tim_simbolo'] }} {{ itemDocumentoDetalle['ddd_movilidad_importe_gastado'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDocumentoDetalle['ddd_movilidad_importe_gastado_dia'] }}</td>
            </tr>
          {% endfor %}
          </tbody>
        </table>
      </div>
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-list__item mdl-list__item--three-line">
	      <span class="mdl-list__item-primary-content">
	       	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
          <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
          {% else %} 
          <i class="material-icons mdl-list__item-avatar">person</i>
          {% endif %}
	        <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	        <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	        {% if personaAccion['dca_comentario'] != '' %}
			   	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		    	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		    		{{ personaAccion['dca_comentario'] }}
		    	</div>
	      	{% endif %}
	        <span class="mdl-list__item-text-body">
	          <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	          {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	        </span>
	      </span>
	    </div>
	    
	  {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	    <div class="mdl-list__item mdl-list__item--three-line">
		  <span class="mdl-list__item-primary-content">
		    {% if personaAccion['prs_foto_perfil'] == 1 %}
        	<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		    <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		    <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		    {% if personaAccion['dca_comentario'] != '' %}
			<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			  {{ personaAccion['dca_comentario'] }}
			</div>
			{% endif %}
		    <span class="mdl-list__item-text-body">
		      <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		      {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		    </span>
		  </span>
		</div>
	    {%endfor%}
	  {%endif%}
      
    </div>
  </div>
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 3 %} {# DOCUMENTO DE SERVICIOS PUBLICOS #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR RUC:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_numero'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_nombre'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
				<p> {{rsDcnDocumento['dcu_rte_direccion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{{rsDcnDocumento['dcu_rte_estado'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p> {{ rsDcnDocumento['dcu_rte_condicion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NÚMERO SUMINISTRO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_numero_suministro'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NÚMERO RECIBO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_numero_recibo'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PERIODO FACTURACIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_periodo_facturacion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>REFERENCIA:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_referencia'] != '' %} {{ rsDcnDocumento['dcu_referencia'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_observacion'] != '' %} {{ rsDcnDocumento['dcu_observacion'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><u><a href="#">{{ rsFondo['fon_codigo'] }}</a></u></p> 
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MOTIVO:</strong></small></p>
        <p>{{ rsFondoDetalle['fod_motivo'] }}</p>
      </div>
      {% endif %}
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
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

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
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
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

	   	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Acciones:</strong></small></p>

        <div class="mdl-list__item mdl-list__item--three-line">
	        <span class="mdl-list__item-primary-content">
	        	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
	          <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	          <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	          {% if personaAccion['dca_comentario'] != '' %}
			     	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		      		{{ personaAccion['dca_comentario'] }}
		      	</div>
	      		{% endif %}
	          <span class="mdl-list__item-text-body">
	            <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	            {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	          </span>
	        </span>
	      </div>

      {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	      <div class="mdl-list__item mdl-list__item--three-line">
		      <span class="mdl-list__item-primary-content">
		        {% if personaAccion['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		        <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		        <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		        {% if personaAccion['dca_comentario'] != '' %}
			    	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			     	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			     		{{ personaAccion['dca_comentario'] }}
			     	</div>
			     	{% endif %}
		        <span class="mdl-list__item-text-body">
		          <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		          {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		        </span>
		      </span>
		    </div>
	      {%endfor%}
	    {%endif%}
      </div>
	  </div>
  </div>
  
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 4 %} {# DOCUMENTO OTROS #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }} {% if rsDcnDocumento['dcu_numero'] != '' %} &boxh; Número: {{ rsDcnDocumento['dcu_numero'] }} {% endif %}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DOC. IDENTIDAD:</strong></small>
        <p>{% if rsDcnDocumento['dcu_rte_numero'] != '' %} {{ rsDcnDocumento['dcu_rte_numero'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>{% if rsDcnDocumento['dcu_rte_nombre'] != '' %} {{ rsDcnDocumento['dcu_rte_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
		<p>{% if rsDcnDocumento['dcu_rte_direccion'] != '' %} {{ rsDcnDocumento['dcu_rte_direccion'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_rte_estado'] != '' %} {{ rsDcnDocumento['dcu_rte_estado'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_rte_condicion'] != '' %} {{ rsDcnDocumento['dcu_rte_condicion'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO MOTIVO:</strong></small></p>
      	<p>{% if rsDcnTipoMotivo['dtm_descripcion'] != '' %} {{ rsDcnTipoMotivo['dtm_descripcion'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PORCENTAJE IGV:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_porcentaje_igv'] != '' %} {{ rsDcnDocumento['dcu_porcentaje_igv'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MONTO PORCENTAJE IGV:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_monto_porcentaje_igv'] != '' %} {{ rsDcnDocumento['dcu_monto_porcentaje_igv'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>REFERENCIA:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_referencia'] != '' %} {{ rsDcnDocumento['dcu_referencia'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_observacion'] != '' %} {{ rsDcnDocumento['dcu_observacion'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><u><a href="#">{{ rsFondo['fon_codigo'] }}</a></u></p> 
      </div>
      {% endif %}
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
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

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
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
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

	   	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Acciones:</strong></small></p>

        <div class="mdl-list__item mdl-list__item--three-line">
	        <span class="mdl-list__item-primary-content">
	        	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
	          <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	          <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	          {% if personaAccion['dca_comentario'] != '' %}
			     	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		      		{{ personaAccion['dca_comentario'] }}
		      	</div>
	      		{% endif %}
	          <span class="mdl-list__item-text-body">
	            <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	            {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	          </span>
	        </span>
	      </div>

      {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	      <div class="mdl-list__item mdl-list__item--three-line">
		      <span class="mdl-list__item-primary-content">
		        {% if personaAccion['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		        <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		        <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		        {% if personaAccion['dca_comentario'] != '' %}
			    	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			     	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			     		{{ personaAccion['dca_comentario'] }}
			     	</div>
			     	{% endif %}
		        <span class="mdl-list__item-text-body">
		          <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		          {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		        </span>
		      </span>
		    </div>
	      {%endfor%}
	    {%endif%}
      </div>
	  </div>
  </div>
  {% endif %}
</div>