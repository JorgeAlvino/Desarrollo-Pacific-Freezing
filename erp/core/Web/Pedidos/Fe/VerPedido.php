<?php

class Pedidos_Fe_VerPedido
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idPedido = bmgPrm(2);

    $tblPedido = new Pedidos_Ds_Pedido();

    $verPedido = $tblPedido->verificarVerPedido($idPedido);
    
    $params = json_decode($_SESSION['mod_pedidos']['listado_pedido']['filters']);
    
    $tblUsuario = new Usuarios_Ds_Usuario();
    $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
    if ($rsUsuario['usu_nuevo_permiso'] == 0) {
    	$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_PEDIDO);
    	
    } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
    	$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_PEDIDO);
	}
	
	if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
		$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params);
	} else {
		if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) { // Si es administrador
			$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params);
		} else {
			if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) {
				$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAlmacen($params);
			} else {
				if ($tipoUsuario == 2) { // administrador de nueva forma
					$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params);
				} else {
					$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionOrigen($params);
				}
			}
		}
	}
	
	$found_key = array_search($idPedido, array_column($rsPedidos['rs'], 'ped_id'));

    $volt= new Volt();
    $volt->nextPedido = [$rsPedidos['rs'][$found_key - 1]['ped_id'],$rsPedidos['rs'][$found_key - 1]['ped_codigo']];
    $volt->prevPedido = [$rsPedidos['rs'][$found_key + 1]['ped_id'],$rsPedidos['rs'][$found_key + 1]['ped_codigo']];
    $volt->test_the_if = true;

    $volt->verPedido = $verPedido;

    if($verPedido)
    {
      $tblEmpresa = new Empresas_Ds_Empresa();
      $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
      $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
      $tblUsuario = new Usuarios_Ds_Usuario();
      $tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
      $tblColaborador = new Personas_Ds_Persona();
      $tblPersonaPersona = new Personas_Ds_PersonaPersona();
      $tblPersona = new Personas_Ds_Persona();
      $tblPedidoAprobacion = new Pedidos_Ds_PedidoAprobacion();
      $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
      
      $rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));



      if($rsPedido !== FALSE)
      {
        switch ($rsPedido['ped_tipo']) {
          case 1:
            $tipoPedido = 'Normal';
            $classTipoPedido = 'mdl-color-normal-_ext';
            break;
          case 2:
            $tipoPedido = 'Urgencia';
            $classTipoPedido = 'mdl-color-urgencia-_ext';
            break;
          case 3:
            $tipoPedido = 'Emergencia';
            $classTipoPedido = 'mdl-color-emergencia-_ext';
            break;
          default:
            $tipoPedido = '---';
              $classTipoPedido = '';
            break;
        }

        switch ($rsPedido['ped_estado']) {
          case 0:
            $estadoPedido = PEDIDO_ESTADO_REGISTRADO;
            break;
          case 1:
            $estadoPedido = PEDIDO_ESTADO_INGRESADO;
            break;
          case 2:
            $estadoPedido = PEDIDO_ESTADO_APROBADO;
            break;
          case 3:
            $estadoPedido = PEDIDO_ESTADO_ATENCION_PARCIAL;
            break;
          case 4:
            $estadoPedido = PEDIDO_ESTADO_ATENDIDO;
            break;
        }

        $idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsPedido['ped_usu_id_creador']);
        
        $rsUsuarioPersona = $tblPersona->getPersonaOrganizacionAreaCargo($idPersona);

        $listIdPersonasSup = $tblPersonaPersona->getIdsPersonaSup($rsUsuarioPersona['prs_id']);

        /*if(in_array($idPersona, $listIdPersonasSup)) // verificamos si ella es su propia supervisora
        {
          $rsPedido['ped_es_supervisor'] = 1;
        }    */

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $listaPersonaUsuario = array();

        if(count($rsPersonaUsuario) > 0)
        {
          foreach ($rsPersonaUsuario as $item)
          {
            $listaPersonaUsuario[] = $item['usu_id'];
          }
        }

        if(in_array($rsPedido['ped_usu_id_creador'], $listaPersonaUsuario)) // verificamos si ella es su propia supervisora
        {
          $rsPedido['ped_es_supervisor'] = 1;
        }

        if($rsPedido['ped_estado'] >= 2)
        {
          $rsPedidoAprobacion = $tblPedidoAprobacion->getAll(array('peb_ped_id' => $rsPedido['ped_id']));

          $rsPersonasSup = array();

          if($listIdPersonasSup !== FALSE)
          {
            foreach ($listIdPersonasSup as $item)
            {
              if($rsPedidoAprobacion !== FALSE)
              {
               foreach ($rsPedidoAprobacion as $itemAprobacion)
               {
                  $rsPersonaSupervisor = $tblPersona->getPersonaOrganizacionAreaCargo($item);

                  if($itemAprobacion['peb_usu_id'] == $rsPersonaSupervisor['usu_id'])
                  {
                    $fechaAprobacion = new DateTime($itemAprobacion['peb_fecha_registro'] . ' ' . $itemAprobacion['peb_hora_registro']);
                    
                    $rsPersonaSupervisor['aprobacion_fecha_format'] = $fechaAprobacion->format('d/m/Y');
                    $rsPersonaSupervisor['aprobacion_hora_format'] = $fechaAprobacion->format('G:i A');
                    
                    $rsPersonasSup[] = $rsPersonaSupervisor;
                  }
                } 
              }
            }
          }
        }

        $rsPedido['ped_tipo_format'] = $tipoPedido;
        $rsPedido['ped_tipo_class'] = $classTipoPedido;
        $rsPedido['ped_estado_format'] = $estadoPedido;
        
        $fechaRegistro = new DateTime($rsPedido['ped_fecha_registro'] . ' ' . $rsPedido['ped_hora_registro']);

        $rsPedido['ped_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
        $rsPedido['ped_hora_registro_format'] = $fechaRegistro->format('G:i A');

        if($rsPedido['ped_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id'])
        {
          $rsPedido['ped_es_creador'] = 1;
        }
        else
        {
          $rsPedido['ped_es_creador'] = 0; 
        }

        if($rsPedido['ped_prs_id_supervisor'] != 0)
        {
          $rsPersonaEncargado = $tblPersona->getPersonaOrganizacionAreaCargo($rsPedido['ped_prs_id_supervisor']);
        }

        $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$rsPedido['ped_emp_id_origen']));
        $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsPedido['ped_ema_id_origen']));
        //$rsEmpresaOrganizacionOrigen = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedido['ped_emo_id_origen']));

        $rsEmpresaDestino = $tblEmpresa->getRow(array('emp_id' =>$rsPedido['ped_emp_id_destino']));
        $rsEmpresaOrganizacionDestino = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedido['ped_emo_id_destino']));

        $rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($rsPedido['ped_id']);

        $rsPedidoDetalleTmp = array();
        $rsPedidoDetalleAgrupado = array();

        if($rsPedidoDetalle !== FALSE)
        {
          foreach($rsPedidoDetalle as $itemDetalle)
          {
            $rsPedidoDetalleTmp[$itemDetalle['det_persona_id']]['pedidos'][] = $itemDetalle;
            $rsPedidoDetalleTmp[$itemDetalle['det_persona_id']]['det_ema_id_origen'] = $itemDetalle['det_ema_id_origen'];
          }
        }

        foreach($rsPedidoDetalleTmp as $kDetalle => $vDetalle)
        {
          if($kDetalle == 0)
          {
            $nombreColaborador = '';
            
            /*$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow(array('emo_id' => $vDetalle['det_emo_id_origen']));

            if($rsEmpresaOrganizacion !== FALSE)
            {
              $nombreColaborador =ucwords(mb_strtolower($rsEmpresaOrganizacion['emo_organizacion']));
            }*/
            $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $vDetalle['det_ema_id_origen']));

            if($rsEmpresaArea !== FALSE)
            {
              $nombreColaborador = 'Área: ' . ucwords(mb_strtolower($rsEmpresaArea['ema_area']));
            }
          }
          else
          {         
            $rsColaborador = $tblColaborador->getPersonaById($kDetalle);
            
            if($rsColaborador !== FALSE)
            {
              $nombreColaborador = $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'] . ' ' . $rsColaborador['prs_nombres'];
              $idColaborador = $rsColaborador['prs_id'];
              $fotoPerfil = $rsColaborador['prs_foto_perfil'];
            }
          }

          $rsPedidoDetalleAgrupado[$kDetalle]['id_colaborador'] = $idColaborador;
          $rsPedidoDetalleAgrupado[$kDetalle]['foto_colaborador'] = $fotoPerfil;
          $rsPedidoDetalleAgrupado[$kDetalle]['colaborador'] = $nombreColaborador;
          $rsPedidoDetalleAgrupado[$kDetalle]['pedidos'] = $vDetalle['pedidos'];        
        }

        if($rsPedido['ped_pds_id'] > 0)
        {
          $rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($rsPedido['ped_pds_id']);        
        }

        //var_dump($rsPedidoDetalleTmp);
      }

      $volt->rsPedido = $rsPedido;
      $volt->rsUsuarioPersona = $rsUsuarioPersona;
      $volt->rsPersonasSup = $rsPersonasSup;
      $volt->rsPersonaEncargado = $rsPersonaEncargado;

      $volt->rsEmpresaOrigen = $rsEmpresaOrigen;    
      $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;

      $volt->rsEmpresaDestino = $rsEmpresaDestino;
      $volt->rsEmpresaOrganizacionDestino = $rsEmpresaOrganizacionDestino;

      $volt->rsPedidoDetalle = $rsPedidoDetalle;
      $volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupado;
      $volt->rsPeriodoSemana = $rsPeriodoSemana;
    }


    sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'ver_pedido.tpl'));

  }
} 