<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalStarSoft">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneral"  style="margin: 0;">
		<div class="item header"><i class="laptop icon"></i> Modulo Documento | Administrador</div>
		<a class="item teal active" data-tab="Startsoft"><i class="file icon"></i> StarSoft</a>
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Starsoft" style="width: 100%; height: calc(100% - 53.84px);">
	
		<h2 class="ui header">
			<i class="home icon"></i>
			<div class="content">
				Listado de Descarga
				<div class="sub header">Detalles de cada archivo</div>
			</div>
		</h2>

		<div id="ListadoStarsoft" class=""></div>
		
	</div>

</div>


<!-- --------------Modales para Registros----------------  -->

<div class="ui large modal" id="modalRegistroStarsoft" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="DescargaStarsoft">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Descarga StarSoft
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="DescargaStarsoft" style="width: 100%; height: calc(100%);">

			<h5 class="ui dividing header">Filtros</h5>

			<form class="ui form" id="formRegistroStarsoft">

                <div class="two fields">
                    <div class="required field">
                        <label>Periodo Inicio - Fecha Programación</label>
                        <div class="ui calendar" id="CalendarStarsoftInicio">
                            <div class="ui fluid input left icon">
                                <i class="calendar icon"></i>
                                <input type="text" name="doc_star_fecha_inicio" data-validation="empty" placeholder="Periodo Inicio..." readonly>
                            </div>
                        </div>
                    </div>
                     <div class="required field">
                        <label>Periodo Final - Fecha Programación</label>
                        <div class="ui calendar" id="CalendarStarsoftFinal">
                            <div class="ui fluid input left icon">
                                <i class="calendar icon"></i>
                                <input type="text" name="doc_star_fecha_final" data-validation="empty" placeholder="Periodo Final..." readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="two fields">
                    <div class="required field">
                        <select id="TipoDocumento" class="ui tiny vertically fitted raised segment" name="doc_star_tipo" data-validation="empty" data-error="Seleccione Tipo"></select>
                    </div>
                    <div class="required field">
                        <select id="ClaseDocumento" class="ui tiny vertically fitted raised segment" name="doc_star_clases" data-validation="empty" data-error="Seleccione Clase"></select>
                    </div>
                </div>

                <div class="two fields">
                    <div class="required field">
                        <select id="EstadoDocumento" class="ui tiny vertically fitted raised segment" name="doc_star_estados" data-validation="empty" data-error="Seleccionar Estado"></select>
                    </div>
                    <div class="required field">
                        <select id="CuentaDocumento" class="ui tiny vertically fitted raised segment" name="doc_star_cuentas" data-validation="empty, minCount[1]" data-error="Seleccione Cuenta"></select>
                    </div>
                </div>

			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
				<i class="save icon"></i>Descargar
			</div>
		</div>
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>

