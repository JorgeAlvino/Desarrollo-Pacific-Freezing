<form name="frm" id="Evt_FormRegistroEvento" action="/tareas/wsg/proceso-registro-tarea/registro-tarea" method="post">
	
	
	<div class="mdl-grid">
		
		<div class="mdl-cell mdl-cell--4-col">
			
			<div class="mdl-grid ">
				
				<div class="mdl-cell mdl-cell--11-col">
					<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
						<input class="mdl-textfield__input" type="text" id="Evt_TituloEvento" name="Evt_TituloEvento">
						<label class="mdl-textfield__label" for="Evt_TituloEvento">Titulo del aviso...</label>
						<span class="mdl-textfield__error" id="error-Evt_TituloEvento">error</span>
					</div>
				</div>
				<div class="mdl-cell mdl-cell--1-col">
					<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect" for="Evt_Fecha">
						<input type="checkbox" id="Evt_Fecha" name="Evt_Fecha" class="mdl-icon-toggle__input">
						<i class="mdl-icon-toggle__label material-icons">today</i>
					</label>
				</div>
				<div class="mdl-cell mdl-cell--12-col" id="div-Evt_FechaEventoInicio" style="display:none;">
					<p><small><strong>Reunión:</strong></small></p>
					<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
						<input class="" name="Evt_FechaEventoInicio" id="Evt_FechaEventoInicio" type="text">
						<span class="mdl-textfield__error" id="error-Evt_FechaEventoInicio">error</span>
					</div>
				</div>
				<div class="mdl-cell mdl-cell--12-col" id="div-Evt_FechaEventoFinal" style="display:none;">
					<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
						<input class="" name="Evt_FechaEventoFinal" id="Evt_FechaEventoFinal" type="text">
						<span class="mdl-textfield__error" id="error-Evt_FechaEventoFinal">error</span>
					</div>
				</div>
			</div>
			<div class="mdl-cell mdl-cell--12-col" >
					<label for="NI_fileAdjunto" class="ui fluid teal icon button">
						<i class="file icon"></i>
						Subir Archivo
					</label>
					<input type="file" id="NI_fileAdjunto" name="NI_fileAdjunto" class="ui invisible error file input" >
					<input type="hidden" name="NI_fileArchivoTmp" id="NI_fileArchivoTmp" value="" class="input_registro" data-error="Ingresar la factura del activo."/>
					<input type="hidden" name="NI_fileArchivoNombreUpload" id="NI_fileArchivoNombreUpload" value="" class="input_registro" />
					<input type="hidden" name="NI_fileArchivoExtUpload" id="NI_fileArchivoExtUpload"  value="" class="input_registro" />
			</div>
			
		</div>
		
		<div class="mdl-cell mdl-cell--8-col">
			
			<div class="mdl-grid ">
				
				<div class="mdl-cell mdl-cell--6-col">
					<p><small><strong>Empresa:</strong></small></p>
					<select id="Empresa" multiple="multiple" data-placeholder="Todas las empresas." name="Evt_Empresa[]"></select>
				</div>
				<div class="mdl-cell mdl-cell--6-col">
					<p><small><strong>Localidad:</strong></small></p>
					<select id="Localidad" multiple="multiple" data-placeholder="Todas las localidades." name="Evt_Localidad[]"></select>
				</div>
				<div class="mdl-cell mdl-cell--6-col">
					<p><small><strong>Modulo:</strong></small></p>
					<select id="Modulo" multiple="multiple" data-placeholder="Todos los modulos." name="Evt_Modulo[]"></select>
				</div>
				<div class="mdl-cell mdl-cell--6-col">
					<p><small><strong>Tipo de Permiso:</strong></small></p>
					<select id="Permiso" multiple="multiple" data-placeholder="Todos los Permisos." name="Evt_Permiso[]"></select>
				</div>
				<div class="mdl-cell mdl-cell--12-col">
					<p><small><strong>Usuarios:</strong></small></p>
					<select id="Usuario" multiple="multiple" data-placeholder="Todos los Usuarios." name="Evt_Usuario[]">
					</select>
				</div>
				
			</div>
			
		</div>

		<div class="mdl-cell mdl-cell--12-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<textarea class="mdl-textfield__input" type="text" rows="10" id="Evt_DetalleEvento" name="Evt_DetalleEvento"></textarea>
				<!--<label class="mdl-textfield__label" for="Evt_DetalleEvento">Detalle del evento...</label>-->
				<span class="mdl-textfield__error" id="error-Evt_DetalleEvento">error</span>
			</div>
		</div>
		
	</div>
	


</form>


<script>

kendo.culture("es-PE");

