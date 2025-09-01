#! /bin/php -c /etc/php.ini 

<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

use Cpe\Comprobantes\ComunicacionDeBaja;
use Cpe\Components\Emisor;

use Cpe\Components\Documento;

use Cpe\Services\Firmar;
use Cpe\Services\FeedSoapContent;
use Cpe\Services\FeedSoap;

use Greenter\Ws\Services\BillSender;

$sql = new Fw_Ds_Select();

$tblPeriodo = new Main_Ds_Periodo();
$tblEmpresa = new Empresas_Ds_Empresa();
$tblDocumento = new Facturacion_Ds_FctDocumento();
$tblComunicacionBaja = new Facturacion_Ds_FctComunicacionBajaSunat();

$fechaHoy = new DateTime('2019-03-06');

foreach(EMPRESAS_CPE as $idEmpresa)
{
	$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $idEmpresa]);

	$idComunicacion = FALSE;

	$sql->select()
			->from(['cba' => TBL_FCT_COMUNICACION_BAJA_SUNAT])
			->where('cnb_emp_id = :emp_id', ['emp_id' => $idEmpresa], TRUE)
			->where('cnb_estado = :estado', ['estado' => 0], TRUE)
			->where('cnb_fecha_emision = :fecha', ['fecha' => $fechaHoy->format('Y-m-d')], TRUE);

	$sql->prepare();
	//echo $sql->query();
	//var_dump($sql->debug());
	$rsComunicacionBaja = $sql->fetchRow();

	if($rsComunicacionBaja !== FALSE)
	{
		$idComunicacion = $rsComunicacionBaja['cnb_id'];

			$sql->select()
					->from(['dc' => TBL_FCT_DOCUMENTO], ['doc_id', 'doc_dos_serie', 'doc_codigo', 'doc_serie_codigo', 'doc_debaja_fecha', 'doc_debaja_motivo'])
					->joinLeft(['td' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = td.tdd_id', ['tdd_codigo'])
					->where('doc_emp_id = :emp_id', ['emp_id' => $idEmpresa], TRUE)
					->where('doc_debaja = :debaja', ['debaja' => 1], TRUE)
					->where('doc_debaja_estado = :estado', ['estado' => 0], TRUE)
					->where('doc_debaja_fecha = :fecha', ['fecha' => $fechaHoy->format('Y-m-d')], TRUE);

			$sql->prepare();

			$rsDocumentos = $sql->fetchAll();
	}
	else
	{
		$correlativo = $tblComunicacionBaja->getCorrelativo($idEmpresa, $fechaHoy->format('Y-m-d'));

		if($correlativo !== FALSE)
		{
			$sql->select()
					->from(['dc' => TBL_FCT_DOCUMENTO], ['doc_id', 'doc_dos_serie', 'doc_codigo', 'doc_serie_codigo', 'doc_debaja_fecha', 'doc_debaja_motivo'])
					->joinLeft(['td' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = td.tdd_id', ['tdd_codigo'])
					->where('doc_emp_id = :emp_id', ['emp_id' => $idEmpresa], TRUE)
					->where('doc_debaja = :debaja', ['debaja' => 1], TRUE)
					->where('doc_debaja_estado = :estado', ['estado' => 0], TRUE)
					->where('doc_debaja_fecha = :fecha', ['fecha' => $fechaHoy->format('Y-m-d')], TRUE);

			$sql->prepare();

			$rsDocumentos = $sql->fetchAll();

			if(count($rsDocumentos) > 0)
			{
				foreach ($rsDocumentos as $itemDocumento)
				{
					$ids[] = $itemDocumento['doc_id'];
				}

				$rsPeriodo = $tblPeriodo->getPeriodoActual();

				$tblPeriodo = new Main_Ds_Periodo();

				$serie = 'RA';
				$codigo = str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

				$datos = ['cnb_periodo' => $rsPeriodo['prd_periodo'],
									'cnb_correlativo' => $correlativo + 1,
									'cnb_serie_codigo' => $serie .'-' . $fechaHoy->format('Ymd') .'-' . $codigo,
									'cnb_nombre_archivo' => $rsEmpresa['emp_ruc'] . '-' . $serie .'-' . $fechaHoy->format('Ymd') .'-' . $codigo,
									'cnb_emp_id' => $idEmpresa,
									'cnb_fecha_registro' => $fechaHoy->format('Y-m-d'),
									'cnb_hora_registro' => $fechaHoy->format('H:i:s'),
									'cnb_fecha_emision' => $fechaHoy->format('Y-m-d'),
									'cnb_hora_emision' => $fechaHoy->format('H:i:s'),
									'cnb_json_doc_id' => json_encode($ids)
									];

				$idComunicacion = $tblComunicacionBaja->insert($datos);
				
			}
		}
	}

	if($idComunicacion !== FALSE)
	{
		$rsComunicacionBaja = $tblComunicacionBaja->getRow(['cnb_id' => $idComunicacion]);

		$comunicacionDeBaja = new ComunicacionDeBaja();

		$comunicacionDeBaja->setSerieCorrelativo($rsComunicacionBaja['cnb_serie_codigo'])
											 ->setFechaEmision($rsComunicacionBaja['cnb_fecha_emision'])
											 ->setFechaGeneracion($rsComunicacionBaja['cnb_fecha_registro'])
											 ->setEmisor((new Emisor())->setCodigoDocumentoIdentidad('6')
																								 ->setNumeroDocumentoIdentidad($rsEmpresa['emp_ruc'])
																					       ->setNombreComercial($rsEmpresa['emp_razon_social'])
																					       ->setRazonSocial($rsEmpresa['emp_razon_social']));
				
		$nroItem = 1;

		foreach ($rsDocumentos as $itemDocumento)
		{
			$comunicacionDeBaja->setDocumento((new Documento())->setNumeroItem($nroItem)
																												 ->setTipoDocumento($itemDocumento['tdd_codigo'])
																												 ->setSerie($itemDocumento['doc_dos_serie'])
																												 ->setCodigo($itemDocumento['doc_codigo'])
																												 ->setMotivo($itemDocumento['doc_debaja_motivo']));
			$nroItem++;
		}
			
		$strXML = $comunicacionDeBaja->getDocumentoXml();
		//echo $strXML;
		//exit();

		if($strXML !== FALSE)
		{
			$datos = ['signature' 		=> $rsEmpresa['emp_ruc'],
								'url_cert_key' 		=> constant('CERT_PRIVATE_PFX_EMP_'.$idEmpresa),
		            'es_pfx'          => true,
		            'pass_pfx'        => constant('CERT_PRIVATE_PSS_EMP_'.$idEmpresa),
		            'dir_name'        => constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa),
		            'file_name'       => $rsComunicacionBaja['cnb_nombre_archivo'],
		            'str_xml'         => $strXML
		            ];
    
		  $firma = new Firmar($datos);
				    
		  $result = $firma->generar();
				    
			if($result['status'] == 2)
			{
			 	$status = 2;

			  $datosCertificacion = ['cnb_dir_xml' => $result['data']['dir_xml'],
			   											 'cnb_dir_zip' => $result['data']['dir_zip'],
			   											 'cnb_signature_value' => $result['data']['signatureValue'],
			   											 'cnb_digest_value' => $result['data']['digestValue'],
			   											 'cnb_xml_plain' => $strXML];

			  $tblComunicacionBaja->update($datosCertificacion, ['conditions' => 'cnb_id = ?', 'bind' => [$idComunicacion]]);

			  //enviar
			  $xmlService = new \Sabre\Xml\Service();
		    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
		                                 'http://service.sunat.gob.pe' => 'ser',
		                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

		    $feedSoapContent = (new FeedSoapContent())
		                            ->setMethod(SUNAT_METHOD_SUMMARY) 
		                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
		                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
		                            ->setFileName($rsComunicacionBaja['cnb_nombre_archivo'].'.zip')
		                            ->setContentFile(base64_encode(file_get_contents(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa).DS.$rsComunicacionBaja['cnb_nombre_archivo'].'.zip')));

		    $strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);
		    //var_dump($strXML); exit();

		    /*$soapCliente = new FeedSoap(SUNAT_URL_WEBSERVICES, ['trace' => 1, 'exceptions' => 0], $strXML);			    
		    $soapCliente->__soapCall(SUNAT_METHOD_SUMMARY, array());			    
		    $xmlResponse = $soapCliente->getLastReponse();*/

		    $client = new GuzzleHttp\Client([
																		    	'headers' => [
														    						'SOAPAction' => 'http://service.sunat.gob.pe/'.SUNAT_METHOD_SUMMARY,
														    						'Content-Type'     => 'text/xml'
														    					]
														    				]
				    													);
					    
				$stream = GuzzleHttp\Psr7\stream_for($strXML);

				$response = $client->request('POST', SUNAT_URL_WEBSERVICES_POST, ['body' => $stream]);
							
				$xmlResponse = (string)$response->getBody();
					    
				if($xmlResponse != '')
				{
				 	$datosEnvio['cnb_response'] = $xmlResponse;

				 	$domResponse = new DOMDocument();

					$domResponse->loadXML($xmlResponse);

					if(is_object($domResponse))
					{
						$datosEnvio['cnb_responce_ticket'] = $domResponse->textContent;
						$datosEnvio['cnb_estado'] = 1;
					}

				 	$tblComunicacionBaja->update($datosEnvio, ['conditions' => 'cnb_id = ?', 'bind' => [$idComunicacion]]);

		    	echo 'Se proceso correctamente la comunicación de baja' . "\n";
		    }
		    else
		    {
		    	echo 'No hubo una respuesta satisfactoria del envio del zip' . "\n";
		    }
		  }
		  else
		  {
		  	echo print_r($result['error'], true);
		   	//$data = $result['error'];
		  }
		}
		else
		{
			echo print_r($SntDocumento->getErrores(), true);
		}
	}
	else
	{
		echo 'No ha ocurrido nada' . "\n";
	}
}