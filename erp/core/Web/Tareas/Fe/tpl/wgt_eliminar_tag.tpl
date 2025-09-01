<form name="frm" id="Evt_FormEliminarTag" action="/tareas/wsg/procesos-registro-tag/eliminar-tag" method="post">
	
	<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
					<p><small><strong>Mis Tags:</strong></small></p>
				
					 <ul class="demo-list-control mdl-list">
					 	{% for tag in rsTags %}
						  <li class="mdl-list__item">
						    <span class="mdl-list__item-primary-content" style="color:{{ tag['tart_color'] }}; 	text-shadow: -1px -1px #000;">
						      <i class="material-icons">label</i>
						      {{ tag['tart_descripcion'] }}
						    </span>
						    <span class="mdl-list__item-secondary-action">
						      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="{{ tag['tart_id'] }}">
						        <input type="checkbox" id="{{ tag['tart_id'] }}" class="mdl-checkbox__input" name="{{ tag['tart_id'] }}" />
						      </label>
						    </span>
						  </li>
						 {% endfor %} 
					</ul>
			</div>
	</div>
</form>