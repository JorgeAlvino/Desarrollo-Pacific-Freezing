<?php

class Programacion_Fe_Svc_ProcesosListadoOrdenesPago
{
    public function asignarTipoListado()
    {
        if ($_POST['idTipoLista'] != '') {
            $_SESSION['mod_programacion']['listado_ordenes_pago']['lista_tipo'] = $_POST['idTipoLista'];
        }
    }

    public function contenidoDesaprobarOrdenPago()
    {
        (new Programacion_Fe_Wgt_ContenidoDesaprobarOrdenPago())->render();
    }

    public function contenidoGenerarTxtOrdenPago()
    {
        (new Programacion_Fe_Wgt_ContenidoGenerarTxtOrdenPago())->render();
    }

    public function contenidoEjecutarOrdenPago()
    {
        (new Programacion_Fe_Wgt_ContenidoEjecutarOrdenPago())->render();
    }

    public function contenidoAgregarVoucherOrdenPago()
    {
        echo (new Programacion_Fe_Wgt_ContenidoAgregarVoucherOrdenPago())->render();
    }

    public function contenidoEditarVoucherOrdenPago()
    {
        echo (new Programacion_Fe_Wgt_ContenidoEditarVoucherOrdenPago())->render();
    }

    public function contenidoListadoVouchersCargados()
    {
        echo (new Programacion_Fe_Wgt_ContenidoListadoVouchersCargados())->render();
    }

    public function contenidoEditarConstanciaPago()
    {
        echo (new Programacion_Fe_Wgt_ContenidoEditarConstanciaPago())->render();
    }

    public function contenidoVerVoucherOrdenPago()
    {
        echo (new Programacion_Fe_Wgt_ContenidoVerVoucherOrdenPago())->render();
    }

    public function contenidoCambiarSemanaOrdenPago()
    {
        echo (new Programacion_Fe_Wgt_ContenidoCambiarSemanaOrdenPago())->render();
    }

    public function cargarArchivo()
    {
        unset($_SESSION['_prepareEjecutarOrdenPago']);
        header('Content-Type: application/json');

        $archivo = new Upload($_FILES['LO_iptArchivo']);

        $ramdomString = strtolower(bmgRandomString('6'));

        $file = [];

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $ramdomString;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_TMP);

