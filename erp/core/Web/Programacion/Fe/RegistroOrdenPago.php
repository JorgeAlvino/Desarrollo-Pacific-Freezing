<?php

class Programacion_Fe_RegistroOrdenPago
{

	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');
    }

    $tblPeriodo = new Main_Ds_Periodo();
    $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
    $tblLocalidad = new Main_Ds_Localidad();
    $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
    $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
    $tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $tblPrpTipoProceso = new Programacion_Ds_PrpTipoProceso();

    $rsPeriodoActual = $tblPeriodo->getPeriodoActual();
    $rsPeriodoSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaActualyPosteriores();
    $rsEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
    $idPersona = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
    $rsLocalidad = $tblLocalidad->getLocalidadesAsignadas($idEmpresaEntornoTrabajo, $idPersona);
    $rsPrpTipoPago = $tblPrpTipoPago->getAll(['ptp_estado' => 1 ]);
    $rsPrpFormaPago = $tblPrpFormaPago->getAll(['pfp_ptp_id' => 2 ]);
    $rsEntidadFinanciera = $tblEntidadFinanciera->getAll(['efi_estado' => 1 ]);
    $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
    $rsPrpTipoProceso = $tblPrpTipoProceso->getAll();
 		$fechaProceso = new DateTime(); // Solo para traer la fecha actual en caso la entidad financiera sea BCP

    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->rsPeriodoActual = $rsPeriodoActual;
    $volt->rsPeriodoSemanaPosteriores = $rsPeriodoSemanaPosteriores;
    $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    $volt->rsLocalidad = $rsLocalidad;
    $volt->rsPrpTipoPago = $rsPrpTipoPago;
    $volt->rsPrpFormaPago = $rsPrpFormaPago;
    $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
    $volt->rsPrpTipoProceso = $rsPrpTipoProceso;
    $volt->fechaProcesoFormat = $fechaProceso->format('d/m/Y');

    sendJson ($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'registro_orden_pago.tpl'));

  }
}