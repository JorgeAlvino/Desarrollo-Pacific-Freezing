<?php

use Cpe\Comprobantes\Factura;
use Cpe\Comprobantes\ComunicacionDeBaja;
use Cpe\Components\Leyenda;
use Cpe\Components\Cliente;
use Cpe\Components\Emisor;
use Cpe\Components\SubTotalImpuesto;
use Cpe\Components\MontosTotales;
use Cpe\Components\Descuentos;
use Cpe\Components\Item;
use Cpe\Components\Detraccion;
use Cpe\Components\Anticipo;

use Cpe\Components\Documento;

use Cpe\Services\Firmar;
use Cpe\Services\FeedSoapContent;
use Cpe\Services\FeedSoap;

class Main_Fe_Svc_Test2
{
	public function doIt() //venta exportación
	{
		$serieNroDoc = 'F001-707';
		$nroRuc = '20305673669';

		$factura = new Factura();

		$factura->setTipoOperacion('0200')
						->setSerieCorrelativo($serieNroDoc)
						->setFechaEmision('2018-08-19')
						->setHoraEmision('17:30:20')
						->setLeyeneda((new Leyenda())->setCodigo('1000')
																				 ->setDescripcion('CUARENTA Y CINCO MIL OCHOCIENTOS VEINTE CON 00/100 DOLARES AMERICANOS'))
						->setTipoMoneda('USD')
						->setGuias('09','002-007036')
						->setNumeroOrdenCompra('1805M0378-1')
						->setEmisor((new Emisor())->setCodigoDocumentoIdentidad('6')
																			->setNumeroDocumentoIdentidad($nroRuc)
																			->setNombreComercial('PACIFIC FREEZING COMPANY S.A.C.')
																			->setRazonSocial('PACIFIC FREEZING COMPANY S.A.C.'))
						->setCliente((new Cliente())->setCodigoDocumentoIdentidad('0')
																				->setNumeroDocumentoIdentidad('-')
																				->setNombreComercial('J.P KLAUSEN SOUTH AMERICA')
																				->setRazonSocial('J.P KLAUSEN SOUTH AMERICA'))
						->setTotalImpuestos('0.00')
						->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo('9995')
																																->setNombreTributo('EXP')
																																->setCodigoInternacionalTributo('FRE')
																																->setTotalValor('45820.00')
																																->setImporteTributo('0.00'))
						->setMontosTotales((new MontosTotales())->setTotalValorVenta('45820.00')
																										->setTotalPrecioVenta('45820.00')
																										->setImporteTotal('45820.00'))
						->setNumeroItem(2)
						->setItem((new Item())->setNumeroItem(1)
															    ->setCodigoUnidadMedida('TNE')
																  ->setCantidad('13.22')
																	->setCodigoProducto('HIL001')
																	->setCodigoProductoSunat('73131600')
																	->setDescripcion('MERLUZA CONGELADA HGT')
																	->setValorUnitario('1502.344931')
																	->setPrecioVentaUnitario('1502.344931')
																	->setCodigoTipoPrecio('01')
																	->setValorVenta('19861.00')
																	->setMontoTotal('0.00')
																	->setTaxSubTotal((new SubTotalImpuesto())->setCodigoTributo('9995')
																																					 ->setNombreTributo('EXP')
																																					 ->setCodigoInternacionalTributo('FRE')
																																					 ->setTotalValor('19861.00')
																																					 ->setImporteTributo('0.00')
																																					 ->setTasaTributo('0.00')
																																 					 ->setCodigoAfectacionTributo('40')))
						->setItem((new Item())->setNumeroItem(2)
															    ->setCodigoUnidadMedida('TNE')
																  ->setCantidad('8.913')
																	->setCodigoProducto('HIL002')
																	->setCodigoProductoSunat('73131600')
																	->setDescripcion('MERLUZA FILETE SIN PIEL')
																	->setValorUnitario('2912.487377')
																	->setPrecioVentaUnitario('2912.487377')
																	->setCodigoTipoPrecio('01')
																	->setValorVenta('25959.00')
																	->setMontoTotal('0.00')
																	->setTaxSubTotal((new SubTotalImpuesto())->setCodigoTributo('9995')
																																					 ->setNombreTributo('EXP')
																																					 ->setCodigoInternacionalTributo('FRE')
																																					 ->setTotalValor('25959.00')
																																					 ->setImporteTributo('0.00')
																																					 ->setTasaTributo('0.00')
																																 					 ->setCodigoAfectacionTributo('40')));

		
		$strXML = $factura->getDocumentoXml();
		echo $strXML;
		exit();

