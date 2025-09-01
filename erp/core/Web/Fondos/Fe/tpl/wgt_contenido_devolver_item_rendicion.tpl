<form class="mdl-grid" name="MR_frmDevolverItemRendicion" id="MR_frmDevolverItemRendicion" action="/fondos/wsg/procesos-modificar-rendicion/devolver-item-rendicion" method="post">
	
	<input type="hidden" name="MR_iptIdItemRendicion" id="MR_iptIdItemRendicion" value="{{ idItemRendicion }}" />

	<div class="mdl-cell mdl-cell--6-col">
  	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
			<input class="mdl-textfield__input" type="text" name="MR_iptMontoDevuelto" id="MR_iptMontoDevuelto" value="{{ rsRendicionDetalle['frd_monto_devuelto'] }}"/>
			<label class="mdl-textfield__label" for="MR_iptMontoDevuelto">Monto devuelto</label>
			<span class="mdl-textfield__error">Ingrese monto entregado</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col">
  	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
			<textarea class="mdl-textfield__input" type="text" rows= "3"  name="MR_iptComentarioDevuelto" id="MR_iptComentarioDevuelto" >{{ rsRendicionDetalle['frd_comentario_devuelto'] }}</textarea>
			<label class="mdl-textfield__label" for="MR_iptComentarioDevuelto">Comentario adicional</label>
			<span class="mdl-textfield__error">Ingrese un comentario</span>
		</div>
	</div>
  
</form>