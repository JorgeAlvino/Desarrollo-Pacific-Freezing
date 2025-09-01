<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Helpdesk: Ver de incidencia</h4>
  </div>
  <div class="mdl-cell mdl-cell--7-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <h4>Incidencia Nro. {{ rsIncidencia['hin_id']}}</h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="">Estado</span>: <span>{{ rsIncidencia['hin_estado_format'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <p><small><strong>Registrado por:</strong></small></p>
        <p>{{ rsIncidencia['prs_nombres'] }} {{ rsIncidencia['prs_apellido_paterno'] }} {{ rsIncidencia['prs_apellido_materno'] }}</p>

        <p><small><strong>Nro. Contacto:</strong></small></p>
        <p>{{ rsIncidencia['hin_celular'] }}</p>
        
        <p><small><strong>Localidad:</strong></small></p>
        <p>{{ rsIncidencia['loc_nombre'] }}</p>

        <p><small><strong>Desde la IP:</strong></small></p>
        <p>{{ rsIncidencia['hin_ip'] }}</p>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <p><small><strong>Realizado el:</strong></small></p>
        <p>{{ rsIncidencia['hin_fecha_registro_format'] }} a las {{ rsIncidencia['hin_hora_registro_format'] }}</p>

        <p><small><strong>Categoría:</strong></small></p>
        <p>{{ rsIncidencia['hca_nombre'] }}</p>

        <p><small><strong>Adjunto:</strong></small></p>
        {% if rsIncidencia['adjunto'] != '' %}
        <ul class="k-upload-files k-reset">
          <li class="k-file">
            <span class="k-file-extension-wrapper">
              <span class="k-file-extension">{{rsIncidencia['adjunto']['hia_extencion']}}</span>
              <span class="k-file-state"></span>
            </span>
            <span class="k-file-name-size-wrapper">
              <span class="k-file-name" title="{{rsIncidencia['adjunto']['hia_nombre']}}.{{rsIncidencia['adjunto']['hia_extencion']}}">{{rsIncidencia['adjunto']['hia_nombre']}}.{{rsIncidencia['adjunto']['hia_extencion']}}</span>
            </span>
            <strong class="k-upload-status">
              <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="VI_btnDescargarAdjunto" data-idadjunto="{{rsIncidencia['adjunto']['hia_id']}}"><i class="material-icons">file_download</i></button>
            </strong>
          </li>
        </ul>
        {% else %}
        <p>No hay archivo adjunto</p>
        {% endif %}
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><small><strong>Descripción:</strong></small></p>
        <p>{{ rsIncidencia['hin_descripcion']|nl2br }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect" id="VI_btnVolver"> <i class="material-icons">keyboard_return</i> Retornar</button>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--5-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h5>Acciones</h5>   
      </div>
      <div class="mdl-cell mdl-cell--12-col">
      {% if rsIncidencia['hin_estado'] == 5 or rsIncidencia['hin_estado'] == 6 %}
        <p><small><strong>Estado:</strong></small></p>
        <p>{{ rsIncidencia['hin_estado_format'] }}</p>
      {% else %}
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="VI_iptEstado" id="VI_iptEstado">              
          {%for rsEstado in rsEstados %}
            <option value="{{ rsEstado['hes_id'] }}"{% if rsEstado['hes_id'] == rsIncidencia['hin_estado'] %} selected="selected"{% endif %}{% if rsEstado['hes_id'] < rsIncidencia['hin_estado'] %} disabled="disable"{% endif %}>{{ rsEstado['hes_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="VI_iptEstado">Estado</label>
          <span class="mdl-textfield__error">Seleccione un estado</span>
        </div>
      {% endif %}
      </div>
      <div class="mdl-cell mdl-cell--12-col" id="VI_cntComentario">
      {% if rsIncidencia['hin_estado'] == 5 or rsIncidencia['hin_estado'] == 6 %}
        <p><small><strong>Descripción:</strong></small></p>
        <p>{{ rsIncidencia['hin_comentario']|nl2br }}</p>
      {% else %}
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="VI_iptComentario" id="VI_iptComentario" ></textarea>
          <label class="mdl-textfield__label" for="VI_iptComentario">Descripción</label>
          <span class="mdl-textfield__error">Ingrese el comentario</span>
        </div>
      {% endif %}
      </div>
      <div class="mdl-cell mdl-cell--12-col" id="VI_cntProgramacion"{% if rsIncidencia['hin_estado'] <> 3 %} style="display:none;"{% endif %}>
        {% if rsIncidencia['hin_estado'] == 3 %}
          <p><small><strong>Atención programada:</strong></small></p>
          <p>{{ rsIncidencia['hin_fecha_accion_format'] }} {{ rsIncidencia['hin_hora_accion_format'] }}</p>
        {% else %}
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="VI_iptFechaProgramacion" id="VI_iptFechaProgramacion" type="text" value="">
          <label class="mdl-textfield__label" for="VI_iptFechaProgramacion">Fecha programación</label>
          <span class="mdl-textfield__error VI_iptFechaProgramacion">Ingrese fecha inicio</span>
        </div>
        {% endif %}
      </div>
      {% if rsIncidencia['hin_estado'] < 5 %}
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
        <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="VI_btnCambiarEstado"><i class="material-icons">save</i> Cambiar estado</button>
      </div>
      {% endif %}

      <div class="mdl-cell mdl-cell--12-col">
        <hr />
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <h5>Asignar</h5>   
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-list__item mdl-list__item--two-line">
        {% if rsIncidencia['asignado'] != '' %}
          <span class="mdl-list__item-primary-content" id="VI_infoColaborador">
            {% if rsIncidencia['asignado']['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsIncidencia['asignado']['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
            <span>{{ rsIncidencia['asignado']['prs_nombres']}} {{ rsIncidencia['asignado']['prs_apellido_paterno']}} {{ rsIncidencia['asignado']['prs_apellido_materno']}}</span>
            <span class="mdl-list__item-sub-title">DNI: {{ rsIncidencia['asignado']['prs_doi_numero']}}</span>
          </span>
        {% else %}
          <span class="mdl-list__item-primary-content" id="VI_infoColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un colaborador</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
        {% endif %}
          <span class="mdl-list__item-secondary-content">
          {% if rsIncidencia['hin_estado'] < 5 %}
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="VI_btnDialogSelectColaborador"><i class="material-icons">search</i></button>
          {% endif %}
          </span>
        </div>
        <p class="mdl-color-error-_ext" id="VI_msgIdColaborador"></p>
      </div>
      {% if rsIncidencia['hin_estado'] < 5 %}
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
        <input type="hidden" name="VI_iptIdColaborador" id="VI_iptIdColaborador"{% if rsIncidencia['asignado'] != '' %} value="{{ rsIncidencia['asignado']['prs_id'] }}"{% endif %}>
        <input type="hidden" name="VI_iptIdUsuario" id="VI_iptIdUsuario"{% if rsIncidencia['asignado'] != '' %} value="{{ rsIncidencia['asignado']['usu_id'] }}"{% endif %}>
        <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="VI_btnAsignar"><i class="material-icons">supervisor_account</i> Designar incidencia</button>
      </div>
      {% endif %}
    </div>
  </div>
</div>


<script type="text/javascript" charset="utf-8">
	var startPage = function() {
  
  {% if rsIncidencia['asignado'] != '' %}
    var _idAsignadoUsuario = {{ rsIncidencia['asignado']['usu_id'] }};
    var _idAsignadoColaborador = {{ rsIncidencia['asignado']['prs_id'] }};
  {% else %}
    var _idAsignadoUsuario = 0;
    var _idAsignadoColaborador = 0;
  {% endif %}

    var _idIncidencia = {{ rsIncidencia['hin_id']}};
    var _idEstado = {{ rsIncidencia['hin_estado']}};

		$('#VI_btnDescargarAdjunto').click(function(e){
			e.preventDefault();
			var _idAdjunto = $(this).data('idadjunto');
			//console.log(_idAdjunto);
			$.fileDownload('/helpdesk/wsg/procesos-ver-incidencia/descargar-adjunto',{
				data:{idAdjunto: _idAdjunto},
				httpMethod: 'POST'
			});
		});

		$('#VI_btnVolver').click(function(e){
			e.preventDefault();
			location.href = '/#helpdesk/listado-incidencia';
		});

    $('#VI_iptEstado').change(function(e){

      if(_idEstado != $(this).val())
      {
        var _valEstado = $(this).val();

        if(_valEstado == 3)
        {
          $('#VI_cntProgramacion').fadeIn();
          $('#VI_cntComentario').fadeOut();
        }
        else if(_valEstado == 5 || _valEstado == 6)
        {
          $('#VI_cntComentario').fadeIn();
          $('#VI_cntProgramacion').fadeOut();
        }
        else
        {
          $('#VI_cntProgramacion').fadeOut();
          $('#VI_cntComentario').fadeOut();
        }
      }

    });

    $('#VI_btnCambiarEstado').click(function(e){
      if(_idEstado == $('#VI_iptEstado').val())
      {
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: 'No puede asignar el mismo estado a la incidencia',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true              
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      }
      else
      {
        var _iptIdEstado = $('#VI_iptEstado').val();
        var _iptComentario = $('#VI_iptComentario').val();
        var _iptFechaProgramacion = $('#VI_iptFechaProgramacion').val();

        $.ajax({
          method: 'POST',
          url: '/helpdesk/wsg/procesos-ver-incidencia/cambiar-estado',
          data: {iptIdIncidencia: _idIncidencia, iptIdEstado: _iptIdEstado, iptComentario: _iptComentario, _iptFechaProgramacion: _iptFechaProgramacion}
        })
        .done(function(jsn){

          if(jsn.status == 1)
          {
            SetErrMDL('#VI_iptFechaProgramacion', true, true);
          }

          if(jsn.status == 2)
          {
            getNotificaciones(1);
            location.href = '#helpdesk/listado-incidencia';
          }       

        });
      }
    });

    $('#VI_btnDialogSelectColaborador').click(function(e){
      e.preventDefault();

      $('#VI_msgIdColaborador').html('');
      
      MainDialog({
        tipo: 'prompt',
        titulo: 'Seleccione el colaborador',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/helpdesk/wsg/procesos-ver-incidencia/lista-colaboradores',
          datos: {},
          success: function(){
            var options = {
              valueNames: [ 'nombre', 'dni' ]
            };

            var hackerList = new List('VI_dialogContentSelectColaborador', options);

            UpdateMDL();
              
            $('#VI_iptBuscarColaborador').focus();

            $('.VI_btnSelectColaborador').click(function(e){
              e.preventDefault();
              var _nombres = $(this).data('nombres');
              var _dni = $(this).data('dni');
              var _idUsuario = $(this).data('idusuario');
              var _id = $(this).data('id');

              //$('#VI_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
              $('#VI_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+'</span><span class="mdl-list__item-sub-title">DNI: '+_dni+'</span>');
              AJS.dialog2("#BP_DialogPromptMedium").hide();
              //$('#OA_iptIdSupervisorArea').val(_idarea);
              $('#VI_iptIdColaborador').val(_id);
              $('#VI_iptIdUsuario').val(_idUsuario);
              //$('#OA_msgIdSupervisor').html('');              
            });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: false
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('#VI_iptFechaProgramacion').kendoDateTimePicker({
      culture: "es-PE",
      format: "dd/MM/yyyy HH:mm",
      timeFormat: "HH:mm",
      min: new Date(),
      change: function(){                   
        SetKdDtMDL('#VI_iptFechaProgramacion');
        ClsErrMDL('#VI_iptFechaProgramacion');

               //console.log('sasa');
      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
        ClsErrMDL('#VI_iptFechaProgramacion', true, true);
      }
    });

    $('#VI_btnAsignar').click(function(e){
      e.preventDefault();

      if($('#VI_iptIdColaborador').val() == '' && $('#VI_iptIdUsuario').val() == '')
      {
        $('#VI_msgIdColaborador').html('Seleccione a un colaborador');
      }
      else
      {
        if($('#VI_iptIdColaborador').val() == _idAsignadoColaborador && $('#VI_iptIdUsuario').val() == _idAsignadoUsuario)
        {
          MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: 'No puede asignar al mismo colaborador ya asignado',
            idDialog: '#BP_DialogConfirm',
            botones:{
              aceptar: {
                idAceptar: '#BP_btnDialogConfirmar',
                visible: true              
              },
              cancelar: {
                idCancelar: '#BP_btnDialogCancelar'
              }
            }
          });
        }
        else
        {
          $.ajax({
            method: 'POST',
            url: '/helpdesk/wsg/procesos-ver-incidencia/asignar-colaborador',
            data: {iptIdIncidencia: _idIncidencia, iptIdColaborador: $('#VI_iptIdColaborador').val(), iptIdUsuario: $('#VI_iptIdUsuario').val()}
          })
          .done(function(jsn){

            if(jsn.status == 1)
            {
              //SetErrMDL('#VI_iptFechaProgramacion', true, true);
            }

            if(jsn.status == 2)
            {
              location.href = '#helpdesk/listado-incidencia';
            }
          });
        }
      }
    });

  }
</script>