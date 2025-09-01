<?php
class Main_Fe_Svc_Ws
{
    public function doLogin()
    {
        $tblUsuario = new Usuarios_Ds_Usuario();

        if (!$tblUsuario->usuarioActivo($_POST['iptUsuario'])) {
            $result = array('status' => 1, 'data' => array('loginmsg' => 'Usuario no activo'));
            echo Zend_Json::encode($result);
            exit();
        }

        $result = ftnLogin('usu_usuario', 'usu_clave_', 'ws_usuario', [], FE_USER_SESSION, $_POST['iptUsuario'], $_POST['iptPassword'], true);

        if ($result == 1) {
            //Preparar datos establecidos para el WebApp
            $tblPersona = new Personas_Ds_Persona();
            $tblPersona->setConfigPersona();

            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblPersonaEmpresa->getConfigPersonaEmpresa();
            $tblPersonaEmpresa->getConfigPersonaEmpresaEntornoTrabajo();
            $tblPersonaEmpresa->getConfigPersonaEmpresaAreaCargo();

            $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
            $tblPersonaEmpresaOrganizacion->getConfigPersonaEmpresaOrganizacion();
            $tblPersonaEmpresaOrganizacion->getConfigPersonaEmpresaOrganizacionEntornoTrabajo();

            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblEmpresa->getConfigEmpresa();

            $result = array('status' => STATUS_OK, 'tipo' => 'IN');
            echo Zend_Json::encode($result);
            exit();
        } else {
            $result = array('status' => STATUS_FAIL, 'data' => array('loginmsg' => 'Error al iniciar sesión'));
            echo Zend_Json::encode($result);
            exit();
        }
    }

