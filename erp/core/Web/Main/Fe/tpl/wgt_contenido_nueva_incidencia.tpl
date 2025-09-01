<form class="mdl-grid" name="HI_frmNuevaIncidencia" id="HI_frmNuevaIncidencia" method="POST" action="/main/wsg/procesos-listado-helpdesk/guardar-incidencia">
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="HI_iptCategoria" id="HI_iptCategoria">
        <option value="0">Seleccione...</option>
        {% for rsCategoria in rsCategorias %}
        <option value="{{ rsCategoria['hca_id'] }}" disabled>{{ rsCategoria['hca_nombre'] }}</option>
        {% if rsCategoria['sub_categorias'] != '' %}
          {% for rsSubCategoria in rsCategoria['sub_categorias'] %}
          <option value="{{ rsSubCategoria['hca_id'] }}">&nbsp;&nbsp;&nbsp;{{ rsSubCategoria['hca_nombre'] }}</option>
          {% endfor %}
        {% endif %}
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="HI_iptCategoria">Categoría</label>
      <span class="mdl-textfield__error HI_iptCategoria">Seleccione el tipo de categoría</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
    	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    		<select class="mdl-textfield__input" name="HI_iptTipoAtencion" id="HI_iptTipoAtencion">
        	{% for rsTipo in rsTipoAtencion %}
        	<option value="{{ rsTipo['hta_id'] }}">{{ rsTipo['hta_nombre'] }}</option>
        	{% endfor %}
    		</select>
    		<label class="mdl-textfield__label" for="HI_iptTipoAtencion">Tipo de atención</label>
    		<span class="mdl-textfield__error HI_iptTipoAtencion">Seleccione el tipo de atención</span>
    	</div>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
    	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    		<input class="mdl-textfield__input" name="HI_iptNroCelular" id="HI_iptNroCelular" type="number" value="">
    		<label class="mdl-textfield__label" for="HI_iptNroCelular">Nro. Celular</label>
    		<span class="mdl-textfield__error">Ingrese el número</span>
    	</div>
	</div>
	
	<div class="mdl-cell mdl-cell--4-col">
    	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    		<select class="mdl-textfield__input" name="HI_iptlocalidad" id="HI_iptlocalidad">
        	{% for rsLoc in rsLocalidad %}
        	<option value="{{ rsLoc['loc_id'] }}" {% if rsLocalidadActual == rsLoc['loc_id'] %}selected="selected" {% endif %}>{{ rsLoc['loc_nombre'] }}</option>
        	{% endfor %}
    		</select>
    		<label class="mdl-textfield__label" for="HI_iptlocalidad">Localidad</label>
    		<span class="mdl-textfield__error HI_iptlocalidad">Seleccione la localidad</span>
    	</div>
	</div>
	
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="HI_iptArea" id="HI_iptArea">
				<option value="0">Seleccione...</option>
				{% for area in rsEmpresaAreas %}
				<option value="{{ area['id'] }}" {% if personaEmpresaArea['ema_id'] == area['id'] %}selected="selected" {% endif %}>{{ area['nombre'] }}</option>
				{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="HI_iptArea">Área</label>
			<span class="mdl-textfield__error HI_iptArea">Seleccione una opción</span>
		</div>
	</div>
	<p style="color:blue;">Para una correcta solución al inconveniente que deseas reportar, por favor detallanos con palabras simples e imagenes que nos permitan una rapida respuesta.</p>
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" name="HI_iptDescripcion" id="HI_iptDescripcion" rows="3"></textarea>
      <label class="mdl-textfield__label" for="HI_iptDescripcion">Detalle de la incidencia</label>
      <span class="mdl-textfield__error HI_iptDescripcion">Ingrese el detalle</span>
    </div>
	</div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
  	<p style="color: red;" id="error_HI_iptAdjunto" hidden>Es obligatorio adjuntar una imagen o documentacion detallada.</p>
    <input name="HI_iptAdjunto" id="HI_iptAdjunto" type="file" />
  </div>

  <input type="hidden" name="HI_iptArchivoNombreUpload" id="HI_iptArchivoNombreUpload" value="" />
  <input type="hidden" name="HI_iptArchivoExtUpload" id="HI_iptArchivoExtUpload" value="" />
  <input type="hidden" name="HI_iptArchivoTmp" id="HI_iptArchivoTmp" value="" />
</form>