<div class="mdl-grid">
  <input type="hidden" name="NU_iptIdPersona" id="NU_iptIdPersona" value="" />
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Asignar dependientes</h4>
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
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Seleccione los Módulos</h5>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
      {% for rsModulo in rsModulos %}
        <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AD_iptIdModulo{{ rsModulo['mod_id'] }}">
          <input type="checkbox" id="AD_iptIdModulo{{ rsModulo['mod_id'] }}" name="AD_iptIdModulo[]" class="mdl-checkbox__input AD_idModulos" value="{{ rsModulo['mod_id'] }}">
          <span class="mdl-checkbox__label">{{ rsModulo['mod_nombre'] }}</span>
        </label>
      {% endfor %}
      </div>
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
        <input type="hidden" name="AD_iptIdPersona" id="AD_iptIdPersona" value="{{ idPersona }}">
        <input type="hidden" name="AD_iptIdPersonaDependiente" id="AD_iptIdPersonaDependiente" value="">
        <button type="button" id="AD_btnAsignarDependiente" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" disabled>Asignar dependiente</button>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid" id="cntListaDependientes">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Dependientes asignados a: {{ rsPersona['prs_nombres'] }} {{ rsPersona['prs_apellido_paterno'] }} {{ rsPersona['prs_apellido_materno'] }}</h5>
      </div>
    {%for rsPersona in rsPersonaPersonas %}      
      <div class="mdl-cell mdl-cell--4-col" id="cntDependencia{{rsPersona['id']}}">
        <div class="mdl-grid">
          <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
            {% if rsPersona['persona']['foto_perfil'] == 1 %}
            <i class="material-icons mdl-avatar-_ext" style="background: url(/svc/img/x120/fotoperfil_foto-{{ rsPersona['persona']['id'] }}.png) center center;"></i>
            {% else %}
            <i class="material-icons mdl-avatar-_ext">person</i>
            {% endif %}
          </div>
          <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
            <p class="mdl-typography--text-center">{{ rsPersona['persona']['nombres'] }} {{ rsPersona['persona']['apellido_paterno'] }} {{ rsPersona['persona']['apellido_materno'] }}</p>            
            {% if rsPersona['empresa'] != '' %}
              <div id="tte{{rsPersona['persona']['id']}}" class="icon material-icons">domain</div>
              <div class="mdl-tooltip" for="tte{{rsPersona['persona']['id']}}">
                {{ rsPersona['empresa']['empresa'] }}
              </div>
              <div id="tto{{rsPersona['persona']['id']}}" class="icon material-icons">account_box</div>
              <div class="mdl-tooltip" for="tto{{rsPersona['persona']['id']}}">
                {{ rsPersona['organizacion']['ema_area'] }} - {{ rsPersona['organizacion']['emc_cargo'] }}
              </div>
              {% if rsPersona['modulos'] != '' %}
              <div id="ttm{{rsPersona['persona']['id']}}" class="icon material-icons">verified_user</div>
              <div class="mdl-tooltip" for="ttm{{rsPersona['persona']['id']}}">
              {% for rsModulo in rsPersona['modulos'] %}
                - {{ rsModulo['mod_nombre'] }}<br />
              {% endfor %}
              </div>
              {% endif %}
            <p class="mdl-typography--text-center">
              <button data-iddependencia="{{rsPersona['id']}}" class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab AD_btnEditarDependiente">
                <i class="material-icons">edit</i>
              </button>
              <button data-iddependencia="{{rsPersona['id']}}" class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab AD_btnQuitarDependiente">
                <i class="material-icons">clear</i>
              </button>
            </p>
            {% endif %}
          </div>
        </div>
      </div>
    {% endfor %}
    </div>
  </div>    
</div>

