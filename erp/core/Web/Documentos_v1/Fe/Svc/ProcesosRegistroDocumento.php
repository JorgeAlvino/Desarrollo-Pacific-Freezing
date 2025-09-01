<?php

use Cpe\Tools\XmlParser;
use Greenter\Model\Response\CdrResponse;
use Greenter\Ws\Reader\DomCdrReader;
use Greenter\Ws\Reader\XmlReader;
use Greenter\Xml\Parser\InvoiceParser;
use Greenter\Xml\Parser\ReceiptParser;
use Greenter\Xml\Parser\NoteParser;
use Greenter\Ubl\UblValidator;

class Documentos_Fe_Svc_ProcesosRegistroDocumento
{
	public function verificarEmpresa()
	{
		header('Content-Type: application/json');

		$status = 1;
		$rsEmpresa = '';
		$error = '';

		if ($_POST['ruc'] == '') {
			$error = 'Ingrese el RUC';
		}
		$rsEmpresa = ruc($_POST['ruc']);
		if ($rsEmpresa != '') {
			$status = 2;
		} else {
			$error = 'RUC no encontrado';
		}

		echo json_encode(['status' => $status, 'data' => $rsEmpresa->data, 'error' => $error]);
	}

	//agreagado para ver la semana de programacion
	public function verSemana()
	{
		header('Content-Type: application/json');

		$status = 1;
		$rsData = '';
		$error = '';

		if ($_POST['fecha'] == '') {
			$error = 'Ingrese una fecha para buescar la semana de progración en la que se encuentra';
			/*echo json_encode(['status' => 1, 'error' => $error]);
			exit();*/
		}

		$fvencorden = DateTime::createFromFormat('d/m/Y', $_POST['fecha']);
		$rsFecha = (new Select())
			->from(['iso' => TBL_PERIODO_SEMANA_ISO])
			->where('pdi_fecha_inicio <= ?', $fvencorden->format('Y-m-d'))
			->where('pdi_fecha_fin >= ?', $fvencorden->format('Y-m-d'))
			->fetchRow();

		$fveninicio = date("Y/m/d", strtotime($rsFecha->pdi_fecha_inicio));
		$fvenfin = date("Y/m/d", strtotime($rsFecha->pdi_fecha_fin));

		$rsData = 'Nro.-' . $rsFecha->pdi_numero . ' (' . $fveninicio . ' - ' . $fvenfin . ')';

		if ($rsData != '') {
			$status = 2;
			/*echo json_encode(['status' => 2, 'data' => $rsData]);
			exit();*/
		} else {
			$error = 'Fecha no encontrada';
			/*echo json_encode(['status' => 1, 'error' => $error]);
			exit();*/
		}

		echo json_encode(['status' => $status, 'data' => $rsData, 'error' => $error]);
	}
	//fin

	public function verificarDocumento()
	{
		header('Content-Type: application/json');

		if ($_POST['ruc'] == '') {
			$error['ruc'] = 'Ingrese el RUC';
		}

		if ($_POST['tipoDocumento'] == 0) {
			$error['tipoDocumento'] = 'Seleccione el tipo de documento';
		} else {
			if ($_POST['tipoDocumento'] == 1) { // FACTURA ELECTRÓNICA
				$tipoDocumento = SUNAT_COD_FACTURA;
			}
			/*
			elseif ($_POST['tipoDocumento'] == 4) // BOLETA ELECTRÓNICA
			{
				$tipoDocumento = SUNAT_COD_BOLETA;
			}
			*/ elseif ($_POST['tipoDocumento'] == 15) { // NOTA DE CRÉDITO ELECTRÓNICA
				$tipoDocumento = SUNAT_COD_NOTA_CREDITO;
			} elseif ($_POST['tipoDocumento'] == 17) { // NOTA DE DÉBITO ELECTRÓNICA
				$tipoDocumento = SUNAT_COD_NOTA_DEBITO;
			} elseif ($_POST['tipoDocumento'] == 11) { // RECIBO POR HONORARIO ELECTRÓNICO
				$tipoDocumento = SUNAT_COD_RECIBO_X_HONORARIO;
			} else {
				print_r('Error en el tipo de documento');
				exit();
			}
		}

		if ($_POST['serie'] == '') {
			$error['serie'] = 'Ingrese la serie';
		}

		if ($_POST['correlativo'] == '') {
			$error['correlativo'] = 'Ingrese el número';
		}

		if ($_POST['fechaEmision'] == '') {
			$error['fechaEmision'] = 'Ingrese la fecha de emisión';
		}

		if ($_POST['importe'] == '') {
			$error['importe'] = 'Ingrese el importe';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		try {
			$responseSunat = Api_Cpe::consultaValidezCpe($_POST['ruc'], $tipoDocumento, $_POST['serie'], $_POST['correlativo'], $_POST['fechaEmision'], $_POST['importe']);
		} catch (Exception $e) {
			$response = ['status' => 3, 'error' => "La consulta a SUNAT ha fallado, escriba ACEPTADO o RECHAZADO según resultado SUNAT"];
			echo json_encode($response);
			exit();
		}

		if ($responseSunat == false) {
			$response = ['status' => 3, 'error' => "No hubo respuesta de Sunat"];
			echo json_encode($response);
			exit();
		}

		$code = $responseSunat->cpe;

		$description = $responseSunat->str->cpe;

		$response = ['status' => 2, 'code' => $code, 'description' => $description];

		$_SESSION['_prepareDocumento']['respuesta_consulta_xml'] = $response;

		echo json_encode($response);
		exit();
	}

	public function verificarDocumentoManual()
	{
		header('Content-Type: application/json');

		if ($_POST['codigoEstadoDocumento'] == '') {
			$error['codigoEstadoDocumento'] = 'Marque la validación automática de SUNAT';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}
		$descripcion = "NO ACEPTADO";
		if ($_POST['codigoEstadoDocumento'] == 1) {
			$descripcion = "ACEPTADO";
		} else if ($_POST['codigoEstadoDocumento'] == 0) {
			$descripcion = "NO ACEPTADO";
		}

		$response = ['status' => 2, 'code' => $_POST['codigoEstadoDocumento'], 'description' => $descripcion];

		$_SESSION['_prepareDocumento']['respuesta_consulta_xml'] = $response;

		echo json_encode($response);
		exit();
	}

	public function cargarDocumentoCdr()
	{
		header('Content-Type: application/json');

		$file = [];

		$archivoCdr = new Upload($_FILES['RD_iptDocumentoCdr']);

		if ($archivoCdr->uploaded) {
			$archivoCdr->file_new_name_body = $archivoCdr->file_src_name_body;
			$archivoCdr->file_new_name_ext = $archivoCdr->file_src_name_ext;
			$archivoCdr->process(DIR_DOCUMENTOS_FILES_TMP);

			if ($archivoCdr->processed) {
				$file = [
					'nombre'	=> $archivoCdr->file_src_name_body,
					'extension' => $archivoCdr->file_src_name_ext,
					'file' 		=> $archivoCdr->file_src_name_body . '.' . $archivoCdr->file_src_name_ext
				];

				$archivoCdr->Clean();

				$_SESSION['_prepareDocumento']['archivo_cdr'] = $file;
			}
		}

		echo json_encode($file);
	}

	public function removerDocumentoCdr()
	{
		if ($_POST['fileNames'] !== '') {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
				unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
			}
		}
	}

	public function procesarDocumentoCdr()
	{
		header('Content-Type: application/json');

		$fileInfoXml = $_SESSION['_prepareDocumento']['archivo_xml'];
		$fileInfoCdr = $_SESSION['_prepareDocumento']['archivo_cdr'];

		if (count($fileInfoCdr) > 0) {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfoCdr['file'])) {
				$tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

				if ($tblDcnDocumentoSunat->verificarDocumentoCdrGuardado($fileInfoCdr['file'])) {
					$response = ['status' => 1, 'error' => 'El documento CDR ya se encuentra registrado.'];

					echo json_encode($response);
					exit();
				}

				$fileXml = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfoXml['file']);

				$invoiceParser = new InvoiceParser();

				/* $rsDocumento = $invoiceParser->parse($fileXml);

				$xmlSerieNumero = $rsDocumento->getSerie() . '-' . $rsDocumento->getCorrelativo(); */

				$cdrReader = new DomCdrReader(new XmlReader());

