    <div class="card" style="padding: 1rem;">
        <fieldset style="border-radius:10px" class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
            <legend>Destinatario</legend>
            <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>RAZON SOCIAL:</strong></small>
                <p id="label_iptNombreRemitente"> <?= $guia['destinatario']['rznSocial'] ?> </p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>RUC:</strong></small>
                <p id="label_iptNumeroIdentidadRemitente"> <?= $guia['guir_destinatario_ruc'] ?> </p>
            </div>

            
            <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>DIRECCIÓN:</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['destinatario']['address'] ?> </p>
            </div>
        </fieldset>
        <fieldset style="border-radius:10px" class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
            <legend>Envio</legend>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>FECHA EMISION:</strong></small>
                <p id="label_iptNombreRemitente"> <?= $guia['fecha_emision'] ?> </p>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>FECHA INICIO de TRASLADO:</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['guir_fecha_traslado'] ?> </p>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>MOTIVO TRASLADO:</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['envio']['desTraslado'] ?> </p>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>MODALIDAD TRANSPORTE:</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['envio']['modTraslado'] ?> </p>
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>PESO BRUTO(KGM):</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['envio']['pesoTotal'] ?> </p>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>P. PARTIDA:</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['partida']['direccion'] ?> </p>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>P. LLEGADA:</strong></small></p>
                <p id="label_iptDireccionRemitente"> <?= $guia['llegada']['direccion'] ?> </p>
            </div>
        </fieldset>
        <fieldset style="border-radius:10px" class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
            <legend>Detalles</legend>

            <table class = "mdl-data-table mdl-js-data-table">
		         <thead>
		            <tr>
		            	<th>Item</th>
		            	<th>Código</th>
		            	<th>Descripción</th>
		            	<th>Unidad</th>
		            	<th>Cantidad</th>
		            </tr>
		         </thead>
		         
		         <tbody>
		         	<?php foreach ($guia['detalles'] as $detalle) { ?>
			            <tr>
			            	<td><?= $detalle['item'] ?></td>
			            	<td><?= $detalle['codigo'] ?></td>
			            	<td><?= $detalle['descripcion'] ?></td>
			            	<td><?= $detalle['unidad'] ?></td>
			            	<td><?= $detalle['cantidad'] ?></td>
			            </tr>
		            <?php } ?>
		         </tbody>
		   </table>
        </fieldset>
        
    </div>
    
<script>
</script>