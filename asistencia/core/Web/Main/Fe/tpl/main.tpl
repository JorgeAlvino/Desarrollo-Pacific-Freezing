<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--1-col"></div>
    <div
        class="mdl-cell mdl-cell--10-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid" id="mainContent">
            <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                <h3>Registro de Asistencia del Personal</h3>
            </div>

            <div class="mdl-cell mdl-cell--5-col mdl-typography--text-center" id="astMainCntLeft"
                style="min-height: 500px;">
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
                    <input class="mdl-input-assitant-_ext" name="IP_iptDni" id="IP_iptDni" type="password"
                        placeholder="Ingrese DNI/Autogenerado">
                </div>
                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptCodigo">
                    <input class="mdl-input-assitant-_ext" name="IP_iptCodigo" id="IP_iptCodigo" type="password"
                        placeholder="Ingrese Código" disabled="disabled">
                </div>
                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDniCodigo"
                    style="display: none;">
                    <input class="mdl-input-assitant-_ext" name="IP_iptDniCodigo" id="IP_iptDniCodigo" type="password"
                        placeholder="Ingrese DNI/Código" disabled="disabled">
                </div>

                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center"
                    id="cnt_IP_iptCodigoRegulacionPersona" style="display: none;">
                    <input class="mdl-input-assitant-_ext" name="IP_iptCodigoRegulacionPersona"
                        id="IP_iptCodigoRegulacionPersona" type="password" placeholder="D/A Personal">
                </div>

                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center"
                    id="cnt_IP_iptCodigoRegulacionPersonaAutorizado" style="display: none;">
                    <input class="mdl-input-assitant-_ext" name="IP_iptCodigoRegulacionPersonaAutorizado"
                        id="IP_iptCodigoRegulacionPersonaAutorizado" type="password" placeholder="D/A Autorizador"
                        disabled="disabled">
                </div>

                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDniCodigoConsulta"
                    style="display: none;">
                    <input class="mdl-input-assitant-_ext" name="IP_iptDniCodigoConsulta" id="IP_iptDniCodigoConsulta"
                        type="password" placeholder="Ingrese DNI/Código" disabled="disabled">
                </div>

                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDniLiberarMotivo"
                    style="display: none;">
                    <div class="mdl-grid">
                        <div class="mdl-cell mdl-cell--6-col">
                            <input style="border: 0px; width: 100%; height: 2em;" type="radio"
                                name="IP_iptDniLiberarMotivo" id="IP_iptDniLiberarMotivo_1" value="1" checked="checked">
                            Por perdida
                        </div>
                        <div class="mdl-cell mdl-cell--6-col">
                            <input style="border: 0px; width: 100%; height: 2em;" type="radio"
                                name="IP_iptDniLiberarMotivo" id="IP_iptDniLiberarMotivo_2" value="2"> Falla de lectura
                        </div>
                    </div>
                </div>

                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDniLiberar"
                    style="display: none;">
                    <input class="mdl-input-assitant-_ext" name="IP_iptDniLiberar" id="IP_iptDniLiberar" type="text"
                        placeholder="Ingrese DNI personal">
                </div>

                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center"
                    id="cnt_IP_iptCodigoLiberarPersonaAutorizado" style="display: none;">
                    <input class="mdl-input-assitant-_ext" name="IP_iptCodigoLiberarPersonaAutorizado"
                        id="IP_iptCodigoLiberarPersonaAutorizado" type="password" placeholder="D/A Autorizador"
                        disabled="disabled">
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
                            <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptApellidoPaternoRO">&nbsp;</p>
                            <p>Apellido Materno:</p>
                            <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptApellidoMaternoRO">&nbsp;</p>
                            <p>Nombres:</p>
                            <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptNombresRO">&nbsp;</p>
                            <p>DNI:</p>
                            <p class="mdl-input-assistant-readonly-empty-_ext" id="IP_iptDniRO">&nbsp;</p>
                        </div>
                        <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                            <p class="mdl-input-assistant-status-_ext" id="IP_iptEstadoRO">&nbsp;</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col mdl-typography--text-left mdl-cell--bottom">
                <button class="mdl-button-assitant-_ext" id="btnF2"><small>Consultas</small><br>F2</button>
                <button class="mdl-button-assitant-_ext" id="btnF4"><small>Liberar</small><br>F4</button>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-typography--text-center mdl-cell--bottom">
                <button class="mdl-button-assitant-_ext mdl-button-assitant-active_ext"
                    id="btnF5"><small>Entrada</small><br>F5</button>
                <button class="mdl-button-assitant-_ext" id="btnF6"><small>I.Almuerzo</small><br>F6</button>
                <button class="mdl-button-assitant-_ext" id="btnF7"><small>F.Almuerzo</small><br>F7</button>
                <button class="mdl-button-assitant-_ext" id="btnF8"><small>Salida</small><br>F8</button>

            </div>
            <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--bottom">
                <button class="mdl-button-assitant-_ext" id="btnF9"><small>Rg.Entrada</small><br>F9</button>
                <button class="mdl-button-assitant-_ext" id="btnF10"><small>Rg.Salida</small><br>F10</button>
            </div>
            <div class="mdl-cell mdl-cell--10-col" id="cntLog" style="font-size: 10px; color: #CECECE;">log:</div>
            <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right" style="font-size: 10px; color: #CECECE;"><a
                    href="/main/main/{{ keylocalidad }}">reload</a></div>
        </div>
    </div>
