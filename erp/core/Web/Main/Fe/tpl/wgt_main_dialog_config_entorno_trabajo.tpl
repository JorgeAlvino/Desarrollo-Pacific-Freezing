<form class="mdl-grid" name="frm" id="BP_frmDefinirEntorno" action="/main/ws/guardar-entorno-trabajo" method="post">
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet">
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        <select class="mdl-textfield__input" name="BP_iptEmpresa" id="BP_iptEmpresa">
          {% for empresa in rsEmpresas %}
            <option value="{{ empresa['emp_id'] }}" {% if empresa['emp_id'] == idEmpresaEntornoTrabajo %}selected{% endif %}>{{ empresa['emp_nombre'] }}</option>
          {% endfor %}
        </select>
        <label class="mdl-textfield__label" for="BP_iptEmpresa">Empresa:</label>
        <span class="mdl-textfield__error">Seleccione una Empresa</span>
      </div>
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        <select class="mdl-textfield__input" name="BP_iptEmpresaOrganizacion" id="BP_iptEmpresaOrganizacion">
          <option value="0">Seleccione...</option>
          {% for empresaOrganizacion in rsEmpresaOrganizaciones %}
          <option value="{{ empresaOrganizacion['emo_id'] }}" {% if empresaOrganizacion['emo_id'] == idEmpresaOrganizacionEntornoTrabajo %}selected{% endif %}>{{ empresaOrganizacion['emo_organizacion'] }}</option>
          {% endfor %}
        </select>
        <label class="mdl-textfield__label" for="BP_iptEmpresaOrganizacion">Almacén:</label>
        <span class="mdl-textfield__error">Seleccione un almacén</span>
      </div>
    </div>
  </div>
</form>