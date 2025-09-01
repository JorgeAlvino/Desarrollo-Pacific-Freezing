{% if modificacion == 0 %}
	{% if listadoAnticipos != '' %}
		{% for index, item in listadoAnticipos %}
			<span class="mdl-chip mdl-chip--deletable">
	    	<span class="mdl-chip__text">{{item['serie']}} : {{item['moneda']}} {{item['monto']}}</span>
	    	<button type="button" class="mdl-chip__action RD_btnQuitarDocumentoAnticipo" data-iddocumentoanticipo="{{ index }}"><i class="material-icons">cancel</i></button>
			</span>
		{% endfor %}
	{% endif %}
{% elseif modificacion == 1 %}
	{% if listadoAnticipos != '' %}
		{% for index, item in listadoAnticipos %}
			<span class="mdl-chip mdl-chip--deletable">
	    	<span class="mdl-chip__text">{{item['doa_doc_serie_codigo']}} : {{ item['tim_simbolo'] }} {{ item['doa_monto_anticipo'] }}</span>
	    	<button type="button" class="mdl-chip__action RD_btnQuitarDocumentoAnticipo" data-iddocumentoanticipo="{{ item['doa_id'] }}"><i class="material-icons">cancel</i></button>
			</span>
		{% endfor %}
	{% endif %}
{% endif %}