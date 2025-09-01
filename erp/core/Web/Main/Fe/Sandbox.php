<?php

use Greenter;
use Greenter\Model\Client\Client;
use Greenter\Model\Despatch\Despatch;
use Greenter\Model\Despatch\DespatchDetail;
use Greenter\Model\Despatch\Direction;
use Greenter\Model\Despatch\Shipment;
use Greenter\Model\Despatch\Transportist;
use Greenter\Model\Sale\Document;
use Greenter\Xml\Builder\DespatchBuilder;
use Greenter\Ws\Services\SunatEndpoints;
use Greenter\XMLSecLibs\Sunat\SignedXml;
use Greenter\Report\HtmlReport;
use Greenter\Report\PdfReport;
use Greenter\Ws\Services\BillSender;
use Greenter\See;
use Greenter\Ws\Services\SoapClient;
use Greenter\Model\Company\Address;
use Greenter\Ws\Services\ConsultCdrService;

class Main_Fe_Sandbox
{
	public function render()
  {
		/*
    $x = get_client_ip_server();
    echo json_encode($x);
    echo 'hola';
		*/

		$ruc = '20600866932';
		$tipoDoc='01';
		$serie='F002';
		$correlativo='00000219';

		$ws = new SoapClient('https://ose.efact.pe/ol-ti-itcpe/billService?wsdl');
    $ws->setCredentials($ruc, 'Hv1MIpC21N');

    $service = new ConsultCdrService();
    $service->setClient($ws);


    $result = $service->getStatusCdr($ruc, $tipoDoc, $serie, $correlativo);

    print_r($result);


  }
}
