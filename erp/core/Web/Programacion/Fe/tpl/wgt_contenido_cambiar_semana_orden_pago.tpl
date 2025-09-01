<form class="mdl-grid" name="LO_frmCambiarSemanaOrdenPago" id="LO_frmCambiarSemanaOrdenPago"
    action="/programacion/wsg/procesos-listado-ordenes-pago/cambiar-semana-orden-pago" method="post">

    <input type="hidden" name="LO_iptIdOrdenPago" id="LO_iptIdOrdenPago" value="{{idordenpago}}">

    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="LO_iptPeriodoSemana" id="LO_iptPeriodoSemana">
                <option value="0">Seleccione...</option>
                {% for itemSemanaPosteriores in rsSemanaPosteriores %}
                <option value="{{ itemSemanaPosteriores['pdi_id'] }}"
                    {% if rsPrpProgramacionDetalle['pgd_pdi_id'] == itemSemanaPosteriores['pdi_id'] %}
                    style="color: red;" title="Semana de programación" {% endif %}>Semana
                    {{ itemSemanaPosteriores['pdi_numero'] }} ({{ itemSemanaPosteriores['pdi_fecha_inicio_format'] }} -
                    {{ itemSemanaPosteriores['pdi_fecha_fin_format'] }})</option>
                {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="LO_iptPeriodoSemana">Semana de programación</label>
            <span class="mdl-textfield__error">Seleccione una opción</span>
        </div>
    </div>

</form>