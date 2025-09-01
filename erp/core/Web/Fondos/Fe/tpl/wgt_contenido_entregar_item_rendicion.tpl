<form class="mdl-grid" name="MR_frmEntregarItemRendicion" id="MR_frmEntregarItemRendicion" action="/fondos/wsg/procesos-modificar-rendicion/entregar-item-rendicion" method="post">
	
	<input type="hidden" name="MR_iptIdItemRendicion" id="MR_iptIdItemRendicion" value="{{ idItemRendicion }}" />

	<div class="mdl-cell mdl-cell--6-col">
  	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
			<input class="mdl-textfield__input" type="text" name="MR_iptMontoEntregado" id="MR_iptMontoEntregado" value="{{ rsRendicionDetalle['frd_monto_entregado'] }}"/>
			<label class="mdl-textfield__label" for="MR_iptMontoEntregado">Monto entregado</label>
			<span class="mdl-textfield__error">Ingrese monto entregado</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col">
  	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
			<textarea class="mdl-textfield__input" type="text" rows= "3"  name="MR_iptComentarioEntregado" id="MR_iptComentarioEntregado" >{{ rsRendicionDetalle['frd_comentario_entregado'] }}</textarea>
			<label class="mdl-textfield__label" for="MR_iptComentarioEntregado">Comentario adicional</label>
			<span class="mdl-textfield__error">Ingrese un comentario</span>
		</div>
	</div>
  
</form>