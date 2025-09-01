<form class="mdl-grid" name="frm" id="CU_frmCrearPermiso"
    action="/usuarios/wsg/procesos-configurar-usuario/guardar-permiso" method="post">

    <input type="hidden" name="CU_iptIdUsuario" id="CU_iptIdUsuario" value="{{idUsuario}}">

    <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--4-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                <select class="mdl-textfield__input" name="CU_iptEmpresa" id="CU_iptEmpresa">
                    <option value="0">Seleccione...</option>
                    {% for empresa in rsEmpresas %}
                    <option value="{{empresa['emp_id']}}">{{empresa['emp_nombre']}}</option>
                    {% endfor %}
                </select>
                <label class="mdl-textfield__label" for="CU_iptEmpresa">Empresa</label>
                <span class="mdl-textfield__error"></span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                <select class="mdl-textfield__input" name="CU_iptLocalidad" id="CU_iptLocalidad">
                    <option value="0">Seleccione...</option>
                </select>
                <label class="mdl-textfield__label" for="CU_iptLocalidad">Localidad</label>
                <span class="mdl-textfield__error"></span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                <select class="mdl-textfield__input" name="CU_iptModulo" id="CU_iptModulo">
                    <option value="0">Seleccione...</option>
                    {% for modulos in rsModulos %}
                    <option value="{{modulos['mod_id']}}">{{modulos['mod_nombre']}}</option>
                    {% endfor %}
                </select>
                <label class="mdl-textfield__label" for="CU_iptModulo">Módulo</label>
                <span class="mdl-textfield__error"></span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                <select class="mdl-textfield__input" name="CU_iptSubModulo" id="CU_iptSubModulo">
                    <option value="0">Seleccione...</option>
                </select>
                <label class="mdl-textfield__label" for="CU_iptSubModulo">Sub módulo</label>
                <span class="mdl-textfield__error"></span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                <select class="mdl-textfield__input" name="CU_iptTipoPermiso" id="CU_iptTipoPermiso">
                    <option value="0">Seleccione...</option>
                </select>
                <label class="mdl-textfield__label" for="CU_iptTipoPermiso">Tipo permiso</label>
                <span class="mdl-textfield__error"></span>
            </div>
        </div>
    </div>

</form>

<script type="text/javascript" charset="utf-8">
    $('#CU_iptEmpresa').change(function() {
        var _idEmpresa = $(this).val();
        $('#CU_iptLocalidad').load('/usuarios/wsg/procesos-configurar-usuario/lista-localidades-empresa', {
            idEmpresa: _idEmpresa,
        }, function(response, status, xhr) {
            if (status == 'success') {
                SetValMDL('#CU_iptLocalidad', 0, false);
            }
        });
    });

    $('#CU_iptModulo').change(function() {
        var _idModulo = $(this).val();
        $('#CU_iptSubModulo').load('/usuarios/wsg/procesos-configurar-usuario/lista-submodulos-modulo', {
            idModulo: _idModulo,
        }, function(response, status, xhr) {
            if (status == 'success') {
                SetValMDL('#CU_iptSubModulo', 0, false);
            }
        });
    });

    $('#CU_iptSubModulo').change(function() {
        var _idSubmodulo = $(this).val();
        $('#CU_iptTipoPermiso').load(
            '/usuarios/wsg/procesos-configurar-usuario/lista-tipos-permiso-submodulo', {
                idSubmodulo: _idSubmodulo,
            },
            function(response, status, xhr) {
                if (status == 'success') {
                    SetValMDL('#CU_iptTipoPermiso', 0, false);
                }
            }
        );
    });
</script>