<div class="mdl-cell mdl-cell--4-col" id="cntDependencia{{idDependencia}}">
  <div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
      <i class="material-icons mdl-avatar-_ext">person</i>
    </div>
    <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
      <p class="mdl-typography--text-center">{{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }} {{ rsPersona['apellido_materno'] }}</p>            
    {% if rsEmpresaPrincipal != '' %}
      <div id="tte{{rsPersona['id']}}" class="icon material-icons">domain</div>
      <div class="mdl-tooltip" for="tte{{rsPersona['id']}}">
        {{ rsEmpresaPrincipal['empresa'] }}
      </div>
      <div id="tto{{rsPersona['id']}}" class="icon material-icons">account_box</div>
      <div class="mdl-tooltip" for="tto{{rsPersona['id']}}">
        {{ rsOrganizacionPrincipal['organizacion'] }} - {{ rsEmpresaPrincipal['cargo'] }}
      </div>
      <p class="mdl-typography--text-center">
        <button data-iddependencia="{{idDependencia}}" class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab AD_btnQuitarDependiente">
          <i class="material-icons">clear</i>
        </button>
      </p>
    {% endif %}
    </div>
  </div>
</div>