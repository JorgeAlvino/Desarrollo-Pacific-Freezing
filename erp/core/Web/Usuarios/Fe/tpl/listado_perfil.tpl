<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de perfiles</h4>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-card mdl-shadow--2dp mdl-grid">
    <button type="button" id="LF_btnNuevoPerfil" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">recent_actors</i> Nuevo perfil</button>
  
    <div id="gridListadoPerfil"></div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	var mainDataSourceListadoPerfil = new kendo.data.DataSource({
		transport: {
			read: {
				url: 'usuarios/wsg/procesos-perfil/listado-perfil',
				dataType: 'jsonp',
				type: 'post'
			}
		},
		pageSize: 30,
		schema: {
			data: 'data',
			total: 'count',
			mdoel: {
				id: 'perfil_id',
				fields: {
					usuario: {editable: false}
				}
			}
		}
	});

	var grid = $("#gridListadoPerfil").kendoGrid({
    dataSource: mainDataSourceListadoPerfil,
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
      { field: "perfil", title: 'Perfil',width:'200px'},
      { field: "f_registro", title: 'F. Registro',width:'100px'},
      { field: "h_registro", title: 'H. Registro',width:'100px'},
      { field: "estado", title: 'Estado',width:'100px'}       
    ],
    dataBound: function () {
      UpdateMDL();

      $('.LF_lnkBloquearPerfil').click(function(e){
        e.preventDefault();
        var _urlPost = $(this).attr('href');
        var _idPerfil = $(this).data('idperfil');

        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: 'Esta por bloquear este perfil. Lo que le negará el acceso al sistema. ¿Desea proceder con la acción?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar:{
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: {idPerfil: _idPerfil}
                })
                .done(function(jsn){
                  mainDataSourceListadoPerfil.read();
                });
              }
            },
            cancelar:{
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LF_lnkActivarPerfil').click(function(e){
      	e.preventDefault();
        var _urlPost = $(this).attr('href');
        var _idPerfil = $(this).data('idperfil');

      	MainDialog({
      		tipo: 'confirm',
      		titulo: 'Advertencia!',
      		contenido: 'Esta por activar este perfil. Lo que le dará el acceso al sistema. ¿Desea proceder con la acción?',
      		idDialog: '#BP_DialogConfirm',
      		botones:{
      			aceptar:{
      				idAceptar: '#BP_btnDialogConfirmar',
      				visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: {idPerfil: _idPerfil}
                })
                .done(function(jsn){
                  mainDataSourceListadoPerfil.read();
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
		mainDataSourceListadoPerfil.read();

		$('#LF_btnNuevoPerfil').click(function(e){
			e.preventDefault();
			location.href = '/#usuarios/nuevo-perfil';
		});
	}

</script>