<script type="text/javascript" charset="utf-8">
  var startPage = function() {
    
    var dataSourceByNombre = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/personas/wsg/procesos-asignar-dependientes/lista-personas/",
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
      template: '<span class="k-state-default"><i class="material-icons mdl-list__item-avatar" style="#: data.foto_perfil_xs #">#: data.foto_perfil_icon #</i></span>' +
                '<span class="k-state-default"><p>#: data.nombre #</p><p><small>DNI: #: data.dni #</small></p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());
        $('#cntFichaPersona').load('/personas/wsg/procesos-asignar-dependientes/obtener-ficha-persona',{idPersona: itemSelected['id']});
        $('#AD_iptIdPersonaDependiente').val(itemSelected['id']);        
        $("#AD_btnAsignarDependiente").prop("disabled", false);
      },
      dataBound: function() {
        var noItems = this.list.find(".noDataMessage");
        if (!this.dataSource.view()[0]) {
          noItems.show();
          this.popup.open();
          $('#cntFichaPersona').html('');
          $('#AD_iptIdPersonaDependiente').val('');        
          $("#AD_btnAsignarDependiente").prop("disabled", true);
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

    $('#AD_btnAsignarDependiente').click(function(e){
      e.preventDefault();
      
      $("#AD_btnAsignarDependiente").prop("disabled", true);

      var _AD_idPersona = $('#AD_iptIdPersona').val();
      var _AD_idPersonaDependiente = $('#AD_iptIdPersonaDependiente').val();
      
      var _AD_idModulos = [];

      $('.AD_idModulos:checked').each(function() {
        _AD_idModulos.push($(this).val());
      });
      //console.log(_AD_idModulos);
      $.ajax({
        method: 'POST',
        url: '/personas/wsg/procesos-asignar-dependientes/guardar-asingancion-dependencia',
        data: {AD_idPersona: _AD_idPersona, AD_idPersonaDependiente: _AD_idPersonaDependiente, 'AD_idModulos[]': _AD_idModulos}
      })
      .done(function(jsn){
        var rsp = $.parseJSON(jsn);

        if(rsp.status == 1)
        {
          var _msjError = rsp.msj_error;

          MainDialog({
            tipo: 'alert',
            titulo: 'Advertencia!',
            contenido: _msjError,
            idDialog: '#BP_DialogAlert',
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogAceptar',
                click: function(){
                  console.log('hizo click en aceptar');
                }            
              }
            }
          });

          $("#AD_btnAsignarDependiente").prop("disabled", false);
        }
        else if(rsp.status == 2)
        {
          /*$('#cntListaDependientes').append(rsp.html);
          UpdateMDL();*/
          location.reload();
        }
      });
    });

    $(document).on( "click", ".AD_btnQuitarDependiente", function() {
      var _idDependencia = $(this).data('iddependencia');

      MainDialog({
        tipo: 'confirm',
        titulo: '¡Cuidado con la acción!',
        contenido: 'Esta por quitar la dependencia de este colaborador y sus módulos. ¿Desea continuar con la acción?',
        idDialog: '#BP_DialogConfirm',
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            click: function(){
              $.ajax({
                method: 'POST',
                url: '/personas/wsg/procesos-asignar-dependientes/eliminar-dependencia',
                data: {idDependencia: _idDependencia}
              })
              .done(function(jsn){
                var rsp = $.parseJSON(jsn);
                if(rsp.status == 2)
                {
                  $('#cntDependencia' + _idDependencia).detach();
                }
              });              
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });
    });

    $(document).on('click', '.AD_btnEditarDependiente', function(){
      var _idDependencia = $(this).data('iddependencia');

      MainDialog({
        tipo: 'prompt',
        titulo: 'Editar Modulos Asignados',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptSmall',
        contenido:{
          url: '/personas/wsg/procesos-asignar-dependientes/lista-modulos-asignados/',
          datos: {idDependencia: _idDependencia},
          frmAjx: {
            idFrm: '#',
            success: function (data){
              if(data.status == 1)
              {
              }
            }
          },
          success: function(){
            UpdateMDL();
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptSmallActualizar',
            visible: false
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptSmallCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $(document).on('click', '.AD_btnCancelarDependencia', function(e){
      e.preventDefault();

      var _idDependencia = $(this).data('iddependencia');
      var _idDependenciaModulo = $(this).data('iddependenciamodulo');

      MainDialog({
        tipo: 'confirm',
        titulo: '¡Cuidado con la acción!',
        contenido: 'Esta por quitar la dependencia de este colaborador con el módulo. ¿Desea continuar con la acción?',
        idDialog: '#BP_DialogConfirm',
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            click: function(){
              $.ajax({
                method: 'POST',
                url: '/personas/wsg/procesos-asignar-dependientes/eliminar-dependencia-modulo',
                data: {idDependencia: _idDependencia, idDependenciaModulo: _idDependenciaModulo}
              })
              .done(function(jsn){
                console.log(jsn.status);
                if(jsn.status == 2)
                {
                  $('#cntDependenciaModulo' + _idDependenciaModulo).detach();
                  
                  if(jsn.sub_status == 2)
                  {
                    $('#cntDependencia' + _idDependencia).detach();
                  }
                }
              });              
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });
    });
  }
</script>