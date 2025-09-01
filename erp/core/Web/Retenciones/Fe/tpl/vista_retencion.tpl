<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Vista Previa de Comporbante de rentención
    </h4>
  </div>
  
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--8-col">
      	<h3>{{ rsEmpresa['emp_razon_social'] }}</h3>
      	<!--<small>
      	<dl>
				  <dt>DOM. FISCAL:</dt>
				  <dd>
				  	AV. JAVIER PRADO ESTE N° 4065 - URB. SANTA CONSTANZA SANTIAGO DE SURCO - LIMA -LIMA <br />
				  	TELF.: 437-0614 / 437-0615 / 437-0616 FAX.: 3587160
				  </dd>
				  <dt>SUCURSAL:</dt>
				  <dd>
				  	MZ. "B", LT. 4, ZONA INDUSTRIAL II, PAITA, PIURA<br />
				  	TELF.: (73)212363 / (73)213013 - FAX.: (73)511860
				  </dd>
				</dl>
				</small> -->
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
      	<h4>R.U.C. {{ rsEmpresa['emp_ruc'] }}</h4>
      	<h4>COMPROBANTE DE RETENCIÓN</h4>
      	<h4>N° {{ rsRetencion['cabecera']['serie'] }} - {{ rsRetencion['cabecera']['numero'] }}</h4>
      </div>

    	<div class="mdl-cell mdl-cell--8-col">
    		<p>Sr.(es): {{ rsProveedor['prv_nombre']}}</p>
    		<p>RUC: {{ rsProveedor['prv_ruc'] }}</p>    		
    	</div>
    	<div class="mdl-cell mdl-cell--4-col">
    		<p>Fecha Emisión: {{ rsRetencion['cabecera']['fecha_emision']}}</p>
    		<p>Tipo Moneda: {{ rsTipoMoneda['tim_codigo']}}</p>
    		<p>Importe Cambio: {{ rsRetencion['cabecera']['importe_cambio']}}</p>

    	</div>

    	<div class="mdl-cell mdl-cell--12-col">
    		<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
				  <thead>
				    <tr>
				      <th class="mdl-data-table__cell--non-numeric">TIPO</th>
				      <th class="mdl-data-table__cell--non-numeric">SERIE</th>
				      <th class="mdl-data-table__cell--non-numeric">NRO CORRELATIVO</th>
				      <th class="mdl-data-table__cell--non-numeric">FECHA EMISION</th>
				      <th class="">MONTO DEL PAGO</th>
				      <th class="">IMPORTE RETENIDO</th>
				    </tr>
				  </thead>
				  <tbody>
				  {% if listadoItems != '' %}
				    {% for item in listadoItems %}
				    <tr>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['item_documento_tipo_codigo'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['item_documento_serie'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['item_documento_numero'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['item_fecha_emision'] }}</td>
				      <td>{{ item['item_monto_bruto_soles'] }}</td>
				      <td>{{ item['item_monto_retenido_soles'] }}</td>
				    </tr>
				    {% endfor %}
				  {% else %}
				    <tr>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				      <td>---</td>
				    </tr>
				  {% endif %}
				  	<tr>
				  		<td class="mdl-data-table__cell--non-numeric">SON: </td>
				  		<td class="mdl-data-table__cell--non-numeric" colspan="4">{{ pieRetencion['total_retencion_letras'] }}</td>				  		
				  		<td>{{ pieRetencion['total_retencion'] }}</td>
				  	</tr>
				  </tbody>
				</table>
    	</div>

    	<div class="mdl-cell mdl-cell--6-col">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--colored" id="RD_btnEditarDocumento"> <i class="material-icons">mode_edit</i> Volver a editar Retención</button>
    	</div>
    	<div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
    		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnGuardarDocumento"> <i class="material-icons">save</i> Guardar Retención</button>
    	</div>

    </div>
  </div>

</div>

<script type="text/javascript" charset="utf-8">
	var startPage = function(){
		$('#RD_btnEditarDocumento').click(function(e){
			e.preventDefault();
			location.href = '/#retenciones/registro-retencion';
		});

		$('#RD_btnGuardarDocumento').click(function(e){
			e.preventDefault();
			$.ajax({
	      method: 'POST',
	      url: '/retenciones/wsg/procesos-registro-retencion/guardar-retencion',
	      data: {}
	    })
	    .done(function(jsn){
	      if(jsn.status == 2)
	      {
	      	location.href = '/#retenciones/listado-retencion';
	      }
	      else if(jsn.status == 1)
	      {
	        
	      }
	    });
		});
  }
</script>