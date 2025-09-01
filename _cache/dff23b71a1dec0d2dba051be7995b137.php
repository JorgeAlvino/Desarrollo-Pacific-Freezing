  <div class="mdl-cell mdl-cell--12-col">  	
  	<h4>
  		Ficha Pedido N° <?= $rsPedido['ped_codigo'] ?>
  		<div class="mdl-float-right-_ext mdl-typography--text-right">
  			<span class="<?= $rsPedido['ped_tipo_class'] ?>"><?= $rsPedido['ped_tipo_format'] ?></span>: <span><?= $rsPedido['ped_estado_format'] ?></span>
  		</div>
  	</h4>
  </div>
	<div class="mdl-cell mdl-cell--6-col">
	  <small><strong>Desde:</strong></small>
	  <h5><?= $rsEmpresaOrigen['emp_nombre'] ?></h5>
	  <?php if ($rsPedido['ped_equipo_emergencia'] == 1) { ?>
      <h6><?= $rsEmpresaAreaOrigen['ema_area'] ?></h6>            
    <?php } else { ?>            
      <?php if ($rsPedido['ped_tipo_asignacion'] == 2) { ?>
        <h6><?= $rsEmpresaAreaOrigen['ema_area'] ?></h6>
      <?php } ?>
    <?php } ?>
    <br />
    <small><strong>Hecho por:</strong></small>
      <div class"mdl-list">
        <div class="mdl-list__item mdl-list__item--three-line">
          <span class="mdl-list__item-primary-content">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span><?= $rsUsuarioPersona['prs_nombres'] ?> <?= $rsUsuarioPersona['prs_apellido_paterno'] ?> <?= $rsUsuarioPersona['prs_apellido_materno'] ?></span>
            <span class="mdl-list__item-text-body">
              <?= $rsUsuarioPersona['ema_area'] ?> - <?= $rsUsuarioPersona['emc_cargo'] ?>
            </span>
          </span>
        </div>
      </div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
	  <small><strong>Hacia:</strong></small>
	  <h5><?= $rsEmpresaDestino['emp_nombre'] ?></h5>
	  <h6><?= $rsEmpresaOrganizacionDestino['emo_organizacion'] ?></h6>
    <br />
    <small><strong>Aprobador por:</strong></small>
      <div class"mdl-list">
      <?php foreach ($rsPersonasSup as $personaSub) { ?>
        <div class"mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span><?= $personaSub['prs_nombres'] ?> <?= $personaSub['prs_apellido_paterno'] ?> <?= $personaSub['prs_apellido_materno'] ?></span>
              <span class="mdl-list__item-text-body">
                <?= $personaSub['ema_area'] ?> - <?= $personaSub['emc_cargo'] ?>
                <br/>
                <small><strong>Aprobado el:</strong></small>
                <?= $personaSub['aprobacion_fecha_format'] ?> <?= $personaSub['aprobacion_hora_format'] ?>
              </span>
            </span>
          </div>
        </div>  
      <?php } ?>
      </div>
	</div>
	    
	<div class="mdl-cell mdl-cell--6-col">
	  <p><small><strong>Realizado el:</strong></small></p>
	  <p><?= $rsPedido['ped_fecha_registro_format'] ?> a las <?= $rsPedido['ped_hora_registro_format'] ?></p>
  <?php if ($rsPedido['ped_pds_id'] > 0) { ?>
    <br />
    <p><small><strong>Semana de entrega del pedido</strong></small></p>
    <p>Semana N°: <?= $rsPeriodoSemana['pds_numero'] ?> (De <?= $rsPeriodoSemana['pds_fecha_inicio_format'] ?> al <?= $rsPeriodoSemana['pds_fecha_fin_format'] ?>)</p>
  <?php } ?>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
  <?php if ($rsPedido['ped_motivo'] != '') { ?>
	  <p><small><strong>Motivo:</strong></small></p>
	  <p><?= $rsPedido['ped_motivo'] ?></p>
  <?php } ?>
  <?php if ($rsPedido['ped_comentario'] != '') { ?>
    <p><small><strong>Comentario:</strong></small></p>
    <p><?= $rsPedido['ped_comentario'] ?></p>
  <?php } ?>
	</div>

  <?php if ($rsPedido['ped_prs_id_supervisor'] != 0) { ?>
      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Supervisor encargado:</strong></small>
        <div class"mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span><?= $rsPersonaEncargado['prs_nombres'] ?> <?= $rsPersonaEncargado['prs_apellido_paterno'] ?> <?= $rsPersonaEncargado['prs_apellido_materno'] ?></span>
              <span class="mdl-list__item-text-body">
                <?= $rsPersonaEncargado['ema_area'] ?> - <?= $rsPersonaEncargado['emc_cargo'] ?>
              </span>
            </span>
          </div>
        </div>      
      </div>
      <?php } ?>

      <?php if ($rsPedido['ped_equipo_emergencia'] == 1) { ?>      
      <div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
        <h5>El pedido contiene equipos de protección o emergencia</h5>
      </div>
      <?php } ?>

  <form class="mdl-cell mdl-cell--12-col" id="AP_frmAtencionPedido" method="POST">	
    <input type="hidden" name="AP_idPedido" id="AP_idPedido" value="<?= $rsPedido['ped_id'] ?>" />
    <table class="mdl-data-table mdl-js-data-table" width="100%">
        <thead>
          <tr>
            <th>
              <?php if ($rsPedido['ped_estado'] == 2 || $rsPedido['ped_estado'] == 3) { ?>
              <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AP_iptIdDetalleAll">
                <input type="checkbox" id="AP_iptIdDetalleAll" class="mdl-checkbox__input" checked>
              </label>
              <?php } ?>
            </th>
            <th class="mdl-data-table__cell--non-numeric">Código</th>
            <th class="mdl-data-table__cell--non-numeric">Producto</th>
            <th class="mdl-data-table__cell--non-numeric">U.Medida</th>
            <th class="mdl-data-table__cell--non-numeric">C.Costo</th>
            <th class="mdl-data-table__cell--non-numeric">Solicitado</th>
            
            <th class="mdl-data-table__cell--non-numeric">Atentido</th>
            <th class="mdl-data-table__cell--non-numeric">Stock</th>            
            <th>&nbsp;</th>
          </tr>
        </thead>
        <tbody>
      <?php foreach ($rsPedidoDetalleAgrupado as $itemDetalleAgrupado) { ?>
          <tr>
            <td class="mdl-data-table__cell--non-numeric" colspan="9">
              <div class="mdl-list mdl-list--grid-_ext">
                <div class="mdl-list__item">
                  <span class="mdl-list__item-primary-content">
                    <i class="material-icons mdl-list__item-avatar">person</i>
                    <span><?= $itemDetalleAgrupado['colaborador'] ?></span>
                  </span>
                </div>
              </div>
            </td>
          </tr>
        <?php foreach ($itemDetalleAgrupado['pedidos'] as $itemDetalle) { ?>
        	<?php if ($itemDetalle['det_format_nuevo'] != '') { ?>
        		<?php if ($itemDetalle['det_es_nuevo'] == 1) { ?>              
        		<tr class="tr-highlight-producto-nuevo-_ext">
        		<?php } else { ?>
        			<?php if ($itemDetalle['det_es_reposicion'] == 1) { ?>                
        			<tr class="tr-highlight-producto-reposicion-_ext">
        			<?php } else { ?>
        			<tr>
        			<?php } ?>
        		<?php } ?>
            <td class="mdl-data-table__cell--non-numeric">
            	<?php if ($itemDetalle['det_estado'] == 2 || $itemDetalle['det_estado'] == 3) { ?>
            	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AP_iptIdDetalle<?= $itemDetalle['det_id'] ?>">
                	<input type="checkbox" name="AP_iptIdDetalle[]" id="AP_iptIdDetalle<?= $itemDetalle['det_id'] ?>" class="mdl-checkbox__input list-checkbox" value="<?= $itemDetalle['det_id'] ?>" <?php if ($itemDetalle['det_format_nuevo']['articulo_disponible'] == 0) { ?>disabled<?php } else { ?>checked<?php } ?> >
            	</label>
            	<?php } ?>
            </td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_format_nuevo']['articulo_codigo'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_format_nuevo']['articulo_nombre'] ?> <br /> <i><?= $itemDetalle['articulo_nombre'] ?></i></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_format_nuevo']['articulo_medida'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_cc_codigo'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_format_nuevo']['det_cantidad'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_format_nuevo']['det_atendido'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_format_nuevo']['articulo_disponible'] ?></td>
            <td class="mdl-data-table__cell--non-numeric">              
              <?php if ($itemDetalle['det_estado'] == 2 || $itemDetalle['det_estado'] == 3) { ?>
              <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
                <input data-atendido="<?= $itemDetalle['det_format_nuevo']['det_atendido'] ?>" data-predeterminado="<?= $itemDetalle['det_format_nuevo']['det_atender'] ?>" <?php if ($itemDetalle['det_format_nuevo']['articulo_disponible'] == 0) { ?>disabled<?php } ?> class="mdl-textfield__input" type="text" name="AP_iptCantAtencion[<?= $itemDetalle['det_id'] ?>]" id="AP_iptCantAtencion<?= $itemDetalle['det_id'] ?>" value="<?= $itemDetalle['det_format_nuevo']['det_atender'] ?>">
                <label class="mdl-textfield__label" for="AP_iptCantAtencion<?= $itemDetalle['det_id'] ?>">Atender</label>
              </div>
               <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--accent btnSincronizarArticuloPedido" id="btnSincronizarArticuloPedido<?= $itemDetalle['det_id'] ?>" data-articulo="<?= $itemDetalle['det_format_nuevo']['articulo_codigo'] ?>" data-id="<?= $itemDetalle['det_id'] ?>"> <i class="material-icons" id="LA_cntInfoSincronizacion<?= $itemDetalle['det_id'] ?>">autorenew</i></button>
        		<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="btnSincronizarArticuloPedido<?= $itemDetalle['det_id'] ?>">
        			<b>Sincronizar Articulo.</b> <br><br>Si no aparece el stock del articulo sincronizarlo.
				</div>
              <?php } else { ?>
                <?php if ($itemDetalle['det_estado'] == 4) { ?>
                  Atendido
                <?php } ?>
                <?php if ($itemDetalle['det_estado'] == 0 || $itemDetalle['det_estado'] == 1) { ?>
                  Falta aprobación
                <?php } ?>
                
                
              <?php } ?>
            </td>
          </tr>
        <?php } else { ?>
        	<?php if ($itemDetalle['det_es_nuevo'] == 1) { ?>              
        	<tr class="tr-highlight-producto-nuevo-_ext">
        	<?php } else { ?>
        		<?php if ($itemDetalle['det_es_reposicion'] == 1) { ?>                
        		<tr class="tr-highlight-producto-reposicion-_ext">
        		<?php } else { ?>
        		<tr>
        		<?php } ?>
        	<?php } ?>
        <td class="mdl-data-table__cell--non-numeric">
        	<?php if ($itemDetalle['det_estado'] == 2 || $itemDetalle['det_estado'] == 3) { ?>
            	<?php if ($itemDetalle['det_es_reposicion'] == 1) { ?>
            	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AP_iptIdDetalle<?= $itemDetalle['det_id'] ?>">
            		<input type="checkbox" name="AP_iptIdDetalle[]" id="AP_iptIdDetalle<?= $itemDetalle['det_id'] ?>" class="mdl-checkbox__input list-checkbox" value="<?= $itemDetalle['det_id'] ?>" checked>
            	</label>
            	<?php } else { ?>
            	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AP_iptIdDetalle<?= $itemDetalle['det_id'] ?>">
                	<input type="checkbox" name="AP_iptIdDetalle[]" id="AP_iptIdDetalle<?= $itemDetalle['det_id'] ?>" class="mdl-checkbox__input list-checkbox" value="<?= $itemDetalle['det_id'] ?>" <?php if ($itemDetalle['articulo_disponible'] == 0) { ?>disabled<?php } else { ?>checked<?php } ?> >
            	</label>
            	<?php } ?>
        	<?php } ?>
            </td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['articulo_codigo'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['articulo_nombre'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['articulo_medida'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_cc_codigo'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_cantidad'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['det_atendido'] ?></td>
            <td class="mdl-data-table__cell--non-numeric"><?= $itemDetalle['articulo_disponible'] ?></td>
            <td class="mdl-data-table__cell--non-numeric">              
            <?php if ($itemDetalle['det_estado'] == 2 || $itemDetalle['det_estado'] == 3) { ?>
              <?php if ($itemDetalle['det_es_reposicion'] == 1) { ?>
              <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
                <input data-atendido="<?= $itemDetalle['det_atendido'] ?>" data-predeterminado="<?= $itemDetalle['det_atender'] ?>" <?php if ($itemDetalle['articulo_disponible'] == 0) { ?>disabled<?php } ?> class="mdl-textfield__input" type="text" name="AP_iptCantAtencion[<?= $itemDetalle['det_id'] ?>]" id="AP_iptCantAtencion<?= $itemDetalle['det_id'] ?>" value="<?= $itemDetalle['det_atender'] ?>">
                <label class="mdl-textfield__label" for="AP_iptCantAtencion<?= $itemDetalle['det_id'] ?>">Atender</label>
              </div>
              <?php } else { ?>
              <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
				<input data-atendido="<?= $itemDetalle['det_atendido'] ?>" data-predeterminado="<?= $itemDetalle['det_atender'] ?>" <?php if ($itemDetalle['articulo_disponible'] == 0) { ?>disabled<?php } ?> class="mdl-textfield__input" type="text" name="AP_iptCantAtencion[<?= $itemDetalle['det_id'] ?>]" id="AP_iptCantAtencion<?= $itemDetalle['det_id'] ?>" value="<?= $itemDetalle['det_atender'] ?>">
				<label class="mdl-textfield__label" for="AP_iptCantAtencion<?= $itemDetalle['det_id'] ?>">Atender</label>
			  </div>
              <?php } ?>
              <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--accent btnSincronizarArticuloPedido" id="btnSincronizarArticuloPedido<?= $itemDetalle['det_id'] ?>" data-articulo="<?= $itemDetalle['articulo_codigo'] ?>" data-id="<?= $itemDetalle['det_id'] ?>"> <i class="material-icons" id="LA_cntInfoSincronizacion<?= $itemDetalle['det_id'] ?>">autorenew</i></button>
        		<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="btnSincronizarArticuloPedido<?= $itemDetalle['det_id'] ?>">
        			<b>Sincronizar Articulo.</b> <br><br>Si no aparece el stock del articulo sincronizarlo.
				</div>
            <?php } else { ?>
              <?php if ($itemDetalle['det_estado'] == 4) { ?>
                Atendido
              <?php } ?>
              <?php if ($itemDetalle['det_estado'] == 0 || $itemDetalle['det_estado'] == 1) { ?>
                Falta aprobación
              <?php } ?>
            <?php } ?>
            </td>
          </tr>
        <?php } ?>
        <?php } ?>
      <?php } ?>
        </tbody>
    </table>
  </form>
  <?php if ($rsPedido['ped_estado'] == 2 || $rsPedido['ped_estado'] == 3) { ?>
  <div class="mdl-cell mdl-cell--6-col">
    <button id="AP_btnAtenderPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">assignment_turned_in</i> Atender pedido</button>
    <?php if ($rsPedido['ped_estado'] == 3) { ?>
    <button id="AP_btnReImprimirAtencionPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Re - Imprimir</button>     
    <?php } else { ?>
    <button id="AP_btnImprimirAtencionPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" disabled><i class="material-icons">print</i> Imprimir</button> 
    <?php } ?>
    <input type="hidden" name="AP_iptIdPedidoAtencion" id="AP_iptIdPedidoAtencion" value="">
    <input type="hidden" name="AP_iptlinkPdf" id="AP_iptlinkPdf" value="">
  </div>
  <?php } ?>
  <?php if ($rsPedido['ped_estado'] == 4) { ?>
  <div class="mdl-cell mdl-cell--6-col">
    <button id="AP_btnReImprimirAtencionPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Re - Imprimir</button>     
    <input type="hidden" name="AP_iptIdPedidoAtencion" id="AP_iptIdPedidoAtencion" value="">
    <input type="hidden" name="AP_iptlinkPdf" id="AP_iptlinkPdf" value="">
  </div>
  <?php } ?>