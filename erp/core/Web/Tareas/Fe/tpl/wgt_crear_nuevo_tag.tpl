<form name="frm" id="Evt_FormRegistroTag" action="/tareas/wsg/procesos-registro-tag/registro-tag" method="post">
	
	<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
					<p><small><strong>Descripcion:</strong></small></p>
					<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
						
						<input class="mdl-textfield__input" type="text" id="Evt_TagDescripcion" maxlength="15" name="Evt_TagDescripcion" autocomplete="false">
						<label class="mdl-textfield__label" for="Evt_TagDescripcion">Descripcion del tag...</label>
						<span class="mdl-textfield__error" id="error-Evt_TagDescripcion">error</span>
						
					</div>
				
			</div>
			<div class="mdl-cell mdl-cell--12-col">
					<p><small><strong>Color:</strong></small></p>
						<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
						
						<input class="mdl-textfield__input" type="color" id="Evt_TagColor" name="Evt_TagColor">
						<label class="mdl-textfield__label" for="Evt_TagColor">Color</label>
						<span class="mdl-textfield__error" id="error-Evt_TagColor">error</span>
						
					</div>
			</div>
	</div>
</form>