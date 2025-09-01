<div id="OA_dialogContentSelectColaborador">

  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    <input class="mdl-textfield__input search" name="OA_iptBuscarColaborador" id="OA_iptBuscarColaborador">
    <label class="mdl-textfield__label" for="OA_iptBuscarColaborador">Buscar Colaborador</label>
    <span class="mdl-textfield__error">Input is not a number!</span>
  </div>

  {% if rsPersonas != '' %}
    <ul class="demo-list-two mdl-list list">
    {% for itemPersona in rsPersonas %}
      <li class="mdl-list__item mdl-list__item--two-line">
        <span class="mdl-list__item-primary-content">
          <i class="material-icons mdl-list__item-avatar">person</i>
          <span class="nombre">{{ itemPersona['prs_nombres'] }} {{ itemPersona['prs_apellido_paterno'] }} {{ itemPersona['prs_apellido_materno'] }} <small>DNI: {{ itemPersona['prs_doi_numero'] }}</small></span>          
          <span class="mdl-list__item-sub-title dni">{{ itemPersona['ema_area'] }} / {{ itemPersona['etr_tipo_trabajador'] }} - {{ itemPersona['emc_cargo'] }}</span>
        </span>
        <span class="mdl-list__item-secondary-content">
          <a class="mdl-list__item-secondary-action OA_btnSelectColaborador" data-id="{{ itemPersona['prs_id'] }}" data-nombres="{{ itemPersona['prs_nombres'] }} {{ itemPersona['prs_apellido_paterno'] }} {{ itemPersona['prs_apellido_materno'] }}" data-dni="{{ itemPersona['prs_doi_numero'] }}" data-idarea="{{ itemPersona['ema_id'] }}" data-area="{{ itemPersona['ema_area'] }}" data-cargo="{{ itemPersona['emc_cargo'] }}" href="#"><i class="material-icons">person_add</i></a>
        </span>
      </li>
    {% endfor %}
    </ul>
  {% else %}
    <div>No hay colaboradores con las caracteristicas de filtrado.</div>
  {% endif %}
</div>
