<form class="mdl-grid mdl-grid--no-spacing" id="LC_frmConfiguracionListadoColaborador" action="/pedidos/ws/guardar-configuracion-listado-colaborador" method="POST">
  <input type="hidden" name="LC_iptTipoConfiguracion" value="{{ tipo }}">
	<input type="hidden" name="LC_iptOrigenConfiguracion" value="{{ origen }}">
{% if origen != 'SA_' %}
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroEstado-1">
        <input type="radio" id="LC_iptFiltroEstado-1" class="mdl-radio__button" name="LC_iptFiltroEstado" value="0" {% if valFiltroEstado == 0 %}checked{% endif %}>
        <span class="mdl-radio__label">Todos</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroEstado-2">
        <input type="radio" id="LC_iptFiltroEstado-2" class="mdl-radio__button" name="LC_iptFiltroEstado" value="1" {% if valFiltroEstado == 1 %}checked{% endif %}>
        <span class="mdl-radio__label">Activos</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroEstado-3">
        <input type="radio" id="LC_iptFiltroEstado-3" class="mdl-radio__button" name="LC_iptFiltroEstado" value="2" {% if valFiltroEstado == 2 %}checked{% endif %}>
        <span class="mdl-radio__label">De baja</span>
      </label>
      <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="LC_iptFiltroEstado">Filtrar por estado:</label>
      <span class="mdl-textfield__error">Input is not a number!</span>          
  	</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroCituacion-1">
        <input type="radio" id="LC_iptFiltroCituacion-1" class="mdl-radio__button" name="LC_iptFiltroCituacion" value="-1" {% if valFiltroSituacion == '-1' %}checked{% endif %}>
        <span class="mdl-radio__label">Todos</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroCituacion-2">
        <input type="radio" id="LC_iptFiltroCituacion-2" class="mdl-radio__button" name="LC_iptFiltroCituacion" value="0" {% if valFiltroSituacion == 0 %}checked{% endif %}>
        <span class="mdl-radio__label">En prueba</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroCituacion-3">
        <input type="radio" id="LC_iptFiltroCituacion-3" class="mdl-radio__button" name="LC_iptFiltroCituacion" value="1" {% if valFiltroSituacion == 1 %}checked{% endif %}>
        <span class="mdl-radio__label">Situación 1</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptFiltroCituacion-4">
        <input type="radio" id="LC_iptFiltroCituacion-4" class="mdl-radio__button" name="LC_iptFiltroCituacion" value="2" {% if valFiltroSituacion == 2 %}checked{% endif %}>
        <span class="mdl-radio__label">Imprimir</span>
      </label>
      <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="LC_iptFiltroCituacion">Filtrar por Situacion:</label>
      <span class="mdl-textfield__error">Input is not a number!</span>          
  	</div>
	</div>
{% endif %}

	<div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-focused">
      <select class="mdl-textfield__input" name="LC_iptFiltroTipoTrabajador[]" id="LC_iptFiltroTipoTrabajador" multiple="multiple">
      {% for itemTipoTrabajador in rsEmpresaTipoTrabajadores %}
      	<option value="{{ itemTipoTrabajador['id'] }}" {{ itemTipoTrabajador['selected'] }}>{{ itemTipoTrabajador['nombre'] }}</option>
      {% endfor %}              
      </select>
      <label class="mdl-textfield__label" for="LC_iptFiltroTipoTrabajador">Filtro tipo trabajador</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="LC_iptIncluirEmpresas">
        <input type="checkbox" id="LC_iptIncluirEmpresas" name="LC_iptIncluirEmpresas" class="mdl-checkbox__input" value="1" {% if valFiltroIncluirEmpresas == 1 %}checked{% endif %}>
        <span class="mdl-checkbox__label">Incluir busqueda en todas las empresas</span>
        <span class="mdl-textfield__error">Seleccione la opción</span>
      </label>
    </div>
  </div>
</form>