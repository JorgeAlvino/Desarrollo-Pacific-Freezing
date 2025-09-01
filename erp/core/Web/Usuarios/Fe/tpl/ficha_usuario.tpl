<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col">
        <h4>Ficha usuario</h4>
    </div>
    <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <h5>Datos del colaborador</h5>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                &nbsp;
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                <i class="material-icons mdl-avatar-_ext">person</i>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                <h5 class="mdl-typography--text-center">{{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }}
                    {{ rsPersona['apellido_materno'] }}</h5>
                <br />
                <p><small>Tipo documento:</small> {{ rsPersona['tipo_di'] }}</p>
                <p><small>Nro documento:</small> {{ rsPersona['nro_di'] }}</p>
                <p><small>Genero:</small> {{ rsPersona['genero'] }}</p>
                <p><small>Estado civil:</small> {{ rsPersona['estado_civil'] }}</p>
                <p><small>Fecha nacimiento: </small>{{ rsPersona['fecha_nacimiento'] }}</p>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                {% if rsEmpresaPrincipal != '' %}
                <ul class="demo-list-three mdl-list">
                    <li class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            <span>{{ rsEmpresaPrincipal['empresa'] }}</span>
                            <span class="mdl-list__item-text-body">
                                <p>{{ rsOrganizacionPrincipal['organizacion'] }} - {{ rsEmpresaPrincipal['cargo'] }}</p>
                            </span>
                        </span>
                    </li>
                </ul>
                {% endif %}
            </div>
        </div>
    </div>
    <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <h5>Datos de acceso</h5>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NU_iptUsuario" id="NU_iptUsuario" type="text"
                        value="{{rsUsuario['usu_usuario']}}" disabled>
                    <label class="mdl-textfield__label" for="NU_iptUsuario">Usuario:</label>
                    <span class="mdl-textfield__error">Ingrese el usuario</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NU_iptPassword" id="NU_iptPassword" type="password"
                        value="{{rsUsuario['usu_clave_']}}" disabled>
                    <label class="mdl-textfield__label" for="NU_iptPassword">Contraseña:</label>
                    <span class="mdl-textfield__error">Ingrese la contraseña</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--1-col" style="margin-top: auto; margin-bottom: auto;">
                <span style="cursor: pointer;" onclick="showInputPassword()">
                    <i id="showPass" class="material-icons">visibility</i>
                    <i id="hidePass" style="display: none;" class="material-icons">visibility_off</i>
                </span>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <h5>Empresa / organizaciones</h5>
                <p>&nbsp;</p>
                <div class="mdl-grid mdl-grid--no-spacing">
                    <div class="mdl-cell mdl-cell--12-col">
                        <ul id="arbolEmpresaOrganizacion">
                            {% for rsEmpresa in rsEmpresasOrganizaciones %}
                            <li>
                                <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect"
                                    for="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}">
                                    <input type="checkbox" id="NF_iptNodoEmpresa{{ rsEmpresa['id'] }}"
                                        name="NF_iptNodoEmpresa[]" class="mdl-checkbox__input list-checkbox"
                                        value="{{ rsEmpresa['id'] }}"
                                        {% if rsEmpresa['checked'] == 1 %}checked{% endif %} disabled>
                                    <span class="mdl-checkbox__label">{{ rsEmpresa['empresa'] }}</span>
                                </label>
                                {% if rsEmpresa['almacenes'] != '' %}
                                <ul>
                                    {% for rsAlmacen in rsEmpresa['almacenes'] %}
                                    <li>
                                        <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect"
                                            for="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}">
                                            <input type="checkbox" data-idparent="{{ rsEmpresa['id'] }}"
                                                id="NF_iptNodoEmpresa{{ rsAlmacen['id'] }}"
                                                name="NF_iptNodoOrganizacion[{{ rsEmpresa['id'] }}][]"
                                                class="mdl-checkbox__input" value="{{ rsAlmacen['id'] }}"
                                                {% if rsAlmacen['checked'] == 1 %}checked{% endif %} disabled>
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

            </div>
        </div>
    </div>
</div>

<script type="text/javascript" charset="utf-8">
    var startPage = function() {

        $("#arbolEmpresaOrganizacion").kendoTreeView();

        $('.list-checkbox').change(function() {
            var idParent = $(this).val();

            if ($(this).is(':checked')) {
                var listChild = $('[data-idparent="' + idParent + '"]');

                listChild.each(function(index) {
                    //console.log($(this).val());
                    SetValMDL('#' + $(this).attr('id'), '', false);
                });
                //console.log($('[data-idparent="'+idParent+'"]'));
            } else {
                console.log('libre');
            }
        });

        $('#NU_frmNuevoUsuario').ajaxForm({
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    console.log(data.error);
                    if (data.error.NU_iptNombrePersona !== undefined && data.error
                        .NU_iptNombrePersona != '') {
                        SetErrMDL('#NU_iptNombrePersona', true);
                    }
                    if (data.error.NU_iptUsuario !== undefined && data.error.NU_iptUsuario != '') {
                        $('#NU_iptUsuario').next().next().text(data.error.NU_iptUsuario);
                        SetErrMDL('#NU_iptUsuario', false);
                    }
                    if (data.error.NU_iptPassword !== undefined && data.error.NU_iptPassword != '') {
                        $('#NU_iptPassword').next('.mdl-textfield__error').text(data.error
                            .NU_iptPassword);
                        SetErrMDL('#NU_iptPassword', false);
                    }
                } else if (data.status == 2) {
                    location.href = '/#usuarios/listado-usuario';
                }
            }
        });
    }

    function showInputPassword() {
        if ($('#NU_iptPassword').attr('type') == 'password') {
            $("#NU_iptPassword").attr('type', 'text');
            $("#showPass").hide();
            $("#hidePass").show();
        } else if ($('#NU_iptPassword').attr('type') == 'text') {
            $("#NU_iptPassword").attr('type', 'password');
            $("#hidePass").hide();
            $("#showPass").show();
        }
    }
</script>