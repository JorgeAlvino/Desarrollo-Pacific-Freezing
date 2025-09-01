{% if rsDocumentoCuentas != '' %}
	{% for itemCuenta in rsDocumentoCuentas %}
	<div class="card card__light--green">
		<div class="media media--80x80 float-right">
			<img class="img-space" src="{{ itemCuenta['efi_url_imagen'] }}" alt="" width="50">
		</div>
		<div class="primary-title">
			<div class="primary-text">{{ itemCuenta['efi_nombre_legal'] }}</div>
			<div class="secondary-text">{{ itemCuenta['efi_nombre_comercial'] }}</div>
		</div>
		{% if itemCuenta['dre_tipo'] == 2 %}
		<div class="supporting-text"><strong>CCI</strong>: {{ itemCuenta['drc_codigo_cuenta_interbancaria'] }}</div>
		{% else %}
		<div class="supporting-text">
			{% if itemCuenta['drc_numero_cuenta'] == '' %}
			<strong> No tiene número de cuenta </strong>
			{% else %}
			<strong>Nro. Cta.</strong>: {{ itemCuenta['drc_numero_cuenta'] }}
			{% endif %}
		</div>
		{% endif %}
		{% if tipoUsuario == constant("ID_USUARIO_GERENCIAL") or tipoUsuario == constant("ID_USUARIO_FINANCIERO") %}
		<div class="actions">
			<div class="action-icons">
				<i class="material-icons action-icon DA_btnQuitarCuenta" role="button" data-id="{{ itemCuenta['dre_id'] }}" title="Quitar la cuenta asignada">remove_circle_outline</i>
				<i class="material-icons action-icon DA_btnEditarCuenta" role="button" data-id="{{ itemCuenta['dre_id'] }}" title="Editar esta cuenta">edit</i>
				<i class="material-icons action-icon DA_btnEliminarCuenta" role="button" data-id="{{ itemCuenta['dre_id'] }}" title="Eliminar la cuenta">delete</i>
			</div>
		</div>
		{% endif %}
	</div>
	{% endfor %}
{% else %}
	<p>No hay cuentas agregadas al documento:</p>
{% endif %}