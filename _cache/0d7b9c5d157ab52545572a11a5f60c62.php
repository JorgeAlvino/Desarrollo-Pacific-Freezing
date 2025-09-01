<form class="mdl-grid" name="frm" id="NP_frmModificarPersona"
    action="/personas/wsg/procesos-modificar-persona/guardar-persona" method="post">
    <div class="mdl-cell mdl-cell--12-col">
        <h4>Modificar Colaborador</h4>
    </div>
    <input name="NP_iptIdPersona" type="hidden" value="<?= $rsPersona['prs_id'] ?>">
    <div
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <h5>Datos personales</h5>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" id="NP_iptNombre" class="mdl-textfield__input"
                        value="<?= $rsPersona['prs_nombres'] ?>" readonly>
                    <label class="mdl-textfield__label" for="NP_iptNombre">Nombres</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" id="NP_iptApellidoPaterno" class="mdl-textfield__input"
                        value="<?= $rsPersona['prs_apellido_paterno'] ?>" readonly>
                    <label class="mdl-textfield__label" for="NP_iptApellidoPaterno">Apellido paterno</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" id="NP_iptApellidoMaterno" class="mdl-textfield__input"
                        value="<?= $rsPersona['prs_apellido_materno'] ?>" readonly>
                    <label class="mdl-textfield__label" for="NP_iptApellidoMaterno">Apellido materno</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <?php foreach ($rsTipoDocumentoIdentidad as $itmTipo) { ?>
                    <?php if ($itmTipo['selected'] == 1) { ?>
                    <input type="text" id="NP_iptTipoDocumento" class="mdl-textfield__input"
                        value="<?= $itmTipo['nombre'] ?>" readonly>
                    <?php } ?>
                    <?php } ?>
                    <label class="mdl-textfield__label" for="NP_iptTipoDocumento">Tipo documento</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" id="NP_iptNroDocumento" class="mdl-textfield__input"
                        value="<?= $rsPersona['prs_doi_numero'] ?>" readonly>
                    <label class="mdl-textfield__label" for="NP_iptNroDocumento">Nro. Documento</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding:0;">
                    <input type="text" id="NP_iptFechaNacimiento" class=""
                        value="<?= $rsPersona['prs_fecha_nacimiento'] ?>" readonly>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" id="NP_iptGenero" class="mdl-textfield__input"
                        value="<?php if ($rsPersona['prs_gro_id'] == 1) { ?>Hombre<?php } elseif ($rsPersona['prs_gro_id'] == 2) { ?>Mujer<?php } ?>"
                        readonly>
                    <label class="mdl-textfield__label" for="NP_iptGenero">Sexo</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <?php foreach ($rsEstadoCivil as $itmEstado) { ?>
                    <?php if ($itmEstado['selected'] == 1) { ?>
                    <input type="text" id="NP_iptEstadoCivil" class="mdl-textfield__input"
                        value="<?= $itmEstado['nombre'] ?>" readonly>
                    <?php } ?>
                    <?php } ?>
                    <label class="mdl-textfield__label" for="NP_iptEstadoCivil">Estado civil</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <input type="file" name="OA_iptFoto" id="OA_iptFoto">
            </div>
            <div id="cntFotoCargada" class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <?php if ($rsPersona['prs_foto_perfil'] == 1) { ?>
                <img src="/svc/img/160x160/fotoperfil_foto-<?= $rsPersona['prs_id'] ?>.png">
                <!--<img src="/svc/get-file/img-fotoperfil-foto_<?= $rsPersona['prs_id'] ?>.png">-->
                <?php } ?>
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
                    <?php foreach ($rsEmpresas as $itmEmpresa) { ?>
                    <?php if ($itmEmpresa['selected'] == 1) { ?>
                    <input type="text" id="NP_iptEmpresa" class="mdl-textfield__input" value="<?= $itmEmpresa['nombre'] ?>"
                        readonly>
                    <?php } ?>
                    <?php } ?>
                    <label class="mdl-textfield__label" for="NP_iptEmpresa">Empresa</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <?php foreach ($rsEmpresaAreas as $itmArea) { ?>
                    <?php if ($itmArea['selected'] == 1) { ?>
                    <input type="text" id="NP_iptEmpresaArea" class="mdl-textfield__input" value="<?= $itmArea['nombre'] ?>"
                        readonly>
                    <?php } ?>
                    <?php } ?>
                    <label class="mdl-textfield__label" for="NP_iptEmpresaArea">Área</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <?php foreach ($rsEmpresaCargos as $itmCargo) { ?>
                    <?php if ($itmCargo['selected'] == 1) { ?>
                    <input type="text" id="NP_iptEmpresaCargo" class="mdl-textfield__input"
                        value="<?= $itmCargo['nombre'] ?>" readonly>
                    <?php } ?>
                    <?php } ?>
                    <label class="mdl-textfield__label" for="NP_iptEmpresaCargo">Cargo</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col" id="NP_infoTipoTrabajador">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <?php foreach ($rsTipoTrabajador as $itmTipoTrabajador) { ?>
                    <?php if ($itmTipoTrabajador['selected'] == 1) { ?>
                    <input type="text" id="NP_iptTipoTrabajador" class="mdl-textfield__input"
                        value="<?= $itmTipoTrabajador['nombre'] ?>" readonly>
                    <?php } ?>
                    <?php } ?>
                    <label class="mdl-textfield__label" for="NP_iptTipoTrabajador">Tipo Trabajador</label>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--6-col" id="NP_infoEmailTrabajo">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" name="NP_iptEmailTrabajo" id="NP_iptEmailTrabajo" class="mdl-textfield__input"
                        value="<?= $rsPersona['prs_email_3'] ?>">
                    <label class="mdl-textfield__label" for="NP_iptEmailTrabajo">Email trabajo</label>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="NP_iptLocalidad" id="NP_iptLocalidad">
                        <option value="0">Seleccione...</option>
                        <?php foreach ($rsLocalidad as $itemLocalidad) { ?>
                        <option value="<?= $itemLocalidad['id'] ?>" <?php if ($itemLocalidad['selected'] == 1) { ?>
                            selected="selected" <?php } ?>><?= $itemLocalidad['nombre'] ?></option>
                        <?php } ?>
                    </select>
                    <label class="mdl-textfield__label" for="NP_iptLocalidad">Localidad</label>
                    <span class="mdl-textfield__error"></span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                &nbsp;
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
                <button type="submit" id="LU_btnRegistrarPersona"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent">
                    <i class="material-icons">save</i> Registrar Persona
                </button>
            </div>
        </div>
    </div>

