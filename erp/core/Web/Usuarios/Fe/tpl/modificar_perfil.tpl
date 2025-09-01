<form class="mdl-grid" name="frm" id="NF_frmNuevoPerfil" action="/usuarios/wsg/procesos-perfil/actualizar-perfil" method="POST">
  <input name="NF_iptIdPerfil" type="hidden" value="{{ rsPerfil['prf_id'] }}">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Modificar perfil</h4>
  </div>
  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Datos del perfil</h5>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="NF_iptNombrePerfil" id="NF_iptNombrePerfil" type="text" value="{{ rsPerfil['prf_nombre'] }}">
          <label class="mdl-textfield__label" for="NF_iptNombrePerfil">Nombre perfil</label>
          <span class="mdl-textfield__error">Ingrese el nombre del perfil</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="NF_iptDescripcion" id="NF_iptDescripcion" >{{ rsPerfil['prf_descripcion'] }}</textarea>
          <label class="mdl-textfield__label" for="NF_iptDescripcion">Descripción</label>
          <span class="mdl-textfield__error">Ingrese el descripción</span>
        </div>
      </div>      
    </div>
  </div>
  <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Listado de módulos</h5>
      </div>
      <div class="mdl-cell mdl-cell--8-col">
        <p>Seleccione los módulos para asignar los accesos respectivos al perfil</p>
        <ul>
        {% for rsModulo in rsModulos %}
          <li>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoMdulo{{ rsModulo['mod_id'] }}">
              <input type="checkbox" id="NF_iptNodoMdulo{{ rsModulo['mod_id'] }}" name="NF_iptNodoMdulo[]" class="mdl-checkbox__input" value="{{ rsModulo['mod_id'] }}" {% if rsModulo['selected'] == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">{{ rsModulo['mod_nombre'] }}</span>
            </label>

            {% if rsModulo['submodulo'] != '' %}
            <ul>
            {% for rsSubModulo in rsModulo['submodulo'] %}
              <li>                
                <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoMdulo{{ rsSubModulo['mod_id'] }}">
                  <input type="checkbox" id="NF_iptNodoMdulo{{ rsSubModulo['mod_id'] }}" name="NF_iptNodoMdulo[]" class="mdl-checkbox__input" value="{{ rsSubModulo['mod_id'] }}" {% if rsSubModulo['selected'] == 1 %}checked{% endif %}>
                  <span class="mdl-checkbox__label">{{ rsSubModulo['mod_nombre'] }}</span>
                </label>
              </li>
            {% endfor %}
            </ul>
            {% endif %}
          </li>
        {% endfor %}
        </ul>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-typography--text-right">
        <button type="submit" id="NF_btnNuevoPerfil" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">Actualizar perfil</button>
      </div>
    </div>
  </div>
</form>

<script type="text/javascript" charset="utf-8">
  var startPage = function() {
    $('#NF_frmNuevoPerfil').ajaxForm({
      dataType: 'json',
      success: function (data){
        if (data.status == 2){
          location.href = '/#usuarios/listado-perfil';
        }
        else if(data.status == 1)
        {
          if(data.error.NF_iptNombrePerfil !== undefined && data.error.NF_iptNombrePerfil != '')
          {
            //$('#NF_iptNombrePerfil').next('.mdl-textfield__error').text(data.error.NF_iptNombrePerfil);
            SetErrMDL('#NF_iptNombrePerfil', false);
          }
        }
      }
    });
  }
</script>