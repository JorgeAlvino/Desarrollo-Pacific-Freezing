<?php if (!$inhabilitar) { ?>
<form class="mdl-grid" name="frm" id="OA_frmOrdenAtencion" action="/pedidos/wsg/procesos-orden-atencion/guardar-pedido" method="post">    
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Orden de atención (Artículos / Insumos / Productos)</h4>  
  </div>
    
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--6-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptProteccionEmergencia-1">
              <input type="radio" id="OA_iptProteccionEmergencia-1" class="mdl-radio__button" name="OA_iptProteccionEmergencia" value="1">
              <span class="mdl-radio__label">Si</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptProteccionEmergencia-2">
              <input type="radio" id="OA_iptProteccionEmergencia-2" class="mdl-radio__button" name="OA_iptProteccionEmergencia" value="2" checked>
              <span class="mdl-radio__label">No</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptProteccionEmergencia">Equipo de protección o emergencia:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>
        </div>
        <div class="mdl-cell mdl-cell--6-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoAsignacion-1">
              <input type="radio" id="OA_iptTipoAsignacion-1" class="mdl-radio__button" name="OA_iptTipoAsignacion" value="1" checked>
              <span class="mdl-radio__label">Colaborador(es)</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoAsignacion-2">
              <input type="radio" id="OA_iptTipoAsignacion-2" class="mdl-radio__button" name="OA_iptTipoAsignacion" value="2">
              <span class="mdl-radio__label">Área</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoAsignacion">Tipo de asignación:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>          
        </div>
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-1">
              <input type="radio" id="OA_iptTipoPedido-1" class="mdl-radio__button" name="OA_iptTipoPedido" value="1" checked>
              <span class="mdl-radio__label">Normal</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-2">
              <input type="radio" id="OA_iptTipoPedido-2" class="mdl-radio__button" name="OA_iptTipoPedido" value="2">
              <span class="mdl-radio__label">Urgencia</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-3">
              <input type="radio" id="OA_iptTipoPedido-3" class="mdl-radio__button" name="OA_iptTipoPedido" value="3">
              <span class="mdl-radio__label">Emergencia</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoPedido">Tipo de atención:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>

          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "4"  name="OA_iptComentarioPedido" id="OA_iptComentarioPedido" ></textarea>
            <label class="mdl-textfield__label" for="OA_iptComentarioPedido">Comentario</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
      </div>
    </div>
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <input type="hidden" id="panelActivo" value="OA_contentColaborador" />
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentColaborador">
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un colaborador</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectColaborador"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaColaborador"><i class="material-icons">settings</i></button>
          </span>
        </div>
        <input type="hidden" name="OA_iptIdColaborador" id="OA_iptIdColaborador">
        <p class="mdl-color-error-_ext" id="OA_msgIdColaborador"></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentSupervisor" style="display:none;">
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoSupervisor">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un supervisor</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectSupervisor"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaSupervisor"><i class="material-icons">settings</i></button>
          </span>
        </div>
        <input type="hidden" name="OA_iptIdSupervisor" id="OA_iptIdSupervisor">
        <input type="hidden" name="OA_iptIdSupervisorArea" id="OA_iptIdSupervisorArea">
        <p class="mdl-color-error-_ext" id="OA_msgIdSupervisor"></p>
        <hr />
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoSupervisorColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un colaborador</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectTrabajador"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaTrabajador"><i class="material-icons">settings</i></button>
          </span>
        </div>
        <input type="hidden" name="OA_iptIdSupervisorColaborador" id="OA_iptIdSupervisorColaborador">
        <p class="mdl-color-error-_ext" id="OA_msgIdSupervisorColaborador"></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentArea" style="display:none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OA_iptEmpresa" id="OA_iptEmpresa">
            <?php foreach ($rsEmpresasEntornoTrabajo as $empresa) { ?>
              <option value="<?= $empresa['emp_id'] ?>" <?php if ($empresa['emp_id'] == $idEmpresaEntornoTrabajo) { ?>selected<?php } else { ?>disabled<?php } ?>><?= $empresa['emp_nombre'] ?></option>
            <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OA_iptEmpresa">Empresa:</label>  
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OA_iptEmpresaArea" id="OA_iptEmpresaArea">
            <option value="0">Seleccione...</option>
            <?php foreach ($rsEmpresaAreas as $area) { ?>
            <option value="<?= $area['id'] ?>" <?php if ($area['id'] == $personaEmpresaArea['ema_id']) { ?>selected<?php } else { ?> <?php } ?>><?= $area['nombre'] ?></option>
            <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OA_iptEmpresaArea">Área:</label>
          <span class="mdl-textfield__error">Seleccione un área</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OA_iptPeriodoSemana" id="OA_iptPeriodoSemana">
            <option value="0">Seleccione una semana...</option>
            <option id="rsSemanaActual" value="<?= $rsPeriodoSemanaActual['pds_id'] ?>" disabled>Semana N°: <?= $rsPeriodoSemanaActual['pds_numero'] ?> (De <?= $rsPeriodoSemanaActual['pds_fecha_inicio_format'] ?> a <?= $rsPeriodoSemanaActual['pds_fecha_fin_format'] ?>)</option>
          <?php foreach ($rsPeriodoSemanaRestantes as $itemPeriodoSemana) { ?>
            <option value="<?= $itemPeriodoSemana['pds_id'] ?>">Semana N°: <?= $itemPeriodoSemana['pds_numero'] ?> (De <?= $itemPeriodoSemana['pds_fecha_inicio_format'] ?> a <?= $itemPeriodoSemana['pds_fecha_fin_format'] ?>)</option>
          <?php } ?>
          </select>
          <label class="mdl-textfield__label" for="OA_iptPeriodoSemana">Semana de entrega del pedido</label>
          <span class="mdl-textfield__error">Seleccione una semana</span>
        </div>
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp mdl-grid">

        <div class="mdl-cell mdl-cell--7-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="" name="OA_iptNombreProducto" id="OA_iptNombreProducto" type="text">
            <span class="mdl-textfield__error">Seleccione el Articulo / Insumo / Producto</span>
          </div>
        </div>
        
        <div class="mdl-cell mdl-cell--1-col mdl-typography--text-right mdl-cell--middle">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--accent" id="LA_btnSincronizar" disabled> <i class="material-icons" id="LA_iconSincronizar">autorenew</i> Sincronizar</button>
        	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="LA_btnSincronizar">
        		<b>Sincronizar Articulo.</b> <br><br>Si no aparece registro del articulo sincronizarlo.
        	</div>
        </div>
        
        <div class="mdl-cell mdl-cell--3-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="" name="OA_iptCentroCosto" id="OA_iptCentroCosto" type="text">
            <span class="mdl-textfield__error">Seleccione un centro de costo</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptUnidadMedida" id="OA_iptUnidadMedida" type="text" readonly="readonly">
            <label class="mdl-textfield__label" for="OA_iptUnidadMedida">Unidad Medida</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCosto" id="OA_iptCosto" type="text" readonly="readonly">
            <label class="mdl-textfield__label" for="OA_iptCosto">Precio</label>
            <span class="mdl-textfield__error">Falta precio Venta</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptDisponible" id="OA_iptDisponible" type="text" readonly="readonly">
            <label class="mdl-textfield__label" for="OA_iptDisponible">Disponible</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCantidad" id="OA_iptCantidad" type="text">
            <label class="mdl-textfield__label" for="OA_iptCantidad">Cantidad</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="OA_iptDescontar">
              <input type="checkbox" id="OA_iptDescontar" name="OA_iptDescontar" class="mdl-checkbox__input" value="1">
              <span class="mdl-checkbox__label">Descontar</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="OA_iptNroCuota" id="OA_iptNroCuota">              
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
            </select>
            <label class="mdl-textfield__label" for="OA_iptNroCuota">Nro Cuota</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--6-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OA_iptComentario" id="OA_iptComentario" ></textarea>
            <label class="mdl-textfield__label" for="OA_iptComentario">Comentario adicional</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
        
        
      <?php if ($esAlmacenero == 1) { ?>
        <div class="mdl-cell mdl-cell--2-col mdl-cell--middle">
        	<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
            	<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="ItemConsumo">
            		<input type="radio" id="ItemConsumo" class="mdl-radio__button" name="OA_iptTipoItem" value="1" checked>
            		<span class="mdl-radio__label">Consumo</span>
            	</label>
            	<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="ItemCompra">
            		<input type="radio" id="ItemCompra" class="mdl-radio__button" name="OA_iptTipoItem" value="2">
            		<span class="mdl-radio__label">Compra</span>
            	</label>
            	<label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoItem">Para:</label>
            	<span class="mdl-textfield__error">...</span>          
        	</div>
        </div>
        <div class="mdl-cell mdl-cell--2-col mdl-cell--middle">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="OA_iptReposicion">
              <input type="checkbox" id="OA_iptReposicion" name="OA_iptReposicion" class="mdl-checkbox__input" value="1">
              <span class="mdl-checkbox__label">Para reposición</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="OA_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>
          <input type="hidden" name="OA_iptIdProducto" id="OA_iptIdProducto" value="" />
          <input type="hidden" name="OA_iptIdCentroCosto" id="OA_iptIdCentroCosto" value="" />
        </div>
      <?php } else { ?>     
    	<div class="mdl-cell mdl-cell--1-col mdl-typography--text-right mdl-cell--middle"></div>
        <div class="mdl-cell mdl-cell--2-col mdl-cell--middle">
        	<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
            	<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="ItemConsumo">
            		<input type="radio" id="ItemConsumo" class="mdl-radio__button" name="OA_iptTipoItem" value="1" checked>
            		<span class="mdl-radio__label">Consumo</span>
            	</label>
            	<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="ItemCompra">
            		<input type="radio" id="ItemCompra" class="mdl-radio__button" name="OA_iptTipoItem" value="2" >
            		<span class="mdl-radio__label">Compra</span>
            	</label>
            	<label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoItem">Para:</label>
            	<span class="mdl-textfield__error">...</span>          
        	</div>
        </div>
        <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="OA_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>
          <input type="hidden" name="OA_iptIdProducto" id="OA_iptIdProducto" value="" />
          <input type="hidden" name="OA_iptIdCentroCosto" id="OA_iptIdCentroCosto" value="" />
        </div>
      <?php } ?>
      <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      
      <div class="ui horizontal fluid card hidden transportes_box">
      	<div class="content" style="min-width: 100%;">
      		<a class="ui basic teal ribbon label"><div class="ui toggle checkbox" id="OA_iptCheckRegistro_Transporte"><input type="checkbox" name="public"><label>Registro Transportes</label></div></a>
      		<!--<span class="ui large teal text">La opción de compra es unicamente válida par el area de almacen</span>-->
      		<div class="description">
      			<div class="ui raised horizontal stackable segments disabled">
      				<div class="ui teal segment error">
		      			<div class="ui calendar">
		      				<div class="ui fluid input labeled icon">
		      					<div class="ui teal label">
		      						Fecha
		      					</div>
		      					<input type="text" placeholder="Fecha Abastecimiento" id="OA_iptFechaAbastecimiento_Transporte" readonly data-error="Seleccione la Fecha de Abastecimiento">
		      					<i class="calendar icon"></i>
		      				</div>
		      			</div>
		      		</div>
		      		<div class="ui teal segment error">
		      			
		      			<select id="OA_iptSelectUnidad_Transporte" class="ui basic large vertically fitted segment" name="" data-error="Seleccione la Unidad"></select>
		      			
		      		</div>
		      		<div class="ui teal segment error">
		      			
		      			<div class="ui fluid labeled input icon">
		      				<div class="ui teal label">
		      					Conductor
		      				</div>
		      				<input type="text" placeholder="Nombre del Conductor" id="OA_iptNombreConductor_Transporte" data-error="Ingrese el Conductor">
		      				<i class="user icon"></i>
		      			</div>
		      			
		      		</div>
		      		
		      	</div>
      		</div>
      	</div>
      	<div class="extra content ">
      		<div class="center aligned author">
    			<i class="truck icon"></i>
      			Registro realizado para el modulo Transportes
    		</div>
      	</div>
      </div>
      
      <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div id="gridDetallePedido"></div>
			<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Guardar pedido</button>
        <!--<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Imprimir</button>
        <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">send</i> Notificar</button>-->
      </div>
      <!--<div class="mdl-cell mdl-cell--3-col mdl-typography--text-right">
        <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">send</i> Notificar</button>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right">
        <h3><small>Costo Total:</small> 265.00</h3>
      </div>-->
    </div>
  </form>


  <script type="text/javascript" charset="utf-8">

    kendo.culture("es-PE");
    
    $("#OA_iptFechaAbastecimiento_Transporte").closest('.calendar').calendar({
    	type: 'date', 
    	context: 'body',
    	formatter: {
    		date: 'dddd DD "de" MMMM "del" YYYY'
    	},
    	text: {
    		days: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
    		dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
    		dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
    		months: ['Enero', 'Febrero', 'Marxo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    		monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    		today: 'Aujourd\'hui',
    		now: 'Maintenant',
    		am: 'AM',
    		pm: 'PM',
    		weekNo: 'Semana'
	    }
    });
    
    $("#ItemCompra").change(function(){
	
		if($(this).prop('checked') && $("#OA_iptIdProducto").val() == 2861){
			
			console.log('Compra');
        	
        	$("#OA_iptNombreConductor_Transporte").closest('.transportes_box').transition({ 
				animation : 'fade up',
				duration  : 500, 
				interval  : 200, 
			});
        	
        	$("#OA_iptCheckRegistro_Transporte").checkbox('uncheck');
			
		}
	
	});
	
	$("#ItemConsumo").change(function(){
	
		if($(this).prop('checked') && $("#OA_iptIdProducto").val() == 2861){
			
			console.log('Consumo');
			
			$("#OA_iptNombreConductor_Transporte").closest('.transportes_box').transition({ 
				animation : 'fade up',
				duration  : 500, 
				interval  : 200, 
			});
			
		}
	
	});
    
    
    kendoDropDownList({ input: $("#OA_iptSelectUnidad_Transporte"), text: 'tran_uni_placa' , value: 'tran_uni_id' , url: '/transportes/wsg/procesos-transporte/list-unidades' , option: '-- Unidad --'});
    
    $("#OA_iptCheckRegistro_Transporte").checkbox({
    	onChecked: function(){
    		$(this).closest('.card').find('.segments').removeClass('disabled');
    	},
    	onUnchecked: function(){
    		$(this).closest('.card').find('.segments').addClass('disabled');
    	}
    });

    var dataSourceDetallePedido = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/pedidos/wsg/procesos-orden-atencion/lista-detalle-pedido/",
          dataType: "jsonp",
          type:'post'
        }
      },
      pageSize: 40,
      group: {
        field: "colaborador",
        aggregates: [{
          field: "colaborador",
          aggregate: "count"
        }]
      },
      schema: {
        data: 'data'
      }
    });

    var grid = $("#gridDetallePedido").kendoGrid({
      dataSource: dataSourceDetallePedido,
      height: 550,
      sortable: true,
      pageable: {
        refresh: true,
        buttonCount: 5
      },
      columns: [
        { field: "&nbsp;", width: "80px", template: "#= tool #", sortable: false },
        { field: "codigo", title: 'Código'},
        { field: "nombre", title: 'Producto', width: "380px"},
        { field: "cc_codigo", title: 'C. Costo'},
        { field: "cantidad", title: 'Cantidad'},
        { field: "medida", title: 'U. Med.'},
        { field: "descuento", title: 'Descontar'},
        { field: "nro_cuota", title: 'Nro Cuota'},
        { field: "itemTipo", title: 'Para'},
        { field: "subtotal", title: 'Sub Total', hidden:true},
        //{ field: "colaborador", title: 'Colaborador', groupHeaderTemplate: '<span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value # <br/></span></span>', hidden:true} 
        { field: "colaborador", title: 'Colaborador', groupHeaderTemplate: '<div class="mdl-list mdl-list--grid-_ext"><div class="mdl-list__item"><span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value #</span></span></div></div>', hidden:true} 
      ],
      dataBound: function () {
        UpdateMDL();
        $('.OA_lnkQuitarItem').click(function(e){
          e.preventDefault();
          _urlPost = $(this).attr('href');
          _idProducto = $(this).data('idproducto');
          _idColaborador = $(this).data('idcolaborador');
          _dataPost = {idProducto: _idProducto, idColaborador:_idColaborador};
          
          MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: '¿Desea quitar el artículo?.',
            idDialog: '#BP_DialogConfirm',
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogConfirmar',
                visible: true,
                click: function(){
                  $.ajax({
                    method: 'POST',
                    url: _urlPost,
                    data: _dataPost
                  })
                  .done(function(jsn){
                    dataSourceDetallePedido.read();                      
                  });
                }
              },
              cancelar: {
                idCancelar: '#BP_btnDialogCancelar'
              }
            }
          });
        });

        $('.OA_lnkEditarItem').click(function(e){
          e.preventDefault();

          _idProducto = $(this).data('idproducto');
          _idColaborador = $(this).data('idcolaborador');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Editar item del pedido',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-orden-atencion/editar-item-pedido/',
              datos: {idProducto: _idProducto, idColaborador: _idColaborador},
              frmAjx:{
                idFrm: '#OA_frmOrdenAtencionActualizarItem',
                success: function (data){
                  if (data.status == 1){
                    if(data.error.OA_iptCantidadEdit !== undefined && data.error.OA_iptCantidadEdit != '')
                    {
                      SetErrMDL('#OA_iptCantidadEdit', false);
                    }
                    
                    if(data.error.OA_iptNombreProductoEdit !== undefined && data.error.OA_iptNombreProductoEdit != '')
                    {
                      SetErrMDL('#OA_iptNombreProductoEdit', false);
                    }
                  }

                  if(data.status == 2)
                  {
                    dataSourceDetallePedido.read();
                  }
                }
              },
              success: function(){
                UpdateMDL();

                // centro de costos
                var dataSourceByCentroCostoEdit = new kendo.data.DataSource({
                  serverFiltering: true,
                  transport: {
                    read: {
                      url: "/pedidos/ws/lista-centro-costos/",
                      dataType: "jsonp"
                    },
                    parameterMap: function (op) {            
                      return {valor: op.filter.filters[0].value};
                    }
                  }
                });

                var _WGT_OA_iptCentroCostoEdit = $("#OA_iptCentroCostoEdit").kendoAutoComplete({
                  dataSource: dataSourceByCentroCostoEdit,
                  minLength: 3,
                  dataTextField: "codigo_nombre",
                  headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                          '<span>Código</span>' +
                                          '<span>Centro costo</span>' +
                                      '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
                  template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                            '<span class="k-state-default"><p>#: data.nombre #</p></span>',
                  select: function(e){
                    var itemSelected = this.dataItem(e.item.index());          
                    $('#OA_iptIdCentroCostoEdit').val(itemSelected['id']);          
                  },
                  dataBound: function() {
                    var noItems = this.list.find(".noDataMessage");

                    if (!this.dataSource.view()[0]) {
                      noItems.show();
                      this.popup.open();
                    } else {
                      noItems.hide();
                    }
                  },
                  open: function(e) {
                    $('#OA_iptIdCentroCostoEdit').val('');
                  },
                  close: function(e) {
                    var widget = e.sender;

                    if (!widget.shouldClose && !this.dataSource.view()[0]) {
                      e.preventDefault();
                    }
                  }
                }).data("kendoAutoComplete");
                
                _WGT_OA_iptCentroCostoEdit.element.on("blur", function() {
                  _WGT_OA_iptCentroCostoEdit.shouldClose = true;
                  _WGT_OA_iptCentroCostoEdit.close();
                  _WGT_OA_iptCentroCostoEdit.shouldClose = false;
                });
              }
            },
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogPromptMediumActualizar',
                visible: true
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
        });

        $('.OA_lnkAdicionalesItem').click(function(e){
          e.preventDefault();

          var _idProducto = $(this).data('idproducto');
          var _idColaborador = $(this).data('idcolaborador');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Adjuntar datos adicionales',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptXlarge',
            contenido:{
              url: '/pedidos/wsg/procesos-orden-atencion/datos-adicionales/',
              datos: {idProducto: _idProducto, idColaborador: _idColaborador},
              frmAjx:{
                idFrm: '#OA_frmDatosAdicionales',
                success: function (data){
                  if(data.status == 1)
                  {

                  }
                }
              },
              success: function(){
                UpdateMDL();

                $("#OA_iptImagen").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-orden-atencion/cargar-imagen/" + _idProducto + '/' + _idColaborador,
                    removeUrl: "/pedidos/wsg/procesos-orden-atencion/eliminar-imagen/" + _idProducto + '/' + _idColaborador,
                    autoUpload: true                    
                  },
                  localization: {
                    select: "Seleccione imagenes"
                  },
                  select: function(e){
                    $.each(e.files, function(index,value){
                      if(value.extension != '.png' && value.extension != '.jpg')
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Advertencia!',
                          contenido: 'Solo se pueden adjuntar imagenes con extensión .png y .jpg',
                          idDialog: '#BP_DialogAlert',
                          botones: {
                            aceptar: {
                              idAceptar: '#BP_btnDialogAceptar',
                              click: function(){
                                console.log('hizo click en aceptar');
                              }            
                            }
                          }
                        });
                        e.preventDefault();
                        return false;
                      }
                    });
                  },
                  success: function (e){
                    $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-imagenes', {idProducto: _idProducto, idColaborador: _idColaborador}, function( response, status, xhr ){
                      if ( status == "success" )
                      {
                        $('#OA_frmDatosAdicionales #OA_cntImagenes .k-upload-files').remove();
                      }
                    });
                  }
                });
                
                //$('.OA_btnBorrarImagen').click(function (e){
                $(document).on('click', '.OA_btnBorrarImagen', function(e){
                  e.preventDefault();
                  /*var _idProducto = $(this).data('idproducto');
                  var _idColaborador = $(this).data('idcolaborador');*/
                  var _nombreImagen = $(this).data('nombreimagen');
                  MainDialog({
                    tipo: 'confirm',
                    titulo: '¡Confirmar!',
                    contenido: 'Esta por eliminar la imagen: .¿Desea procesar la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                      aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        click: function(){
                          $.ajax({
                            method: 'POST',
                            url: '/pedidos/wsg/procesos-orden-atencion/eliminar-imagen',
                            data: {method: 'p', idProducto: _idProducto, idColaborador: _idColaborador, nombreImagen: _nombreImagen}
                          })
                          .done(function(jsn){
                            $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-imagenes', {idProducto: _idProducto, idColaborador: _idColaborador});                  
                          });
                        }
                      },
                      cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                      }
                    }
                  });
                });

                $("#OA_iptArchivo").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-orden-atencion/cargar-archivo/" + _idProducto + '/' + _idColaborador,
                    removeUrl: "/pedidos/wsg/procesos-orden-atencion/eliminar-archivo/" + _idProducto + '/' + _idColaborador,
                    autoUpload: true                    
                  },
                  localization: {
                    select: "Seleccione archivos"
                  },
                  select: function(e){
                    console.log(e);
                    $.each(e.files, function(index,value){
                      console.log(value.extension);
                      if(value.extension != '.pdf' && value.extension != '.doc' && value.extension != '.docx' && value.extension != '.xls' && value.extension != '.xlsx')
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Advertencia!',
                          contenido: 'Solo se pueden adjuntar archivos con extensión .pdf y .doc y xls',
                          idDialog: '#BP_DialogAlert',
                          botones: {
                            aceptar: {
                              idAceptar: '#BP_btnDialogAceptar'
                            }
                          }
                        });
                        e.preventDefault();
                        return false;
                      }
                    });
                  },
                  success: function (e){
                    $('#cntTableListaArchivos').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-archivos', {idProducto: _idProducto, idColaborador: _idColaborador}, function( response, status, xhr ){
                      if ( status == "success" )
                      {
                        $('#OA_frmDatosAdicionales #OA_cntArchivos .k-upload-files').remove();
                      }
                    });
                  }
                });
                
                $(document).on('click', '.OA_btnBorrarArchivo', function(e){
                  e.preventDefault();
                  var _nombreArchivo = $(this).data('nombrearchivo');
                  MainDialog({
                    tipo: 'confirm',
                    titulo: '¡Confirmar!',
                    contenido: 'Esta por eliminar el archivo: .¿Desea procesar la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                      aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        click: function(){
                          $.ajax({
                            method: 'POST',
                            url: '/pedidos/wsg/procesos-orden-atencion/eliminar-archivo',
                            data: {method: 'p', idProducto: _idProducto, idColaborador: _idColaborador, nombreArchivo: _nombreArchivo}
                          })
                          .done(function(jsn){
                            $('#cntTableListaArchivos').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-archivos', {idProducto: _idProducto, idColaborador: _idColaborador});                  
                          });
                        }
                      },
                      cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                      }
                    }
                  });
                });
              }
            },
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                visible: true
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptXlargeCancelar'
              }
            }
          });
        });
      }
    }).data("kendoGrid");

    var startPage = function() {
    	
    //------------------------------- Nuevo Cambio --------------------------------------//
    
    $('#LA_btnSincronizar').click(function(e){
      e.preventDefault();
           

      MainDialog({
        tipo: 'prompt',
        titulo: 'Sincronizar artículo',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido: {
          url: '/pedidos/wsg/procesos-listado-articulo/contenido-sincronizacion',
          success: function(){
            UpdateMDL();
			
			$('#LA_iptCodigoArticulo').val($('#OA_iptNombreProducto').val());
			

              var _codigoArticulo = $('#LA_iptCodigoArticulo').val();

              if(_codigoArticulo == '')
              {
                SetErrMDL('#LA_iptCodigoArticulo', false);
              }
              else
              {
                $('#LA_cntInfoSincronizacion').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
                
                UpdateMDL();

                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-articulo/sincronizar-articulo',
                  data: {codigoArticulo: _codigoArticulo}
                })
                .done(function(jsn){
                    $('#LA_cntInfoSincronizacion').html(jsn.html);
     
                });
                
              }

  
            
          //----------------------------------------------------------//
          
			
            $('#LA_btnSincronizarAhora').click(function(e){
              e.preventDefault();
              
              

              var _codigoArticulo = $('#LA_iptCodigoArticulo').val();

              if(_codigoArticulo == '')
              {
                SetErrMDL('#LA_iptCodigoArticulo', false);
              }
              else
              {
                $('#LA_cntInfoSincronizacion').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
                
                UpdateMDL();

                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-articulo/sincronizar-articulo',
                  data: {codigoArticulo: _codigoArticulo}
                })
                .done(function(jsn){
                    $('#LA_cntInfoSincronizacion').html(jsn.html);
   
                });
                
              }

            });
          
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            visible: false,
            texto: 'Sincronizar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
            texto: 'Cerrar'
          }
        }
      });
      
    	$("#LA_btnSincronizar").removeClass("mdl-button--accent").addClass("mdl-button--primary");
    	$("#LA_iconSincronizar").text('check');
    	
    	
    	
    
    });
    
   
    //-------------------------------Fin del nuevo cambio ------------------------------//
    	
    	
      
      //dataSourceDetallePedido.read();
      //$('#OA_contentArea').fadeOut();
      
      var dataSourceByNombre = new kendo.data.DataSource({
        serverFiltering: true,
        transport: {
          read: {
            url: "/pedidos/ws/lista-productos-codigo/",
            dataType: "jsonp"
          },
          parameterMap: function (op) { 
          	
            return { valor: $("#OA_iptNombreProducto").val() };
          }
        }
      });

      var _WGT_OA_iptNombreProducto = $("#OA_iptNombreProducto").kendoAutoComplete({
        dataSource: dataSourceByNombre,
        minLength: 3,
        dataTextField: "codigo_nombre",
        label: {
        	content: "Artículo / Insumo / Producto",
        	floating: false
        },
        messages: {
            clear: "Limpio!",
            noData: "No se encuentra datos!"
        },
        height: 300,
        change: function(e){
        	$("#OA_iptNombreConductor_Transporte").closest('.transportes_box').removeClass('visible');
        	$("#OA_iptNombreConductor_Transporte").closest('.transportes_box').hide();
        	
        	$("#OA_iptCheckRegistro_Transporte").checkbox('uncheck');
        },
        /*headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Código</span>' +
                                '<span>stock</span>' +
                                '<span>Artículo</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el artículo</div>',
        template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.disponible #</p></span>'+
                  '<span class="k-state-default"><p>#: data.nombre #</p></span>',*/
        select: function(e){
        	
          var itemSelected = this.dataItem(e.item.index());   
          
          var _codigoArticulo = itemSelected.codigo;

          if(_codigoArticulo == '')
            {
            	SetErrMDL('#LA_iptCodigoArticulo', false);
            }
           else
            {
            	$('#LA_cntInfoSincronizacion').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');

                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-articulo/sincronizar-articulo-nuevo',
                  data: {codigoArticulo: _codigoArticulo}
                })
                .done(function(jsn){

                	if($('input[name="OA_iptProteccionEmergencia"]:checked').val() == 1)
			          {
			            SetValMDL('#OA_iptCosto', jsn.data.ars_precio_venta);            
			          }

			          SetValMDL('#OA_iptUnidadMedida', jsn.data.unm_nombre);
			          SetValMDL('#OA_iptDisponible', jsn.data.ars_disponible);
			          $('#OA_iptIdProducto').val(jsn.data.ars_art_id);
			          SetValMDL('#OA_iptCosto', jsn.data.ars_precio_venta);           
                  //$('#LA_cntInfoSincronizacion').html(jsn.html);
                });
                
              }
              
             
            
            if(e.dataItem.codigo == 26050301000001){
            	
            	$("#OA_iptNombreConductor_Transporte").closest('.transportes_box').transition({ 
            		animation : 'fade up',
            		duration  : 500, 
            		interval  : 200, 
            	});
				
            }
         
        },
        dataBound: function() {
        	
        	$("#LA_btnSincronizar").removeClass("mdl-button--primary").addClass("mdl-button--accent");
    		$("#LA_iconSincronizar").text('autorenew');
    		
          var noItems = this.list.find(".noDataMessage");
          
         // console.log(this.dataSource.view().length);

          if (!this.dataSource.view()[0]) {
            noItems.show();
            this.popup.open();
          } else {
            noItems.hide();
          }
          
          if(this.dataSource.view().length == 0){
          	
          	$('#LA_btnSincronizar').attr('disabled',false);
          }else{
          	$('#LA_btnSincronizar').attr('disabled',true);
          }
        },
        open: function(e) {
          RtrMDL('#OA_iptCantidad', false);
          RtrMDL('#OA_iptUnidadMedida', false);
          RtrMDL('#OA_iptCosto', false);
          RtrMDL('#OA_iptDisponible', false);
          //RtrMDL('#OA_iptCodigoProducto', true);
          RtrMDL('#OA_iptDescontar', false);
          RtrMDL('#OA_iptNroCuota', false);
          RtrMDL('#OA_iptCentroCosto', true);
          $('#OA_iptIdProducto').val('');
        },
        close: function(e) {
          var widget = e.sender;

        	if (!widget.shouldClose && !this.dataSource.view()[0]) {
            e.preventDefault();
          }
        }
      }).data("kendoAutoComplete");
      
      _WGT_OA_iptNombreProducto.element.on("blur", function() {
        _WGT_OA_iptNombreProducto.shouldClose = true;
	      _WGT_OA_iptNombreProducto.close();
        _WGT_OA_iptNombreProducto.shouldClose = false;
      });

      // centro de costos
      var dataSourceByCentroCosto = new kendo.data.DataSource({
        serverFiltering: true,
        transport: {
          read: {
            url: "/pedidos/ws/lista-centro-costos/",
            dataType: "jsonp"
          },
          parameterMap: function (op) {            
            return { valor: $("#OA_iptCentroCosto").val() };
          }
        }
      });

      var _WGT_OA_iptCentroCosto = $("#OA_iptCentroCosto").kendoAutoComplete({
        dataSource: dataSourceByCentroCosto,
        minLength: 3,
        dataTextField: "codigo_nombre",
        label: {
        	content: "Centro de Costo",
        	floating: false
        },
        messages: {
            clear: "Limpio!",
            noData: "No se encuentra datos!"
        },
        /*headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Código</span>' +
                                '<span>Centro costo</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',*/
        /*template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.nombre #</p></span>',*/
        select: function(e){
          var itemSelected = this.dataItem(e.item.index());          
          $('#OA_iptIdCentroCosto').val(itemSelected['id']);          
        },
        dataBound: function() {
          var noItems = this.list.find(".noDataMessage");

          if (!this.dataSource.view()[0]) {
            noItems.show();
            this.popup.open();
          } else {
            noItems.hide();
          }
        },
        open: function(e) {
          //
        },
        close: function(e) {
          var widget = e.sender;

          if (!widget.shouldClose && !this.dataSource.view()[0]) {
            e.preventDefault();
          }
        }
      }).data("kendoAutoComplete");
      
      _WGT_OA_iptCentroCosto.element.on("blur", function() {
        _WGT_OA_iptCentroCosto.shouldClose = true;
        _WGT_OA_iptCentroCosto.close();
        _WGT_OA_iptCentroCosto.shouldClose = false;
      });

      $('#OA_btnConfigListaColaborador').click(function(e){
        e.preventDefault();
        openDialogConfiguracionListadoColaborador('COLABORADOR');
      });

      $('#OA_btnDalogSelectColaborador').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al colaborador',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
            datos: {tipo: 'COLABORADOR'},
            success: function(){
              var options = {
                valueNames: [ 'nombre', 'dni' ]
              };

              var hackerList = new List('OA_dialogContentSelectColaborador', options);

              UpdateMDL();
              
              $('#OA_iptBuscarColaborador').focus();

              $('.OA_btnSelectColaborador').click(function(e){
                e.preventDefault();
                var _nombres = $(this).data('nombres');
                var _dni = $(this).data('dni');
                var _area = $(this).data('area');
                var _cargo = $(this).data('cargo');
                var _id = $(this).data('id');

                $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
                AJS.dialog2("#BP_DialogPromptMedium").hide();
                $('#OA_iptIdColaborador').val(_id);
                ClsErrMDL('#OA_iptIdColaborador', false);              
              });
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              visible: false
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar'
            }
          }
        });
      });
      
      $('#OA_btnConfigListaTrabajador').click(function(e){
        e.preventDefault();
        openDialogConfiguracionListadoColaborador('SUPERVISOR_COLABORADOR');
      });

      $('#OA_btnDalogSelectTrabajador').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al colaborador',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
            datos: {tipo: 'SUPERVISOR_COLABORADOR'},
            success: function(){
              var options = {
                valueNames: [ 'nombre', 'dni' ]
              };

              var hackerList = new List('OA_dialogContentSelectColaborador', options);

              UpdateMDL();
              
              $('#OA_iptBuscarColaborador').focus();

              $('.OA_btnSelectColaborador').click(function(e){
                e.preventDefault();
                var _nombres = $(this).data('nombres');
                var _dni = $(this).data('dni');
                var _area = $(this).data('area');
                var _cargo = $(this).data('cargo');
                var _id = $(this).data('id');

                $('#OA_infoSupervisorColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
                AJS.dialog2("#BP_DialogPromptMedium").hide();
                $('#OA_iptIdSupervisorColaborador').val(_id);
                $('#OA_msgIdSupervisorColaborador').html('');              
              });
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              visible: false
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar'
            }
          }
        });
      });

      $('#OA_btnConfigListaSupervisor').click(function(e){
        e.preventDefault();
        openDialogConfiguracionListadoColaborador('SUPERVISOR');
      });

      $('#OA_btnDalogSelectSupervisor').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al Supervisor',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
            datos: {tipo: 'SUPERVISOR'},
            success: function(){
              var options = {
                valueNames: [ 'nombre', 'dni' ]
              };

              var hackerList = new List('OA_dialogContentSelectColaborador', options);

              UpdateMDL();
              
              $('#OA_iptBuscarColaborador').focus();

              $('.OA_btnSelectColaborador').click(function(e){
                e.preventDefault();
                var _nombres = $(this).data('nombres');
                var _dni = $(this).data('dni');
                var _idarea = $(this).data('idarea');
                var _area = $(this).data('area');
                var _cargo = $(this).data('cargo');
                var _id = $(this).data('id');

                $('#OA_infoSupervisor').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
                AJS.dialog2("#BP_DialogPromptMedium").hide();
                $('#OA_iptIdSupervisorArea').val(_idarea);
                $('#OA_iptIdSupervisor').val(_id);
                $('#OA_msgIdSupervisor').html('');              
              });
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              visible: false
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar'
            }
          }
        });
      });

      $('#OA_iptEmpresa').change(function (){
        var _idEmpresa = $(this).val();
        $('#OA_iptEmpresaOrganizacion').load('/pedidos/wsg/procesos-orden-atencion/get-lista-options-persona-empresa-organizaciones', {idEmpresa: _idEmpresa, tipoOrganizacion: 0}, function(response, status, xhr){
          if(status == 'success')
          {
             SetValMDL('#OA_iptEmpresaOrganizacion', 0, false);
          }
        });
      });

      $('input[name="OA_iptTipoAsignacion"]').click(function(e){
        if ($(this).is(':checked'))
        {
          if($(this).val() == 1) // colaborador
          {
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentColaborador').fadeIn();});
            $('#panelActivo').val('OA_contentColaborador');
            ClsDsblMDL('#OA_iptDescontar', false);
            ClsDsblMDL('#OA_iptNroCuota', false);
            
          }
          if($(this).val() == 2) // área
          {
            $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un colaborador</span><span class="mdl-list__item-sub-title">-----</span>');
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentArea').fadeIn();});
            $('#panelActivo').val('OA_contentArea');
            SetDsblMDL('#OA_iptDescontar', false);
            SetDsblMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptDescontar', false);
            RtrMDL('#OA_iptNroCuota', false);
            $('#OA_iptIdSupervisorArea').val('');
            $('#OA_iptIdSupervisor').val('');
            $('#OA_iptIdColaboradorSupervisor').val('');
            $('#OA_iptIdColaborador').val('');
          }
        }
      });

      $('input[name="OA_iptTipoPedido"]').click(function(e){
        var _valiptTipoPedido = $(this).val();

        if(_valiptTipoPedido == 2 || _valiptTipoPedido == 3)// urgencia o emergencia
        {
          $.get('/pedidos/wsg/procesos-orden-atencion/verificar-tipo-pedido').done(function(data){
            
            if(data.status == 1)
            {
              MainDialog({
                tipo: 'prompt',
                titulo: 'Editar motivo del pedido',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                  url: '/pedidos/wsg/procesos-orden-atencion/editar-motivo-pedido',
                  frmAjx:{
                    idFrm: '#OA_frmDescripcionUrgenciaEmergencia',
                    success: function (data){
                      if (data.status == 1){
                        if(data.error.OA_iptMotivoEdit !== undefined && data.error.OA_iptMotivoEdit != '')
                        {
                          SetErrMDL('#OA_iptMotivoEdit', false);
                        }
                      }
                    }
                  },
                  success: function(){
                    UpdateMDL();
                  }
                },
                botones: {
                  aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    visible: true
                  },
                  cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar',
                    click: function(){
                      
                      RtrMDL('input[name="OA_iptTipoPedido"]', false);
                      SetValMDL('#OA_iptTipoPedido-1', false);
                    }
                  }
                }
              });
            }
          }, "json");
        }
      });

      $('input[name="OA_iptProteccionEmergencia"]').click(function(e){
        if ($(this).is(':checked'))
        {
          if($(this).val() == 1)  // SI  es proteccion o emergencia          
          {
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentSupervisor').fadeIn();});
            $('#panelActivo').val('OA_contentSupervisor');
            RtrMDL('#OA_iptNombreProducto', true);
            RtrMDL('#OA_iptCantidad', false);
            RtrMDL('#OA_iptUnidadMedida', false);
            RtrMDL('#OA_iptCosto', false);
            RtrMDL('#OA_iptDisponible', false);
            ClsDsblMDL('#OA_iptDescontar', false);
            ClsDsblMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptCentroCosto', true);
            RtrMDL('#OA_iptTipoAsignacion-2', false);
            SetValMDL('#OA_iptTipoAsignacion-1','', false);
            SetDsblMDL('#OA_iptTipoAsignacion-1', false);
            SetDsblMDL('#OA_iptTipoAsignacion-2', false);
            $('#OA_iptIdProducto').val('');
            $('#OA_iptIdSupervisorArea').val('');
            $('#OA_iptIdSupervisor').val('');
            $('#OA_iptIdColaboradorSupervisor').val('');
            $('#OA_iptIdColaborador').val('');
            $("#rsSemanaActual").attr('disabled',false);
            $('#OA_iptPeriodoSemana').val('');
            $('#OA_iptPeriodoSemana option[value="0"]').attr("selected",true);
            $('#OA_iptPeriodoSemana option[value="0"]').text("Seleccione una semana...");
            
          }
          if($(this).val() == 2) //NO es proteccion o emergencia
          {
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentColaborador').fadeIn();});
            $('#panelActivo').val('OA_contentColaborador');
            RtrMDL('#OA_iptNombreProducto', true);
            RtrMDL('#OA_iptCantidad', false);
            RtrMDL('#OA_iptUnidadMedida', false);
            RtrMDL('#OA_iptCosto', false);
            RtrMDL('#OA_iptDisponible', false);
            RtrMDL('#OA_iptDescontar', false);
            RtrMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptCentroCosto', true);
            $('#OA_infoSupervisor').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un supervisor</span><span class="mdl-list__item-sub-title">-----</span>');            
            $('#OA_infoSupervisorColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un colaborador</span><span class="mdl-list__item-sub-title">-----</span>');          
            $('#OA_iptIdSupervisorColaborador').val('');
            $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un colaborador</span><span class="mdl-list__item-sub-title">-----</span>');
            ClsDsblMDL('#OA_iptTipoAsignacion-1', false);
            ClsDsblMDL('#OA_iptTipoAsignacion-2', false);
            SetValMDL('#OA_iptTipoAsignacion-1','', false);
            RtrMDL('#OA_iptTipoAsignacion-2', false);
            $('#OA_iptIdProducto').val('');
            $('#OA_iptIdSupervisorArea').val('');
            $('#OA_iptIdSupervisor').val('');
            $('#OA_iptIdColaboradorSupervisor').val('');
            $('#OA_iptIdColaborador').val('');
            $("#rsSemanaActual").attr('disabled',true);
            $('#OA_iptPeriodoSemana').val('');
            $('#OA_iptPeriodoSemana option[value="0"]').attr("selected",true);
            $('#OA_iptPeriodoSemana option[value="0"]').text("Seleccione una semana...");
          }
        }
      });
            
      $('#OA_btnAgregarItem').click(function(e){
        e.preventDefault();

        var _OA_iptProteccionEmergencia = $('input[name="OA_iptProteccionEmergencia"]:checked').val();
        var _OA_iptTipoAsignacion = $('input[name="OA_iptTipoAsignacion"]:checked').val();
        var _OA_iptIdProducto = $('#OA_iptIdProducto').val();
        var _OA_iptIdCentroCosto = $('#OA_iptIdCentroCosto').val();
        var _OA_iptNombreProducto = $('#OA_iptNombreProducto').val();
        var _OA_iptCosto = $('#OA_iptCosto').val();
        var _OA_iptDisponible = $('#OA_iptDisponible').val();
        var _OA_iptCantidad = $('#OA_iptCantidad').val();
        var _OA_iptDescontar = $('#OA_iptDescontar:checked').val();
        var _OA_iptNroCuota = $('#OA_iptNroCuota').val();
        var _OA_iptComentario = $('#OA_iptComentario').val();
        var _OA_iptEmpresa = $('#OA_iptEmpresa').val();
        var _OA_iptEmpresaArea = $('#OA_iptEmpresaArea').val();
        var _OA_iptIdSupervisorArea = $('#OA_iptIdSupervisorArea').val();
        var _OA_iptIdSupervisor = $('#OA_iptIdSupervisor').val();
        var _OA_iptIdSupervisorColaborador = $('#OA_iptIdSupervisorColaborador').val();        
        var _OA_iptIdColaborador = $('#OA_iptIdColaborador').val();
        var _OA_iptIdColaborador = $('#OA_iptIdColaborador').val();
        var _OA_iptReposicion = $('#OA_iptReposicion:checked').val();
        var _OA_iptTipoItem = $('input[name="OA_iptTipoItem"]:checked').val();
        
        var _OA_iptNombreConductor_Transporte = $("#OA_iptNombreConductor_Transporte").val();
        var _OA_iptFechaAbastecimiento_Transporte = $("#OA_iptFechaAbastecimiento_Transporte").val();
        var _OA_iptSelectUnidad_Transporte = $("#OA_iptSelectUnidad_Transporte").val();
        var _OA_iptCheckRegistro_Transporte = $("#OA_iptCheckRegistro_Transporte input").prop('checked');

        $.ajax({
          method: 'POST',
          url: '/pedidos/wsg/procesos-orden-atencion/agregar-item-pedido',
          data: {
          	OA_iptProteccionEmergencia: _OA_iptProteccionEmergencia,
          	OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
          	OA_iptIdProducto: _OA_iptIdProducto,
          	OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
          	OA_iptNombreProducto: _OA_iptNombreProducto,
          	OA_iptCosto: _OA_iptCosto,
          	OA_iptDisponible: _OA_iptDisponible,
          	OA_iptCantidad: _OA_iptCantidad,
          	OA_iptDescontar: _OA_iptDescontar,
          	OA_iptNroCuota: _OA_iptNroCuota,
          	OA_iptComentario: _OA_iptComentario,
          	OA_iptEmpresa: _OA_iptEmpresa,
          	OA_iptEmpresaArea: _OA_iptEmpresaArea,
          	OA_iptIdSupervisorArea: _OA_iptIdSupervisorArea,
          	OA_iptIdSupervisor: _OA_iptIdSupervisor,
          	OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
          	OA_iptIdColaborador: _OA_iptIdColaborador,
          	OA_iptEsNuevo: 0,
          	OA_iptEsRequerimiento: 0,
          	OA_iptReposicion: _OA_iptReposicion,
          	OA_iptTipoItem: _OA_iptTipoItem,
          	
          	// -- Transportes -- //
          	OA_iptNombreConductor_Transporte : _OA_iptNombreConductor_Transporte,
          	OA_iptFechaAbastecimiento_Transporte: _OA_iptFechaAbastecimiento_Transporte,
          	OA_iptSelectUnidad_Transporte: _OA_iptSelectUnidad_Transporte,
          	OA_iptCheckRegistro_Transporte: _OA_iptCheckRegistro_Transporte
          }
        })
        .done(function(jsn){
          var rsp = $.parseJSON(jsn);
          
          if(rsp.status == 2)
          {
            gregarItemAfter();
          }
          else if(rsp.status == 1)
          {
            if(rsp.error.OA_iptEmpresa !== undefined && rsp.error.OA_iptEmpresa != '')
            {
              SetErrMDL('#OA_iptEmpresa', false);
            }
            if(rsp.error.OA_iptEmpresaArea !== undefined && rsp.error.OA_iptEmpresaArea != '')
            {
              SetErrMDL('#OA_iptEmpresaArea', false);
            }
            if(rsp.error.OA_iptIdColaborador !== undefined && rsp.error.OA_iptIdColaborador != '')
            {
              $('#OA_msgIdColaborador').html(rsp.error.OA_iptIdColaborador);
            }
            if(rsp.error.OA_iptIdProducto !== undefined && rsp.error.OA_iptIdProducto != '')
            {
              //SetErrMDL('#OA_iptCodigoProducto', true);
              SetErrMDL('#OA_iptNombreProducto', true);
            }
            if(rsp.error.OA_iptCosto !== undefined && rsp.error.OA_iptCosto != '')
            {
              SetErrMDL('#OA_iptCosto', false);
            }
            if(rsp.error.OA_iptCantidad !== undefined && rsp.error.OA_iptCantidad != '')
            {
              SetErrMDL('#OA_iptCantidad', false);
            }
            if(rsp.error.OA_iptNroCuota !== undefined && rsp.error.OA_iptNroCuota != '')
            {
              SetErrMDL('#OA_iptNroCuota', false);
            }
            if(rsp.error.OA_iptCentroCosto !== undefined && rsp.error.OA_iptCentroCosto != '')
            {
              SetErrMDL('#OA_iptCentroCosto', true);
            }
            if(rsp.error.OA_iptIdSupervisor !== undefined && rsp.error.OA_iptIdSupervisor != '')
            {
              $('#OA_msgIdSupervisor').html(rsp.error.OA_iptIdSupervisor);
            }
            if(rsp.error.OA_iptIdSupervisorColaborador !== undefined && rsp.error.OA_iptIdSupervisorColaborador != '')
            {
              $('#OA_msgIdSupervisorColaborador').html(rsp.error.OA_iptIdSupervisorColaborador);
            }
            if(rsp.error.OA_iptComentario !== undefined && rsp.error.OA_iptComentario != '')
            {
              SetErrMDL('#OA_iptComentario', false);
            }
            
            // -- Parte de Transporte --//
            
            if(rsp.error.OA_iptFechaAbastecimiento_Transporte !== undefined && rsp.error.OA_iptFechaAbastecimiento_Transporte != '')
            {
              $("#OA_iptFechaAbastecimiento_Transporte").closest('.segment.error').transition('shake');
              $("#OA_iptFechaAbastecimiento_Transporte").closest('.segment.error').removeClass('teal').addClass('red');
              $("#OA_iptFechaAbastecimiento_Transporte").focus();
              
              $.toast({
              	class: 'error',
              	message: rsp.error.OA_iptFechaAbastecimiento_Transporte
              });
              
            }else{
            	$("#OA_iptFechaAbastecimiento_Transporte").closest('.segment.error').removeClass('red').addClass('teal');
            }
            
            if(rsp.error.OA_iptSelectUnidad_Transporte !== undefined && rsp.error.OA_iptSelectUnidad_Transporte != '')
            {
              $("#OA_iptSelectUnidad_Transporte").closest('.segment.error').transition('shake');
              $("#OA_iptSelectUnidad_Transporte").closest('.segment.error').removeClass('teal').addClass('red');
              $("#OA_iptSelectUnidad_Transporte").focus();
              $.toast({
              	class: 'error',
              	message: rsp.error.OA_iptSelectUnidad_Transporte
              });
              
            }else{
            	$("#OA_iptSelectUnidad_Transporte").closest('.segment.error').removeClass('red').addClass('teal');
            }
            
            if(rsp.error.OA_iptNombreConductor_Transporte !== undefined && rsp.error.OA_iptNombreConductor_Transporte != '')
            {
              $("#OA_iptNombreConductor_Transporte").closest('.segment.error').transition('shake');
              $("#OA_iptNombreConductor_Transporte").closest('.segment.error').removeClass('teal').addClass('red');
              $("#OA_iptNombreConductor_Transporte").focus();
              $.toast({
              	class: 'error',
              	message: rsp.error.OA_iptNombreConductor_Transporte
              });
              
            }else{
            	$("#OA_iptNombreConductor_Transporte").closest('.segment.error').removeClass('red').addClass('teal');
            }
            
            // ----------------------------------------- //
            
          }
          else if(rsp.status == 3)
          {
            MainDialog({
              tipo: 'alert',
              titulo: 'Cuidado!',
              contenido: 'El artículo ya esta asignado',
              idDialog: '#BP_DialogAlert',
              botones: {
                aceptar: {
                  idAceptar: '#BP_btnDialogAceptar',
                  visible: true
                }
              }
            });
          }
          else if(rsp.status == 4)
          {
            _urlPost = '/pedidos/wsg/procesos-orden-atencion/agregar-item-pedido';
            _dataPost = {OA_iptProteccionEmergencia: _OA_iptProteccionEmergencia,
                         OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
                         OA_iptIdColaborador: _OA_iptIdColaborador,
                         OA_iptIdProducto: _OA_iptIdProducto,
                         OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
                         OA_iptNombreProducto: _OA_iptNombreProducto,
                         OA_iptCosto: _OA_iptCosto,
                         OA_iptCantidad: _OA_iptCantidad,
                         OA_iptDescontar: _OA_iptDescontar,
                         OA_iptNroCuota: _OA_iptNroCuota,
                         OA_iptComentario: _OA_iptComentario,
                         OA_iptEmpresa: _OA_iptEmpresa,
                         OA_iptEmpresaArea: _OA_iptEmpresaArea,
                         OA_iptIdSupervisorArea: _OA_iptIdSupervisorArea,
                         OA_iptIdSupervisor: _OA_iptIdSupervisor,
                         OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
                         OA_iptEsNuevo: 1,
                         OA_iptEsRequerimiento: 1,
                         OA_iptReposicion: _OA_iptReposicion,
                         OA_iptTipoItem: _OA_iptTipoItem,
                         
                         // -- Transportes -- //
                         
                        OA_iptNombreConductor_Transporte : _OA_iptNombreConductor_Transporte,
          				OA_iptFechaAbastecimiento_Transporte: _OA_iptFechaAbastecimiento_Transporte,
          				OA_iptSelectUnidad_Transporte: _OA_iptSelectUnidad_Transporte,
          				OA_iptCheckRegistro_Transporte: _OA_iptCheckRegistro_Transporte
            };
            
            MainDialog({
              tipo: 'confirm',
              titulo: 'Advertencia!',
              contenido: 'El artículo, insumo o producto que desea agregar no existe. ¿Desea procesarlo como requerimiento?.',
              idDialog: '#BP_DialogConfirm',
              botones: {
                aceptar: {
                  idAceptar: '#BP_btnDialogConfirmar',
                  visible: true,
                  click: function(){
                    $.ajax({
                      method: 'POST',
                      url: _urlPost,
                      data: _dataPost
                    })
                    .done(function(jsn){
                      gregarItemAfter();                      
                    });
                  }
                },
                cancelar: {
                  idCancelar: '#BP_btnDialogCancelar'
                }
              }
            });
          }
          else if(rsp.status == 5)
          {
          	_urlPost = '/pedidos/wsg/procesos-orden-atencion/agregar-item-pedido';
            _dataPost = {OA_iptProteccionEmergencia: _OA_iptProteccionEmergencia,
                         OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
				         OA_iptIdColaborador: _OA_iptIdColaborador,
				         OA_iptIdProducto: _OA_iptIdProducto,
                         OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
				         OA_iptNombreProducto: _OA_iptNombreProducto,
                         OA_iptCosto: _OA_iptCosto,
				         OA_iptCantidad: _OA_iptCantidad,
				         OA_iptDescontar: _OA_iptDescontar,
                         OA_iptNroCuota: _OA_iptNroCuota,
				         OA_iptComentario: _OA_iptComentario,
                         OA_iptEmpresa: _OA_iptEmpresa,
                         OA_iptEmpresaArea: _OA_iptEmpresaArea,
                         OA_iptIdSupervisorArea: _OA_iptIdSupervisorArea,
                         OA_iptIdSupervisor: _OA_iptIdSupervisor,
                         OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
            			 OA_iptEsNuevo: 0,
                         OA_iptEsRequerimiento: 1,
                         OA_iptReposicion: _OA_iptReposicion,
                         OA_iptTipoItem: _OA_iptTipoItem,
                         
                         // -- Transportes --  //
                         
                         OA_iptNombreConductor_Transporte : _OA_iptNombreConductor_Transporte,
                         OA_iptFechaAbastecimiento_Transporte: _OA_iptFechaAbastecimiento_Transporte,
                         OA_iptSelectUnidad_Transporte: _OA_iptSelectUnidad_Transporte,
                         OA_iptCheckRegistro_Transporte: _OA_iptCheckRegistro_Transporte
            };
            
            MainDialog({
              tipo: 'confirm',
              titulo: 'Advertencia!',
              contenido: 'El stock del artículo es menor a la cantidad que ha ingresado. ¿Desea procesar la diferencia como requerimiento?.',
              idDialog: '#BP_DialogConfirm',
              botones: {
                aceptar: {
                  idAceptar: '#BP_btnDialogConfirmar',
                  visible: true,
                  click: function(){
                    $.ajax({
                      method: 'POST',
                      url: _urlPost,
                      data: _dataPost
                    })
                    .done(function(jsn){

                      var rsp = $.parseJSON(jsn);
                      
                      if(rsp.status == 2)
                      {
                        gregarItemAfter();
                      }
                      else if(rsp.status == 3)
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Cuidado!',
                          contenido: 'El artículo ya esta asignado',
                          idDialog: '#BP_DialogAlert',
                          botones: {
                            aceptar: {
                              idAceptar: '#BP_btnDialogAceptar',
                              visible: true
                            }
                          }
                        });
                      }
                    });
                  }
                },
                cancelar: {
                  idCancelar: '#BP_btnDialogCancelar'
                }
              }
            });
          }

        });
      });

      var gregarItemAfter = function(){
        var dataMsjAgregarItem = {message: 'El producto ha sido Agregado correctamente!'};            
        var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

        mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

        $('#OA_iptIdProducto').val('');
        $('#OA_iptIdCentroCosto').val('');
            
        RtrMDL('#OA_iptCantidad', false);
        RtrMDL('#OA_iptUnidadMedida', false);
        RtrMDL('#OA_iptCosto', false);
        RtrMDL('#OA_iptDisponible', false);
        //RtrMDL('#OA_iptCodigoProducto', true);
        RtrMDL('#OA_iptNombreProducto', true);
        RtrMDL('#OA_iptDescontar', false);
        RtrMDL('#OA_iptNroCuota', false);
        RtrMDL('#OA_iptCentroCosto', true);
        RtrMDL('#OA_iptComentario', false);
        RtrMDL('#OA_iptReposicion', false);
        
        $("#OA_iptNombreConductor_Transporte").val('');
        $("#OA_iptFechaAbastecimiento_Transporte").closest('.calendar').calendar('clear');
        let dropdownlist = $("#OA_iptSelectUnidad_Transporte").data("kendoDropDownList");
    	dropdownlist.value(-1);
    	
    	$(".segment.error").removeClass('red').addClass('teal');
    	
    	$(".transportes_box").removeClass('visible');
        $(".transportes_box").hide();
        $("#OA_iptCheckRegistro_Transporte").checkbox('uncheck');
          
        dataSourceDetallePedido.read();
      }

      $('#OA_frmOrdenAtencion').ajaxForm({
        dataType: 'json',
        success: function (data){
          if(data.status == 1)
          {
            if(data.error.OA_iptEmpresaOrganizacion !== undefined && data.error.OA_iptEmpresaOrganizacion != '')
            {
              SetErrMDL('#OA_iptEmpresaOrganizacion', false);
            }
            if(data.error.OA_iptPeriodoSemana !== undefined && data.error.OA_iptPeriodoSemana != '')
			{
			  SetErrMDL('#OA_iptPeriodoSemana', false);
			}
			if(data.error.error_semana_programacion !== undefined && data.error.error_semana_programacion != '')
			{
			  alert(data.error.error_semana_programacion);
			}
          }
          if (data.status == 2){
            location.href = '/#pedidos/listado-pedido';
          }
        }
      });
			
    }

    function openDialogConfiguracionListadoColaborador(tipoColaborador){
      
      var _tipoColaborador = tipoColaborador;

      if(_tipoColaborador == 'SUPERVISOR')
      {
        var _titulo = 'Configuración de listado Supervisor';
      }
      else
      {
        var _titulo = 'Configuración de listado Colaborador';
      }
      
      MainDialog({
          tipo: 'prompt',
          titulo: _titulo,
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/configuracion-busqueda-colaborador',
            datos: {tipo: _tipoColaborador},
            success: function(){
              UpdateMDL();
              
              $("#LC_iptFiltroTipoTrabajador").kendoMultiSelect({
                dataBound: function(e) {
                  SetKNDtoMDL('#LC_iptFiltroTipoTrabajador', 'multiselect');                  
                }
              }).data("kendoMultiSelect");
            },
            frmAjx: {
              idFrm: '#LC_frmConfiguracionListadoColaborador',
              success: function (data){

              }
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              texto: 'Asignar',
              visible: true
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar'
            }
          }
        });
    }
    
    function kendoDropDownList(objeto){
		
		objeto.input.kendoDropDownList({
			autoClose: false,
			filter: "contains",
			fillMode: "flat",
			rounded: "large",
			optionLabelTemplate: '<div class="ui basic  teal label fluid center aligned"> Seleccione Unidad <i class="truck icon"></i></div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			dataSource: {
				transport: {
					read: {
						url: objeto.url,
						dataType: "jsonp"
					},
				},
				schema: {
					data: 'data',
					total: 'count'
				}
			},
			label: (objeto.label) ? { content: objeto.label } : false,
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});
		
	}
    
  </script>
<?php } else { ?>
    <div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>Registre sus pedidos en la nueva empresa.</h4>
    </div> 
    </div>  
    <script type="text/javascript">
        var startPage = function(){}
    </script>
<?php } ?>