</form>

<script type="text/javascript" charset="utf-8">
    var startPage = function() {
        $('#NP_iptFechaNacimiento').kendoDatePicker({
            format: "dd/MM/yyyy",
            culture: "es-PE",
            label: {
                content: "Fecha Nacimiento",
                floating: true
            },
        });

        $('#NP_frmModificarPersona').ajaxForm({
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    if (data.error.NP_iptLocalidad !== undefined && data.error.NP_iptLocalidad != '') {
                        SetErrMsgMDL('#NP_iptLocalidad', data.error.NP_iptLocalidad);
                        SetErrMDL('#NP_iptLocalidad', false);
                    }
                } else if (data.status == 2) {
                    location.href = '/#personas/listado-persona';
                }
            }
        });

        $("#OA_iptFoto").kendoUpload({
            async: {
                saveUrl: "/personas/wsg/procesos-modificar-persona/cargar-foto/<?= $rsPersona['prs_id'] ?>",
                autoUpload: true
            },
            multiple: false,
            localization: {
                select: "Seleccione foto"
            },
            select: function(e) {
                $.each(e.files, function(index, value) {
                    if (value.extension != '.png' && value.extension != '.jpg' && value
                        .extension != '.jpeg' && value.extension != '.PNG' && value.extension !=
                        '.JPG' && value.extension != '.JPEG') {
                        MainDialog({
                            tipo: 'alert',
                            titulo: 'Advertencia!',
                            contenido: 'Solo se pueden adjuntar imagenes con extensión .png, .jpg y .jpeg',
                            idDialog: '#BP_DialogAlert',
                            botones: {
                                aceptar: {
                                    idAceptar: '#BP_btnDialogAceptar',
                                    click: function() {},
                                }
                            }
                        });
                        e.preventDefault();
                        return false;
                    }
                });
            },
            success: function(e) {
                $('#cntFotoCargada').load('/personas/wsg/procesos-modificar-persona/recargar-foto', {
                    idPersona: '<?= $rsPersona['prs_id'] ?>'
                });
            }
        });
    }
</script>