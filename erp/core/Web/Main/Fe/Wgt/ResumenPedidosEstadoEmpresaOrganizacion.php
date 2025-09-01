<?php

class Main_Fe_Wgt_ResumenPedidosEstadoEmpresaOrganizacion
{
	public function render($tipoUsuario = 1)
	{
		$tblPedidos = new Pedidos_Ds_Pedido();

		$volt= new Volt();

    $volt->test_the_if = true;

    $volt->tipoUsuario = $tipoUsuario;

    if($tipoUsuario == 1)
    {
	    $rsPedidosEstados = $tblPedidos->getResumenPedidoEstadosEmpresa($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['usu_id']);

	    if($rsPedidosEstados !== FALSE)
	    {
	      $datosEstadoRegistrado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoIngresado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAprobado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAparcial = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAtendido = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoTotal = ['nro_total' => $rsPedidosEstados['totalPedidos']];

	      foreach($rsPedidosEstados['rsPedidosEstados'] as $itemPedidoEstado)
	      {
	        if($itemPedidoEstado['ped_estado'] == 0) // estado REGISTRADO
	        {
	          $datosEstadoRegistrado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_registrado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado']== 1) // estado INGRESADO
	        {
	          $datosEstadoIngresado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	        	$datosEstadoTotal['total_ingresado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 2) // estado APROBADO
	        {
	          $datosEstadoAprobado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_aprobado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 3) // estado ATENCION PARCIAL
	        {
	          $datosEstadoAparcial = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_aparcial'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 4) // estado ATENDIDO
	        {
	          $datosEstadoAtendido = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_atendido'] = $itemPedidoEstado['ped_total'];
	        }
	      }
	    }

	    $rsPedidoEstadosTipos = $tblPedidos->getResumenPedidoEstadosTiposEmpresa($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['usu_id']);
    
	    if($rsPedidoEstadosTipos !== FALSE)
	    {
	      $datosEstadoPedidoNormal = ['registrado' => 0, 'ingresado' => 0, 'aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];
	      $datosEstadoPedidoUrgencia = ['registrado' => 0, 'ingresado' => 0, 'aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];
	      $datosEstadoPedidoEmergencia = ['registrado' => 0, 'ingresado' => 0, 'aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];

	      foreach($rsPedidoEstadosTipos['rsPedidoEstadosTipos'] as $itemPedidoEstadoTipo)
	      {
	        if($itemPedidoEstadoTipo['ped_tipo'] == 1) //tipo Normal
	        {
	          $datosEstadoPedidoNormal = ['registrado' => $itemPedidoEstadoTipo['ped_total_registrado'], 'ingresado' => $itemPedidoEstadoTipo['ped_total_ingresado'], 'aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	        if($itemPedidoEstadoTipo['ped_tipo'] == 2) //tipo Urgencia
	        {
	          $datosEstadoPedidoUrgencia = ['registrado' => $itemPedidoEstadoTipo['ped_total_registrado'], 'ingresado' => $itemPedidoEstadoTipo['ped_total_ingresado'], 'aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	        if($itemPedidoEstadoTipo['ped_tipo'] == 3) //tipo Emergencia
	        {
	          $datosEstadoPedidoEmergencia = ['registrado' => $itemPedidoEstadoTipo['ped_total_registrado'], 'ingresado' => $itemPedidoEstadoTipo['ped_total_ingresado'], 'aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	      }
	    }

	    $volt->datosPersona = $_SESSION[FE_USER_SESSION]['__persona'];

	    $volt->datosEstadoRegistrado = $datosEstadoRegistrado;
	    $volt->datosEstadoIngresado = $datosEstadoIngresado;
	    $volt->datosEstadoAprobado = $datosEstadoAprobado;
	    $volt->datosEstadoAparcial = $datosEstadoAparcial;
	    $volt->datosEstadoAtendido = $datosEstadoAtendido;
	    $volt->datosEstadoTotal = $datosEstadoTotal;
	    $volt->datosEstadoPedidoNormal = $datosEstadoPedidoNormal;
	    $volt->datosEstadoPedidoUrgencia = $datosEstadoPedidoUrgencia;
	    $volt->datosEstadoPedidoEmergencia = $datosEstadoPedidoEmergencia;
    }
    elseif($tipoUsuario == 2)
    {
    	$rsPedidosEstados = $tblPedidos->getResumenPedidoEstadosEmpresaAlmacen($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']);

    	if($rsPedidosEstados !== FALSE)
    	{
    		$datosEstadoAprobado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAparcial = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAtendido = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoTotal = ['nro_total' => $rsPedidosEstados['totalPedidos']];

	      foreach($rsPedidosEstados['rsPedidosEstados'] as $itemPedidoEstado)
	      {
	        if($itemPedidoEstado['ped_estado'] == 2) // estado APROBADO
	        {
	          $datosEstadoAprobado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_aprobado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 3) // estado ATENCION PARCIAL
	        {
	          $datosEstadoAparcial = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_aparcial'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 4) // estado ATENDIDO
	        {
	          $datosEstadoAtendido = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_atendido'] = $itemPedidoEstado['ped_total'];
	        }
	      }
    	}

    	$rsPedidoEstadosTipos = $tblPedidos->getResumenPedidoEstadosTiposEmpresaAlmacen($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']);
    
	    if($rsPedidoEstadosTipos !== FALSE)
	    {
	      $datosEstadoPedidoNormal = ['aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];
	      $datosEstadoPedidoUrgencia = ['aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];
	      $datosEstadoPedidoEmergencia = ['aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];

	      foreach($rsPedidoEstadosTipos['rsPedidoEstadosTipos'] as $itemPedidoEstadoTipo)
	      {
	        if($itemPedidoEstadoTipo['ped_tipo'] == 1) //tipo Normal
	        {
	          $datosEstadoPedidoNormal = ['aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	        if($itemPedidoEstadoTipo['ped_tipo'] == 2) //tipo Urgencia
	        {
	          $datosEstadoPedidoUrgencia = ['aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	        if($itemPedidoEstadoTipo['ped_tipo'] == 3) //tipo Emergencia
	        {
	          $datosEstadoPedidoEmergencia = ['aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	      }
	    }

	    $volt->datosEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'];
	    $volt->datosEmpresaOrganizacion = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo'];

	    $volt->datosEstadoAprobado = $datosEstadoAprobado;
	    $volt->datosEstadoAparcial = $datosEstadoAparcial;
	    $volt->datosEstadoAtendido = $datosEstadoAtendido;
	    $volt->datosEstadoTotal = $datosEstadoTotal;
	    $volt->datosEstadoPedidoNormal = $datosEstadoPedidoNormal;
	    $volt->datosEstadoPedidoUrgencia = $datosEstadoPedidoUrgencia;
	    $volt->datosEstadoPedidoEmergencia = $datosEstadoPedidoEmergencia;
    }
    elseif($tipoUsuario == 3)
    {
    	$rsPedidosEstados = $tblPedidos->getResumenPedidoEstadosEmpresaAlmacen($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']);

	    if($rsPedidosEstados !== FALSE)
	    {
	      $datosEstadoRegistrado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoIngresado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAprobado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAparcial = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoAtendido = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => 0, 'nro_diferencia' => $rsPedidosEstados['totalPedidos']];
	      $datosEstadoTotal = ['nro_total' => $rsPedidosEstados['totalPedidos']];

	      foreach($rsPedidosEstados['rsPedidosEstados'] as $itemPedidoEstado)
	      {
	        if($itemPedidoEstado['ped_estado'] == 0) // estado REGISTRADO
	        {
	          $datosEstadoRegistrado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_registrado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado']== 1) // estado INGRESADO
	        {
	          $datosEstadoIngresado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	        	$datosEstadoTotal['total_ingresado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 2) // estado APROBADO
	        {
	          $datosEstadoAprobado = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_aprobado'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 3) // estado ATENCION PARCIAL
	        {
	          $datosEstadoAparcial = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_aparcial'] = $itemPedidoEstado['ped_total'];
	        }
	        elseif($itemPedidoEstado['ped_estado'] == 4) // estado ATENDIDO
	        {
	          $datosEstadoAtendido = ['nro_total' => $rsPedidosEstados['totalPedidos'], 'nro_parcial' => $itemPedidoEstado['ped_total'], 'nro_diferencia' => $rsPedidosEstados['totalPedidos'] - $itemPedidoEstado['ped_total']];
	          $datosEstadoTotal['total_atendido'] = $itemPedidoEstado['ped_total'];
	        }
	      }
	    }

	    $rsPedidoEstadosTipos = $tblPedidos->getResumenPedidoEstadosTiposEmpresaAlmacen($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']);
    
	    if($rsPedidoEstadosTipos !== FALSE)
	    {
	      $datosEstadoPedidoNormal = ['registrado' => 0, 'ingresado' => 0, 'aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];
	      $datosEstadoPedidoUrgencia = ['registrado' => 0, 'ingresado' => 0, 'aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];
	      $datosEstadoPedidoEmergencia = ['registrado' => 0, 'ingresado' => 0, 'aprobado' => 0, 'aparcial' => 0, 'atendido' => 0];

	      foreach($rsPedidoEstadosTipos['rsPedidoEstadosTipos'] as $itemPedidoEstadoTipo)
	      {
	        if($itemPedidoEstadoTipo['ped_tipo'] == 1) //tipo Normal
	        {
	          $datosEstadoPedidoNormal = ['registrado' => $itemPedidoEstadoTipo['ped_total_registrado'], 'ingresado' => $itemPedidoEstadoTipo['ped_total_ingresado'], 'aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	        if($itemPedidoEstadoTipo['ped_tipo'] == 2) //tipo Urgencia
	        {
	          $datosEstadoPedidoUrgencia = ['registrado' => $itemPedidoEstadoTipo['ped_total_registrado'], 'ingresado' => $itemPedidoEstadoTipo['ped_total_ingresado'], 'aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	        if($itemPedidoEstadoTipo['ped_tipo'] == 3) //tipo Emergencia
	        {
	          $datosEstadoPedidoEmergencia = ['registrado' => $itemPedidoEstadoTipo['ped_total_registrado'], 'ingresado' => $itemPedidoEstadoTipo['ped_total_ingresado'], 'aprobado' => $itemPedidoEstadoTipo['ped_total_aprobado'], 'aparcial' => $itemPedidoEstadoTipo['ped_total_parcial'], 'atendido' => $itemPedidoEstadoTipo['ped_total_atendido']];
	        }
	      }
	    }

	    $volt->datosEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'];
	    $volt->datosEmpresaOrganizacion = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo'];
	    
	    $volt->datosEstadoRegistrado = $datosEstadoRegistrado;
	    $volt->datosEstadoIngresado = $datosEstadoIngresado;
	    $volt->datosEstadoAprobado = $datosEstadoAprobado;
	    $volt->datosEstadoAparcial = $datosEstadoAparcial;
	    $volt->datosEstadoAtendido = $datosEstadoAtendido;
	    $volt->datosEstadoTotal = $datosEstadoTotal;
	    $volt->datosEstadoPedidoNormal = $datosEstadoPedidoNormal;
	    $volt->datosEstadoPedidoUrgencia = $datosEstadoPedidoUrgencia;
	    $volt->datosEstadoPedidoEmergencia = $datosEstadoPedidoEmergencia;
    }
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_resumen_pedidos_estado_empresa_organizacion.tpl');

	}
}