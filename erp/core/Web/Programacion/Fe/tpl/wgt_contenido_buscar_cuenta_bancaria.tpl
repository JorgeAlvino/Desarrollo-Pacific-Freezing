{% if rsDestinatarioCuentas != '' %}
<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
  <thead>
    <tr>
      <th class="mdl-data-table__cell--non-numeric">BANCO</th>
      <th class="mdl-data-table__cell--non-numeric" nowrap>T. CUENTA</th>
      <th class="mdl-data-table__cell--non-numeric" >MON</th>
      <th class="mdl-data-table__cell--non-numeric" >N. CUENTA / CCI</th>
      <th class="mdl-data-table__cell--non-numeric">&nbsp;</th>
    </tr>
  </thead>

  <tbody>
  {% for itemCuenta in rsDestinatarioCuentas %}
    <tr>
      <td class="mdl-data-table__cell--non-numeric">
	     	{% if itemCuenta['efi_id'] == 2 %}
			 	<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/bcp.png" alt="" style="margin: 0px 10px; width: 100%;">
			 	{% elseif itemCuenta['efi_id'] == 5 %}
			 	<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/bbva.png" alt="" style="margin: 0px 10px; width: 100%;">
			 	{% elseif itemCuenta['efi_id'] == 7 %}
			 	<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/interbank.png" alt="" style="margin: 0px 10px; width: 100%;">
			 	{% elseif itemCuenta['efi_id'] == 9 %}
			 	<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/scotiabank.jpg" alt="" style="margin: 0px 10px; width: 100%;">
			 	{% endif %}
      </td>

      <td class="mdl-data-table__cell--non-numeric">
        <span>{{ itemCuenta['tcu_nombre'] }}</span>
      </td>

      <td class="mdl-data-table__cell--non-numeric">
        <span>{{ itemCuenta['tim_codigo'] }}</span>
        <br>
        <span>{{ itemCuenta['loc_abreviatura'] }}</span>
      </td>

			<td class="mdl-data-table__cell--non-numeric">
        <span>
				  <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
				    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AD_iptTipoCuenta{{ itemCuenta['drc_id'] }}-1">
				      <input type="radio" id="AD_iptTipoCuenta{{ itemCuenta['drc_id'] }}-1" class="mdl-radio__button" name="AD_iptTipoCuenta{{ itemCuenta['drc_id'] }}" value="1" checked>
				      <P class="mdl-radio__label">{{ itemCuenta['ddc_numero_cuenta'] }}</P>
				    </label>
				    <br>
				   	{% if itemCuenta['drc_codigo_cuenta_interbancaria'] != '' %}
				    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AD_iptTipoCuenta{{ itemCuenta['drc_id'] }}-2">
				      <input type="radio" id="AD_iptTipoCuenta{{ itemCuenta['drc_id'] }}-2" class="mdl-radio__button" name="AD_iptTipoCuenta{{ itemCuenta['drc_id'] }}" value="2">
				      <P class="mdl-radio__label">{{ itemCuenta['drc_codigo_cuenta_interbancaria'] }}</P>
				    </label>
				   	{% endif %}
				  </div>
				</span>
      </td>

      <td class="mdl-data-table__cell--non-numeric">
      	<span class="mdl-list__item-secondary-content">
      		{% if itemCuenta['ddc_observacion'] != '' %}
				  <div id="tt{{ itemCuenta['ddc_observacion'] }}" class="icon material-icons">remove_red_eye</div>
				  <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ itemCuenta['ddc_observacion'] }}">
				  	{{ itemCuenta['ddc_observacion'] }}
				  </div>
				  {% endif %}
				  <a class="mdl-list__item-secondary-action OP_btnAdicionarCuenta" data-idcuenta = "{{ itemCuenta['ddc_id'] }}" data-identidadfinanciera = "{{ itemCuenta['efi_id'] }}" data-idtipomoneda = "{{ itemCuenta['tim_id'] }}" href="#"><i class="material-icons">add_circle_outline</i></a>
				</span>
      </td>
    </tr>
  {% endfor %}
  </tbody>
</table>
{% else %}
	<p>No hay cuentas agregadas en la empresa:</p>
{% endif %}