<?php
	
class Facturacion_Fe_RegistroDocumento
{
	public function render()
	{
		$volt= new Volt();
    $volt->test_the_if = true;
 
 		//cuando no esta definido que la empresa seleccionada pueda emitir comprobantes de pago electrónicos
		if(!(defined('EMPRESAS_CPE') && is_array(EMPRESAS_CPE) && in_array($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], EMPRESAS_CPE)))
		{
			$volt->msj_error = 'El entorno de trabajo no esta definido para generar comprobantes electrónicos';

			$contenidoRegistro = $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'error.tpl');

			sendJson($contenidoRegistro);

			exit();
		}


		$idTipoDocumento = $_SESSION['_prepareDocumento']['tipo_documento'];

		if($idTipoDocumento == '')
		{
			$idTipoDocumento = 1; //por defecto sera FACTURA;
		}

		$rsCliente = $_SESSION['_prepareDocumento']['cliente'];
		$idDocumento = $_SESSION['_prepareDocumento']['documento_afectado'];
		$rsCabecera = $_SESSION['_prepareDocumento']['cabecera'];
		$rsDetraccion = $_SESSION['_prepareDocumento']['detraccion'];
		$rsAdicional = $_SESSION['_prepareDocumento']['adicional'];
		$rsPie = $_SESSION['_prepareDocumento']['pie'];

		$tblFctCodigoTipoOperacion = new Facturacion_Ds_FctCodigoTipoOperacion();
		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
		$tblFctDocumento = new Facturacion_Ds_FctDocumento();
		$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();
		$tblPlanCuentaNacional = new Main_Ds_PlanCuentaNacional();
		$tlbRegistry = new Fw_Ds_Registry();
		$tblCliente = new Main_Ds_Cliente();
		$tblFctCodigosBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

		$rsFctCodigoTipoOperacion = $tblFctCodigoTipoOperacion->getAll(['cto_estado' => 1]);
		$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getAll();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
		$rsTipoUnidadMedidaComercial = $tblFctTipoUnidadMedidaComercial->getAll();
		$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $idTipoDocumento]);
		$rsFctDocumentoSerie = $tblFctDocumentoSerie->getListadoSeries($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $idTipoDocumento);
		$rsPlanCuentaNacional = $tblPlanCuentaNacional->getRow(['pcn_id' => $rsCabecera['plan_cuenta']]);
		$montoTipoMonedaCambio = $tblFctTipoMonedaCambio->getTipoCambioActual(2); //Tipo de Moneda Dolar
		$rsFctCodigosBienServicio = $tblFctCodigosBienServicio->getAll();
		$rsTiposGuias = SUNAT_TIPOS_GUIA_OTROS;
		
		if($idDocumento != '')
		{
			$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento]);
		}

		$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

    if($procentajeIGV === FALSE)
    {
    	$procentajeIGV = 18;
    }

    if($rsCliente['id'] != '')
    {
    	$tblRuc = new Fw_Ds_Ruc();

    	$rsClienteDB = $tblRuc->getEmpresaRuc($rsCliente['id']);

    	if($rsCliente['tipo'] != 2)
    	{
    		$rsCliente['cliente'] = $rsClienteDB['razon_social'];
    		$rsCliente['tipo_documento_identidad'] = 4;
    		$rsCliente['nro_documento_identidad'] = $rsClienteDB['ruc'];
    		$rsCliente['email'] = '';
    		$rsCliente['direccion'] = $rsClienteDB['direccion'];
    	}
    }

		$volt->rsFctDocumento = $rsFctDocumento;
		$volt->rsCliente = $rsCliente;
		$volt->rsCabecera = $rsCabecera;
		$volt->rsDetraccion = $rsDetraccion;
		$volt->rsAdicional = $rsAdicional;
		$volt->rsPie = $rsPie;
		$volt->rsFctCodigoTipoOperacion = $rsFctCodigoTipoOperacion;
		$volt->rsFctTipoAfectacionIgv = $rsFctTipoAfectacionIgv;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
		$volt->rsTipoUnidadMedidaComercial = $rsTipoUnidadMedidaComercial;
		$volt->rsFctTipoDocumento = $rsFctTipoDocumento;
		$volt->rsFctDocumentoSerie = $rsFctDocumentoSerie;
		$volt->rsPlanCuentaNacional = $rsPlanCuentaNacional;
		$volt->procentajeIGV = $procentajeIGV;
		$volt->montoTipoMonedaCambio = $montoTipoMonedaCambio;
		$volt->rsFctCodigosBienServicio = $rsFctCodigosBienServicio;
		$volt->rsTiposGuias = $rsTiposGuias;

		switch ($idTipoDocumento)
		{
			case 1: //FACTURA
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_registro_factura.tpl');
				break;
			
			case 2: //BOLETA
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_registro_boleta.tpl');
				break;
			
			case 3: //NOTA CREDITO
				$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
				$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getAll();
				
				$volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
				
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_registro_nota_credito.tpl');
				break;
			
			case 4: //NOTA DEBITO
				$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
				$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getAll();
				
				$volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
				
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_registro_nota_debito.tpl');
				break;
			
			default:
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_registro_factura.tpl');
				break;
		}

		sendJson($contenidoRegistro);

	}
}