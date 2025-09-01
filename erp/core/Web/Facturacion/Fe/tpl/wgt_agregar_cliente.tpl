{% if rsCliente['documento'] == '' %}
<form class="mdl-grid" name="frm" id="RD_frmAgregarCliente" action="/facturacion/wsg/procesos-registro-documento/guardar-datos-cliente" method="POST">
{% else %}
<form class="mdl-grid" name="frm" id="RD_frmAgregarCliente" action="/facturacion/wsg/procesos-modificar-documento/guardar-datos-cliente" method="POST">
{% endif %}
  <input type="hidden" name="RD_iptIdDocumento" ="RD_iptIdDocumento" value="{{ rsCliente['documento'] }}" />
  <input type="hidden" name="RD_iptIdRsCliente" id="RD_iptIdRsCliente" value="{{ rsCliente['id'] }}" />
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptEmpresaPersona" id="RD_iptEmpresaPersona" type="text" value="{{ rsCliente['cliente'] }}" {% if rsCliente['id'] > 0 %}readonly{% endif %}>
      <label class="mdl-textfield__label" for="RD_iptEmpresaPersona">Cliente</label>
      <span class="mdl-textfield__error">Seleccione el cliente</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RD_iptTipoDocumentoIdentidad" id="RD_iptTipoDocumentoIdentidad">                          
        <option value="0">Seleccione...</option>
      {% for documento in rsFctTipoDocumentoIdentidad %}
       	<option value="{{ documento['tdc_id'] }}" {%if rsCliente['tipo_documento_identidad'] == documento['tdc_id'] %}selected="selected"{%endif%}>{{ documento['tdc_descripcion'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RD_iptTipoDocumentoIdentidad">Tipo de documento</label>
      <span class="mdl-textfield__error">Seleccione el tipo</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptNroDocumentoIdentidad" id="RD_iptNroDocumentoIdentidad" type="text" value="{{ rsCliente['nro_documento_identidad'] }}" {% if rsCliente['id'] > 0 %}readonly{% endif %}>
      <label class="mdl-textfield__label" for="RD_iptNroDocumentoIdentidad">Nro Documento</label>
      <span class="mdl-textfield__error">Ingrese el número</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptEmail" id="RD_iptEmail" type="text" value="{{ rsCliente['email'] }}">
      <label class="mdl-textfield__label" for="RD_iptEmail">E-mail</label>
      <span class="mdl-textfield__error">Ingrese el E-mail</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptDireccion" id="RD_iptDireccion" type="text" value="{{ rsCliente['direccion'] }}">
      <label class="mdl-textfield__label" for="RD_iptDireccion">Dirección</label>
      <span class="mdl-textfield__error">Ingrese la dirección</span>
    </div>
  </div>
{% if rsCliente['id'] > 0 %}
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <label for="RD_iptGuardarDatos" class="mdl-switch mdl-js-switch mdl-js-ripple-effect">
      	<input type="checkbox" name="RD_iptGuardarDatos" id="RD_iptGuardarDatos" class="mdl-switch__input" value="1" {% if rsCliente['tipo'] == 1 %}checked="checked"{% endif %}>
    		<span class="mdl-switch__label">¿Desea guardar permanentemente los datos?</span>
  	  </label>
    </div>
  </div>
{% endif %}
</form>