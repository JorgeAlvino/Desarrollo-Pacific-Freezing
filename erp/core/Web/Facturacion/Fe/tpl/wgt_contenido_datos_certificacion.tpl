{% if nombreArchivo != '' %}
<p><strong>Datos de Certificación:</strong></p>
<table class="mdl-data-table mdl-data-table-w100p-_ext">
	<tbody>
		<tr>
			<td class="mdl-data-table__cell--non-numeric" nowrap>{{ nombreArchivo }}</td>
			<td nowrap>
				XML <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LD_btnDescargarDocumentoXml" data-idempresa="{{ idEmpresa }}" data-name="{{ nombreArchivo }}"><i class="material-icons">file_download</i></button>
			
				ZIP <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LD_btnDescargarDocumentoZip" data-idempresa="{{ idEmpresa }}" data-name="{{ nombreArchivo }}"><i class="material-icons">file_download</i></button>
			
				PDF <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored LD_btnDescargarDocumentoPdf" data-idempresa="{{ idEmpresa }}" data-name="{{ nombreArchivo }}"><i class="material-icons">file_download</i></button>
			</td>
		</tr>
	</tbody>
</table>

<script type="text/javascript">

  //Descargar Documento Xml
  $('.LD_btnDescargarDocumentoXml').unbind('click');
  $('.LD_btnDescargarDocumentoXml').click(function(e){
    e.preventDefault();
    var _nombreXml = $(this).data('name');
    var _idEmpresa = $(this).data('idempresa');
    $.fileDownload('/facturacion/wsg/procesos-sunat/get-documento-xml',{
      data:{nombre_xml: _nombreXml, idEmpresa: _idEmpresa},
      httpMethod: "POST"
    });
  });

  //Descargar Documento Zip
  $('.LD_btnDescargarDocumentoZip').unbind('click');
  $('.LD_btnDescargarDocumentoZip').click(function(e){
    e.preventDefault();
    var _nombreXml = $(this).data('name');
    var _idEmpresa = $(this).data('idempresa');
    $.fileDownload('/facturacion/wsg/procesos-sunat/get-documento-zip',{
      data:{nombre_xml: _nombreXml, idEmpresa: _idEmpresa},
      httpMethod: "POST"
    });
  });

  //Descargar Documento PDF
  $('.LD_btnDescargarDocumentoPdf').unbind('click');
  $('.LD_btnDescargarDocumentoPdf').click(function(e){
    e.preventDefault();
    var _nombrePdf = $(this).data('name');
    var _idEmpresa = $(this).data('idempresa');
    $.fileDownload('/facturacion/wsg/procesos-sunat/get-documento-pdf',{
      data:{nombre_pdf: _nombrePdf, idEmpresa: _idEmpresa},
      httpMethod: "POST"
    });
  });
</script>
{% endif %}