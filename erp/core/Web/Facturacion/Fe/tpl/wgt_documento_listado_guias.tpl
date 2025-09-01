{% if modificacion == 0 %}
	{% if listadoGuias != '' %}
		{% for index, item in listadoGuias %}
			<span class="mdl-chip mdl-chip--deletable">
	    	<span class="mdl-chip__text">{{item['guia']}}</span>
	    	<button type="button" class="mdl-chip__action RD_btnQuitarGuia" data-idguia="{{ index }}"><i class="material-icons">cancel</i></button>
			</span>
		{% endfor %}
	{% endif %}
{% elseif modificacion == 1 %}
	{% if listadoGuias != '' %}
		{% for index, item in listadoGuias %}
			<span class="mdl-chip mdl-chip--deletable">
	    	<span class="mdl-chip__text">{{item['dog_serie']}}</span>
	    	<button type="button" class="mdl-chip__action RD_btnQuitarGuia" data-idguia="{{ item['dog_id'] }}"><i class="material-icons">cancel</i></button>
			</span>
		{% endfor %}
	{% endif %}
{% endif %}