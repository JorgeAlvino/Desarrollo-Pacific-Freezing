<form class="mdl-grid" name="frm" id="NF_frmAsignarPermisos" action="/usuarios/ws/asignar-permisos" method="POST">
  <input type="hidden" name="AP_iptIdUsuario" value="{{rsUsuario['usu_id']}}">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Asignación de permisos</h4>
  </div>
  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Datos del usuario</h5>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        &nbsp;
      </div>
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
        <i class="material-icons mdl-avatar-_ext">person</i>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <h5 class="mdl-typography--text-center">( {{ rsUsuario['usu_usuario'] }} )</h5>
        <br />
        <h5 class="mdl-typography--text-center">{{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }} {{ rsPersona['apellido_materno'] }}</h5>
        <br />
        <p><small>Tipo documento:</small> {{ rsPersona['tipo_di'] }}</p>
        <p><small>Nro documento:</small> {{ rsPersona['nro_di'] }}</p>
        <p><small>Genero:</small> {{ rsPersona['genero'] }}</p>
        <p><small>Estado civil:</small> {{ rsPersona['estado_civil'] }}</p>
        <p><small>Fecha nacimiento: </small>{{ rsPersona['fecha_nacimiento'] }}</p>
      </div>      
    </div>
  </div>
  <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Listado de módulos</h5>
      </div>
      <div class="mdl-cell mdl-cell--5-col">
        <p>Seleccione los módulos para asignar los accesos respectivos al perfil</p>
        <ul id="arbolModulos">
        {% for rsModulo in rsModulos %}
          <li>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoMdulo{{ rsModulo['mod_id'] }}">
              <input type="checkbox" id="NF_iptNodoMdulo{{ rsModulo['mod_id'] }}" name="NF_iptNodoMdulo[]" class="mdl-checkbox__input list-checkbox" value="{{ rsModulo['mod_id'] }}" {% if rsModulo['selected'] == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">{{ rsModulo['mod_nombre'] }}</span>
            </label>

            {% if rsModulo['submodulo'] != '' %}
            <ul>
            {% for rsSubModulo in rsModulo['submodulo'] %}
              <li>                
                <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoMdulo{{ rsSubModulo['mod_id'] }}">
                  <input type="checkbox" data-idparent="{{ rsModulo['mod_id'] }}" id="NF_iptNodoMdulo{{ rsSubModulo['mod_id'] }}" name="NF_iptNodoMdulo[]" class="mdl-checkbox__input" value="{{ rsSubModulo['mod_id'] }}" {% if rsSubModulo['selected'] == 1 %}checked{% endif %}>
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
      <div class="mdl-cell mdl-cell--5-col">
        <p>Seleccione Permisos (Especiales)</p>
        <ul id="arbolModulos">
          <li>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoFormatear">
              <input type="checkbox" id="NF_iptNodoFormatear" name="NF_iptNodoFormatear" class="mdl-checkbox__input" value="1" {% if formatear == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">Formatear Documento</span>
            </label>
          </li>
          <li>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoDeshacerRetencion">
              <input type="checkbox" id="NF_iptNodoDeshacerRetencion" name="NF_iptNodoDeshacerRetencion" class="mdl-checkbox__input" value="1" {% if deshacerRetencion == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">Deshacer Retenciones</span>
            </label>
          </li>
          <li>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoDeshacerDetraccion">
              <input type="checkbox" id="NF_iptNodoDeshacerDetraccion" name="NF_iptNodoDeshacerDetraccion" class="mdl-checkbox__input" value="1" {% if deshacerDetraccion == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">Deshacer Detracciones</span>
            </label>
          </li>
          <li>
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoRetroceder">
              <input type="checkbox" id="NF_iptNodoRetroceder" name="NF_iptNodoRetroceder" class="mdl-checkbox__input" value="1" {% if retroceder == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">Retroceder Documento</span>
            </label>
          </li>
        </ul>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right">
        <button type="submit" id="NF_btnAsignarPermisos" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">Asignar permisos</button>
      </div>
    </div>
  </div>
</form>

<script type="text/javascript" charset="utf-8">
  var startPage = function() {

    $("#arbolModulos").kendoTreeView();

    $('.list-checkbox').change(function(){
      var idParent = $(this).val();

      if($(this).is(':checked'))
      {
        var listChild = $('[data-idparent="'+idParent+'"]');
        listChild.each(function(index){
          SetValMDL('#'+$(this).attr('id'),'', false);
        });
      }
      else
      {
        var listChild = $('[data-idparent="'+idParent+'"]');
        listChild.each(function(index){
          RtrMDL('#'+$(this).attr('id'));
        });
      }
    });

    $('#NF_frmAsignarPermisos').ajaxForm({
      dataType: 'json',
      success: function (data){
        if (data.status == 2){
          location.href = '/#usuarios/listado-usuario';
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