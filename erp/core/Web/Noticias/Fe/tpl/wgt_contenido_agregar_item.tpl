<form class="mdl-grid" name="RN_frmContenidoRegistroItem" id="RN_frmContenidoRegistroItem"
	action="/noticias/wsg/procesos-registro-noticia/registrar-item" method="POST">

	<input type="hidden" id="RN_iptIdNoticia" name="RN_iptIdNoticia" value="{{idNoticia}}">

	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
			<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RN_iptTipoNoticia-1">
				<input type="radio" id="RN_iptTipoNoticia-1" class="mdl-radio__button" name="RN_iptTipoNoticia"
					value="1" checked>
				<span class="mdl-radio__label">Normal</span>
			</label>

			<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RN_iptTipoNoticia-2">
				<input type="radio" id="RN_iptTipoNoticia-2" class="mdl-radio__button" name="RN_iptTipoNoticia"
					value="2">
				<span class="mdl-radio__label">Importante</span>
			</label>

			<label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="RN_iptTipoNoticia">Tipo de
				noticia:</label>
			<span class="mdl-textfield__error">Seleccione tipo de noticia</span>
		</div>
	</div>
	
	<div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
    	<input name="NI_fileAdjunto" id="NI_fileAdjunto" type="file" />
	</div>

	  <input type="hidden" name="NI_fileArchivoNombreUpload" id="NI_fileArchivoNombreUpload" value="" />
	  <input type="hidden" name="NI_fileArchivoExtUpload" id="NI_fileArchivoExtUpload" value="" />
	  <input type="hidden" name="NI_fileArchivoTmp" id="NI_fileArchivoTmp" value="" />

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<textarea class="mdl-textfield__input" type="text" rows="2" name="LN_iptTituloNoticia"
				id="LN_iptTituloNoticia"></textarea>
			<label class="mdl-textfield__label" for="LN_iptTituloNoticia">Título de la noticia</label>
			<span class="mdl-textfield__error">Ingrese el título</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<textarea class="mdl-textfield__input" type="text" rows="4" name="LN_iptDescripcionNoticia"
				id="LN_iptDescripcionNoticia"></textarea>
			<label class="mdl-textfield__label" for="LN_iptDescripcionNoticia">Descripción noticia</label>
			<span class="mdl-textfield__error">Ingrese una descripción</span>
		</div>
	</div>

</form>