{% if complementosDocumento != '' %}	
	{% for complemento in complementosDocumento %}
		<span class="mdl-chip mdl-chip--deletable">            
      <span class="mdl-chip__text">{{ complemento['complemento'] }}: <strong>{{ complemento['valor'] }}</strong> <a id="tt{{ complemento['key'] }}" class="">[+]</a> </span>
      <a href="#" data-keycomplemento="{{ complemento['key'] }}" class="mdl-chip__action RD_btnEliminarComplemento"><i class="material-icons">cancel</i></a>
    </span>
    {% if  complemento['comentario'] != '' %}
    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ complemento['key'] }}">{{ complemento['comentario']}}</div>
    {% endif %}
	{% endfor %}
{% endif %}
