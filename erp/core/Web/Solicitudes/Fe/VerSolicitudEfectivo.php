<?php

class Solicitudes_Fe_VerSolicitudEfectivo
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');
    }

    $idSolicitud = bmgPrm(2);
    
    $volt = new Volt();
    $volt->test_the_if = true;
    
    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblUsuario = new Usuarios_Ds_Usuario();
    $tblColaborador = new Personas_Ds_Persona();
    $tblPersona = new Personas_Ds_Persona();
    $tblPersonaPersona = new Personas_Ds_PersonaPersona();    
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $tblSolSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();
    $tblSolSolicitudEfectivoAccion = new Solicitudes_Ds_SolSolicitudEfectivoAccion();
    $tblSolSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();

    $rsSolicitudEfectivo = $tblSolSolicitudEfectivo->getRow(['sef_id' => $idSolicitud]);

    if($rsSolicitudEfectivo !== FALSE)
    {
    	switch ($rsSolicitudEfectivo['sef_estado'])
    	{
        case SOLICITUD_EFECTIVO_ESTADO_REGISTRADO:
          $estadoSolicitud = 'REGISTRADO';
          break;
        case SOLICITUD_EFECTIVO_ESTADO_INGRESADO:
          $estadoSolicitud = 'INGRESADO';
          break;
        case SOLICITUD_EFECTIVO_ESTADO_APROBADO:
          $estadoSolicitud = 'APROBADO';
          break;
        case SOLICITUD_EFECTIVO_ESTADO_ENTREGADO:
          $estadoSolicitud = 'ENTREGADO';
          break;
        case SOLICITUD_EFECTIVO_ESTADO_TERMINADO:
        	$estadoSolicitud = 'TERMINADO';
      }

      $rsSolicitudEfectivo['sef_estado_format'] = $estadoSolicitud;

      $idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsSolicitudEfectivo['sef_usu_id_creador']);
          
      $rsUsuarioPersona = $tblPersona->getPersonaOrganizacionAreaCargo($idPersona);

      $fechaRegistro = new DateTime($rsSolicitudEfectivo['sef_fecha_registro'] . ' ' . $rsSolicitudEfectivo['sef_hora_registro']);

      $rsSolicitudEfectivo['sef_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
      $rsSolicitudEfectivo['sef_hora_registro_format'] = $fechaRegistro->format('G:i A');

      $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' => $rsSolicitudEfectivo['sef_emp_id_origen']));
      $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsSolicitudEfectivo['sef_ema_id_origen']));
        
      if($rsSolicitudEfectivo['sef_pds_id'] > 0)
      {
        $rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($rsSolicitudEfectivo['sef_pds_id']);        
      }

      $rsSolicitudEfectivoDetalle = $tblSolSolicitudEfectivoDetalle->getSolicitudEfectivoItems($rsSolicitudEfectivo['sef_id']);

      $rsSolicitudesAcciones = $tblSolSolicitudEfectivoAccion->getAll(['sea_sef_id' => $rsSolicitudEfectivo['sef_id']]);
      
      $listaPersonaAcciones = [];

      if(count($rsSolicitudesAcciones) > 0)
      {
        foreach($rsSolicitudesAcciones as $itemAccion)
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
            $rsPersona['sea_tipo_format'] = 'Entregado';
          }

          if($itemAccion['sea_tipo'] == 4)
          {
            $rsPersona['sea_tipo_format'] = 'Terminado';
          }

          $listaPersonaAcciones[] = $rsPersona;
        }
      }
    }

   	$volt->rsEmpresaOrigen = $rsEmpresaOrigen;    
    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
    $volt->rsUsuarioPersona = $rsUsuarioPersona;
    $volt->rsSolicitudEfectivo = $rsSolicitudEfectivo;
    $volt->rsSolicitudEfectivoDetalle = $rsSolicitudEfectivoDetalle;
    $volt->rsPeriodoSemana = $rsPeriodoSemana;
    $volt->rsModulo = $Modulo;
    $volt->listaPersonaAcciones = $listaPersonaAcciones;

    sendJson($volt->render(SOLICITUDES_FE_DIR . DS . 'tpl' . DS . 'ver_solicitud_efectivo.tpl'));
  }
}