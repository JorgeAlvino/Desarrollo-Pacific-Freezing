<form class="mdl-grid" name="LO_frmEditarVoucherOrdenPago" id="LO_frmEditarVoucherOrdenPago" action="/programacion/wsg/procesos-listado-ordenes-pago/editar-voucher" method="POST">
	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid">

			<input type="hidden" name="LO_iptIdVoucher" id="LO_iptIdVoucher" value="{{ idVoucher }}" />

			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="LO_iptEditCodigoVoucher" id="LO_iptEditCodigoVoucher" type="text" value="{{ rsPrpOrdenPagoArchivo['poa_codigo'] }}">
					<label class="mdl-textfield__label" for="LO_iptEditCodigoVoucher">Código voucher</label>
					<span class="mdl-textfield__error">Ingrese el código</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows= "3"  name="LO_iptEditObservacion" id="LO_iptEditObservacion">{{ rsPrpOrdenPagoArchivo['poa_observacion'] }}</textarea>
					<label class="mdl-textfield__label" for="LO_iptEditObservacion">Observaciones</label>
					<span class="mdl-textfield__error">Ingrese la observación</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input name="LO_iptArchivo" id="LO_iptArchivo" type="file"/>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<table class="mdl-data-table mdl-js-data-table" width="100%" id="contenidoArchivosCargados">
					{{ listadoVouchersCargados }}
				</table>
			</div>
		</div>
	</div>
</form>

<script type="text/javascript" charset="utf-8">

	var _idOrdenPago = "{{ rsPrpOrdenPagoArchivo['poa_pop_id'] }}";

	$("#LO_iptArchivo").kendoUpload({
		async: {
			saveUrl: "/programacion/wsg/procesos-listado-ordenes-pago/cargar-voucher/",
			removeUrl: "/programacion/wsg/procesos-listado-ordenes-pago/remover-voucher/",
			autoUpload: true
		},
		multiple: false,
		showFileList: false,
		localization: {
			select: "Seleccione el nuevo voucher"
		},
		select: function(e){
			$.each(e.files, function(index,value){
				if(value.extension != '.pdf' && value.extension != '.PDF' && value.extension != '.png' && value.extension != '.PNG' && value.extension != '.jpg' && value.extension != '.JPG')
				{
					MainDialog({
						tipo: 'alert',
						titulo: 'Advertencia!',
						contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .png o .jpg',
						idDialog: '#BP_DialogAlert',
						botones: {
							aceptar: {
								idAceptar: '#BP_btnDialogAceptar',
								click: function(){
									console.log('hizo click en aceptar');
								}            
							} 
						}
					});
					e.preventDefault();
					return false;
				}
			});
		},
		success: function (e){        
			$('#contenidoArchivosCargados').load('/programacion/wsg/procesos-listado-ordenes-pago/contenido-listado-vouchers-cargados', {idOrdenPago: _idOrdenPago});
		}
	});

	$(document).on('click', '.VO_btnBorrarArchivo', function(e){
		e.preventDefault();

		var _archivo = $(this).data('nombrearchivo');

		MainDialog({
			tipo: 'confirm',
			titulo: '¡Confirmar!',
			contenido: 'Esta por eliminar el archivo: .¿Desea continuar?',
			idDialog: '#BP_DialogConfirm',
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogConfirmar',
					click: function(){
						$.ajax({
							method: 'POST',
							url: '/programacion/wsg/procesos-listado-ordenes-pago/borrar-voucher',
							data: {archivo: _archivo}
						})
						.done(function(jsn){
							$('#contenidoArchivosCargados').load('/programacion/wsg/procesos-listado-ordenes-pago/contenido-listado-vouchers-cargados', {idOrdenPago: _idOrdenPago});
						});
					}
				},
				cancelar: {
					idCancelar: '#BP_btnDialogCancelar'
				}
			}
		});
	});

</script>