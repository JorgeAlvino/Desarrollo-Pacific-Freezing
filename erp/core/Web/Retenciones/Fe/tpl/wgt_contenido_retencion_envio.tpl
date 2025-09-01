
<table class="mdl-data-table mdl-data-table-w100p-_ext">
	<tbody>
		<tr>
			<td class="mdl-data-table__cell--non-numeric">{{ rsFctRetencionEnvio['crn_nombre_formato'] }}</td>
			<td>
				TXT <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LD_btnDescargarDocumentoTxt" data-name="{{ rsFctRetencionEnvio['crn_nombre_formato'] }}"><i class="material-icons">file_download</i></button>
			</td>
			<td>
				ZIP <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LD_btnDescargarDocumentoZip" data-name="{{ rsFctRetencionEnvio['crn_nombre_formato'] }}"><i class="material-icons">file_download</i></button>
			</td>
		</tr>
	</tbody>
</table>
<script type="text/javascript">

  //Descargar Documento Xml
  $('.LD_btnDescargarDocumentoTxt').unbind('click');
  $('.LD_btnDescargarDocumentoTxt').click(function(e){
    e.preventDefault();
    var _nombreTxt = $(this).data('name');
    $.fileDownload('/facturacion/ws/get-retencion-txt',{
      data:{nombre_txt: _nombreTxt},
      httpMethod: "POST"
    });
  });

  //Descargar Documento Zip
  $('.LD_btnDescargarDocumentoZip').unbind('click');
  $('.LD_btnDescargarDocumentoZip').click(function(e){
    e.preventDefault();
    var _nombreZip = $(this).data('name');
    $.fileDownload('/facturacion/ws/get-retencion-zip',{
      data:{nombre_zip: _nombreZip},
      httpMethod: "POST"
    });
  }); 
</script>