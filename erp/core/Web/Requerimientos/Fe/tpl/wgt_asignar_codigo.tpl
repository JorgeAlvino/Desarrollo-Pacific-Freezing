<form class="mdl-grid" name="frm" id="AC_frmAsignarCodigo" action="/requerimientos/wsg/procesos-listado-requerimientos/asignar-codigo-guardar" method="POST">
	<input type="hidden" name="AC_iptIdPedidoDetalle" id="AC_iptIdPedidoDetalle" value="{{ idPedidoDetalle }}" />
	<input type="hidden" name="AC_iptIdRequerimientoDetalle" id="AC_iptIdRequerimientoDetalle" value="{{ idRequerimientoDetalle }}" />
	<input type="hidden" name="AC_iptIdRequerimientoDetallePedidoDetalle" id="AC_iptIdRequerimientoDetallePedidoDetalle" value="{{ idRequerimientoDetallePedidoDetalle }}" />
	<div class="mdl-cell mdl-cell--12-col">
		<p>Artículo: <strong>{{rsPedidoDetalle['pdd_art_nombre']}}</strong></p>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="AC_iptCodigo" id="AC_iptCodigo" type="text">
      <label class="mdl-textfield__label" for="AC_iptCodigo">Nuevo código</label>
      <span class="mdl-textfield__error">Ingrese el nuevo código</span>
    </div>
  </div>
	<div class="mdl-cell mdl-cell--4-col mdl-cell--middle">
		<button type="button" id="AC_btnBuscarCodigo" class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab mdl-button--colored"><i class="material-icons">search</i></button>
  </div>
  <div class="mdl-cell mdl-cell--12-col" id="AC_cntInfoProducto">
  </div>
</form>