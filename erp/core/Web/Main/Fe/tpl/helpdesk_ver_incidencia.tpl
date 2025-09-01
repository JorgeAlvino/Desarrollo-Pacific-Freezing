{% if rsIncidencia == false %}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
    <h4>Incidencia no encontrada o no tiene acceso a ella.</h4>
  </div> 
</div>  
<script type="text/javascript">
  var startPage = function(){}
</script>
{% else%}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <h4>Helpdesk: Incidencia Nro. {{ rsIncidencia['hin_id']}}</h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="">Estado</span>: <span>{{ rsIncidencia['hes_nombre'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--8-col">
        <div class="mdl-grid">
      		<div class="mdl-cell mdl-cell--6-col">
      			<p><small><strong>Realizado el:</strong></small></p>
        		<p>{{ rsIncidencia['hin_fecha_registro_format'] }} a las {{ rsIncidencia['hin_hora_registro_format'] }}</p>

      			<p><small><strong>Categoría:</strong></small></p>
        		<p>{{ rsIncidencia['hca_nombre'] }}</p>
      		</div>
      		<div class="mdl-cell mdl-cell--6-col">
      			<p><small><strong>Adjunto:</strong></small></p>
      			{% if rsIncidencia['adjunto']	!= '' %}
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
      	</div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <h5>Acciones</h5>
        {% if rsIncidencia['acciones'] != '' %}
        <div class="mdl-grid">
        {% for rsAccion in rsIncidencia['acciones'] %}
        <div class="mdl-cell mdl-cell--2-col mdl-cell--middle">
          <i class="material-icons">beenhere</i>
        </div>
        <div class="mdl-cell mdl-cell--10-col">
          {% if rsAccion['hia_hes_id'] == 0 %}
          <p><strong>Asignado a:</strong> {{ rsAccion['asignado']['prs_nombres'] }} {{ rsAccion['asignado']['prs_apellido_paterno'] }} {{ rsAccion['asignado']['prs_apellido_materno'] }}</p>
          {% else %}
          <p><strong>{{rsAccion['hes_nombre']}} por:</strong> {{rsAccion['prs_nombres']}} {{rsAccion['prs_apellido_paterno']}} {{rsAccion['prs_apellido_materno']}}</p>
          {% if rsAccion['hia_comentario'] != '' %}
          <p>{{ rsAccion['hia_comentario']|nl2br }}</p>
          {% endif %}
          {% endif %}
          <p><small>Realizado el: {{ rsAccion['hia_fecha_hora_format'] }}</small></p>
        </div>
        {% endfor %}
        </div>
        {% endif %}
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect" id="VI_btnVolver"> <i class="material-icons">keyboard_return</i> Retornar</button>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript" charset="utf-8">
	var startPage = function() {
		$('#VI_btnDescargarAdjunto').click(function(e){
			e.preventDefault();
			var _idAdjunto = $(this).data('idadjunto');
			console.log(_idAdjunto);
			$.fileDownload('/main/wsg/procesos-listado-helpdesk/descargar-adjunto',{
				data:{idAdjunto: _idAdjunto},
				httpMethod: 'POST'
			});
		});

		$('#VI_btnVolver').click(function(e){
			e.preventDefault();
			location.href = '/#main/helpdesk';
		});
	}
</script>
{% endif %}