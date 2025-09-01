<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--8-col mdl-cell--3-col-tablet mdl-cell--4-col-phone">
        <p><strong><small>Empresa</small></strong><br />{{ rsEmpresa['emp_razon_social'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <p><strong><small>Fecha de envio</small></strong><br />{{ rsFctRetencionEnvio['crn_fecha_envio_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <table class="mdl-data-table mdl-data-table-w100p-_ext">
          <thead>
            <tr>
              <th class="mdl-data-table__cell--non-numeric">Nombre del archivo</th>
              <th colspan="2">Fotmatos de descarga</th>
            </tr>
          </thead>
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
      </div>
    </div>
  </div>
</div>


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