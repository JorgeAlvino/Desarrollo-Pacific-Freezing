<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php'); 

use Greenter\Model\Sale\Document;
use Greenter\Model\Sale\Charge;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\Prepayment;
use Greenter\Model\Sale\SalePerception;
use Greenter\Model\Client\Client;
use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Summary\Summary;
use Greenter\Model\Summary\SummaryDetail;
use Greenter\Model\Summary\SummaryPerception;
use Greenter\Xml\Builder\SummaryBuilder;
use Greenter\XMLSecLibs\Sunat\SignedXml;
use Greenter\Ws\Services\SummarySender;
use Greenter\Ws\Services\SoapClient;
use Greenter\Ws\Services\ExtService;

$sql = new Fw_Ds_Select();
$tblPeriodo = new Main_Ds_Periodo();
$tblEmpresa = new Empresas_Ds_Empresa();
$tblDocumento = new Facturacion_Ds_FctDocumento();
$tblComunicacionBaja = new Facturacion_Ds_FctComunicacionBajaSunat();

$fechaHoy = '20190813';
  
// CONSULTO LAS BOLETAS QUE SE VAN A DAR DE BAJA
$sql->select()
		->from(['dc' => TBL_FCT_DOCUMENTO], ['doc_id', 'doc_dos_serie', 'doc_codigo', 'doc_fecha_emision', 'doc_dos_serie', 'doc_serie_codigo', 'doc_correlativo', 'doc_cli_tdc_id', 
																				'doc_cto_id', 'doc_cli_nro_documento', 'doc_cli_nombre', 'doc_total', 'doc_total_gravadas', 'doc_igv', 'doc_total_inafectas', 
																				'doc_total_exoneradas', 'doc_total_gratuitas', 'doc_otros_cargos', 'doc_debaja_fecha', 'doc_debaja_motivo'])
		->joinLeft(['td' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = td.tdd_id', ['tdd_codigo'])
		->where('doc_emp_id = :emp_id', ['emp_id' => 20], TRUE) // SOLO LA EMPRESA PACIFIC FREEZING
		->where('doc_tdd_id = :tdd_id', ['tdd_id' => 2], TRUE) // SOLO BOLETAS
		->where('doc_debaja = :debaja', ['debaja' => 1], TRUE)
		->where('doc_debaja_estado = :estado', ['estado' => 0], TRUE)
		->where('doc_debaja_fecha = :fecha', ['fecha' => $fechaHoy], TRUE);

$sql->prepare();

$rsBoletas = $sql->fetchAll();
			
foreach($rsBoletas as $row)
{
	$rsBoleta = (object)$row;

	$_SESSION['BoletasAnulacion'][ (new datetime($rsBoleta->doc_fecha_emision))->format('Y-m-d') ][] = [					
						'doc_id'								=>	$rsBoleta->doc_id,
 						'doc_dos_serie'					=>	$rsBoleta->doc_dos_serie,
 						'doc_codigo'						=>	$rsBoleta->doc_codigo,
 						'doc_cli_tdc_id'				=>	$rsBoleta->doc_cli_tdc_id,
 						'doc_cli_nro_documento'	=>	$rsBoleta->doc_cli_nro_documento,
 						'doc_cli_nombre'				=>	$rsBoleta->doc_cli_nombre,
 						'doc_total'							=>	$rsBoleta->doc_total,
 						'doc_total_gravadas'		=>	$rsBoleta->doc_total_gravadas,
						'doc_igv'								=>	$rsBoleta->doc_igv,
 						'doc_total_inafectas'		=>	$rsBoleta->doc_total_inafectas,
 						'doc_total_exoneradas'	=>	$rsBoleta->doc_total_exoneradas,
 						'doc_total_gratuitas'		=>	$rsBoleta->doc_total_gratuitas,
 						'doc_otros_cargos'			=>	$rsBoleta->doc_otros_cargos,
 						'doc_fecha_emision'			=>	$rsBoleta->doc_fecha_emision,
 						'doc_cto_id'						=>	$rsBoleta->doc_cto_id 
				  	];
}
    	
$anulacion = $_SESSION['BoletasAnulacion'];

unset($_SESSION['BoletasAnulacion']);

foreach($anulacion as $fecha => $rows)
{	
	$cont=0;

 	foreach($rows as $row)
	{
		$cpe = (object)$row;
		$detail = new SummaryDetail();		

    $detail->setTipoDoc('03') // 03 ES BOLETAS
          ->setSerieNro($cpe->doc_dos_serie.'-'.$cpe->doc_codigo)
          ->setEstado(3) // 1 -> AGREGAR / 2 -> MODIFICAR / 3 -> ANULAR 
          ->setClienteTipo($cpe->doc_cli_tdc_id)
          ->setClienteNro($cpe->doc_cli_nro_documento)
          ->setTotal($cpe->doc_total)
          ->setMtoOperGravadas($cpe->doc_total_gravadas)
          //->setMtoOperInafectas($cpe->doc_total_inafectas)
          //->setMtoOperExoneradas($cpe->doc_total_exoneradas)
          //->setMtoOperExportacion($cpe->doc_total_gravadas)
          //->setMtoOperGratuitas($cpe->doc_total_gratuitas)
          //->setMtoOtrosCargos($cpe->doc_otros_cargos)
          ->setMtoIGV($cpe->doc_igv);
		                
    if($cpe->doc_total_inafectas > 0)
    {
      $detail->setMtoOperInafectas($cpe->doc_total_inafectas);
    }

    if($cpe->doc_total_exoneradas > 0)
    {
      $detail->setMtoOperExoneradas($cpe->doc_total_exoneradas);
    }

    if($cpe->doc_otros_cargos > 0)
    {
      $detail->setMtoOtrosCargos($cpe->doc_otros_cargos);
    }

    $details[] = $detail;
  }
			
  $fechaResumen = new datetime($fecha);
	$summary = new Summary();
	$correlativo = '00011';
	$nombreEmpresa = 'PACIFIC FREEZING COMPANY S.A.C.';

	$address = (new Address())
                ->setUbigueo('150140')
                ->setDireccion('AV. JAVIER PRADO ESTE NRO. 4065')
                ->setDepartamento('LIMA')
                ->setProvincia('LIMA')
                ->setDistrito('SANTIAGO DE SURCO');

	$company = (new Company())
        					->setRuc('20305673669')
        					->setNombreComercial($nombreEmpresa)
        					->setRazonSocial($nombreEmpresa)
        					->setAddress($address);

  $summary->setFecGeneracion($fechaResumen)
	        ->setFecResumen($fechaResumen)
	        ->setCorrelativo($correlativo)
	        ->setCompany($company)
	        ->setDetails($details);

	// CONSTRUCCIÓN DEL XML
	$builder = new SummaryBuilder();
	$summaryXML = $builder->build($summary);

	// FIRMAR EL XML CON EL CERTIFICADO
	$signer = new SignedXml();

	$cert = file_get_contents(CERT_PRIVATE_PFX_EMP_20_X);

	$signer->setCertificate($cert);

	$xmlSigned = $signer->signXml($summaryXML);

	// ENVÍO A EFACT
	$sender = new SummarySender();
  $wsClient = new SoapClient('',['trace' => 1]);
    
  $wsClient->setService('https://ose.efact.pe/ol-ti-itcpe/billService');
  $wsClient->setCredentials(RUC_EMP_20, '9AR2tJgv27');
    
  $sender->setClient($wsClient);

  $result = $sender->send('20305673669-RC-20190724-00011',$xmlSigned);
          
  $xmlResponse = $wsClient->getLastResponse();
  //$xmlRequest = $wsClient->getLastRequest();

	//$hashSign = (new \Greenter\Report\XmlUtils())->getHashSign($xmlSigned);

	print_r($xmlResponse); exit();


}
		
sendJsonData(array('status'=>STATUS_OK));