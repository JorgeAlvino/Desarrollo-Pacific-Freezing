<?php
	class Main_Fe_Svc_Ws
	{
		public function doLogin()
		{
			header('Content-Type: application/json');
			
			if($_POST['iptUsuario'] == ''){
				$error['iptUsuario'] = 'Ingrese el usuario';
			}else{
				$check['iptUsuario'] = '';
			}
			
			if($_POST['iptPassword'] == ''){
				$error['iptPassword'] = 'Ingrese la contraseña';
			}else{
				$check['iptPassword'] = '';
			}

			if(count($error) > 0){
				
				$result = array('status' => 1 , 'error' => $error, 'check' => $check);
        		echo json_encode($result);
        		exit();
			}
			
    		$tblUsuario = new Main_Ds_Usuario();
      
    		$rsUsuario = $tblUsuario->usuarioActivo($_POST['iptUsuario']);
      
    		if(!$rsUsuario){
      	
      			$result = array('status' => 1,'error' => ['iptUsuario' => 'El usuario no se encuentra Activo']);
        		echo json_encode($result);
        		exit();
    		}
    		
    	
      
    		$result= ftnLogin('usu_usuario', 'usu_clave', 'ws_usuario', array(), FE_USER_SESSION, $_POST['iptUsuario'], $_POST['iptPassword'], true);
    		
    	if($result==1)
    	{  

        	$tblPersona = new Main_Ds_Persona();
        	
        	$_SESSION[FE_USER_SESSION]['__persona'] = $tblPersona->getRow(['prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id']]);
        	
        	$tblPersonaEmpresa = new Main_Ds_PersonaEmpresa();
        	
        	$_SESSION[FE_USER_SESSION]['__persona_empresa'] = $tblPersonaEmpresa->getRow(['phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1, 'phe_principal' => 1]);
        	
        	$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
        	
        	$_SESSION[FE_USER_SESSION]['__persona_tipo_Trabajador'] = $tblEmpresaTipoTrabajador->getRow(['etr_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa']['phe_etr_id']]);
        	
        	$tblEmpresaArea = new Main_Ds_EmpresaArea();
        	
        	$_SESSION[FE_USER_SESSION]['__persona_area_Trabajador'] = $tblEmpresaArea->getRow(['ema_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa']['phe_ema_id']]);
        	
        	if($_SESSION[FE_USER_SESSION]['__persona_area_Trabajador']['ema_cod_interno'] != 50 && $_SESSION[FE_USER_SESSION]['__persona_area_Trabajador']['ema_cod_interno'] != 54 && $_SESSION[FE_USER_SESSION]['__persona_area_Trabajador']['ema_cod_interno'] != 11 ){
        		
        		unset($_SESSION[FE_USER_SESSION]);
        		$result = array('status' => 1,'error' => ['iptUsuario' => 'Solo usuario que pertenecen al area de Seguridad y Recursos Humanos.']);
        		echo json_encode($result);
        		exit();
        	}
        	
        	$tblPersonaLocalidad = new Main_Ds_PersonaLocalidad();
        	$_SESSION[FE_USER_SESSION]['__persona_localidad'] = $tblPersonaLocalidad->getRow(['prl_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'prl_estado' => 1, 'prl_presente' => 1]);
        	
        	if(!$_SESSION[FE_USER_SESSION]['__persona_localidad']){
        		
        		unset($_SESSION[FE_USER_SESSION]);
        		$result = array('status' => 1,'error' => ['iptUsuario' => 'El usuario no tiene asignado una localidad']);
        		echo json_encode($result);
        		exit();
        	}
        	
        	$tblLocalidad = new Main_Ds_Localidad();
        	$_SESSION[FE_USER_SESSION]['__localidad'] = $tblLocalidad->getRow(['loc_id' => $_SESSION[FE_USER_SESSION]['__persona_localidad']['prl_loc_id']]);
        		
        	$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();
        	$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_loc_id' => $_SESSION[FE_USER_SESSION]['__persona_localidad']['prl_loc_id']]);
        	$_SESSION[FE_USER_SESSION]['__localidad']['loc_key'] = $rsLocalidadAcceso['loa_key'];

        	$result=array('status' => 2, 'tipo' => 'IN', 'keyLocalidad' => $rsLocalidadAcceso['loa_key']);
        	echo Zend_Json::encode($result);
        	exit();
    	}
    	else{        
    		$result=array('status' => 1, 'error' => ['login' => 'No se pudo iniciar sesión. <br> Revise los datos.']);
    		echo Zend_Json::encode($result);
    		exit();
    	}
	}
	
    public function logOff()
    {
      unset($_SESSION[FE_USER_SESSION]);

      bmgRedirect(LOGOUT_WEB_ROOT);
    }

    public function getFechaHoraActualJson()
    {
      $fechaHoraActual = new DateTime();

      /*$anio = $fechaHoraActual->format('Y');
      $mes = (int)$fechaHoraActual->format('n') - 1;
      $dia = $fechaHoraActual->format('j');
      $hora = $fechaHoraActual->format('g');
      $minuto = $fechaHoraActual->format('i');
      $segundo = $fechaHoraActual->format('s');*/
      //$milisegundo = $fechaHoraActual->format('');

      $fh[] = $fechaHoraActual->format('Y');
      $fh[] = (int)$fechaHoraActual->format('n') - 1;
      $fh[] = $fechaHoraActual->format('j');
      $fh[] = $fechaHoraActual->format('G');
      $fh[] = $fechaHoraActual->format('i');
      $fh[] = $fechaHoraActual->format('s');

      //$response = ['status' => 2, 'data' => implode(',', $fh)];
      $response = ['status' => 2, 'data' => $fh];

      header('Content-Type: application/json');

      echo json_encode($response);
    }

    public function contenidoComision()
    {
      echo Main_Fe_Wgt_ContenidoComision::render();
    }


    public function registrarContenidoComision()
    {
      header('Content-Type: application/json');

      if($_POST['AS_iptContenidoComision'] == '')
      {
        $error['AS_iptContenidoComision'] = 'Ingrese el motivo de la salida';
      }
      else
      {
        if(strlen($_POST['AS_iptContenidoComision']) < 20)
        {
          $error['AS_iptContenidoComision'] = 'Se permite como mínimo 20 caracteres';
        }
      }

      if(count($error) > 0)
      {
        $response = array('status' => 1, 'error' => $error);
        echo json_encode($response);
        exit();
      }

      $_SESSION['_contenido_comision'] = $_POST['AS_iptContenidoComision'];

      $response = array('status' => 2, 'data' => $_POST['AS_iptContenidoComision']);
      echo json_encode($response);
      exit();
    }

    public function setIpLocal()
    {
      if($_POST['ipLocal'] != '')
      {
        $_SESSION['__ip_local'] = $_POST['ipLocal'];
      }
      else
      {
        $_SESSION['__ip_local'] = bmgIP(); 
      }
    }

    public function autoLogin()
    {
      header('Content-Type: application/json');

      if($_POST['ipLocal'] != '')
      {
        $_SESSION['__ip_local'] = $_POST['ipLocal'];
      }

      $tblUsuario = new Main_Ds_Usuario();
      $response = $tblUsuario->autoLogin();

      $status = 1;

      if($response)
      {
        $status = 2;
      }

      echo json_encode(['status' => $status]);
    }

    public function getMainContentRightRegulacion()
    {
    	echo Main_Fe_Wgt_ContenidoRightRegulacion::render();
    }

    public function getMainContentRightConsulta()
    {
    	echo Main_Fe_Wgt_ContenidoRightConsulta::render();
    }


    public function getMainContentRightLiberacionCodigo()
    {
    	echo Main_Fe_Wgt_ContenidoRightLiberacionCodigo::render();
    }
    
    public function validarUsuarioKey(){
    	
    	header('Content-type: application/json');
        
        $tblUsuario = new Main_Ds_Usuario();
        
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION['app']['usu_id'], 'usu_session_key' => $_SESSION['sessionid']]);
        
        if(!$rsUsuario){
        	
        	unset($_SESSION[FE_USER_SESSION]);
        	echo json_encode(['status' => 2, 'msg' => 'Usuario inactivo']);
        	
        }else{
        	
        	echo json_encode(['status' => 1, 'msg' => 'Usuario Activo']);
        	exit();
        }
    	
    }



    ///

    public function test()
    {
      $tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

      $tblTarjetaAsistencia->generarCodigos(400, 3, 2);

      //Main_Fe_Wgt_CodigosPrint::render();
    }
	}
