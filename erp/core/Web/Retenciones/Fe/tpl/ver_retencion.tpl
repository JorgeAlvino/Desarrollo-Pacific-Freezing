<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Vista Previa de Comprobante de retención
    </h4>
  </div>
  
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--8-col">
      	<h3>{{ rsEmpresa['emp_razon_social'] }}</h3>
      	<small>
      	{{ rsLocalidadPrincipal['eml_direccion'] }}
        {% if rsLocalidadSucursal != '' %}
          <br />
          Sucursal: {{ rsLocalidadSucursal['eml_direccion'] }}
        {% endif %}
				</small>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-typography--text-center">
      	<h4>R.U.C. {{ rsEmpresa['emp_ruc'] }}</h4>
      	<h4>COMPROBANTE DE RETENCIÓN</h4>
      	<h4>N° {{ rsRetencion['cre_serie'] }} - {{ rsRetencion['cre_codigo'] }}</h4>
      </div>

    	<div class="mdl-cell mdl-cell--8-col">    	
    		<p>Sr.(es): {{ rsProveedor['prv_ruc']}}</p>
        <p>RUC: {{ rsProveedor['prv_nombre'] }}</p>  
    	</div>
    	<div class="mdl-cell mdl-cell--4-col">
    		<p>Fecha Emisión: {{ rsRetencion['cre_fecha_emision_format']}}</p>
    		<p>Tipo Moneda: {{ rsTipoMoneda['tim_codigo']}}</p>
    		<p>Importe Cambio: {{ rsRetencion['cre_monto_cambio']}}</p>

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
				      <td class="mdl-data-table__cell--non-numeric">{{ item['crd_tdd_codigo'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['crd_serie'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['crd_codigo'] }}</td>
				      <td class="mdl-data-table__cell--non-numeric">{{ item['crd_fecha_emision_format'] }}</td>
				      <td>{{ item['crd_importe_bruto_soles']}}</td>
				      <td>{{ item['crd_importe_soles'] }}</td>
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
				  		<td class="mdl-data-table__cell--non-numeric" colspan="4">{{ rsRetencion['cre_importe_total_retenido_letras'] }}</td>				  		
				  		<td>{{ rsRetencion['cre_importe_total_retenido'] }}</td>
				  	</tr>
				  </tbody>
				</table>
    	</div>
      <div class="mdl-cell mdl-cell--12-col">
        {% if rsLocalidadSucursal != '' %}        
          <small>{{ rsLocalidadSucursal['eml_fct_autorizacion'] }}</small>
        {% else %}
          <small>{{ rsLocalidadPrincipal['eml_fct_autorizacion'] }}</small>
        {% endif %}
      </div>

    	<div class="mdl-cell mdl-cell--6-col">
    		<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect" id="VR_btnVolver"> <i class="material-icons">keyboard_return</i> Retornar</button>
    		
      {% if rsRetencion['cre_estado'] == 1 %}
        <button id="VR_btnImprimirRetencion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Imprimir</button>
    	{% endif %}
        <input type="hidden" name="VR_iptlinkPdf" id="VR_iptlinkPdf" value="">
        <input type="hidden" name="VR_idRetencion" id="VR_idRetencion" value="{{rsRetencion['cre_id']}}" />
    	</div>

    </div>
  </div>

</div>

<script type="text/javascript" charset="utf-8">
	var startPage = function(){
		
		$('#VR_btnVolver').click(function(e){
			e.preventDefault();
			location.href = '/#retenciones/listado-retencion';
		});

  {% if rsRetencion['cre_estado'] == 1 %}
		$('#VR_btnImprimirRetencion').click(function (e){
        e.preventDefault();
        var _idRetencion = $('#VR_idRetencion').val();
        $.ajax({
          method: 'POST',
          url: '/retenciones/ws/impresion-retencion',
          data: {idRetencion: _idRetencion}
        })
        .done(function(rsp){
          console.log(rsp.status);
          if(rsp.status == 2)
         {
            if(rsp.datos['file'] !== undefined && rsp.datos['file'] != '')
            {
              $('#VR_iptlinkPdf').val('/svc/get-file/facturacion-retenciones-print-' + rsp.datos['file'] + '//inline');                        
              
              var _linkDescargaPdf = $('#VR_iptlinkPdf').val();

              if(_linkDescargaPdf !== undefined || _linkDescargaPdf != '')
              {
                newWindow = window.open(_linkDescargaPdf, '_blank');

                if (newWindow == null || typeof(newWindow)=='undefined') {  
                  MainDialog({
                    tipo: 'alert',
                    titulo: 'Advertencia!',
                    contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="'+_linkDescargaPdf+'" target="_blank">Link de impresión</a>',
                    idDialog: '#BP_DialogAlert',
                    botones: {
                      aceptar: {
                        idAceptar: '#BP_btnDialogAceptar'
                      }
                    }
                  });                
                }
                else
                {  
                  newWindow.focus();
                }
              }
            }
            else
            {
              alert('ocurrio algo');
            }
          }
        });          
    });
  {% endif %}
  
  }
</script>