<script defer type="text/javascript" charset="utf-8">

    var startPage = function() {

		$("#ContenedorPrincipalStarSoft #menuGeneral .item").tab({
			ignoreFirstLoad: false,
            autoTabActivation: 'Starsoft',
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'Starsoft':

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100% - 57px)",
							url: '/documentos/wsg/procesos-documento-starsoft/listado-datos',
                            template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroStarsoft();"><i class="plus icon"></i> Nueva Descarga </a>'+
							          '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'Starsoft';
								
								return options;
							},
							fields: {
								id: 'doc_star_id',
								fields: {
								}
							},
							columns: [
								{
									title: "Listado Descargas",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Descargas</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "", title: 'Numero', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
											template: '<a class="ui green icon label" onclick="DescargarExcelGenerado(#= doc_star_id #);"><i class="file excel icon"></i></a>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prs_nombres", title: 'Numero', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "emp_nombre", title: 'Numero', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Empresa</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "loc_nombre", title: 'Numero', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "doc_star_nombre", title: 'Numero', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Archivo</div>',
											hidden: false, sortable: false, filterable: true
										}
										
									]
									
								}
							],
							dataBound: function (e) {
								UpdateMDL();
								
							}
							
						});
						break;
				}
			}
		});
		
	}

    function modalFuncionalidadStarsoft(){

		$("#modalRegistroStarsoft #menuRegistro .item").tab({
			ignoreFirstLoad: false,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'DescargaStarsoft':

                        InputDateTime({ input: $('#modalRegistroStarsoft #CalendarStarsoftInicio'), type: 'month', formarter: 'MMMM"," YYYY', endCalendar: $('#modalRegistroStarsoft #CalendarStarsoftFinal')});
						InputDateTime({ input: $('#modalRegistroStarsoft #CalendarStarsoftFinal'), type: 'month', formarter: 'MMMM"," YYYY', startCalendar: $('#modalRegistroStarsoft #CalendarStarsoftInicio')});

                        kendoDropDownList({ input: $("#modalRegistroStarsoft #TipoDocumento"), text: 'texto', value: 'value', dataSource: [{texto: 'Bienes', value: 1}, {texto: 'Servicio', value: 2 }], option: "-Seleccione-", label: "Tipo Documento"});
						kendoMultiSelect({ input: $("#modalRegistroStarsoft #ClaseDocumento"), text: 'cdo_nombre', value: 'cdo_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'DocumentoClase', option: "-Seleccione-", label: "Clase Documento", placeholder: '--Todos--'});

                        kendoMultiSelect({ input: $("#modalRegistroStarsoft #EstadoDocumento"), text: 'doc_est_descripcion', value: 'doc_est_codigo', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'DocumentoEstado', option: "-Seleccione-", label: "Estado Documento", placeholder: '--Todos--'});
						kendoMultiSelect({ input: $("#modalRegistroStarsoft #CuentaDocumento"), text: 'cnt_descripcion', value: 'cnt_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'Cuenta' , option: "-Seleccione-", label: "Cuenta Documento", placeholder: '--Todos--'});

						FormValidation({ form: $('#modalRegistroStarsoft #formRegistroStarsoft'), url: '/documentos/wsg/procesos-documento-starsoft/registro-datos', table: 'Starsoft', modal: $("#modalRegistroStarsoft"), closeModal: true, grid: $("#ListadoStarsoft"), 
						 clear: true });

					break;
					
				}
			}
		});

	}

	function modalRegistroStarsoft(){

		$("#modalRegistroStarsoft").dimmer('show');
		
		$("#modalRegistroStarsoft").modal({
			autofocus: false,
			closable: false,
			onShow: function(){

				modalFuncionalidadStarsoft();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroStarsoft').submit();
				return false;
			}
		}).modal('show');
		
	}

	function DescargarExcelGenerado(id){
		
		$.toast({
			class: 'success',
			message: 'Descargando...',
			icon: 'cloud download alternate',
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
		$.fileDownload('/documentos/wsg/procesos-documento-starsoft/descargar-excel-generado',{
			data:{id: id, table: 'Starsoft'},
			httpMethod: 'POST'
		});
		
	}

	function ExcelKendoGrid(variable){
		
		$("#Listado"+variable).data("kendoGrid").saveAsExcel();
		
	}
	
	function TableKendo(data){
		
		if ($("#Listado"+data.variable).data("kendoGrid")) {
			console.log('Ya existe el Kendo Grid '+ data.variable);
			return false;
			
		}
		
		kendo.culture("es-PE");
		
		data.input.kendoGrid({
			autoBind: (data.autoBind !== '') ? data.autoBind : true,
			toolbar: (data.template) ? [{ template: data.template }] : '',
			excel: {
				allPages: true,
				filterable: true,
				filename: "Name.xlsx" 
				
			},
			excelExport: function(e) {
				var sheet = e.workbook.sheets[0];
				sheet.title = 'Registros '+data.variable;
				
			},
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: data.url,
						dataType: "jsonp",
						type:'post'
						
					},
					parameterMap: data.parameterMap
				},
				pageSize: 50,//100
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
				schema: {
					data: 'data',
					total: 'count',
					model: data.fields
				},
			}),
			detailInit: (data.detailInit) ? data.detailInit : '',
			columns: data.columns,
			height: data.height,
			filterable: {
				messages: {
					info: "Filtrar Lista:", // sets the text on top of the Filter menu
					filter: "Filtrar", // sets the text for the "Filter" button
					clear: "Limpiar", // sets the text for the "Clear" button
					isTrue: "custom is true", // sets the text for "isTrue" radio button
					isFalse: "custom is false", // sets the text for "isFalse" radio button
					and: "Y",
					or: "O"
					
				},
				operators: {
					string: {
						eq: "Igual a",
						neq: "No es igual a",
						startswith: "Empieza con",
						contains: "Contiene",
						endswith: "Termina con"
						
					},
					number: {
						eq: "Igual a",
						neq: "No es igual a",
						gte: "Es mayor o igual a",
						gt: "Es mayor que",
						lte: "Es menor o igual que",
						lt: "Es menor que"
						
					},
					date: {
						eq: "Es igual a",
						neq: "No es igual a",
						gte: "Es después o igual a",
						gt: "Es después",
						lte: "Es anterior o igual a",
						lt: "Es anterior a"
						
					},
					enums: {
						eq: "Es igual a",
						neq: "No es igual a"
						
					}
					
				}
				
			},
			groupable: (data.groupable) ? { messages: { empty: "Arrastre o Seleccione" } } : false,
			scrollable: {
				endless: true
			},
			sortable: {
				mode: "multiple",
				allowUnsort: true
			},
			pageable: {
				refresh: true,
				previousNext: false,
				numeric: false,
				messages: {
					display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'	
				}
			},
			columnMenu: {
				autoSize: true,
				componentType: "modern",
				messages: {
					columns: "Elegir Columnas",
					filter: "Filtros",
					apply: "Aplicar",
					reset: "Limpiar",
					sortAscending: "Orden Ascendente (asc)",
					sortDescending: "Orden Descendente (desc)",
					and: "Y",
					or: "O"
					
				}
				
			},
			reorderable: (data.reorderable) ?  { rows : { clickMoveClick: true } } : false,
			rowReorder: function(e) {

				$.toast({
					message: 'Reordenaste una fila',
					class : 'teal',
					className: {
						toast: 'ui message'
					}
				});
			
			},
			dataBound: data.dataBound
			
		}).data("kendoGrid");
		
		data.input.find('table').css('min-width', '100%');
		data.input.find('.k-toolbar-item').css('width', '100%');
		
	} // Kendo Ui - Jquery

    function InputDateTime(data){
		
		data.input.calendar({
			initialDate: data.setDate,
			today: (data.today) ? data.today : false,
			context: 'body',
			on: (data.on) ? data.on : "click",
			formatter: {
				date: data.formarter
			},
			text: {
				days: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
				dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
				dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
				monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
				today: 'Today',
				now: 'Now',
				am: 'AM',
				pm: 'PM',
				today: 'Hoy'
			},
			minDate: data.date,
			endCalendar: data.endCalendar,
			startCalendar: data.startCalendar,
			popupOptions: {
    			forcePosition:true
			},
			type: data.type,
			onSelect: data.onSelect,
			onChange: data.onChange,
			onShow: data.onShow,
			onVisible: data.onVisible,
			onHide: data.onHide,
			onHidden: data.onHidden,
			onBeforeChange: data.onBeforeChange,
			eventDates: data.eventDates,
			eventClass: data.eventClass,
			multiMonth: (data.multiMonth) ? data.multiMonth : 1
		});
	} // Fomantic Ui - Semantic

    function kendoDropDownList(objeto){
		
		if (objeto.input.data("kendoDropDownList")) {
			console.log('Ya existe el kendoDropDownList '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoDropDownList({
			autoClose: false,
			enable: (objeto.enable) ? objeto.enable : true ,
			filter: "contains",
			fillMode: "flat",
			rounded: "large",
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
			optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			dataSource: (objeto.dataSource) ? objeto.dataSource : { transport: { read: { url: objeto.url, dataType: "json" }} },
			label: (objeto.label) ? { content: objeto.label } : false,
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});
		
		objeto.input.data("kendoDropDownList").wrapper.css('margin', 0);
	}

     function kendoMultiSelect(objeto){
		
		if (objeto.input.data("kendoMultiSelect")) {
			console.log('Ya existe el kendoMultiSelect '+ objeto.input.attr('id'));
			return false;
		}
	
		objeto.input.kendoMultiSelect({
			autoClose: false,
			enable: (objeto.enable) ? objeto.enable : true ,
			filter: "contains",
			fillMode: "flat",
            rounded: "large",
			autoBind: false,
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
            optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			placeholder: objeto.placeholder,
			dataSource: 
			(objeto.dataSource) ? 
				objeto.dataSource 
			: 
			{ transport: 
				{ read: { 
					url: objeto.url, 
					dataType: "jsonp",
					type:'post'
                    }, 
					parameterMap: function(options){
						
						let params = JSON.stringify($.makeArray(options));
						options = {};
						options.params = params;
                        options.table = objeto.table;
						
						return options;
					} 
				}, 
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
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

		objeto.input.data("kendoMultiSelect").wrapper.css('margin', 0);
		
	} // kendo Ui - Jquery

	function FormValidation(objeto){  // fomantic Ui - semantic
		
		objeto.form.form({
			on: 'change',
			preventLeaving: true,
			inline: true,
			fields: objeto.rules,
			keyboardShortcuts: false,
			onSuccess: function(event, fields) {
				event.preventDefault(); // Prevenir el envío del formulario

				let loading = objeto.modal.dimmer({
					closable: true,
					displayLoader: true,
					loaderVariation: 'slow blue medium elastic',
					loaderText: 'Cargando...'
				}).dimmer('show');
				
				$.ajax({
					method: 'post',
					url: objeto.url,
					data: { datos: JSON.stringify(fields), table: objeto.table } 
				}).done(function(jsn){
					
					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					if(jsn.status == 1){

						objeto.form.form('add prompt', jsn.field, 'El valor ingresado ya existe');
					}
					
					if(jsn.status == 2){
						
						(!objeto.closeModal && objeto.closeModal != false) ?  objeto.modal.modal('hide') : '';
						(objeto.grid && objeto.grid.data('kendoGrid')) ? objeto.grid.data('kendoGrid').dataSource.read() : ''; 
						(objeto.view && objeto.view.data('kendoListView')) ? objeto.view.data('kendoListView').dataSource.read() : ''; 
						(!objeto.clear && objeto.clear != false) ? objeto.form.form('clear') : '';

						(objeto.success) ? objeto.success(jsn) : '';
						
					}
					
					loading.dimmer('hide');
					
				});
				
			},
			onFailure: function(formErrors, fields) {

				console.log( objeto.form.serializeArray());
				
				$.toast({
					class: 'warning',
					message: 'Error de datos',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				return false; // Prevenir el envío del formulario
			},
			text: {
				and				   : 'y'
			},
			prompt: {
			  range                : '{name} debe estar en un rango de {min} a {max}',
			  maxValue             : '{name} debe tener un valor máximo de {ruleValue}',
			  minValue             : '{name} debe tener un valor mínimo de {ruleValue}',
			  empty                : '{name} debe tener un valor',
			  checked              : '{name} debe ser comprobado',
			  email                : '{name} debe ser un correo electrónico válido',
			  url                  : '{name} debe ser una url válida',
			  regExp               : '{name} no está formateado correctamente',
			  integer              : '{name} debe ser un número entero',
			  decimal              : '{name} debe ser un número decimal',
			  number               : '{name} debe ser un número',
			  is                   : '{name} debe ser \'{ruleValue}\'',
			  isExactly            : '{name} debe ser exactamente \'{ruleValue}\'',
			  not                  : '{name} no se puede establecer en \'{ruleValue}\'',
			  notExactly           : '{name} no puede ser exactamente igual a \'{ruleValue}\'',
			  contain              : '{name} no puede contener \'{ruleValue}\'',
			  containExactly       : '{name} no puede contener exactamente \'{ruleValue}\'',
			  doesntContain        : '{name} debe contener \'{ruleValue}\'',
			  doesntContainExactly : '{name} debe contener exactamente \'{ruleValue}\'',
			  minLength            : '{name} debe tener al menos {ruleValue} caracteres',
			  exactLength          : '{name} debe tener exactamente {ruleValue} caracteres',
			  maxLength            : '{name} no puede tener más de {ruleValue} caracteres',
			  size                 : '{name} debe tener una longitud entre {min} y {max} caracteres',
			  match                : '{name} debe coincidir con el campo {ruleValue}',
			  different            : '{name} debe tener un valor diferente al campo {ruleValue}',
			  creditCard           : '{name} debe ser un número de tarjeta de crédito válido',
			  minCount             : '{name} debe tener al menos {ruleValue} opciones',
			  exactCount           : '{name} debe tener exactamente {ruleValue} opciones',
			  maxCount             : '{name} debe tener {ruleValue} o menos opciones',
			  addErrors            : '{name}: {error}'
			}
		});
		
		let formValues = objeto.form.serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
		$.each(formValues, function(index, element){
			
			let validation = objeto.form.find('[name="'+element.name+'"]').data('validation'); // recibir las validaciones asignadas en data-validation
			
			(validation) ? objeto.form.form('add rule', element.name, validation.replace(/\s+/g, "").split(',')) : ''; // asignar las validaciones al form
			
			let optional = objeto.form.find('[name="'+element.name+'"]').data('optional'); // verificar si tiene el data-optional
			
			(optional) ? objeto.form.form('add rule', element.name, { optional: true }) : ''; // asignar el atributo optional dentro del form validation
			
		});

		objeto.form.on('keydown', 'input', function (event) {
			if (event.key === 'Enter') {
				event.preventDefault(); // Evita el envío del formulario
				
			}
		});

	}

</script>