    public function doReLogin()
    {
        header('Content-type: application/json');

        $tblUsuario = new Usuarios_Ds_Usuario();

        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION['app']['usu_id']]);

        if ($rsUsuario !== false) {
            if ($_POST['BP_iptPassword'] == ftnDecrypt($rsUsuario['usu_clave_'])) {
                $result = ['status' => STATUS_OK, 'tipo' => 'RE-IN'];
            } else {
                $result = ['status' => STATUS_FAIL, 'data' => 'Clave incorrecta'];
            }
        } else {
            $result = ['status' => STATUS_FAIL, 'data' => 'Error con el usuario'];
        }

        echo json_encode($result);
        exit();
    }

    public function logOff()
    {
        unset($_SESSION[FE_USER_SESSION]);

        unset($_SESSION['_preparePedido']);

        bmgRedirect(BASE_WEB_ROOT);
    }

    public function mainContentDialogAlert()
    {
        (new Main_Fe_Wgt_MainContentDialogAlert())->render();
    }

    public function mainContentDialogConfirm()
    {
        (new Main_Fe_Wgt_MainContentDialogConfirm())->render();
    }

    public function configEntornotrabajo()
    {
        (new Main_Fe_Wgt_MainDialogConfigEntornoTrabajo())->render();
    }

    public function getListaOptionsPersonaEmpresaOrganizaciones()
    {
        (new Main_Fe_Wgt_ListaOptionsPersonaEmpresaOrganizaciones())->render();
    }

    public function guardarEntornoTrabajo()
    {
        header('Content-Type: application/json');

        if ($_POST['BP_iptEmpresa'] == '0') {
            $error['BP_iptEmpresa'] = 'Seleccione la Empresa';
        }

        if ($_POST['BP_iptEmpresaOrganizacion'] == '0') {
            $error['BP_iptEmpresaOrganizacion'] = 'Seleccione la Organización';
        }

        if (count($error) > 0) {
            $response = array('status' => STATUS_FAIL, 'error' => $error);

            echo json_encode($response);

            exit();
        }

        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblPersonaEmpresa->setConfigPersonaEmpresaEntornoTrabajo($_POST['BP_iptEmpresa']);
        $tblPersonaEmpresa->getConfigPersonaEmpresaEntornoTrabajo();

        $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
        $tblPersonaEmpresaOrganizacion->setConfigPersonaEmpresaOrganizacionEntornoTrabajo($_POST['BP_iptEmpresa'], $_POST['BP_iptEmpresaOrganizacion']);
        $tblPersonaEmpresaOrganizacion->getConfigPersonaEmpresaOrganizacionEntornoTrabajo();

        unset($_SESSION['_preparePedido']);
        unset($_SESSION['_listadoDocumentoAntiguo']);
        unset($_SESSION['_listadoDocumentoNuevo']);

        $response = array('status' => STATUS_OK);

        echo json_encode($response);

        exit();
    }

    public function getJabberd()
    {
        header('Content-Type: application/json');

        $status = STATUS_FAIL;

        if (bmgLogged(FE_USER_SESSION)) {
            if ($_POST['cert'] != '') {
                $status = STATUS_OK;

                $datosAcceso = array(
                    'user' => JBBRD_USER_TO,
                    'host' => SERVER_JBBRD,
                    'pss' => bmgDecrypt(JBBRD_USER_TO_PSS)
                );
            }
        }

        echo json_encode(array('status' => $status, 'data' => $datosAcceso));

        exit();
    }

    public function getNotificaciones()
    {
        header('Content-Type: application/json');

        $response = (new Main_Fe_Wgt_ListaNotificaciones())->render();

        echo json_encode(array('status' => STATUS_OK, 'data' => $response));
    }

    public function getNotificacionesAgenda()
    {
        header('Content-Type: application/json');

        $response = (new Main_Fe_Wgt_ListaNotificacionesAgenda())->render();

        echo json_encode(array('status' => STATUS_OK, 'data' => $response));
    }

     public function actualizarNotificacion()
    {
        $idNotificacion = $_POST['idNotificacion'];
        
        $tblNotificacion = new Fw_Ds_Notificacion();
        
        if($idNotificacion != 'all'){
        	
        	$tblNotificacion->actualizarNotificacion($idNotificacion);
        
        }else{

        	$tblNotificacion->actualizarNotificacion();
        }
    }

    public function verificarActualizarNotificacion()
    {
        $idNotificacion = $_POST['idNotificacion'];

        $tblNotificacion = new Fw_Ds_Notificacion();

        $tblNotificacion->verificarActualizarNotificacion($idNotificacion);
    }

    public function getDatosPeriodoSemanaJson()
    {
        header('Content-Type: application/json');

        $tblPeriodoSemana = new Main_Ds_PeriodoSemana();

        $mobile = new Mobile();

        $rsPeriodoSemanActual = $tblPeriodoSemana->getPeriodoSemanaActual();

        if ($rsPeriodoSemanActual !== FALSE) {
            $fechaFin = new DateTime($rsPeriodoSemanActual['pds_fecha_fin']);

            $nuevaFechaActual = $fechaFin->add(new DateInterval('P1D'));

            if ($mobile->isMobile()) {
                $finalizaEn = ': ';
                $format = '%H:%M:%S';
            } else {
                $finalizaEn = ': finaliza en ';
                $format = '%Hh:%Mm:%Ss';
            }

            $status = STATUS_OK;
            //var_dump($rsPeriodoSemanActual);
            $datos = array(
                'fecha_fin' => $nuevaFechaActual->format('Y-m-d'),
                'semana' => 'Sem. ' . $rsPeriodoSemanActual['pds_numero'] . $finalizaEn,
                'format' => $format
            );
        } else {
            $status = STATUS_FAIL;
        }

        $response = array('status' => $status, 'data' => $datos);
        echo json_encode($response);
        exit();
    }

    //Guardar la IP local
    public function setIpLocal()
    {
        if ($_POST['ipLocal'] != '') {
            $_SESSION[FE_USER_SESSION]['__ip_local'] = $_POST['ipLocal'];
        } else {
            $_SESSION[FE_USER_SESSION]['__ip_local'] = bmgIP();
        }
    }

    /// listado de filtros 
    public function jsonListadoEmpresas()
    {
        header('Content-Type: application/json');

        $tblEmpresa = new Personas_Ds_PersonaEmpresa();

        $rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

        $jsonEmpresas = [];

        if (count($rsEmpresas) > 0) {
            foreach ($rsEmpresas as $empresa) {
                $jsonEmpresas[] = ['id' => $empresa['emp_id'], 'name' => $empresa['emp_nombre']];
            }
        }

        echo json_encode($jsonEmpresas);
    }

    /// listado de filtros
    public function jsonListadoLocalidades()
    {
        header('Content-Type: application/json');

        $tblLocalidad = new Main_Ds_Localidad();

        $rsLocalidades = $tblLocalidad->getAll();

        if (count($rsLocalidades) > 0) {
            foreach ($rsLocalidades as $item) {
                $jsonLocalidades[] = ['id' => $item['loc_id'], 'name' => $item['loc_nombre']];
            }
        }

        echo json_encode($jsonLocalidades);
    }

    /// listado de filtros
    public function jsonListadoTipoColaborador()
    {
        header('Content-Type: application/json');

        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

        $rsTipoTrabajadores = $tblEmpresaTipoTrabajador->getAllInOrder([
            'etr_emp_id' => $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'],
            'etr_estado' => 1,
        ], 'etr_descripcion');

        if (count($rsTipoTrabajadores) > 0) {
            foreach ($rsTipoTrabajadores as $item) {
                $jsonTrabajadores[] = ['id' => $item['etr_id'], 'name' => $item['etr_descripcion']];
            }
        }

        echo json_encode($jsonTrabajadores);
    }

    public function getFechaHoraActualJson()
    {
        $fechaHoraActual = new DateTime();

        $fh[] = $fechaHoraActual->format('Y');
        $fh[] = (int)$fechaHoraActual->format('n') - 1;
        $fh[] = $fechaHoraActual->format('j');
        $fh[] = $fechaHoraActual->format('G');
        $fh[] = $fechaHoraActual->format('i');
        $fh[] = $fechaHoraActual->format('s');

        $response = ['status' => STATUS_OK, 'data' => $fh];

        header('Content-Type: application/json');

        echo json_encode($response);
    }

    public function testSync()
    {
        $record = (new Fw_Ds_MsSqlPivot())->syncPersonaPlanillaSullana();
    }

    public function crearSemanas()
    {
        global $db;

        //$fIni = new DateTime('2015-12-31');
        //$fIni = new DateTime('2017-01-05');
        $fIni = new DateTime('2019-01-03');

        $tlbPeriodoSemana = new Main_Ds_PeriodoSemana();

        $cntSemana = 1;

        for ($i = 1; $i <= 52; $i++) {
            $datosInsert['pds_prd_id'] = 4;
            $datosInsert['pds_numero'] = $i;
            $datosInsert['pds_fecha_inicio'] = $fIni->format('Y-m-d');
            $datosInsert['pds_hora_inicio'] = $fIni->format('H:i:s');

            $semana = 'nro semana:' . $i . ' inicia: ' . $fIni->format('d/m/Y');

            $fIni->add(new DateInterval('P6D'));

            $datosInsert['pds_fecha_fin'] = $fIni->format('Y-m-d');
            $datosInsert['pds_hora_fin'] = $fIni->format('H:i:s');

            //$tlbPeriodoSemana->insert($datosInsert);

            echo $semana . ' Termina: ' . $fIni->format('d/m/Y') . '<br>';

            $fIni->add(new DateInterval('P1D'));
        }
    }

    public function crearSemanasIso()
    {
        global $db;

        //$fIni = new DateTime('2015-12-31');
        //$fIni = new DateTime('2017-01-05');
        $fIni = new DateTime('2018-01-01');

        $tlbPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();

        $cntSemana = 1;

        for ($i = 1; $i <= 52; $i++) {
            $datosInsert['pdi_prd_id'] = 3;
            $datosInsert['pdi_numero'] = $i;
            $datosInsert['pdi_fecha_inicio'] = $fIni->format('Y-m-d');
            //$datosInsert['pdi_hora_inicio'] = $fIni->format('H:i:s');

            $semana = 'nro semana:' . $i . ' inicia: ' . $fIni->format('d/m/Y');

            $fIni->add(new DateInterval('P6D'));

            $datosInsert['pdi_fecha_fin'] = $fIni->format('Y-m-d');
            //$datosInsert['pdi_hora_fin'] = $fIni->format('H:i:s');

            //$tlbPeriodoSemanaIso->insert($datosInsert);

            echo $semana . ' Termina: ' . $fIni->format('d/m/Y') . '<br>';

            $fIni->add(new DateInterval('P1D'));
        }
    }

    public function testNotificacion()
    {

        include_once(LIB_ROOT . DS . 'xmpp' . DS . 'vendor' . DS . 'autoload.php');

        $to = 'bmg@200.37.39.122';
        $from = 'dvl@200.37.39.122';
        $asunto = '';
        $mensaje = 'mensaje';

        // DE AQUI
        $options = new Fabiang\Xmpp\Options('tcp://200.37.39.122:5222');
        $options->setUsername('admin')->setPassword('smgg5w1kms');

        $client = new Fabiang\Xmpp\Client($options);
        $client->connect();

        $message = new Fabiang\Xmpp\Protocol\Message;
        $message->setMessage('test')
            ->setTo('dvl@200.37.39.122');
        $client->send($message);


        $client->disconnect();

        // HASTA AQUI

        //$command = "sudo -u ejabberd /sbin/ejabberdctl send_message chat ".$to." ".$from." '".$asunto."' '".$mensaje."'";
        //$command = "sudo -u ejabberd /usr/sbin/ejabberdctl send_message chat ".$to." ".$from." '".$asunto."' '".$mensaje."'";
        //$command = "sudo -u root /usr/sbin/ejabberdctl send_message chat ".$from." ".$to." '".$asunto."' '".$mensaje."'";

        //$command = "ls -l";


        //$console = exec($command);

        //var_dump($console);

    }

    public function contenidoUsuarioInactivo()
    {
        (new Main_Fe_Wgt_ContenidoUsuarioInactivo())->render();
    }

    public function getUsuarioActividad()
    {
        header('Content-type: application/json');

        echo json_encode(['actividad' => $_SESSION['usuario_actividad']]);
        exit();
    }

    public function setUsuarioActivo()
    {
        header('Content-type: application/json');

        $_SESSION['usuario_actividad'] = 1;

        echo json_encode(['status' => 2]);
        exit();
    }

    public function setUsuarioInactivo()
    {
        header('Content-type: application/json');

        $_SESSION['usuario_actividad'] = 0;

        echo json_encode(['status' => 2]);
        exit();
    }
    
    public function validarUsuarioKey(){
    	
    	header('Content-type: application/json');
        
        $tblUsuario = new Usuarios_Ds_Usuario();
        
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION['app']['usu_id'], 'usu_session_key' => $_SESSION['sessionid']]);
        
        if(!$rsUsuario){
        	
        	unset($_SESSION[FE_USER_SESSION]);
        	echo json_encode(['status' => 2, 'msg' => 'Usuario inactivo']);
        	
        }else{
        	
        	echo json_encode(['status' => 1, 'msg' => 'Usuario Activo']);
        	exit();
        }
    	
    }

    //Para mover archivos a la carpeta public y usar el visor por defecto del navegador
    public function copiarArchivoPublic()
    {
        header('Content-Type: application/json');

        if (!isset($_POST['modulo']) || $_POST['modulo'] == '') {
            echo json_encode(['status' => 1, 'error' => 'Falta indicar el módulo.']);
        }
        if (!isset($_POST['origen']) || $_POST['origen'] == '') {
            echo json_encode(['status' => 1, 'error' => 'Falta indicar el origen.']);
        }
        if (!isset($_POST['destino']) || $_POST['destino'] == '') {
            echo json_encode(['status' => 1, 'error' => 'Falta indicar el destino.']);
        }
        if (!isset($_POST['id']) || $_POST['id'] == '') {
            echo json_encode(['status' => 1, 'error' => 'Falta indicar el id.']);
        }

        $modulo = $_POST['modulo'];
        $origen = $_POST['origen'];
        $destino = $_POST['destino'];
        $id = $_POST['id'];

        if ($modulo == MOD_SUB_LISTADO_FONDOS) {
            $rsFondoArchivo = (array) (new R())->get(TBL_FONDO_ARCHIVO, 'far_id', $id);
            if (file_exists('/home/www/erp/public/' . $destino . '/archivo_' . $id . '.' . $rsFondoArchivo['far_extension'])) {
                echo json_encode(['status' => 2, 'url' => '/' . $origen . '/archivo_' . $id . '.' . $rsFondoArchivo['far_extension']]);
            } else {
                if (!copy('/home/www/erp/data/' . $origen . '/archivo_' . $id . '.' . $rsFondoArchivo['far_extension'], '/home/www/erp/public/' . $destino . '/archivo_' . $id . '.' . $rsFondoArchivo['far_extension'])) {
                    echo json_encode(['status' => 1, 'error' => 'Error al intentar esta acción.']);
                } else {
                    echo json_encode(['status' => 2, 'url' => '/' . $origen . '/archivo_' . $id . '.' . $rsFondoArchivo['far_extension']]);
                }
            }
        } elseif ($modulo == MOD_SUB_LISTADO_RENDICIONES) {
            $rsFondoRendicionArchivo = (array) (new R())->get(TBL_FONDO_RENDICION_ARCHIVO, 'rar_id', $id);
            if (file_exists('/home/www/erp/public/' . $destino . '/archivo_' . $id . '.' . $rsFondoRendicionArchivo['rar_extension'])) {
                echo json_encode(['status' => 2, 'url' => '/' . $origen . '/archivo_' . $id . '.' . $rsFondoRendicionArchivo['rar_extension']]);
            } else {
                if (!copy('/home/www/erp/data/' . $origen . '/archivo_' . $id . '.' . $rsFondoRendicionArchivo['rar_extension'], '/home/www/erp/public/' . $destino . '/archivo_' . $id . '.' . $rsFondoRendicionArchivo['rar_extension'])) {
                    echo json_encode(['status' => 1, 'error' => 'Error al intentar esta acción.']);
                } else {
                    echo json_encode(['status' => 2, 'url' => '/' . $origen . '/archivo_' . $id . '.' . $rsFondoRendicionArchivo['rar_extension']]);
                }
            }
        } else {
            echo json_encode(['status' => 1, 'error' => 'Esta opción todavía no está implementada para este módulo']);
        }
    }
}