		$certPrivate = DOC_ROOT.DS.'cert'.DS.'Certificado_Sunat_PFX_Pacific_Freezing_sac.pfx';

		$dirFactura = DATA_DIR.DS.'tmp'.DS.'facturas';

		$datos = ['signature' 		=> $nroRuc,
							'url_cert_key' 		=> $certPrivate,
              'es_pfx'          => true,
              'pass_pfx'        => 'zVi3LbHursU2Lbuy',
              'dir_name'        => $dirFactura,
              'file_name'       => $nroRuc.'-01-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $firma = new Firmar($datos);
    
    $result = $firma->generar();
    
    //var_dump($result);

    $xmlService = new \Sabre\Xml\Service();
		
		$xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
		                             'http://service.sunat.gob.pe' => 'ser',
		                             'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

		$feedSoapContent = (new FeedSoapContent())
				                            ->setMethod(SUNAT_METHOD_SENDBILL) 
				                            ->setUserName(constant('RUC_EMP_20').constant('SUNAT_USER_EMP_20'))
				                            ->setPassword(constant('SUNAT_PASS_EMP_20'))
				                            ->setFileName($nroRuc.'-01-'.$serieNroDoc.'.zip')
				                            ->setContentFile(base64_encode(file_get_contents('/home/www/erp/data/tmp/facturas/'.$nroRuc.'-01-'.$serieNroDoc.'.zip')));


		$strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);
		//var_dump($strXML);
		//exit();
		$soapCliente = new FeedSoap(SUNAT_URL_WEBSERVICES, ['trace' => 1, 'exceptions' => 0], $strXML);
		$soapCliente->__soapCall(SUNAT_METHOD_SENDBILL, array());			    
		$xmlResponse = $soapCliente->getLastReponse();

		/*$client = new GuzzleHttp\Client([
				    	'headers' => [
				    		'SOAPAction' => 'http://service.sunat.gob.pe/'.SUNAT_METHOD_SENDBILL,
				    		'Content-Type'     => 'text/xml'
				    			]
				    		]
				    	);
				    
		$stream = GuzzleHttp\Psr7\stream_for($strXML);

		$response = $client->request('POST', SUNAT_URL_WEBSERVICES_POST, ['body' => $stream]);
						
		$xmlResponse = (string)$response->getBody();*/

		var_dump($xmlResponse);

	}

	public function doItXXX()
	{
		Facturacion_Fe_Wgt_PdfDocumento::render('644');
	}

  public function doItX()
  {
    $dirRepost = DATA_DIR.DS.'tmp';

    $xmlService = new \Sabre\Xml\Service();
    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
                                 'http://service.sunat.gob.pe' => 'ser',
                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

    $feedSoapContent = (new Facturial\Invoice\FeedSoapContent())
                            ->setUserName('20305673669MODDATOS')
                            ->setPassword('moddatos')
                            ->setFileName('20305673669-01-FF11-1.ZIP')
                            ->setContentFile(base64_encode(file_get_contents($dirRepost.DS."20305673669-01-FF11-1.ZIP")));


    $strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);

    //echo $strXML; exit();

    $url ='https://e-beta.sunat.gob.pe/ol-ti-itemision-otroscpe-gem-beta/billService?wsdl';

    $soapCliente = new Facturial\Invoice\FeedSoap($url,['trace' => 1], $strXML);


    //echo $soapCliente->getLastReponse();

  }
}