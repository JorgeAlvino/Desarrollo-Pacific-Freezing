<script type="text/javascript">
  var startPage = function(){}
</script>
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">

      <div class="mdl-cell mdl-cell--6-col">
        <h4>Código de solicitud de efectivo N°: {{ rsSolicitudEfectivo['sef_codigo'] }} </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="{{ rsPedido['ped_tipo_class'] }}"><span>{{ rsSolicitudEfectivo['sef_estado_format'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Desde:</strong></small>
        <h5>{{ rsEmpresaOrigen['emp_nombre'] }}</h5>
        <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>
        <br />
        <small><strong>Hecho por:</strong></small>
        <div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{ rsUsuarioPersona['prs_nombres'] }} {{ rsUsuarioPersona['prs_apellido_paterno'] }} {{ rsUsuarioPersona['prs_apellido_materno'] }}</span>
              <span class="mdl-list__item-text-body">
                {{rsUsuarioPersona['ema_area']}} - {{rsUsuarioPersona['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>
        
        <p><small><strong>Realizado el:</strong></small></p>
        <p>{{ rsSolicitudEfectivo['sef_fecha_registro_format'] }} a las {{ rsSolicitudEfectivo['sef_hora_registro_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        {% if rsSolicitudEfectivo['sef_pds_id'] > 0 %}
          <p><small><strong>Semana de solicitud del efectivo</strong></small></p>
          <p>Semana N°: {{ rsPeriodoSemana['pds_numero'] }} (De {{ rsPeriodoSemana['pds_fecha_inicio_format'] }} al {{ rsPeriodoSemana['pds_fecha_fin_format'] }})</p>
        {% endif %}

        {%if listaPersonaAcciones is not empty %}
        <br />
        <small><strong>Acciones:</strong></small>
        <div class="mdl-list">
        {%for personaAccion in listaPersonaAcciones %}
          <div class"mdl-list">
            <div class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">
                <i class="material-icons mdl-list__item-avatar">person</i>
                <span>{{ personaAccion['prs_nombres'] }} {{ personaAccion['prs_apellido_paterno'] }} {{ personaAccion['prs_apellido_materno'] }}</span>
                <span class="mdl-list__item-text-body">
                  <small><strong>{{ personaAccion['sea_tipo_format'] }} el:</strong></small>
                  {{personaAccion['sea_fecha_registro_format']}} {{personaAccion['sea_hora_registro_format']}}
                </span>
              </span>
            </div>
          </div>  
        {%endfor%}
        </div>
        {%endif%}
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <small><strong>Comentario:</strong></small>
        <p>{{ rsSolicitudEfectivo['sef_comentario']|nl2br }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <table class="mdl-data-table mdl-js-data-table" width="100%">
          <thead>
            <tr>
            <th class="mdl-data-table__cell--non-numeric" nowrap>Tipo Moneda</th>
            <th class="mdl-data-table__cell--non-numeric" nowrap>Monto</th>
            <th class="mdl-data-table__cell--non-numeric" nowrap>Motivo</th>
            <th class="mdl-data-table__cell--non-numeric" nowrap>Centro de Costo</th>
          </thead>
          <tbody>
          {% for itemSolicitudEfectivo in rsSolicitudEfectivoDetalle %}            
            <tr>              
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemSolicitudEfectivo['tim_descripcion'] }}</td> 
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemSolicitudEfectivo['sod_item_precio'] }}</td>              
              <td class="mdl-data-table__cell--non-numeric">
                {{ itemSolicitudEfectivo['sod_motivo'] }}
                {% if itemSolicitudEfectivo['sod_comentario'] != '' %}
                  <br />
                  <small><i>{{ itemSolicitudEfectivo['sod_comentario'] }}</i></small>
                {% endif %}
              </td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemSolicitudEfectivo['centro_costo'] }}</td>
            </tr>
          {% endfor %}
          </tbody>
        </table>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
      	<button type="button" id="VS_btnVolverListado" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"> <i class="material-icons">undo</i>Volver</button>
			</div>
    </div>
  </div>

</div>

<script type="text/javascript">
  var _idSolicitud = {{ rsSolicitudEfectivo['sef_id']}};
  var startPage = function(){
    $('#VS_btnVolverListado').click(function(e){
      e.preventDefault();
      location.href = '/#solicitudes/listado-solicitudes-efectivo';
    });

    $('#VS_btnEditarServicio').click(function(e){
      e.preventDefault();
      location.href = '/#solicitudes/modificar-solicitud-efectivo/' + _idServicio;
    });
  }
</script>