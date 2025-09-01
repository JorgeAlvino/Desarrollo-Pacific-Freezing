{% if rsPrpOrdenPagoArchivoTxt != '' %}
<p><strong>Archivo:</strong></p>
<table class="mdl-data-table mdl-data-table-w100p-_ext">
	<tbody>
		<tr>
			<td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsPrpOrdenPagoArchivoTxt['poa_nombre_archivo'] }}</td>
			<td nowrap>
				TXT <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LO_btnDescargarArchivoTxt" data-nombre="{{ rsPrpOrdenPagoArchivoTxt['poa_nombre_archivo'] }}" data-ruta="{{ rsPrpOrdenPagoArchivoTxt['poa_dir_archivo'] }}"><i class="material-icons">file_download</i></button>
			</td>
		</tr>
	</tbody>
</table>

<script type="text/javascript">

//Descargar archivo txt
$('.LO_btnDescargarArchivoTxt').unbind('click');
$('.LO_btnDescargarArchivoTxt').click(function(e){
  e.preventDefault();
  var _nombreArchivo = $(this).data('nombre');
  var _rutaArchivo = $(this).data('ruta');
  $.fileDownload('/programacion/wsg/procesos-listado-ordenes-pago/get-archivo-txt',{ 
    data:{nombre_archivo: _nombreArchivo, ruta_archivo: _rutaArchivo},
    httpMethod: "POST"
  });
});

</script>
{% endif %}