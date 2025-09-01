<div class="mdl-grid">

	<div class="mdl-cell mdl-cell--12-col">
		<p><small><strong>Enviado por:</strong></small></p>
	</div>
	
	<div class="mdl-cell mdl-cell--6-col">
		
		<div class="mdl-grid ">
			
			<div class="mdl-cell mdl-cell--12-col">
				<ul class="demo-list-two mdl-list" style="border-right: 1px solid;">
				  <li class="mdl-list__item mdl-list__item--two-line" >
				    <span class="mdl-list__item-primary-content">
				      <i class="material-icons mdl-list__item-icon" style="color:green;">mail_outline</i>
				      <span style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">{{datos['prs_nombres']}} {{datos['prs_apellido_paterno']}}</span>
				      <span class="mdl-list__item-sub-title">{{ rsOrganizacionPrincipal['organizacion'] }} - {{ rsEmpresaPrincipal['cargo'] }}</span>
				    </span>
				    <span class="mdl-list__item-secondary-content">
				    </span>
				  </li>
				</ul>
			</div>
	
		</div>
	</div>
	
	<div class="mdl-cell mdl-cell--6-col">
		
		<div class="mdl-grid">
			
			{% if datos['tar_fecha_limite'] != '' %}
			
			<div class="mdl-cell mdl-cell--5-col">
        		<p><small><strong>Empieza:</strong></small></p>
        		<p>{{datos['tar_fecha_registro']}}</p>
    		</div>
    		<div class="mdl-cell mdl-cell--5-col">
        		<p><small><strong>Termina:</strong></small></p>
        		<p>{{datos['tar_fecha_limite']}}</p>
    		</div>
    		{% else %}
    		
    		<div class="mdl-cell mdl-cell--5-col">
        		<p><small><strong>Fecha del aviso:</strong></small></p>
        		<p>{{datos['tar_fecha_registro']}}</p>
    		</div>
    		
    		{% endif %}
    		
    		<div class="mdl-cell mdl-cell--2-col">
    		{% if datos['tara_id'] != '' %}
		        <p><small><strong>Adjunto:</strong></small></p>
		        	<button class="mdl-button mdl-js-button  mdl-button--black" id="VI_btnDescargarAdjunto"  onclick="descargarAdjuntoItem({{datos['tara_id']}});">
		              	<!--data-idadjunto="{{item['nda_id']}}"-->
		         <b><i class="material-icons">cloud_download</i></b></button>
		    {% endif %}   
    		</div>
			
		</div>
		
	</div>
	
	<div class="mdl-cell mdl-cell--12-col">
		<hr>
	</div>
	
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<textarea class="mdl-textfield__input" type="text" rows="10" id="Evt_DetalleEvento" name="Evt_DetalleEvento">{{ datos['tar_detalle'] }}</textarea>
			<!--<label class="mdl-textfield__label" for="Evt_DetalleEvento">Detalle del evento...</label>-->
			</div>
		</div>
</div>

<script type="text/javascript" charset="utf-8">
	
kendo.culture("es-PE");

$("#Evt_DetalleEvento").kendoEditor({
  tools: [
  /*	{ name: "undo", tooltip: "Poner en negrita el texto seleccionado"},
    { name: "bold", tooltip: "Poner en negrita el texto seleccionado" },
    { name: "italic", tooltip: "Poner cursiva el texto seleccionado" },
    { name: "underline", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "strikethrough", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "subscript", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "superscript", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "fontName", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "fontSize", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "foreColor", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "backColor", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "justifyLeft", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "justifyCenter", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "justifyRight", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "justifyFull", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "insertUnorderedList", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "insertOrderedList", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "indent", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "outdent", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "createLink", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "unlink", tooltip: "Poner subrayar el texto seleccionado" },*/
    //{ name: "insertFile", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "formatting", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "cleanFormatting", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "insertHtml", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "viewHtml", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "print", tooltip: "Click aquí para imprimir." },
    { name: "pdf", tooltip: "Click aquí para descargar en formato pdf." },
/*    { name: "tableWizard", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "createTable", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "addColumnLeft", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "addColumnRight", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "addRowAbove", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "addRowBelow", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "deleteRow", tooltip: "Poner subrayar el texto seleccionado" },
    { name: "deleteColumn", tooltip: "Poner subrayar el texto seleccionado" },*/
    //{ name: "copyFormat", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "applyFormat", tooltip: "Poner subrayar el texto seleccionado" },
    
    
  ]
});

var editor = $("#Evt_DetalleEvento").data("kendoEditor"),
    editorBody = $(editor.body);

// Make the Editor read-only.
editorBody.removeAttr("contenteditable").find("a").on("click.readonly", false);



function descargarAdjuntoItem(id){
	
	
	$.fileDownload('/tareas/wsg/proceso-registro-tarea/descargar-adjunto-item',{
		data:{idAdjunto: id},
		httpMethod: 'POST'
		
	});
	
}
	
	
var startPage = function() {
	
}
	
	
</script>

