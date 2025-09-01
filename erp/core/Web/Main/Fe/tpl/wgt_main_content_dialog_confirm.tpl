<header class="aui-dialog2-header">
  <h4 class="aui-dialog2-header-main">{% if titulo != '' %}{{ titulo }}{% else %}Cuidado!{% endif %}</h4>
</header>

<div class="aui-dialog2-content" id="">
  <p>{{ mensaje }}</p>
</div> 

<footer class="aui-dialog2-footer">
  <div class="aui-dialog2-footer-actions">    
    <button type="button" id="WP_btnConfirmarVentana" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Aceptar</button>    
    <button type="button" id="WP_btnCancelarVentana" class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
  </div>
</footer>

<script type="text/javascript">
	$(document).ready(function(){
		UpdateMDL();

                $('#WP_btnConfirmarVentana').click(function(e){
                  e.preventDefault();

                  $.ajax({
                    method: 'POST',
                    url: '/pedidos/ws/quitar-item-pedido',
                    data: {idProducto: _idProducto, idColaborador:_idColaborador}
                  })
                  .done(function(jsn){
                    dataSourceDetallePedido.read();
                  });
                  AJS.dialog2("#global-dialog-alert").hide();
                  $(this).detach();
                });

                $('#WP_btnCancelarVentana').click(function(e){
                  e.preventDefault();
                  AJS.dialog2("#global-dialog-alert").hide();
                  $(this).detach();
                });
  });
</script>