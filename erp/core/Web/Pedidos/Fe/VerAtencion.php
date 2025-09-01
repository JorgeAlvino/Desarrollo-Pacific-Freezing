<?php

class Pedidos_Fe_VerAtencion
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $volt= new Volt();
    $volt->test_the_if = true;

    $idAtencion = bmgPrm(2);

    $tblPedidoAtencion = new Pedidos_Ds_PedidoAtencion();
    $tblPedidoAtencionDetalle = new Pedidos_Ds_PedidoAtencionDetalle();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblColaborador = new Personas_Ds_Persona();
    $tblUsuario = new Usuarios_Ds_Usuario();

    $rsPedidoAtencion = $tblPedidoAtencion->getPedidoAtencionExtendido($idAtencion);
    $rsPedidoAtencionDetalle = $tblPedidoAtencionDetalle->getPedidoAtencionDetalles($idAtencion);

    if($rsPedidoAtencion !== FALSE)
    {
    	$fechaPedido = new DateTime($rsPedidoAtencion['ped_fecha_registro'] . ' ' . $rsPedidoAtencion['ped_hora_registro']);
    	$fechaAtencion = new DateTime($rsPedidoAtencion['pea_fecha_creacion'] . ' ' . $rsPedidoAtencion['pea_hora_creacion']);

    	$rsPedidoAtencion['ped_fecha_registro_format'] = $fechaPedido->format('d/m/Y G:i A');
    	$rsPedidoAtencion['pea_fecha_creacion_format'] = $fechaAtencion->format('d/m/Y G:i A');

    	$idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsPedidoAtencion['ped_usu_id_creador']);
      $rsUsuarioPersona = $tblColaborador->getPersonaOrganizacionAreaCargo($idPersona);

      $idOperador = $tblUsuario->getIdPersonaByIdUsuario($rsPedidoAtencion['pea_usu_id_creador']);
      $rsUsuarioOperador = $tblColaborador->getPersonaOrganizacionAreaCargo($idOperador);

      $filePdf = 'oa' . $rsPedidoAtencion['emp_id'] . '_' . str_replace('-','_',$rsPedidoAtencion['pea_codigo']).'.pdf';

      $rsPedidoAtencion['file_pdf'] = $filePdf;
    }

    if($rsPedidoAtencionDetalle !==  FALSE)
    {
    	$rsPedidoAtencionDetalleTmp = array();
      $rsPedidoAtencionDetalleAgrupado = array();

        if($rsPedidoAtencionDetalle !== FALSE)
        {
          foreach($rsPedidoAtencionDetalle as $itemDetalle)
          {
            $rsPedidoAtencionDetalleTmp[$itemDetalle['pdd_prs_id']]['pedidos'][] = $itemDetalle;
            $rsPedidoAtencionDetalleTmp[$itemDetalle['pdd_prs_id']]['det_area'] = $itemDetalle['pdd_ema_id_origen'];
          }
        }

        foreach($rsPedidoAtencionDetalleTmp as $kDetalle => $vDetalle)
        {
          if($kDetalle == 0)
          {
            $nombreColaborador = '';            

            /*$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow(array('emo_id' => $vDetalle['pdd_emo_id_origen']));

            if($rsEmpresaOrganizacion !== FALSE)
            {
              $nombreColaborador =ucwords(mb_strtolower($rsEmpresaOrganizacion['emo_organizacion']));
            }*/
            $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $vDetalle['det_area']));
            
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
              $nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
            }
          }

          $rsPedidoAtencionDetalleAgrupado[$kDetalle]['colaborador'] = $nombreColaborador;
          $rsPedidoAtencionDetalleAgrupado[$kDetalle]['pedidos'] = $vDetalle['pedidos'];

          foreach($vDetalle['pedidos'] as $itmPedido)
          {
          	if($itmPedido['art_fiscalizado'] == 1)
          	{
          		$contieneFiscalizado = true;
          	}            
          }
        }
    }

    $volt->rsPedidoAtencion = $rsPedidoAtencion;
    $volt->rsPedidoAtencionDetalle = $rsPedidoAtencionDetalle;
    $volt->rsPedidoAtencionDetalleAgrupado = $rsPedidoAtencionDetalleAgrupado;
    $volt->rsUsuarioOperador = $rsUsuarioOperador;
    $volt->rsUsuarioPersona = $rsUsuarioPersona;

    sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'ver_atencion.tpl'));
  }
}