            if ($archivo->processed) {
                $file =    [
                    'nombre'    => $archivo->file_src_name_body,
                    'extension' => $archivo->file_src_name_ext,
                    'file'        => $ramdomString . '.' . $archivo->file_src_name_ext
                ];

                $archivo->Clean();

                $_SESSION['_prepareEjecutarOrdenPago']['archivos'][] = $file;
            }
        }
        echo json_encode($file);
    }

    public function borrarArchivo()
    {
        if ($_POST['archivo'] != '') {
            if ($_SESSION['_prepareEjecutarOrdenPago']['archivos'] != '') {
                foreach ($_SESSION['_prepareEjecutarOrdenPago']['archivos'] as $key => $item) {
                    if ($_POST['archivo'] == $_SESSION['_prepareEjecutarOrdenPago']['archivos'][$key]['file']) {
                        unlink(DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_TMP . DS . $_SESSION['_prepareEjecutarOrdenPago']['archivos'][$key]['file']);
                        unset($_SESSION['_prepareEjecutarOrdenPago']['archivos'][$key]);
                    }
                }
            }
        }
    }

    public function editarConstancia()
    {
        header('Content-Type: application/json');

        $idArchivo = $_POST['LO_iptIdArchivo'];

        if ($idArchivo == '') {
            $error['LO_iptIdArchivo'] = 'Archivo no definido.';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idArchivo]);
        $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoArchivo['poa_pop_id']]);

        if (count($_SESSION['_prepareEjecutarOrdenPago']['archivos']) > 0) {
            foreach ($_SESSION['_prepareEjecutarOrdenPago']['archivos'] as $archivo) {
                $caracteresNoPermitidos = array("-", " ");
                $nombreArchivo = strtolower(str_replace($caracteresNoPermitidos, "_", $archivo['nombre']));
                $extensionArchivo = strtolower($archivo['extension']);

                unlink(constant('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $rsPrpOrdenPagoArchivo['poa_nombre_archivo']);

                $dataEditOrdenPagoArchivo = [
                    'poa_nombre_archivo'    => $nombreArchivo . '.' . $extensionArchivo,
                    'poa_extension'         => $archivo['extension'],
                    'poa_dir_archivo'         => constant('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo
                ];

                @rename(DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_TMP . DS . $archivo['file'], constant('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo);
            }
        }

        $tblPrpOrdenPagoArchivo->update($dataEditOrdenPagoArchivo, ['conditions' => 'poa_id = ?', 'bind' => [$idArchivo]]);

        echo json_encode(['status' => 2]);
    }

    public function cargarVoucher()
    {
        unset($_SESSION['_prepareAgregarVouchersOrdenPago']);
        header('Content-Type: application/json');

        $archivo = new Upload($_FILES['LO_iptArchivo']);
        $ramdomString = strtolower(bmgRandomString('6'));

        $file = [];

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $ramdomString;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP);

            if ($archivo->processed) {
                $file =    [
                    'nombre'    => $archivo->file_src_name_body,
                    'extension' => $archivo->file_src_name_ext,
                    'file'        => $ramdomString . '.' . $archivo->file_src_name_ext
                ];

                $archivo->Clean();

                $_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'][] = $file;
            }
        }
        echo json_encode($file);
    }

    public function borrarVoucher()
    {
        if ($_POST['archivo'] != '') {
            if ($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'] != '') {
                foreach ($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'] as $key => $item) {
                    if ($_POST['archivo'] == $_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'][$key]['file']) {
                        unlink(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP . DS . $_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'][$key]['file']);
                        unset($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'][$key]);
                    }
                }
            }
        }
    }

    public function agregarVoucher()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['LO_iptIdOrdenPago'];
        $codigo = $_POST['LO_iptCodigoVoucher'];
        $observacion = $_POST['LO_iptObservacion'];

        if ($idOrdenPago == '') {
            $error['LO_iptIdOrdenPago'] = 'Item no definido.';
        }

        if ($codigo == '') {
            $error['LO_iptCodigoVoucher'] = 'Ingrese un codigo.';
        }

        if (count($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos']) == 0) {
            $error['error_falta_archivo'] = 'Falta ingresar el archivo del voucher.';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $idOrdenPago, 'pop_eliminado' => 0]);

        foreach ($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'] as $archivo) {
            $caracteresNoPermitidos = array("-", " ");
            $nombreArchivo = strtolower(str_replace($caracteresNoPermitidos, "_", $archivo['nombre']));
            $extensionArchivo = strtolower($archivo['extension']);

            $dataOrdenPagoArchivo = [
                'poa_pop_id'             => $idOrdenPago,
                'poa_codigo'            => $codigo,
                'poa_observacion'        => $observacion,
                'poa_tipo_archivo'        => 3, // Archivos del tipo voucher
                'poa_nombre_archivo'    => $nombreArchivo . '.' . $extensionArchivo,
                'poa_extension'         => $archivo['extension'],
                'poa_dir_archivo'         => constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo
            ];

            $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($dataOrdenPagoArchivo);

            if ($idOrdenPagoArchivo !== FALSE) {
                @rename(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP . DS . $archivo['file'], constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo);
            }
        }

        echo json_encode(['status' => 2]);
    }

    public function editarVoucher()
    {
        header('Content-Type: application/json');

        $idVoucher = $_POST['LO_iptIdVoucher'];
        $codigo = $_POST['LO_iptEditCodigoVoucher'];
        $observacion = $_POST['LO_iptEditObservacion'];

        if ($idVoucher == '') {
            $error['LO_iptIdVoucher'] = 'Voucher no definido.';
        }

        if ($codigo == '') {
            $error['LO_iptEditCodigoVoucher'] = 'Ingrese un codigo.';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idVoucher, 'poa_tipo_archivo' => 3, 'poa_eliminado' => 0]);
        $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoArchivo['poa_pop_id']]);

        $dataEditOrdenPagoArchivo = [
            'poa_codigo'            => $codigo,
            'poa_observacion'        => $observacion
        ];

        if (count($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos']) > 0) {
            foreach ($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'] as $archivo) {
                $caracteresNoPermitidos = array("-", " ");
                $nombreArchivo = strtolower(str_replace($caracteresNoPermitidos, "_", $archivo['nombre']));
                $extensionArchivo = strtolower($archivo['extension']);

                unlink(constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $rsPrpOrdenPagoArchivo['poa_nombre_archivo']);

                $dataEditOrdenPagoArchivo = [
                    'poa_nombre_archivo'    => $nombreArchivo . '.' . $extensionArchivo,
                    'poa_extension'         => $archivo['extension'],
                    'poa_dir_archivo'         => constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo
                ];

                @rename(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP . DS . $archivo['file'], constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo);
            }
        }

        $tblPrpOrdenPagoArchivo->update($dataEditOrdenPagoArchivo, ['conditions' => 'poa_id = ?', 'bind' => [$idVoucher]]);

        echo json_encode(['status' => 2]);
    }

    public function listadoOrdenesPago()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_programacion']['listado_ordenes_pago']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        // Obtengo el tipo de usuario
        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
        }

        if ($tipoUsuario == ID_USUARIO_FINANCIERO) {
            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenesPagoFinanzas($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenesPagoAdministrador($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaOrdenesPago = array();

        if (count($rsPrpOrdenPago['rs']) > 0) {
            foreach ($rsPrpOrdenPago['rs'] as $item) {
                $tool = '<a id="tool' . $item['pop_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['pop_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a data-idordenpago="' . $item['pop_id'] . '" href="#programacion/ver-orden-pago/' . $item['pop_id'] . '"><i class="material-icons">assignment</i> <span>Ver orden</span></a></li>';

                $archivoConstancia = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $item['pop_id'], 'poa_tipo_archivo' => 2, 'poa_eliminado' => 0]);
                $archivoVoucher = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $item['pop_id'], 'poa_tipo_archivo' => 3, 'poa_eliminado' => 0]);

                if ($item['pop_estado'] == PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($item['pop_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ LA ORDEN
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idordenpago="' . $item['pop_id'] . '" href="#programacion/modificar-orden-pago/' . $item['pop_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar orden</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkIngresarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LO_linkEliminarOrdenPago" data-idordenpago="' . $item['pop_id'] . '" href="/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['pop_estado'] == PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ESTADO_FORMAT_INGRESADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($item['pop_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ LA ORDEN
                            if (in_array($item['pop_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-idordenpago="' . $item['pop_id'] . '" href="#programacion/modificar-orden-pago/' . $item['pop_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar orden</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkAprobarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkDesaprobarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkCambiarSemanaOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">input</i> <span>Cambiar semana</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LO_linkEliminarOrdenPago" data-idordenpago="' . $item['pop_id'] . '" href="/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        } elseif (in_array($item['pop_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idordenpago="' . $item['pop_id'] . '" href="#programacion/modificar-orden-pago/' . $item['pop_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar orden</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkAprobarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkDesaprobarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkCambiarSemanaOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">input</i> <span>Cambiar semana</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LO_linkEliminarOrdenPago" data-idordenpago="' . $item['pop_id'] . '" href="/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['pop_estado'] == PRP_ORDEN_PAGO_ESTADO_ID_APROBADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ESTADO_FORMAT_APROBADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($item['pop_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ LA ORDEN
                            if (in_array($item['pop_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkCambiarSemanaOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">input</i> <span>Cambiar semana</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkGenerarTxtOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">build</i> <span>Generar txt</span></a></li>';
                            }
                        }
                    } elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkCambiarSemanaOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">input</i> <span>Cambiar semana</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkGenerarTxtOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">build</i> <span>Generar txt</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkEjecutarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Ejecutar</span></a></li>';
                    }
                } elseif ($item['pop_estado'] == PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($item['pop_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ LA ORDEN
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idordenpago="' . $item['pop_id'] . '" href="#programacion/modificar-orden-pago/' . $item['pop_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar orden</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkIngresarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LO_linkEliminarOrdenPago" data-idordenpago="' . $item['pop_id'] . '" href="/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        } elseif (in_array($item['pop_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idordenpago="' . $item['pop_id'] . '" href="#programacion/modificar-orden-pago/' . $item['pop_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar orden</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LO_linkEliminarOrdenPago" data-idordenpago="' . $item['pop_id'] . '" href="/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['pop_estado'] == PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-orange-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ESTADO_FORMAT_EJECUTADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($item['pop_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ LA ORDEN
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkPagarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Pagar</span></a></li>';
                        }
                    } elseif ($tipoUsuario == ID_USUARIO_GERENCIAL) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkPagarOrdenPago" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">check_circle</i> <span>Pagar</span></a></li>';
                    }
                } elseif ($item['pop_estado'] == PRP_ORDEN_PAGO_ESTADO_ID_PAGADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ESTADO_FORMAT_PAGADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                        if ($archivoConstancia != '') {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkEditarConstancia" data-idarchivo="' . $archivoConstancia['poa_id'] . '"><i class="material-icons">edit</i> <span>Editar constancia</span></a></li>';
                        }

                        if ($archivoVoucher == '') {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkAdjuntarVoucher" data-idordenpago="' . $item['pop_id'] . '"><i class="material-icons">add_box</i> <span>Agregar voucher</span></a></li>';
                        } else {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LO_linkEditarVoucher" data-idvoucher="' . $archivoVoucher['poa_id'] . '"><i class="material-icons">edit</i> <span>Editar voucher</span></a></li>';
                        }
                    }
                }

                $tool .= '</ul>';

                if ($archivoConstancia != '') {
                    $tplConstancia = '<a class="mdl-button mdl-js-button mdl-button--icon LO_linkVerConstancia" data-idarchivo="' . $archivoConstancia['poa_id'] . '" href="#"><i class="material-icons">remove_red_eye</i></a>';
                    $tplConstancia .= '<a class="mdl-button mdl-js-button mdl-button--icon LO_linkDescargarConstancia" data-idordenpago="' . $item['pop_id'] . '" href="#"><i class="material-icons">get_app</i></a>';
                } else {
                    $tplConstancia = '- - -';
                }

                if ($archivoVoucher != '') {
                    $tplVoucher = '<a class="mdl-button mdl-js-button mdl-button--icon LO_linkVerVoucher" data-idvoucher="' . $archivoVoucher['poa_id'] . '" href="#"><i class="material-icons">remove_red_eye</i></a>';
                    $tplVoucher .= '<a class="mdl-button mdl-js-button mdl-button--icon LO_linkDescargarVoucher" data-idvoucher="' . $archivoVoucher['poa_id'] . '" href="#"><i class="material-icons">get_app</i></a>';
                } else {
                    $tplVoucher = '- - -';
                }

                $listaOrdenesPago[] = [
                    'id_ordenpago'          => $item['pop_id'],
                    'tool'                  => $tool,
                    'periodo'               => $item['prd_periodo'],
                    'semana'                => $item['pdi_numero'],
                    'codigo'                => $item['pop_codigo'],
                    'empresa'               => $item['emp_abreviatura'],
                    'localidad'             => $item['loc_nombre'],
                    'tipo_pago'             => $item['ptp_nombre'],
                    'forma_pago'            => $item['pfp_nombre'],
                    'entidad_financiera'    => $item['efi_nombre_comercial'],
                    'moneda'                => $item['tim_descripcion'],
                    'numero_pagos'          => $item['numero_pagos'],
                    'importe_sumado'        => $item['importe_sumado'],
                    'f_registro'            => $item['pop_fecha_registro'],
                    'h_registro'            => $item['pop_hora_registro'],
                    'tpl_estado'            => $tplEstado,
                    'estado'                => $item['pop_estado'],
                    'tpl_constancia'        => $tplConstancia,
                    'tpl_voucher'           => $tplVoucher,
                ];
            }
        }

        $response = ['data' => $listaOrdenesPago, 'count' => $rsPrpOrdenPago['total']];

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoOrdenesPagoItems()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_programacion']['listado_ordenes_pago_detalle']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();

        // Obtengo el tipo de usuario
        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
        }

        if ($tipoUsuario == ID_USUARIO_FINANCIERO) {
            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenesPagoDetalleFinanzas($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenesPagoDetalleAdministrador($params);
        }

        $listadoPrpOrdenPagoDetalle = array();

        if (count($rsPrpOrdenPagoDetalle['rs']) > 0) {
            foreach ($rsPrpOrdenPagoDetalle['rs'] as $item) {
                $tool = '<a id="tool' . $item['ppd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['ppd_id'] . '">';

                $tplVoucher = '- - -';

                if ($item['ppd_estado'] == PRP_ORDEN_PAGO_ITEM_ESTADO_ID_REGISTRADO) {
                    $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                } elseif ($item['ppd_estado'] == PRP_ORDEN_PAGO_ITEM_ESTADO_ID_INGRESADO) {
                    $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                } elseif ($item['ppd_estado'] == PRP_ORDEN_PAGO_ITEM_ESTADO_ID_APROBADO) {
                    $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($item['ppd_estado'] == PRP_ORDEN_PAGO_ITEM_ESTADO_ID_DESAPROBADO) {
                    $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                } elseif ($item['ppd_estado'] == PRP_ORDEN_PAGO_ITEM_ESTADO_ID_EJECUTADO) {
                    $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_EJECUTADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-orange-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_EJECUTADO . '</p></div> ';
                } elseif ($item['ppd_estado'] == PRP_ORDEN_PAGO_ITEM_ESTADO_ID_PAGADO) {
                    $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_PAGADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($item['oda_id'] == '') {
                            $tool .= '<li class="mdl-menu__item"><a class="VO_linkAgregarVoucher" data-idordenpagoitem="' . $item['ppd_id'] . '" href="#"><i class="material-icons">add_box</i> <span>Agregar voucher</span></a></li>';
                        } else {
                            $tool .= '<li class="mdl-menu__item"><a class="VO_linkEditarVoucher" data-idvoucher="' . $item['oda_id'] . '" href="#"><i class="material-icons">edit</i> <span>Editar voucher</span></a></li>';
                            $tplVoucher = '<a class="mdl-button mdl-js-button mdl-button--icon VO_linkVerVoucher" data-idvoucher="' . $item['oda_id'] . '" href="#"><i class="material-icons">remove_red_eye</i></a>';
                            $tplVoucher .= '<a class="mdl-button mdl-js-button mdl-button--icon VO_linkDescargarVoucher" data-idvoucher="' . $item['oda_id'] . '" href="#"><i class="material-icons">get_app</i></a>';
                        }
                    }
                }
                $tool .= '</ul>';

                if ($item['dcc_id'] != '') // ES UNA CUOTA
                {
                    $semanaPago = $item['pdi_numero_cuota'];
                    $numeroCuota = $item['dcc_numero'];
                    $banco = $item['efi_abreviacion_cuota'];
                    $tipoCuenta = $item['tcu_abreviatura_cuota'];
                } else {
                    $semanaPago = $item['pdi_numero'];
                    $numeroCuota = '- - -';
                    $banco = $item['efi_abreviacion'];
                    $tipoCuenta = $item['tcu_abreviatura'];
                }

                if ($item['oda_observacion'] != '') {
                    $tplVoucherObservacion = '<div id="' . $item['oda_observacion'] . '" class="icon material-icons">mail</div>
												<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['oda_observacion'] . '">' . $item['oda_observacion'] . '</div>';
                } else {
                    $tplVoucherObservacion = '- - -';
                }

                if ($item['oda_codigo'] != '') {
                    $codigoVoucher = $item['oda_codigo'];
                } else {
                    $codigoVoucher = '- - -';
                }

                $listadoPrpOrdenPagoDetalle[] =    [
                    'id_ordenitem'            => $item['ppd_id'],
                    'tool'                     => $tool,
                    'tpl_estado'            => $tplEstado,
                    'codigo_orden'            => $item['pop_codigo'],
                    'tipo_documento'         => $item['tdo_nombre'],
                    'fondo_codigo'             => $item['fon_codigo'],
                    'f_vencimiento'         => $item['dcu_fecha_vencimiento'],
                    'nombre_proveedor'        => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'codigo_proveedor'         => $item['dcu_rte_numero'],
                    'serie_documento'         => $item['dcu_serie'],
                    'numero_documento'         => $item['dcu_numero'],
                    'numero_cuota'             => $numeroCuota,
                    'tipo_pago'                => $item['ptp_nombre'],
                    'forma_pago'            => $item['pfp_nombre'],
                    'tipo_moneda'            => $item['tim_codigo'],
                    'importe'                 => $item['tim_simbolo'] . ' ' . $item['pgd_monto_pago'],
                    'banco'                 => $banco,
                    'tipo_cuenta'            => $tipoCuenta,
                    'semana'                => $semanaPago,
                    'area'                     => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'             => ucwords(mb_strtolower($item['loc_nombre'])),
                    'es_adelanto'             => 'No',
                    'codigo_voucher'        => $codigoVoucher,
                    'tpl_observacion'        => $tplVoucherObservacion,
                    'tpl_voucher'            => $tplVoucher,
                    'f_registro'             => $item['pgd_fecha_registro'],
                    'h_registro'             => $item['pgd_hora_registro']
                ];
            }
        }

        $response = ['data' => $listadoPrpOrdenPagoDetalle, 'count' => $rsPrpOrdenPagoDetalle['total']];

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoOrdenPagoDetalle()
    {
        $callback = $_GET['callback'];
        $idOrdenPago = $_POST['idOrdenPago'];

        $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();

        $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenPagoItems($idOrdenPago);

        $listadoOrdenPagoDetalle = [];

        if (count($rsPrpOrdenPagoDetalle) > 0) {
            foreach ($rsPrpOrdenPagoDetalle as $item) {
                switch ($item['ppd_estado']) {
                    case PRP_ORDEN_PAGO_ITEM_ESTADO_ID_REGISTRADO:
                        $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO;
                        $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilver-_ext"></i> ' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO;
                        break;
                    case PRP_ORDEN_PAGO_ITEM_ESTADO_ID_INGRESADO:
                        $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_INGRESADO;
                        $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_INGRESADO;
                        break;
                    case PRP_ORDEN_PAGO_ITEM_ESTADO_ID_APROBADO:
                        $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_APROBADO;
                        $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-green-_ext"></i> ' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_APROBADO;
                        break;
                    case PRP_ORDEN_PAGO_ITEM_ESTADO_ID_DESAPROBADO:
                        $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_DESAPROBADO;
                        $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-red-_ext"></i> ' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_DESAPROBADO;
                        break;
                    default:
                        $estado = PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO;
                        $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilver-_ext"></i> ' . PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO;
                        break;
                }

                $fechaRegistro = new DateTime($item['pgd_fecha_registro'] . ' ' . $item['pgd_hora_registro']);

                $listadoOrdenPagoDetalle[] =    [
                    'id_pago'         => $item['pgd_id'],
                    'area'             => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'     => ucwords(mb_strtolower($item['loc_nombre'])),
                    'es_adelanto'    => 'No',
                    'tipo_pago'        => $item['ptp_nombre'],
                    'forma_pago'    => $item['pfp_nombre'],
                    'tipo_moneda'    => $item['tim_descripcion'],
                    'importe'         => $item['pgd_monto_pago'],
                    'f_registro'     => $fechaRegistro->format('d/m/Y'),
                    'h_registro'     => $fechaRegistro->format('G:i A')
                ];
            }
        }

        $response = ['data' => $listadoOrdenPagoDetalle, 'count' => count($listadoOrdenPagoDetalle)];

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function ingresarOrdenPago()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['idOrdenPago'];

        if ($idOrdenPago != '') {
            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPago->actualizarEstado($idOrdenPago, PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO);

            echo json_encode(['status' => 2]);
        }
    }

    public function aprobarOrdenPago()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['idOrdenPago'];

        if ($idOrdenPago != '') {
            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPago->actualizarEstado($idOrdenPago, PRP_ORDEN_PAGO_ESTADO_ID_APROBADO);

            echo json_encode(['status' => 2]);
        }
    }

    public function desaprobarOrdenPago()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['LO_idOrdenPago'];
        $motivo = $_POST['LO_motivo'];

        if ($idOrdenPago != '') {
            if ($motivo == '') {
                $error['LO_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPago->actualizarEstado($idOrdenPago, PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function ejecutarOrdenPago()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['LO_iptIdOrdenPago'];

        if ($idOrdenPago != '' && $_SESSION['_prepareEjecutarOrdenPago']['archivos'] != '') {
            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

            $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $idOrdenPago]);

            $tblPrpOrdenPago->actualizarEstado($idOrdenPago, PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO);

            $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

            foreach ($_SESSION['_prepareEjecutarOrdenPago']['archivos'] as $archivo) {
                $caracteresNoPermitidos = array("-", " ");
                $nombreArchivo = strtolower(str_replace($caracteresNoPermitidos, "_", $archivo['nombre']));
                $extensionArchivo = strtolower($archivo['extension']);

                $dataOrdenPagoArchivo = [
                    'poa_pop_id'             => $idOrdenPago,
                    'poa_tipo_archivo'        => 2, // Archivos del tipo comprobante
                    'poa_nombre_archivo'    => $nombreArchivo . '.' . $extensionArchivo,
                    'poa_extension'         => $extensionArchivo,
                    'poa_dir_archivo'         => constant('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo
                ];

                $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($dataOrdenPagoArchivo);

                if ($idOrdenPagoArchivo !== FALSE) {
                    @rename(DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_TMP . DS . $archivo['file'], constant('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo . '.' . $extensionArchivo);
                }
            }

            echo json_encode(['status' => 2]);
        }
    }

    public function pagarOrdenPago()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['idOrdenPago'];

        if ($idOrdenPago != '') {
            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
            $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            // ACTUALIZA ORDEN DE PAGO Y SUS ITEMS
            $tblPrpOrdenPago->actualizarEstado($idOrdenPago, PRP_ORDEN_PAGO_ESTADO_ID_PAGADO);

            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getAll(['ppd_pop_id' => $idOrdenPago, 'ppd_eliminado' => 0]);

            if ($rsPrpOrdenPagoDetalle !== FALSE) {
                foreach ($rsPrpOrdenPagoDetalle  as $item) {
                    // ACTUALIZA PROGRAMACION
                    $rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getRow(['pgd_id' => $item['ppd_pgd_id']]);
                    $tblPrpProgramacionDetalle->cambiarEstado($rsPrpProgramacionDetalle['pgd_id'], DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO);

                    // ACTUALIZA DOCUMENTO
                    $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsPrpProgramacionDetalle['pgd_dcu_id']]);

                    //SI ES UN DOCUMENTO FINANCIERO QUE SEA VERSION 2 (NUEVO)
                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        if ($rsPrpProgramacionDetalle['pgd_dcc_id'] == '') {
                            //CAMBIAMOS EL ESTADO DE LA ORDEN A PAGADO
                            $tblOrden->actualizarEstadoNuevo($rsPrpProgramacionDetalle['pgd_op_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);

                            /*$rsdato = (new Select())->from(['op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                ->where('op_dcu_id = ?', $rsDcnDocumento['dcu_id'])
                                ->fetchAll();
                            $valor = 0;
                            foreach ($rsdato as $item) {
                                if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO) {
                                    $valor++;
                                }
                            }

                            if ($valor == 0) {
                                $tblDcnDocumento->actualizarEstado($rsDcnDocumento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);
                            }*/
                        }
                    }
                    //SI ES UN DOCUMENTO ANTERIOR VERSION 1
                    else {
                        if ($rsPrpProgramacionDetalle['pgd_dcc_id'] != '') // SI ES EL PAGO DE UNA CUOTA
                        {
                            $tblDcnDocumentoCuota->actualizarEstado($rsPrpProgramacionDetalle['pgd_dcc_id'], DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO);

                            $rsDcnDocumentoCantidadCuotas = $tblDcnDocumentoCuota->getDocumentoCantidadCuotas($rsDcnDocumento['dcu_id']);
                            $rsDcnDocumentoCantidadCuotasPagadas = $tblDcnDocumentoCuota->getDocumentoCantidadCuotasPagadas($rsDcnDocumento['dcu_id']);

                            // SI TODAS LAS CUOTAS DEL DOCUMENTO ESTÁN EN ESTADO PAGADO, ENTONCES EL DOCUMENTO ENTRARÁ A ESTADO PAGADO
                            if ($rsDcnDocumentoCantidadCuotas == $rsDcnDocumentoCantidadCuotasPagadas) {
                                $tblDcnDocumento->actualizarEstado($rsDcnDocumento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);
                            }
                        } else {
                            $tblDcnDocumento->actualizarEstado($rsDcnDocumento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);
                        }
                    }


                    // ACTUALIZA FONDOS
                    if ($rsDcnDocumento['dcu_fod_id'] != '') {
                        $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
                        $tblFondoDetalle->update(['fod_estado' => FONDO_DETALLE_ESTADO_ID_COMPLETADO], ['conditions' => 'fod_id = ?', 'bind' => [$rsFondoDetalle['fod_id']]]);

                        $rsFondoItems = $tblFondo->getFondoCantidadItems($rsFondoDetalle['fod_fon_id']);
                        $rsFondoItemsCompletado = $tblFondo->getFondoItemsCompletado($rsFondoDetalle['fod_fon_id']);

                        // SI TODOS LOS ITEMS DEL FONDO ESTÁN EN ESTADO COMPLETADO, ENTONCES EL FONDO ENTRARÁ A ESTADO COMPLETADO
                        if ($rsFondoItems == $rsFondoItemsCompletado) {
                            $tblFondo->actualizarEstado($rsFondoDetalle['fod_fon_id'], FONDO_ESTADO_ID_COMPLETADO);
                        }
                    }
                }
            }

            echo json_encode(['status' => 2]);
        }
    }

    /*public function pagarOrdenPago()
	{
		//original
		header('Content-Type: application/json');

		$idOrdenPago = $_POST['idOrdenPago'];
		
		if($idOrdenPago != '')
		{
			$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
			$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
			$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblFondo = new Fondos_Ds_Fondo();
			$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
			
			// ACTUALIZA ORDEN DE PAGO Y SUS ITEMS
			$tblPrpOrdenPago->actualizarEstado($idOrdenPago, PRP_ORDEN_PAGO_ESTADO_ID_PAGADO);

			$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getAll(['ppd_pop_id' => $idOrdenPago, 'ppd_eliminado' => 0]);
			
			if($rsPrpOrdenPagoDetalle !== FALSE)
			{
				foreach ($rsPrpOrdenPagoDetalle  as $item)
				{
					// ACTUALIZA PROGRAMACION
					$rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getRow(['pgd_id' => $item['ppd_pgd_id']]);
					$tblPrpProgramacionDetalle->cambiarEstado($rsPrpProgramacionDetalle['pgd_id'], DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO);
					
					// ACTUALIZA DOCUMENTO
					$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsPrpProgramacionDetalle['pgd_dcu_id']]);

					if($rsPrpProgramacionDetalle['pgd_dcc_id'] != '') // SI ES EL PAGO DE UNA CUOTA
					{
						$tblDcnDocumentoCuota->actualizarEstado($rsPrpProgramacionDetalle['pgd_dcc_id'], DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO);

						$rsDcnDocumentoCantidadCuotas = $tblDcnDocumentoCuota->getDocumentoCantidadCuotas($rsDcnDocumento['dcu_id']);
						$rsDcnDocumentoCantidadCuotasPagadas = $tblDcnDocumentoCuota->getDocumentoCantidadCuotasPagadas($rsDcnDocumento['dcu_id']);

						// SI TODAS LAS CUOTAS DEL DOCUMENTO ESTÁN EN ESTADO PAGADO, ENTONCES EL DOCUMENTO ENTRARÁ A ESTADO PAGADO
						if($rsDcnDocumentoCantidadCuotas == $rsDcnDocumentoCantidadCuotasPagadas)
						{
							$tblDcnDocumento->actualizarEstado($rsDcnDocumento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);
						}
					}
					else
					{
						$tblDcnDocumento->actualizarEstado($rsDcnDocumento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);
					}
					
					// ACTUALIZA FONDOS
					if($rsDcnDocumento['dcu_fod_id'] != '')
					{
						$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
						$tblFondoDetalle->update(['fod_estado' => FONDO_DETALLE_ESTADO_ID_COMPLETADO], ['conditions' => 'fod_id = ?', 'bind' => [$rsFondoDetalle['fod_id']]]);
						
						$rsFondoItems = $tblFondo->getFondoCantidadItems($rsFondoDetalle['fod_fon_id']);
						$rsFondoItemsCompletado = $tblFondo->getFondoItemsCompletado($rsFondoDetalle['fod_fon_id']);
						
						// SI TODOS LOS ITEMS DEL FONDO ESTÁN EN ESTADO COMPLETADO, ENTONCES EL FONDO ENTRARÁ A ESTADO COMPLETADO
						if($rsFondoItems == $rsFondoItemsCompletado)
						{
							$tblFondo->actualizarEstado($rsFondoDetalle['fod_fon_id'], FONDO_ESTADO_ID_COMPLETADO);
						}
					}
				}
			}

			echo json_encode(['status' => 2]);
		}
	}*/

    public function quitar_tildes($cadena)
    {
        $no_permitidas = array("á", "é", "í", "ó", "ú", "Á", "É", "Í", "Ó", "Ú", "ñ", "À", "Ã", "Ì", "Ò", "Ù", "Ã™", "Ã ", "Ã¨", "Ã¬", "Ã²", "Ã¹", "ç", "Ç", "Ã¢", "ê", "Ã®", "Ã´", "Ã»", "Ã‚", "ÃŠ", "ÃŽ", "Ã”", "Ã›", "ü", "Ã¶", "Ã–", "Ã¯", "Ã¤", "«", "Ò", "Ã", "Ã„", "Ã‹");
        $permitidas = array("a", "e", "i", "o", "u", "A", "E", "I", "O", "U", "n", "N", "A", "E", "I", "O", "U", "a", "e", "i", "o", "u", "c", "C", "a", "e", "i", "o", "u", "A", "E", "I", "O", "U", "u", "o", "O", "i", "a", "e", "U", "I", "A", "E");
        $texto = str_replace($no_permitidas, $permitidas, $cadena);
        return $texto;
    }

    public function generarTxtOrdenPago()
    {
        header('Content-Type: application/json');

        $idOrdenPago = $_POST['idOrdenPago'];

        if ($idOrdenPago != '') {
            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
            $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenPago($idOrdenPago);

            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenPagoItems($idOrdenPago);
            $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $idOrdenPago, 'poa_tipo_archivo' => 1]); // Tipo archivo txt

            // Si la orden de pago tiene algún archivo txt generado, entonces se eliminará y se creará uno nuevo.
            if ($rsPrpOrdenPagoArchivo !== FALSE) {
                @unlink($rsPrpOrdenPagoArchivo['poa_dir_archivo']);

                $tblPrpOrdenPagoArchivo->delete('poa_id = ' . $rsPrpOrdenPagoArchivo['poa_id']);
            }

            if ($rsPrpOrdenPago['pop_efi_id'] == 2) // BCP
            {
                $nombreArchivo = $rsPrpOrdenPago['efi_abreviacion'] . '_' . $rsPrpOrdenPago['emp_abreviatura'] . '_SEMANA' . $rsPrpOrdenPago['pdi_numero'] . '_' . $rsPrpOrdenPago['tim_codigo'] . '_' . $rsPrpOrdenPago['pop_codigo'] . '.txt';

                $archivo = fopen(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, 'a+');

                if ($archivo) {
                    // Cabecera
                    $cabecera = array();

                    $cabecera[] = '1'; // Tipo de registro, valor fijo: 1
                    $cabecera[] = str_pad((int)$rsPrpOrdenPago['numero_pagos'], 6, "0", STR_PAD_LEFT); // Cantidad de abonos de la planilla

                    // Fecha de proceso
                    $cabecera[] = date('Y') . date('m') . date('d');

                    // Tipo de cuenta de cuenta débito
                    if ($rsPrpOrdenPago['ddc_tcu_id'] == 1) { // Tipo de cuenta corriente
                        $cabecera[] = 'C';
                    } elseif ($rsPrpOrdenPago['ddc_tcu_id'] == 3) { // Tipo de cuenta maestra
                        $cabecera[] = 'M';
                    } else {
                        print_r('Tipo de cuenta no válida');
                        exit();
                    }

                    // Tipo moneda de cuenta débito
                    if ($rsPrpOrdenPago['tim_id'] == 1) { // Soles
                        $cabecera[] = '0001';
                    } else { // Dólares
                        $cabecera[] = '1001';
                    }

                    // Cuenta de débito
                    if ($rsPrpOrdenPago['ddc_tcu_id'] == 1 || $rsPrpOrdenPago['ddc_tcu_id'] == 3) // Si es cuenta corriente o maestra
                    {
                        $cabecera[] = str_pad((int)$rsPrpOrdenPago['ddc_numero_cuenta'], 20, " ", STR_PAD_RIGHT);
                    } else {
                        print_r('Cuenta no válida');
                        exit();
                    }
                    // Monto total de la planilla
                    $importeSumado = explode('.', $rsPrpOrdenPago['importe_sumado']);
                    $cabecera[] = str_pad((int)$importeSumado[0] . '.' . $importeSumado[1], 17, "0", STR_PAD_LEFT);

                    // Referencia de la planilla
                    $cabecera[] = str_pad((string)$rsPrpOrdenPago['pop_codigo'], 40, " ", STR_PAD_RIGHT);

                    // Flag de exoneración de ITF(Impuesto a las transacciones financieras)
                    $cabecera[] = 'N';

                    // Total de control (checksum)
                    $cuentaCargo = substr($rsPrpOrdenPago['ddc_numero_cuenta'], 3, 10); // Número de cuenta (10 dígitos luego de los 3 primeros)

                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        if ($itemDetalle['drc_tcu_id'] == 1 || $itemDetalle['drc_tcu_id'] == 3) // Si es cuenta corriente o maestra
                        {
                            $cuentaAbono = substr($itemDetalle['drc_numero_cuenta'], 3, 10); // Número de cuenta (10 dígitos luego de los 3 primeros)
                        } elseif ($itemDetalle['drc_tcu_id'] == 2) // Si es cuenta de ahorros
                        {
                            $cuentaAbono = substr($itemDetalle['drc_numero_cuenta'], 3, 11); // Número de cuenta (11 dígitos luego de los 3 primeros)
                        }

                        $arrayCuentasAbono[] = $cuentaAbono;
                    }

                    $arrayCuentasAbono[] = $cuentaCargo;

                    $cabecera[] = str_pad((int)array_sum($arrayCuentasAbono), 15, "0", STR_PAD_LEFT);

                    $textoPlano =  implode('', $cabecera) . "\r\n";

                    fwrite($archivo, $textoPlano);

                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        $detalle = array();

                        // Identificador(valor fijo)
                        $detalle[] = '2';

                        // Tipo de la cuenta de abono
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = ' '; // Para cheque de gerencia
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                if ($itemDetalle['drc_tcu_id'] == 1) // Si es cuenta corriente
                                {
                                    $detalle[] = 'C';
                                } elseif ($itemDetalle['drc_tcu_id'] == 2) // Si es cuenta de ahorros
                                {
                                    $detalle[] = 'A';
                                } elseif ($itemDetalle['drc_tcu_id'] == 3) // Si es cuenta maestra
                                {
                                    $detalle[] = 'M';
                                }
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = 'B';
                            }
                        }

                        // Número de cuenta de abono
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = '                    ';
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                $detalle[] = str_pad((int)$itemDetalle['drc_numero_cuenta'], 20, " ", STR_PAD_RIGHT);
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = str_pad((int)$itemDetalle['drc_codigo_cuenta_interbancaria'], 20, " ", STR_PAD_RIGHT);
                            }
                        }

                        // Modalidad de pago
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = 2;
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            $detalle[] = 1;
                        }

                        // Tipo de documento del proveedor
                        $detalle[] = 6; // Tipo RUC

                        // Número de documento del proveedor
                        $detalle[] = str_pad((int)$itemDetalle['dcu_rte_numero'], 12, " ", STR_PAD_RIGHT);

                        // Correlativo de documento del proveedor
                        $detalle[] = '   ';

                        // Nombre del proveedor
                        if (strlen($itemDetalle['pgd_rte_nombre']) > 75) {
                            $numero = strlen($itemDetalle['pgd_rte_nombre']) - 75;
                            $detalle[] = substr($itemDetalle['pgd_rte_nombre'], 0, -$numero);
                        } else {
                            $detalle[] = str_pad((string)$itemDetalle['pgd_rte_nombre'], 75, " ", STR_PAD_RIGHT);
                        }

                        // Referencia para el beneficiario
                        $detalle[] = str_pad((string)$itemDetalle['dcu_serie_numero'], 40, " ", STR_PAD_RIGHT);

                        // Referencia para la empresa
                        $detalle[] = str_pad((string)$rsPrpOrdenPago['pop_codigo'], 20, " ", STR_PAD_RIGHT);

                        // Moneda del importe a abonar
                        if ($itemDetalle['tim_id'] == 1) // Soles
                        {
                            $detalle[] = '0001';
                        } else // Dólares
                        {
                            $detalle[] = '1001';
                        }

                        // Importe a abonar
                        $importeAbono = explode('.', $itemDetalle['op_importe']);
                        //$importeAbono = explode('.', $itemDetalle['pgd_monto_pago']);
                        $detalle[] = str_pad((int)$importeAbono[0] . '.' . $importeAbono[1], 17, "0", STR_PAD_LEFT);

                        // Flag validar IDC
                        $detalle[] = $rsPrpOrdenPago['pop_validacion'];

                        $textoPlano2 =  implode('', $detalle) . "\r\n";

                        fwrite($archivo, $textoPlano2);
                    }

                    fclose($archivo);

                    $zip = new \ZipArchive();
                    $zip->addFile(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, $nombreArchivo);
                    $zip->close();

                    // Datos del Archivo txt
                    $datosOrdenPagoArchivo =    [
                        'poa_pop_id'             => $idOrdenPago,
                        'poa_tipo_archivo'         => 1, // Tipo archivo txt
                        'poa_nombre_archivo'    => $nombreArchivo,
                        'poa_extension'            => '.txt',
                        'poa_dir_archivo'        => constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo
                    ];

                    $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($datosOrdenPagoArchivo);

                    if ($idOrdenPagoArchivo !== FALSE) {
                        $volt = new Volt();
                        $volt->test_the_if = true;

                        $volt->rsPrpOrdenPagoArchivoTxt = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idOrdenPagoArchivo]);

                        $status = 2;
                        $data = $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_archivo_txt.tpl');
                    }
                } else {
                    $status = 1;
                    $data = 'No se puede crear el archivo TXT del BCP';
                }

                $response = ['status' => $status, 'data' => $data];

                echo json_encode($response);

                exit();
            } elseif ($rsPrpOrdenPago['pop_efi_id'] == 5) // BBVA Continental
            {
                //print_r($rsPrpOrdenPagoDetalle); exit();
                $nombreArchivo = $rsPrpOrdenPago['efi_abreviacion'] . '_' . $rsPrpOrdenPago['emp_abreviatura'] . '_SEMANA' . $rsPrpOrdenPago['pdi_numero'] . '_' . $rsPrpOrdenPago['tim_codigo'] . '_' . $rsPrpOrdenPago['pop_codigo'] . '.txt';

                $archivo = fopen(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, 'a+');

                if ($archivo) {
                    // Cabecera
                    $cabecera = array();

                    $importeSumado = explode('.', $rsPrpOrdenPago['importe_sumado']);

                    $cabecera[] = '750'; // Tipo de registro, valor fijo: 750
                    $cabecera[] = $rsPrpOrdenPago['ddc_numero_cuenta'];
                    $cabecera[] = $rsPrpOrdenPago['tim_codigo'];
                    $cabecera[] = str_pad((int)$importeSumado[0] . $importeSumado[1], 15, "0", STR_PAD_LEFT);
                    $cabecera[] = $rsPrpOrdenPago['tip_abreviacion'];

                    if ($rsPrpOrdenPago['tip_abreviacion'] == 'F') {
                        $fechaProceso = explode('-', $rsPrpOrdenPago['pop_fecha_proceso']);
                        $cabecera[] = $fechaProceso[0] . $fechaProceso[1] . $fechaProceso[2];
                    } else {
                        $cabecera[] = '        ';
                    }

                    if ($rsPrpOrdenPago['tip_abreviacion'] == 'H') {
                        $cabecera[] = $rsPrpOrdenPago['pop_hora_proceso'];
                    } else {
                        $cabecera[] = ' ';
                    }

                    $cabecera[] = str_pad((string)$rsPrpOrdenPago['pop_codigo'], 25, " ", STR_PAD_RIGHT);
                    $cabecera[] = str_pad((int)$rsPrpOrdenPago['numero_pagos'], 6, "0", STR_PAD_LEFT);
                    $cabecera[] = $rsPrpOrdenPago['pop_validacion'];
                    $cabecera[] = '000000000000000'; // Valor de control (uso futuro)
                    $cabecera[] = '000'; // Indicador de proceso (Código de retorno, relleno de blancos)
                    $cabecera[] = '                              '; // Descripcion asociada al código de retorno
                    $cabecera[] = '               '; // Importe máximo por registro
                    $cabecera[] = '     '; // Filler

                    $textoPlano =  implode('', $cabecera) . "\r\n";

                    fwrite($archivo, $textoPlano);

                    // Detalle
                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        $detalle = array();
                        $importeItem = explode('.', $itemDetalle['op_importe']);
                        //$importeItem = explode('.', $itemDetalle['pgd_monto_pago']);

                        $detalle[] = '002'; // Tipo de registro, valor fijo: 002
                        $detalle[] = 'R'; // RUC
                        $detalle[] = str_pad((string)$itemDetalle['pgd_rte_numero'], 12, " ", STR_PAD_RIGHT);

                        // Tipo de abono
                        if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                        {
                            $detalle[] = 'P';
                            $detalle[] = $itemDetalle['drc_numero_cuenta'];
                        } else // Codigo de cuenta interbancaria (CCI)
                        {
                            $detalle[] = 'I';
                            $detalle[] = $itemDetalle['drc_codigo_cuenta_interbancaria'];
                        }

                        $nombre_remitente_sin_tildes = $this->quitar_tildes($itemDetalle['dcu_rte_nombre']);
                        $nombre_remitente_format = preg_replace('([^A-Za-z0-9 ])', '', $nombre_remitente_sin_tildes);

                        if (strlen($nombre_remitente_format) > 40) {
                            $numero = strlen($nombre_remitente_format) - 40;
                            $detalle[] = substr($nombre_remitente_format, 0, -$numero);
                        } else {
                            $detalle[] = str_pad((string)$nombre_remitente_format, 40, " ", STR_PAD_RIGHT);
                        }

                        $detalle[] = str_pad((int)$importeItem[0] . $importeItem[1], 15, "0", STR_PAD_LEFT);

                        //$detalle[] = 'F'; // Tipo de documento -> F: Factura / B: Boleta / N: Nota de crédito
                        if ($itemDetalle['dcu_tdo_id'] == 1 || $itemDetalle['dcu_tdo_id'] == 2 || $itemDetalle['dcu_tdo_id'] == 11) // Si es factura electrónica, ḿanual o recibo por honorario electrónico
                        {
                            $serie_numero_format = 'F' . substr($itemDetalle['dcu_serie_numero'], 1);
                            $detalle[] = str_pad((string)$serie_numero_format, 13, " ", STR_PAD_RIGHT);
                        } elseif ($itemDetalle['dcu_tdo_id'] == 3) // Si es factura por regularizar
                        {
                            $detalle[] = str_pad((string)'FPEND', 13, " ", STR_PAD_RIGHT);
                        } else {
                            print_r('Error en el tipo de documento');
                            exit();
                        }

                        $detalle[] = 'N'; // Abono agrupado -> S: Abono agrupado / N: Abono individual
                        $detalle[] = '                                        '; // Referencia
                        $detalle[] = 'E'; // Indicador de aviso -> E: E-mail / C: Celular
                        $detalle[] = str_pad((string)$itemDetalle['prs_email_3'], 50, " ", STR_PAD_RIGHT);

                        $nombre = explode(' ', $itemDetalle['prs_nombres']);
                        $personaContacto = $nombre[0] . ' ' . $itemDetalle['prs_apellido_paterno'];
                        $detalle[] = str_pad((string)$personaContacto, 30, " ", STR_PAD_RIGHT);
                        $detalle[] = '  '; // Indicador de proceso
                        $detalle[] = '                              '; // Descripción
                        $detalle[] = '                  '; // Filler

                        $textoPlano2 =  implode('', $detalle) . "\r\n";

                        fwrite($archivo, $textoPlano2);
                    }

                    fclose($archivo);

                    $zip = new \ZipArchive();
                    $zip->addFile(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, $nombreArchivo);
                    $zip->close();

                    // Datos del Archivo txt
                    $datosOrdenPagoArchivo =    [
                        'poa_pop_id'             => $idOrdenPago,
                        'poa_tipo_archivo'         => 1, // Tipo archivo txt
                        'poa_nombre_archivo'    => $nombreArchivo,
                        'poa_extension'            => '.txt',
                        'poa_dir_archivo'        => constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo
                    ];

                    $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($datosOrdenPagoArchivo);

                    if ($idOrdenPagoArchivo !== FALSE) {
                        $volt = new Volt();
                        $volt->test_the_if = true;

                        $volt->rsPrpOrdenPagoArchivoTxt = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idOrdenPagoArchivo]);

                        $status = 2;
                        $data = $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_archivo_txt.tpl');
                    }
                } else {
                    $status = 1;
                    $data = 'No se puede crear el archivo TXT del BBVA Continental';
                }

                $response = ['status' => $status, 'data' => $data];

                echo json_encode($response);

                exit();
            } elseif ($rsPrpOrdenPago['pop_efi_id'] == 7) // Interbank
            {
                $nombreArchivo = $rsPrpOrdenPago['efi_abreviacion'] . '_' . $rsPrpOrdenPago['emp_abreviatura'] . '_SEMANA' . $rsPrpOrdenPago['pdi_numero'] . '_' . $rsPrpOrdenPago['tim_codigo'] . '_' . $rsPrpOrdenPago['pop_codigo'] . '.txt';

                $archivo = fopen(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, 'a+');

                if ($archivo) {
                    // Detalle
                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        $detalle = array();

                        // Código de registro
                        $detalle[] = '02';

                        // Código de beneficiario
                        $detalle[] = str_pad((string)$itemDetalle['dcu_rte_numero'], 20, " ", STR_PAD_RIGHT);

                        // Tipo documento de pago
                        if ($itemDetalle['dcu_tdo_id'] == 1 || $itemDetalle['dcu_tdo_id'] == 2 || $itemDetalle['dcu_tdo_id'] == 11) // Factura electrónica, manual o recibo por honorario electrónico
                        {
                            $numeroFacturaFormat = substr($itemDetalle['dcu_serie_numero'], 1);

                            $detalle[] = 'F';
                            $detalle[] = str_pad((string)$numeroFacturaFormat, 20, " ", STR_PAD_RIGHT);
                        } else {
                            print_r('Error en el tipo de documento');
                            exit();
                        }

                        // Fecha de vencimiento del documento
                        $fechaVencimientoDocumento = explode('-', $itemDetalle['dcu_fecha_vencimiento']);

                        $detalle[] = $fechaVencimientoDocumento[0] . $fechaVencimientoDocumento[1] . $fechaVencimientoDocumento[2];

                        // Moneda del abono
                        if ($itemDetalle['tim_id'] == 1) // Soles
                        {
                            $detalle[] = '01';
                        } else // Dólares
                        {
                            $detalle[] = '10';
                        }

                        // Importe del abono
                        //$importeItem = explode('.', $itemDetalle['pgd_monto_pago']);
                        $importeItem = explode('.', $itemDetalle['op_importe']);
                        $detalle[] = str_pad((int)$importeItem[0] . $importeItem[1], 15, "0", STR_PAD_LEFT);

                        // Filler (campo en blanco)
                        $detalle[] = ' ';

                        // Tipo de abono
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = '11'; // Para cheque de gerencia
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                $detalle[] = '09';
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = '99'; // Para Abono en Cuenta en Otro Banco
                            }
                        } elseif ($itemDetalle['pfp_id'] == 1) // Si es efectivo
                        {
                            print_r('Error en el tipo de abono');
                            exit();
                        }

                        // Tipo de cuenta
                        if ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                if ($itemDetalle['drc_tcu_id'] == 1) // Cuenta corriente
                                {
                                    $detalle[] = '001';
                                } elseif ($itemDetalle['drc_tcu_id'] == 2) {
                                    $detalle[] = '002';
                                } else {
                                    print_r('Error en el tipo de cuenta');
                                    exit();
                                }
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = '   ';
                            }
                        } else {
                            $detalle[] = '   ';
                        }

                        // Moneda de cuenta del beneficiario
                        if ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                if ($itemDetalle['drc_tim_id'] == 1) // Soles
                                {
                                    $detalle[] = '01';
                                } else // Dólares
                                {
                                    $detalle[] = '10';
                                }
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = '  ';
                            }
                        } else {
                            $detalle[] = '  ';
                        }

                        // Código de oficina y número de cuenta
                        if ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                // Código de oficina (Primeros 3 dígitos del número de cuenta)
                                $detalle[] = substr($itemDetalle['drc_numero_cuenta'], 0, 3);

                                // Número de cuenta (10 dígitos posteriores al código de oficina del número de cuenta)
                                $numeroCuentaFormat = substr($itemDetalle['drc_numero_cuenta'], 3);
                                $detalle[] = str_pad((string)$numeroCuentaFormat, 20, " ", STR_PAD_RIGHT);
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = '   ';
                                $detalle[] = $itemDetalle['drc_codigo_cuenta_interbancaria'];
                            }
                        } else {
                            print_r('Error en el número de cuenta');
                            exit();
                        }

                        // Tipo de persona
                        $detalle[] = 'C';

                        // Tipo documento de identidad
                        $detalle[] = '02';

                        // Número de documento de identidad
                        $detalle[] = str_pad((string)$itemDetalle['pgd_rte_numero'], 15, " ", STR_PAD_RIGHT);

                        // Nombre del beneficiario
                        if (strlen($itemDetalle['pgd_rte_nombre']) > 60) {
                            $numero = strlen($itemDetalle['pgd_rte_nombre']) - 61;
                            $detalle[] = substr($itemDetalle['pgd_rte_nombre'], 0, -$numero);
                        } else {
                            $detalle[] = str_pad((string)$itemDetalle['pgd_rte_nombre'], 60, " ", STR_PAD_RIGHT);
                        }

                        // Moneda monto intangible CTS
                        $detalle[] = '  ';

                        // Monto intangible CTS
                        $detalle[] = '               ';

                        // Filler
                        $detalle[] = '      ';

                        // Número de celular
                        $detalle[] = '                                        ';

                        // Correo electrónico
                        $detalle[] = str_pad((string)$itemDetalle['prs_email_3'], 140, " ", STR_PAD_RIGHT);

                        $textoPlano =  implode('', $detalle) . "\r\n";

                        fwrite($archivo, $textoPlano);
                    }

                    fclose($archivo);

                    $zip = new \ZipArchive();
                    $zip->addFile(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, $nombreArchivo);
                    $zip->close();

                    // Datos del Archivo txt
                    $datosOrdenPagoArchivo =    [
                        'poa_pop_id'             => $idOrdenPago,
                        'poa_tipo_archivo'         => 1, // Tipo archivo txt
                        'poa_nombre_archivo'    => $nombreArchivo,
                        'poa_extension'            => '.txt',
                        'poa_dir_archivo'        => constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo
                    ];

                    $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($datosOrdenPagoArchivo);

                    if ($idOrdenPagoArchivo !== FALSE) {
                        $volt = new Volt();
                        $volt->test_the_if = true;

                        $volt->rsPrpOrdenPagoArchivoTxt = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idOrdenPagoArchivo]);

                        $status = 2;
                        $data = $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_archivo_txt.tpl');
                    }
                } else {
                    $status = 1;
                    $data = 'No se puede crear el archivo TXT de Interbank';
                }

                $response = ['status' => $status, 'data' => $data];

                echo json_encode($response);

                exit();
            } elseif ($rsPrpOrdenPago['pop_efi_id'] == 9) // Scotiabank
            {
                $nombreArchivo = $rsPrpOrdenPago['efi_abreviacion'] . '_' . $rsPrpOrdenPago['emp_abreviatura'] . '_SEMANA' . $rsPrpOrdenPago['pdi_numero'] . '_' . $rsPrpOrdenPago['tim_codigo'] . '_' . $rsPrpOrdenPago['pop_codigo'] . '.txt';

                $archivo = fopen(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, 'a+');

                if ($archivo) {
                    // Detalle
                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        $detalle = array();
                        $importeItem = explode('.', $itemDetalle['pgd_monto_pago']);

                        $detalle[] = str_pad((string)$itemDetalle['pgd_rte_numero'], 11, " ", STR_PAD_RIGHT); // Número de RUC

                        // Razón social (No debe exceder de 60 caracteres)
                        if (strlen($itemDetalle['pgd_rte_nombre']) > 60) {
                            $numero = strlen($itemDetalle['pgd_rte_nombre']) - 60;
                            $detalle[] = substr($itemDetalle['pgd_rte_nombre'], 0, -$numero);
                        } else {
                            $detalle[] = str_pad((string)$itemDetalle['pgd_rte_nombre'], 60, " ", STR_PAD_RIGHT);
                        }

                        $numeroDocumento = substr($itemDetalle['dcu_serie'], 1) . '-' . $itemDetalle['dcu_numero'];

                        $detalle[] =  str_pad((string)$numeroDocumento, 14, " ", STR_PAD_RIGHT); // Número Factura / Documento

                        $fechaDocumento = explode('-', $itemDetalle['dcu_fecha_emision']);

                        $detalle[] = $fechaDocumento[0] . $fechaDocumento[1] . $fechaDocumento[2];

                        $detalle[] = str_pad((int)$importeItem[0] . $importeItem[1], 11, "0", STR_PAD_LEFT);

                        // Forma de pago
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = 1; // Para cheque de gerencia
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                if ($itemDetalle['drc_tcu_id'] == 1) // Corriente
                                {
                                    $detalle[] = 2; // Para Abono en Cuenta Corriente Scotiabank
                                } else // Ahorros
                                {
                                    $detalle[] = 3; // Para Abono en Cuenta Ahorros Scotiabank
                                }
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = 4; // Para Abono en Cuenta en Otro Banco
                            }
                        }

                        $detalle[] = substr($itemDetalle['drc_numero_cuenta'], 0, 3); // Código de oficina (3 primero dígitos del número de cuenta)

                        $detalle[] = substr($itemDetalle['drc_numero_cuenta'], 3); // Número de cuenta

                        // Single play. Marca para cheques de gerencia(se representa con un asterisco).
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = '*';
                        } else {
                            $detalle[] = ' ';
                        }

                        $detalle[] = str_pad((string)$itemDetalle['prs_email_3'], 30, " ", STR_PAD_RIGHT); // Correo electrónico

                        // CCI
                        if ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 2) // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = $itemDetalle['drc_codigo_cuenta_interbancaria'];
                            } else // Cuenta
                            {
                                $detalle[] = '                    ';
                            }
                        }

                        $detalle[] = ' '; // Factoring(F)

                        $detalle[] = '          '; // Fecha vencimiento de la modalidad Factoring

                        $detalle[] = ' '; // Pagos al exterior(*)

                        $textoPlano =  implode('', $detalle) . "\r\n";

                        fwrite($archivo, $textoPlano);
                    }

                    fclose($archivo);

                    $zip = new \ZipArchive();
                    $zip->addFile(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, $nombreArchivo);
                    $zip->close();

                    // Datos del Archivo txt
                    $datosOrdenPagoArchivo =    [
                        'poa_pop_id'             => $idOrdenPago,
                        'poa_tipo_archivo'         => 1, // Tipo archivo txt
                        'poa_nombre_archivo'    => $nombreArchivo,
                        'poa_extension'            => '.txt',
                        'poa_dir_archivo'        => constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo
                    ];

                    $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($datosOrdenPagoArchivo);

                    if ($idOrdenPagoArchivo !== FALSE) {
                        $volt = new Volt();
                        $volt->test_the_if = true;

                        $volt->rsPrpOrdenPagoArchivoTxt = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idOrdenPagoArchivo]);

                        $status = 2;
                        $data = $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_archivo_txt.tpl');
                    }
                } else {
                    $status = 1;
                    $data = 'No se puede crear el archivo TXT de Scotiabank';
                }

                $response = ['status' => $status, 'data' => $data];

                echo json_encode($response);

                exit();
            }
        }
    }

    public function getArchivoTxt()
    {
        $nombreArchivoTxt = $_POST['nombre_archivo'];
        $rutaArchivoTxt = $_POST['ruta_archivo'];

        if ($nombreArchivoTxt != '' && $rutaArchivoTxt != '') {
            if (file_exists($rutaArchivoTxt)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $nombreArchivoTxt . '"');
                header('Content-Transfer-Encoding: binary');
                header('Cache-Control: must-revalidate');
                header('Content-Length: ' . filesize($rutaArchivoTxt));

                try {
                    $page = file_get_contents($rutaArchivoTxt);
                    echo $page;
                    header('Set-Cookie: fileDownload=true; path=/');
                } catch (Exception $e) {
                    header('Set-Cookie: fileDownload=false; path=/');
                }
                exit();
            } else {
                echo 'here';
            }
        }
    }

    public function eliminarOrdenPago()
    {
        $idOrdenPago = $_POST['idOrdenPago'];

        if ($idOrdenPago != '') {
            global $scs;

            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
            $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

            $tblPrpOrdenPago->update(['pop_eliminado' => 1], ['conditions' => 'pop_id = ?', 'bind' => [$idOrdenPago]]);

            // Registrar suceso
            $scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO, $idOrdenPago, HITO_PROGRAMACION_ORDEN_PAGO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getAll(['ppd_pop_id' => $idOrdenPago]);

            if (count($rsPrpOrdenPagoDetalle) > 0) {
                foreach ($rsPrpOrdenPagoDetalle as $item) {
                    $tblPrpOrdenPagoDetalle->update(['ppd_eliminado' => 1], ['conditions' => 'ppd_id = ?', 'bind' => [$item['ppd_id']]]);
                    $tblPrpProgramacionDetalle->cambiarSituacion($item['ppd_pgd_id'], DCN_DOCUMENTO_PROGRAMACION_ITEM_SITUACION_FUERA_ORDEN_PAGO); // Fuera orden de pago

                    // Registrar suceso
                    $scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO_DETALLE, $item['ppd_id'], HITO_PROGRAMACION_ORDEN_PAGO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                }
            }
        }
    }

    public function cargarListaArchivos()
    {
        echo (new Programacion_Fe_Wgt_ListadoArchivosCargados())->render();
    }

    public function jsonEstados()
    {
        header('Content-Type: application/json');

        $jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
        $jsonEstado[] = ['id' => '1', 'name' => 'Ingresado'];
        $jsonEstado[] = ['id' => '2', 'name' => 'Aprobado'];
        $jsonEstado[] = ['id' => '3', 'name' => 'Desaprobado'];
        $jsonEstado[] = ['id' => '4', 'name' => 'Ejecutado'];
        $jsonEstado[] = ['id' => '5', 'name' => 'Pagado'];

        echo json_encode($jsonEstado);
    }

    public function jsonBancos()
    {
        header('Content-Type: application/json');

        $jsonBanco[] = ['id' => '0', 'name' => 'No asignado'];
        $jsonBanco[] = ['id' => '1', 'name' => 'Banco de la Nación'];
        $jsonBanco[] = ['id' => '2', 'name' => 'BCP'];
        $jsonBanco[] = ['id' => '3', 'name' => 'BanBif'];
        $jsonBanco[] = ['id' => '4', 'name' => 'Banco Financiero'];
        $jsonBanco[] = ['id' => '5', 'name' => 'BBVA Continental'];
        $jsonBanco[] = ['id' => '6', 'name' => 'Citibank Perú'];
        $jsonBanco[] = ['id' => '7', 'name' => 'Interbank'];
        $jsonBanco[] = ['id' => '8', 'name' => 'MiBanco'];
        $jsonBanco[] = ['id' => '9', 'name' => 'Scotiabank Perú'];
        $jsonBanco[] = ['id' => '10', 'name' => 'Banco GNB Perú'];
        $jsonBanco[] = ['id' => '11', 'name' => 'Banco Falabella'];
        $jsonBanco[] = ['id' => '12', 'name' => 'Banco Ripley'];
        $jsonBanco[] = ['id' => '13', 'name' => 'Banco Santander Perú'];
        $jsonBanco[] = ['id' => '14', 'name' => 'Banco Azteca'];
        $jsonBanco[] = ['id' => '15', 'name' => 'Banco Cencosud'];
        $jsonBanco[] = ['id' => '16', 'name' => 'ICBC PERU BANK'];
        $jsonBanco[] = ['id' => '17', 'name' => 'Banco de Comercio'];

        echo json_encode($jsonBanco);
    }

    public function getConstanciaPago()
    {
        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        if ($_POST['idDocumento'] != '') {
            $idDocumento = $_POST['idDocumento'];
            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenPagoByDocumento($idDocumento);

            if ($rsPrpOrdenPago !== FALSE) {
                if (file_exists($rsPrpOrdenPago['poa_dir_archivo'])) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $rsPrpOrdenPago['poa_nombre_archivo'] . '"');
                    header('Content-Transfer-Encoding: binary');
                    header('Cache-Control: must-revalidate');
                    header('Content-Length: ' . filesize($rsPrpOrdenPago['poa_dir_archivo']));

                    try {
                        $page = file_get_contents($rsPrpOrdenPago['poa_dir_archivo']);
                        echo $page;
                        header('Set-Cookie: fileDownload=true; path=/');
                    } catch (Exception $e) {
                        header('Set-Cookie: fileDownload=false; path=/');
                    }
                    exit();
                } else {
                    echo 'fallo';
                }
            }
        } elseif ($_POST['idCuota'] != '') {
            $idCuota = $_POST['idCuota'];
            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenPagoByCuota($idCuota);

            if ($rsPrpOrdenPago !== FALSE) {
                if (file_exists($rsPrpOrdenPago['poa_dir_archivo'])) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $rsPrpOrdenPago['poa_nombre_archivo'] . '"');
                    header('Content-Transfer-Encoding: binary');
                    header('Cache-Control: must-revalidate');
                    header('Content-Length: ' . filesize($rsPrpOrdenPago['poa_dir_archivo']));

                    try {
                        $page = file_get_contents($rsPrpOrdenPago['poa_dir_archivo']);
                        echo $page;
                        header('Set-Cookie: fileDownload=true; path=/');
                    } catch (Exception $e) {
                        header('Set-Cookie: fileDownload=false; path=/');
                    }
                    exit();
                } else {
                    echo 'fallo';
                }
            }
        } elseif ($_POST['idOrden'] != '') {
            $idOrden = $_POST['idOrden'];
            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenPagoByOrden($idOrden);

            if ($rsPrpOrdenPago !== FALSE) {
                if (file_exists($rsPrpOrdenPago['poa_dir_archivo'])) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $rsPrpOrdenPago['poa_nombre_archivo'] . '"');
                    header('Content-Transfer-Encoding: binary');
                    header('Cache-Control: must-revalidate');
                    header('Content-Length: ' . filesize($rsPrpOrdenPago['poa_dir_archivo']));

                    try {
                        $page = file_get_contents($rsPrpOrdenPago['poa_dir_archivo']);
                        echo $page;
                        header('Set-Cookie: fileDownload=true; path=/');
                    } catch (Exception $e) {
                        header('Set-Cookie: fileDownload=false; path=/');
                    }
                    exit();
                } else {
                    echo 'fallo';
                }
            }
        } elseif ($_POST['idOrdenPago'] != '') {
            $idOrdenPago = $_POST['idOrdenPago'];
            $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $idOrdenPago, 'poa_tipo_archivo' => 2, 'poa_eliminado' => 0]);

            if ($rsPrpOrdenPagoArchivo !== FALSE) {
                if (file_exists($rsPrpOrdenPagoArchivo['poa_dir_archivo'])) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $rsPrpOrdenPagoArchivo['poa_nombre_archivo'] . '"');
                    header('Content-Transfer-Encoding: binary');
                    header('Cache-Control: must-revalidate');
                    header('Content-Length: ' . filesize($rsPrpOrdenPagoArchivo['poa_dir_archivo']));

                    try {
                        $page = file_get_contents($rsPrpOrdenPagoArchivo['poa_dir_archivo']);
                        echo $page;
                        header('Set-Cookie: fileDownload=true; path=/');
                    } catch (Exception $e) {
                        header('Set-Cookie: fileDownload=false; path=/');
                    }
                    exit();
                } else {
                    echo 'fallo';
                }
            }
        } else {
            print_r("Error general");
            exit();
        }
    }

    public function getVoucherOrdenPago()
    {
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        if ($_POST['idVoucher'] != '') {
            $idVoucher = $_POST['idVoucher'];
            $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idVoucher, 'poa_tipo_archivo' => 3, 'poa_eliminado' => 0]);

            if ($rsPrpOrdenPagoDetalleArchivo !== FALSE) {
                if (file_exists($rsPrpOrdenPagoArchivo['poa_dir_archivo'])) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $rsPrpOrdenPagoArchivo['poa_nombre_archivo'] . '"');
                    header('Content-Transfer-Encoding: binary');
                    header('Cache-Control: must-revalidate');
                    header('Content-Length: ' . filesize($rsPrpOrdenPagoArchivo['poa_dir_archivo']));

                    try {
                        $page = file_get_contents($rsPrpOrdenPagoArchivo['poa_dir_archivo']);
                        echo $page;
                        header('Set-Cookie: fileDownload=true; path=/');
                    } catch (Exception $e) {
                        header('Set-Cookie: fileDownload=false; path=/');
                    }
                    exit();
                } else {
                    echo 'fallo';
                }
            }
        } else {
            print_r("Error general");
            exit();
        }
    }

    public function cambiarSemanaOrdenPago()
    {
        header('Content-Type: application/json');

        if ($_POST['LO_iptIdOrdenPago'] == '') {
            $error['LO_iptIdOrdenPago'] = 'Orden de pago no encontrada';
        }

        if ($_POST['LO_iptPeriodoSemana'] == 0) {
            $error['LO_iptPeriodoSemana'] = 'Seleccione una semana';
        }

        if (count($error) > 0) {
            $response = ['status' => STATUS_FAIL, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

        $datosUpdateOrdenPago = [
            'pop_pdi_id' => $_POST['LO_iptPeriodoSemana'],
        ];

        $tblPrpOrdenPago->update($datosUpdateOrdenPago, ['conditions' => 'pop_id = ?', 'bind' => [$_POST['LO_iptIdOrdenPago']]]);

        echo json_encode(['status' => STATUS_OK]);
        exit();
    }
}
