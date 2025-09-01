<div class="mdl-grid">
	<div class="mdl-cell mdl-cell--12-col">
		<h5>{{ rsFctDocumento['tdd_nombre'] }} electronica Nro: {{ rsFctDocumento['doc_dos_serie'] }} - {{ rsFctDocumento['doc_codigo'] }}</h5>
	</div>
	{#<div class="mdl-cell mdl-cell--6-col">
		Cliente: {{ rsFctDocumento['doc_cli_nombre'] }}
	</div>
	<div class="mdl-cell mdl-cell--6-col  mdl-typography--text-right">
		Monto Total: {{ rsFctDocumento['tim_simbolo'] }} {{ rsFctDocumento['doc_total'] }}
	</div> #}
	<div class="mdl-cell mdl-cell--12-col" id="ED_cntXmlZipInfo">
	{{ wgtContenidoDatosCertificacion }}
	</div>
	<div class="mdl-cell mdl-cell--12-col" id="ED_cntXmlZipSend">
	{{ wgtContenidoDatosEnvio }}
	</div>
	<div class="mdl-cell mdl-cell--6-col">
		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnEnviarXmlZip" {% if wgtContenidoDatosCertificacion == '' %}disabled{% endif %} data-iddocumento="{{ rsFctDocumento['doc_id'] }}" {% if rsFctDocumento['doc_estado_sunat'] > 1 %} disabled{% endif %}> <i class="material-icons">send</i> Enviar ZIP</button>
	</div>
	<div class="mdl-cell mdl-cell--6-col  mdl-typography--text-right">
		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnGenerarXmlZip" data-iddocumento="{{ rsFctDocumento['doc_id'] }}" {% if rsFctDocumento['doc_estado_sunat'] > 1 %} disabled{% endif %}> <i class="material-icons">build</i> Generar XML y ZIP</button>
	</div>
</div>

<script type="text/javascript">
	//GenerarDocumento
  $('#RD_btnGenerarXmlZip').unbind('click');
  $('#RD_btnGenerarXmlZip').click(function(e){
    e.preventDefault();
    
    $('#ED_cntXmlZipInfo').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');    
    UpdateMDL();

    var _idDocumento = $(this).data('iddocumento');

    $.ajax({
      method: 'POST',
      //url: '/facturacion/ws/generar-documento-xml-zip',
      url: '/facturacion/wsg/procesos-sunat/generar-documento-xml-zip',
      data: {idDocumento: _idDocumento}
    })
    .done(function(jsn){
    	if(jsn.status == 1)
      {
        $('#ED_cntXmlZipInfo').html(jsn.data);
      }
      else if(jsn.status == 2)
      {
        $('#ED_cntXmlZipInfo').html(jsn.data);        
        ClsDsblMDL('#RD_btnEnviarXmlZip', false);
      }
    });
  });

	//EnviarDocumento
  $('#RD_btnEnviarXmlZip').unbind('click');
  $('#RD_btnEnviarXmlZip').click(function(e){
    e.preventDefault();
    
    $('#ED_cntXmlZipSend').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
    UpdateMDL();

    var _idDocumento = $(this).data('iddocumento');
    $.ajax({
      method: 'POST',
      //url: '/facturacion/ws/enviar-documento-xml-zip',
      url: '/facturacion/wsg/procesos-sunat/enviar-documento-xml-zip',
      data: {idDocumento: _idDocumento}
    })
    .done(function(jsn){
    	if(jsn.status == 1)
      {
        $('#ED_cntXmlZipSend').html(jsn.data);
      }
      else if(jsn.status == 2)
      {
        $('#ED_cntXmlZipSend').html(jsn.data);
        SetDsblMDL('#RD_btnEnviarXmlZip', false);
        SetDsblMDL('#RD_btnGenerarXmlZip', false);
      }
    });
  });
</script>