<form class="mdl-grid" name="HC_frmEditarCategoria" id="HC_frmEditarCategoria" method="POST" action="/helpdesk/wsg/procesos-listado-categoria/actualizar-categoria">
	<input type="hidden" name="HC_iptIdCategoria" value="{{ rsCategoria['hca_id'] }}">
  <div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="HC_iptCategoriaPadre" id="HC_iptCategoriaPadre">
        <option value="0">Seleccione...</option>
        {% for rsItem in rsCategorias %}
        <option value="{{ rsItem['hca_id'] }}"{% if rsItem['hca_id'] == rsCategoria['hca_padre'] %} selected="selected"{% endif %}>{{ rsItem['hca_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="HC_iptCategoriaPadre">Categoría padre</label>
      <span class="mdl-textfield__error HC_iptCategoriaPadre">Seleccione una categoría</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="HC_iptCategoria" id="HC_iptCategoria" value="{{ rsCategoria['hca_nombre'] }}">
      <label class="mdl-textfield__label" for="HC_iptCategoria">Caregoría</label>
      <span class="mdl-textfield__error">Ingrese la categoría</span>
    </div>
	</div>
</form>