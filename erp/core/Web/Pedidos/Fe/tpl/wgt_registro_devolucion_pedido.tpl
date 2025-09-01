<form name="frm" id="Evt_FormRegistroDevolucionPedido" action="/pedidos/wsg/procesos-devolucion-pedido/registro-devolucion" method="post">
	
	<div class="mdl-grid">
		
		<div class="mdl-cell mdl-cell--6-col">
			
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
				<input class="mdl-textfield__input" type="text" id="pedido" name="pedido">
				<label class="mdl-textfield__label" for="pedido" id="label-pedido">Codigo del Pedido</label>
				<span class="mdl-textfield__error" id="error-pedido">!Campo vacio! Porfavor ingresar codigo.</span>
			</div>
			<button class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab mdl-button--colored" id="btn_Search">
				<i class="material-icons">search</i>
			</button>
			<div class="mdl-spinner mdl-js-spinner" id="loading"></div>
		</div>
		
		<div class="mdl-cell mdl-cell--6-col">
			<h3>Pedido N°:</h3>
			<input type="hidden" id="id_pedido" name="id_pedido">
		</div>
		<div class="mdl-cell mdl-cell--6-col">
			<h5>Documentos a subir:</h5>
			<input name="NI_fileAdjunto" id="NI_fileAdjunto" type="file" />
			
			<input type="hidden" name="NI_fileArchivoNombreUpload" id="NI_fileArchivoNombreUpload" value="" />
			<input type="hidden" name="NI_fileArchivoExtUpload" id="NI_fileArchivoExtUpload" value="" />
			<input type="hidden" name="NI_fileArchivoTmp" id="NI_fileArchivoTmp" value="" />
		</div>
		<div class="mdl-cell mdl-cell--12-col">
			<p id="error" hidden style="color: red;">Error</p>
			<table class="mdl-data-table mdl-js-data-table" width="100%">
				<thead>
					<tr>
						<th class="mdl-data-table__cell--non-numeric">Código</th>
						<th class="mdl-data-table__cell--non-numeric">Producto</th>
						<th class="mdl-data-table__cell--non-numeric">U.Medida</th><th class="mdl-data-table__cell--non-numeric">C.Costo</th>
						<th class="mdl-data-table__cell--non-numeric">Solicitado</th>
						{#<th class="mdl-data-table__cell--non-numeric">Descontar</th>
						<th>Cuota</th>#}
						<th class="mdl-data-table__cell--non-numeric">Atentido</th>
						<th class="mdl-data-table__cell--non-numeric">Stock</th>
						<th class="mdl-data-table__cell--non-numeric">Devuelto</th>
						<th class="mdl-data-table__cell--non-numeric">Devolución</th>
					</tr>
				</thead>
				<tbody id="tbody">
					
				</tbody>
			</table>
		</div>
	</div>
</form>


<script type="text/javascript" charset="utf-8">


//------------------------------------------------------------------------------------------------------------------//

$('#btn_Search').click(function(e) {
	e.preventDefault();
	$("#loading").addClass('is-active');
	datos($("#pedido").val());
});

function datos(code){
	
	var codigo_ = code;
	
	
	if(codigo_ == ''){
		$("#BP_btnDialogPromptXlargeActualizar").attr('disabled',true);
		$("#error-pedido").text('!Campo vacio! Porfavor ingresar codigo.');
		SetErrMDL('#pedido', false);
		$("#tbody tr").remove();
		$("h3").text('Pedido N°: ');
		$("#loading").removeClass('is-active');
	}else{
		
		$.ajax({
			method: 'POST',
			url: '/pedidos/wsg/procesos-devolucion-pedido/obtener-datos',
			data: { codigo: codigo_ }
			
		}).done(function(jsn) { 
			
			if(jsn.status == 1){
				
				$("#BP_btnDialogPromptXlargeActualizar").attr('disabled',true);
				
				$("#error-pedido").text(jsn.error);
				$("#error").attr('hidden',false);
                $("#error").text(jsn.error);
				$("#tbody tr").remove();
				$("h3").text('Pedido N°: ');
				SetErrMDL('#pedido', false);
				
			}
			
			if(jsn.status == 2){
				
				$("#tbody tr").remove();
				for(var x = 0; x < jsn.pedidoDetalle.length; x++){
				
					var lista = '<tr>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].articulo_codigo+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].articulo_nombre+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].articulo_medida+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].articulo_precio+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].det_atender+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].det_atendido+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].articulo_disponible+'</td>'
									+'<td class="mdl-data-table__cell--non-numeric">'+jsn.pedidoDetalle[x].det_cantidad_devolucion+'</td>';
									
									if((jsn.pedidoDetalle[x].det_atendido - jsn.pedidoDetalle[x].det_cantidad_devolucion) != 0.0000 && jsn.pedidoDetalle[x].det_cantidad_devolucion != null){
										lista = lista + '<td class="mdl-data-table__cell--non-numeric"><div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext"><input class="mdl-textfield__input" type="text" id="'+jsn.pedidoDetalle[x].det_id+'" name="pedidoDetalle['+jsn.pedidoDetalle[x].det_id+']['+(jsn.pedidoDetalle[x].det_atendido - jsn.pedidoDetalle[x].det_cantidad_devolucion)+']" autocomplete="false" onkeyup="keyup($(this))" onclick="SetValMDL($(this),$(this).val())"><label class="mdl-textfield__label" for="'+jsn.pedidoDetalle[x].det_id+'">Cantidad a devolver</label><span class="mdl-textfield__error" id="error-'+jsn.pedidoDetalle[x].det_id+'">error</span></div></td></tr>';
									}else{
										lista = lista + '<td class="mdl-data-table__cell--non-numeric">---</td></tr>';
									}

						$("#tbody").append(lista);			
				}
				
				$("#id_pedido").val(jsn.pedido.ped_id);
				$("h3").text('Pedido N°: '+jsn.pedido.ped_codigo);
				$("#BP_btnDialogPromptXlargeActualizar").attr('disabled',false);
				$("#error").attr('hidden',true);
			}
			
			$("#loading").removeClass('is-active');
			
		});
	}
}

function keyup(input){

let string = input.val();
input.val(string.replace(/[^0-9.]/g, '').replace(/,/g, ','));

}

var _fileArchivoNombreUpload = [];
var _fileArchivoExtUpload = [];
var _fileArchivoTmp = [];

$("#NI_fileAdjunto").kendoUpload({
	async: {
		saveUrl: "/pedidos/wsg/procesos-devolucion-pedido/cargar-adjunto-item/",
		autoUpload: true
	},
	multiple: true,
	showFileList: true,
	localization: {
		select: 'Subir archivo'
	},
	select: function(e) {},
	success: function(e) {
		if(e.XMLHttpRequest['response'] != '')
		{
			jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
			
			_fileArchivoNombreUpload.push(jsnFileName['nombre']);
			_fileArchivoExtUpload.push(jsnFileName['extencion']);
			_fileArchivoTmp.push(jsnFileName['file']);
			
			$('#NI_fileArchivoNombreUpload').val(_fileArchivoNombreUpload);
			$('#NI_fileArchivoExtUpload').val(_fileArchivoExtUpload);
			$('#NI_fileArchivoTmp').val(_fileArchivoTmp);

		}
	}
});
    
//------------------------------------------------------------------------------------------------------------------------------------------------//    

    
    
    

</script>