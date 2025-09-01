<form class="mdl-grid" name="VF_frmFinalizarFondo" id="VF_frmFinalizarFondo" action="/fondos/wsg/procesos-modificar-fondo/finalizar-fondo" method="POST">
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input type="hidden" name="VF_idFondo" id="VF_idFondo" value="{{idFondo}}">
            <input type="hidden" name="VF_accion" id="VF_accion" value="{{entregarDinero}}">
            {% if entregarDinero %}
                <div class="mdl-grid">    
                    <span>El fondo presenta un excedente respecto al monto solicitado. Deberá subir la constancia que sustente la devolución/reembolso del efectivo.
                    <br>
                    Este fondo habrá terminado su flujo y se marcará como <strong>FINALIZADO</strong>. ¿Desea continuar?</span>
                </div>
                {#<input type="text" name="VF_observacionArchivo" id="VF_observacionArchivo" class="mdl-textfield__input">#}
                <div class="mdl-grid">
                    <div class="mdl-cell mdl-cell--6-col">
                        <input type="file" name="VF_inputArchivo" id="VF_inputArchivo" data-role="upload">
                    </div>
                    <div class="mdl-cell mdl-cell--6-col">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <textarea class="mdl-textfield__input" type="text" rows= "2"  name="VF_observacionArchivo" id="VF_observacionArchivo" ></textarea>
                            <label class="mdl-textfield__label" for="VF_observacionArchivo">Observaciones</label>
                        </div>
                    </div>
                </div>
                <script>
                    $("#VF_inputArchivo").kendoUpload({
                        async:{
                            saveUrl: "/fondos/wsg/procesos-modificar-fondo/cargar-devolucion/",
                            removeUrl: "/fondos/wsg/procesos-modificar-fondo/remover-devolucion/",
                            autoUpload: true
                        },
                        multiple: false,
                        showFileList: true,
                        localization: {
                            select: "Subir constancia"
                        },
                        select: function(e) {
                            $.each(e.files, function(index,value) {
                                if (value.extension != '.pdf' && value.extension != '.PDF' && value.extension != '.png' && value.extension != '.PNG' &&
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
                        success: function (e) {
                            if (e.operation == 'upload') {
                                if(e.response.status==1){
                                    alert("Solo puede subir un máximo de 3MB en archivos.");
                                }
                            } else if(e.operation == 'remove') {
                            }
                        }
                    });
                </script>
            {% else %}
                Está por marcar como COMPLETADO el fondo. Ya no podrá realizar más acciones después de esto. ¿Desea continuar?
            {% endif %}
            <div class="mdl-grid">
                <label>
                    <input type="checkbox" name="VF_casillaVerificacion" id="VF_casillaVerificacion">
                    Acepto haber leído las indicaciones y que esta acción ya no podrá ser revertida.
                </label>
            </div>
        </div>
    </div>
</form>