$("#Evt_DetalleEvento").kendoEditor({
  tools: [
  	{ name: "undo"},
    { name: "bold" },
    { name: "italic"},
    { name: "underline"},
    { name: "strikethrough"},
    { name: "subscript" },
    { name: "superscript"},
    { name: "fontName"},
    { name: "fontSize" },
    { name: "foreColor" },
    { name: "backColor" },
    { name: "justifyLeft"},
    { name: "justifyCenter"},
    { name: "justifyRight"},
    { name: "justifyFull"},
    { name: "insertUnorderedList"},
    { name: "insertOrderedList" },
    { name: "indent"},
    { name: "outdent" },
    { name: "createLink" },
    { name: "unlink"},
    //{ name: "insertFile", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "formatting", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "cleanFormatting", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "insertHtml", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "viewHtml", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "print"},
    "pdf",
    { name: "tableWizard" },
    { name: "createTable"},
    { name: "addColumnLeft"},
    { name: "addColumnRight" },
    { name: "addRowAbove" },
    { name: "addRowBelow"},
    { name: "deleteRow",},
    { name: "deleteColumn" },
    //{ name: "copyFormat", tooltip: "Poner subrayar el texto seleccionado" },
    //{ name: "applyFormat", tooltip: "Poner subrayar el texto seleccionado" },
    
    
  ]
});


var modulo = [];
var localidad = [];
var permiso = [];
var empresa = [];
var usuario = [];
var data = [];

$('#Empresa').change(function (){
	
	var _idEmpresa = [$(this).val()];
	
	$.ajax({
		method: 'POST',
		url: '/tareas/wsg/procesos-listado-tareas/prueba-localidad',
		data: {idEmpresa: _idEmpresa}
		
	}).done(function(jsn) {

		var dataSource = new kendo.data.DataSource({
			data: jsn.data
		});
		
		var multiselect = $("#Localidad").data("kendoMultiSelect");
		multiselect.setDataSource(dataSource);
		
		parametrosParaUsuarios();
		
	});
});


$.ajax({
	method: 'POST',
	url: '/tareas/wsg/procesos-listado-tareas/prueba-empresa',
	data: {}
}).done(function(jsn) {
	
	var dataSource = new kendo.data.DataSource({
		data: jsn.data
	});
	
	var multiselect = $("#Empresa").data("kendoMultiSelect");
	multiselect.setDataSource(dataSource);
});


$("#Empresa").kendoMultiSelect({
    autoClose:false,
    filter: "contains",
    dataTextField: "emp_nombre",
    dataValueField: "emp_id",
    dataSource: data
});

//--------------------------------------------------------------------------------------------//

$('#Localidad').change(function (){
	
	var _idLocalidad = [$(this).val()];
	
	$.ajax({
		method: 'POST',
		url: '/tareas/wsg/procesos-listado-tareas/prueba-empresa',
		data: {idLocalidad: _idLocalidad}
		
	}).done(function(jsn) {

		var dataSource = new kendo.data.DataSource({
			data: jsn.data
		});
		
		var multiselect = $("#Empresa").data("kendoMultiSelect");
		multiselect.setDataSource(dataSource);
		
		
		parametrosParaUsuarios();
	});
	
	
});

$.ajax({
	method: 'POST',
	url: '/tareas/wsg/procesos-listado-tareas/prueba-localidad',
	data: {idEmpresa: ''}
}).done(function(jsn) {
	
	var dataSource = new kendo.data.DataSource({
		data: jsn.data
	});
	
	var multiselect = $("#Localidad").data("kendoMultiSelect");
	multiselect.setDataSource(dataSource);
});

$("#Localidad").kendoMultiSelect({
    autoClose:false,
    filter: "contains",
    dataTextField: "loc_nombre",
    dataValueField: "loc_id",
    dataSource: data
});

//--------------------------------------------------------------------------------------------//


$('#Modulo').change(function (){
	
	var _idModulo = [$(this).val()];
	
	$.ajax({
		method: 'POST',
		url: '/tareas/wsg/procesos-listado-tareas/prueba-permiso',
		data: {idModulo: _idModulo}
		
	}).done(function(jsn) {

		var dataSource = new kendo.data.DataSource({
			data: jsn.data
		});
		
		var multiselect = $("#Permiso").data("kendoMultiSelect");
		multiselect.setDataSource(dataSource);
		
		parametrosParaUsuarios();
		
	});
	
	
});



$.ajax({
	method: 'POST',
	url: '/tareas/wsg/procesos-listado-tareas/prueba-modulo',
	data: {}
}).done(function(jsn) {
	var dataSource = new kendo.data.DataSource({
		data: jsn.data
	});
	
	var multiselect = $("#Modulo").data("kendoMultiSelect");
	multiselect.setDataSource(dataSource);
});

$("#Modulo").kendoMultiSelect({
	autoClose:false,
	filter: "contains",
	dataTextField: "mod_nombre",
	dataValueField: "mod_id",
	dataSource: data
});

//--------------------------------------------------------------------------------------------//





$('#Permiso').change(function (){
	
	parametrosParaUsuarios();
		
});

$.ajax({
	method: 'POST',
	url: '/tareas/wsg/procesos-listado-tareas/prueba-permiso',
	data: {}
}).done(function(jsn) {
	
	var dataSource = new kendo.data.DataSource({
		data: jsn.data
	});
	
	var multiselect = $("#Permiso").data("kendoMultiSelect");
	multiselect.setDataSource(dataSource);
});
		


