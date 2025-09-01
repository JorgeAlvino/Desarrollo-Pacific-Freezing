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
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptTicket" id="RD_iptTicket" type="text" value="">
    	<label class="mdl-textfield__label" for="RD_iptTicket">Ticket documento</label>
      <span class="mdl-textfield__error">Ingrese el ticket</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--6-col mdl-cell--middle mdl-typography--text-right">
		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnConsultarSunat" data-iddocumento="{{ rsFctDocumento['doc_id'] }}" {% if rsFctDocumento['doc_estado_sunat'] > 1 %} disabled{% endif %}> <i class="material-icons">send</i> Enviar Consulta</button>
	</div>
</div>

<script type="text/javascript">
	//GenerarDocumento
  $('#RD_btnConsultarSunat').unbind('click');
  $('#RD_btnConsultarSunat').click(function(e){
    e.preventDefault();
    
    $('#ED_cntXmlZipInfo').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');    
    UpdateMDL();

    var _idDocumento = $(this).data('iddocumento');

    $.ajax({
      method: 'POST',
      url: '/facturacion/ws/consultar-status-documento',
      data: {idDocumento: _idDocumento, ticket: $('#RD_iptTicket').val()}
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
      url: '/facturacion/ws/enviar-documento-xml-zip',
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