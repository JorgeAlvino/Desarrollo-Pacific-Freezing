<form class="mdl-grid" name="HC_frmNuevaCategoria" id="HC_frmNuevaCategoria" method="POST" action="/helpdesk/wsg/procesos-listado-categoria/guardar-categoria">
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="HC_iptCategoriaPadre" id="HC_iptCategoriaPadre">
        <option value="0">Seleccione...</option>
        {% for rsCategoria in rsCategorias %}
        <option value="{{ rsCategoria['hca_id'] }}">{{ rsCategoria['hca_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="HC_iptCategoriaPadre">Categoría padre</label>
      <span class="mdl-textfield__error HC_iptCategoriaPadre">Seleccione una categoría</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="HC_iptCategoria" id="HC_iptCategoria" value="">
      <label class="mdl-textfield__label" for="HC_iptCategoria">Caregoría</label>
      <span class="mdl-textfield__error">Ingrese la categoría</span>
    </div>
	</div>
</form>