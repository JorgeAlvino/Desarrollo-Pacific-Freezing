<?php
class Main_Fe_Svc_ProcesosListadoHelpdesk
{
    public function listadoIncidencia()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_mi_cuenta']['listado_incidencia']['filters'] = $_POST['params'];

            $params = json_decode($_POST['params']);
            //var_dump($params);
        }

        $tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

        $rsHelpdeskIncidencia = $tblHelpdeskIncidencia->getListadoIncidenciaOrigen($params);

        $listadoIncidencia = [];

        if (count($rsHelpdeskIncidencia['rs']) > 0) {

            foreach ($rsHelpdeskIncidencia['rs'] as $item) {
                $tool = '<a id="tool' . $item['hin_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['hin_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LI_lnkVerIncidencia" data-idincidencia="' . $item['hin_id'] . '" href="#main/helpdesk-ver-incidencia/' . $item['hin_id'] . '"><i class="material-icons">assignment</i> <span>Ver incidencia</span></a></li>';

                if ($item['hin_estado'] == 1) {
                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LI_lnkEditarIncidencia" href="#" data-idincidencia="' . $item['hin_id'] . '"><i class="material-icons">edit</i> <span>Editar</span></a></li>';

                    $tool .= '<li class="mdl-menu__item"><a class="LI_lnkEliminarIncidencia" data-idincidencia="' . $item['hin_id'] . '" href="/main/wsg/procesos-listado-helpdesk/eliminar-incidencia"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                } else {
                    $tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">edit</i> <span>Editar</span></p></li>';

                    $tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
                }

                $tool .= '</ul>';


                $listadoIncidencia[] = [
                    'tool' => $tool,
                    'incidencia_id' => $item['hin_id'],
                    'categoria' => $item['hca_nombre'],
                    'tipo' => $item['hta_nombre'],
                    'descripcion' => bmgRecortar($item['hin_descripcion'], 120),
                    'fecha_registro' => $item['hin_fecha_registro'],
                    'hora_registro' => $item['hin_hora_registro'],
                    //'estado_format' => $estados[$item['hin_estado']],
                    'estado_format' => $item['hes_nombre'],
                    'estado' => $item['hin_estado']
                ];
            }
        }

        $response = ['data' => $listadoIncidencia, 'count' => $rsHelpdeskIncidencia['total']];

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function contenidoNuevaIncidencia()
    {
        echo Main_Fe_Wgt_ContenidoNuevaIncidencia::render();
    }

    public function contenidoEditarIncidencia()
    {
        echo Main_Fe_Wgt_ContenidoEditarIncidencia::render();
    }

    public function guardarIncidencia()
    {
        header('Content-Type: application/json');
        
        if ($_POST['HI_iptCategoria'] == 0) {
            $error['HI_iptCategoria'] = 'Seleccione una categoría';
        }

        if ($_POST['HI_iptTipoAtencion'] == 0) {
            $error['HI_iptTipoAtencion'] = 'Seleccione un tipo de atención';
        }

        if ($_POST['HI_iptNroCelular'] == '') {
            $error['HI_iptNroCelular'] = 'Ingrese el número';
        }

        if ($_POST['HI_iptDescripcion'] == '') {
            $error['HI_iptDescripcion'] = 'Describa el incidente';
        }
        
        if ($_POST['HI_iptlocalidad'] == '') {
            $error['HI_iptlocalidad'] = 'Selecciona la localidad';
        }
        
        if ($_POST['HI_iptArea'] == 0) {
            $error['HI_iptArea'] = 'Selecciona el area';
        }
        
        if ($_POST['HI_iptArchivoTmp'] == '') {
            $error['HI_iptAdjunto'] = 'Selecciona el area';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        if (strlen($_POST['HI_iptNroCelular']) > 10) {
            $_POST['HI_iptNroCelular'] = substr($_POST['HI_iptNroCelular'], 0, 10);
        }

        $tblLocalidad = new Main_Ds_Localidad();

        $idLocalidad = $tblLocalidad->getLocalidadPorIp($_SESSION[FE_USER_SESSION]['__ip_local']);

        $fechaRegistro = new DateTime();

        $dataIncidencia = [
            'hin_hca_id'            => $_POST['HI_iptCategoria'],
            'hin_hta_id'            => $_POST['HI_iptTipoAtencion'],
            'hin_descripcion'       => $_POST['HI_iptDescripcion'],
            'hin_emp_id'            => $_SESSION[FE_USER_SESSION]['__empresa']['emp_id'],
            'hin_ema_id'            => $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'],
            /*'hin_loc_id'            => $idLocalidad,*/
            'hin_loc_id'			=> $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
            'hin_estado'            => 1,
            'hin_ip'                => $_SESSION[FE_USER_SESSION]['__ip_local'],
            'hin_celular'           => $_POST['HI_iptNroCelular'],
            'hin_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
            'hin_hora_registro'     => $fechaRegistro->format('H:i:s'),
            'hin_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
            'hin_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
            'hin_area_id'			=> $_POST['HI_iptArea']
        ];

        $tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

        $idIncidencia = $tblHelpdeskIncidencia->insert($dataIncidencia);

        if ($idIncidencia) {
            if ($_POST['HI_iptArchivoNombreUpload'] != '' && $_POST['HI_iptArchivoExtUpload'] != '' && $_POST['HI_iptArchivoTmp'] != '') {
                $dataIncidenciaAdjunto = [
                    'hia_hin_id'            => $idIncidencia,
                    'hia_nombre'            => $_POST['HI_iptArchivoNombreUpload'],
                    'hia_extencion'         => $_POST['HI_iptArchivoExtUpload'],
                    'hia_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'hia_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];

                $tblHelpdeskIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

                $idIncidenciaAdjunto = $tblHelpdeskIncidenciaAdjunto->insert($dataIncidenciaAdjunto);

                if ($idIncidenciaAdjunto) {
                    @rename(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $_POST['HI_iptArchivoTmp'], DATA_DIR . DS . 'file' . DS . 'incidencia_adjunto' . DS . 'ina_' . $idIncidenciaAdjunto . '.' . $_POST['HI_iptArchivoExtUpload']);
                }
            }

            //registro sucesos
            global $scs;
            $idSuceso = $scs->registrarSuceso(PROC_HELPDESK, $idIncidencia, HITO_HELPDESK_ENVIADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $dataIncidencia);

            //registro notificacion
            global $ntf;
            $ntf->notificarEnvioIncidencia($idSuceso, $idIncidencia);

            //enviar correos a los asociados al módulo Helpdesk
            exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskEnviado.php " . $idIncidencia . " >/dev/null 2>&1 &");
        }

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function cargarAdjunto()
    {
        header('Content-Type: application/json');

        $strRandom = strtolower(bmgRandomString('6'));

        $file = [];

        $archivo = new Upload($_FILES['HI_iptAdjunto']);

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $strRandom;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . 'file' . DS . 'tmp');

            if ($archivo->processed) {
                $file = [
                    'nombre' => $archivo->file_src_name_body,
                    'extencion' => $archivo->file_src_name_ext,
                    'file' => $strRandom . '.' . $archivo->file_src_name_ext
                ];

                $archivo->Clean();
            }
        }

        echo json_encode($file);
    }

    public function descargarAdjunto()
    {
        if ($_POST['idAdjunto'] != '') {
            $tblHelpdeskIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

            $rsHelpdeskIncidenciaAdjunto = $tblHelpdeskIncidenciaAdjunto->getRow(['hia_id' => $_POST['idAdjunto']]);

            if ($rsHelpdeskIncidenciaAdjunto !== FALSE) {
                if (file_exists(DATA_DIR . DS . 'file' . DS . 'incidencia_adjunto' . DS . 'ina_' . $rsHelpdeskIncidenciaAdjunto['hia_id'] . '.' . $rsHelpdeskIncidenciaAdjunto['hia_extencion'])) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . 'ina_' . $rsHelpdeskIncidenciaAdjunto['hia_id'] . '_' . $rsHelpdeskIncidenciaAdjunto['hia_nombre'] . '.' . $rsHelpdeskIncidenciaAdjunto['hia_extencion'] . '"');
                    header('Content-Transfer-Encoding: binary');
                    header('Cache-Control: must-revalidate');
                    header('Content-Length: ' . filesize(DATA_DIR . DS . 'file' . DS . 'incidencia_adjunto' . DS . 'ina_' . $rsHelpdeskIncidenciaAdjunto['hia_id'] . '.' . $rsHelpdeskIncidenciaAdjunto['hia_extencion']));

                    try {
                        $page = file_get_contents(DATA_DIR . DS . 'file' . DS . 'incidencia_adjunto' . DS . 'ina_' . $rsHelpdeskIncidenciaAdjunto['hia_id'] . '.' . $rsHelpdeskIncidenciaAdjunto['hia_extencion']);
                        echo $page;
                        header('Set-Cookie: fileDownload=true; path=/');
                    } catch (Exception $e) {
                        header('Set-Cookie: fileDownload=false; path=/');
                    }
                    exit();
                }
            }
        }
    }

    public function actualizarIncidencia()
    {
        header('Content-Type: application/json');

        if ($_POST['HI_iptCategoria'] == 0) {
            $error['HI_iptCategoria'] = 'Seleccione una categoría';
        }

        if ($_POST['HI_iptTipoAtencion'] == 0) {
            $error['HI_iptTipoAtencion'] = 'Seleccione un tipo de atención';
        }

        if ($_POST['HI_iptNroCelular'] == '') {
            $error['HI_iptNroCelular'] = 'Ingrese el número';
        }

        if ($_POST['HI_iptDescripcion'] == '') {
            $error['HI_iptDescripcion'] = 'Describa el incidente';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $dataIncidencia = [
            'hin_hca_id' => $_POST['HI_iptCategoria'],
            'hin_hta_id' => $_POST['HI_iptTipoAtencion'],
            'hin_celular' => $_POST['HI_iptNroCelular'],
            'hin_descripcion' => $_POST['HI_iptDescripcion']
        ];

        $tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

        $tblHelpdeskIncidencia->update($dataIncidencia, ['conditions' => 'hin_id = ?', 'bind' => $_POST['HI_iptIdIncidencia']]);

        if ($_POST['HI_iptArchivoNombreUpload'] != '' && $_POST['HI_iptArchivoExtUpload'] != '' && $_POST['HI_iptArchivoTmp'] != '') {
            $tblHelpdeskIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

            $tblHelpdeskIncidenciaAdjunto->update(['hia_eliminado' => 1], ['conditions' => 'hia_hin_id = ?', 'bind' => $_POST['HI_iptIdIncidencia']]);

            $fechaRegistro = new DateTime();

            $dataIncidenciaAdjunto = [
                'hia_hin_id' => $_POST['HI_iptIdIncidencia'],
                'hia_nombre' => $_POST['HI_iptArchivoNombreUpload'],
                'hia_extencion' => $_POST['HI_iptArchivoExtUpload'],
                'hia_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                'hia_hora_registro' => $fechaRegistro->format('H:i:s')
            ];


            $idIncidenciaAdjunto = $tblHelpdeskIncidenciaAdjunto->insert($dataIncidenciaAdjunto);

            if ($idIncidenciaAdjunto) {
                @rename(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $_POST['HI_iptArchivoTmp'], DATA_DIR . DS . 'file' . DS . 'incidencia_adjunto' . DS . 'ina_' . $idIncidenciaAdjunto . '.' . $_POST['HI_iptArchivoExtUpload']);
            }
        }

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function eliminarIncidenciaArchivoAdjunto()
    {
        header('Content-Type: application/json');

        $status = 1;

        if ($_POST['idAdjunto'] != '') {
            //$arrFileInfo = explode(':', $_POST['fileNames']);

            $tblHelpdeskIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

            $rsHelpdeskIncidenciaAdjunto = $tblHelpdeskIncidenciaAdjunto->getRow(['hia_id' => $_POST['idAdjunto']]);

            if ($rsHelpdeskIncidenciaAdjunto !== FALSE) {
                $tblHelpdeskIncidenciaAdjunto->update(['hia_eliminado' => 1], ['conditions' => 'hia_id = ?', 'bind' => $_POST['idAdjunto']]);

                $status = 2;
            }
            //var_dump($rsHelpdeskIncidenciaAdjunto);
        }

        echo json_encode(['status' => $status]);
    }

    public function eliminarIncidencia()
    {
        if ($_POST['idIncidencia'] != '') {
            $tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

            $tblHelpdeskIncidencia->update(['hin_eliminado' => 1], ['conditions' => 'hin_id = ?', 'bind' => [$_POST['idIncidencia']]]);
        }
    }
}
