<form class="mdl-grid" name="AC_frmEditarOrden" id="AC_frmEditarOrden" action="/documentos/wsg/procesos-listado-documento-cuota/editar-semana-orden" method="POST">
	
	<input type="hidden" name="AC_iptIdOrden" value="{{ rsDcnDocumentoOrdenPago['op_id'] }}">
	
	<div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaProgramacion" id="RD_iptFechaProgramacion" type="text">
          <label class="mdl-textfield__label" for="RD_iptFechaProgramacion">Fecha de programación</label>
          <span class="mdl-textfield__error">Ingrese fecha de programación</span>
        </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col" id="RD_InfoSemPro">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptSemPro" id="RD_iptSemPro" type="text" disabled>
          <label class="mdl-textfield__label" for="RD_iptSemPro">Semana de Programación</label>
        </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col" id="RD_InfoAlertaSemana" style="display: none;">
    	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    		<div id="RD_iptAlertaSemana" style="color:red;"><strong><i class="bell outline icon"></i>ALERTA! La semana de programación se encuentra en la semana actual</strong></div>
    	</div>
    </div>


</form>

<script type="text/javascript">

	$(document).ready(function() {
		
		$('#RD_iptFechaProgramacion').kendoDatePicker({
			culture: "es-PE",
			format: "dd/MM/yyyy",
			timeFormat: "HH:mm",
			change: function(){
				SetKdDtMDL('#RD_iptFechaProgramacion');
				ClsErrMDL('#RD_iptFechaProgramacion');
			},
			open: function(e) {
				ClsErrMDL('#RD_iptFechaProgramacion', true, true);
			}
		});
		
		$('#RD_iptFechaProgramacion').change(function(){
			
			var _DA_iptFechaVencimiento = $('#RD_iptFechaProgramacion').val();
			var _fecha = $('#RD_iptFechaProgramacion').val();
			
			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-datos-adicionales-documento/validar-fecha',
				data: {
					DA_iptFechaVencimiento: _DA_iptFechaVencimiento,
				}
			})
			.done(function(jsn){
				if(jsn.status == 2)
				{
					$('#RD_InfoAlertaSemana').fadeIn();
				}
				else
				{
					$('#RD_InfoAlertaSemana').fadeOut();
				}
			});
			
			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-registro-documento/ver-semana',
				data: {fecha: _fecha}
			})
			.done(function(jsn){
				if(jsn.status == 1)
				{
					if(jsn.error != '')
					{
						$('.RD_iptSemPro').html(jsn.error);
						SetErrMDL('#RD_iptSemPro', false);
					}
				}
				if(jsn.status == 2)
				{
					if(jsn.data != '')
					{
						SetValMDL('#RD_iptSemPro', jsn.data);
					}
				}
			});
			
		});
		
	});
</script>