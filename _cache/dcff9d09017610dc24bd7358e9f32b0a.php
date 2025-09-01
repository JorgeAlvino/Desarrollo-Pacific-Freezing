<form class="mdl-grid" name="LD_frmLibroCompras" id="LD_frmLibroCompras" action="/documentos/wsg/procesos-ver-documento/agregar-datos-libro" method="POST">

	<input type="hidden" name="VD_iptIdDocumento" id="VD_iptIdDocumento" value="<?= $idDocumento ?>" />

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="VD_iptCodigoLibro" id="VD_iptCodigoLibro" type="text" value="<?= $rsDcnDocumento['dcu_codigo_libro'] ?>">
			<label class="mdl-textfield__label" for="VD_iptCodigoLibro">Codigo libro</label>
			<span class="mdl-textfield__error">Ingrese el codigo</span>
		</div>
	</div>
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="VD_iptCorrelativoLibro" id="VD_iptCorrelativoLibro" type="text" value="<?= $rsDcnDocumento['dcu_correlativo_libro'] ?>">
			<label class="mdl-textfield__label" for="VD_iptCorrelativoLibro">Correlativo</label>
			<span class="mdl-textfield__error">Ingrese el correlativo</span>
		</div>
	</div>

</form>