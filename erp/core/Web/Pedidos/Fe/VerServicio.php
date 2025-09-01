<?php

class Pedidos_Fe_VerServicio
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idServicio = bmgPrm(2);

    $tblServicio = new Pedidos_Ds_Servicio();
    //$verServicio = $tblServicio->verificarVerServicio($idServicio);
    $volt = new Volt();
    $volt->test_the_if = true;
    //$volt->verServicio = $verServicio;

    //if($verServicio)
    //{
    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblUsuario = new Usuarios_Ds_Usuario();
    $tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
    $tblColaborador = new Personas_Ds_Persona();
    $tblPersonaPersona = new Personas_Ds_PersonaPersona();
    $tblPersona = new Personas_Ds_Persona();
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $tblServicioAccion = new Pedidos_Ds_ServicioAccion();

    $rsServicio = $tblServicio->getRow(['ser_id' => $idServicio]);

    if($rsServicio !== FALSE)
    {
    	switch ($rsServicio['ser_estado'])
	   	{
	      case SERVICIO_ESTADO_REGISTRADO:
	        $estadoServicio = 'Registrado';
	      	break;
	      case SERVICIO_ESTADO_INGRESADO:
	        $estadoServicio = 'Ingresado';
	      	break;
	      case SERVICIO_ESTADO_APROBADO:
	        $estadoServicio = 'Aprobado';
	      	break;
	      case SERVICIO_ESTADO_EN_PROCESO:
	        $estadoServicio = 'En proceso';
	      	break;
	      case SERVICIO_ESTADO_CONFORME:
	      	$estadoServicio = 'Conforme';
	    }

      $rsServicio['ser_estado_format'] = $estadoServicio;

      $idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsServicio['ser_usu_id_creador']);
          
      $rsUsuarioPersona = $tblPersona->getPersonaOrganizacionAreaCargo($idPersona);

      $fechaRegistro = new DateTime($rsServicio['ser_fecha_registro'] . ' ' . $rsServicio['ser_hora_registro']);

      $rsServicio['ser_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
      $rsServicio['ser_hora_registro_format'] = $fechaRegistro->format('G:i A');

      $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$rsServicio['ser_emp_id_origen']));
      $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsServicio['ser_ema_id_origen']));
        
      if($rsServicio['ser_pds_id'] > 0)
      {
        $rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($rsServicio['ser_pds_id']);        
      }

      $rsServicioDetalle = $tblServicioDetalle->getServicioItems($rsServicio['ser_id']);

      if(count($rsServicioDetalle) > 0)
      {
        $tblServicioDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();
          
        $rsServicioDetalleAdicional = [];

        foreach ($rsServicioDetalle as $itemDetalleKey => $itemDetalleValue)
        {
          $rsServicioDetalleAdicional = $tblServicioDetalleAdicional->getAll(['sda_sed_id' => $itemDetalleValue['sed_id']]);

          if(count($rsServicioDetalleAdicional))
          {
            $rsServicioDetalle[$itemDetalleKey]['adicionales'] = 1;
          }
          else
          {
            $rsServicioDetalle[$itemDetalleKey]['adicionales'] = 0; 
          }
        }
      }

      $rsServicioAcciones = $tblServicioAccion->getAll(['sea_ser_id' => $rsServicio['ser_id']]);

      $listaPersonaAcciones = [];

      if(count($rsServicioAcciones) > 0)
      {
        foreach($rsServicioAcciones as $itemAccion)
        {
          $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['sea_usu_id']);

          $fechaAccion = new DateTime($itemAccion['sea_fecha_registro'] . ' ' . $itemAccion['sea_hora_registro']);

          $rsPersona['sea_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
          $rsPersona['sea_hora_registro_format'] = $fechaAccion->format('H:i:s');

          if($itemAccion['sea_tipo'] == 1)
	        {
	          $rsPersona['sea_tipo_format'] = 'Ingresado';
	        }

	        if($itemAccion['sea_tipo'] == 2)
	        {
	          $rsPersona['sea_tipo_format'] = 'Aprobado';
	        }
						
					if($itemAccion['sea_tipo'] == 3)
	        {
	          $rsPersona['sea_tipo_format'] = 'Procesado';
	        }

	        if($itemAccion['sea_tipo'] == 4)
	        {
	          $rsPersona['sea_tipo_format'] = 'Conforme';
	        }

          $listaPersonaAcciones[] = $rsPersona;
        }
      }
    }

    $volt->rsServicio = $rsServicio;
    $volt->rsEmpresaOrigen = $rsEmpresaOrigen;    
    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
    $volt->rsUsuarioPersona = $rsUsuarioPersona;
    $volt->rsServicioDetalle = $rsServicioDetalle;
    $volt->rsPeriodoSemana = $rsPeriodoSemana;
    $volt->listaPersonaAcciones = $listaPersonaAcciones;
    //}
    sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'ver_servicio.tpl'));
  }
}