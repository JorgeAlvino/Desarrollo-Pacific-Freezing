<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de usuarios</h4>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-card mdl-shadow--2dp mdl-grid">
    <button type="button" id="LU_btnNuevoUsuario" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">person_add</i> Nuevo usuario</button>
  
    <div id="gridListadoUsuario"></div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	var mainDataSourceListadoUsuario = new kendo.data.DataSource({
		transport: {
			read: {
				url: 'usuarios/wsg/procesos-listado-usuario/listado-usuario',
				dataType: 'jsonp',
				type: 'post'
			}
		},
		pageSize: 30,
		schema: {
			data: 'data',
			total: 'count',
			mdoel: {
				id: 'usuario_id',
				fields: {
					usuario: {editable: false}
				}
			}
		}
	});

	var grid = $("#gridListadoUsuario").kendoGrid({
    dataSource: mainDataSourceListadoUsuario,
    height: 550,
    sortable: true,
    scrollable:true,      
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: false,
    columns: [      
      { field: "", width: "45px", template: "#= tool #", sortable: false},
      { field: "usuario", title: 'Usuario',width:'100px'},
      { field: "nombres", title: 'Nombre',width:'160px'},
      { field: "apellido_paterno", title: 'Apellido paterno',width:'140px'},
      { field: "apellido_materno", title: 'Apellido materno',width:'140px'},
      { field: "f_registro", title: 'F. Registro',width:'100px'},
      { field: "h_registro", title: 'H. Registro',width:'100px'},
      { field: "estado", title: 'Estado',width:'100px'}       
    ],
    dataBound: function () {
      UpdateMDL();

      $('.LU_lnkBloquearUsuario').click(function(e){
        e.preventDefault();
        var _urlPost = $(this).attr('href');
        var _idUsuario = $(this).data('idusuario');

        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: 'Esta por bloquear este usuario. Lo que le negará el acceso al sistema. ¿Desea proceder con la acción?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar:{
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: {idUsuario: _idUsuario}
                })
                .done(function(jsn){
                  mainDataSourceListadoUsuario.read();
                });
              }
            },
            cancelar:{
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LU_lnkActivarUsuario').click(function(e){
      	e.preventDefault();
        var _urlPost = $(this).attr('href');
        var _idUsuario = $(this).data('idusuario');

      	MainDialog({
      		tipo: 'confirm',
      		titulo: 'Advertencia!',
      		contenido: 'Esta por activar este usuario. Lo que le dará el acceso al sistema. ¿Desea proceder con la acción?',
      		idDialog: '#BP_DialogConfirm',
      		botones:{
      			aceptar:{
      				idAceptar: '#BP_btnDialogConfirmar',
      				visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: {idUsuario: _idUsuario}
                })
                .done(function(jsn){
                  mainDataSourceListadoUsuario.read();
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
	
	var startPage = function() {
		mainDataSourceListadoUsuario.read();

		$('#LU_btnNuevoUsuario').click(function(e){
			e.preventDefault();
			location.href = '/#usuarios/nuevo-usuario';
		});
	}

</script>