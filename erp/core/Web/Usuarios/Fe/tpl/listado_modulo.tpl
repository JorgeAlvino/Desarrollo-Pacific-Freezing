<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--12-col">   
		<div class="mdl-cell mdl-cell--12-col">  
			<h4>Listado de módulos</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">        
				<div id="gridListadoModulo" class="k-grid-resizable-_ext"></div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var mainDataSourceListadoModulo = new kendo.data.DataSource({
		transport: {
			read: {
				url: 'usuarios/wsg/procesos-listado-modulo/listado-modulo',
				dataType: 'jsonp',
				type: 'post'
			},
			parameterMap: function (options) {
				var object = {};
				object.params = JSON.stringify($.makeArray(options));
				return object;
			}
		},
		pageSize: 100,
		serverPaging: true,
		serverFiltering: true,
		serverSorting: true,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: 'idmodulo',
				fields: {
					/*usuario: {type: "string"},
					documento_identidad: {type: "string"},
					nombres: {type: "string"},
					apellido_paterno: {type: "string"},
					apellido_materno: {type: "string"},
					f_registro: {type: "date"},
					h_registro: {type: "date"},*/
					estado: {type: "enums"}
				}
			}
		},
		{% if params != '' %}
			{% if params['page'] != '' %}
			page: {{params['page']}},
			{% endif %}
			{% if params['sort'] != '' %}
			sort: {{params['sort']}},
			{% endif %}
			{% if params['filter'] != '' %}
			filter: {{params['filter']}},
			{% endif %}
		{% endif %}
	});

	var grid = $("#gridListadoModulo").kendoGrid({
    //toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoModulo,
    height: 550,
    filterable: {
        messages: {
            info: "Filtrar Lista:", // sets the text on top of the Filter menu
            filter: "Filtrar", // sets the text for the "Filter" button
            clear: "Limpiar", // sets the text for the "Clear" button

            // when filtering boolean numbers
            isTrue: "custom is true", // sets the text for "isTrue" radio button
            isFalse: "custom is false", // sets the text for "isFalse" radio button

            //changes the text of the "And" and "Or" of the Filter menu
            and: "Y",
            or: "O"
        },
        operators: {
            //filter menu for "string" type columns
            string: {
                eq: "Igual a",
                neq: "No es igual a",
                startswith: "Empieza con",
                contains: "Contiene",
                endswith: "Termina con"
            },
            //filter menu for "number" type columns
            number: {
                eq: "Igual a",
                neq: "No es igual a",
                gte: "Es mayor o igual a",
                gt: "Es mayor que",
                lte: "Es menor o igual que",
                lt: "Es menor que"
            },
            //filter menu for "date" type columns
            date: {
                eq: "Es igual a",
                neq: "No es igual a",
                gte: "Es después o igual a",
                gt: "Es después",
                lte: "Es anterior o igual a",
                lt: "Es anterior a"
            },
            //filter menu for foreign key values
            enums: {
                eq: "Es igual a",
                neq: "No es igual a"
            }
        }
    },
    scrollable: true,
    sortable: false,
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: false,
    columns: [
		{ field: "", width: "20px", template: "#= tool #", sortable: false},
		{ field: "", title: 'Estado', width:'50px', template: "#= tpl_estado #", filterable: false},
		{ field: "modulo_nombre", title: 'Módulo', width:'100px', filterable: false},
		{ field: "modulo_descripcion", title: 'Descripción', width:'200px', filterable: false},
		{ field: "", title: 'Validación sunat', width:'30px', template: "#= tpl_validacion_sunat #", filterable: false}
    ],
    dataBound: function () {
      UpdateMDL();

      $('.LM_linkActivarValidacionSunat').click(function(e){
      	e.preventDefault();
        var _idModulo = $(this).data('idmodulo');

      	MainDialog({
      		tipo: 'confirm',
      		titulo: 'Advertencia!',
      		contenido: 'Esta por activar la validación de consulta de CPE a la sunat. ¿Desea continuar?',
      		idDialog: '#BP_DialogConfirm',
      		botones:{
      			aceptar:{
      				idAceptar: '#BP_btnDialogConfirmar',
      				visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/usuarios/wsg/procesos-listado-modulo/activar-validacion-sunat',
                  data: {idModulo: _idModulo}
                })
                .done(function(jsn){
                  mainDataSourceListadoModulo.read();
                });
              }
      			},
      			cancelar:{
      				idCancelar: '#BP_btnDialogCancelar'
      			}
      		}
      	});
      });

      $('.LM_linkDesactivarValidacionSunat').click(function(e){
      	e.preventDefault();
        var _idModulo = $(this).data('idmodulo');

      	MainDialog({
      		tipo: 'confirm',
      		titulo: 'Advertencia!',
      		contenido: 'Esta por desactivar la validación de consulta de CPE a la sunat. ¿Desea continuar?',
      		idDialog: '#BP_DialogConfirm',
      		botones:{
      			aceptar:{
      				idAceptar: '#BP_btnDialogConfirmar',
      				visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/usuarios/wsg/procesos-listado-modulo/desactivar-validacion-sunat',
                  data: {idModulo: _idModulo}
                })
                .done(function(jsn){
                  mainDataSourceListadoModulo.read();
                });
              }
      			},
      			cancelar:{
      				idCancelar: '#BP_btnDialogCancelar'
      			}
      		}
      	});
      });
    }
  }).data('kendoGrid');
	
  function estadoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/usuarios/wsg/procesos-listado-usuario/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

	var startPage = function() {
		mainDataSourceListadoModulo.read();
	}

</script>