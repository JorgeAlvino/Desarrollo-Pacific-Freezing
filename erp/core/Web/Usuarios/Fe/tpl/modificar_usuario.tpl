<form class="mdl-grid" name="frm" id="NU_frmNuevoUsuario" action="/usuarios/wsg/procesos-modificar-usuario/guardar-usuario" method="post">    
    <input type="hidden" name="NU_iptIdPersona" id="NU_iptIdPersona" value="{{ rsPersona['id'] }}" />
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Editar usuario</h4>
  </div>
    <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col">
          <h5>Datos del colaborador</h5>
        </div>
        <div class="mdl-cell mdl-cell--12-col">
          &nbsp;
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
          <i class="material-icons mdl-avatar-_ext">person</i>
        </div>
        <div class="mdl-cell mdl-cell--12-col">
          <h5 class="mdl-typography--text-center">{{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }} {{ rsPersona['apellido_materno'] }}</h5>
          <br/>
          <p><small>Tipo documento:</small> {{ rsPersona['tipo_di'] }}</p>
          <p><small>Nro documento:</small> {{ rsPersona['nro_di'] }}</p>
          <p><small>Genero:</small> {{ rsPersona['genero'] }}</p>
          <p><small>Estado civil:</small> {{ rsPersona['estado_civil'] }}</p>
          <p><small>Fecha nacimiento: </small>{{ rsPersona['fecha_nacimiento'] }}</p>
        </div>
        <div class="mdl-cell mdl-cell--12-col">
          <ul class="demo-list-three mdl-list">
          {% for empresa in rsEmpresas %}
            <li class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">       
                <span>{{ empresa['empresa'] }}</span>
                <span class="mdl-list__item-text-body">
                  <p>{{ empresa['area'] }} - {{ empresa['cargo'] }}</p>
                {% for organizacion in empresa['organizaciones'] %}
                  <p>{{ organizacion['organizacion'] }}</p>
                {% endfor %}
                </span>
              </span>
            </li>
          {% endfor %}
          </ul>
        </div>
      </div>
    </div>
    <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    	<div class="mdl-grid">    		
        <div class="mdl-cell mdl-cell--12-col">
        	<h5>Datos de acceso</h5>
        </div>
    		<div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="NU_iptUsuario" id="NU_iptUsuario" type="text" value="{{ rsUsuario['usu_usuario'] }}" disabled>
            <label class="mdl-textfield__label" for="NU_iptUsuario">Usuario:</label>
            <span class="mdl-textfield__error">Ingrese el usuario</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="NU_iptPassword" id="NU_iptPassword" type="password">
            <label class="mdl-textfield__label" for="NU_iptPassword">Contraseña:</label>
            <span class="mdl-textfield__error">Ingrese la contraseña</span>
          </div>
        </div>        
        <div class="mdl-cell mdl-cell--4-col mdl-typography--text-right">
        	<button type="submit" id="LU_btnNuevoUsuario" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">Guardar cambios</button>
        </div>
        
        <div class="mdl-cell mdl-cell--6-col">
          <h5>Lista de perfiles</h5>
          <div class="mdl-grid mdl-grid--no-spacing">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <div class="mdl-textfield mdl-js-textfield">
                <select class="mdl-textfield__input" name="NP_iptPerfil" id="NP_iptPerfil" disabled>              
                  <option value="0">Seleccione...</option>
                {% for rsPerfil in rsPerfiles %}
                  <option value="{{ rsPerfil['id'] }}" {% if rsUsuarioPerfil['idPerfil'] == rsPerfil['id'] %}selected{% endif %}>{{ rsPerfil['nombre'] }}</option>
                {% endfor %}
                </select>
                <label class="mdl-textfield__label" for="NP_iptPerfil">Perfil</label>
                <span class="mdl-textfield__error">Seleccione su perfil</span>
              </div>
            </div>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--6-col">
          <h5>Empresa / organizaciones</h5>
          <p>&nbsp;</p>
          <div class="mdl-grid mdl-grid--no-spacing">
            <div class="mdl-cell mdl-cell--12-col">
              <ul id="arbolEmpresaOrganizacion">
              {% for rsEmpresa in rsEmpresasOrganizaciones %}
                <li>
                  <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}">
                    <input type="checkbox" id="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}" name="NF_iptNodoEmpresa[]" class="mdl-checkbox__input" value="{{ rsEmpresa['id'] }}">
                    <span class="mdl-checkbox__label">{{ rsEmpresa['empresa'] }}</span>
                  </label>
                  {% if rsEmpresa['almacenes'] != '' %}
                  <ul>
                    {% for rsAlmacen in rsEmpresa['almacenes'] %}
                    <li>                
                      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}">
                        <input type="checkbox" id="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}" name="NF_iptNodoOrganizacion[{{ rsEmpresa['id'] }}][]" class="mdl-checkbox__input" value="{{ rsAlmacen['id'] }}">
                        <span class="mdl-checkbox__label">{{ rsAlmacen['almacen'] }}</span>
                      </label>
                    </li>  
                    {% endfor %}
                  </ul>
                  {% endif %}
                </li>
              {% endfor %}
              </ul>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
              <p class="mdl-color-error-_ext" id="NU_iptNodos">&nbsp;</p>
            </div>
          </div>

        </div>
    	</div>
    </div>    
  </form>

<script type="text/javascript" charset="utf-8">
	var startPage = function() {
		
    $("#arbolEmpresaOrganizacion").kendoTreeView();

    $('#NU_frmNuevoUsuario').ajaxForm({
      dataType: 'json',
      success: function (data){
      	if(data.status == 1){
      		console.log(data.error);
      		if(data.error.NU_iptNombrePersona !== undefined && data.error.NU_iptNombrePersona != '')
      		{      			
      			SetErrMDL('#NU_iptNombrePersona', true);
      		}
      		if(data.error.NU_iptUsuario !== undefined && data.error.NU_iptUsuario != '')
      		{
      			$('#NU_iptUsuario').next().next().text(data.error.NU_iptUsuario);
      			SetErrMDL('#NU_iptUsuario', false);
      		}
      		if(data.error.NU_iptPassword !== undefined && data.error.NU_iptPassword != '')
      		{
      			$('#NU_iptPassword').next('.mdl-textfield__error').text(data.error.NU_iptPassword);
      			SetErrMDL('#NU_iptPassword', false);
      		}
      	}
        else if (data.status == 2){
          location.href = '/#usuarios/listado-usuario';
        }
      }
    });
	}
</script>