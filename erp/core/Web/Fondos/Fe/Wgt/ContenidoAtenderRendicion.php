 <?php

class Solicitudes_Fe_Wgt_ContenidoAtenderRendicion
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');
    }

    $idSolicitudEfectivo = $_POST['idSolicitud'];
    
    $volt = new Volt();
    $volt->test_the_if = true;

    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
    $tblRendicion = new Solicitudes_Ds_SolRendicion();
    $tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();
    $tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();
    $tblLocalidades = new Main_Ds_Localidad();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $tblPeriodo = new Main_Ds_Periodo();
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $tblUsuario = new Usuarios_Ds_Usuario();
    
    $rsRendicion = $tblRendicion->getRow(['sre_sef_id' => $idSolicitudEfectivo]);

    $rsSolicitudEfectivo = $tblSolicitudEfectivo->getRow(['sef_id' => $idSolicitudEfectivo]);
    $fechaRegistro = new DateTime($rsSolicitudEfectivo['sef_fecha_registro'] . ' ' . $rsSolicitudEfectivo['sef_hora_registro']);

    $rsSolicitudEfectivo['sef_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
    $rsSolicitudEfectivo['sef_hora_registro_format'] = $fechaRegistro->format('G:i A');

    $rsSolicitudEfectivoDetalle = $tblSolicitudEfectivoDetalle->getSolicitudEfectivoItems($idSolicitudEfectivo);
    $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' => $rsSolicitudEfectivo['sef_emp_id_origen']));
    $rsEmpresaOrganizacionOrigen = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsSolicitudEfectivo['sef_emo_id_origen']));
    $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsSolicitudEfectivo['sef_ema_id_origen']));    
    $rsPeriodoSemanaActual = $tblPeriodoSemana->getPeriodoSemanaActual();    
    $rsTipoMoneda = $tblFctTipoMoneda->getAll();
    $rsLocalidades = $tblLocalidades->getRow(array('loc_id' => $rsSolicitudEfectivo['sef_loc_id']));
    $rsPeriodo = $tblPeriodo->getRow(array('prd_id' => $rsSolicitudEfectivo['sef_prd_id']));
    $rsPeriodoSemana = $tblPeriodoSemana->getRow(array('pds_id' => $rsSolicitudEfectivo['sef_pds_id']));
    $rsPersona = $tblUsuario->getUsuarioPersona($rsSolicitudEfectivo['sef_usu_id_creador']);

		$volt->rsRendicion = $rsRendicion;
		$volt->rsSolicitudEfectivo = $rsSolicitudEfectivo;
		$volt->rsSolicitudEfectivoDetalle = $rsSolicitudEfectivoDetalle;
		$volt->rsEmpresaOrigen = $rsEmpresaOrigen;
    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
    $volt->rsEmpresaDestino = $rsEmpresaDestino;
    $volt->rsEmpresaOrganizacionOrigen = $rsEmpresaOrganizacionOrigen;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->rsTipoMoneda = $rsTipoMoneda;
    $volt->rsPeriodo = $rsPeriodo;
    $volt->rsPeriodoSemana = $rsPeriodoSemana;
    $volt->rsPersona = $rsPersona;

    echo $volt->render(SOLICITUDES_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_atender_rendicion.tpl');
  }
}