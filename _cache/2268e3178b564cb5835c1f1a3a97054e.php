<form class="mdl-grid" name="frm" id="BP_frmDefinirEntorno" action="/main/ws/guardar-entorno-trabajo" method="post">
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet">
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        <select class="mdl-textfield__input" name="BP_iptEmpresa" id="BP_iptEmpresa">
          <?php foreach ($rsEmpresas as $empresa) { ?>
            <option value="<?= $empresa['emp_id'] ?>" <?php if ($empresa['emp_id'] == $idEmpresaEntornoTrabajo) { ?>selected<?php } ?>><?= $empresa['emp_nombre'] ?></option>
          <?php } ?>
        </select>
        <label class="mdl-textfield__label" for="BP_iptEmpresa">Empresa:</label>
        <span class="mdl-textfield__error">Seleccione una Empresa</span>
      </div>
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        <select class="mdl-textfield__input" name="BP_iptEmpresaOrganizacion" id="BP_iptEmpresaOrganizacion">
          <option value="0">Seleccione...</option>
          <?php foreach ($rsEmpresaOrganizaciones as $empresaOrganizacion) { ?>
          <option value="<?= $empresaOrganizacion['emo_id'] ?>" <?php if ($empresaOrganizacion['emo_id'] == $idEmpresaOrganizacionEntornoTrabajo) { ?>selected<?php } ?>><?= $empresaOrganizacion['emo_organizacion'] ?></option>
          <?php } ?>
        </select>
        <label class="mdl-textfield__label" for="BP_iptEmpresaOrganizacion">Almacén:</label>
        <span class="mdl-textfield__error">Seleccione un almacén</span>
      </div>
    </div>
  </div>
</form>