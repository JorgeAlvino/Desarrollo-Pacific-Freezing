<?php

class Programacion_Fe_ModificarOrdenPago
{
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idOrdenPago = bmgPrm(2);

    $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
    $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
    $tblPeriodo = new Main_Ds_Periodo();
    $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
    $tblLocalidad = new Main_Ds_Localidad();
    $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
    $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
    $tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $tblDcnDestinatarioCuenta = new Documentos_Ds_DcnDestinatarioCuenta();
    $tblTipoCuenta = new Main_Ds_TipoCuenta();
    $tblPrpTipoProceso = new Programacion_Ds_PrpTipoProceso();

    $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $idOrdenPago]);
    $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_pop_id' => $idOrdenPago]);
    $rsPeriodoActual = $tblPeriodo->getPeriodoActual();
    $rsPeriodoSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaActualyPosteriores();
    $rsEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
    $rsLocalidad = $tblLocalidad->getAll();
    $rsPrpTipoPago = $tblPrpTipoPago->getAll(['ptp_estado' => 1]);
    $rsPrpFormaPago = $tblPrpFormaPago->getAll(['pfp_ptp_id' => 2]);
    $rsEntidadFinanciera = $tblEntidadFinanciera->getAll();    
    $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();    
    $rsDcnDestinatarioCuenta = $tblDcnDestinatarioCuenta->getRow(['ddc_id' => $rsPrpOrdenPago['pop_ddc_id']]);
    $rsEntidadFinancieraRow = $tblEntidadFinanciera->getRow(['efi_id' => $rsDcnDestinatarioCuenta['ddc_efi_id']]);
    $rsFctTipoMonedaRow = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDestinatarioCuenta['ddc_tim_id']]);
    $rsLocalidadRow = $tblLocalidad->getRow(['loc_id' => $rsDcnDestinatarioCuenta['ddc_loc_id']]);
    $rsTipoCuenta = $tblTipoCuenta->getRow(['tcu_id' => $rsDcnDestinatarioCuenta['ddc_tcu_id']]);
    $rsPrpTipoProceso = $tblPrpTipoProceso->getAll();
    $fechaProceso = new DateTime(); // Solo para traer la fecha actual en caso la entidad financiera sea BCP

    $volt= new Volt();
    $volt->test_the_if = true;
    
    $volt->rsPrpOrdenPago = $rsPrpOrdenPago;
    $volt->rsPrpOrdenPagoDetalle = $rsPrpOrdenPagoDetalle;
    $volt->rsPeriodoActual = $rsPeriodoActual;
    $volt->rsPeriodoSemanaPosteriores = $rsPeriodoSemanaPosteriores;
    $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    $volt->rsLocalidad = $rsLocalidad;
    $volt->rsLocalidadRow = $rsLocalidadRow;
    $volt->rsPrpTipoPago = $rsPrpTipoPago;
    $volt->rsPrpFormaPago = $rsPrpFormaPago;
    $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
    $volt->rsEntidadFinancieraRow = $rsEntidadFinancieraRow;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
    $volt->rsFctTipoMonedaRow = $rsFctTipoMonedaRow;
    $volt->rsDcnDestinatarioCuenta = $rsDcnDestinatarioCuenta;
    $volt->rsTipoCuenta = $rsTipoCuenta;
    $volt->rsPrpTipoProceso = $rsPrpTipoProceso;
    $volt->fechaProcesoFormat = $fechaProceso->format('d/m/Y');
    
    sendJson ($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'modificar_orden_pago.tpl'));

  }
}