$("#Permiso").kendoMultiSelect({
	autoClose:false,
	filter: "contains",
	dataTextField: "uelmp_permiso_text",
	dataValueField: "uelmp_permiso",
	dataSource: data
});

//--------------------------------------------------------------------------------------------//


$.ajax({
	method: 'POST',
	url: '/tareas/wsg/procesos-listado-tareas/prueba-usuario',
	data: {}
}).done(function(jsn) {
	
	var dataSource = new kendo.data.DataSource({
		data: jsn.data
	});
	
	var multiselect = $("#Usuario").data("kendoMultiSelect");
	multiselect.setDataSource(dataSource);
});

$("#Usuario").kendoMultiSelect({
	autoClose:false,
	filter: "contains",
	dataTextField: "prs_user",
	dataValueField: "prs_id",
	dataSource: data
});
		
		
		
function parametrosParaUsuarios(){
	
	
	var _idEmpresa = [$('#Empresa').val()];
	var _idLocalidad = [$('#Localidad').val()];
	var _idModulo = [$('#Modulo').val()];
	var _idPermiso = [$('#Permiso').val()];
	
	console.log(_idEmpresa);
	console.log(_idLocalidad);
	console.log(_idModulo);
	console.log(_idPermiso);
	
	$.ajax({
		method: 'POST',
		url: '/tareas/wsg/procesos-listado-tareas/prueba-usuario',
		data: {
			idEmpresa: _idEmpresa,
			idLocalidad: _idLocalidad,
			idModulo: _idModulo,
			idPermiso: _idPermiso
		}
		
	}).done(function(jsn) {

		var dataSource = new kendo.data.DataSource({
			data: jsn.data
		});
		
		var multiselect = $("#Usuario").data("kendoMultiSelect");
		multiselect.setDataSource(dataSource);
		
	});
	
}
		



		$("#NI_fileAdjunto").kendoUpload({
			async: {
				saveUrl: "/tareas/wsg/proceso-registro-tarea/cargar-adjunto-item/",
				autoUpload: true
			},
			multiple: false,
			showFileList: true,
			localization: {
				select: 'Subir archivo'
			},
			select: function(e) {
			},
			success: function(e) {
				if(e.XMLHttpRequest['response'] != ''){
					jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
				
					$('#NI_fileArchivoNombreUpload').val(jsnFileName['nombre']);
					$('#NI_fileArchivoExtUpload').val(jsnFileName['extencion']);
					$('#NI_fileArchivoTmp').val(jsnFileName['file']);
				}
			}
		});


	$(".k-dropzone").hide();


$('#Evt_FechaEventoInicio').kendoDateTimePicker({
    culture: "es-PE",
    format: "dd/MM/yyyy hh:mm:ss tt",
    timeFormat: "hh:mm:ss tt",
    weekNumber: true,
    label: {
    	content: "Fecha y Hora que empieza.",
    	floating: true
    },
    size: "large",
    change: function() {
        SetKdDtMDL('#Evt_FechaEventoInicio');
        ClsErrMDL('#Evt_FechaEventoInicio');
    },
    open: function(e) {
        ClsErrMDL('#Evt_FechaEventoInicio', true, true);
    }
});

$('#Evt_FechaEventoFinal').kendoDateTimePicker({
    culture: "es-PE",
    format: "dd/MM/yyyy hh:mm:ss tt",
    timeFormat: "hh:mm:ss tt",
    weekNumber: true,
    label: {
    	content: "Fecha y Hora que termina.",
    	floating: true
    },
    change: function() {
        SetKdDtMDL('#Evt_FechaEventoFinal');
        ClsErrMDL('#Evt_FechaEventoFinal');
    },
    open: function(e) {
        ClsErrMDL('#Evt_FechaEventoFinal', true, true);
    }
});
		

$("#Evt_Fecha").change(function() {
	
	if($(this).is(':checked')){
		$("#div-Evt_FechaEventoInicio").show();
		$("#div-Evt_FechaEventoFinal").show();
	}else{
		$("#div-Evt_FechaEventoInicio").hide();
		$("#div-Evt_FechaEventoFinal").hide();
	}
	
});
        
		
</script>

<style>
	table.small-editor
    {
        height: 100px;
    }
    
   
    
    .dropZoneElement {
        position: relative;
        display: inline-block;
        background-color: #f8f8f8;
        border: 1px solid #c7c7c7;
        width: 350px;
        height: 200px;
        text-align: center;
    }

    .textWrapper {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 100%;
        font-size: 18px;
        line-height: 1.2em;
        font-family: Arial,Helvetica,sans-serif;
        color: #000;
    }

    .dropImageHereText {
        color: #c7c7c7;
        text-transform: uppercase;
        font-size: 12px;
    }

    .wrapper:after {
        content: ".";
        display: inline-block;
        height: 0;
        clear: both;
        visibility: hidden;
    }
</style>