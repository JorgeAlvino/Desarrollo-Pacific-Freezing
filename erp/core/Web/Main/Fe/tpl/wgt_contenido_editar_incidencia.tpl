<form class="mdl-grid" name="HI_frmEditarIncidencia" id="HI_frmEditarIncidencia" method="POST" action="/main/wsg/procesos-listado-helpdesk/actualizar-incidencia">
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="HI_iptCategoria" id="HI_iptCategoria">
        <option value="0">Seleccione...</option>
        {% for rsCategoria in rsCategorias %}
        <option value="{{ rsCategoria['hca_id'] }}" disabled>{{ rsCategoria['hca_nombre'] }}</option>
        {% if rsCategoria['sub_categorias'] != '' %}
          {% for rsSubCategoria in rsCategoria['sub_categorias'] %}
          <option value="{{ rsSubCategoria['hca_id'] }}"{% if rsIncidencia['hin_hca_id'] == rsSubCategoria['hca_id'] %} selected="selected"{% endif %}>&nbsp;&nbsp;&nbsp;{{ rsSubCategoria['hca_nombre'] }}</option>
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
        <option value="{{ rsTipo['hta_id'] }}"{% if rsIncidencia['hin_hta_id'] == rsTipo['hta_id'] %} selected="selected"{% endif %}>{{ rsTipo['hta_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="HI_iptTipoAtencion">Tipo de atención</label>
      <span class="mdl-textfield__error HI_iptTipoAtencion">Seleccione el tipo de atención</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="HI_iptNroCelular" id="HI_iptNroCelular" type="number" value="{{ rsIncidencia['hin_celular'] }}">
      <label class="mdl-textfield__label" for="HI_iptNroCelular">Nro. Celular</label>
      <span class="mdl-textfield__error">Ingrese el número</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" name="HI_iptDescripcion" id="HI_iptDescripcion" rows="3">{{ rsIncidencia['hin_descripcion'] }}</textarea>
      <label class="mdl-textfield__label" for="HI_iptDescripcion">Detalle de la incidencia</label>
      <span class="mdl-textfield__error HI_iptDescripcion">Ingrese el detalle</span>
    </div>
	</div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
    <input name="HI_iptAdjunto" id="HI_iptAdjunto" type="file" />
  </div>
{% if rsIncidencia['adjunto'] != '' %}
  <div class="mdl-cell mdl-cell--12-col" id="HI_cntListaArchivoAdjunto">
    <ul class="k-upload-files k-reset">
      <li class="k-file">
        <span class="k-file-extension-wrapper">
          <span class="k-file-extension">{{rsIncidencia['adjunto']['hia_extencion']}}</span>
          <span class="k-file-state"></span>
        </span>
        <span class="k-file-name-size-wrapper">
          <span class="k-file-name" title="{{rsIncidencia['adjunto']['hia_nombre']}}.{{rsIncidencia['adjunto']['hia_extencion']}}">{{rsIncidencia['adjunto']['hia_nombre']}}.{{rsIncidencia['adjunto']['hia_extencion']}}</span>
        </span>
        <strong class="k-upload-status">
          <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="HI_btnEliminarAdjunto" data-idadjunto="{{rsIncidencia['adjunto']['hia_id']}}"><i class="material-icons">delete</i></button>
        </strong>
      </li>
    </ul>
  </div>
{% endif %}

  <input type="hidden" name="HI_iptIdIncidencia" id="HI_iptIdIncidencia" value="{{ rsIncidencia['hin_id'] }}" />
  <input type="hidden" name="HI_iptArchivoNombreUpload" id="HI_iptArchivoNombreUpload" value="" />
  <input type="hidden" name="HI_iptArchivoExtUpload" id="HI_iptArchivoExtUpload" value="" />
  <input type="hidden" name="HI_iptArchivoTmp" id="HI_iptArchivoTmp" value="" />
</form>