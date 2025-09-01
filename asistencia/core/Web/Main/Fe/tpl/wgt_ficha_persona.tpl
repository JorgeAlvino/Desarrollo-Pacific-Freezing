{%if datosPersona != ''%}

  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
      {% if datosPersona['persona_foto'] == 1 %}
        {#<i class="material-icons mdl-avatar-xlarge-_ext" style="background: url({{ constant('PRINCIPAL_WEB_ROOT') }}/svc/img/x260/fotoperfil_foto-{{datosPersona['persona_id']}}.png) center center;"></i>#}
        <i class="material-icons mdl-avatar-img-xlarge-_ext "><img src="{{ constant('PRINCIPAL_WEB_ROOT') }}/svc/img/x260/fotoperfil_foto-{{datosPersona['persona_id']}}.png" alt="" style="width: 100%; height: auto;" /></i>
      {% else %}
        <i class="material-icons mdl-avatar-xlarge-_ext">person</i>
      {% endif %}
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <p>Apellido Paterno:</p>
        <p class="mdl-input-assistant-readonly-_ext" id="IP_iptApellidoPaternoRO">{{datosPersona['persona_apellido_paterno']}}</p>
        <p>Apellido Materno:</p>
        <p class="mdl-input-assistant-readonly-_ext" id="IP_iptApellidoMaternoRO">{{datosPersona['persona_apellido_materno']}}</p>
        <p>Nombres:</p>
        <p class="mdl-input-assistant-readonly-_ext" id="IP_iptNombresRO">{{datosPersona['persona_nombre']}}</p>
        <p>DNI:</p>
        <p class="mdl-input-assistant-readonly-_ext" id="IP_iptDniRO">{{datosPersona['persona_dni']}}</p>
      </div>                    
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
        <p class="mdl-input-assistant-status-_ext {{ datosPersona['persona_estado_class'] }}" id="IP_iptEstadoRO">{{datosPersona['persona_estado_texto']}}</p>
      </div>
    </div>
  </div>
{% else %}
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <i class="material-icons mdl-avatar-xlarge-_ext">person</i>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <p>Apellido Paterno:</p>
        <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptApellidoPaternoRO">&nbsp;</p>
        <p>Apellido Materno:</p>
        <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptApellidoMaternoRO">&nbsp;</p>
        <p>Nombres:</p>
        <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptNombresRO">&nbsp;</p>
        <p>DNI:</p>
        <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptDniRO">&nbsp;</p>
      </div>                    
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
        <p class="mdl-input-assistant-status-_ext" id="IP_iptEstadoRO">&nbsp;</p>
      </div>
    </div>
  </div>
{% endif %}