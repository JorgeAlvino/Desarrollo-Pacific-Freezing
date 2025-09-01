{% if rsDocumentoComplementos != '' %}	
	{% for complemento in rsDocumentoComplementos %}
		<span class="mdl-chip mdl-chip--deletable">            
      <span class="mdl-chip__text">{{ complemento['cmp_nombre'] }}: <strong>{{ complemento['dcp_valor'] }}</strong> {% if  complemento['dcp_comentario'] != '' %} <a id="tt{{ complemento['dcp_id'] }}" class="">[+]</a>{% endif %} </span>
      <a href="#" data-idcomplemento="{{ complemento['dcp_id'] }}" class="mdl-chip__action RD_btnEliminarComplemento"><i class="material-icons">cancel</i></a>
    </span>
    {% if  complemento['dcp_comentario'] != '' %}
    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ complemento['dcp_id'] }}">{{ complemento['dcp_comentario']}}</div>
    {% endif %}
	{% endfor %}
{% endif %}
