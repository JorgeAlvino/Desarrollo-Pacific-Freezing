<form class="mdl-grid mdl-grid--no-spacing" name="frm" id="MD_frmDescuentosConfigurar" action="/pedidos/wsg/procesos-pedido-descuento/recalcular-descuentos/" method="POST">
	<input type="hidden" name="MD_idPesona" value="{{ datosPedido['prs_id'] }}" />
	<input type="hidden" name="MD_idPeriodo" value="{{ rsPeriodoSemana['pds_id'] }}" />
	<div class="mdl-cell mdl-cell--4-col">
		<small><strong>Colaborador:</strong></small>
		<p>{{ datosPedido['prs_apellido_paterno'] }} {% if datosPedido['prs_apellido_materno'] != '' %}{{ datosPedido['prs_apellido_materno'] }} {% endif %} {{ datosPedido['prs_nombres'] }}</p>
		<br/>
		<small><strong>Código:</strong></small>
		<p>{{ datosPedido['art_codigo'] }}</p>
		<small><strong>Artículo:</strong></small>
		<p>{{ datosPedido['art_nombre'] }}</p>
		<small><strong>Precio:</strong></small>
		<p>{{ datosPedido['pdd_precio'] }}</p>
		<br/>
		<small><strong>Nro. Pedido:</strong></small>
		<p>{{ datosPedido['ped_codigo'] }}</p>
		<small><strong>Desde:</strong></small>
    <p>{{ rsEmpresaOrigen['emp_nombre'] }}</p>
    <p>{{ rsEmpresaAreaOrigen['ema_area'] }}</p>
    <br />
	</div>
	<div class="mdl-cell mdl-cell--8-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<strong>Lista de descuentos por semana</strong>
			</div>
			<div class="mdl-cell mdl-cell--12-col">
		    <table class="mdl-data-table mdl-js-data-table" width="100%">
		      <thead>
		        <tr>
		          <th>
		          	{#<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="chkdSelectAll">
								  <input type="checkbox" id="chkdSelectAll" class="mdl-checkbox__input">
								</label> #}
		          </th>
		          <th class="mdl-data-table__cell--non-numeric">Semana</th>
		          <th class="mdl-data-table__cell--non-numeric">Inicio</th>
		          <th class="mdl-data-table__cell--non-numeric">Fin</th>
		          <th>Cuota</th>
		          <th>Dscto</th>
		        </tr>
		      </thead>
		      <tbody>
		      {% for itemDescuento in rsListaDescuentos %}            
		        <tr>
		          <td>
		          	{% if itemDescuento['pds_numero'] < rsPeriodoSemana['pds_numero'] %}
		          	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="itemDsctoDbld{{ itemDescuento['pdc_id'] }}">
								  <input type="checkbox" id="itemDsctoDbld{{ itemDescuento['pdc_id'] }}" class="mdl-checkbox__input" disabled>
								</label>
								{% else %}
		          	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="itemDscto{{ itemDescuento['pdc_id'] }}">
								  <input type="checkbox" id="itemDscto{{ itemDescuento['pdc_id'] }}" class="mdl-checkbox__input"  checked disabled>
								</label>
								<input type="hidden" name="MD_itemIdDscto[]" value="{{ itemDescuento['pdc_id'] }}">
								{% endif %}
		          </td>
		          <td class="mdl-data-table__cell--non-numeric">{{ itemDescuento['pds_numero'] }}</td>
		          <td>{{ itemDescuento['pds_fecha_inicio_format'] }}</td>
		          <td>{{ itemDescuento['pds_fecha_fin_format'] }}</td>
		          <td>{{ itemDescuento['pdc_nro_cuota'] }} / {{ itemDescuento['pdc_nro_cuota_total'] }}</td>
		          <td>{{ itemDescuento['pdc_monto_dscto'] }}</td>
		        </tr>
		      {% endfor %}
		      </tbody>
		    </table>
		  </div>

      <div class="mdl-cell mdl-cell--2-col">
      	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="MD_iptNroCuota" id="OA_iptNroCuota">              
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
          </select>
          <label class="mdl-textfield__label" for="MD_iptNroCuota">Nro Cuota</label>
          <span class="mdl-textfield__error">Ingrese la cantidad</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--1-offset mdl-cell--middle">
      	<button id="MD_btnRecalcularDscto" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">exposure</i> Recalcular</button>
      </div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
	
	<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
	
</form>