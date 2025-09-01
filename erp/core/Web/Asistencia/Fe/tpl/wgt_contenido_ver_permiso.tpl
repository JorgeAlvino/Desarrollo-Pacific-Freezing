<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Tipo Permiso:</strong></small>
            <br>
            {{rsTipoPermiso['tpe_nombre']}}
        </p>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Estado:</strong></small>
            <br>
            {{rsPersonaPermiso['estado']}}
        </p>
    </div>
    {% if rsPersonaPermiso['pep_ubg_id_origen_format'] != '' AND rsPersonaPermiso['pep_ubg_id_destino_format'] != '' %}
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Lugar origen:</strong></small>
            <br>
            {{rsPersonaPermiso['pep_ubg_id_origen_format']}}
        </p>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Lugar destino:</strong></small>
            <br>
            {{rsPersonaPermiso['pep_ubg_id_destino_format']}}
        </p>
    </div>
    {% endif %}
    
    {% if rsPersonaPermiso['fecha_inicio_format'] != '' %}
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Fecha de inicio:</strong></small>
            <br>
            {{rsPersonaPermiso['fecha_inicio_format']}}
        </p>
    </div>
    {% endif %}
    {% if rsPersonaPermiso['fecha_fin_format'] != '' %}
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Fecha de fin:</strong></small>
            <br>
            {{rsPersonaPermiso['fecha_fin_format']}}
        </p>
    </div>
    {% endif %}

    {% if rsPersonaPermiso['pep_periodo_vacacional'] %}

        <div class="mdl-cell mdl-cell--6-col">
            <p><small><strong>Motivo:</strong></small></p>
            <p>{{rsPersonaPermiso['pep_motivo']|nl2br}}</p>
        </div>

        <div class="mdl-cell mdl-cell--6-col">

            <p><small><strong>Periodo:</strong></small></p>
            <p>{{rsPersonaPermiso['pep_periodo_vacacional']}}</p>
        
        </div>

    {% else %}

        <div class="mdl-cell mdl-cell--12-col">
            <p><small><strong>Motivo:</strong></small></p>
            <p>{{rsPersonaPermiso['pep_motivo']|nl2br}}</p>
        </div>

    {% endif %}

    
    <div class="mdl-cell mdl-cell--6-col">
        <p>
            <small><strong>Ingresado por {{rsPersonaRegistro}} el:</strong></small>
            <br>
            {{rsPersonaPermiso['fecha_registro_format']}}
        </p>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        {% if rsPersonaPermiso['fecha_accion_format'] != '' %}
        <p>
            <small><strong>{{rsPersonaPermiso['estado']}} por {{rsPersonaAccion}} el:</strong></small>
            <br>
            {{rsPersonaPermiso['fecha_accion_format']}}
        </p>
        {% endif %}
    </div>
</div>