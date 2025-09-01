<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--3-col">
    <p><small>Periodo:</small></p>
		<p>{{ rsPeriodo['prd_periodo'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--3-col">
    <p><small>Semana:</small></p>
		<p>{{ rsPeriodoSemana['pds_numero'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--3-col">
    <p><small>Código:</small></p>
		<p>{{ rsSolicitudEfectivo['sef_codigo'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--3-col">
    <p><small>Fecha / Hora:</small></p>
		<p>{{ rsSolicitudEfectivo['sef_fecha_registro_format'] }} a las {{ rsSolicitudEfectivo['sef_hora_registro_format'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--3-col">
    <p><small>Creador de la solicitud:</small></p>
		<p>{{ rsPersona['prs_nombres'] }} {{ rsPersona['prs_apellido_paterno'] }} {{ rsPersona['prs_apellido_materno'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--4-col">
    <p><small>Empresa:</small></p>
		<p>{{ rsEmpresaOrigen['emp_nombre'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--3-col">
    <p><small>Área:</small></p>
		<p>{{ rsEmpresaAreaOrigen['ema_area'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--2-col">
    <p><small>Localidad:</small></p>
		<p>{{ rsLocalidades['loc_nombre'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--12-col">
    <p><small>Comentario:</small></p>
		<p>{{ rsSolicitudEfectivo['sef_comentario'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-grid">
			<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
        <thead>
          <tr>
            <th>&nbsp;</th>
            <th class="mdl-data-table__cell--non-numeric">Centro de Costo</th>
            <th class="mdl-data-table__cell--non-numeric">Motivo de solicitud</th>
            <th class="mdl-data-table__cell--non-numeric">Tipo Moneda</th>
            <th class="mdl-data-table__cell--non-numeric">Monto de solicitud</th>
          </tr>
        </thead>
    		<tbody>
      	{% for itemSolicitudEfectivo in rsSolicitudEfectivoDetalle %}
      		<tr>
	      		<td class="mdl-data-table__cell--non-numeric">-</td>
	      		<td class="mdl-data-table__cell--non-numeric">{{ itemSolicitudEfectivo['centro_costo'] }}</td>
	      		<td class="mdl-data-table__cell--non-numeric">{{ itemSolicitudEfectivo['sod_motivo'] }}</td>
	      		<td class="mdl-data-table__cell--non-numeric">{{ itemSolicitudEfectivo['tim_descripcion'] }}</td>
	      		<td class="mdl-data-table__cell--non-numeric">{{ itemSolicitudEfectivo['sod_item_precio'] }}</td>
      		</tr>
      	{% endfor %}
      	</tbody>
      </table>
		</div>
	</div>

  <div class="mdl-cell mdl-cell--6-col">
    <p><small>Atendido por:</small></p>
		<p>{{ rsPersonaRevisor['prs_nombres'] }} {{ rsPersonaRevisor['prs_apellido_paterno'] }} {{ rsPersonaRevisor['prs_apellido_materno'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--6-col">
    <p><small>Descripción de rendición:</small></p>
		<p>{{ rsRendicion['sre_descripcion'] }}</p>
  </div>
</div>