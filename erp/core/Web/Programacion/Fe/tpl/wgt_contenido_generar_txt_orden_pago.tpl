<div class="mdl-grid">

	<input type="hidden" name="LO_iptIdOrdenPago" id="LO_iptIdOrdenPago" value="{{rsPrpOrdenPago['pop_id']}}" />

	<div class="mdl-cell mdl-cell--12-col">
		<h5>Orden de pago Nro: {{rsPrpOrdenPago['pop_codigo']}} </h5>
	</div>

	<div class="mdl-cell mdl-cell--12-col" id="LO_contenidoArchivoTxt">
		{{wgtContenidoArchivoTxt}}
	</div>

	<div class="mdl-cell mdl-cell--12-col  mdl-typography--text-right">
		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="LO_btnGenerarTxt" data-idordenpago="{{rsPrpOrdenPago['pop_id']}}"> <i class="material-icons">build</i> Generar TXT</button>
	</div>

</div>

<script type="text/javascript">

    $('#LO_btnGenerarTxt').unbind('click');

    $('#LO_btnGenerarTxt').click(function(e){
        e.preventDefault();

        $('#LO_contenidoArchivoTxt').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
        UpdateMDL();

        var _idOrdenPago = $(this).data('idordenpago');

        $.ajax({
            method: 'POST',
            url: '/programacion/wsg/procesos-listado-ordenes-pago/generar-txt-orden-pago',
            data: {idOrdenPago: _idOrdenPago}
        }).done(function(jsn){
            if (jsn.status == 1) {
                $('#LO_contenidoArchivoTxt').html(jsn.data);
            } else if(jsn.status == 2) {
                $('#LO_contenidoArchivoTxt').html(jsn.data);
            }
        });
    });

</script>