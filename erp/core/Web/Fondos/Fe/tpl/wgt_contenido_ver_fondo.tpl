<div class="mdl-grid mdl-grid--no-margin_ext">
	<div class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
	    <div class="mdl-grid">
	
	      <div class="mdl-cell mdl-cell--6-col">
	        <h4>Solicitud de Fondo N°: {{ rsFondo['fon_codigo'] }} </h4>
	      </div>
	
	      <div class="mdl-cell mdl-cell--6-col">
	        <h4 class="mdl-typography--text-right">
	          <span>Estado : {{ rsFondo['fon_estado_format'] }}</span>
	        </h4>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Empresa:</strong></small>
	        <h6> {{ rsEmpresa['emp_nombre'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Localidad:</strong></small>
	        <h6> {{ rsLocalidad['loc_nombre'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Área:</strong></small>
	        <h6> {{ rsEmpresaArea['ema_area'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Tipo de solicitud:</strong></small>
	        <h6> {{ rsFondoTipo['fot_nombre'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Prioridad:</strong></small>
	        <h6> {% if rsFondo['fon_pri_id'] != '' %} {{ rsPrioridad['pri_nombre'] }} {% else %} No contiene. {% endif %} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Motivo:</strong></small>
	        {% if rsFondo['fon_motivo'] != '' %} 
	        <div id="{{ rsFondo['fon_motivo'] }}" class="icon material-icons">mail</div> 
	      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ rsFondo['fon_motivo'] }}">{{ rsFondo['fon_motivo'] }}</div> 
	      	{% else %} 
	      	<h6>No contiene.</h6>
	      	{% endif %}
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Tipo pago:</strong></small>
	        <h6> {{ rsPrpTipoPago['ptp_nombre'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Forma pago:</strong></small>
	        <h6> {{ rsPrpFormaPago['pfp_nombre'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Tipo moneda:</strong></small>
	        <h6> {{ rsFctTipoMoneda['tim_descripcion'] }} </h6>
	      </div>      
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Para semana:</strong></small>
	        <h6> {{ rsPeriodoSemanaIso['pdi_numero'] }} ( {{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }} - {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }} ) </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Número items:</strong></small>
	        <h6> {{ rsFondoTotal['numero_items'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	        <p><small><strong>Total items:</strong></small>
	        <h6> {{ rsFondoTotal['importe_sumado'] }} </h6>
	      </div>
	
	      <div class="mdl-cell mdl-cell--12-col">
	        <table class="mdl-data-table mdl-js-data-table" width="100%">
	          <thead>
	            <tr>
	            	<th class="mdl-data-table__cell--non-numeric" nowrap>Motivo</th>
		            <th class="mdl-data-table__cell--non-numeric" nowrap>Monto estimado</th>
		            <th class="mdl-data-table__cell--non-numeric" nowrap>Monto real</th>
		            <th class="mdl-data-table__cell--non-numeric" nowrap>Tipo Documento</th>
	           	</tr>
	          </thead>
	          <tbody>
	          {% for itemFondo in rsFondoDetalle %}
	            {% if itemFondo['fod_id'] == idFondoDetalle %}
			    <tr class="tr-highlight-_ext">
			    {% else %}
			    <tr>
			    {% endif %}
	              <td class="mdl-data-table__cell--non-numeric">{{ itemFondo['fod_motivo'] }}</td>
	              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemFondo['fod_monto_estimado'] }}</td>
	              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemFondo['dcu_importe'] }}</td>
	              <td class="mdl-data-table__cell--non-numeric">{{ itemFondo['tdo_nombre'] }}</td>
	            </tr>
	          {% endfor %}
	          </tbody>
	        </table>
	      </div>
	    </div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
	    <div class="mdl-grid mdl-grid--no-margin_ext">
	
		    <div class="mdl-cell mdl-cell--12-col">
		      <div class="mdl-list">
		        <div class="mdl-list__item mdl-list__item--three-line">
		          <span class="mdl-list__item-primary-content">
		          	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
		            <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
		            {% else %} 
		            <i class="material-icons mdl-list__item-avatar">person</i>
		            {% endif %}
		            <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }} <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span></span>
		            <span class="mdl-list__item-text-body">
		              <small><strong>{{ rsPersonaCreador['foa_tipo_registrado'] }} el:</strong></small>
		              {{rsPersonaCreador['fon_fecha_registro_format']}} {{rsPersonaCreador['fon_hora_registro_format']}}
		            </span>
		          </span>
		        </div>
		      </div>
	
			{%if listaPersonaAcciones is not empty %}
		      {%for personaAccion in listaPersonaAcciones %}
		        <div class"mdl-list">
		          <div class="mdl-list__item mdl-list__item--three-line">
		            <span class="mdl-list__item-primary-content">
		            	{% if personaAccion['prs_foto_perfil'] == 1 %}
			            <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
			            {% else %} 
			            <i class="material-icons mdl-list__item-avatar">person</i>
			            {% endif %}
		              <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }} <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span></span>
		              {% if personaAccion['foa_observacion'] != '' %}
						      <div id="{{ personaAccion['foa_observacion'] }}" class="icon material-icons">textsms</div>
						      <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['foa_observacion'] }}">
						      	{{ personaAccion['foa_observacion'] }}
						      </div>
						      {% endif %}
		              <span class="mdl-list__item-text-body">
		                <small><strong>{{ personaAccion['foa_tipo_format'] }} el:</strong></small>
		                {{personaAccion['foa_fecha_registro_format']}} a las {{personaAccion['foa_hora_registro_format']}}
		              </span>
		            </span>
		          </div>
		        </div>
		      {%endfor%}
			{%endif%}
		    </div>
	
	    </div>
	</div>
</div>