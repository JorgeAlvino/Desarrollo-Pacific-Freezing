<?php

use Cpe\Services\Firmar;
use Cpe\Services\FeedSoapContent;
use Cpe\Services\FeedSoap;

use Greenter\Model\Sale\Document;
use Greenter\Model\Sale\Invoice;
use Greenter\Xml\Builder\InvoiceBuilder;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\Legend;
use Greenter\Ws\Services\SunatEndpoints;
use Greenter\XMLSecLibs\Sunat\SignedXml;
use Greenter\Report\HtmlReport;
use Greenter\Report\PdfReport;
use Greenter\Ws\Services\BillSender;
use Greenter\See;
use Greenter\Ws\Services\SoapClient;
use Greenter\Model\Company\Company;
use Greenter\Model\Client\Client;
use Greenter\Model\Company\Address;
use Greenter\Model\Sale\Prepayment;
use Greenter\Model\Sale\Detraction;
use Greenter\Ws\Services\ConsultCdrService;

class Facturacion_Fe_Wgt_ContenidoDatosEnvio
{
	public function render($idDocumento = '')
	{
		$volt= new Volt();

    $volt->test_the_if = TRUE;

		if($idDocumento != '')
		{
			$tblFctDocumentoSunat = new Facturacion_Ds_FctDocumentoSunat();
			$rsFctDocumentoSunat = $tblFctDocumentoSunat->getUltimo($idDocumento);

			if($rsFctDocumentoSunat !== FALSE )
			{
				if ($rsFctDocumentoSunat['dsu_nombre_archivo'] != '') 
				{
					if ($rsFctDocumentoSunat['dsu_response_cdr'] != '') 
					{
						$xmlNodeCDR = simplexml_load_string($rsFctDocumentoSunat['dsu_response_cdr']);

		    		if($xmlNodeCDR !== FALSE)
		    		{
		    			$ublCDRRreader = new XmlPathReader($xmlNodeCDR);
					
							$CDRDocumentoReferencia 	= $ublCDRRreader->getPathValue(EFACT_PATH_CDR['CDR']['respuesta-refid']);
							$CDRCodigoRespuesta 			= $ublCDRRreader->getPathValue(EFACT_PATH_CDR['CDR']['respuesta-codigo']);
							$CDRDescripcionDespuesta 	= $ublCDRRreader->getPathValue(EFACT_PATH_CDR['CDR']['respuesta-descripcion']);
														    
							$datosCDR = ['documento' 		=> $CDRDocumentoReferencia,
				    							 'codigo' 			=> $CDRCodigoRespuesta['value'],
				    			         'descripcion' 	=> $CDRDescripcionDespuesta];

				    	$volt->datosCDR = $datosCDR;
		    			$volt->nombreArchivo = 'R-'.$rsFctDocumentoSunat['dsu_nombre_archivo'];
		    			$volt->idEmpresa = $rsFctDocumentoSunat['dsu_emp_id'];

		    			return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio.tpl');
		    		}
					}
					else 
					{
						$datosCDR = [	'documento' 	=> $rsFctDocumentoSunat['dsu_nombre_archivo'] ,
			    								'codigo' 			=> $rsFctDocumentoSunat['dsu_cdr_respuesta_codigo'],
			    			        	'descripcion' => $rsFctDocumentoSunat['dsu_cdr_respuesta_descripcion']];

			   		$volt->datosCDR = $datosCDR;
	    			$volt->nombreArchivo = 'R-'.$rsFctDocumentoSunat['dsu_nombre_archivo'];
	    			$volt->idEmpresa = $rsFctDocumentoSunat['dsu_emp_id'];

	    			return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio.tpl');
					}
				}
			}
		}    
	}
}
/*
class Facturacion_Fe_Wgt_ContenidoDatosEnvio
{
	public function render($idDocumento = '')
	{
		$volt= new Volt();

    $volt->test_the_if = true;

		if($idDocumento != '')
		{
			$tblFctDocumentoSunat = new Facturacion_Ds_FctDocumentoSunat();
			$rsFctDocumentoSunat = $tblFctDocumentoSunat->getUltimo($idDocumento);

			if($rsFctDocumentoSunat !== FALSE && $rsFctDocumentoSunat['dsu_response_cdr'] != '')
			{
    		$xmlNodeCDR = simplexml_load_string($rsFctDocumentoSunat['dsu_response_cdr']);

    		if($xmlNodeCDR !== false)
    		{
    			$ublCDRRreader = new XmlPathReader($xmlNodeCDR);
			
					$CDRDocumentoReferencia = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-ref-id']);
					$CDRCodigoRespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-codigo']);
					$CDRDescripcionDespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-descripcion']);
												    
					$datosCDR = ['documento' => $CDRDocumentoReferencia,
		    							 'codigo' => $CDRCodigoRespuesta,
		    			         'descripcion' => $CDRDescripcionDespuesta];	
    		}

		    $volt->datosCDR = $datosCDR;
    		$volt->nombreArchivo = 'R-'.$rsFctDocumentoSunat['dsu_nombre_archivo'];
    		$volt->idEmpresa = $rsFctDocumentoSunat['dsu_emp_id'];
			}
		}

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio.tpl');
	}
}
*/
