<?php if ($tipo == 'nuevo') { ?>
	<form name="OP_frmAgregarPagosOrdenPago" id="OP_frmAgregarPagosOrdenPago" method="POST" action="/programacion/wsg/procesos-registro-orden-pago/agregar-pago-orden-pago/">
<?php } else { ?>
	<form name="OP_frmAgregarPagosOrdenPago" id="OP_frmAgregarPagosOrdenPago" method="POST" action="/programacion/wsg/procesos-modificar-orden-pago/agregar-pago-orden-pago/">
<?php } ?>
	  <div class="mdl-cell mdl-cell--12-col"> 
	    <div id="gridListadoPagosParaOrdenPago" class="k-grid-resizable-_ext"></div>
	    <input type="hidden" name="OP_iptIdsPagos" id="OP_iptIdsPagos" value="" />
	    <?php if ($idOrdenPago != '') { ?>
	    <input type="hidden" name="OP_iptIdOrdenPago" id="OP_iptIdOrdenPago" value="<?= $idOrdenPago ?>" />
	    <?php } ?>
	  </div>
	</form>
