<form class="mdl-grid" name="LF_frmFormatearFondo" id="LF_frmFormatearFondo"
    action="/fondos/wsg/procesos-listado-fondos/formatear-fondo" method="POST">

    <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input type="hidden" name="LF_idFondo" id="LF_idFondo" value="{{idFondo}}" />
            <textarea class="mdl-textfield__input" type="text" rows="3" name="LF_motivo" id="LF_motivo"></textarea>
            <label class="mdl-textfield__label" for="LF_motivo">Motivo</label>
            <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>

        {% if devolverDinero %}
        <div class="mdl-cell mdl-cell--6-col">
            <input type="file" name="VF_inputArchivo" id="VF_inputArchivo" data-role="upload">
        </div>
        <script>
            $('#VF_inputArchivo').kendoUpload({
                async: {
                    saveUrl: '/fondos/wsg/procesos-modificar-fondo/cargar-devolucion/',
                    removeUrl: '/fondos/wsg/procesos-modificar-fondo/remover-devolucion/',
                    autoUpload: true
                },
                multiple: false,
                showFileList: true,
                localization: {
                    select: 'Subir constancia'
                },
                select: function(e) {
                    $.each(e.files, function(index, value) {
                        if (value.extension != '.pdf' && value.extension != '.PDF' && value
                            .extension !=
                            '.png' && value.extension != '.PNG' &&
                            value.extension != '.jpg' && value.extension != '.JPG') {
                            MainDialog({
                                tipo: 'alert',
                                titulo: 'Advertencia!',
                                contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .png, .jpg, .docx o .xlsx',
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
                    if (e.operation == 'upload') {
                        if (e.response.status == 1) {
                            alert('Solo puede subir un máximo de 3MB en archivos.');
                        }
                    } else if (e.operation == 'remove') {}
                }
            });
        </script>
        {% endif %}
    </div>
</form>