				$fileCdr = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfoCdr['file']);

				$result = $cdrReader->getCdrResponse($fileCdr);

				$xmlResponseId = $result->getId(); // Código de la factura
				$xmlResponseCode = $result->getCode();
				$xmlResponseDescription = $result->getDescription();

				/*print($xmlResponseId);
				print('------');
				print($xmlSerieNumero);
				exit();*/
				/* if ($xmlResponseId != $xmlSerieNumero) {
					echo json_encode(['status' => 1, 'error' => 'El documento CDR no coincide con los datos del documento XML.']);
					exit();
				} */

				$response = ['status' => 2, 'code' => $xmlResponseCode, 'description' => $xmlResponseDescription];

				$_SESSION['_prepareDocumento']['contenido_cdr'] = $response;

				echo json_encode($response);
				exit();
			}
		}
	}

	public function cargarDocumentoXml()
	{
		header('Content-Type: application/json');

		$file = [];

		//$archivoXml = new Upload($_FILES['RD_iptDocumentoXml']);
		
		$handle = new Phalcon\Http\Request\File($_FILES['RD_iptDocumentoXml']);

    	if ($handle->isUploadedFile()) {

        	$extension = strtolower($handle->getExtension());
        	
        	$getContent = file_get_contents($handle->getTempName());
        
        	$newFileName = str_replace(' ', '', $handle->getName());
        	
        	$explode = explode('.',$newFileName);
        	
        	$handle->moveTo(DIR_DOCUMENTOS_FILES_TMP. '/' . $newFileName);
        	
        	$file = [
        			'nombre' 	=> $explode[0],
					'extension' => $extension,
					'file' 		=> $newFileName
        		];
			
			$_SESSION['_prepareDocumento']['archivo_xml'] = $file;
    	}
    	
    	

		/*if ($archivoXml->uploaded) {
			$newFileName = str_replace(' ', '', $archivoXml->file_src_name_body);

			$archivoXml->file_new_name_body = $newFileName;
			$archivoXml->file_new_name_ext = $archivoXml->file_src_name_ext;
			$archivoXml->process(DIR_DOCUMENTOS_FILES_TMP);

			if ($archivoXml->processed) {
				$file =	[
					'nombre' 	=> $newFileName,
					'extension' => $archivoXml->file_src_name_ext,
					'file' 		=> $newFileName . '.' . $archivoXml->file_src_name_ext
				];

				$archivoXml->Clean();

				$_SESSION['_prepareDocumento']['archivo_xml'] = $file;
			}
		}*/

		echo json_encode($file);
	}

	public function removerDocumentoXml()
	{
		if ($_POST['fileNames'] !== '') {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
				unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
			}
		}
	}

	public function procesarDocumentoXml()
	{
		header('Content-Type: application/json');

		$fileInfo = $_SESSION['_prepareDocumento']['archivo_xml'];

		if (count($fileInfo) > 0) {

			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfo['file'])) {

				$xml = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfo['file']);
				
				if ($_POST['idTipoDocumento'] == 1) { // FACTURA ELECTRÓNICA
				
					$invoiceParser = new InvoiceParser();
					$rsDocumento = $invoiceParser->parse($xml);

					// Si se está regularizando una factura
					if ($_POST['idDocumento'] != '') {
						$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
						$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
						$tblEmpresa = new Empresas_Ds_Empresa();
	
						$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);
						$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
						$rsEmpresa = $tblEmpresa->getRow(["emp_id" => $rsDcnDocumento["dcu_emp_id"]]);

						$emisor = $rsDocumento->getCompany()->getRuc();
						$cliente = $rsDocumento->getClient();
						$moneda = $rsDocumento->getTipoMoneda();
						$importe = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

						if ($rsDcnDocumento['dcu_rte_numero'] != $emisor) {
							echo json_encode(['status' => 1, 'error' => 'El RUC emisor del documento y de la factura por regularizar no coinciden.']);

							exit();
						}
						if ($rsFctTipoMoneda['tim_codigo'] != $moneda) {
							echo json_encode(['status' => 1, 'error' => 'El tipo de moneda del documento y de la factura por regularizar no coinciden. ']);

							exit();
						}
						if ($rsEmpresa["emp_ruc"] != $cliente->getNumDoc()) {
							echo json_encode(['status' => 1, 'error' => "El RUC cliente del documento y de la factura por regularizar no coinciden.<br>Factura por regularizar: " . $rsEmpresa["emp_razon_social"] . "<br>Documento: " . $cliente->getRznSocial()]);
							exit();
						}

						$dataUpadte = ['dcu_importe' => $importe];
						R::update(TBL_DCN_DOCUMENTO, $dataUpadte, 'dcu_id', $_POST['idDocumento']);
						/*if($rsDcnDocumento['dcu_importe'] != $importe)
						{
							echo json_encode(['status' => 1, 'error' => 'El importe del documento y de la factura por regularizar no coinciden.']);

							exit();
						}*/
					}

					// Si se está importando un XML desde fondos
					if ($_POST['idFondoDetalle'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
						$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

						$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $_POST['idFondoDetalle']]);
						$empresaItemFondo = $tblEmpresa->getRow(['emp_id' => $rsFondoDetalle['fod_emp_id']]);
						$monedaItemFondo = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondoDetalle['fod_tim_id']]);

						$cliente = $rsDocumento->getClient()->getNumDoc();
						$moneda = $rsDocumento->getTipoMoneda();

						if ($empresaItemFondo['emp_ruc'] != $cliente) {
							echo json_encode(['status' => 1, 'error' => 'Las empresas del documento y del fondo no coinciden.']);

							exit();
						}
						if ($monedaItemFondo['tim_codigo'] != $moneda) {
							echo json_encode(['status' => 1, 'error' => 'El tipo de moneda del documento y del fondo no coinciden.']);

							exit();
						}
					}

					$tblEmpresa = new Empresas_Ds_Empresa();

					/*if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);
						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getClient()]);
						exit();
					}*/

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getCompany()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo());

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];
						
					//--------------------------------------------------------------------------------------------------------------------------------------	
						$nombreEmpresa = $tblEmpresa->getRow(['emp_id' => $verificarExistenciaDocumento['dcu_emp_id']]);
						
						$tblLocalidad = new Main_Ds_Localidad();
						$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $verificarExistenciaDocumento['dcu_loc_id']]);
						

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado.</br> 
																	</br> Por: ' . $nombrePersonaFormat.' 
																	</br> En la empresa: '.$nombreEmpresa['emp_nombre'] .' 
																	</br> Localidad: '.$rsLocalidad['loc_nombre'].'
																	</br> Fecha/Hora registro: '.$verificarExistenciaDocumento['dcu_fecha_registro'].' '.$verificarExistenciaDocumento['dcu_hora_registro'].'
																	</br> Documento: '.$verificarExistenciaDocumento['dcu_id'], 
										  'data' => $rsDocumento->getClient()]);
						exit();
					}
					//---------------------------------------------------------------------------------------------------------------------------------------
					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getClient()->getNumDoc());
					
					//--------------------------------------------------------------------------------------------------------------------------------------
					if($_SESSION[FE_USER_SESSION]['usu_id'] != 1){
						
							
						if($rsEmpresa['emp_id'] != $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']){
						
							echo json_encode(['status' => 1, 'error' => 'El documento que estas registrando no pertenece a la empresa en la que te encuentras actualmente.']);
							exit();
						}
					}
				
					
					//---------------------------------------------------------------------------------------------------------------------------------------


					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

					$tblFctTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

					$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdo_codigo' => $rsDocumento->getTipoDoc()]);

					$frmDocumento['clasificacion'] = 1; // Financiero

					if ($rsFctTipoDocumento !== FALSE) {
						$frmDocumento['tipo_documento'] = $rsFctTipoDocumento['tdo_id'];
					}

					$frmDocumento['serie'] = $rsDocumento->getSerie();
					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					//--------------------**********************------------------------(agregado)
					$frmDocumento['importe'] = $importe;
					//--------------------**********************------------------------

					$fechaEmision = $rsDocumento->getFechaEmision();

					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

					if ($rsFctTipoMoneda !== FALSE) {
						$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];
					}

					$frmDocumento['importe'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

					if ($rsDocumento->getFecVencimiento() != '') {
						$fechaVencimiento = $rsDocumento->getFecVencimiento();

						$frmDocumento['fecha_vencimiento'] = $fechaVencimiento->format('d/m/Y');
					}

					$rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
					}

					//---------------------------------------------------------------------------------------------------------------------------------------//

					$details = $rsDocumento->getDetails();

					foreach($details as $key => $detail){

						$frmDocumento['details'][$key]['descripcion'] = $detail->getDescripcion();
						$frmDocumento['details'][$key]['cantidad'] = $detail->getCantidad();
						$frmDocumento['details'][$key]['unidad'] = $detail->getUnidad();
						$frmDocumento['details'][$key]['mtoValorUnitario'] = $detail->getMtoValorUnitario();
						$frmDocumento['details'][$key]['igv'] = $detail->getIgv();
						$frmDocumento['details'][$key]['tipAfeIgv'] = $detail->getTipAfeIgv();
						$frmDocumento['details'][$key]['mtoPrecioUnitario'] = $detail->getMtoPrecioUnitario();
						$frmDocumento['details'][$key]['mtoValorVenta'] = $detail->getMtoValorVenta();
					}

					//---------------------------------------------------------------------------------------------------------------------------------------//

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 1]);
					exit();


				} elseif ($_POST['idTipoDocumento'] == 11) { // RECIBO POR HONORARIO ELECTRÓNICO
					$receiptParser = new ReceiptParser();
					$rsDocumento = $receiptParser->parse($xml);

					// Si se está importando un XML desde fondos
					if ($_POST['idFondoDetalle'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
						$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

						$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $_POST['idFondoDetalle']]);
						$empresaItemFondo = $tblEmpresa->getRow(['emp_id' => $rsFondoDetalle['fod_emp_id']]);
						$monedaItemFondo = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondoDetalle['fod_tim_id']]);

						$cliente = $rsDocumento->getReceptor()->getNumDoc();
						$moneda = $rsDocumento->getMoneda();

						if ($empresaItemFondo['emp_ruc'] != $cliente) {
							echo json_encode(['status' => 1, 'error' => 'Las empresas del documento y del fondo no coinciden.']);

							exit();
						}
						if ($monedaItemFondo['tim_codigo'] != $moneda) {
							echo json_encode(['status' => 1, 'error' => 'El tipo de moneda del documento y del fondo no coinciden.']);

							exit();
						}
					}

					$tblEmpresa = new Empresas_Ds_Empresa();

					if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getReceptor()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);

						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getReceptor()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getReceptor()]);

						exit();
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getPerson()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo());
					
					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];
						
					//--------------------------------------------------------------------------------------------------------------------------------------	
						$nombreEmpresa = $tblEmpresa->getRow(['emp_id' => $verificarExistenciaDocumento['dcu_emp_id']]);
						
						$tblLocalidad = new Main_Ds_Localidad();
						$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $verificarExistenciaDocumento['dcu_loc_id']]);
						

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado.</br> 
																	</br> Por: ' . $nombrePersonaFormat.' 
																	</br> En la empresa: '.$nombreEmpresa['emp_nombre'] .' 
																	</br> Localidad: '.$rsLocalidad['loc_nombre'].'
																	</br> Fecha/Hora registro: '.$verificarExistenciaDocumento['dcu_fecha_registro'].' '.$verificarExistenciaDocumento['dcu_hora_registro'].'
																	</br> Documento: '.$verificarExistenciaDocumento['dcu_id']]);
						exit();
					}
					

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getReceptor()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getReceptor()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getReceptor()->getRznSocial()];

					$rsEmpresa = ruc($rsDocumento->getPerson()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
						$frmDocumento['emisor_direccion'] = $rsDocumento->getPerson()->getAddress()->getDireccion();
					}

					$frmDocumento['clasificacion'] = 1; //financiero

					$frmDocumento['serie'] = $rsDocumento->getSerie();

					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					$fechaEmision = $rsDocumento->getFechaEmision();

					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$frmDocumento['concepto'] = $rsDocumento->getConcepto();

					$frmDocumento['monto_letras'] = $rsDocumento->getMontoLetras();

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getMoneda()]);
					$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];

					if ($rsFctTipoMoneda['tim_id'] == 2) // Si es dólares
					{
						$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
						$valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($fechaEmision->format('Y-m-d'));
						$frmDocumento['valor_tipo_cambio'] = $valorTipoCambio;

						$importeConvertidoSoles = ftnFormatDecimal($rsDocumento->getSubTotal() * $valorTipoCambio);
						$frmDocumento['sub_total_convertido_soles'] = $importeConvertidoSoles;

						$montoRetencionConvertidoSoles = ftnFormatDecimal($rsDocumento->getRetencion() * $valorTipoCambio);
						$frmDocumento['monto_retencion_convertido_soles'] = $montoRetencionConvertidoSoles;
					}

					$frmDocumento['sub_total'] = $rsDocumento->getSubTotal();

					$frmDocumento['retencion_porcentaje'] = $rsDocumento->getPorcentaje();

					$frmDocumento['retencion_monto'] = $rsDocumento->getRetencion();

					$frmDocumento['total'] = $rsDocumento->getTotal();

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 11]);
					exit();
				} elseif ($_POST['idTipoDocumento'] == 15) { // NOTA DE CRÉDITO ELECTRÓNICA
					$noteParser = new NoteParser();

					$rsDocumento = $noteParser->parse($xml);

					$tblEmpresa = new Empresas_Ds_Empresa();

					if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);
						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getClient()]);
						exit();
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getCompany()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo(), $_POST['idTipoDocumento']);

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getClient()]);
						exit();
					}

					if ($rsDocumento->getTipoDoc() != SUNAT_COD_NOTA_CREDITO) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no es una nota de credito electronica']);
						exit();
					}

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
					}

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getClient()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

					$tblFctTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

					$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdo_codigo' => $rsDocumento->getTipoDoc()]);

					$frmDocumento['clasificacion'] = 5; // Notas

					if ($rsFctTipoDocumento !== FALSE) {
						$frmDocumento['tipo_documento'] = $rsFctTipoDocumento['tdo_id'];
					}

					$frmDocumento['serie'] = $rsDocumento->getSerie();
					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					$fechaEmision = $rsDocumento->getFechaEmision();
					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

					if ($rsFctTipoMoneda !== FALSE) {
						$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];
					}

					$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
					$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_codigo' => $rsDocumento->getCodMotivo()]);

					if ($rsFctTipoNotaCredito !== FALSE) {
						$frmDocumento['tipo_nota_credito_id'] = $rsFctTipoNotaCredito['tnc_id'];
						$frmDocumento['tipo_nota_credito_descripcion'] = $rsFctTipoNotaCredito['tnc_descripcion'];
					}

					$frmDocumento['importe'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 15]);
					exit();
				} elseif ($_POST['idTipoDocumento'] == 17) { // NOTA DE DÉBITO ELECTRÓNICA
					$noteParser = new NoteParser();
					$rsDocumento = $noteParser->parse($xml);

					$tblEmpresa = new Empresas_Ds_Empresa();

					if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);

						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getClient()]);

						exit();
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getCompany()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo(), $_POST['idTipoDocumento']);

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getClient()]);
						exit();
					}

					if ($rsDocumento->getTipoDoc() != SUNAT_COD_NOTA_DEBITO) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no es una nota de debito electronica']);

						exit();
					}

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
					}

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getClient()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

					$tblFctTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

					$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdo_codigo' => $rsDocumento->getTipoDoc()]);

					$frmDocumento['clasificacion'] = 5; // Notas

					if ($rsFctTipoDocumento !== FALSE) {
						$frmDocumento['tipo_documento'] = $rsFctTipoDocumento['tdo_id'];
					}

					$frmDocumento['serie'] = $rsDocumento->getSerie();
					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					$fechaEmision = $rsDocumento->getFechaEmision();
					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

					if ($rsFctTipoMoneda !== FALSE) {
						$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];
					}

					$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
					$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_codigo' => $rsDocumento->getCodMotivo()]);

					if ($rsFctTipoNotaDebito !== FALSE) {
						$frmDocumento['tipo_nota_debito_id'] = $rsFctTipoNotaDebito['tnd_id'];
						$frmDocumento['tipo_nota_debito_descripcion'] = $rsFctTipoNotaDebito['tnd_descripcion'];
					}

					$frmDocumento['importe'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 17]);
					exit();
				}
			}
		}
	}

	//Agregado por Carlos Rivera para procesar documentos xml desde fondo, pero de reposición
	//Se crea porque estos documentos deben ser temporales, ya que se registrará recién cuando se guarde el fondo de reposición
	public function procesarDocumentoReposicionXml()
	{
		header('Content-Type: application/json');
		$fileInfo = $_SESSION['_prepareDocumento']['archivo_xml'];
		if (count($fileInfo) > 0) {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfo['file'])) {
				$xml = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfo['file']);

				if ($_POST['idTipoDocumento'] == 1) { // FACTURA ELECTRÓNICA
					$invoiceParser = new InvoiceParser();
					$rsDocumento = $invoiceParser->parse($xml);

					// Si se está importando un XML desde fondos
					if ($_POST['idFondoTemporal'] != '') {
						$tblFondoTemporal = new Fondos_Ds_FondoTemporal();
						$tblEmpresa = new Empresas_Ds_Empresa();
						$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

						$rsFondoDetalle = $tblFondoTemporal->getRow(['fon_id' => $_POST['idFondoTemporal']]);
						$empresaItemFondo = $tblEmpresa->getRow(['emp_id' => $rsFondoDetalle['fon_emp_id']]);
						$monedaItemFondo = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondoDetalle['fon_tim_id']]);

						$cliente = $rsDocumento->getClient()->getNumDoc();
						$moneda = $rsDocumento->getTipoMoneda();

						if ($empresaItemFondo['emp_ruc'] != $cliente) {
							echo json_encode(['status' => 1, 'error' => 'Las empresas del documento (' . $cliente . ') y del fondo (' . $empresaItemFondo['emp_ruc'] . ') no coinciden.']);
							exit();
						}
						if ($monedaItemFondo['tim_codigo'] != $moneda) {
							echo json_encode(['status' => 1, 'error' => 'El tipo de moneda del documento (' . $moneda . ') y del fondo (' . $monedaItemFondo['tim_codigo'] . ') no coinciden.']);
							exit();
						}
					}
					
					$tblEmpresa = new Empresas_Ds_Empresa();

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getCompany()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo());

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getClient()]);
						exit();
					}
					

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getClient()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

					$tblFctTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

					$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdo_codigo' => $rsDocumento->getTipoDoc()]);

					$frmDocumento['clasificacion'] = 1; // Financiero

					if ($rsFctTipoDocumento !== FALSE) {
						$frmDocumento['tipo_documento'] = $rsFctTipoDocumento['tdo_id'];
					}

					$frmDocumento['serie'] = $rsDocumento->getSerie();
					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					//--------------------**********************------------------------(agregado)
					$frmDocumento['importe'] = $importe;
					//--------------------**********************------------------------
					

					$fechaEmision = $rsDocumento->getFechaEmision();

					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);
					
				
					if ($rsFctTipoMoneda !== FALSE) {
						$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];
					}

					$frmDocumento['importe'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());
					

					if ($rsDocumento->getFecVencimiento() != '') {
						$fechaVencimiento = $rsDocumento->getFecVencimiento();

						$frmDocumento['fecha_vencimiento'] = $fechaVencimiento->format('d/m/Y');
					}


					$rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
					}
					

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 1]);
					exit();
				} elseif ($_POST['idTipoDocumento'] == 11) { // RECIBO POR HONORARIO ELECTRÓNICO
					$receiptParser = new ReceiptParser();
					$rsDocumento = $receiptParser->parse($xml);

					// Si se está importando un XML desde fondos
					if ($_POST['idFondoDetalle'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
						$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

						$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $_POST['idFondoDetalle']]);
						$empresaItemFondo = $tblEmpresa->getRow(['emp_id' => $rsFondoDetalle['fod_emp_id']]);
						$monedaItemFondo = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondoDetalle['fod_tim_id']]);

						$cliente = $rsDocumento->getReceptor()->getNumDoc();
						$moneda = $rsDocumento->getMoneda();

						if ($empresaItemFondo['emp_ruc'] != $cliente) {
							echo json_encode(['status' => 1, 'error' => 'Las empresas del documento y del fondo no coinciden.']);

							exit();
						}
						if ($monedaItemFondo['tim_codigo'] != $moneda) {
							echo json_encode(['status' => 1, 'error' => 'El tipo de moneda del documento y del fondo no coinciden.']);

							exit();
						}
					}

					$tblEmpresa = new Empresas_Ds_Empresa();

					if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getReceptor()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);

						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getReceptor()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getReceptor()]);

						exit();
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getPerson()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo());

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getReceptor()]);
						exit();
					}

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getReceptor()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getReceptor()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getReceptor()->getRznSocial()];

					$rsEmpresa = ruc($rsDocumento->getPerson()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
						$frmDocumento['emisor_direccion'] = $rsDocumento->getPerson()->getAddress()->getDireccion();
					}

					$frmDocumento['clasificacion'] = 1; //financiero

					$frmDocumento['serie'] = $rsDocumento->getSerie();

					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					$fechaEmision = $rsDocumento->getFechaEmision();

					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$frmDocumento['concepto'] = $rsDocumento->getConcepto();

					$frmDocumento['monto_letras'] = $rsDocumento->getMontoLetras();

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getMoneda()]);
					$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];

					if ($rsFctTipoMoneda['tim_id'] == 2) // Si es dólares
					{
						$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
						$valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($fechaEmision->format('Y-m-d'));
						$frmDocumento['valor_tipo_cambio'] = $valorTipoCambio;

						$importeConvertidoSoles = ftnFormatDecimal($rsDocumento->getSubTotal() * $valorTipoCambio);
						$frmDocumento['sub_total_convertido_soles'] = $importeConvertidoSoles;

						$montoRetencionConvertidoSoles = ftnFormatDecimal($rsDocumento->getRetencion() * $valorTipoCambio);
						$frmDocumento['monto_retencion_convertido_soles'] = $montoRetencionConvertidoSoles;
					}

					$frmDocumento['sub_total'] = $rsDocumento->getSubTotal();

					$frmDocumento['retencion_porcentaje'] = $rsDocumento->getPorcentaje();

					$frmDocumento['retencion_monto'] = $rsDocumento->getRetencion();

					$frmDocumento['total'] = $rsDocumento->getTotal();

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 11]);
					exit();
				} elseif ($_POST['idTipoDocumento'] == 15) { // NOTA DE CRÉDITO ELECTRÓNICA
					$noteParser = new NoteParser();

					$rsDocumento = $noteParser->parse($xml);

					$tblEmpresa = new Empresas_Ds_Empresa();

					if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);
						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getClient()]);
						exit();
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getCompany()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo(), $_POST['idTipoDocumento']);

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getClient()]);
						exit();
					}

					if ($rsDocumento->getTipoDoc() != SUNAT_COD_NOTA_CREDITO) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no es una nota de credito electronica']);
						exit();
					}

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
					}

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getClient()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

					$tblFctTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

					$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdo_codigo' => $rsDocumento->getTipoDoc()]);

					$frmDocumento['clasificacion'] = 5; // Notas

					if ($rsFctTipoDocumento !== FALSE) {
						$frmDocumento['tipo_documento'] = $rsFctTipoDocumento['tdo_id'];
					}

					$frmDocumento['serie'] = $rsDocumento->getSerie();
					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					$fechaEmision = $rsDocumento->getFechaEmision();
					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

					if ($rsFctTipoMoneda !== FALSE) {
						$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];
					}

					$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
					$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_codigo' => $rsDocumento->getCodMotivo()]);

					if ($rsFctTipoNotaCredito !== FALSE) {
						$frmDocumento['tipo_nota_credito_id'] = $rsFctTipoNotaCredito['tnc_id'];
						$frmDocumento['tipo_nota_credito_descripcion'] = $rsFctTipoNotaCredito['tnc_descripcion'];
					}

					$frmDocumento['importe'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 15]);
					exit();
				} elseif ($_POST['idTipoDocumento'] == 17) { // NOTA DE DÉBITO ELECTRÓNICA
					$noteParser = new NoteParser();
					$rsDocumento = $noteParser->parse($xml);

					$tblEmpresa = new Empresas_Ds_Empresa();

					if (!$tblEmpresa->validarEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a ninguna empresa asociada al sistema.']);

						exit();
					}

					$personaEmpresa = new Personas_Ds_PersonaEmpresa();

					if (!$personaEmpresa->validarPersonaEmpresaRuc($rsDocumento->getClient()->getNumDoc())) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no corresponde a alguna empresa asignada.', 'data' => $rsDocumento->getClient()]);

						exit();
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($rsDocumento->getCompany()->getRuc(), $rsDocumento->getSerie(), $rsDocumento->getCorrelativo());

					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						echo json_encode(['status' => 1, 'error' => 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getClient()]);
						exit();
					}

					if ($rsDocumento->getTipoDoc() != SUNAT_COD_NOTA_DEBITO) {
						echo json_encode(['status' => 1, 'error' => 'El documento cargado no es una nota de debito electronica']);

						exit();
					}

					$frmDocumento['file'] = $fileInfo['file'];

					$rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

					if ($rsEmpresa !== FALSE) {
						$frmDocumento['emisor'] = $rsEmpresa->data;
					}

					$rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getClient()->getNumDoc());

					$frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

					$tblFctTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

					$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdo_codigo' => $rsDocumento->getTipoDoc()]);

					$frmDocumento['clasificacion'] = 5; // Notas

					if ($rsFctTipoDocumento !== FALSE) {
						$frmDocumento['tipo_documento'] = $rsFctTipoDocumento['tdo_id'];
					}

					$frmDocumento['serie'] = $rsDocumento->getSerie();
					$frmDocumento['numero'] = $rsDocumento->getCorrelativo();

					$fechaEmision = $rsDocumento->getFechaEmision();
					$frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

					$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
					$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

					if ($rsFctTipoMoneda !== FALSE) {
						$frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_id'];
					}

					$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
					$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_codigo' => $rsDocumento->getCodMotivo()]);

					if ($rsFctTipoNotaDebito !== FALSE) {
						$frmDocumento['tipo_nota_debito_id'] = $rsFctTipoNotaDebito['tnd_id'];
						$frmDocumento['tipo_nota_debito_descripcion'] = $rsFctTipoNotaDebito['tnd_descripcion'];
					}

					$frmDocumento['importe'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

					echo json_encode(['status' => 2, 'documento' => $frmDocumento, 'tipo_documento' => 17]);
					exit();
				}
			}
		}
	}

	//Agregado por Carlos Rivera
	public function actualizarDocumento()
	{
		header('Content-Type: application/json');

		//Ver si está activa la validación SUNAT
		$tblModulo = new Fw_Ds_Modulo();
		$rsModuloDocumento = $tblModulo->getRow(['mod_id' => MOD_DOCUMENTOS]);

		if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) { //FACTURA ELECTRONICA
			if ($_POST['RD_iptJsonDocumento'] == '') {
				$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
			} else {
				$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
				if (is_null($rsDocumento)) {
					$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
				}
			}
			if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
				$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
			}
			if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
				//Agregar a futuro las validaciones y los inputs correspondientes en ver_orden.tpl
			}
			if (count($_SESSION['_prepareDocumento']['archivo_xml']) <= 0) {
				$error['error_falta_archivo'] = 'Ingrese un xml del tipo "factura".';
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
			if ($_POST['RD_iptJsonDocumento'] == '') {
				$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
			} else {
				$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
				if (is_null($rsDocumento)) {
					$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
				}
			}
			if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
				$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
			}
			if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
				//Agregar a futuro las validaciones y los inputs correspondientes en ver_orden.tpl
			}
			if (count($_SESSION['_prepareDocumento']['archivo_xml']) <= 0) {
				$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "recibo por honorario".';
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
			if ($_POST['RD_iptJsonDocumento'] == '') {
				$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
			} else {
				$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
				if (is_null($rsDocumento)) {
					$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
				}
			}
			if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
				$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
			}
			if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
				//Agregar a futuro las validaciones y los inputs correspondientes en ver_orden.tpl
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) { //FACTURA ELECTRONICA
			$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);
			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = new DateTime();
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}

			//Datos a actualizar de la factura electrónica - TBL_DCN_DOCUMENTO
			$dataDocumento = [
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
			];

			//Actualizamos el documento
			R::update(TBL_DCN_DOCUMENTO, $dataDocumento, 'dcu_id', $_POST['dcu_id']);

			if ($_POST['RD_iptNombreDocumento'] != '') {
				//Renombramos el archivo
				$dataDocumentoSunat = [
					'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
					'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
					'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
					'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
					'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
				];

				//Actualizamos el archivo xml en la BD
				R::update(TBL_DCN_DOCUMENTO_SUNAT, $dataDocumentoSunat, 'dcs_dcu_id', $_POST['dcu_id']);

				//Subimos el archivo -> data/documentos/ID_EMPRESA/files/dcn_ID-DOCUMENTO_NOMBRE-DOCUMENTO.xml
				if ($_POST['RD_iptNombreDocumento'] != '') {
					if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_POST['RD_iptNombreDocumento']);
					}
				}
			}
			$fechaRegistro = new DateTime();
			$dataDcnAccion = [
				"dca_dcu_id" => $_POST['dcu_id'],
				"dca_usu_id" => $_SESSION[FE_USER_SESSION]['usu_id'],
				"dca_fecha_registro" => $fechaRegistro->format("Y-m-d"),
				"dca_hora_registro" => $fechaRegistro->format("H:i:s"),
			];
			R::insert(TBL_DCN_DOCUMENTO_ACCION, $dataDcnAccion);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) { // RECIBO POR HONORARIO ELECTRÓNICO
			$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = new DateTime();
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}

			$dataDocumento = [
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor_direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_referencia' 		=> $rsDocumento['concepto'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
			];
			//Actualizamos el documento
			R::update(TBL_DCN_DOCUMENTO, $dataDocumento, 'dcu_id', $_POST['dcu_id']);

			if ($_POST['RD_iptNombreDocumento'] != '') {
				//Renombramos el archivo
				$dataDocumentoSunat =	[
					'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
					'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
					'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
					'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
					'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
				];

				//Actualizamos el archivo xml en la BD
				R::update(TBL_DCN_DOCUMENTO_SUNAT, $dataDocumentoSunat, 'dcs_dcu_id', $_POST['dcu_id']);

				//Subimos el archivo -> data/documentos/ID_EMPRESA/files/dcn_ID-DOCUMENTO_NOMBRE-DOCUMENTO.xml
				if ($_POST['RD_iptNombreDocumento'] != '') {
					if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_POST['RD_iptNombreDocumento']);
					}
				}
			}

			$fechaRegistro = new DateTime();
			$dataDcnAccion = [
				"dca_dcu_id" => $_POST['dcu_id'],
				"dca_usu_id" => $_SESSION[FE_USER_SESSION]['usu_id'],
				"dca_fecha_registro" => $fechaRegistro->format("Y-m-d"),
				"dca_hora_registro" => $fechaRegistro->format("H:i:s"),
			];
			R::insert(TBL_DCN_DOCUMENTO_ACCION, $dataDcnAccion);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA) { // NOTA DE CRÉDITO ELECTRÓNICA

			$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			$dataDocumento = [
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_tnc_id' 			=> $rsDocumento['tipo_nota_credito_id'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
			];
			//Actualizamos el documento
			R::update(TBL_DCN_DOCUMENTO, $dataDocumento, 'dcu_id', $_POST['dcu_id']);

			if ($_POST['RD_iptNombreDocumento'] != '') {
				//Renombramos el archivo
				$dataDocumentoSunat =	[
					'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
					'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
					'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
					'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
					'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
				];

				//Actualizamos el archivo xml en la BD
				R::update(TBL_DCN_DOCUMENTO_SUNAT, $dataDocumentoSunat, 'dcs_dcu_id', $_POST['dcu_id']);

				//Subimos el archivo -> data/documentos/ID_EMPRESA/files/dcn_ID-DOCUMENTO_NOMBRE-DOCUMENTO.xml
				if ($_POST['RD_iptNombreDocumento'] != '') {
					if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_POST['RD_iptNombreDocumento']);
					}
				}
			}
			$fechaRegistro = new DateTime();
			$dataDcnAccion = [
				"dca_dcu_id" => $_POST['dcu_id'],
				"dca_usu_id" => $_SESSION[FE_USER_SESSION]['usu_id'],
				"dca_fecha_registro" => $fechaRegistro->format("Y-m-d"),
				"dca_hora_registro" => $fechaRegistro->format("H:i:s"),
			];
			R::insert(TBL_DCN_DOCUMENTO_ACCION, $dataDcnAccion);
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) { // NOTA DE DÉBITO ELECTRÓNICA

			$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			$dataDocumento = [
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_tnd_id' 			=> $rsDocumento['tipo_nota_debito_id'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['importe'],
				'dcu_importe_neto' 		=> $rsDocumento['importe'],
				'dcu_importe_aplicable'	=> $rsDocumento['importe']
			];

			$dataOrden = [
				'op_importe'		=> $rsDocumento['importe'],
				'op_importe_total'	=> $rsDocumento['importe'],
			];


			//Actualizamos el documento
			R::update(TBL_DCN_DOCUMENTO, $dataDocumento, 'dcu_id', $_POST['dcu_id']);
			//Actualizamos la orden de pago
			R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $dataOrden, 'op_dcu_id', $_POST['dcu_id']);

			if ($_POST['RD_iptNombreDocumento'] != '') {
				//Renombramos el archivo
				$dataDocumentoSunat =	[
					'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
					'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
					'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
					'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
					'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
				];

				//Actualizamos el archivo xml en la BD
				R::update(TBL_DCN_DOCUMENTO_SUNAT, $dataDocumentoSunat, 'dcs_dcu_id', $_POST['dcu_id']);

				//Subimos el archivo -> data/documentos/ID_EMPRESA/files/dcn_ID-DOCUMENTO_NOMBRE-DOCUMENTO.xml
				if ($_POST['RD_iptNombreDocumento'] != '') {
					if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['dcu_id'] . '_' . $_POST['RD_iptNombreDocumento']);
					}
				}
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}

	public function vistaPreviaDocumentoCargado()
	{
		echo Documentos_Fe_Wgt_VistaPreviaDocumentoCargado::render();
	}

	public function vistaPreviaDocumentoGuardado()
	{
		echo Documentos_Fe_Wgt_VistaPreviaDocumentoGuardado::render();
	}

	// nueva ventana
	public function  vistaPreviaDocumentoNuevo()
	{
		echo Documentos_Fe_Wgt_VistaPreviaDocumentoNuevo::render();
	}

	public function cargarArchivo()
	{
		header('Content-Type: application/json');


		$archivo = new Upload($_FILES['RD_iptArchivo']);

		$ramdomString = strtolower(bmgRandomString('8'));

		$file = [];
		
		if ($archivo->uploaded) {
			$archivo->file_new_name_body = $ramdomString;
			$archivo->file_new_name_ext = $archivo->file_src_name_ext;
			$archivo->process(DIR_DOCUMENTOS_FILES_TMP);

			if ($archivo->processed) {
				
				$file = [
                    'nombre' => $archivo->file_src_name_body,
                    'extencion' => $archivo->file_src_name_ext,
                    'file' => $ramdomString . '.' . $archivo->file_src_name_ext
                ];

				//$_SESSION['_prepareDocumento']['archivo']['nombre'] = $archivo->file_src_name_body;
				//$_SESSION['_prepareDocumento']['archivo']['extension'] = $archivo->file_src_name_ext;
				//$_SESSION['_prepareDocumento']['archivo']['file'] = $ramdomString . '.' . $archivo->file_src_name_ext;

				$archivo->Clean();
			}
		}
		echo json_encode($file);
	}

	public function agregarArchivo()
	{
		//print_r($_SESSION['_prepareDocumento']['archivos']); exit();
		header('Content-Type: application/json');

		if ($_POST['RD_iptTipoArchivo'] == '0') {
			$error['RD_iptTipoArchivo'] = 'Seleccione el tipo de archivo';
		}

		if ($_POST['RD_iptCodigoArchivo'] == '') {
			$error['RD_iptCodigoArchivo'] = 'Ingrese el codigo del archivo';
		}
		
		if ($_POST['RD_iptArchivoTmp'] == '') {
			$error['error_falta_archivo'] = 'No subio el archivo';
		}
		
		if ($_POST['RD_iptArchivoNombreUpload'] == '') {
			$error['error_falta_archivo'] = 'No subio el archivo';
		}
		
		if ($_POST['RD_iptArchivoExtUpload'] == '') {
			$error['error_falta_archivo'] = 'No subio el archivo';
		}

		//if (count($_SESSION['_prepareDocumento']['archivo']) <= 0) {
		//	$error['error_falta_archivo'] = 'Seleccione un archivo';
		//}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}


		$tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
		$rsDcnTipoArchivo = $tblDcnTipoArchivo->getRow(['tia_estado' => 1, 'tia_id' => $_POST['RD_iptTipoArchivo']]);

		$_SESSION['_prepareDocumento']['archivos'][] =	[
			'numero_random'			=> rand(),
			'tipo_archivo_id'		=> $rsDcnTipoArchivo['tia_id'],
			'tipo_archivo_nombre'	=> $rsDcnTipoArchivo['tia_nombre'],
			'valor' 				=> $_POST['RD_iptCodigoArchivo'],
			'comentario'			=> $_POST['RD_iptComentarioArchivo'],
			'archivo_nombre'		=> $_POST['RD_iptArchivoNombreUpload'],
			'archivo_extension'		=> $_POST['RD_iptArchivoExtUpload'],
			'archivo_file'			=> $_POST['RD_iptArchivoTmp']
			//'archivo_nombre'		=> $_SESSION['_prepareDocumento']['archivo']['nombre'],
			//'archivo_extension'		=> $_SESSION['_prepareDocumento']['archivo']['extension'],
			//'archivo_file'			=> $_SESSION['_prepareDocumento']['archivo']['file']
		];

		//unset($_SESSION['_prepareDocumento']['archivo']);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function removerArchivo()
	{
		header('Content-Type: application/json');
		
		//if ($_POST['fileNames'] !== '') {
		//	if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
		//		unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
		//		unset($_SESSION['_prepareDocumento']['archivo']);
		//	}
		//}
		
		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function borrarArchivo()
	{
		if ($_POST['archivo'] != '') {
			if ($_SESSION['_prepareDocumento']['archivos'] != '') {
				foreach ($_SESSION['_prepareDocumento']['archivos'] as $key => $item) {
					if ($_POST['archivo'] == $_SESSION['_prepareDocumento']['archivos'][$key]['archivo_file']) {
						unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivos'][$key]['archivo_file']);
						unset($_SESSION['_prepareDocumento']['archivos'][$key]);
					}
				}
			}
		}
	}

	public function cargarListaArchivos()
	{
		echo Documentos_Fe_Wgt_ListadoArchivosCargados::render();
	}

	public function listaTipoDocumentos()
	{
		echo Documentos_Fe_Wgt_ListaTipoDocumentos::render();
	}

	public function listaTipoMotivos()
	{
		echo Documentos_Fe_Wgt_ListaTipoMotivos::render();
	}

	public function listaSemanasProgramacion()
	{
		echo Documentos_Fe_Wgt_ListaSemanasProgramacion::render();
	}

	public function listaFormaPagos()
	{
		echo Documentos_Fe_Wgt_ListaFormaPagos::render();
	}

	public function listaComplementos()
	{
		echo Documentos_Fe_Wgt_ListadoComplementos::render();
	}

	public function borrarComplemento()
	{
		if ($_POST['keyComplemento'] != '') {
			if ($_SESSION['_prepareDocumento']['complementos'] != '') {
				foreach ($_SESSION['_prepareDocumento']['complementos'] as $key => $item) {
					if ($_POST['keyComplemento'] == $key) {
						unset($_SESSION['_prepareDocumento']['complementos'][$key]);
					}
				}
			}
		}
	}

	public function guardarDocumento()
	{
		header('Content-Type: application/json');
		
		if($_POST['RD_iptBloqueo'])
		{
			if($_POST['RD_iptObservacion'] == '')
			{
				$error['RD_iptObservacion'] = 'Ingrese la Observación.';
			}
		}

		$tblModulo = new Fw_Ds_Modulo();
		$rsModuloDocumento = $tblModulo->getRow(['mod_id' => MOD_DOCUMENTOS]);

		if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
		{
			if ($_POST['RD_iptFechaRecepcion'] == '') {
				$error['RD_iptFechaRecepcion'] = 'Ingrese fecha de recepcion';
			}

			if ($_POST['RD_iptClaseDocumento'] == 0) {
				$error['RD_iptClaseDocumento'] = 'Seleccione la clasificacion del documento';
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_FINANCIERO) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
						if ($_POST['RD_iptJsonDocumento'] == '') {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						} else {
							$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

							if (is_null($rsDocumento)) {
								$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
							}

							if ($rsDocumento['fecha_vencimiento'] == '') // XML SIN FECHA DE VENCIMIENTO
							{
								if ($_POST['RD_iptFechaVencimiento'] == '') {
									$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
								}
							}
						}

						if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
							$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
						}

						if ($rsModuloDocumento['mod_validacion_sunat'] == 1) // VALIDACIÓN ACTIVA
						{
							if (isset($_POST['RD_iptCodigoEstadoDocumento'])) // SI EXISTE MENSAJE DE LA SUNAT
							{
								if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) // NO ESTÁ ACEPTADO
								{
									if ($_POST['RD_iptCodigoEstadoCdr'] == '') // CDR VACÍO
									{
										$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
									} else {
										if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
											$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
										}
									}
								}
							} else {
								if ($_POST['RD_iptCodigoEstadoCdr'] == '') // CDR VACÍO
								{
									$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
								} else {
									if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
										$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
									}
								}
							}
						}

						if ($_POST['RD_iptContiene'] == 0) {
							$error['RD_iptContiene'] = 'Seleccione una opción';
						}

						if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
							$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
						} else {
							foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
								if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_FACTURA) {
									$contadorFacturas++;
								}
							}

							if ($contadorFacturas <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
							}
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
						if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
							$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
						}
						if ($_POST['RD_iptSerieDocumento'] == '') {
							$error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
						}
						if ($_POST['RD_iptNumeroDocumento'] == '') {
							$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						if ($_POST['RD_iptContiene'] == 0) {
							$error['RD_iptContiene'] = 'Seleccione una opción';
						}

						if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
							$tblEmpresa = new Empresas_Ds_Empresa();

							$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

							if ($rsEmpresa) {
								if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
									$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
								}
							}
						}
						//descomentar en produccion
						if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
							$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura12".';
						} else {
							foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
								if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_FACTURA) {
									$contadorFacturas++;
								}
							}

							if ($contadorFacturas <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
							}
						}

						$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
						$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($_POST['RD_iptNumeroIdentidadRemitente'], $_POST['RD_iptSerieDocumento'], $_POST['RD_iptNumeroDocumento']);

						if ($verificarExistenciaDocumento) {
							$tblPersona = new Personas_Ds_Persona();
							$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
							$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

							$error['error_documento_existente'] = 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat;
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
						if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
							$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						if ($_POST['RD_iptContiene'] == 0) {
							$error['RD_iptContiene'] = 'Seleccione una opción';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
						if ($_POST['RD_iptJsonDocumento'] == '') {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						} else {
							$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

							if (is_null($rsDocumento)) {
								$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
							}

							if ($rsDocumento['fecha_vencimiento'] == '') // XML SIN FECHA DE VENCIMIENTO
							{
								if ($_POST['RD_iptFechaVencimiento'] == '') {
									$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
								}
							}
						}

						if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
							$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
						}

						if ($rsModuloDocumento['mod_validacion_sunat'] == 1) // VALIDACIÓN ACTIVA
						{
							if ($_POST['RD_iptCodigoEstadoDocumento'] == '') {
								//$error['RD_iptEstadoDocumento'] = 'Falta realizar la consulta a SUNAT.';
							} else {
								if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) // NO ESTÁ ACEPTADO
								{
									$error['RD_iptEstadoDocumento'] = 'No se puede registrar un RHE sin aceptacion de la SUNAT.';
								}
							}
						}
						//descomentar en produccion
						if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
							$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "recibo por honorario".';
						} else {
							foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
								if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_POR_HONORARIO) {
									$contadorRecibosHonorario++;
								}
							}

							if ($contadorRecibosHonorario <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo por honorario". Ingrese al menos uno por favor.';
							}
						}
					}
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_INTERNO) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if (count($_SESSION['_prepareDocumento']['listaDocumentoDetalle']) <= 0) {
						$error['listaDocumentoDetalle'] = 'Ingrese a menos un item para este documento';
					}
				}

				if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
					$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "movilidad".';
				} else {
					foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
						if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_MOVILIDAD) {
							$contadorMovilidad++;
						}
					}

					if ($contadorMovilidad <= 0) {
						$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "movilidad". Ingrese al menos uno por favor.';
					}
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
						$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
					}
					if ($_POST['RD_iptNumeroSuministroDocumento'] == '') {
						$error['RD_iptNumeroSuministroDocumento'] = 'Ingrese el numero de suministro';
					}
					if ($_POST['RD_iptNumeroReciboDocumento'] == '') {
						$error['RD_iptNumeroReciboDocumento'] = 'Ingrese el numero de recibo';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_ipPeriodoFacturacionDocumento'] == '') {
						$error['RD_ipPeriodoFacturacionDocumento'] = 'Ingrese el periodo de facturacion';
					}
					if ($_POST['RD_iptReferencia'] == '') {
						$error['RD_iptReferencia'] = 'Ingrese una referencia';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}

					if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo segun el tipo de documento seleccionado.';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_INTERNET) {
								$contadorRecibosInternet++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_LUZ) {
								$contadorRecibosLuz++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_AGUA) {
								$contadorRecibosAgua++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_GAS) {
								$contadorRecibosGas++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_TELEFONIA) {
								$contadorRecibosTelefonia++;
							}
						}

						if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET) {
							if ($contadorRecibosInternet <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de internet". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ) {
							if ($contadorRecibosLuz <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de luz". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA) {
							if ($contadorRecibosAgua <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de agua". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS) {
							if ($contadorRecibosGas <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de gas". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA) {
							if ($contadorRecibosTelefonia <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de telefonia". Ingrese al menos uno por favor.';
							}
						}
					}
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_OTROS) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA_PORT_REGULARIZAR) {
						if ($_POST['RD_iptNombreRemitente'] == '') {
							$error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
						}
						if ($_POST['RD_iptNumeroDocumento'] == '') {
							$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}

						if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
							$tblEmpresa = new Empresas_Ds_Empresa();

							$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

							if ($rsEmpresa) {
								if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
									$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
								}
							}
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
						if ($_POST['RD_iptTipoMotivo'] == 0) {
							$error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
						}
						if ($_POST['RD_iptReferencia'] == '') {
							$error['RD_iptReferencia'] = 'Ingrese la referencia';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
					}
				}
			}
		} else // VIA DOCUMENTOS
		{
			if ($_POST['RD_iptFechaRecepcion'] == '') {
				$error['RD_iptFechaRecepcion'] = 'Ingrese fecha de recepcion';
			}
			if ($_POST['RD_iptEmpresaArea'] == 0) {
				$error['RD_iptEmpresaArea'] = 'Seleccione un area';
			}
			if ($_POST['RD_iptLocalidad'] == 0) {
				$error['RD_iptLocalidad'] = 'Seleccione una localidad';
			}

			if ($_POST['RD_iptClaseDocumento'] == 0) {
				$error['RD_iptClaseDocumento'] = 'Seleccione la clasificacion del documento';
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_FINANCIERO) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
						if ($_POST['RD_iptJsonDocumento'] == '') {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						} else {
							$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

							if (is_null($rsDocumento)) {
								$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
							}

							if ($rsDocumento['fecha_vencimiento'] == '') // XML SIN FECHA DE VENCIMIENTO
							{
								if ($_POST['RD_iptFechaVencimiento'] == '') {
									$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
								}
							}
						}

						if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
							$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
						}

						if ($rsModuloDocumento['mod_validacion_sunat'] == 1) // VALIDACIÓN ACTIVA
						{
							if (isset($_POST['RD_iptCodigoEstadoDocumento'])) // SI EXISTE MENSAJE DE LA SUNAT
							{
								if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) // NO ESTÁ ACEPTADO
								{
									if ($_POST['RD_iptCodigoEstadoCdr'] == '') // CDR VACÍO
									{
										$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
									} else {
										if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
											$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
										}
									}
								}
							} else {
								if ($_POST['RD_iptCodigoEstadoCdr'] == '') // CDR VACÍO
								{
									$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
								} else {
									if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
										$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
									}
								}
							}
						}

						if ($_POST['RD_iptTipoPago'] == 0) {
							$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
						}
						if ($_POST['RD_iptFormaPago'] == 0) {
							$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
						}
						if ($_POST['RD_iptContiene'] == 0) {
							$error['RD_iptContiene'] = 'Seleccione una opción';
						}
						//agregado
						// verificar la fecha de vencimiento
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}

						if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
							$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
						} else {
							foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
								if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_FACTURA) {
									$contadorFacturas++;
								}
							}

							if ($contadorFacturas <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
							}
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
						if ($_POST['RD_iptEmpresa'] == 0) {
							$error['RD_iptEmpresa'] = 'Seleccione la empresa';
						}
						if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
							$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
						}
						if ($_POST['RD_iptSerieDocumento'] == '') {
							$error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
						}
						if ($_POST['RD_iptNumeroDocumento'] == '') {
							$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptTipoMoneda'] == 0) {
							$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						if ($_POST['RD_iptTipoPago'] == 0) {
							$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
						}
						if ($_POST['RD_iptFormaPago'] == 0) {
							$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
						}
						if ($_POST['RD_iptContiene'] == 0) {
							$error['RD_iptContiene'] = 'Seleccione una opción';
						}
						//agregado
						// verificar la fecha de vencimiento
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}

						if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
							$tblEmpresa = new Empresas_Ds_Empresa();

							$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

							if ($rsEmpresa) {
								if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
									$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
								}
							}
						}

						if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
							$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
						} else {
							foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
								if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_FACTURA) {
									$contadorFacturas++;
								}
							}

							if ($contadorFacturas <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
							}
						}

						$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
						$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($_POST['RD_iptNumeroIdentidadRemitente'], $_POST['RD_iptSerieDocumento'], $_POST['RD_iptNumeroDocumento']);

						if ($verificarExistenciaDocumento) {
							$tblPersona = new Personas_Ds_Persona();
							$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
							$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

							$error['error_documento_existente'] = 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat;
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
						if ($_POST['RD_iptJsonDocumento'] == '') {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						} else {
							$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

							if (is_null($rsDocumento)) {
								$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
							}

							if ($rsDocumento['fecha_vencimiento'] == '') // XML SIN FECHA DE VENCIMIENTO
							{
								if ($_POST['RD_iptFechaVencimiento'] == '') {
									$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
								}
							}
						}

						if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
							$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
						}

						if ($_POST['RD_iptTipoPago'] == 0) {
							$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
						}
						if ($_POST['RD_iptFormaPago'] == 0) {
							$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
						}

						if ($rsModuloDocumento['mod_validacion_sunat'] == 1) // VALIDACIÓN ACTIVA
						{
							if ($_POST['RD_iptCodigoEstadoDocumento'] == '') {
								//$error['RD_iptEstadoDocumento'] = 'Falta realizar la consulta a SUNAT.';
							} else {
								if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) // NO ESTÁ ACEPTADO
								{
									$error['RD_iptEstadoDocumento'] = 'No se puede registrar un RHE sin aceptacion de la SUNAT.';
								}
							}
						}

						if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
							$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "recibo por honorario".';
						} else {
							foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
								if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_POR_HONORARIO) {
									$contadorRecibosHonorario++;
								}
							}

							if ($contadorRecibosHonorario <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo por honorario". Ingrese al menos uno por favor.';
							}
						}
						//agregado
						// verificar la fecha de vencimiento
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
						if ($_POST['RD_iptEmpresa'] == 0) {
							$error['RD_iptEmpresa'] = 'Seleccione la empresa';
						}
						if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
							$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						if ($_POST['RD_iptTipoMoneda'] == 0) {
							$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
						}
						if ($_POST['RD_iptTipoPago'] == 0) {
							$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
						}
						if ($_POST['RD_iptFormaPago'] == 0) {
							$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
						}
						if ($_POST['RD_iptContiene'] == 0) {
							$error['RD_iptContiene'] = 'Seleccione una opción';
						}
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}

						if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
							$tblEmpresa = new Empresas_Ds_Empresa();

							$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

							if ($rsEmpresa) {
								if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
									$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
								}
							}
						}
					}
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_INTERNO) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == '') {
						$error['RD_iptTipoPago'] = 'Ingrese un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == '') {
						$error['RD_iptFormaPago'] = 'Ingrese una forma de pago';
					}
					// verificar la fecha de vencimiento
					if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
						$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
					}
					if (count($_SESSION['_prepareDocumento']['listaDocumentoDetalle']) <= 0) {
						$error['listaDocumentoDetalle'] = 'Ingrese a menos un item para este documento';
					}

					if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "movilidad".';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_MOVILIDAD) {
								$contadorMovilidad++;
							}
						}

						if ($contadorMovilidad <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "movilidad". Ingrese al menos uno por favor.';
						}
					}
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptEmpresa'] == 0) {
						$error['RD_iptEmpresa'] = 'Seleccione la empresa';
					}
					if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
						$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
					}
					if ($_POST['RD_iptNumeroSuministroDocumento'] == '') {
						$error['RD_iptNumeroSuministroDocumento'] = 'Ingrese el numero de suministro';
					}
					if ($_POST['RD_iptNumeroReciboDocumento'] == '') {
						$error['RD_iptNumeroReciboDocumento'] = 'Ingrese el numero de recibo';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_ipPeriodoFacturacionDocumento'] == '') {
						$error['RD_ipPeriodoFacturacionDocumento'] = 'Ingrese el periodo de facturacion';
					}
					if ($_POST['RD_iptReferencia'] == '') {
						$error['RD_iptReferencia'] = 'Ingrese una referencia';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					// verificar la fecha de vencimiento
					if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
						$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}

					if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo segun el tipo de documento seleccionado.';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_INTERNET) {
								$contadorRecibosInternet++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_LUZ) {
								$contadorRecibosLuz++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_AGUA) {
								$contadorRecibosAgua++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_GAS) {
								$contadorRecibosGas++;
							} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_TELEFONIA) {
								$contadorRecibosTelefonia++;
							}
						}

						if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET) {
							if ($contadorRecibosInternet <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de internet". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ) {
							if ($contadorRecibosLuz <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de luz". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA) {
							if ($contadorRecibosAgua <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de agua". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS) {
							if ($contadorRecibosGas <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de gas". Ingrese al menos uno por favor.';
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA) {
							if ($contadorRecibosTelefonia <= 0) {
								$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de telefonia". Ingrese al menos uno por favor.';
							}
						}
					}
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_OTROS) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
						if ($_POST['RD_iptEmpresa'] == 0) {
							$error['RD_iptEmpresa'] = 'Seleccione la empresa';
						}
						if ($_POST['RD_iptNombreRemitente'] == '') {
							$error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
						}
						if ($_POST['RD_iptNumeroDocumento'] == '') {
							$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptTipoMoneda'] == 0) {
							$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						// verificar la fecha de vencimiento
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}
						if ($_POST['RD_iptTipoPago'] == 0) {
							$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
						}
						if ($_POST['RD_iptFormaPago'] == 0) {
							$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
						}
						if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
							$tblEmpresa = new Empresas_Ds_Empresa();

							$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

							if ($rsEmpresa) {
								if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
									$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
								}
							}
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
						if ($_POST['RD_iptEmpresa'] == 0) {
							$error['RD_iptEmpresa'] = 'Seleccione la empresa';
						}
						if ($_POST['RD_iptTipoMotivo'] == 0) {
							$error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
						}
						if ($_POST['RD_iptReferencia'] == '') {
							$error['RD_iptReferencia'] = 'Ingrese la referencia';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptTipoMoneda'] == 0) {
							$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						// verificar la fecha de vencimiento
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}
						if ($_POST['RD_iptTipoPago'] == 0) {
							$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
						}
						if ($_POST['RD_iptFormaPago'] == 0) {
							$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
						if ($_POST['RD_iptCodigoCdaDocumento'] == '') {
							$error['RD_iptCodigoCdaDocumento'] = 'Ingrese el numero de codigo CDA';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptFechaVencimiento'] == '') {
							$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
						}
						if ($_POST['RD_iptTipoMoneda'] == 0) {
							$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
						// verificar la fecha de vencimiento
						if ($_POST['RD_iptFechaVencimientoOrden'] == '') {
							$error['RD_iptFechaVencimientoOrden'] = 'Ingrese la F. vencimiento orden';
						}
						if ($_POST['RD_iptReferencia'] == '') {
							$error['RD_iptReferencia'] = 'Ingrese una referencia';
						}
					
						
					} elseif($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA_POR_REGULARIZAR){
						if ($_POST['RD_iptEmpresa'] == 0) {
							$error['RD_iptEmpresa'] = 'Seleccione la empresa';
						}
						if ($_POST['RD_iptNombreRemitente'] == '') {
							$error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
						}
					}
					
				}
			} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_NOTAS) {
				if ($_POST['RD_iptTipoDocumento'] == 0) {
					$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
				} else {
					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
						if ($_POST['RD_iptJsonDocumento'] == '') {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						} else {
							$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

							if (is_null($rsDocumento)) {
								$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
							}
						}

						if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
							$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
						}

						if ($rsModuloDocumento['mod_validacion_sunat'] == 1) // VALIDACIÓN ACTIVA
						{
							if ($_POST['RD_iptCodigoEstadoDocumento'] == '') {
								//$error['RD_iptEstadoDocumento'] = 'Falta realizar la consulta a SUNAT.';
							} else {
								if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) // Si es distinto de "ACEPTADO"
								{
									$error['RD_iptEstadoDocumento'] = 'El documento debe estar aceptado por la SUNAT.';
								}
							}
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL) {
						if ($_POST['RD_iptEmpresa'] == 0) {
							$error['RD_iptEmpresa'] = 'Seleccione la empresa';
						}
						if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
							$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
						}
						if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL) {
							if ($_POST['RD_iptTipoNotaCredito'] == 0) {
								$error['RD_iptTipoNotaCredito'] = 'Seleccione el tipo de nota de credito.';
							}
							if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
								$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "nota de credito".';
							} else {
								foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
									if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_NOTA_DE_CREDITO) {
										$contadorNotaCredito++;
									}
								}

								if ($contadorNotaCredito <= 0) {
									$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "nota de credito". Ingrese al menos uno por favor.';
								}
							}
						} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL) {
							if ($_POST['RD_iptTipoNotaDebito'] == 0) {
								$error['RD_iptTipoNotaDebito'] = 'Seleccione el tipo de nota de debito.';
							}
							if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
								$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "nota de debito".';
							} else {
								foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
									if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_NOTA_DE_DEBITO) {
										$contadorNotaDebito++;
									}
								}

								if ($contadorNotaDebito <= 0) {
									$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "nota de debito". Ingrese al menos uno por favor.';
								}
							}
						}
						if ($_POST['RD_iptSerieDocumento'] == '') {
							$error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
						}
						if ($_POST['RD_iptNumeroDocumento'] == '') {
							$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
						}
						if ($_POST['RD_iptFechaEmision'] == '') {
							$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
						}
						if ($_POST['RD_iptTipoMoneda'] == 0) {
							$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
						}
						if ($_POST['RD_iptImporte'] == '') {
							$error['RD_iptImporte'] = 'Ingrese un importe';
						}
					}
				}
			}
		}

		//AGREAGNDO SEMANA DE PROGRAMACION
		if ($_POST['RD_iptIdFondoDetalle'] == '') {
			if (
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || 
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR
			) {
				if ($_POST['RD_iptFechaVencimientoOrden'] != '') {
					$fvencorden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);

					if ($fvencorden->format('Y-m-d') >= date("Y-m-d")) {
						$rsPeriodoSemanaIsoRestantes = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
							->where('pdi_fecha_inicio <= ?', $fvencorden->format('Y-m-d'))
							->where('pdi_fecha_fin >= ?', $fvencorden->format('Y-m-d'))
							->fetchRow();

						$_POST['RD_iptPeriodoSemana'] = $rsPeriodoSemanaIsoRestantes->pdi_id;
					} else {
						$error['error_semana_programacion'] = 'Ingrese una fecha correcta';
					}
				}
			}
		}


		/** Validación de semana de programación **/
		if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
		{
			$time = time();
			$rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
			$dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
			$hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

			if ($dia == 'sábado') {
				if ($hora >= '18:00:00') {
					$error['error_semana_programacion'] = 'Solo se puede adjuntar documentos hasta antes del sabado a las 6:00 PM. Intente la otra semana.';
				}
			} elseif ($dia == 'domingo') {
				$error['error_semana_programacion'] = 'Solo se puede adjuntar documentos hasta antes del sabado a las 6:00 PM. Intente la otra semana.';
			}
		} else // VIA DOCUMENTOS
		{
			if (
				$_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA && $_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_NOTA_CREDITO_MANUAL &&
				$_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA && $_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_NOTA_DEBITO_MANUAL && 
				 $_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_FACTURA_NO_DOMICILIADA_POR_REGULARIZAR
			) {
				if ($_POST['RD_iptPeriodoSemana'] == 0) {
					$error['RD_iptPeriodoSemana'] = 'Seleccione una semana de programacion';
				} else {
					$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
					//esto iba en rpoduccion
					//$rsSiguienteSemana = $tblPeriodoSemanaIso->getPeriodoSemanaSiguiente($_POST['RD_iptPeriodoSemana']);
					$rsSiguienteSemana = $tblPeriodoSemanaIso->getPeriodoSemanaActualyPosteriores($_POST['RD_iptPeriodoSemana']);

					$time = time();
					$rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
					$dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
					$hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

					if ($rsSiguienteSemana['siguiente_semana'] == $_POST['RD_iptPeriodoSemana']) {
						if ($dia == 'viernes') {
							if ($hora >= '18:00:00') {
								$error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del viernes a las 6:00 PM. Por favor, Seleccione otra semana.';
							}
						} elseif ($dia == 'sábado' || $dia == 'domingo') {
							$error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del viernes a las 6:00 PM. Por favor, Seleccione otra semana.';
						}
					}
				}
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}
			//agregado
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);
			$importeOrden = $rsDocumento['importe'];

			$dataDocumento = [
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['importe'],
				'dcu_importe_neto' 		=> $rsDocumento['importe'],
				'dcu_importe_aplicable'	=> $rsDocumento['importe'],
			];
			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $importeOrden,
					'op_importe_total'      => $importeOrden,
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			//agregado
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);
			$importeOrden = $_POST['RD_iptImporte'];

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion' 	=> $_POST['RD_iptCondicionRemitente'],
				'dcu_serie'				=> $_POST['RD_iptSerieDocumento'],
				'dcu_numero' 			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_serie_numero' 		=> $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $importeOrden,
					'op_importe_total'      => $importeOrden,
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);
			$fecha_hoy = new DateTime();

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion'		=> $_POST['RD_iptCondicionRemitente'],
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte'],
				'dcu_fecha_emision' 	=> $fecha_hoy->format('Y-m-d'),
				'dcu_hora_emision'		=> $fecha_hoy->format('H:i:s'),
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $_POST['RD_iptImporte'],
					'op_importe_total'      => $_POST['RD_iptImporte'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
			$dataDocumento = 	[
				'dcu_cdo_id' 		=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 		=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 		=> $_POST['RD_iptEmpresa'],
				'dcu_tim_id' 		=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'	=> $_POST['RD_iptImporte']
			];
		} elseif (
			$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ ||
			$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS ||
			$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO
		) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);

			$dataDocumento = 	[
				'dcu_cdo_id' 				=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 				=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 				=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 			=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 			=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 		=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 			=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion' 		=> $_POST['RD_iptCondicionRemitente'],
				'dcu_numero_suministro'		=> $_POST['RD_iptNumeroSuministroDocumento'],
				'dcu_numero_recibo' 		=> $_POST['RD_iptNumeroReciboDocumento'],
				'dcu_periodo_facturacion'	=> $_POST['RD_ipPeriodoFacturacionDocumento'],
				'dcu_referencia' 			=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision' 		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'			=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'		=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 				=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 				=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'		=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $_POST['RD_iptImporte'],
					'op_importe_total'      => $_POST['RD_iptImporte'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			//agregado
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);
			$importeOrden = $rsDocumento['sub_total'];

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor_direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_referencia' 		=> $rsDocumento['concepto'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['sub_total'],
				'dcu_importe_neto' 		=> $rsDocumento['sub_total'],
				'dcu_importe_aplicable'	=> $rsDocumento['sub_total']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $importeOrden,
					'op_importe_total'      => $importeOrden,
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA_POR_REGULARIZAR || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
			
			
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);
			
			$dataDocumento = 	[
				'dcu_cdo_id' 				=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 				=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 				=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 			=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 			=> $_POST['RD_iptNombreRemitente'],
				'dcu_numero' 				=> $_POST['RD_iptNumeroDocumento'],
				'dcu_referencia' 			=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision' 		=> ($fechaEmision) ? $fechaEmision->format('Y-m-d') : null,
				'dcu_hora_emision'			=> ($fechaEmision) ? $fechaEmision->format('H:i:s') : null,
				'dcu_fecha_vencimiento'		=> ($fechaVencimiento) ? $fechaVencimiento->format('Y-m-d') : null,
				'dcu_tim_id' 				=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 				=> ($_POST['RD_iptImporte']) ? $_POST['RD_iptImporte'] : 0,
				'dcu_importe_neto' 			=> ($_POST['RD_iptImporte']) ? $_POST['RD_iptImporte'] : 0,
				'dcu_importe_aplicable'		=> ($_POST['RD_iptImporte']) ? $_POST['RD_iptImporte'] : 0,
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => ($fechaVencimientoOrden) ? $fechaVencimientoOrden->format('Y-m-d') : null,
					'op_importe'            => ($_POST['RD_iptImporte']) ? $_POST['RD_iptImporte'] : 0,
					'op_importe_total'      => ($_POST['RD_iptImporte']) ? $_POST['RD_iptImporte'] : 0,
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_tnc_id' 			=> $rsDocumento['tipo_nota_credito_id'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['importe'],
				'dcu_importe_neto' 		=> $rsDocumento['importe'],
				'dcu_importe_aplicable'	=> $rsDocumento['importe']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_importe'            => $rsDocumento['importe'],
					'op_importe_total'      => $rsDocumento['importe'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion' 	=> $_POST['RD_iptCondicionRemitente'],
				'dcu_tnc_id' 			=> $_POST['RD_iptTipoNotaCredito'],
				'dcu_serie'				=> $_POST['RD_iptSerieDocumento'],
				'dcu_numero' 			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_serie_numero' 		=> $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_importe'            => $_POST['RD_iptImporte'],
					'op_importe_total'      => $_POST['RD_iptImporte'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_tnd_id' 			=> $rsDocumento['tipo_nota_debito_id'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['importe'],
				'dcu_importe_neto' 		=> $rsDocumento['importe'],
				'dcu_importe_aplicable'	=> $rsDocumento['importe']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_importe'            => $rsDocumento['importe'],
					'op_importe_total'      => $rsDocumento['importe'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);

			$dataDocumento = 	[
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion' 	=> $_POST['RD_iptCondicionRemitente'],
				'dcu_tnd_id' 			=> $_POST['RD_iptTipoNotaDebito'],
				'dcu_serie'				=> $_POST['RD_iptSerieDocumento'],
				'dcu_numero' 			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_serie_numero' 		=> $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_importe'            => $_POST['RD_iptImporte'],
					'op_importe_total'      => $_POST['RD_iptImporte'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);

			$dataDocumento = 	[
				'dcu_cdo_id' 				=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 				=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 				=> $_POST['RD_iptEmpresa'],
				'dcu_dtm_id'				=> $_POST['RD_iptTipoMotivo'],
				'dcu_referencia' 			=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision' 		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'			=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'		=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 				=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 				=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'		=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $_POST['RD_iptImporte'],
					'op_importe_total'      => $_POST['RD_iptImporte'],
				];
			}
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimientoOrden']);

			$dataDocumento = 	[
				'dcu_cdo_id' 				=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 				=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 				=> $_POST['RD_iptEmpresa'],
				'dcu_numero_recibo'			=> $_POST['RD_iptNumeroReciboDocumento'],
				'dcu_codigo_cda'			=> $_POST['RD_iptCodigoCdaDocumento'],
				'dcu_numero_suce'			=> $_POST['RD_ipNumeroSuceDocumento'],
				'dcu_referencia' 			=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision' 		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'			=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'		=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 				=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 				=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'		=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden     =    [
					'op_fecha_venc'         => $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'            => $_POST['RD_iptImporte'],
					'op_importe_total'      => $_POST['RD_iptImporte'],
				];
			}
		}

		$tblPeriodo = new Main_Ds_Periodo();
		$fechaHoy = new DateTime();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();
		$fechaRecepcion = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaRecepcion']);

		$dataDocumento['dcu_prd_id'] = $rsPeriodo['prd_id'];
		$dataDocumento['dcu_fecha_recepcion'] = $fechaRecepcion->format('Y-m-d');
		$dataDocumento['dcu_hora_recepcion'] = $fechaRecepcion->format('H:i:s');
		$dataDocumento['dcu_observacion'] = $_POST['RD_iptObservacion'];
		$dataDocumento['dcu_contiene'] = $_POST['RD_iptContiene'];
		$dataDocumento['dcu_fecha_registro'] = $fechaHoy->format('Y-m-d');
		$dataDocumento['dcu_hora_registro'] = $fechaHoy->format('H:i:s');
		$dataDocumento['dcu_usu_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_id'];
		$dataDocumento['dcu_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
		$dataDocumento['dcu_usu_id_propietario'] = $_SESSION[FE_USER_SESSION]['usu_id'];
		$dataDocumento['dcu_prs_id_propietario'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
		
		if($_POST['RD_iptBloqueo'])
		{
			$dataDocumento['dcu_bloqueo'] = 1;
		}

		if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
		{
			$dataDocumento['dcu_fod_id'] = $_POST['RD_iptIdFondoDetalle'];
			//$dataDocumento['dcu_fod_id'] = $_POST['RD_iptIdFondo'];
			$dataDocumento['dcu_emp_id'] = $_POST['RD_iptEmpresaFondo'];
			$dataDocumento['dcu_loc_id'] = $_POST['RD_iptLocalidadFondo'];
			$dataDocumento['dcu_ema_id'] = $_POST['RD_iptEmpresaAreaFondo'];
			$dataDocumento['dcu_tim_id'] = $_POST['RD_iptTipoMonedaFondo'];
			$dataDocumento['dcu_pdi_id'] = $_POST['RD_iptPeriodoSemanaFondo'];
			$dataDocumento['dcu_pdi_id_sustento'] = $_POST['RD_iptPeriodoSemanaActual'];

			if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
				$dataDocumento['dcu_dtp_id'] = 2; // POR DEFECTO CRÉDITO
				$dataDocumento['dcu_dfp_id'] = 2; // POR DEFECTO TRANSFERENCIA
			} else {
				$dataDocumento['dcu_dtp_id'] = $_POST['RD_iptTipoPagoFondo'];
				$dataDocumento['dcu_dfp_id'] = $_POST['RD_iptFormaPagoFondo'];
			}
		} else // VIA DOCUMENTOS
		{
			/*$dataDocumento['dcu_loc_id'] = $_POST['RD_iptLocalidad'];*/
			$dataDocumento['dcu_loc_id'] = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
			$dataDocumento['dcu_ema_id'] = $_POST['RD_iptEmpresaArea'];
			$dataDocumento['dcu_pdi_id'] = $_POST['RD_iptPeriodoSemana'];

			if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
				$dataDocumento['dcu_dtp_id'] = 2; // POR DEFECTO CRÉDITO
				$dataDocumento['dcu_dfp_id'] = 2; // POR DEFECTO TRANSFERENCIA
			} else {
				$dataDocumento['dcu_dtp_id'] = $_POST['RD_iptTipoPago'];
				$dataDocumento['dcu_dfp_id'] = $_POST['RD_iptFormaPago'];
			}
		}

		$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
		$dataDocumento['dcu_tipo_cambio'] = $tblFctTipoMonedaCambio->getTipoCambioFecha((new DateTime('now'))->format('Y-m-d'));

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$idDocumento = $tblDcnDocumento->insert($dataDocumento);

		if ($_POST['RD_iptIdFondoDetalle'] == '') {
			if (
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA_POR_REGULARIZAR ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR
			) {

				$tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
				$dataOrden['op_dcu_id'] = $idDocumento;
				$dataOrden['op_pdi_id'] = $_POST['RD_iptPeriodoSemana'];
				$dataOrden['op_usu_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_id'];
				$dataOrden['op_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];

				$idOrdenPago = $tblOrden->insert($dataOrden);

				(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_version' => '2'], 'dcu_id', $idDocumento);
				
				try {
					//Creación de la tarea
					$tblTarea = new Tareas_Ds_Tarea();
					//$tblTarea->crearTareaDocumentoNuevoPorIngresar($idDocumento, $idOrdenPago);
					$tblTarea->crearTarea($idDocumento,$idOrdenPago, HITO_ORDEN_PAGO_REGISTRADO, MOD_SUB_DOCUMENTO_NUEVO);
				} catch (\Throwable $th) {
					$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
					$str = $th->getMessage();
					fwrite($fd, $th->getMessage() . "\n\n");
					fclose($fd);
				}
				
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenPago,
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                	
				}

			}else{
				try {
				//Creación de la tarea
				$tblTarea = new Tareas_Ds_Tarea();
				
				$tblTarea->crearTarea($idDocumento,'', HITO_DOCUMENTO_REGISTRADO, MOD_SUB_DOCUMENTO);
				
				} catch (\Throwable $th) {
					$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
					$str = $th->getMessage();
					fwrite($fd, $th->getMessage() . "\n\n");
					fclose($fd);
				}
			}
		}
		
		if ($idDocumento !== FALSE) {
			// REGISTRA SUCESO
			global $scs;
			$scs->registrarSuceso(PROC_DOCUMENTO, $idDocumento, HITO_DOCUMENTO_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $dataDocumento);


			//---------------------------------------------------------------------------------------//

			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {

				$xml = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS .  $_POST['RD_iptNombreDocumento']);

				$tblDcnDocumentoItem = new Documentos_Ds_DcnDocumentoItem();

				$invoiceParser = new InvoiceParser();

				$xmlDocumento = $invoiceParser->parse($xml);
				$details = $xmlDocumento->getDetails();


				foreach($details as $detail){

					$insert = $tblDcnDocumentoItem->insert([
						'dcu_item__dcu_id' => $idDocumento,
						'dcu_item_estado' => 'Activo',
						'dcu_item_descripcion' => $detail->getDescripcion(),
						'dcu_item_cantidad' => $detail->getCantidad(),
						'dcu_item_unidad' => $detail->getUnidad(),
						'dcu_item_valor_unitario' => $detail->getMtoValorUnitario(),
						'dcu_item_precio_unitario' => $detail->getMtoPrecioUnitario(),
						'dcu_item_valor_venta' => $detail->getMtoValorVenta(),
						'dcu_item_igv' => $detail->getIgv(),
						'dcu_item_tipo_afectacion' => $detail->getTipAfeIgv()
					]);

				}

			}

	
			//---------------------------------------------------------------------------------------//

			if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
			{
				$tblFondo = new Fondos_Ds_Fondo();
				$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
				$tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

				$tblFondoDetalle->update(['fod_estado' => FONDO_DETALLE_ESTADO_ID_EN_PROCESO], ['conditions' => 'fod_id = ?', 'bind' => [$_POST['RD_iptIdFondoDetalle']]]);

				$rsFondo = $tblFondo->getFondoByItem($_POST['RD_iptIdFondoDetalle']);

				if ($rsFondo['fon_pfp_id'] == 1) { // SI EL FONDO ES EN EFECTIVO
					$rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getRow(['frd_fod_id' => $_POST['RD_iptIdFondoDetalle']]);

					//Comentado el 29/10/2021 para dejarlo en aprobado
					//$tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO], ['conditions' => 'frd_id = ?', 'bind' => [$rsFondoRendicionDetalle['frd_id']]]);
					if ($rsFondo['fon_nuevo'] != 1) {
						$tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO], ['conditions' => 'frd_id = ?', 'bind' => [$rsFondoRendicionDetalle['frd_id']]]);
					}

					global $scs;

					$scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $rsFondoRendicionDetalle['frd_id'], HITO_FONDO_RENDICION_DETALLE_EN_PROCESO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
				}

				if ($rsFondo['fon_nuevo'] == 1) {
					(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_fod_id' => $_POST['RD_iptIdFondo'], 'dcu_fondo_nuevo' => 1], 'dcu_id', $idDocumento);
				}
			}

			// SI EL EMISOR DEL DOCUMENTO TIENE CUENTAS BANCARIAS POR DEFECTO
			$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento['dcu_tim_id'] == 1) { // SOLES
				$rsRemitenteCuentaPredeterminadaSoles = $tblDcnRemitenteCuenta->getRow(['drc_ws_ruc' => $rsDcnDocumento['dcu_rte_numero'], 'drc_tim_id' => 1, 'drc_por_defecto' => 1, 'drc_eliminado' => 0]);

				if ($rsRemitenteCuentaPredeterminadaSoles !== FALSE) {
					$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

					$datosDcnDocumentoDcnRemitenteCuenta =	[
						'dre_dcu_id' 	=> $idDocumento,
						'dre_drc_id' 	=> $rsRemitenteCuentaPredeterminadaSoles['drc_id'],
						'dre_tipo' 		=> 1
					];

					$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);
				}
			} else { // DÓLARES
				$rsRemitenteCuentaPredeterminadaDolares = $tblDcnRemitenteCuenta->getRow(['drc_ws_ruc' => $rsDcnDocumento['dcu_rte_numero'], 'drc_tim_id' => 2, 'drc_por_defecto' => 1, 'drc_eliminado' => 0]);

				if ($rsRemitenteCuentaPredeterminadaDolares !== FALSE) {
					$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

					$datosDcnDocumentoDcnRemitenteCuenta =	[
						'dre_dcu_id' 	=> $idDocumento,
						'dre_drc_id' 	=> $rsRemitenteCuentaPredeterminadaDolares['drc_id'],
						'dre_tipo' 		=> 1
					];

					$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);
				}
			}

			// ARCHIVOS ADJUNTOS
			$tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();

			if ($_SESSION['_prepareDocumento']['archivos'] != '') {
				foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
					$fechaRegistroArchivo = new DateTime();
					$dataArchivo = [
						'dca_dcu_id' 			=> $idDocumento,
						'dca_tia_id'			=> $archivo['tipo_archivo_id'],
						'dca_codigo'			=> $archivo['valor'],
						'dca_observacion'		=> $archivo['comentario'],
						'dca_nombre' 			=> $archivo['archivo_nombre'],
						'dca_extension'			=> $archivo['archivo_extension'],
						//'dca_ruta_archivo'	=> ,
						'dca_estado'			=> 1,
						"dca_cambio_xml"		=> 0,
						"dca_fecha_registro"	=> $fechaRegistroArchivo->format("Y-m-d H:i:s"),

					];
					
					$exits = $tblDcnDocumentoArchivo->getRow(['dca_dcu_id' => $idDocumento, 'dca_codigo' => $archivo['valor'], 'dca_nombre' => $archivo['archivo_nombre'], 'dca_extension' => $archivo['archivo_extension']]);
					
					if(!$exits){
						
						$idDocumentoArchivo = $tblDcnDocumentoArchivo->insert($dataArchivo);
						
						if ($idDocumentoArchivo !== FALSE) {
							@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
						}
					}
				}
			}

		

			// DATOS ADICIONALES
			if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

			

					$dataDocumentoSunat = [
						'dcs_emp_id' 					=> $rsDocumento['cliente']['id'],
						'dcs_dcu_id' 					=> $idDocumento,
						'dcs_fecha_registro' 			=> $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'				=> $fechaHoy->format('H:i:s'),
						'dcs_usu_id'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];					

					// Si contiene CDR
					if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
						$dataDocumentoSunat['dcs_nombre_archivo_cdr'] = $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
						$dataDocumentoSunat['dcs_dir_cdr'] = constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
						$dataDocumentoSunat['dcs_contenido_cdr'] = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
						$dataDocumentoSunat['dcs_contenido_cdr_code'] = $_SESSION['_prepareDocumento']['contenido_cdr']['code'];
						$dataDocumentoSunat['dcs_contenido_cdr_description'] = $_SESSION['_prepareDocumento']['contenido_cdr']['description'];
					}

					$idDocumentoSunat = $tblDcnDocumentoSunat->insert($dataDocumentoSunat);

					if ($idDocumentoSunat !== FALSE) {
						if ($_POST['RD_iptNombreDocumento'] != '') {
							if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
								@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_POST['RD_iptNombreDocumento']);

								// Si contiene CDR
								if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
									@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
								}
							}
						}
					}
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
				$tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle();

				$listaDocumentoDetalle = $_SESSION['_prepareDocumento']['listaDocumentoDetalle'];

				foreach ($listaDocumentoDetalle as $item) {
					$datosDcnDocumentoDetalle = [
						'ddd_dcu_id' 							=> $idDocumento,
						'ddd_emp_id' 							=> $_POST['RD_iptEmpresa'],
						'ddd_loc_id' 							=> $_POST['RD_iptLocalidad'],
						'ddd_ema_id' 							=> $_POST['RD_iptEmpresaArea'],
						'ddd_movilidad_fecha_gasto' 			=> $item['fecha_gasto'],
						'ddd_movilidad_motivo_desplazamiento'	=> $item['motivo_desplazamiento'],
						'ddd_movilidad_destino' 				=> $item['destino_desplazamiento'],
						'ddd_movilidad_importe_gastado'			=> $item['importe_gastado_viaje'],
						'ddd_fecha_registro'					=> $fechaHoy->format('Y-m-d'),
						'ddd_hora_registro' 					=> $fechaHoy->format('H:i:s'),
						'ddd_usu_id_creador' 					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ddd_prs_id_creador' 					=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
						'ddd_estado'							=> 0
					];

					$idDcnDocumentoDetalle = $tblDcnDocumentoDetalle->insert($datosDcnDocumentoDetalle);

					if ($idDcnDocumentoDetalle !== FALSE) {
						$scs->registrarSuceso(PROC_DOCUMENTO_DETALLE, $idDcnDocumentoDetalle, HITO_DOCUMENTO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDcnDocumentoDetalle);
					}
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

					$dataDocumentoSunat = [
						'dcs_emp_id' 					=> $rsDocumento['cliente']['id'],
						'dcs_dcu_id' 					=> $idDocumento,
						'dcs_fecha_registro' 			=> $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'				=> $fechaHoy->format('H:i:s'),
						'dcs_usu_id'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];

					$idDocumentoSunat = $tblDcnDocumentoSunat->insert($dataDocumentoSunat);

					if ($idDocumentoSunat !== FALSE) {
						if ($_POST['RD_iptNombreDocumento'] != '') {
							if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
								@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_POST['RD_iptNombreDocumento']);
							}
						}
					}
				}

				// PARA RETENCIONES
				if (!isset($_POST['RD_iptExoneracionRetencion'])) {
					$tlbRegistry = new Fw_Ds_Registry();
					$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();

					$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION_RECIBO_HONORARIO');

					if ($tasaRetencion === FALSE) {
						$tasaRetencion = 8;
					}

					if ($rsDocumento['tipo_moneda'] == 1) // Soles
					{
						if ($rsDocumento['sub_total'] > 1500.00) {
							$datosRegimen = [
								'dcr_dcu_id'		=> $idDocumento,
								'dcr_tipo_regimen'	=> 3, // RETENCION
								'drc_importe'		=> $rsDocumento['sub_total'],
								'drc_nro_pago'		=> 1,
								'drc_monto_pago'	=> $rsDocumento['sub_total'],
								'drc_pct'			=> $tasaRetencion,
								'drc_monto_pct' 	=> $rsDocumento['retencion_monto'],
								'drc_importe_total' => $rsDocumento['total']
							];

							if ($rsDcnDocumento['dcu_version'] == 2) {
								$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

								$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_dcu_id' => $idDocumento]);

								$ordenRegimen = [
									'op_importe'          => $rsDocumento['total'],
									'op_importe_retenido' => $rsDocumento['retencion_monto'],
									'op_tipo_regimen'	  => 3,
									'op_importe_total'    => $rsDocumento['total']
								];

								R::update('ws_orden_pago', $ordenRegimen, ['op_id' => $rsDcnDocumentoOrdenPago['op_id']]);

								$validezMantenimiento = TRUE;
							} else {
								$validezMantenimiento = $tblDcnDocumentoRegimen->mantenimientoRegimen($datosRegimen, $idDocumento);
							}

							if ($validezMantenimiento) {
								$tblDcnDocumento->update(['dcu_importe_neto' => $rsDocumento['total'], 'dcu_importe_aplicable' => $rsDocumento['total'], 'dcu_tipo_regimen' => 3], ['conditions' => 'dcu_id  = ? ', 'bind' => [$idDocumento]]);
							}
						}
					} else // Dólares
					{
						if ($rsDocumento['sub_total_convertido_soles'] > 1500.00) {
							$datosRegimen = [
								'dcr_dcu_id'				=> $idDocumento,
								'dcr_tipo_regimen'			=> 3, // RETENCION
								'drc_importe'				=> $rsDocumento['sub_total'],
								'drc_nro_pago'				=> 1,
								'drc_monto_pago'			=> $rsDocumento['sub_total'],
								'drc_pct'					=> $tasaRetencion,
								'drc_monto_pct' 			=> $rsDocumento['retencion_monto'],
								'drc_importe_total' 		=> $rsDocumento['total'],
								'drc_tim_id'				=> 2,
								'drc_valor_cambio' 			=> $rsDocumento['valor_tipo_cambio'],
								'drc_importe_cambio'		=> NULL,
								'drc_monto_pago_cambio'		=> $rsDocumento['sub_total_convertido_soles'],
								'drc_monto_pct_cambio'		=> $rsDocumento['monto_retencion_convertido_soles'],
								'drc_importe_total_cambio'	=> $rsDocumento['sub_total_convertido_soles'] - $rsDocumento['monto_retencion_convertido_soles']
							];

							if ($rsDcnDocumento['dcu_version'] == 2) {
								$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

								$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_dcu_id' => $idDocumento]);
								R::update('ws_orden_pago', ['op_importe' => $rsDocumento['total'], 'op_importe_retenido' => $rsDocumento['retencion_monto'], 'op_tipo_regimen' => 3], ['op_id' => $rsDcnDocumentoOrdenPago['op_id']]);

								$rsdato = $tblDcnDocumentoOrdenPago->getAll(['op_dcu_id' => $idDocumento]);

								foreach ($rsdato as $item) {
									R::update('ws_orden_pago', ['op_importe_total' => $rsDocumento['total']], ['op_id' => $item->op_id]);
								}

								$validezMantenimiento = TRUE;
							} else {
								$validezMantenimiento = $tblDcnDocumentoRegimen->mantenimientoRegimen($datosRegimen, $idDocumento);
							}

							if ($validezMantenimiento) {
								$tblDcnDocumento->update(['dcu_importe_neto' => $rsDocumento['total'], 'dcu_importe_aplicable' => $rsDocumento['total'], 'dcu_tipo_regimen' => 3], ['conditions' => 'dcu_id  = ? ', 'bind' => [$idDocumento]]);
							}
						}
					}
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

					$dataDocumentoSunat =	[
						'dcs_emp_id' 					=> $rsDocumento['cliente']['id'],
						'dcs_dcu_id' 					=> $idDocumento,
						'dcs_fecha_registro' 			=> $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'				=> $fechaHoy->format('H:i:s'),
						'dcs_usu_id'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];

					$idDocumentoSunat = $tblDcnDocumentoSunat->insert($dataDocumentoSunat);

					if ($idDocumentoSunat !== FALSE) {
						if ($_POST['RD_iptNombreDocumento'] != '') {
							if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
								@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_POST['RD_iptNombreDocumento']);
							}
						}
					}
				}
			}

		

			unset($_SESSION['_prepareDocumento']);

			

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}

	//Agregado por Carlos Rivera para guardar documentos de reposición temporalmente
	public function guardarDocumentoTemporal()
	{
		header('Content-Type: application/json');

		$tblModulo = new Fw_Ds_Modulo();
		$rsModuloDocumento = $tblModulo->getRow(['mod_id' => MOD_DOCUMENTOS]);

		//Validación de datos del documento
		if ($_POST['RD_iptFechaRecepcion'] == '') {
			$error['RD_iptFechaRecepcion'] = 'Ingrese fecha de recepcion';
		}
		if ($_POST['RD_iptEmpresaArea'] == 0) {
			$error['RD_iptEmpresaArea'] = 'Seleccione un area';
		}
		if ($_POST['RD_iptLocalidad'] == 0) {
			$error['RD_iptLocalidad'] = 'Seleccione una localidad';
		}
		if ($_POST['RD_iptClaseDocumento'] == 0) {
			$error['RD_iptClaseDocumento'] = 'Seleccione la clasificacion del documento';
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_FINANCIERO) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} else {
				if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
					if ($_POST['RD_iptJsonDocumento'] == '') {
						$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
					} else {
						$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
						if (is_null($rsDocumento)) {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						}
						if ($rsDocumento['fecha_vencimiento'] == '') { // XML SIN FECHA DE VENCIMIENTO
							if ($_POST['RD_iptFechaVencimiento'] == '') {
								$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
							}
						}
					}

					if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
					}

					if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
						if (isset($_POST['RD_iptCodigoEstadoDocumento'])) { // SI EXISTE MENSAJE DE LA SUNAT
							if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) { // NO ESTÁ ACEPTADO
								if ($_POST['RD_iptCodigoEstadoCdr'] == '') { // CDR VACÍO
									$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
								} else {
									if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
										$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
									}
								}
							}
						} else {
							if ($_POST['RD_iptCodigoEstadoCdr'] == '') { // CDR VACÍO
								$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
							} else {
								if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
									$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
								}
							}
						}
					}

					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
					if ($_POST['RD_iptContiene'] == 0) {
						$error['RD_iptContiene'] = 'Seleccione una opción';
					}

					if ($_POST['RF_iptSemanaProgramacion'] == '') {
						$error['RF_iptSemanaProgramacion'] = 'Ingrese la semana de programación';
					}
					
					if ($_POST['RD_iptArchivo_Array'] == '') {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
					} else {
						$archivos = explode(',', $_POST['RD_iptArchivo_Array']);
						
						foreach ($archivos as $item) {
							
							$archivo = explode('|', $item);
							
							if ($archivo[3] == ID_TIPO_ARCHIVO_FACTURA) {
								$contadorFacturas++;
							}
						}
						if ($contadorFacturas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
						}
					}
					
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
					if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
						$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
					}
					if ($_POST['RD_iptSerieDocumento'] == '') {
						$error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
					}
					if ($_POST['RD_iptNumeroDocumento'] == '') {
						$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
					if ($_POST['RD_iptContiene'] == 0) {
						$error['RD_iptContiene'] = 'Seleccione una opción';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);
						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}

					//Archivos adjuntos
					if ($_POST['RD_iptArchivo_Array'] == '') {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
					} else {
						$archivos = explode(',', $_POST['RD_iptArchivo_Array']);
						
						foreach ($archivos as $item) {
							
							$archivo = explode('|', $item);
							
							if ($archivo[3] == ID_TIPO_ARCHIVO_FACTURA) {
								$contadorFacturas++;
							}
						}
						if ($contadorFacturas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
						}
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($_POST['RD_iptNumeroIdentidadRemitente'], $_POST['RD_iptSerieDocumento'], $_POST['RD_iptNumeroDocumento']);
					if ($verificarExistenciaDocumento) {
						
						if($verificarExistenciaDocumento['dcu_fod_id'] != ''){
							
							$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
							$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $verificarExistenciaDocumento['dcu_fod_id']]);
							
							$tblFondo = new Fondos_Ds_Fondo();
							$rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);
							
							$tblPersona = new Personas_Ds_Persona();
							$rsPersona = $tblPersona->getDatosPersonaById($rsFondo['fon_prs_id_creador']);
							$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];
							
							$tblEmpresa = new Empresas_Ds_Empresa();
							$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $verificarExistenciaDocumento['fon_emp_id']]);
							
							$tblLocalidad = new Main_Ds_Localidad();
							$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $verificarExistenciaDocumento['fon_loc_id']]);
							
							$error['error_documento_existente'] = 'El documento ya se encuentra registrado en el fondo N° '.$rsFondo['fon_id'].' por la persona : ' . $nombrePersonaFormat.'  En la empresa: '. $rsEmpresa['emp_nombre'].' y Localidad: '.$rsLocalidad['loc_nombre'];
							
						}else{
							
							$tblPersona = new Personas_Ds_Persona();
							$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
							$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];
							
							$tblEmpresa = new Empresas_Ds_Empresa();
							$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $verificarExistenciaDocumento['dcu_emp_id']]);
							
							$tblLocalidad = new Main_Ds_Localidad();
							$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $verificarExistenciaDocumento['dcu_loc_id']]);
							
							
							$error['error_documento_existente'] = 'El documento ya se encuentra registrado (N° del documento: '.$verificarExistenciaDocumento['dcu_id'].')  por la persona : ' . $nombrePersonaFormat .'  En la empresa: '. $rsEmpresa['emp_nombre'].' y Localidad: '.$rsLocalidad['loc_nombre'];
						}
						
						
					}

					$tblDcnDocumentoTemporal = new Documentos_Ds_DcnDocumentoTemporal();
					$verificarExistenciaDocumento = $tblDcnDocumentoTemporal->verificarExistenciaDocumento($_POST['RD_iptNumeroIdentidadRemitente'], $_POST['RD_iptSerieDocumento'], $_POST['RD_iptNumeroDocumento']);
					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						$error['error_documento_existente'] = 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat;
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
					if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
						$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
					if ($_POST['RD_iptContiene'] == 0) {
						$error['RD_iptContiene'] = 'Seleccione una opción';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);
						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
					if ($_POST['RD_iptJsonDocumento'] == '') {
						$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
					} else {
						$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

						if (is_null($rsDocumento)) {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						}

						if ($rsDocumento['fecha_vencimiento'] == '') { // XML SIN FECHA DE VENCIMIENTO
							if ($_POST['RD_iptFechaVencimiento'] == '') {
								$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
							}
						}
					}

					if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
					}

					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}

					if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
						if (isset($_POST['RD_iptCodigoEstadoDocumento'])) { // SI EXISTE MENSAJE DE LA SUNAT
							if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) { // NO ESTÁ ACEPTADO
								$error['RD_iptEstadoDocumento'] = 'No se puede registrar un RHE sin aceptacion de la SUNAT.';
							}
						}
					}

				/*	if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "recibo por honorario".';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_POR_HONORARIO) {
								$contadorRecibosHonorario++;
							}
						}
						if ($contadorRecibosHonorario <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo por honorario". Ingrese al menos uno por favor.';
						}
					}*/
					
					if ($_POST['RD_iptArchivo_Array'] == '') {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "recibo por honorario".';
					} else {
						$archivos = explode(',', $_POST['RD_iptArchivo_Array']);
						
						foreach ($archivos as $item) {
							
							$archivo = explode('|', $item);
							
							if ($archivo[3] == ID_TIPO_ARCHIVO_RECIBO_POR_HONORARIO) {
								$contadorRecibosHonorario++;
							}
						}
						if ($contadorRecibosHonorario <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo por honorario". Ingrese al menos uno por favor.';
						}
					}
				}
			}
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_INTERNO) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
				if ($_POST['RD_iptTipoMoneda'] == 0) {
					$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
				}
				if ($_POST['RD_iptImporte'] == '') {
					$error['RD_iptImporte'] = 'Ingrese un importe';
				}
				if ($_POST['RD_iptTipoPago'] == '') {
					$error['RD_iptTipoPago'] = 'Ingrese un tipo de pago';
				}
				if ($_POST['RD_iptFormaPago'] == '') {
					$error['RD_iptFormaPago'] = 'Ingrese una forma de pago';
				}
				if($_POST['RD_iptMovilidadIdTrabajador'] == ''){
					$error['RD_iptMovilidadIdTrabajador'] = 'Ingrese al trabajador';
					$error['RD_iptMovilidadAreaTrabajador'] = 'Ingrese el area del trabajador';
					$error['RD_iptMovilidadCargoTrabajador'] = 'Ingrese el cargo del trabajador';
				}
				if (count($_SESSION['_prepareDocumento']['listaDocumentoDetalle']) <= 0) {
					$error['listaDocumentoDetalle'] = 'Ingrese a menos un item para este documento';
				}
				/*if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
					//$error['error_falta_archivo'] = '';
					$alert['error_falta_archivo'] = 'Se registro sin archivo de tipo "Movilidad".';
				} else {
					foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
						if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_MOVILIDAD) {
							$contadorMovilidad++;
						}
					}

					if ($contadorMovilidad <= 0) {
						$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "movilidad". Ingrese al menos uno por favor.';
					}
				}*/
				
				if ($_POST['RD_iptArchivo_Array'] == '') {
					$alert['error_falta_archivo'] = 'Se registro sin archivo de tipo "Movilidad".';
				} else {
					$archivos = explode(',', $_POST['RD_iptArchivo_Array']);
						
					foreach ($archivos as $item) {
							
						$archivo = explode('|', $item);
							
						if ($archivo[3] == ID_TIPO_ARCHIVO_MOVILIDAD) {
							$contadorMovilidad++;
						}
					}
					if ($contadorMovilidad <= 0) {
						$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "movilidad". Ingrese al menos uno por favor.';
					}
				}
				
			}
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} else {
				if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
					$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
				}
				if ($_POST['RD_iptNumeroSuministroDocumento'] == '') {
					$error['RD_iptNumeroSuministroDocumento'] = 'Ingrese el numero de suministro';
				}
				if ($_POST['RD_iptNumeroReciboDocumento'] == '') {
					$error['RD_iptNumeroReciboDocumento'] = 'Ingrese el numero de recibo';
				}
				if ($_POST['RD_iptFechaEmision'] == '') {
					$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
				}
				if ($_POST['RD_iptFechaVencimiento'] == '') {
					$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
				}
				if ($_POST['RD_ipPeriodoFacturacionDocumento'] == '') {
					$error['RD_ipPeriodoFacturacionDocumento'] = 'Ingrese el periodo de facturacion';
				}
				if ($_POST['RD_iptReferencia'] == '') {
					$error['RD_iptReferencia'] = 'Ingrese una referencia';
				}
				if ($_POST['RD_iptTipoMoneda'] == 0) {
					$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
				}
				if ($_POST['RD_iptImporte'] == '') {
					$error['RD_iptImporte'] = 'Ingrese un importe';
				}
				if ($_POST['RD_iptTipoPago'] == 0) {
					$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
				}
				if ($_POST['RD_iptFormaPago'] == 0) {
					$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
				}

				if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
					$tblEmpresa = new Empresas_Ds_Empresa();
					$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

					if ($rsEmpresa) {
						if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
							$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
						}
					}
				}
				
					
				if ($_POST['RD_iptArchivo_Array'] == '') {
					$error['error_falta_archivo'] = 'Ingrese un archivo segun el tipo de documento seleccionado.';
				} else {
					$archivos = explode(',', $_POST['RD_iptArchivo_Array']);
						
					foreach ($archivos as $item) {
						
						$archivo = explode('|', $item);
						
						if ($archivo[3] == ID_TIPO_ARCHIVO_RECIBO_INTERNET) {
							$contadorRecibosInternet++;
						} elseif ($archivo[3] == ID_TIPO_ARCHIVO_RECIBO_LUZ) {
							$contadorRecibosLuz++;
						} elseif ($archivo[3] == ID_TIPO_ARCHIVO_RECIBO_AGUA) {
							$contadorRecibosAgua++;
						} elseif ($archivo[3] == ID_TIPO_ARCHIVO_RECIBO_GAS) {
							$contadorRecibosGas++;
						} elseif ($archivo[3] == ID_TIPO_ARCHIVO_RECIBO_TELEFONIA) {
							$contadorRecibosTelefonia++;
						}
					}
					
					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET) {
						if ($contadorRecibosInternet <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de internet". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ) {
						if ($contadorRecibosLuz <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de luz". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA) {
						if ($contadorRecibosAgua <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de agua". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS) {
						if ($contadorRecibosGas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de gas". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA) {
						if ($contadorRecibosTelefonia <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de telefonia". Ingrese al menos uno por favor.';
						}
					}
				}
				
				
				
				
				
				
				

			/*	if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
					$error['error_falta_archivo'] = 'Ingrese un archivo segun el tipo de documento seleccionado.';
				} else {
					foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
						if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_INTERNET) {
							$contadorRecibosInternet++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_LUZ) {
							$contadorRecibosLuz++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_AGUA) {
							$contadorRecibosAgua++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_GAS) {
							$contadorRecibosGas++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_TELEFONIA) {
							$contadorRecibosTelefonia++;
						}
					}

					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET) {
						if ($contadorRecibosInternet <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de internet". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ) {
						if ($contadorRecibosLuz <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de luz". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA) {
						if ($contadorRecibosAgua <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de agua". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS) {
						if ($contadorRecibosGas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de gas". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA) {
						if ($contadorRecibosTelefonia <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de telefonia". Ingrese al menos uno por favor.';
						}
					}
				}*/
			}
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_OTROS) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} else {
				if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
					if ($_POST['RD_iptNombreRemitente'] == '') {
						$error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
					}
					if ($_POST['RD_iptNumeroDocumento'] == '') {
						$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);
						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
					if ($_POST['RD_iptTipoMotivo'] == 0) {
						$error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
					}
					if ($_POST['RD_iptReferencia'] == '') {
						$error['RD_iptReferencia'] = 'Ingrese la referencia';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
				}
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error, 'alert' => $alert]);
			exit();
		}

		$emisor = '';
		$tipoDocumento = ((new Documentos_Ds_DcnTipoDocumento())->getRow(['tdo_id' => $_POST['RD_iptTipoDocumento']]))['tdo_abreviatura'];
		if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}

			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['importe'],
				'dcu_importe_neto' 		=> $rsDocumento['importe'],
				'dcu_importe_aplicable'	=> $rsDocumento['importe'],
			];

			$dataOrden = [
				'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'		=> $rsDocumento['importe'],
				'op_importe_total'	=> $rsDocumento['importe'],
			];

			$emisor = $dataDocumento['dcu_rte_nombre'];
			$montoDocumento = $rsDocumento['importe'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion' 	=> $_POST['RD_iptCondicionRemitente'],
				'dcu_serie'				=> $_POST['RD_iptSerieDocumento'],
				'dcu_numero' 			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_serie_numero' 		=> $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$emisor = $dataDocumento['dcu_rte_nombre'];
			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion'		=> $_POST['RD_iptCondicionRemitente'],
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$emisor = $dataDocumento['dcu_rte_nombre'];
			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}

			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor_direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_referencia' 		=> $rsDocumento['concepto'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['sub_total'],
				'dcu_importe_neto' 		=> $rsDocumento['sub_total'],
				'dcu_importe_aplicable'	=> $rsDocumento['sub_total']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $rsDocumento['sub_total'],
				'op_importe_total'	=> $rsDocumento['sub_total'],
			];

			$emisor = $dataDocumento['dcu_rte_nombre'];
			$montoDocumento = $rsDocumento['sub_total'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'		=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'		=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'		=> $_POST['RD_iptEmpresa'],
				'dcu_tim_id'		=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'		=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'	=> $_POST['RD_iptImporte'],
				'dcu_correlativo_libro' => $_POST['RD_iptCorrelativo'],
				'dcu_prs_id_movilidad' => $_POST['RD_iptMovilidadIdTrabajador']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'				=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'				=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'				=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero'			=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre'			=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion'			=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado'			=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion'         => $_POST['RD_iptCondicionRemitente'],
				'dcu_numero_suministro'		=> $_POST['RD_iptNumeroSuministroDocumento'],
				'dcu_numero_recibo'			=> $_POST['RD_iptNumeroReciboDocumento'],
				'dcu_periodo_facturacion'	=> $_POST['RD_ipPeriodoFacturacionDocumento'],
				'dcu_referencia'            => $_POST['RD_iptReferencia'],
				'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'          => $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'		=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id'				=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'				=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'			=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'		=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'		=> $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$emisor = $dataDocumento['dcu_rte_nombre'];
			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero'		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre'		=> $_POST['RD_iptNombreRemitente'],
				'dcu_numero'			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_referencia'		=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision'		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id'			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden = [
					'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'		=> $_POST['RD_iptImporte'],
					'op_importe_total'	=> $_POST['RD_iptImporte'],
				];
			}

			$emisor = $dataDocumento['dcu_rte_nombre'];
			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'			=> $_POST['RD_iptEmpresa'],
				'dcu_dtm_id'			=> $_POST['RD_iptTipoMotivo'],
				'dcu_referencia'		=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision'		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id'			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'		=> $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$montoDocumento = $_POST['RD_iptImporte'];
		}

		$rsFctTipoMoneda = (new Facturacion_Ds_FctTipoMoneda())->getRow(['tim_id' => $_POST['RD_iptTipoMoneda']]);
		$montoDocumentoSimbolo = $rsFctTipoMoneda['tim_simbolo'] . ' ' . number_format($montoDocumento, 2, '.', ',');

		$tblPeriodo = new Main_Ds_Periodo();
		$fechaHoy = new DateTime();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();
		$fechaRecepcion = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaRecepcion']);

		$dataDocumento['dcu_prd_id'] = $rsPeriodo['prd_id'];
		$dataDocumento['dcu_fecha_recepcion'] = $fechaRecepcion->format('Y-m-d');
		$dataDocumento['dcu_hora_recepcion'] = $fechaRecepcion->format('H:i:s');
		$dataDocumento['dcu_observacion'] = $_POST['RD_iptObservacion'];
		$dataDocumento['dcu_contiene'] = $_POST['RD_iptContiene'];
		$dataDocumento['dcu_fecha_registro'] = $fechaHoy->format('Y-m-d');
		$dataDocumento['dcu_hora_registro'] = $fechaHoy->format('H:i:s');
		$dataDocumento['dcu_usu_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_id'];
		$dataDocumento['dcu_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
		$dataDocumento['dcu_usu_id_propietario'] = $_SESSION[FE_USER_SESSION]['usu_id'];
		$dataDocumento['dcu_prs_id_propietario'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];


		$dataDocumento['dcu_fod_id'] = $_POST['RD_iptIdFondoTemporal'];
		$dataDocumento['dcu_emp_id'] = $_POST['RD_iptEmpresa'];
		$dataDocumento['dcu_loc_id'] = $_POST['RD_iptLocalidad'];
		$dataDocumento['dcu_ema_id'] = $_POST['RD_iptEmpresaArea'];
		$dataDocumento['dcu_tim_id'] = $_POST['RD_iptTipoMoneda'];
		$dataDocumento['dcu_pdi_id'] = $_POST['RD_iptPeriodoSemana'];
		$dataDocumento['dcu_dtp_id'] = $_POST['RD_iptTipoPago'];
		$dataDocumento['dcu_dfp_id'] = $_POST['RD_iptFormaPago'];

		$tblDcnDocumentoTemporal = new Documentos_Ds_DcnDocumentoTemporal();
		$idDocumento = $tblDcnDocumentoTemporal->insert($dataDocumento);

		if ($idDocumento !== FALSE) {
			if (
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD
			) {
				$tblOrden = new Documentos_Ds_DcnDocumentoOrdenPagoTemporal();
				$dataOrden['op_dcu_id'] = $idDocumento;
				$dataOrden['op_pdi_id'] = $_POST['RD_iptPeriodoSemana'];
				$dataOrden['op_usu_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_id'];
				$dataOrden['op_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];

				//$tblOrden->insert($dataOrden);

				//(new R())->update(TBL_DCN_DOCUMENTO_TEMPORAL, ['dcu_version' => '2'], 'dcu_id', $idDocumento);
			}

			// SI EL EMISOR DEL DOCUMENTO TIENE CUENTAS BANCARIAS POR DEFECTO
			$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();
			$rsDcnDocumento = $tblDcnDocumentoTemporal->getRow(['dcu_id' => $idDocumento]);
			$rsRemitenteCuentaPredeterminada = $tblDcnRemitenteCuenta->getRow(['drc_ws_ruc' => $rsDcnDocumento['dcu_rte_numero'], 'drc_tim_id' => $rsDcnDocumento['dcu_tim_id'], 'drc_por_defecto' => 1, 'drc_eliminado' => 0]);
			if ($rsRemitenteCuentaPredeterminada !== FALSE) {
				$datosDcnDocumentoDcnRemitenteCuenta = [
					'dre_dcu_id'	=> $idDocumento,
					'dre_drc_id'	=> $rsRemitenteCuentaPredeterminada['drc_id'],
					'dre_tipo'		=> 1
				];
				(new R())->insert('ws_dcn_documento_ws_dcn_remitente_cuenta_temporal', $datosDcnDocumentoDcnRemitenteCuenta);
			}

			//$tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
		/*	if ($_SESSION['_prepareDocumento']['archivos'] != '') {
				foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
					$fechaRegistroArchivo = new DateTime();
					$dataArchivo = [
						'dca_dcu_id' 			=> $idDocumento,
						'dca_tia_id'			=> $archivo['tipo_archivo_id'],
						'dca_codigo'			=> $archivo['valor'],
						'dca_observacion'		=> $archivo['comentario'],
						'dca_nombre' 			=> $archivo['archivo_nombre'],
						'dca_extension'			=> $archivo['archivo_extension'],
						//'dca_ruta_archivo'	=> ,
						'dca_estado'			=> 1,
						"dca_cambio_xml"		=> 0,
						"dca_fecha_registro"	=> $fechaRegistroArchivo->format("Y-m-d H:i:s"),
						'dca_archivo_file'		=> $archivo['archivo_file'],
					];

					(new R())->insert(TBL_DCN_DOCUMENTO_ARCHIVO_TEMPORAL, $dataArchivo);
				}
			}*/
			
			if($_POST['RD_iptArchivo_Array'] != ''){
				
				$archivos = explode(',', $_POST['RD_iptArchivo_Array']);
				
				foreach($archivos as $key => $item){
					
					$archivo = explode('|', $item);
					
					if($archivo[0] != '' && $archivo[1] != '' && $archivo[2] != ''){
					
						$validArchivo = (new Documentos_Ds_DcnDocumentoArchivoTemporal())->getRow(['dca_dcu_id' => $idDocumento, 'dca_archivo_file' => $archivo[0].'.'.$archivo[1], 'dca_nombre' => $archivo[2]]);
						
						if(!$validArchivo){
							
							$fechaRegistroArchivo = new DateTime();
						
							$dataArchivo = [
								'dca_dcu_id' 			=> $idDocumento,
								'dca_tia_id'			=> $archivo[3],
								'dca_codigo'			=> $archivo[4],
								'dca_observacion'		=> $archivo[5],
								'dca_nombre' 			=> $archivo[2],
								'dca_extension'			=> $archivo[1],
								//'dca_ruta_archivo'	=> ,
								'dca_estado'			=> 1,
								"dca_cambio_xml"		=> 0,
								"dca_fecha_registro"	=> $fechaRegistroArchivo->format("Y-m-d H:i:s"),
								'dca_archivo_file'		=> $archivo[0].'.'.$archivo[1],
							];
							
							(new R())->insert(TBL_DCN_DOCUMENTO_ARCHIVO_TEMPORAL, $dataArchivo);
							
						}
					}
				}
			}

			//Datos adicionales
			if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$dataDocumentoSunat = [
						'dcs_emp_id'                    => $rsDocumento['cliente']['id'],
						'dcs_dcu_id'                    => $idDocumento,
						'dcs_fecha_registro'            => $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'             => $fechaHoy->format('H:i:s'),
						'dcs_usu_id'                    => $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'        => $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'                   => constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'             => file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];

					// Si contiene CDR
					if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
						$dataDocumentoSunat['dcs_nombre_archivo_cdr'] = $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
						$dataDocumentoSunat['dcs_dir_cdr'] = constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
						$dataDocumentoSunat['dcs_contenido_cdr'] = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
						$dataDocumentoSunat['dcs_contenido_cdr_code'] = $_SESSION['_prepareDocumento']['contenido_cdr']['code'];
						$dataDocumentoSunat['dcs_contenido_cdr_description'] = $_SESSION['_prepareDocumento']['contenido_cdr']['description'];
					}

					(new R())->insert(TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL, $dataDocumentoSunat);
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$dataDocumentoSunat = [
						'dcs_emp_id'					=> $rsDocumento['cliente']['id'],
						'dcs_dcu_id'					=> $idDocumento,
						'dcs_fecha_registro'			=> $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'				=> $fechaHoy->format('H:i:s'),
						'dcs_usu_id'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];

					(new R())->insert(TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL, $dataDocumentoSunat);
				}

				// PARA RETENCIONES
				if (!isset($_POST['RD_iptExoneracionRetencion'])) {
					$tlbRegistry = new Fw_Ds_Registry();
					$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION_RECIBO_HONORARIO');

					if ($tasaRetencion === FALSE) {
						$tasaRetencion = 8;
					}

					if ($rsDocumento['sub_total'] > 1500.00 || $rsDocumento['sub_total_convertido_soles'] > 1500.00) {
						$tblDcnDocumentoOrdenPagoTemporal = new Documentos_Ds_DcnDocumentoOrdenPagoTemporal();
						$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPagoTemporal->getRow(['op_dcu_id' => $idDocumento]);

						$ordenRegimen = [
							'op_importe'			=> $rsDocumento['total'],
							'op_importe_retenido'	=> $rsDocumento['retencion_monto'],
							'op_tipo_regimen'		=> 3,
							'op_importe_total'		=> $rsDocumento['total']
						];

						(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO_TEMPORAL, $ordenRegimen, ['op_id' => $rsDcnDocumentoOrdenPago['op_id']]);

						$tblDcnDocumentoTemporal->update(['dcu_importe_neto' => $rsDocumento['total'], 'dcu_importe_aplicable' => $rsDocumento['total'], 'dcu_tipo_regimen' => 3], ['conditions' => 'dcu_id  = ? ', 'bind' => [$idDocumento]]);
					}
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
				$listaDocumentoDetalle = $_SESSION['_prepareDocumento']['listaDocumentoDetalle'];

				foreach ($listaDocumentoDetalle as $item) {
					$datosDcnDocumentoDetalle = [
						'ddd_dcu_id'							=> $idDocumento,
						'ddd_emp_id'							=> $_POST['RD_iptEmpresa'],
						'ddd_loc_id'							=> $_POST['RD_iptLocalidad'],
						'ddd_ema_id'							=> $_POST['RD_iptEmpresaArea'],
						'ddd_movilidad_fecha_gasto'				=> $item['fecha_gasto'],
						'ddd_movilidad_motivo_desplazamiento'	=> $item['motivo_desplazamiento'],
						'ddd_movilidad_destino'                 => $item['destino_desplazamiento'],
						'ddd_movilidad_importe_gastado'			=> $item['importe_gastado_viaje'],
						'ddd_fecha_registro'					=> $fechaHoy->format('Y-m-d'),
						'ddd_hora_registro'						=> $fechaHoy->format('H:i:s'),
						'ddd_usu_id_creador'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ddd_prs_id_creador'					=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
						'ddd_estado'							=> 0
					];

					(new R())->insert(TBL_DCN_DOCUMENTO_DETALLE_TEMPORAL, $datosDcnDocumentoDetalle);
				}
			}
		}

		//Para identificar los items del fondo
		$listaFondoDetalle = $_SESSION['_prepareFondoReposicion']['listaFondoDetalle'];
		$listaFondoDetalle[] = [
			'idDocumento'		=> $idDocumento,
			'emisor'			=> $emisor,
			'tipo_documento'	=> $tipoDocumento,
			'monto'				=> $montoDocumento,
			'monto_simbolo'		=> $montoDocumentoSimbolo,
			'motivo'			=> $_POST['RD_iptMotivoSustento'],
		];
		$_SESSION['_prepareFondoReposicion']['listaFondoDetalle'] = $listaFondoDetalle;

		unset($_SESSION['_prepareDocumento']);

		$response = ['status' => 2, 'alert' => $alert];
		echo json_encode($response);
		exit();
	}

	public function guardarDocumentoReposicion()
	{
		header('Content-Type: application/json');
		$tblModulo = new Fw_Ds_Modulo();
		$rsModuloDocumento = $tblModulo->getRow(['mod_id' => MOD_DOCUMENTOS]);

		//Validación de datos del documento
		if ($_POST['RD_iptFechaRecepcion'] == '') {
			$error['RD_iptFechaRecepcion'] = 'Ingrese fecha de recepcion';
		}
		if ($_POST['RD_iptEmpresaArea'] == 0) {
			$error['RD_iptEmpresaArea'] = 'Seleccione un area';
		}
		if ($_POST['RD_iptLocalidad'] == 0) {
			$error['RD_iptLocalidad'] = 'Seleccione una localidad';
		}
		if ($_POST['RD_iptClaseDocumento'] == 0) {
			$error['RD_iptClaseDocumento'] = 'Seleccione la clasificacion del documento';
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_FINANCIERO) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} else {
				if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
					if ($_POST['RD_iptJsonDocumento'] == '') {
						$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
					} else {
						$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);
						if (is_null($rsDocumento)) {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						}
						if ($rsDocumento['fecha_vencimiento'] == '') { // XML SIN FECHA DE VENCIMIENTO
							if ($_POST['RD_iptFechaVencimiento'] == '') {
								$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
							}
						}
					}

					if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
					}

					if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
						if (isset($_POST['RD_iptCodigoEstadoDocumento'])) { // SI EXISTE MENSAJE DE LA SUNAT
							if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) { // NO ESTÁ ACEPTADO
								if ($_POST['RD_iptCodigoEstadoCdr'] == '') { // CDR VACÍO
									$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
								} else {
									if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
										$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
									}
								}
							}
						} else {
							if ($_POST['RD_iptCodigoEstadoCdr'] == '') { // CDR VACÍO
								$error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
							} else {
								if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
									$error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
								}
							}
						}
					}

					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
					if ($_POST['RD_iptContiene'] == 0) {
						$error['RD_iptContiene'] = 'Seleccione una opción';
					}

					//Archivos adjuntos
					if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_FACTURA) {
								$contadorFacturas++;
							}
						}

						if ($contadorFacturas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
						}
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
					if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
						$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
					}
					if ($_POST['RD_iptSerieDocumento'] == '') {
						$error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
					}
					if ($_POST['RD_iptNumeroDocumento'] == '') {
						$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
					if ($_POST['RD_iptContiene'] == 0) {
						$error['RD_iptContiene'] = 'Seleccione una opción';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);
						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}

					//Archivos adjuntos
					if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "factura".';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_FACTURA) {
								$contadorFacturas++;
							}
						}
						if ($contadorFacturas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "factura". Ingrese al menos uno por favor.';
						}
					}

					$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
					$verificarExistenciaDocumento = $tblDcnDocumento->verificarExistenciaDocumento($_POST['RD_iptNumeroIdentidadRemitente'], $_POST['RD_iptSerieDocumento'], $_POST['RD_iptNumeroDocumento']);
					if ($verificarExistenciaDocumento) {
						$tblPersona = new Personas_Ds_Persona();
						$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaDocumento['dcu_prs_id_creador']);
						$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

						$error['error_documento_existente'] = 'El documento ya se encuentra registrado por: ' . $nombrePersonaFormat;
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
					if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
						$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
					if ($_POST['RD_iptContiene'] == 0) {
						$error['RD_iptContiene'] = 'Seleccione una opción';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);
						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
					if ($_POST['RD_iptJsonDocumento'] == '') {
						$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
					} else {
						$rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

						if (is_null($rsDocumento)) {
							$error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
						}

						if ($rsDocumento['fecha_vencimiento'] == '') { // XML SIN FECHA DE VENCIMIENTO
							if ($_POST['RD_iptFechaVencimiento'] == '') {
								$error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
							}
						}
					}

					if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
						$error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
					}

					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}

					if ($rsModuloDocumento['mod_validacion_sunat'] == 1) { // VALIDACIÓN ACTIVA
						if (isset($_POST['RD_iptCodigoEstadoDocumento'])) { // SI EXISTE MENSAJE DE LA SUNAT
							if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) { // NO ESTÁ ACEPTADO
								$error['RD_iptEstadoDocumento'] = 'No se puede registrar un RHE sin aceptacion de la SUNAT.';
							}
						}
					}

					if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
						$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "recibo por honorario".';
					} else {
						foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
							if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_POR_HONORARIO) {
								$contadorRecibosHonorario++;
							}
						}
						if ($contadorRecibosHonorario <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo por honorario". Ingrese al menos uno por favor.';
						}
					}
				}
			}
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_INTERNO) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
				if ($_POST['RD_iptTipoMoneda'] == 0) {
					$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
				}
				if ($_POST['RD_iptImporte'] == '') {
					$error['RD_iptImporte'] = 'Ingrese un importe';
				}
				if ($_POST['RD_iptTipoPago'] == '') {
					$error['RD_iptTipoPago'] = 'Ingrese un tipo de pago';
				}
				if ($_POST['RD_iptFormaPago'] == '') {
					$error['RD_iptFormaPago'] = 'Ingrese una forma de pago';
				}
				if (count($_SESSION['_prepareDocumento']['listaDocumentoDetalle']) <= 0) {
					$error['listaDocumentoDetalle'] = 'Ingrese a menos un item para este documento';
				}
				if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
					$error['error_falta_archivo'] = 'Ingrese un archivo del tipo "movilidad".';
				} else {
					foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
						if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_MOVILIDAD) {
							$contadorMovilidad++;
						}
					}

					if ($contadorMovilidad <= 0) {
						$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "movilidad". Ingrese al menos uno por favor.';
					}
				}
			}
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} else {
				if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
					$error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
				}
				if ($_POST['RD_iptNumeroSuministroDocumento'] == '') {
					$error['RD_iptNumeroSuministroDocumento'] = 'Ingrese el numero de suministro';
				}
				if ($_POST['RD_iptNumeroReciboDocumento'] == '') {
					$error['RD_iptNumeroReciboDocumento'] = 'Ingrese el numero de recibo';
				}
				if ($_POST['RD_iptFechaEmision'] == '') {
					$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
				}
				if ($_POST['RD_iptFechaVencimiento'] == '') {
					$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
				}
				if ($_POST['RD_ipPeriodoFacturacionDocumento'] == '') {
					$error['RD_ipPeriodoFacturacionDocumento'] = 'Ingrese el periodo de facturacion';
				}
				if ($_POST['RD_iptReferencia'] == '') {
					$error['RD_iptReferencia'] = 'Ingrese una referencia';
				}
				if ($_POST['RD_iptTipoMoneda'] == 0) {
					$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
				}
				if ($_POST['RD_iptImporte'] == '') {
					$error['RD_iptImporte'] = 'Ingrese un importe';
				}
				if ($_POST['RD_iptTipoPago'] == 0) {
					$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
				}
				if ($_POST['RD_iptFormaPago'] == 0) {
					$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
				}

				if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
					$tblEmpresa = new Empresas_Ds_Empresa();
					$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

					if ($rsEmpresa) {
						if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
							$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
						}
					}
				}

				if (count($_SESSION['_prepareDocumento']['archivos']) <= 0) {
					$error['error_falta_archivo'] = 'Ingrese un archivo segun el tipo de documento seleccionado.';
				} else {
					foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
						if ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_INTERNET) {
							$contadorRecibosInternet++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_LUZ) {
							$contadorRecibosLuz++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_AGUA) {
							$contadorRecibosAgua++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_GAS) {
							$contadorRecibosGas++;
						} elseif ($archivo['tipo_archivo_id'] == ID_TIPO_ARCHIVO_RECIBO_TELEFONIA) {
							$contadorRecibosTelefonia++;
						}
					}

					if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET) {
						if ($contadorRecibosInternet <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de internet". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ) {
						if ($contadorRecibosLuz <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de luz". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA) {
						if ($contadorRecibosAgua <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de agua". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS) {
						if ($contadorRecibosGas <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de gas". Ingrese al menos uno por favor.';
						}
					} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA) {
						if ($contadorRecibosTelefonia <= 0) {
							$error['error_falta_archivo'] = 'No ha ingresado un archivo del tipo "recibo de telefonia". Ingrese al menos uno por favor.';
						}
					}
				}
			}
		} elseif ($_POST['RD_iptClaseDocumento'] == ID_CLASIFICACION_OTROS) {
			if ($_POST['RD_iptTipoDocumento'] == 0) {
				$error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
			} else {
				if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
					if ($_POST['RD_iptNombreRemitente'] == '') {
						$error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
					}
					if ($_POST['RD_iptNumeroDocumento'] == '') {
						$error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}

					if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
						$tblEmpresa = new Empresas_Ds_Empresa();
						$rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);
						if ($rsEmpresa) {
							if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
								$error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
							}
						}
					}
				} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
					if ($_POST['RD_iptTipoMotivo'] == 0) {
						$error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
					}
					if ($_POST['RD_iptReferencia'] == '') {
						$error['RD_iptReferencia'] = 'Ingrese la referencia';
					}
					if ($_POST['RD_iptFechaEmision'] == '') {
						$error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
					}
					if ($_POST['RD_iptFechaVencimiento'] == '') {
						$error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
					}
					if ($_POST['RD_iptTipoMoneda'] == 0) {
						$error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
					}
					if ($_POST['RD_iptImporte'] == '') {
						$error['RD_iptImporte'] = 'Ingrese un importe';
					}
					if ($_POST['RD_iptTipoPago'] == 0) {
						$error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
					}
					if ($_POST['RD_iptFormaPago'] == 0) {
						$error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
					}
				}
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$fechaRegistro = new DateTime();
		$datosFondoDetalle = [
			'fod_fon_id'            => $_POST['RD_iptIdFondo'],
			'fod_emp_id'            => $_POST['RD_iptEmpresa'],
			'fod_loc_id'            => $_POST['RD_iptLocalidad'],
			'fod_ema_id'            => $_POST['RD_iptEmpresaArea'],
			'fod_tim_id'            => $_POST['RD_iptTipoMoneda'],
			'fod_motivo'            => $_POST['RD_iptMotivoSustento'],
			'fod_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
			'fod_hora_registro'     => $fechaRegistro->format('H:i:s'),
			'fod_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
			'fod_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
			'fod_estado'            => 0
		];

		if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}

			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor']['direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['importe'],
				'dcu_importe_neto' 		=> $rsDocumento['importe'],
				'dcu_importe_aplicable'	=> $rsDocumento['importe'],
			];

			$dataOrden = [
				'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'		=> $rsDocumento['importe'],
				'op_importe_total'	=> $rsDocumento['importe'],
			];

			$montoDocumento = $rsDocumento['importe'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion' 	=> $_POST['RD_iptCondicionRemitente'],
				'dcu_serie'				=> $_POST['RD_iptSerieDocumento'],
				'dcu_numero' 			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_serie_numero' 		=> $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero' 		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre' 		=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion' 	=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado' 		=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion'		=> $_POST['RD_iptCondicionRemitente'],
				'dcu_tim_id' 			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe' 			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto' 		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

			if ($rsDocumento['fecha_vencimiento'] == '') {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			} else {
				$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
			}

			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id' 			=> $rsDocumento['clasificacion'],
				'dcu_tdo_id' 			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id' 			=> $rsDocumento['cliente']['id'],
				'dcu_rte_numero' 		=> $rsDocumento['emisor']['ruc'],
				'dcu_rte_nombre' 		=> $rsDocumento['emisor']['razon_social'],
				'dcu_rte_direccion' 	=> $rsDocumento['emisor_direccion'],
				'dcu_rte_estado' 		=> $rsDocumento['emisor']['estado'],
				'dcu_rte_condicion' 	=> $rsDocumento['emisor']['condicion'],
				'dcu_serie' 			=> $rsDocumento['serie'],
				'dcu_numero' 			=> $rsDocumento['numero'],
				'dcu_serie_numero' 		=> $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
				'dcu_referencia' 		=> $rsDocumento['concepto'],
				'dcu_fecha_emision' 	=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id' 			=> $rsDocumento['tipo_moneda'],
				'dcu_importe' 			=> $rsDocumento['sub_total'],
				'dcu_importe_neto' 		=> $rsDocumento['sub_total'],
				'dcu_importe_aplicable'	=> $rsDocumento['sub_total']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $rsDocumento['sub_total'],
				'op_importe_total'	=> $rsDocumento['sub_total'],
			];

			$montoDocumento = $rsDocumento['sub_total'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'		=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'		=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'		=> $_POST['RD_iptEmpresa'],
				'dcu_tim_id'		=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'		=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'     => $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'        => $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'				=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'				=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'				=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero'			=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre'			=> $_POST['RD_iptNombreRemitente'],
				'dcu_rte_direccion'			=> $_POST['RD_iptDireccionRemitente'],
				'dcu_rte_estado'			=> $_POST['RD_iptEstadoRemitente'],
				'dcu_rte_condicion'         => $_POST['RD_iptCondicionRemitente'],
				'dcu_numero_suministro'		=> $_POST['RD_iptNumeroSuministroDocumento'],
				'dcu_numero_recibo'			=> $_POST['RD_iptNumeroReciboDocumento'],
				'dcu_periodo_facturacion'	=> $_POST['RD_ipPeriodoFacturacionDocumento'],
				'dcu_referencia'            => $_POST['RD_iptReferencia'],
				'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'          => $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'		=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id'				=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'				=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'			=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'		=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'		=> $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];

			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'			=> $_POST['RD_iptEmpresa'],
				'dcu_rte_numero'		=> $_POST['RD_iptNumeroIdentidadRemitente'],
				'dcu_rte_nombre'		=> $_POST['RD_iptNombreRemitente'],
				'dcu_numero'			=> $_POST['RD_iptNumeroDocumento'],
				'dcu_referencia'		=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision'		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id'			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			if ($_POST['RD_iptIdFondoDetalle'] == '') {
				$dataOrden = [
					'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
					'op_importe'		=> $_POST['RD_iptImporte'],
					'op_importe_total'	=> $_POST['RD_iptImporte'],
				];
			}

			$montoDocumento = $_POST['RD_iptImporte'];
		} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
			$fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
			$fechaVencimientoOrden = new DateTime();

			$dataDocumento = [
				'dcu_cdo_id'			=> $_POST['RD_iptClaseDocumento'],
				'dcu_tdo_id'			=> $_POST['RD_iptTipoDocumento'],
				'dcu_emp_id'			=> $_POST['RD_iptEmpresa'],
				'dcu_dtm_id'			=> $_POST['RD_iptTipoMotivo'],
				'dcu_referencia'		=> $_POST['RD_iptReferencia'],
				'dcu_fecha_emision'		=> $fechaEmision->format('Y-m-d'),
				'dcu_hora_emision'		=> $fechaEmision->format('H:i:s'),
				'dcu_fecha_vencimiento'	=> $fechaVencimiento->format('Y-m-d'),
				'dcu_tim_id'			=> $_POST['RD_iptTipoMoneda'],
				'dcu_importe'			=> $_POST['RD_iptImporte'],
				'dcu_importe_neto'		=> $_POST['RD_iptImporte'],
				'dcu_importe_aplicable'	=> $_POST['RD_iptImporte']
			];

			$dataOrden = [
				'op_fecha_venc'		=> $fechaVencimientoOrden->format('Y-m-d'),
				'op_importe'		=> $_POST['RD_iptImporte'],
				'op_importe_total'	=> $_POST['RD_iptImporte'],
			];
			$montoDocumento = $_POST['RD_iptImporte'];
		}

		$datosFondoDetalle['fod_monto_estimado'] = $montoDocumento;
		$datosFondoDetalle['fod_monto_real'] = $montoDocumento;

		$idFondoDetalle = (new R())->insert(TBL_FONDO_DETALLE, $datosFondoDetalle);

		if ($idFondoDetalle !== FALSE) {
			global $scs;
			$scs->registrarSuceso(PROC_FONDO_DETALLE, $idFondoDetalle, HITO_FONDO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalle);
		}

		$rsFondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $_POST['RD_iptIdFondo']);
		(new R())->update(TBL_FONDO_DETALLE, ['fod_estado' => $rsFondo['fon_estado']], 'fod_id', $idFondoDetalle);

		$tblPeriodo = new Main_Ds_Periodo();
		$fechaHoy = new DateTime();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();
		$fechaRecepcion = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaRecepcion']);

		$dataDocumento['dcu_prd_id'] = $rsPeriodo['prd_id'];
		$dataDocumento['dcu_fecha_recepcion'] = $fechaRecepcion->format('Y-m-d');
		$dataDocumento['dcu_hora_recepcion'] = $fechaRecepcion->format('H:i:s');
		$dataDocumento['dcu_observacion'] = $_POST['RD_iptObservacion'];
		$dataDocumento['dcu_contiene'] = $_POST['RD_iptContiene'];
		$dataDocumento['dcu_fecha_registro'] = $fechaHoy->format('Y-m-d');
		$dataDocumento['dcu_hora_registro'] = $fechaHoy->format('H:i:s');
		$dataDocumento['dcu_usu_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_id'];
		$dataDocumento['dcu_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
		$dataDocumento['dcu_usu_id_propietario'] = $_SESSION[FE_USER_SESSION]['usu_id'];
		$dataDocumento['dcu_prs_id_propietario'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];


		$dataDocumento['dcu_fod_id'] = $idFondoDetalle;
		$dataDocumento['dcu_fondo_nuevo'] = 1;
		$dataDocumento['dcu_emp_id'] = $_POST['RD_iptEmpresa'];
		$dataDocumento['dcu_loc_id'] = $_POST['RD_iptLocalidad'];
		$dataDocumento['dcu_ema_id'] = $_POST['RD_iptEmpresaArea'];
		$dataDocumento['dcu_tim_id'] = $_POST['RD_iptTipoMoneda'];
		$dataDocumento['dcu_pdi_id'] = $_POST['RD_iptPeriodoSemana'];
		$dataDocumento['dcu_dtp_id'] = $_POST['RD_iptTipoPago'];
		$dataDocumento['dcu_dfp_id'] = $_POST['RD_iptFormaPago'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$idDocumento = $tblDcnDocumento->insert($dataDocumento);

		if ($idDocumento !== FALSE) {
			if (
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL ||
				$_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD
			) {
				$tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
				$dataOrden['op_dcu_id'] = $idDocumento;
				$dataOrden['op_pdi_id'] = $_POST['RD_iptPeriodoSemana'];
				$dataOrden['op_usu_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_id'];
				$dataOrden['op_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];

				//$tblOrden->insert($dataOrden);

				//(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_version' => '2'], 'dcu_id', $idDocumento);
			}

			// SI EL EMISOR DEL DOCUMENTO TIENE CUENTAS BANCARIAS POR DEFECTO
			$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
			$rsRemitenteCuentaPredeterminada = $tblDcnRemitenteCuenta->getRow(['drc_ws_ruc' => $rsDcnDocumento['dcu_rte_numero'], 'drc_tim_id' => $rsDcnDocumento['dcu_tim_id'], 'drc_por_defecto' => 1, 'drc_eliminado' => 0]);
			if ($rsRemitenteCuentaPredeterminada !== FALSE) {
				$datosDcnDocumentoDcnRemitenteCuenta = [
					'dre_dcu_id'	=> $idDocumento,
					'dre_drc_id'	=> $rsRemitenteCuentaPredeterminada['drc_id'],
					'dre_tipo'		=> 1
				];
				(new R())->insert('ws_dcn_documento_ws_dcn_remitente_cuenta', $datosDcnDocumentoDcnRemitenteCuenta);
			}

			$tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
			if ($_SESSION['_prepareDocumento']['archivos'] != '') {
				foreach ($_SESSION['_prepareDocumento']['archivos'] as $archivo) {
					$fechaRegistroArchivo = new DateTime();
					$dataArchivo = [
						'dca_dcu_id' 			=> $idDocumento,
						'dca_tia_id'			=> $archivo['tipo_archivo_id'],
						'dca_codigo'			=> $archivo['valor'],
						'dca_observacion'		=> $archivo['comentario'],
						'dca_nombre' 			=> $archivo['archivo_nombre'],
						'dca_extension'			=> $archivo['archivo_extension'],
						//'dca_ruta_archivo'	=> ,
						'dca_estado'			=> 1,
						"dca_cambio_xml"		=> 0,
						"dca_fecha_registro"	=> $fechaRegistroArchivo->format("Y-m-d H:i:s"),
					];

					$idDocumentoArchivo = $tblDcnDocumentoArchivo->insert($dataArchivo);
					if ($idDocumentoArchivo !== FALSE) {
						@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
					}
				}
			}

			//Datos adicionales
			if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$dataDocumentoSunat = [
						'dcs_emp_id'                    => $rsDocumento['cliente']['id'],
						'dcs_dcu_id'                    => $idDocumento,
						'dcs_fecha_registro'            => $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'             => $fechaHoy->format('H:i:s'),
						'dcs_usu_id'                    => $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'        => $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'                   => constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'             => file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];

					// Si contiene CDR
					if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
						$dataDocumentoSunat['dcs_nombre_archivo_cdr'] = $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
						$dataDocumentoSunat['dcs_dir_cdr'] = constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
						$dataDocumentoSunat['dcs_contenido_cdr'] = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
						$dataDocumentoSunat['dcs_contenido_cdr_code'] = $_SESSION['_prepareDocumento']['contenido_cdr']['code'];
						$dataDocumentoSunat['dcs_contenido_cdr_description'] = $_SESSION['_prepareDocumento']['contenido_cdr']['description'];
					}

					$idDocumentoSunat = (new R())->insert(TBL_DCN_DOCUMENTO_SUNAT, $dataDocumentoSunat);
					if ($idDocumentoSunat !== FALSE) {
						if ($_POST['RD_iptNombreDocumento'] != '') {
							if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
								@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_POST['RD_iptNombreDocumento']);

								// Si contiene CDR
								if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
									@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
								}
							}
						}
					}
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
				if ($_POST['RD_iptNombreDocumento'] != '') {
					$dataDocumentoSunat = [
						'dcs_emp_id'					=> $rsDocumento['cliente']['id'],
						'dcs_dcu_id'					=> $idDocumento,
						'dcs_fecha_registro'			=> $fechaHoy->format('Y-m-d'),
						'dcs_hora_registro'				=> $fechaHoy->format('H:i:s'),
						'dcs_usu_id'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'dcs_nombre_archivo_xml'		=> $_POST['RD_iptNombreDocumento'],
						'dcs_dir_xml'					=> constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
						'dcs_contenido_xml'				=> file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
						'dcs_consulta_xml_code'			=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
						'dcs_consulta_xml_description'	=> $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
					];

					$idDocumentoSunat = (new R())->insert(TBL_DCN_DOCUMENTO_SUNAT, $dataDocumentoSunat);

					if ($idDocumentoSunat !== FALSE) {
						if ($_POST['RD_iptNombreDocumento'] != '') {
							if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
								@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $idDocumento . '_' . $_POST['RD_iptNombreDocumento']);
							}
						}
					}
				}

				// PARA RETENCIONES
				if (!isset($_POST['RD_iptExoneracionRetencion'])) {
					$tlbRegistry = new Fw_Ds_Registry();
					$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION_RECIBO_HONORARIO');

					if ($tasaRetencion === FALSE) {
						$tasaRetencion = 8;
					}

					if ($rsDocumento['sub_total'] > 1500.00 || $rsDocumento['sub_total_convertido_soles'] > 1500.00) {
						$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
						$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_dcu_id' => $idDocumento]);

						$ordenRegimen = [
							'op_importe'			=> $rsDocumento['total'],
							'op_importe_retenido'	=> $rsDocumento['retencion_monto'],
							'op_tipo_regimen'		=> 3,
							'op_importe_total'		=> $rsDocumento['total']
						];

						(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $ordenRegimen, ['op_id' => $rsDcnDocumentoOrdenPago['op_id']]);
						(new R())->update(TBL_FONDO_DETALLE, ['fod_monto_estimado' => $rsDocumento['total'], 'fod_monto_real' => $rsDocumento['total']], 'fod_id', $idFondoDetalle);

						$tblDcnDocumento->update(['dcu_importe_neto' => $rsDocumento['total'], 'dcu_importe_aplicable' => $rsDocumento['total'], 'dcu_tipo_regimen' => 3], ['conditions' => 'dcu_id  = ? ', 'bind' => [$idDocumento]]);
					}
				}
			} elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
				$listaDocumentoDetalle = $_SESSION['_prepareDocumento']['listaDocumentoDetalle'];

				foreach ($listaDocumentoDetalle as $item) {
					$datosDcnDocumentoDetalle = [
						'ddd_dcu_id'							=> $idDocumento,
						'ddd_emp_id'							=> $_POST['RD_iptEmpresa'],
						'ddd_loc_id'							=> $_POST['RD_iptLocalidad'],
						'ddd_ema_id'							=> $_POST['RD_iptEmpresaArea'],
						'ddd_movilidad_fecha_gasto'				=> $item['fecha_gasto'],
						'ddd_movilidad_motivo_desplazamiento'	=> $item['motivo_desplazamiento'],
						'ddd_movilidad_destino'                 => $item['destino_desplazamiento'],
						'ddd_movilidad_importe_gastado'			=> $item['importe_gastado_viaje'],
						'ddd_fecha_registro'					=> $fechaHoy->format('Y-m-d'),
						'ddd_hora_registro'						=> $fechaHoy->format('H:i:s'),
						'ddd_usu_id_creador'					=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ddd_prs_id_creador'					=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
						'ddd_estado'							=> 0
					];

					(new R())->insert(TBL_DCN_DOCUMENTO_DETALLE, $datosDcnDocumentoDetalle);
				}
			}

			unset($_SESSION['_prepareDocumento']);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}

	// DOCUMENTO DETALLE
	public function listaDocumentoDetalle()
	{
		function ordenar($a, $b)
		{
			return strtotime($a['fecha_gasto']) - strtotime($b['fecha_gasto']);
		}

		$listaDocumentoDetalle = $_SESSION['_prepareDocumento']['listaDocumentoDetalle'];

		usort($listaDocumentoDetalle, 'ordenar');

		$contadorRegistros = 0;

		foreach ($listaDocumentoDetalle as $key => $item) {
			$tool = '<a id="tool' . $contadorRegistros . '" class="mdl-button mdl-js-button mdl-button--icon">
           				<i class="material-icons">more_vert</i>
         			</a>
         			<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $contadorRegistros . '">';

			//$tool.= '<li class="mdl-menu__item"><a class="RD_linkEditarItem" data-iditem="'.$key.'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
			$tool .= '<li class="mdl-menu__item"><a class="RD_linkQuitarItem" data-iditem="' . $key . '" href="/documentos/wsg/procesos-registro-documento/quitar-item-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

			$tool .= '</ul>';

			$listaDocumentoDetalle[$key]['id'] = $contadorRegistros;
			$listaDocumentoDetalle[$key]['tool'] = $tool;

			$contadorRegistros++;
		}

		$response = array('data' => $listaDocumentoDetalle);

		echo $_GET['callback'] . '(' . json_encode($response) . ')';
	}

	public function agregarItemDocumento()
	{
		if ($_POST['RD_iptMovilidadFechaGasto'] == '') {
			$error['RD_iptMovilidadFechaGasto'] = 'Ingrese fecha de gasto';
		}

		if ($_POST['RD_iptMovilidadDestino'] == '') {
			$error['RD_iptMovilidadDestino'] = 'Ingrese el destino';
		}

		if ($_POST['RD_iptMovilidadMotivo'] == '') {
			$error['RD_iptMovilidadMotivo'] = 'Ingrese el motivo';
		}

		if ($_POST['RD_iptMovilidadImporte'] == '') {
			$error['RD_iptMovilidadImporte'] = 'Ingrese el importe que se gastara';
		} else {
			if (!is_numeric($_POST['RD_iptMovilidadImporte']) || (float)$_POST['RD_iptMovilidadImporte'] < 0) {
				$error['RD_iptMovilidadImporte'] = 'Ingrese un valor decimal o numérico';
			}
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$movilidadFechaGasto = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptMovilidadFechaGasto']);

		$listaDocumentoDetalle = $_SESSION['_prepareDocumento']['listaDocumentoDetalle'];

		$cantidadLimitePorDia = 37.2;

		if (count($listaDocumentoDetalle) > 0) {
			foreach ($listaDocumentoDetalle as $item) {
				if ($item['fecha_gasto'] == $movilidadFechaGasto->format('Y-m-d')) { // Si existe un registro con la misma fecha de gasto escogida
					$totalGastadoDia += $item['importe_gastado_viaje'];
				}
			}

			if (($totalGastadoDia + $_POST['RD_iptMovilidadImporte']) > $cantidadLimitePorDia) {
				$error['RD_iptMovilidadImporteTope'] = 'El importe total por dia no puede pasar los 37.2 soles';
			}

			if (count($error) > 0) {
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$listaDocumentoDetalle[] =	[
				'fecha_gasto' 				=> $movilidadFechaGasto->format('Y-m-d'),
				'fecha_gasto_dia' 			=> $movilidadFechaGasto->format('d'),
				'fecha_gasto_mes' 			=> $movilidadFechaGasto->format('m'),
				'fecha_gasto_año' 			=> $movilidadFechaGasto->format('Y'),
				'motivo_desplazamiento'		=> $_POST['RD_iptMovilidadMotivo'],
				'destino_desplazamiento'	=> $_POST['RD_iptMovilidadDestino'],
				'importe_gastado_viaje'		=> $_POST['RD_iptMovilidadImporte'],
				'importe_gastado_dia'		=> $totalGastadoDia + $_POST['RD_iptMovilidadImporte']
			];
		} else {
			if ($_POST['RD_iptMovilidadImporte'] > $cantidadLimitePorDia) {
				$error['RD_iptMovilidadImporteTope'] = 'El importe total por dia no puede pasar los 37.2 soles';
			}

			if (count($error) > 0) {
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$listaDocumentoDetalle[] =	[
				'fecha_gasto' 				=> $movilidadFechaGasto->format('Y-m-d'),
				'fecha_gasto_dia' 			=> $movilidadFechaGasto->format('d'),
				'fecha_gasto_mes' 			=> $movilidadFechaGasto->format('m'),
				'fecha_gasto_año' 			=> $movilidadFechaGasto->format('Y'),
				'motivo_desplazamiento'		=> $_POST['RD_iptMovilidadMotivo'],
				'destino_desplazamiento'	=> $_POST['RD_iptMovilidadDestino'],
				'importe_gastado_viaje'		=> $_POST['RD_iptMovilidadImporte'],
				'importe_gastado_dia'		=> $_POST['RD_iptMovilidadImporte']
			];
		}

		$_SESSION['_prepareDocumento']['listaDocumentoDetalle'] = $listaDocumentoDetalle;

		foreach ($_SESSION['_prepareDocumento']['listaDocumentoDetalle'] as $item) {
			$totalImporteGastado += $item['importe_gastado_viaje'];
		}

		$response = ['status' => 2, 'total_importe_gastado' => $totalImporteGastado];
		echo json_encode($response);
		exit();
	}

	public function quitarItemDocumento()
	{
		$idItem = $_POST['idItem'];

		$listaDocumentoDetalle = $_SESSION['_prepareDocumento']['listaDocumentoDetalle'];

		$listaDocumentoDetalleNew = [];

		foreach ($listaDocumentoDetalle as $key => $value) {
			if ($key != $idItem) {
				$listaDocumentoDetalleNew[] = $value;
			}
		}

		$_SESSION['_prepareDocumento']['listaDocumentoDetalle'] = $listaDocumentoDetalleNew;

		foreach ($_SESSION['_prepareDocumento']['listaDocumentoDetalle'] as $item) {
			$totalImporteGastado += $item['importe_gastado_viaje'];
		}

		$response = ['status' => 2, 'total_importe_gastado' => $totalImporteGastado];

		echo json_encode($response);

		exit();
	}

	public function quitarItemsDocumento()
	{
		unset($_SESSION['_prepareDocumento']['listaDocumentoDetalle']);
	}
	/*
	public function contenidoEditarItemRegistroDocumento()
	{
		Documentos_Fe_Wgt_ContenidoEditarItemRegistroDocumento::render();
	}

	public function editarItemRegistroDocumento()
	{
		header('Content-Type: application/json');

		if($_POST['RD_iptIdItemEdit'] == '')
		{
			$error['RD_iptIdItemEdit'] = 'Item no definido';
		}

		if($_POST['RD_iptMovilidadDestinoEdit'] == '')
		{
			$error['RD_iptMovilidadDestinoEdit'] = 'Ingrese el destino';
		}

		if($_POST['RD_iptMovilidadMotivoEdit'] == '')
		{
			$error['RD_iptMovilidadMotivoEdit'] = 'Ingrese el motivo de desplazamiento';
		}

		if($_POST['RD_iptMovilidadImporteEdit'] == '')
		{
			$error['RD_iptMovilidadImporteEdit'] = 'Ingrese el importe que se gastara';
		}
		else
		{
			if(!is_numeric($_POST['RD_iptMovilidadImporteEdit']) || (float)$_POST['RD_iptMovilidadImporteEdit'] < 0)
			{
				$error['RD_iptMovilidadImporteEdit'] = 'Ingrese un valor decimal o numérico';
			}
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$itemEdit = [	'destino' 							=> $_POST['RD_iptMovilidadDestinoEdit'],
									'motivo_desplazamiento'	=> $_POST['RD_iptMovilidadMotivoEdit'],
									'importe_gastado'				=> $_POST['RD_iptMovilidadImporteEdit']
								];

		$_SESSION['_prepareDocumento']['listaDocumentoDetalle'][$_POST['RD_iptIdItemEdit']] = $itemEdit;

		foreach($_SESSION['_prepareDocumento']['listaDocumentoDetalle'] as $item)
		{
			$totalImporteGastado += $item['importe_gastado'];
		}

		$response = ['status' => 2, 'total_importe_gastado' => $totalImporteGastado];

		echo json_encode($response);

		exit();
	}
	*/
	
	public function buscarTrabajadorMovilidad(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		$tblPersona = new Personas_Ds_Persona();
		
		$rsPersona = $tblPersona->getRow(['prs_doi_numero' => $_POST['RD_iptMovilidadDniTrabajador']]);
		
		if(!$rsPersona){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro el dni.']);
			exit();
		}
		
		$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
		
		$rsPersonaEmpresa = $tblPersonaEmpresa->getRow(['phe_prs_id' => $rsPersona['prs_id'], 'phe_principal' => 1 ]);
		
		if(!$rsPersonaEmpresa){
			
			echo json_encode(['status' => 1, 'error' => 'No esta asignado a una empresa.']);
			exit();
		}
		
		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		$tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
		$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
		
		$rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsPersonaEmpresa['phe_ema_id']]);
		$rsEmpresaCargo = $tblEmpresaCargo->getRow(['emc_id' => $rsPersonaEmpresa['phe_emc_id']]);
		$rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(['etr_id' => $rsPersonaEmpresa['phe_etr_id']]);
		
		$response = ['status' => 2, 'persona' => $rsPersona, 'area' => $rsEmpresaArea, 'cargo' => $rsEmpresaCargo, 'tipo' => $rsEmpresaTipoTrabajador];
		
		echo json_encode($response);
		
	}
}
