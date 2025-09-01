<form class="mdl-grid mdl-grid--no-spacing" name="AE_frmNuevoEvento" id="AE_frmNuevoEvento" method="POST" action="/main/wsg/procesos-listado-agenda/guardar-evento">
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--3-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="AE_iptTipoAccion" id="AE_iptTipoAccion">            
            <option value="1">Evento</option>
            <option value="2">Tarea</option>
          </select>
          <label class="mdl-textfield__label" for="AE_iptTipoAccion">Tipo:</label>  
          <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
			</div>
			<div class="mdl-cell mdl-cell--9-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="AE_iptTitulo" id="AE_iptTitulo" type="text" value="" />
			    <label class="mdl-textfield__label" for="AE_iptTitulo">Título del evento</label>
			    <span class="mdl-textfield__error AE_iptTitulo">Ingrese el título del evento</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--12-col">
	      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AE_iptTodoElDia">
				  <input type="checkbox" id="AE_iptTodoElDia" name="AE_iptTodoElDia" class="mdl-checkbox__input" value="1">
				  <span class="mdl-checkbox__label AE_iptTodoElDia">El evento es todo el día</span>
				</label>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptFechaInicio" id="AE_iptFechaInicio" type="text" value="{{ fechaInicio }}">
			    <label class="mdl-textfield__label" for="AE_iptFechaInicio">Fecha inicio</label>
			    <span class="mdl-textfield__error AE_iptFechaInicio">Ingrese fecha inicio</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptFechaFin" id="AE_iptFechaFin" type="text" value="{{ fechaFin }}">
			    <label class="mdl-textfield__label" for="AE_iptFechaFin">Fecha fin</label>
			    <span class="mdl-textfield__error AE_iptFechaFin">Ingrese fecha fin</span>
			  </div>
		  </div>

		  <div class="mdl-cell mdl-cell--12-col" id="AE_cntIptDescripcion">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
				  <textarea class="mdl-textfield__input" type="text" rows= "3"  name="AE_iptDescripcion" id="AE_iptDescripcion"></textarea>
				  <label class="mdl-textfield__label" for="AE_iptDescripcion">Descripción del evento</label>
					<span class="mdl-textfield__error AE_iptDescripcion">Ingrese la descripción del evento</span>
				</div>
			</div>

		  <div class="mdl-cell mdl-cell--11-col" id="AE_cntIptTarea">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
				  <input class="mdl-textfield__input" name="AE_iptTarea" id="AE_iptTarea" type="text" value="" />
				  <label class="mdl-textfield__label" for="AE_iptTarea">Descripción de la tarea</label>
					<span class="mdl-textfield__error AE_iptTarea">Ingrese la tarea</span>
				</div>
			</div>
			<div class="mdl-cell mdl-cell--1-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle" id="AE_cntBtnAddTare">
        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="AE_btnAddTarea"><i class="material-icons">playlist_add</i></button>
      </div>
      <div class="mdl-cell mdl-cell--12-col" id="AE_cntTareas">      	
				<table class="mdl-data-table mdl-js-data-table" width="100%">
				  <tbody id="AE_cntTareasItems">				    
				  </tbody>
				</table>
      </div>

		  <div class="mdl-cell mdl-cell--3-col">
		  	<label class="mdl-typography--caption">Color evento:</label>
			  <div id="AE_iptColorEventoContenido"></div>
			  <input type="hidden" name="AE_iptColorEvento" id="AE_iptColorEvento" value="#2e86c1" />
			</div>

		  <div class="mdl-cell mdl-cell--9-col">
			  <input name="AE_iptAdjunto" id="AE_iptAdjunto" type="file" />
			</div>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--5-col">
				<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
			    <label for="AE_iptRecordatorio" class="mdl-switch mdl-js-switch mdl-js-ripple-effect">
					  <input type="checkbox" name="AE_iptRecordatorio" id="AE_iptRecordatorio" class="mdl-switch__input" value="1">
					  <span class="mdl-switch__label">Recordatorio</span>
					</label>
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptFechaRecordatorioComienzo" id="AE_iptFechaRecordatorioComienzo" type="text" value="{{ fechaHoy }}" disabled="disabled">
			    <label class="mdl-textfield__label" for="AE_iptFechaRecordatorioComienzo">Fecha comienzo</label>
			    <span class="mdl-textfield__error AE_iptFechaRecordatorioComienzo">Ingrese fecha comienzo</span>
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--3-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptHoraRecordatorio" id="AE_iptHoraRecordatorio" type="text" value="00:00" disabled="disabled">
			    <label class="mdl-textfield__label" for="AE_iptHoraRecordatorio">Hora a recordar</label>
			    <span class="mdl-textfield__error AE_iptHoraRecordatorio">Ingrese la hora</span>
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuencia-1">
			      <input type="radio" id="AE_iptRecordatorioFrecuencia-1" class="mdl-radio__button" name="AE_iptRecordatorioFrecuencia" value="1" disabled="disabled" checked="checked">
			      <span class="mdl-radio__label">Diario</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuencia-2">
			      <input type="radio" id="AE_iptRecordatorioFrecuencia-2" class="mdl-radio__button" name="AE_iptRecordatorioFrecuencia" value="2" disabled="disabled">
			      <span class="mdl-radio__label">Interdiario</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuencia-3">
			      <input type="radio" id="AE_iptRecordatorioFrecuencia-3" class="mdl-radio__button" name="AE_iptRecordatorioFrecuencia" value="3" disabled="disabled">
			      <span class="mdl-radio__label">Semanal</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuencia-4">
			      <input type="radio" id="AE_iptRecordatorioFrecuencia-4" class="mdl-radio__button" name="AE_iptRecordatorioFrecuencia" value="4" disabled="disabled">
			      <span class="mdl-radio__label">Mensual</span>
			    </label>
			    <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="AE_iptRecordatorioFrecuencia">Frecuencia del recordatorio</label>
			    <span class="mdl-textfield__error AE_iptRecordatorioFrecuencia">Seleccione una općión!</span>          
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptTipoEvento-1">
			      <input type="radio" id="AE_iptTipoEvento-1" class="mdl-radio__button" name="AE_iptTipoEvento" value="1" checked>
			      <span class="mdl-radio__label">Público</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptTipoEvento-2">
			      <input type="radio" id="AE_iptTipoEvento-2" class="mdl-radio__button" name="AE_iptTipoEvento" value="2">
			      <span class="mdl-radio__label">Privado</span>
			    </label>
			    <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="AE_iptTipoEvento">Tipo de evento</label>
			    <span class="mdl-textfield__error AE_iptTipoEvento">Seleccione una općión!</span>          
			  </div>
		  </div>
			<div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
				<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AE_iptTodosInvitados">
				  <input type="checkbox" id="AE_iptTodosInvitados" name="AE_iptTodosInvitados" class="mdl-checkbox__input" value="1">
				  <span class="mdl-checkbox__label AE_iptTodosInvitados">Invitar a todos</span>
				</label>
		  </div>
			<div class="mdl-cell mdl-cell--12-col">
			  <input class="mdl-textfield__input" name="AE_iptUsuario" id="AE_iptUsuario" type="text" value="" />
		  </div>
			<div class="mdl-cell mdl-cell--12-col" id="AE_cntListaInvitados">
				<p class="mdl-color-emergencia-_ext AE_iptInvitados"></p>
			</div>
		</div>
	</div>

	<input type="hidden" name="AE_iptArchivoNombreUpload" id="AE_iptArchivoNombreUpload" value="" />
  <input type="hidden" name="AE_iptArchivoExtUpload" id="AE_iptArchivoExtUpload" value="" />
  <input type="hidden" name="AE_iptArchivoTmp" id="AE_iptArchivoTmp" value="" />
</form>