#! /bin/php -c /etc/php.ini

<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

use Cpe\Services\Firmar;
use Cpe\Services\FeedSoapContent;
use Cpe\Services\FeedSoap;

$sql = new Fw_Ds_Select();

$tblComunicacionBaja = new Facturacion_Ds_FctComunicacionBajaSunat();
$tblDocumento = new Facturacion_Ds_FctDocumento();

$rsComunicacionBaja = $tblComunicacionBaja->getAll(['cnb_estado' => 1]);

if ($rsComunicacionBaja) {
    foreach ($rsComunicacionBaja as $itemBaja) {
        if ($itemBaja['cnb_responce_ticket'] != '') {
            //enviar
            $xmlService = new \Sabre\Xml\Service();
            $xmlService->namespaceMap = [
                'http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
                'http://service.sunat.gob.pe' => 'ser',
                'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'
            ];

            $feedSoapContent = (new FeedSoapContent())
                ->setMethod(SUNAT_METHOD_STATUS)
                ->setUserName(constant('RUC_EMP_' . $itemBaja['cnb_emp_id']) . constant('SUNAT_USER_EMP_' . $itemBaja['cnb_emp_id']))
                ->setPassword(constant('SUNAT_PASS_EMP_' . $itemBaja['cnb_emp_id']))
                ->setTicket($itemBaja['cnb_responce_ticket']);

            $strXML = $xmlService->write('soapenv:Envelope', $feedSoapContent);

            //echo $strXML; exit();

            /*
			$soapCliente = new FeedSoap(SUNAT_URL_WEBSERVICES, ['trace' => 1, 'exceptions' => 0], $strXML);			    
			$soapCliente->__soapCall(SUNAT_METHOD_STATUS, array());			    
			$xmlResponse = $soapCliente->getLastReponse();*/

            $client = new GuzzleHttp\Client([
                'headers' => [
                    'SOAPAction' => 'http://service.sunat.gob.pe/' . SUNAT_METHOD_STATUS,
                    'Content-Type'     => 'text/xml'
                ]
            ]);

            $stream = GuzzleHttp\Psr7\stream_for($strXML);

            $response = $client->request('POST', SUNAT_URL_WEBSERVICES_POST, ['body' => $stream]);

            $xmlResponse = (string)$response->getBody();

            if ($xmlResponse != '') {
                $xml = new SimpleXMLElement($xmlResponse);

                $xml->registerXPathNamespace('ns2', 'http://service.sunat.gob.pe');
                $domResponse = $xml->xpath('//ns2:getStatusResponse');

                $statusResponse = $domResponse[0]->status->statusCode;
                $contenidoResponse = $domResponse[0]->status->content;

                $datosComunicacionBaja = [];

                $datosComunicacionBaja['cnb_cdr_respuesta_codigo'] = $statusResponse;
                //if($contenidoResponse != '')
                if ($statusResponse == '0' || $statusResponse == '98' || $statusResponse == '99') {
                    if ($statusResponse == '0' || $statusResponse == '99') {
                        $datosComunicacionBaja['cnb_estado'] = 2;
                    }

                    $decode = base64_decode($contenidoResponse, true);

                    file_put_contents(constant('DIR_FACTURACION_EMP_RESP_' . $itemBaja['cnb_emp_id']) . DS . 'R-' . $itemBaja['cnb_nombre_archivo'] . '.zip', $decode);

                    if (file_exists(constant('DIR_FACTURACION_EMP_RESP_' . $itemBaja['cnb_emp_id']) . DS . 'R-' . $itemBaja['cnb_nombre_archivo'] . '.zip')) {
                        $zip = new ZipArchive;

                        if ($zip->open(constant('DIR_FACTURACION_EMP_RESP_' . $itemBaja['cnb_emp_id']) . DS . 'R-' . $itemBaja['cnb_nombre_archivo'] . '.zip') === TRUE) {
                            $zip->extractTo(constant('DIR_FACTURACION_EMP_RESP_' . $itemBaja['cnb_emp_id']) . DS);

                            $zip->close();

                            if (file_exists(constant('DIR_FACTURACION_EMP_RESP_' . $itemBaja['cnb_emp_id']) . DS . 'R-' . $itemBaja['cnb_nombre_archivo'] . '.xml')) {
                                $xmlCDR = file_get_contents(constant('DIR_FACTURACION_EMP_RESP_' . $itemBaja['cnb_emp_id']) . DS . 'R-' . $itemBaja['cnb_nombre_archivo'] . '.xml');

                                $datosComunicacionBaja['cnb_responce_cdr'] = $xmlCDR;

                                //$service = new Sabre\Xml\Service();
                                //$arrayCDR = $service->parse($xmlCDR);

                                $xmlNodeCDR = simplexml_load_string($xmlCDR);

                                //if($arrayCDR != '')
                                if ($xmlNodeCDR !== false) {

                                    $ublCDRRreader = new XmlPathReader($xmlNodeCDR);

                                    $CDRDocumentoReferencia = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-ref-id']);
                                    $CDRCodigoRespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-codigo']);
                                    $CDRDescripcionDespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-descripcion']);

                                    $datosComunicacionBaja['cnb_cdr_respuesta_descripcion'] = $CDRDescripcionDespuesta;

                                    $datosCDR = ['referencia' => $CDRDocumentoReferencia, 'codigo' => $CDRCodigoRespuesta, 'descripcion' => $CDRDescripcionDespuesta];

                                    $datosComunicacionBaja['cnb_cbr_respuesta_descripcion_json'] = json_encode($datosCDR);

                                    /*$datosComunicacionBaja['dsu_cdr_respuesta_codigo'] = $CDRCodigoRespuesta;
		    					$datosComunicacionBaja['dsu_cdr_respuesta_descripcion'] = $CDRDescripcionDespuesta;

		    					if($CDRCodigoRespuesta == 0)
		    					{
		    						$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						     		$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente
		    					}
		    			
		    					if($CDRCodigoRespuesta >= 2000 && $CDRCodigoRespuesta <= 3999)
		    					{
		    						$datosDocumento['doc_estado_sunat'] = 2; // enviado con errores
						     		$datosDocumentoSunat['dsu_estado'] = 2; // enviado con errores
		    					}
		    					elseif($CDRCodigoRespuesta >= 4000)
		    					{    											
		    						$datosDocumento['doc_estado_sunat'] = 3; // enviado con observaciones
						     		$datosDocumentoSunat['dsu_estado'] = 3; // enviado con observaciones
		    					}*/
                                } else {
                                    $data = 'Error al leer el CDR de respuesta' . "\n";
                                }

                                //$datosDocumentoSunat['dsu_nombre_archivo'] = $rsFctDocumento['doc_nombre_archivo']; // enviado con observaciones
                            } else {
                                $data = 'Archivo: ' . $itemBaja['cnb_nombre_archivo'] . '.xml no existe' . "\n";
                            }
                        } else {
                            $data = 'No se a podido descomprimir el zip' . "\n";
                        }
                    } else {
                        $data = 'Archivo: ' . $itemBaja['cnb_nombre_archivo'] . '.zip no existe' . "\n";
                    }
                } else {
                    $data = 'No se a podido procesar la respuesta del envio Nro:' . $itemBaja['cnb_id'] . "\n";

                    if ($ticket != '') {
                        $data .= ' status: ' . $statusResponse . "\n";
                    } else {
                        $data .= ' statusMessage: ' . $contenidoResponse . "\n";
                    }

                    echo $data;
                }

                $tblComunicacionBaja->update($datosComunicacionBaja, ['conditions' => 'cnb_id = ?', 'bind' => [$itemBaja['cnb_id']]]);
            }
        }
    }
}
