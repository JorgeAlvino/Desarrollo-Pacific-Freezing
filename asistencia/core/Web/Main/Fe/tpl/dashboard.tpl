<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
    <div class="mdl-cell mdl-cell--1-col"></div>
    <div
        class="mdl-cell mdl-cell--10-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid" id="mainContent">
            {#<div class="mdl-cell mdl-cell--3-col">
      <div class="mdl-list__item mdl-list__item--three-line mdl-layout-info--usuario-_ext">
        <span class="mdl-list__item-primary-content">
        {% if persona['prs_foto_perfil'] == 1 %}
            <i class="material-icons mdl-list__item-avatar"
                style="background: url({{ constant("PRINCIPAL_WEB_ROOT") }}/svc/img/x40/fotoperfil_foto-{{ persona['prs_id'] }}.png) center center;"></i>
            {% else %}
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
            <span>{{ persona['prs_nombres'] }}</span>
            <span
                class="mdl-list__item-text-body">{% if rsPersonaEmpresaArea['ema_id'] != '' %}{{ rsPersonaEmpresaArea['ema_area'] }}<br />{% endif %}{{ rsPersonaEmpresaCargo['emc_cargo'] }}</span>
            </span>
        </div>
    </div>#}
    <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
        <h3>Registro de Asistencia del Personal</h3>
    </div>
    {#<div class="mdl-cell mdl-cell--3-col mdl-typography--text-right">
      <a class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab" href="/main/ws/log-off"><i class="material-icons">exit_to_app</i></a>
    </div>#}

    <div class="mdl-cell mdl-cell--5-col mdl-typography--text-center" id="astMainCntLeft">
        <div class="mdl-cell mdl-cell--12-col mdl-clock-_ext mdl-typography--text-center">
            <div class="mdl-clock--date-_ext" id="Date"></div>
            <div class="mdl-clock--hour-_ext" id="hours">00</div>
            <div class="mdl-clock--point-_ext" id="point">:</div>
            <div class="mdl-clock--hour-_ext" id="min">00</div>
            <div class="mdl-clock--point-_ext" id="point">:</div>
            <div class="mdl-clock--hour-_ext" id="sec">00</div>
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
            <h2 id="cnt_IP_TipoAsistencia">ENTRADA</h2>
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDni">
            <input class="mdl-input-assitant-_ext" name="IP_iptDni" id="IP_iptDni" type="text"
                placeholder="Ingrese DNI">
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptCodigo">
            <input class="mdl-input-assitant-_ext" name="IP_iptCodigo" id="IP_iptCodigo" type="text"
                placeholder="Ingrese Código" disabled="disabled">
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDniCodigo"
            style="display: none;">
            <input class="mdl-input-assitant-_ext" name="IP_iptDniCodigo" id="IP_iptDniCodigo" type="text"
                placeholder="Ingrese DNI/Código" disabled="disabled">
        </div>
        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_msjIngresoSalida">
        </div>
    </div>

    <div class="mdl-cell mdl-cell--7-col" id="astMainCntRight">
        <div class="mdl-cell mdl-cell--12-col">
            <div class="mdl-grid">
                <div class="mdl-cell mdl-cell--6-col">
                    <i class="material-icons mdl-avatar-xlarge-_ext">person</i>
                </div>
                <div class="mdl-cell mdl-cell--6-col">
                    <p>Apellido Paterno:</p>
                    <p><input class="mdl-input-assistant-readonly-empty-_ext" name="" id="IP_iptApellidoPaternoRO"
                            type="text" readonly="readonly" value=""></p>
                    <p>Apellido Materno:</p>
                    <p><input class="mdl-input-assistant-readonly-empty-_ext" name="" id="IP_iptApellidoMaternoRO"
                            type="text" readonly="readonly" value=""></p>
                    <p>Nombres:</p>
                    <p><input class="mdl-input-assistant-readonly-empty-_ext" name="" id="IP_iptNombresRO" type="text"
                            readonly="readonly" value=""></p>
                    <p>DNI:</p>
                    <p><input class="mdl-input-assistant-readonly-empty-_ext" name="" id="IP_iptDniRO" type="text"
                            readonly="readonly" value=""></p>
                </div>
                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                    <p><input class="mdl-input-assistant-status-_ext" name="" id="IP_iptEstadoRO" type="text"
                            readonly="readonly" value=""></p>
                </div>
            </div>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center mdl-cell--bottom">
        <button class="mdl-button-assitant-_ext mdl-button-assitant-active_ext"
            id="btnF5"><small>Entrada</small><br>F5</button>
        <button class="mdl-button-assitant-_ext" id="btnF6"><small>I.Almuerzo</small><br>F6</button>
        <button class="mdl-button-assitant-_ext" id="btnF7"><small>F.Almuerzo</small><br>F7</button>
        <button class="mdl-button-assitant-_ext" id="btnF8"><small>I.Comisión</small><br>F8</button>
        <button class="mdl-button-assitant-_ext" id="btnF9"><small>F.Comisión</small><br>F9</button>
        <button class="mdl-button-assitant-_ext" id="btnF10"><small>Salida</small><br>F10</button>

    </div>
</div>
</div>
</div>

<input type="hidden" name="IP_iptIdPersona" id="IP_iptIdPersona" value="" />
<input type="hidden" name="IP_iptTipoAsistencia" id="IP_iptTipoAsistencia" value="1" />
<textarea name="IP_iptContenidoComision" id="IP_iptContenidoComision" style="display:none;"></textarea>

<script type="text/javascript" charset="utf-8">
    var _astMainCntRight = $('#astMainCntRight').html();

    var _kpF5;
    var _kpF6;
    var _kpF7;
    var _kpF8;
    var _kpF9;
    var _kpF10;

    var startPage = function() {
        //botones();
        $('body').perfectScrollbar();

        onKeyDown();

        $('#IP_iptDni').select();

        var _urlJsonFechaHoraActual = '/main/ws/get-fecha-hora-actual-json';

        iniClock(_urlJsonFechaHoraActual);

        //accion
        $('#IP_iptDni').keypress(function(e) {
            if (e.which == 13) //cuando es ENTER
            {
                getPersonaDNI();
            }
        });

        $('#IP_iptCodigo').keypress(function(e) {
            if (e.which == 13) //cuando es ENTER
            {
                getCodigo();
            }
        });

        $('#IP_iptDniCodigo').keypress(function(e) {
            if (e.which == 13) //cuando es ENTER
            {
                getDniCodigo();
            }
        });

        function getPersonaDNI() {
            var _iptDni = $('#IP_iptDni').val();
            var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();
            var _iptContenidoComision = $('#IP_iptContenidoComision').val();

            $.ajax({
                method: 'POST',
                url: '/main/wsg/procesos-registro-asistencia/get-persona',
                data: {iptDni: _iptDni, iptTipoAsistencia: _iptTipoAsistencia, iptContenidoComision: _iptContenidoComision}        
            }).
            done(function(jsn) {
                if (jsn.status == 2) {
                    $('#astMainCntRight').html(jsn.data.persona_ficha_html);
                    $('#IP_iptIdPersona').val(jsn.data.persona_id);

                    if (jsn.data.persona_tipo_trabajador_id == 2) //obrero
                    {
                        $('#IP_iptDni').prop('disabled', true);
                        $('#IP_iptCodigo').prop('disabled', false);
                        $('#IP_iptCodigo').select();
                    } else {
                        $('#IP_iptDni').prop('disabled', true);
                        $('#cnt_IP_msjIngresoSalida').html('<h3>Registro realizado</h3>');

                        if (_iptTipoAsistencia == 3) {
                            _kpF6 = setInterval(function() { kpF6() }, 2000);
                        } else if (_iptTipoAsistencia == 4) {
                            _kpF7 = setInterval(function() { kpF7() }, 2000);
                        } else {
                            _kpF5 = setInterval(function() { kpF5() }, 2000);
                        }
                    }
                } else if (jsn.status == 1) {
                    //$('#IP_iptDni').focus();
                    $('#IP_iptDni').select();
                    $('#astMainCntRight').html(jsn.data.persona_ficha_html);
                    errorAlert(jsn.error);
                }
            });
        }

        function getCodigo() {
            var _iptCodigo = $('#IP_iptCodigo').val();
            var _iptIdPersona = $('#IP_iptIdPersona').val();
            var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

            $.ajax({
                method: 'POST',
                url: '/main/wsg/procesos-registro-asistencia/get-codigo',
                data: {iptCodigo: _iptCodigo, iptIdPersona: _iptIdPersona, iptTipoAsistencia: _iptTipoAsistencia}
            }).
            done(function(jsn) {
                if (jsn.status == 2) {
                    $('#IP_iptCodigo').prop('disabled', true);
                    $('#cnt_IP_msjIngresoSalida').html('<h3>Registro realizado</h3>');
                    _kpF5 = setInterval(function() { kpF5() }, 2000);
                } else {
                    $('#IP_iptCodigo').select();
                    errorAlert(jsn.error);
                }
            });
        }

        function getDniCodigo() {
            var _iptDniCodigo = $('#IP_iptDniCodigo').val();
            var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

            $.ajax({
                method: 'POST',
                url: '/main/wsg/procesos-registro-asistencia/get-dni-codigo',
                data: {iptDniCodigo: _iptDniCodigo, iptTipoAsistencia: _iptTipoAsistencia}
            }).
            done(function(jsn) {

                if (jsn.status == 2) {
                    $('#IP_iptIdPersona').val(jsn.data.persona_id);
                    $('#IP_iptDniCodigo').prop('disabled', true);
                    $('#astMainCntRight').html(jsn.data.persona_ficha_html);
                    $('#cnt_IP_msjIngresoSalida').html('<h3>Registro realizado</h3>');
                    _kpF10 = setInterval(function() { kpF10() }, 2000);
                } else {
                    $('#IP_iptDniCodigo').select();
                    errorAlert(jsn.error);
                }
            });
        }

        function setPersonaCodigo() {
            var _iptIdPersona = $('#IP_iptIdPersona').val();
            var _iptCodigo = $('#IP_iptCodigo').val();
        }

        function kpF5() {
            clearInterval(_kpF5);

            $('#cnt_IP_TipoAsistencia').html('ENTRADA');
            $('#cnt_IP_msjIngresoSalida').html('');
            $('#IP_iptTipoAsistencia').val('1');
            $('#cnt_IP_iptDni').show();
            $('#cnt_IP_iptCodigo').show();
            $('#cnt_IP_iptDniCodigo').hide();
            $('#astMainCntRight').html(_astMainCntRight);
            $('#IP_iptDni').val('');
            $('#IP_iptDni').prop('disabled', false);
            $('#IP_iptDni').select();
            $('#IP_iptCodigo').val('');
            $('#IP_iptCodigo').prop('disabled', true);

            $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
            $('#btnF5').addClass('mdl-button-assitant-active_ext');
        }

        function kpF6() {
            clearInterval(_kpF6);

            $('#cnt_IP_TipoAsistencia').html('INICIO ALMUERZO');
            $('#cnt_IP_msjIngresoSalida').html('');
            $('#IP_iptTipoAsistencia').val('3');
            $('#cnt_IP_iptDni').show();
            $('#cnt_IP_iptCodigo').hide();
            $('#cnt_IP_iptDniCodigo').hide();
            $('#astMainCntRight').html(_astMainCntRight);
            $('#IP_iptDni').val('');
            $('#IP_iptDni').prop('disabled', false);
            $('#IP_iptDni').select();
            $('#IP_iptCodigo').val('');
            $('#IP_iptCodigo').prop('disabled', true);
            $('#cnt_IP_iptDniCodigo').val('');
            $('#cnt_IP_iptDniCodigo').prop('disabled', true);

            $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
            $('#btnF6').addClass('mdl-button-assitant-active_ext');
        }

        function kpF7() {
            clearInterval(_kpF7);

            $('#cnt_IP_TipoAsistencia').html('FIN ALMUERZO');
            $('#cnt_IP_msjIngresoSalida').html('');
            $('#IP_iptTipoAsistencia').val('4');
            $('#cnt_IP_iptDni').show();
            $('#cnt_IP_iptCodigo').hide();
            $('#cnt_IP_iptDniCodigo').hide();
            $('#astMainCntRight').html(_astMainCntRight);
            $('#IP_iptDni').val('');
            $('#IP_iptDni').prop('disabled', false);
            $('#IP_iptDni').select();
            $('#IP_iptCodigo').val('');
            $('#IP_iptCodigo').prop('disabled', true);
            $('#cnt_IP_iptDniCodigo').val('');
            $('#cnt_IP_iptDniCodigo').prop('disabled', true);

            $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
            $('#btnF7').addClass('mdl-button-assitant-active_ext');
        }

        function kpF8() {
            clearInterval(_kpF8);

            $('#cnt_IP_TipoAsistencia').html('INICIO COMISIÓN');
            $('#cnt_IP_msjIngresoSalida').html('');
            $('#IP_iptTipoAsistencia').val('5');
            $('#cnt_IP_iptDni').show();
            $('#cnt_IP_iptCodigo').hide();
            $('#cnt_IP_iptDniCodigo').hide();
            $('#astMainCntRight').html(_astMainCntRight);
            $('#IP_iptDni').val('');
            $('#IP_iptDni').prop('disabled', false);
            $('#IP_iptDni').select();
            $('#IP_iptCodigo').val('');
            $('#IP_iptCodigo').prop('disabled', true);
            $('#cnt_IP_iptDniCodigo').val('');
            $('#cnt_IP_iptDniCodigo').prop('disabled', true);

            $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
            $('#btnF8').addClass('mdl-button-assitant-active_ext');
            winPrompt();
        }

        function kpF9() {
            clearInterval(_kpF9);

            $('#cnt_IP_TipoAsistencia').html('FIN COMISIÓN');
            $('#cnt_IP_msjIngresoSalida').html('');
            $('#IP_iptTipoAsistencia').val('6');
            $('#cnt_IP_iptDni').show();
            $('#cnt_IP_iptCodigo').hide();
            $('#cnt_IP_iptDniCodigo').hide();
            $('#astMainCntRight').html(_astMainCntRight);
            $('#IP_iptDni').val('');
            $('#IP_iptDni').prop('disabled', false);
            $('#IP_iptDni').select();
            $('#IP_iptCodigo').val('');
            $('#IP_iptCodigo').prop('disabled', true);
            $('#cnt_IP_iptDniCodigo').val('');
            $('#cnt_IP_iptDniCodigo').prop('disabled', true);

            $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
            $('#btnF9').addClass('mdl-button-assitant-active_ext');
        }

        function kpF10() {
            clearInterval(_kpF10);

            $('#cnt_IP_TipoAsistencia').html('SALIDA');
            $('#cnt_IP_msjIngresoSalida').html('');
            $('#IP_iptTipoAsistencia').val('2');
            $('#cnt_IP_iptDni').hide();
            $('#cnt_IP_iptCodigo').hide();
            $('#cnt_IP_iptDniCodigo').show();
            $('#IP_iptDniCodigo').val('');
            $('#IP_iptDniCodigo').prop('disabled', false);
            $('#IP_iptDniCodigo').select();
            $('#astMainCntRight').html(_astMainCntRight);

            $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
            $('#btnF10').addClass('mdl-button-assitant-active_ext');
        }

        function onKeyDown() {
            var elements = ["f5", "f6", "f7", "f8", "f9", "f10"];

            // the fetching...
            $.each(elements, function(i, e) { // i is element index. e is element as text.
                // Binding keys
                //$(document).bind('keydown', elements[i], function assets() {
                $(document).bind('keydown', elements[i], function() {
                    /*kpF5();
                    kpF6();
                    kpF7();
                    kpF8();
                    kpF9();
                    kpF10();*/
                    eval('kp' + elements[i].toUpperCase() + '()');
                    return false;
                });
                $('#IP_iptDni, #IP_iptCodigo, #IP_iptDniCodigo').bind('keydown', elements[i], function() {
                    /*kpF5();
                    kpF6();
                    kpF7();
                    kpF8();
                    kpF9();
                    kpF10();*/
                    eval('kp' + elements[i].toUpperCase() + '()');
                    return false;
                });
            });



            /*$(document).bind('keydown', 'f5', function(){        
            kpF5();
            return false;
            });
            $('#IP_iptDni').bind('keydown', 'f5', function(){        
            kpF5();
            return false;
            });
            $('#IP_iptCodigo').bind('keydown', 'f5', function(){        
            kpF5();
            return false;
            });
            $('#IP_iptDniCodigo').bind('keydown', 'f5', function(){        
            kpF5();
            return false;
            });

            $(document).bind('keydown', 'f6', function(){
            kpF6();
            return false;
            });
            $('#IP_iptDni').bind('keydown', 'f6', function(){
            kpF6();
            return false;
            });
            $('#IP_iptCodigo').bind('keydown', 'f6', function(){
            kpF6();
            return false;
            });
            $('#IP_iptDniCodigo').bind('keydown', 'f6', function(){
            kpF6();
            return false;
            });

            $(document).bind('keydown', 'f7', function(){
            kpF7();
            return false;
            });
            $('#IP_iptDni').bind('keydown', 'f7', function(){
            kpF7();
            return false;
            });
            $('#IP_iptCodigo').bind('keydown', 'f7', function(){
            kpF7();
            return false;
            });
            $('#IP_iptDniCodigo').bind('keydown', 'f7', function(){
            kpF7();
            return false;
            });

            $(document).bind('keydown', 'f10', function(){        
            kpF10();
            return false;
            });
            $('#IP_iptDni').bind('keydown', 'f10', function(){        
            kpF10();
            return false;
            });
            $('#IP_iptCodigo').bind('keydown', 'f10', function(){        
            kpF10();
            return false;
            });
            $('#IP_iptDniCodigo').bind('keydown', 'f10', function(){        
            kpF10();
            return false;
            });*/
        }

        function errorAlert(msjError) {
            MainDialog({
                tipo: 'alert',
                titulo: 'Advertencia!',
                contenido: msjError,
                idDialog: '#BP_DialogAlert',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogAceptar'
                    }
                }
            });
        }

        function winPrompt() {
            MainDialog({
                tipo: 'prompt',
                titulo: 'Contendido multiple',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/main/ws/contenido-comision/',
                    //datos: {idProducto: 8259, idColaborador: 0},          
                    success: function() {
                        UpdateMDL();
                        $('#AS_iptContenidoComision').select();
                    },
                    frmAjx: {
                        idFrm: '#AS_frmConfiguracionContenidoComision',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.AS_iptContenidoComision !== undefined || data.error
                                    .AS_iptContenidoComision != '') {
                                    SetErrMDL('#AS_iptContenidoComision', false);
                                    $('#msj_AS_iptContenidoComision').html(data.error
                                        .AS_iptContenidoComision);
                                    $('#AS_iptContenidoComision').select();
                                }
                            }
                            if (data.status == 2) {
                                $('#IP_iptContenidoComision').val(data.data);
                            }
                        }
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        click: function() {}
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar',
                        click: function() {
                            kpF5();
                        }
                    }
                }
            });
        }

        /*function botones()
        {
        $('#btnF5').click(function(e){
        e.preventDefault();
        kpF5();
        })
        $('#btnF6').click(function(e){
        e.preventDefault();
        kpF6();
        })
        $('#btnF7').click(function(e){
        e.preventDefault();
        kpF7();
        })
        $('#btnF10').click(function(e){
        e.preventDefault();
        kpF10();
        })
        }*/
    }
</script>