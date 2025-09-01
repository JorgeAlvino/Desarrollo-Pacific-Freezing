<form class="mdl-grid" name="PA_frmNuevaComision" id="PA_frmNuevaComision" method="POST" action="/main/wsg/procesos-listado-comisiones/guardar-comision">
	{# <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="PA_iptTipoComision-1">
        <input type="radio" id="PA_iptTipoComision-1" class="mdl-radio__button" name="PA_iptTipoComision" value="1" checked>
        <span class="mdl-radio__label">Comisión del día</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="PA_iptTipoComision-2">
        <input type="radio" id="PA_iptTipoComision-2" class="mdl-radio__button" name="PA_iptTipoComision" value="2">
        <span class="mdl-radio__label">Comisión programada</span>
      </label>
      <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="PA_iptRetorno">Tipo de comisión:</label>
      <span class="mdl-textfield__error">seleccione una opción</span>
    </div>
  </div> #}
  
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
      <input class="" name="PA_iptFechaComision" id="PA_iptFechaComision" type="text" value="{{ fechaHoy }}">
      <span class="mdl-textfield__error PA_iptFechaComision">Ingrese fecha comisión</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
	  <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
	    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="PA_iptRetorno-1">
	      <input type="radio" id="PA_iptRetorno-1" class="mdl-radio__button" name="PA_iptRetorno" value="1" checked>
	      <span class="mdl-radio__label">Si</span>
	    </label>
	    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="PA_iptRetorno-2">
	      <input type="radio" id="PA_iptRetorno-2" class="mdl-radio__button" name="PA_iptRetorno" value="2">
	      <span class="mdl-radio__label">No</span>
	    </label>
	    <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="PA_iptRetorno">¿Retornas a la oficina?:</label>
	    <span class="mdl-textfield__error">Input is not a number!</span>          
	  </div>
	</div>
	<div class="mdl-cell mdl-cell--4-col" id="PA_cntHoraRetornoComision" style="display: none;">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
      <input class="" name="PA_iptHoraRetornoComision" id="PA_iptHoraRetornoComision" type="text" value="09:00 a.m.">
      <span class="mdl-textfield__error PA_iptHoraRetornoComision">Ingrese la hora</span>
    </div>
	</div>
  <div class="mdl-cell mdl-cell--12-col">
	  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
	    <textarea class="mdl-textfield__input" type="text" rows= "4"  name="PA_iptContenidoComision" id="PA_iptContenidoComision" ></textarea>
	    <label class="mdl-textfield__label" for="PA_iptContenidoComision">Motivo de salida</label>
		  <span class="mdl-textfield__error">Ingrese el motivo</span>
	  </div>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<p class="mdl-color-error-_ext" id="PA_msjErrorGeneral"></p>
	</div>
</form>