</div>

<input type="hidden" name="IP_iptIdPersona" id="IP_iptIdPersona" value="" />
<input type="hidden" name="IP_iptTipoAsistencia" id="IP_iptTipoAsistencia" value="1" />
<textarea name="IP_iptContenidoComision" id="IP_iptContenidoComision" style="display:none;"></textarea>

<script type="text/javascript" charset="utf-8">
    var _ipLocal = '{{ ipLocal }}';

    var _keyLocalidad = '{{ keylocalidad }}';

    var _astMainCntRight = $('#astMainCntRight').html();

    var _astMaincntRightRegulacion = $.get('/main/ws/get-main-content-right-regulacion');
    var _astMaincntRightConsulta = $.get('/main/ws/get-main-content-right-consulta');
    var _astMaincntRightLiberacionCodigo = $.get('/main/ws/get-main-content-right-liberacion-codigo');

    var _kpF2;
    var _kpF4;
    var _kpF5;
    var _kpF6;
    var _kpF7;
    var _kpF8;
    var _kpF9;
    var _kpF10;

    //botones();
    $('body').perfectScrollbar();

    onKeyDown();

    var _urlJsonFechaHoraActual = '/main/ws/get-fecha-hora-actual-json';

    iniClock(_urlJsonFechaHoraActual);

    //accion
    $('#IP_iptDni').keypress(function(e) {
        if (e.which == 13) { //cuando es ENTER
            getPersonaDNI();
        }
    });

    $('#IP_iptCodigo').keypress(function(e) {
        if (e.which == 13) { //cuando es ENTER
            getCodigo();
        }
    });

    $('#IP_iptDniCodigo').keypress(function(e) {
        if (e.which == 13) { //cuando es ENTER
            getDniCodigo();
        }
    });

    $('#IP_iptCodigoRegulacionPersona').keypress(function(e) {
        if (e.which == 13) //cuando es ENTER
        {
            getPersonaRegularizar();
        }
    });

    $('#IP_iptCodigoRegulacionPersonaAutorizado').keypress(function(e) {
        if (e.which == 13) //cuando es ENTER
        {
            getPersonaAutorizar();
        }
    });

    $('#IP_iptDniCodigoConsulta').keypress(function(e) {
        if (e.which == 13) //cuando es ENTER
        {
            getPersonaConsultar();
        }
    });

    $("input[name='IP_iptDniLiberarMotivo']").click(function(e) {
        if ($(this).prop('checked')) {
            $('#IP_iptDniLiberar').select();
        }
    });

    $('#IP_iptDniLiberar').keypress(function(e) {
        if (e.which == 13) //cuando es ENTER
        {
            getPersonaDniLiberar();
        }
    });

    $('#IP_iptCodigoLiberarPersonaAutorizado').keypress(function(e) {
        if (e.which == 13) //cuando es ENTER
        {
            getPersonaLiberarAutorizar();
        }
    });


    function getPersonaDNI() {
        var _iptDni = $('#IP_iptDni').val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();
        var _iptContenidoComision = $('#IP_iptContenidoComision').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-registro-asistencia/get-persona',
            data: {
                iptDni: _iptDni,
                iptTipoAsistencia: _iptTipoAsistencia,
                iptContenidoComision: _iptContenidoComision,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {

            viewLog(jsn);

            if (jsn.status == 2) {
                $('#astMainCntRight').html(jsn.data.persona_ficha_html);
                $('#IP_iptIdPersona').val(jsn.data.persona_id);

                if (jsn.data.persona_tipo_trabajador_id == 2 || jsn.data.persona_tipo_trabajador_id == 19 ||
                    jsn.data.persona_tipo_trabajador_id == 39 || jsn.data.persona_tipo_trabajador_id == 57 ||
                    jsn.data.persona_tipo_trabajador_id == 67 || jsn.data.persona_tipo_trabajador_id == 85 ||
                    jsn.data.persona_tipo_trabajador_id == 95 || jsn.data.persona_tipo_trabajador_id == 113 ||
                    jsn.data.persona_tipo_trabajador_id == 122 || jsn.data.persona_tipo_trabajador_id == 140 ||
                    jsn.data.persona_tipo_trabajador_id == 150 || jsn.data.persona_tipo_trabajador_id == 177 || jsn.data.persona_tipo_trabajador_id == 179 ) 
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
                //$('#astMainCntRight').html(jsn.data.persona_ficha_html);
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
            data: {
                iptCodigo: _iptCodigo,
                iptIdPersona: _iptIdPersona,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {

            viewLog(jsn);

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
            data: {
                iptDniCodigo: _iptDniCodigo,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {

            viewLog(jsn);

            if (jsn.status == 2) {
                $('#IP_iptIdPersona').val(jsn.data.persona_id);
                $('#IP_iptDniCodigo').prop('disabled', true);
                $('#astMainCntRight').html(jsn.data.persona_ficha_html);
                $('#cnt_IP_msjIngresoSalida').html('<h3>Registro realizado</h3>');
                _kpF5 = setInterval(function() { kpF5() }, 2000);
            } else {
                $('#IP_iptDniCodigo').select();
                errorAlert(jsn.error, true);
            }
        });
    }

    function setPersonaCodigo() {
        var _iptIdPersona = $('#IP_iptIdPersona').val();
        var _iptCodigo = $('#IP_iptCodigo').val();
    }

    //para regularizacion
    function getPersonaRegularizar() {
        var _iptCodigoRegulacionPersona = $('#IP_iptCodigoRegulacionPersona').val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-registro-asistencia/get-persona-regularizar',
            data: {
                iptCodigoRegulacionPersona: _iptCodigoRegulacionPersona,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad


            }
        }).
        done(function(jsn) {
            viewLog(jsn);

            if (jsn.data !== false) {
                $('#IP_iptApellidoPaternoRPE').html(jsn.data.persona_apellido_paterno);
                $('#IP_iptApellidoPaternoRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptApellidoMaternoRPE').html(jsn.data.persona_apellido_materno);
                $('#IP_iptApellidoMaternoRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptNombresRPE').html(jsn.data.persona_nombre);
                $('#IP_iptNombresRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptDniRPE').html(jsn.data.persona_dni);
                $('#IP_iptDniRPE').addClass('mdl-input-small-assistant-readonly-_ext');

                if (jsn.data.persona_foto == 1) {
                    $('#IP_cntAvatarRPE').html(jsn.data.persona_html_img_foto_perfil);
                }
            }

            if (jsn.status == 2) {
                $('#IP_iptCodigoRegulacionPersona').prop('disabled', true);
                $('#IP_iptCodigoRegulacionPersonaAutorizado').val('');
                $('#IP_iptCodigoRegulacionPersonaAutorizado').prop('disabled', false);
                $('#IP_iptCodigoRegulacionPersonaAutorizado').select();
            } else {
                $('#IP_iptCodigoRegulacionPersona').select();
                errorAlert(jsn.error, false);
            }
        });
    }

    //para regularizacion autorización
    function getPersonaAutorizar() {
        var _iptCodigoRegulacionPersonaAutorizado = $('#IP_iptCodigoRegulacionPersonaAutorizado').val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-registro-asistencia/get-persona-autorizar',
            data: {
                iptCodigoRegulacionPersonaAutorizado: _iptCodigoRegulacionPersonaAutorizado,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).
        done(function(jsn) {
            viewLog(jsn);

            if (jsn.data !== false) {
                $('#IP_iptApellidoPaternoRPEA').html(jsn.data.persona_apellido_paterno);
                $('#IP_iptApellidoPaternoRPEA').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptApellidoMaternoRPEA').html(jsn.data.persona_apellido_materno);
                $('#IP_iptApellidoMaternoRPEA').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptNombresRPEA').html(jsn.data.persona_nombre);
                $('#IP_iptNombresRPEA').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptDniRPEA').html(jsn.data.persona_dni);
                $('#IP_iptDniRPEA').addClass('mdl-input-small-assistant-readonly-_ext');

                if (jsn.data.persona_foto == 1) {
                    $('#IP_cntAvatarRPEA').html(jsn.data.persona_html_img_foto_perfil);
                }
            }

            if (jsn.status == 2) {
                $('#IP_iptCodigoRegulacionPersonaAutorizado').prop('disabled', true);
                $('#cnt_IP_msjIngresoSalida').html('<h3>Salida regularizada</h3>');
                _kpF5 = setInterval(function() { kpF5() }, 2000);
            } else {
                $('#IP_iptCodigoRegulacionPersonaAutorizado').select();
                errorAlert(jsn.error, false);
            }
        });
    }

    function getPersonaConsultar() {
        var _iptDniCodigoConsulta = $('#IP_iptDniCodigoConsulta').val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-registro-asistencia/get-persona-consultar',
            data: {
                iptDniCodigoConsulta: _iptDniCodigoConsulta,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).
        done(function(jsn) {
            viewLog(jsn);

            if (jsn.data !== false) {
                $('#IP_iptApellidoPaternoCLP').html(jsn.data.persona_apellido_paterno);
                $('#IP_iptApellidoPaternoCLP').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptApellidoMaternoCLP').html(jsn.data.persona_apellido_materno);
                $('#IP_iptApellidoMaternoCLP').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptNombresCLP').html(jsn.data.persona_nombre);
                $('#IP_iptNombresCLP').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptDniCLP').html(jsn.data.persona_dni);
                $('#IP_iptDniCLP').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_cntAvatarCLP').html(jsn.data.persona_html_img_foto_perfil);
            }

            if (jsn.status == 2) {
                $('#IP_iptDniCodigoConsulta').select();
                $('#IP_cntIformacionCLP').html(jsn.info);
                $('#IP_cntIformacionCLP').addClass('mdl-content-assistant-consulta-resumen');
                //_kpF5 = setInterval(function(){ kpF5() }, 2000);
            } else {
                $('#IP_iptDniCodigoConsulta').select();
                errorAlert(jsn.error, false);
            }
        });
    }

    function getPersonaDniLiberar() {
        var _iptDniLiberar = $('#IP_iptDniLiberar').val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-registro-asistencia/get-persona-dni-liberar',
            data: {
                iptDniLiberar: _iptDniLiberar,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).
        done(function(jsn) {
            viewLog(jsn);

            if (jsn.data !== false) {
                $('#IP_iptApellidoPaternoRPE').html(jsn.data.persona_apellido_paterno);
                $('#IP_iptApellidoPaternoRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptApellidoMaternoRPE').html(jsn.data.persona_apellido_materno);
                $('#IP_iptApellidoMaternoRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptNombresRPE').html(jsn.data.persona_nombre);
                $('#IP_iptNombresRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptDniRPE').html(jsn.data.persona_dni);
                $('#IP_iptDniRPE').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_cntAvatarRPE').html(jsn.data.persona_html_img_foto_perfil);
            }

            if (jsn.status == 2) {
                $('#IP_iptDniLiberar').prop('disabled', true);
                $('#IP_iptCodigoLiberarPersonaAutorizado').val('');
                $('#IP_iptCodigoLiberarPersonaAutorizado').prop('disabled', false);
                $('#IP_iptCodigoLiberarPersonaAutorizado').select();
            } else {
                $('#IP_iptDniLiberar').select();
                errorAlert(jsn.error, false);
            }
        });
    }

    function getPersonaLiberarAutorizar() {
        var _iptCodigoLiberarPersonaAutorizado = $('#IP_iptCodigoLiberarPersonaAutorizado').val();
        var _iptDniLiberarMotivo = $("input[name='IP_iptDniLiberarMotivo']:checked").val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-registro-asistencia/get-persona-liberar-codigo-autorizar',
            data: {
                iptCodigoLiberarPersonaAutorizado: _iptCodigoLiberarPersonaAutorizado,
                iptDniLiberarMotivo: _iptDniLiberarMotivo,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad
            }
        }).
        done(function(jsn) {
            viewLog(jsn);

            if (jsn.data !== false) {
                $('#IP_iptApellidoPaternoRPEA').html(jsn.data.persona_apellido_paterno);
                $('#IP_iptApellidoPaternoRPEA').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptApellidoMaternoRPEA').html(jsn.data.persona_apellido_materno);
                $('#IP_iptApellidoMaternoRPEA').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptNombresRPEA').html(jsn.data.persona_nombre);
                $('#IP_iptNombresRPEA').addClass('mdl-input-small-assistant-readonly-_ext');
                $('#IP_iptDniRPEA').html(jsn.data.persona_dni);
                $('#IP_iptDniRPEA').addClass('mdl-input-small-assistant-readonly-_ext');

                if (jsn.data.persona_foto == 1) {
                    $('#IP_cntAvatarRPEA').html(jsn.data.persona_html_img_foto_perfil);
                }
            }

            if (jsn.status == 2) {
                $('#IP_iptCodigoLiberarPersonaAutorizado').prop('disabled', true);
                $('#cnt_IP_msjIngresoSalida').html('<h3>Código liberado</h3>');
                _kpF5 = setInterval(function() { kpF5() }, 2000);
            } else {
                $('#IP_iptCodigoLiberarPersonaAutorizado').select();
                errorAlert(jsn.error, false);
            }
        });
    }


    function kpF2() {
        clearInterval(_kpF2);

        $('#cnt_IP_TipoAsistencia').html('CONSULTA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('9');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').hide();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').hide();
        $('#cnt_IP_iptDniCodigoConsulta').show();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
        $('#astMainCntRight').html(_astMaincntRightConsulta.responseText);
        $('#IP_iptDniCodigoConsulta').val('');
        $('#IP_iptDniCodigoConsulta').prop('disabled', false);
        $('#IP_iptDniCodigoConsulta').select();

        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF2').addClass('mdl-button-assitant-active_ext');
    }

    function kpF4() {
        clearInterval(_kpF4);

        $('#cnt_IP_TipoAsistencia').html('LIBERAR CÓDIGO');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('10');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').hide();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').hide();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').show();
        $('#cnt_IP_iptDniLiberarMotivo').show();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').show();
        $('#astMainCntRight').html(_astMaincntRightLiberacionCodigo.responseText);
        $('#IP_iptDniLiberar').val('');
        $('#IP_iptDniLiberar').prop('disabled', false);
        $('#IP_iptDniLiberar').select();
        $('#IP_iptCodigoLiberarPersonaAutorizado').val('');
        $('#IP_iptCodigoLiberarPersonaAutorizado').prop('disabled', true);

        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF4').addClass('mdl-button-assitant-active_ext');
    }

    function kpF5() {
        clearInterval(_kpF5);

        $('#cnt_IP_TipoAsistencia').html('ENTRADA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('1');
        $('#cnt_IP_iptDni').show();
        $('#cnt_IP_iptCodigo').show();
        $('#cnt_IP_iptDniCodigo').hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').hide();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').hide();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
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
        $('#cnt_IP_iptCodigoRegulacionPersona').hide();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').hide();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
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
        $('#cnt_IP_iptCodigoRegulacionPersona').hide();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').hide();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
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

    /*function kpF8()
    {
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

    function kpF9()
    {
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
    }*/

    function kpF8() //cambiado de kpF10
    {
        clearInterval(_kpF8);

        $('#cnt_IP_TipoAsistencia').html('SALIDA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('2');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').show();
        $('#cnt_IP_iptCodigoRegulacionPersona').hide();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').hide();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
        $('#IP_iptDniCodigo').val('');
        $('#IP_iptDniCodigo').prop('disabled', false);
        $('#IP_iptDniCodigo').select();
        $('#astMainCntRight').html(_astMainCntRight);

        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF8').addClass('mdl-button-assitant-active_ext');
    }

    function kpF9() {
        clearInterval(_kpF9);

        $('#cnt_IP_TipoAsistencia').html('REGULARIZACIÓN ENTRADA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('7');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').show();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').show();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
        $('#IP_iptCodigoRegulacionPersona').val('');
        $('#IP_iptCodigoRegulacionPersona').prop('disabled', false);
        $('#IP_iptCodigoRegulacionPersona').select();
        $('#IP_iptCodigoRegulacionPersonaAutorizado').val('');
        $('#IP_iptCodigoRegulacionPersonaAutorizado').prop('disabled', true);
        $('#astMainCntRight').html(_astMaincntRightRegulacion.responseText);

        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF9').addClass('mdl-button-assitant-active_ext');
    }

    function kpF10() {
        clearInterval(_kpF10);

        $('#cnt_IP_TipoAsistencia').html('REGULARIZACIÓN SALIDA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('8');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').show();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').show();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
        $('#IP_iptCodigoRegulacionPersona').val('');
        $('#IP_iptCodigoRegulacionPersona').prop('disabled', false);
        $('#IP_iptCodigoRegulacionPersona').select();
        $('#IP_iptCodigoRegulacionPersonaAutorizado').val('');
        $('#IP_iptCodigoRegulacionPersonaAutorizado').prop('disabled', true);
        $('#astMainCntRight').html(_astMaincntRightRegulacion.responseText);

        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF10').addClass('mdl-button-assitant-active_ext');
    }

    function onKeyDown() {
        //var elements = ["f5","f6","f7","f8","f9","f10"];
        var elements = ["f2", "f4", "f5", "f6", "f7", "f8", "f9", "f10"];

        // the fetching...
        $.each(elements, function(i, e) { // i is element index. e is element as text.
            // Binding keys
            //$(document).bind('keydown', elements[i], function assets() {
            $(document).bind('keydown', elements[i], function() {

                eval('kp' + elements[i].toUpperCase() + '()');
                return false;
            });
            $('#IP_iptDni, #IP_iptCodigo, #IP_iptDniCodigo, #IP_iptCodigoRegulacionPersona, #IP_iptCodigoRegulacionPersonaAutorizado, #IP_iptDniLiberar, #IP_iptDniCodigoConsulta, #IP_iptDniLiberarMotivo_1, IP_iptDniLiberarMotivo_2, #IP_iptCodigoLiberarPersonaAutorizado')
                .bind('keydown', elements[i], function() {

                    eval('kp' + elements[i].toUpperCase() + '()');
                    return false;
                });
        });

        var reservedElements = ["f1", "f3", "f11", "f12",
            "Ctrl+a", "Ctrl+b", "Ctrl+c", "Ctrl+d", "Ctrl+e", "Ctrl+f", "Ctrl+g", "Ctrl+h", "Ctrl+i", "Ctrl+j",
            "Ctrl+k", "Ctrl+l", "Ctrl+m",
            "Ctrl+n", "Ctrl+o", "Ctrl+p", "Ctrl+q", "Ctrl+r", "Ctrl+s", "Ctrl+t", "Ctrl+u", "Ctrl+v", "Ctrl+w",
            "Ctrl+x", "Ctrl+y", "Ctrl+z",
            "Shift+a", "Shift+b", "Shift+c", "Shift+d", "Shift+e", "Shift+f", "Shift+g", "Shift+h", "Shift+i",
            "Shift+j", "Shift+k", "Shift+l",
            "Shift+m", "Shift+n", "Shift+o", "Shift+p", "Shift+q", "Shift+r", "Shift+s", "Shift+t", "Shift+u",
            "Shift+v", "Shift+w", "Shift+x",
            "Shift+y", "Shift+z",
            "Alt+a", "Alt+b", "Alt+c", "Alt+d", "Alt+e", "Alt+f", "Alt+g", "Alt+h", "Alt+i", "Alt+j", "Alt+k",
            "Alt+l",
            "Alt+m", "Alt+n", "Alt+o", "Alt+p", "Alt+q", "Alt+r", "Alt+s", "Alt+t", "Alt+u", "Alt+v", "Alt+w",
            "Alt+x", "Alt+y", "Alt+z",
            "Ctrl+esc", "Ctrl+tab", "Ctrl+space", "Ctrl+return", "Ctrl+backspace", "Ctrl+scroll", "Ctrl+capslock",
            "Ctrl+numlock",
            "Ctrl+insert", "Ctrl+home", "Ctrl+del", "Ctrl+end", "Ctrl+pageup", "Ctrl+pagedown", "Ctrl+left",
            "Ctrl+up", "Ctrl+right",
            "Ctrl+down",
            "Ctrl+f1", "Ctrl+f2", "Ctrl+f3", "Ctrl+f4", "Ctrl+f5", "Ctrl+f6", "Ctrl+f7", "Ctrl+f8", "Ctrl+f9",
            "Ctrl+f10", "Ctrl+f11", "Ctrl+f12",
            "Shift+esc", "Shift+tab", "Shift+space", "Shift+return", "Shift+backspace", "Shift+scroll",
            "Shift+capslock", "Shift+numlock",
            "Shift+insert", "Shift+home", "Shift+del", "Shift+end", "Shift+pageup", "Shift+pagedown", "Shift+left",
            "Shift+up",
            "Shift+right", "Shift+down",
            "Shift+f1", "Shift+f2", "Shift+f3", "Shift+f4", "Shift+f5", "Shift+f6", "Shift+f7", "Shift+f8",
            "Shift+f9", "Shift+f10", "Shift+f11", "Shift+f12",
            "Alt+esc", "Alt+tab", "Alt+space", "Alt+return", "Alt+backspace", "Alt+scroll", "Alt+capslock",
            "Alt+numlock",
            "Alt+insert", "Alt+home", "Alt+del", "Alt+end", "Alt+pageup", "Alt+pagedown", "Alt+left", "Alt+up",
            "Alt+right", "Alt+down",
            "Alt+f1", "Alt+f2", "Alt+f3", "Alt+f4", "Alt+f5", "Alt+f6", "Alt+f7", "Alt+f8", "Alt+f9", "Alt+f10",
            "Alt+f11", "Alt+f12"
        ];

        /*$.each(reservedElements, function(i, e) {
          //$(document).bind('keydown', elements[i], function assets() {
          $(document).bind('keydown', reservedElements[i], function(){
            alert(reservedElements[i]);
            return false;
          });
          $('#IP_iptDni, #IP_iptCodigo, #IP_iptDniCodigo').bind('keydown', reservedElements[i], function(){        
            alert(reservedElements[i]);
            return false;
          });
        });*/

    }

    function errorAlert(msjError, reset) {
        var cntHtmlMsj =
            '<div class="mdl-grid mdl-grid--no-spacing"><div class="mdl-cell mdl-cell--3-col mdl-cell--middle"><img src="/img/erp-icon-error.png" alt="Error" /></div><div class="mdl-cell mdl-cell--9-col mdl-cell--middle">' +
            msjError + '</div>';

        MainDialog({
            tipo: 'alert',
            titulo: '¡ERROR!',
            contenido: cntHtmlMsj,
            idDialog: '#BP_DialogAlert',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogAceptar',
                    click: function() {
                        if (reset !== undefined && reset === true) {
                            //_kpF5 = setInterval(function(){ kpF5() }, 1000);
                            kpF5();
                        }
                    }
                }
            }
        });
    }

    function winPrompt() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Contenido multiple',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/main/ws/contenido-comision/',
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
                                $('#msj_AS_iptContenidoComision').html(data.error.AS_iptContenidoComision);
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

    $(document).ready(function() {
        $('#IP_iptDni').select();

        //botones evento click
        $('#btnF2').click(function(e) {
            kpF2();
            return false;
        });

        $('#btnF4').click(function(e) {
            kpF4();
            return false;
        });

        $('#btnF5').click(function(e) {
            kpF5();
            return false;
        });

        $('#btnF6').click(function(e) {
            kpF6();
            return false;
        });

        $('#btnF7').click(function(e) {
            kpF7();
            return false;
        });

        $('#btnF8').click(function(e) {
            kpF8();
            return false;
        });

        $('#btnF9').click(function(e) {
            kpF9();
            return false;
        });

        $('#btnF10').click(function(e) {
            kpF10();
            return false;
        });

        //setInterval( "autoLoging()", 180000 ); //3 min
        //setInterval( "autoLoging()", 600000 );
        //setInterval( "autoLoging()", 60000 );

    });

    function autoLoging() {
        $.ajax({
                method: 'POST',
                url: '/main/ws/auto-login',
                data: {ipLocal: _ipLocal}
            })
            .done(function(jsn) {
                //console.log(jsn);
                viewLog(jsn);
            });
    }

    function viewLog(log) {

        if (typeof(log) == 'object') {
            //strToLog = JSON.stringify(log);
            strToLog = 'status:' + log.status;
        } else {
            strToLog = log;
        }

        //console.log(log);
        $('#cntLog').html(strToLog);
    }
</script>