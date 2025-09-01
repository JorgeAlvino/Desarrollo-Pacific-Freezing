{% if nombreArchivo != '' %}
<p><strong>Datos del Envio:</strong></p>
<table class="mdl-data-table mdl-data-table-w100p-_ext">
	<tbody>
		<tr>
			<td class="mdl-data-table__cell--non-numeric">{{ nombreArchivo }}</td>
			<td>
				ZIP <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LD_btnDescargarRespuestaZip" data-idempresa="{{ idEmpresa }}" data-name="{{ nombreArchivo }}"><i class="material-icons">file_download</i></button>
			</td>
		</tr>
		{% if datosCDR != '' %}
		<tr>
			<td class="mdl-data-table__cell--non-numeric" colspan="2">
				<p><strong>Documento:</strong> {{ datosCDR['documento'] }}</p>
				<p><strong>Código:</strong> {{ datosCDR['codigo'] }}</p>
				<p><strong>Descripción:</strong> {{ datosCDR['descripcion'] }}</p>
				{% if datosCDR['codigo'] == 0 %} {# Cuando esta correcto #}
				{% elseif datosCDR['codigo'] >= 1 and datosCDR['codigo'] <= 1999 %} {# Cuando contiene excepciones #}
					<p><strong>¿Qué hacer?:</strong> 
					Son errores graves que imposibilitan el procesamiento del archivo. En estos casos, el documento se considera como NO informado, y se deberá corregir el problema para volver a enviar el documento.
				{% elseif datosCDR['codigo'] >= 2000 and datosCDR['codigo'] <= 3999 %} {# Cuando contiene errores #}
					<p><strong>¿Qué hacer?:</strong> 
					En estos casos se procesó el documento electrónico, pero se detectaron errores que no permiten registrarlo como documento válido.
					<br />
					La numeración se considera ya utilizada, pero la factura o nota electrónica NO es válida. 
					En estos casos ya no podrá utilizar este número, y tendrá que generar un nuevo documento corrigiendo el problema que generó el error y asignar un nuevo número al documento.
					<br />
					El documento con error NO se tiene que dar de baja, esto no es necesario, pero si se tiene que anotar en el Registro de Venta como si se tratara de un comprobante anulado, es decir, con todos los valores en cero.
				</p>
				{% elseif datosCDR['codigo'] >= 4000 %} {# Cuando contiene observaciones #}
				{% endif %}
			</td>
		</tr>
		{% endif %}
	</tbody>
</table>

<script type="text/javascript">

  //Descargar Documento Zip
  $('.LD_btnDescargarRespuestaZip').unbind('click');
  $('.LD_btnDescargarRespuestaZip').click(function(e){
    e.preventDefault();
    var _nombreXml = $(this).data('name');
    var _idEmpresa = $(this).data('idempresa');
    $.fileDownload('/facturacion/wsg/procesos-sunat/get-documento-respuesta-zip',{
      data:{nombre_xml: _nombreXml, idEmpresa: _idEmpresa},
      httpMethod: "POST"
    });
  });	
</script>
{% endif %}