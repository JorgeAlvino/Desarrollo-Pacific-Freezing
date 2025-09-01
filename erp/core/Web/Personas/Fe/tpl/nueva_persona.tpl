{% if !inhabilitar %}
<form class="mdl-grid " name="frm" id="NP_frmNuevaPersona" action="/personas/wsg/procesos-nueva-persona/guardar-persona"
    method="post">

    <div class="mdl-cell mdl-cell--12-col">
        <h4>Nuevo Colaborador</h4>
    </div>

    <div
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <h5>Datos personales</h5>
            </div>
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NP_iptNombre" id="NP_iptNombre" type="text">
                    <label class="mdl-textfield__label" for="NP_iptNombre">Nombres</label>
                    <span class="mdl-textfield__error">Ingrese los nombres</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NP_iptApellidoPaterno" id="NP_iptApellidoPaterno"
                        type="text">
                    <label class="mdl-textfield__label" for="NP_iptApellidoPaterno">Apellido paterno</label>
                    <span class="mdl-textfield__error">Ingrese los nombres</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NP_iptApellidoMaterno" id="NP_iptApellidoMaterno"
                        type="text">
                    <label class="mdl-textfield__label" for="NP_iptApellidoMaterno">Apellido materno</label>
                    <span class="mdl-textfield__error">Ingrese los nombres</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptTipoDocumento" id="NP_iptTipoDocumento">
                        <option value="0">Seleccione...</option>
                        {% for itmTipo in rsTipoDocumentoIdentidad %}
                        <option value="{{ itmTipo['id'] }}">{{ itmTipo['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptTipoDocumento">Tipo documento</label>
                    <span class="mdl-textfield__error">Seleccione el tipo</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NP_iptNroDocumento" id="NP_iptNroDocumento" type="text">
                    <label class="mdl-textfield__label" for="NP_iptNroDocumento">Nro. Documento</label>
                    <span class="mdl-textfield__error">Ingrese el número</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NP_iptFechaNacimiento" id="NP_iptFechaNacimiento"
                        type="text">
                    <label class="mdl-textfield__label" for="NP_iptFechaNacimiento">Fecha nacimiento</label>
                    <span class="mdl-textfield__error">Seleccione la fecha</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="NP_iptGenero-1">
                        <input type="radio" id="NP_iptGenero-1" class="mdl-radio__button" name="NP_iptGenero" value="1"
                            checked>
                        <span class="mdl-radio__label">Masculino</span>
                    </label>
                    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                        for="NP_iptGenero-2">
                        <input type="radio" id="NP_iptGenero-2" class="mdl-radio__button" name="NP_iptGenero" value="2">
                        <span class="mdl-radio__label">Femenino</span>
                    </label>
                    <label class="mdl-textfield__label mdl-textfield__label-static-_ext"
                        for="NP_iptGenero">Genero:</label>
                    <span class="mdl-textfield__error">Seleccione un genero</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptEstadoCivil" id="NP_iptEstadoCivil">
                        <option value="0">Seleccione...</option>
                        {% for itmEstado in rsEstadoCivil %}
                        <option value="{{ itmEstado['id'] }}">{{ itmEstado['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptEstadoCivil">Estado civil</label>
                    <span class="mdl-textfield__error">Seleccione el tipo</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <input name="OA_iptFoto" id="OA_iptFoto" type="file" />
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="cntFotoCargada">

            </div>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <h5>Datos laboral</h5>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <select class="mdl-textfield__input" name="NP_iptEmpresa" id="NP_iptEmpresa">
                        <option value="0">Seleccione...</option>
                        {% for itmEmpresa in rsEmpresas %}
                        <option value="{{ itmEmpresa['id'] }}">{{ itmEmpresa['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptEmpresa">Empresa</label>
                    <span class="mdl-textfield__error">Seleccione la empresa</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptEmpresaArea" id="NP_iptEmpresaArea">
                        <option value="0">Seleccione...</option>
                        {% for itmArea in rsEmpresaAreas %}
                        <option value="{{ itmArea['id'] }}">{{ itmArea['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptEmpresaArea">Área</label>
                    <span class="mdl-textfield__error">Seleccione el área</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptEmpresaCargo" id="NP_iptEmpresaCargo">
                        <option value="0">Seleccione...</option>
                        {% for itmCargo in rsEmpresaCargos %}
                        <option value="{{ itmCargo['id'] }}">{{ itmCargo['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptEmpresaCargo">Cargo</label>
                    <span class="mdl-textfield__error">Seleccione la empresa</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col" id="NP_infoTipoTrabajador">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptTipoTrabajador" id="NP_iptTipoTrabajador">
                        <option value="0">Seleccione...</option>
                        {% for itmTipoTrabajador in rsTipoTrabajador %}
                        <option value="{{ itmTipoTrabajador['id'] }}" {% if itmTipoTrabajador['selected'] == 1 %}
                            selected="selected" {% endif %}>{{ itmTipoTrabajador['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptTipoTrabajador">Tipo Trabajador</label>
                    <span class="mdl-textfield__error">Seleccione el tipo</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col" id="NP_infoEmailTrabajo">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="NP_iptEmailTrabajo" id="NP_iptEmailTrabajo" type="text"
                        value="{{ rsPersona['prs_email_3'] }}">
                    <label class="mdl-textfield__label" for="NP_iptEmailTrabajo">Email trabajo</label>
                    <span class="mdl-textfield__error">Ingrese el email</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptLocalidad" id="NP_iptLocalidad">
                        <option value="0">Seleccione...</option>
                        {% for itmLocalidad in rsLocalidades %}
                        <option value="{{ itmLocalidad['id'] }}" {% if itmLocalidad['selected'] == 1 %}
                            selected="selected" {% endif %}>{{ itmLocalidad['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptLocalidad">Localidad</label>
                    <span class="mdl-textfield__error">Seleccione la Localidad</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                &nbsp;
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
                <input type="hidden" name="NP_iptFotoNombre" value="{{ fotoNombreRandom }}">
                <button type="submit" id="LU_btnRegistrarPersona"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i
                        class="material-icons">save</i> Registrar Persona</button>
            </div>
        </div>
    </div>

</form>

<script type="text/javascript" charset="utf-8">
    var startPage = function() {

        $('#NP_iptFechaNacimiento').kendoDatePicker({
            format: "dd/MM/yyyy",
            culture: "es-PE",
            change: function() {
                //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
                SetKdDtMDL('#NP_iptFechaNacimiento');
            },
            open: function(e) {
                //e.preventDefault(); //prevent popup opening
            }
        });

        $('#NP_frmNuevaPersona').ajaxForm({
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    if (data.error.NP_iptNombre !== undefined && data.error.NP_iptNombre != '') {
                        SetErrMDL('#NP_iptNombre', false);
                    }
                    if (data.error.NP_iptApellidoPaterno !== undefined && data.error
                        .NP_iptApellidoPaterno !=
                        '') {
                        SetErrMDL('#NP_iptApellidoPaterno', false);
                    }
                    if (data.error.NP_iptTipoDocumento !== undefined && data.error
                        .NP_iptTipoDocumento != '') {
                        SetErrMDL('#NP_iptTipoDocumento', false);
                    }
                    if (data.error.NP_iptNroDocumento !== undefined && data.error.NP_iptNroDocumento !=
                        '') {
                        $('#NP_iptNroDocumento').next().next('.mdl-textfield__error').text(data.error
                            .NP_iptNroDocumento);
                        SetErrMDL('#NP_iptNroDocumento', false);
                    }
                    if (data.error.NP_iptFechaNacimiento !== undefined && data.error
                        .NP_iptFechaNacimiento !=
                        '') {
                        SetErrMDL('#NP_iptFechaNacimiento', true);
                    }
                    if (data.error.NP_iptGenero !== undefined && data.error.NP_iptGenero != '') {
                        SetErrMDL('#NP_iptGenero', false);
                    }
                    if (data.error.NP_iptEstadoCivil !== undefined && data.error.NP_iptEstadoCivil !=
                        '') {
                        SetErrMDL('#NP_iptEstadoCivil', false);
                    }
                    if (data.error.NP_iptEmpresa !== undefined && data.error.NP_iptEmpresa != '') {
                        SetErrMDL('#NP_iptEmpresa', false);
                    }
                    if (data.error.NP_iptEmpresaArea !== undefined && data.error.NP_iptEmpresaArea !=
                        '') {
                        SetErrMDL('#NP_iptEmpresaArea', false);
                    }
                    if (data.error.NP_iptEmpresaCargo !== undefined && data.error.NP_iptEmpresaCargo !=
                        '') {
                        SetErrMDL('#NP_iptEmpresaCargo', false);
                    }
                    if (data.error.NP_iptTipoTrabajador !== undefined && data.error
                        .NP_iptTipoTrabajador !=
                        '') {
                        SetErrMDL('#NP_iptTipoTrabajador', false);
                    }
                    if (data.error.NP_iptLocalidad !== undefined && data.error
                        .NP_iptLocalidad !=
                        '') {
                        SetErrMDL('#NP_iptLocalidad', false);
                    }
                } else if (data.status == 2) {
                    location.href = '/#personas/listado-persona';
                }
            }
        });

        $('#NP_iptEmpresaCargo').change(function(e) {

            var idItem = $(this).val();

            if (idItem == 43) // cuando es cargo de practicante
            {
                $('#NP_infoTipoTrabajador').fadeOut();
                $('#NP_infoEmailTrabajo').fadeOut();
            } else {
                $('#NP_infoTipoTrabajador').fadeIn();
                $('#NP_infoEmailTrabajo').fadeIn();
            }
        })

        $("#OA_iptFoto").kendoUpload({
            async: {
                saveUrl: "/personas/wsg/procesos-nueva-persona/cargar-foto/{{ fotoNombreRandom }}",
                autoUpload: true
            },
            multiple: false,
            localization: {
                select: "Seleccione foto"
            },
            select: function(e) {
                $.each(e.files, function(index, value) {
                    if (value.extension != '.png' && value.extension != '.jpg' && value
                        .extension !=
                        '.jpeg' && value.extension != '.PNG' && value.extension != '.JPG' &&
                        value
                        .extension != '.JPEG') {
                        MainDialog({
                            tipo: 'alert',
                            titulo: 'Advertencia!',
                            contenido: 'Solo se pueden adjuntar imagenes con extensión .png y .jpg',
                            idDialog: '#BP_DialogAlert',
                            botones: {
                                aceptar: {
                                    idAceptar: '#BP_btnDialogAceptar',
                                    click: function() {
                                        console.log('hizo click en aceptar');
                                    }
                                }
                            }
                        });
                        e.preventDefault();
                        return false;
                    }
                });
            },
            success: function(e) {
                $('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '{{ fotoNombreRandom }}'});
            }
        });
    }
</script>

{% else %}
<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>Registre los colaboradores en la nueva empresa.</h4>
    </div>
</div>
<script type="text/javascript">
    var startPage = function() {}
</script>
{% endif %}