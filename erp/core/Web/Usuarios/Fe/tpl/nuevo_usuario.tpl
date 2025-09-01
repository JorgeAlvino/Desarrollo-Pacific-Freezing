<form class="mdl-grid" name="frm" id="NU_frmNuevoUsuario" action="/usuarios/wsg/procesos-nuevo-usuario/guardar-usuario" method="post">    
  <input type="hidden" name="NU_iptIdPersona" id="NU_iptIdPersona" value="" />
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Nuevo usuario</h4>
  </div>
    <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
      <div class="mdl-grid">
      	<div class="mdl-cell mdl-cell--12-col">
      		<h5>Seleccione un colaborador</h5>
      	</div>
      	<div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="NU_iptNombrePersona" id="NU_iptNombrePersona" type="text">
            <label class="mdl-textfield__label" for="NU_iptNombrePersona">Ingrese nombre o DNI</label>
            <span class="mdl-textfield__error">Ingrese el nombre o apellido</span>
          </div>
      	</div>
      </div>
      <div class="mdl-grid" id="cntFichaPersona">      	
      </div>
    </div>
    <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    	<div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col">
        	<h5>Datos de acceso</h5>
        </div>
    		<div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="NU_iptUsuario" id="NU_iptUsuario" type="text">
            <label class="mdl-textfield__label" for="NU_iptUsuario">Usuario:</label>
            <span class="mdl-textfield__error">Ingrese el usuario</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="NU_iptPassword" id="NU_iptPassword" type="password">
            <label class="mdl-textfield__label" for="NU_iptPassword">Contraseña:</label>
            <span class="mdl-textfield__error">Ingrese la contraseña</span>
          </div>
        </div>        
        <div class="mdl-cell mdl-cell--4-col mdl-typography--text-right">
        	<button type="submit" id="LU_btnNuevoUsuario" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">Crear Usuario</button>
        </div>
        
        {#<div class="mdl-cell mdl-cell--12-col">
          <h5>Empresa / organizaciones</h5>
          <p>&nbsp;</p>
          <div class="mdl-grid mdl-grid--no-spacing">
            <div class="mdl-cell mdl-cell--12-col">
              <ul id="arbolEmpresaOrganizacion">
              {% for rsEmpresa in rsEmpresasOrganizaciones %}
                <li>
                  <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}">
                    <input type="checkbox" id="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}" name="NF_iptNodoEmpresa[]" class="mdl-checkbox__input list-checkbox" value="{{ rsEmpresa['id'] }}">
                    <span class="mdl-checkbox__label">{{ rsEmpresa['empresa'] }}</span>
                  </label>
                  {% if rsEmpresa['almacenes'] != '' %}
                  <ul>
                    {% for rsAlmacen in rsEmpresa['almacenes'] %}
                    <li>                
                      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}">
                        <input type="checkbox" data-idparent="{{ rsEmpresa['id'] }}" id="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}" name="NF_iptNodoOrganizacion[{{ rsEmpresa['id'] }}][]" class="mdl-checkbox__input" value="{{ rsAlmacen['id'] }}">
                        <span class="mdl-checkbox__label">{{ rsAlmacen['almacen'] }}</span>
                      </label>
                    </li>  
                    {% endfor %}
                  </ul>
                  {% endif %}
                </li>
              {% endfor %}
              </ul>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
              <p class="mdl-color-error-_ext" id="NU_iptNodos">&nbsp;</p>
            </div>
          </div>

        </div> #}
    	</div>
    </div>    
</form>

<script type="text/javascript" charset="utf-8">
	var startPage = function() {
		
    $("#arbolEmpresaOrganizacion").kendoTreeView();

    $('.list-checkbox').change(function(){
      var idParent = $(this).val();

      if($(this).is(':checked'))
      {
        var listChild = $('[data-idparent="'+idParent+'"]');
        listChild.each(function(index){
          SetValMDL('#'+$(this).attr('id'),'', false);
        });
      }
      else
      {
        var listChild = $('[data-idparent="'+idParent+'"]');
        listChild.each(function(index){
          RtrMDL('#'+$(this).attr('id'));
        });
      }
    });

		var dataSourceByNombre = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/usuarios/ws/lista-personas/",
          dataType: "jsonp"
        },
        parameterMap: function (op) {
          //console.log(op);
          return { valor: op.filter.filters[0].value };
        }
      }
    });

		var WGT_NU_iptNombrePersona = $('#NU_iptNombrePersona').kendoAutoComplete({
			dataSource: dataSourceByNombre,
			minLength: 4,
			dataTextField: 'nombre',
			headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Foto</span>' +
                                '<span>Persona</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado la persona</div>',
      template: '<span class="k-state-default"><i class="material-icons mdl-list__item-avatar">person</i></span>' +
                '<span class="k-state-default"><p>#: data.nombre #</p><p><small>DNI: #: data.dni #</small></p></span>',
			select: function(e){
        var itemSelected = this.dataItem(e.item.index());
        $('#cntFichaPersona').load('/usuarios/wsg/procesos-nuevo-usuario/obtener-ficha-persona',{idPersona: itemSelected['id']});
        $('#NU_iptIdPersona').val(itemSelected['id']);
      },
      dataBound: function() {
	      var noItems = this.list.find(".noDataMessage");
  	    if (!this.dataSource.view()[0]) {
          noItems.show();
          this.popup.open();
        } else {
          noItems.hide();
        }
      },
      open: function(e) {  			
      },
      close: function(e) {
        var widget = e.sender;
	     	if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");

		WGT_NU_iptNombrePersona.element.on("blur", function() {
      WGT_NU_iptNombrePersona.shouldClose = true;
	    WGT_NU_iptNombrePersona.close();
      WGT_NU_iptNombrePersona.shouldClose = false;
    });

    $('#NU_frmNuevoUsuario').ajaxForm({
      dataType: 'json',
      success: function (data){
        $('#NU_iptNodos').html('&nbsp;');

      	if(data.status == 1){
      		//console.log(data.error);
      		if(data.error.NU_iptNombrePersona !== undefined && data.error.NU_iptNombrePersona != '')
      		{      			
            $('#NU_iptNombrePersona').parent().next().next('.mdl-textfield__error').text(data.error.NU_iptNombrePersona);
            SetErrMDL('#NU_iptNombrePersona', true);
          }
          if(data.error.NU_iptUsuario !== undefined && data.error.NU_iptUsuario != '')
          {
            $('#NU_iptUsuario').next().next().text(data.error.NU_iptUsuario);
            SetErrMDL('#NU_iptUsuario', false);
          }
          if(data.error.NU_iptPassword !== undefined && data.error.NU_iptPassword != '')
          {
      			$('#NU_iptPassword').next().next('.mdl-textfield__error').text(data.error.NU_iptPassword);
      			SetErrMDL('#NU_iptPassword', false);
      		}
          if(data.error.NU_iptNodos !== undefined && data.error.NU_iptNodos != '')
          {
            $('#NU_iptNodos').html(data.error.NU_iptNodos);            
          }
          if(data.error.NP_iptPerfil !== undefined && data.error.NP_iptPerfil != '')
          {
            //$('#NU_iptPassword').next().next('.mdl-textfield__error').text(data.error.NU_iptPassword);
            SetErrMDL('#NP_iptPerfil', false);
          }
      	}
        else if (data.status == 2){
          location.href = '/#usuarios/listado-usuario';
        }
      }
    });
	}
</script>