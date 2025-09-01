<form class="mdl-grid" name="frm" id="NU_frmAsignarEmpresaAlmacen" action="/usuarios/wsg/procesos-listado-usuario/guardar-asiganacion-empresa-almacen" method="post">
  <input name="NU_iptIdUsuario" type="hidden" value="{{ idUsuario }}" />
  <input name="NU_iptIdPersona" type="hidden" value="{{ idPersona }}" />
	<input name="NU_iptIdEmpresaPrincipal" type="hidden" value="{{ idEmpresaPrincipal }}" />
	<div class="mdl-cell mdl-cell--12-col">
    <ul id="arbolEmpresaOrganizacion">
    {% for rsEmpresa in rsEmpresasOrganizaciones %}
      <li>
        <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}">
        <input type="checkbox" id="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}" name="NF_iptNodoEmpresa[]" class="mdl-checkbox__input list-checkbox" value="{{ rsEmpresa['id'] }}" {% if rsEmpresa['checked'] == 1 %}checked{% endif %} {% if rsEmpresa['principal'] == '1' %} disabled readonly{% endif %}>
        <span class="mdl-checkbox__label">{{ rsEmpresa['empresa'] }}</span>
      </label>
      {% if rsEmpresa['almacenes'] != '' %}
        <ul>
        {% for rsAlmacen in rsEmpresa['almacenes'] %}
          <li>                
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}">
              <input type="checkbox" data-idparent="{{ rsEmpresa['id'] }}" id="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}" name="NF_iptNodoOrganizacion[{{ rsEmpresa['id'] }}][]" class="mdl-checkbox__input" value="{{ rsAlmacen['id'] }}" {% if rsAlmacen['checked'] == 1 %}checked{% endif %} {% if rsAlmacen['tipo'] == '0' %} disabled readonly{% endif %}>
              <span class="mdl-checkbox__label">{{ rsAlmacen['almacen'] }}</span>
            </label>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresaAlmacenero{{ rsAlmacen['id'] }}">
              <input type="checkbox" id="NF_iptNodoEmpresaAlmacenero{{ rsAlmacen['id'] }}" name="NF_iptNodoOrganizacionAlmacenero[{{ rsEmpresa['id'] }}][]" class="mdl-checkbox__input" value="{{ rsAlmacen['id'] }}" {% if rsAlmacen['almacenero'] == 1 %}checked{% endif %} {% if rsAlmacen['tipo'] == '0' %} disabled readonly{% endif %}>                            
            </label>
          </li>  
        {% endfor %}
        </ul>
      {% endif %}
      </li>
    {% endfor %}
    </ul>
  </div>
</form>