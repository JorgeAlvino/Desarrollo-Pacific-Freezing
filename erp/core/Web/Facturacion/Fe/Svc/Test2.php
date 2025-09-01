<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

class Facturacion_Fe_Svc_Test2
{

	public function doIt()
	{
		$dirRepost = DATA_DIR.DS.'tmp'.DS.'facturas';

		$nroRuc = '20305673669';
		$codigoDoc = 'F001';
		$serieNroDoc = '698';

		//$xmlResponse = 'UEsDBBQAAgAIAGJkDk0AAAAAAgAAAAAAAAAGAAAAZHVtbXkvAwBQSwMEFAACAAgAYmQOTWZk6kzPAwAAmgsAAB0AAABSLTIwMzA1NjczNjY5LTAxLUYwMDEtNjk4LnhtbLVWXW/iOhB9318RhYeV9t7UTkj4iAIrKLda1A+1BVr20SRuyDaxs7YDdH/9dRISEppqYaUVIDnjM2fGZ2YcnK+7KFQ2mPGAkoGqX0BVwcSlXkD8gbqYX2k99evwk4OYPYrjMHCRkMBHzGNKOFakM+E2YgM1YcSmiAfcJijC3OYxdoOXPd5OVqHN3TWOkL3jXhOVZqh7NrwTZ9Jd0iii5L+dwCQ9hnyUlJgIfiB1V+4fkY4l3G0kRH9GOPJ9hn0kcBOpxwfqWojYBmC73V5s2xeU+cCAEALYBxLj8cBvFWhOUVzi80D8Qm6l9swxXQBMNjikMQbq0JHS2ovxTakUf2/KLRUtiVyJoTMLfIJEwvY1PylP2TepG/am5IUOPymKc4kIJVKfMPiVaXSLxZp6yij0KQvEOvqAVgc6TGk1vHM1VzdJ61miU0FT/VSQcZcZnkwKzSJXLaIMtxhHGl8jSzf2lI/4BTM5DlhZPE4HqpoapXnOEOEvlEU8N1RNvw1bk6gojqfxIvs89JmkpwgkCcFx5s4k8DEXZyomFWlVdSp5nlCY4OGP5fge/6Dz6eaa317/Q74tlsn0OYF+dzH5fsmnt6vXn0/Lb92baNu7Aujh1+sT781WS70bhav2rH29jF+fzbtdbMLxhD3A1U8SXD4MBg6oRknrA8oCyVYD9V6rdkTu8eWeBRs5ecorflM+j7FA93JE5XhjJj4rhAolib/kNBUv5xq/ZZzO0oL9CRIoX6Ve+axL5js5/p7iHkx7/jygZKjwHztnbFPOE8xmmAUorFpS4vPpK74ZV857l0QrzM5nq3lXAxTpgoMyoFTroKNcN98p4P3lAxquKHl329PJULfaptExLWialu6AvTXfTdOZpGIaUO9psKfpxly3bNOwDbiHlpCDxzyQAkFoZ98KLLNnsOLtVOc2c2xtswbPCHTDbls2PALvuZFrV/TZnyW1zBZ3o3nldCWQsrd7xMRbbsuWU0/KWL5vShqZZ1t+jL5lHYjAx17FRt4vqUO2qmSS74AjJPgoOTmmgUBhecCREMhdR1nN0/20uIyg8DC9WVR5xw5bRxqktjxQgxP4XTBwrHP6iImH2d+REjQGeMQuDjZnxGxDq9Ntdzr9k2M2hJhQN0lVKBqvyKV8yppyr6UMcSXvd63T7xXtetiptfYl9eTM1Hs6s2WoCeYuC+IssxukXCFXCo8UIjNhVClC/KuskcIDjyrIxbFAHsr5qt7FuarJH45U65t3yZeCNTnkagVxIO0nVqSjGdAyO51eV/7OqUktCmiuCmj+az38H1BLAQIAABQAAgAIAGJkDk0AAAAAAgAAAAAAAAAGAAAAAAAAAAAAAAAAAAAAAABkdW1teS9QSwECAAAUAAIACABiZA5NZmTqTM8DAACaCwAAHQAAAAAAAAABAAAAAAAmAAAAUi0yMDMwNTY3MzY2OS0wMS1GMDAxLTY5OC54bWxQSwUGAAAAAAIAAgB/AAAAMAQAAAAA';
		$xmlResponse = '<?xml version="1.0" encoding="UTF-8"?>
<soap-env:Envelope xmlns:soap-env="http://schemas.xmlsoap.org/soap/envelope/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"><soap-env:Header/><soap-env:Body><br:sendBillResponse xmlns:br="http://service.sunat.gob.pe"><applicationResponse>UEsDBBQAAgAIAGJkDk0AAAAAAgAAAAAAAAAGAAAAZHVtbXkvAwBQSwMEFAACAAgAYmQOTWZk6kzPAwAAmgsAAB0AAABSLTIwMzA1NjczNjY5LTAxLUYwMDEtNjk4LnhtbLVWXW/iOhB9318RhYeV9t7UTkj4iAIrKLda1A+1BVr20SRuyDaxs7YDdH/9dRISEppqYaUVIDnjM2fGZ2YcnK+7KFQ2mPGAkoGqX0BVwcSlXkD8gbqYX2k99evwk4OYPYrjMHCRkMBHzGNKOFakM+E2YgM1YcSmiAfcJijC3OYxdoOXPd5OVqHN3TWOkL3jXhOVZqh7NrwTZ9Jd0iii5L+dwCQ9hnyUlJgIfiB1V+4fkY4l3G0kRH9GOPJ9hn0kcBOpxwfqWojYBmC73V5s2xeU+cCAEALYBxLj8cBvFWhOUVzi80D8Qm6l9swxXQBMNjikMQbq0JHS2ovxTakUf2/KLRUtiVyJoTMLfIJEwvY1PylP2TepG/am5IUOPymKc4kIJVKfMPiVaXSLxZp6yij0KQvEOvqAVgc6TGk1vHM1VzdJ61miU0FT/VSQcZcZnkwKzSJXLaIMtxhHGl8jSzf2lI/4BTM5DlhZPE4HqpoapXnOEOEvlEU8N1RNvw1bk6gojqfxIvs89JmkpwgkCcFx5s4k8DEXZyomFWlVdSp5nlCY4OGP5fge/6Dz6eaa317/Q74tlsn0OYF+dzH5fsmnt6vXn0/Lb92baNu7Aujh1+sT781WS70bhav2rH29jF+fzbtdbMLxhD3A1U8SXD4MBg6oRknrA8oCyVYD9V6rdkTu8eWeBRs5ecorflM+j7FA93JE5XhjJj4rhAolib/kNBUv5xq/ZZzO0oL9CRIoX6Ve+axL5js5/p7iHkx7/jygZKjwHztnbFPOE8xmmAUorFpS4vPpK74ZV857l0QrzM5nq3lXAxTpgoMyoFTroKNcN98p4P3lAxquKHl329PJULfaptExLWialu6AvTXfTdOZpGIaUO9psKfpxly3bNOwDbiHlpCDxzyQAkFoZ98KLLNnsOLtVOc2c2xtswbPCHTDbls2PALvuZFrV/TZnyW1zBZ3o3nldCWQsrd7xMRbbsuWU0/KWL5vShqZZ1t+jL5lHYjAx17FRt4vqUO2qmSS74AjJPgoOTmmgUBhecCREMhdR1nN0/20uIyg8DC9WVR5xw5bRxqktjxQgxP4XTBwrHP6iImH2d+REjQGeMQuDjZnxGxDq9Ntdzr9k2M2hJhQN0lVKBqvyKV8yppyr6UMcSXvd63T7xXtetiptfYl9eTM1Hs6s2WoCeYuC+IssxukXCFXCo8UIjNhVClC/KuskcIDjyrIxbFAHsr5qt7FuarJH45U65t3yZeCNTnkagVxIO0nVqSjGdAyO51eV/7OqUktCmiuCmj+az38H1BLAQIAABQAAgAIAGJkDk0AAAAAAgAAAAAAAAAGAAAAAAAAAAAAAAAAAAAAAABkdW1teS9QSwECAAAUAAIACABiZA5NZmTqTM8DAACaCwAAHQAAAAAAAAABAAAAAAAmAAAAUi0yMDMwNTY3MzY2OS0wMS1GMDAxLTY5OC54bWxQSwUGAAAAAAIAAgB/AAAAMAQAAAAA</applicationResponse></br:sendBillResponse></soap-env:Body></soap-env:Envelope>';

		$service = new Sabre\Xml\Service();
    $arrayResponse = $service->parse($xmlResponse);
    
    if($isHomologacion)
    {
      $contenidoResponse = $arrayResponse[0]['value'][0]['value'][0]['value'];
    }
    else
    {
      $contenidoResponse = $arrayResponse[1]['value'][0]['value'][0]['value'];  
    }

    //var_dump($contenidoResponse);
    if($contenidoResponse != '')
    {
      $decode = base64_decode($contenidoResponse);

      //echo $decode;
      file_put_contents($dirRepost.DS.'respuestas'.DS . 'R-'.$nroRuc.'-'.$codigoDoc.'-'.$serieNroDoc.'.zip', $decode);
    }

	}
  public function doItXX()
  {
    $serieNroDoc = '20170320-00001';
    //$serieNroDoc = 'BB50-01';
    $nroRuc = '20305673669';
    $codigoDoc = 'RA';

    $isHomologacion = true;
    
    if($isHomologacion)
    {
      $usuario = 'CESAR000';
      $password = 'factel3c';
    }
    else
    {
      $usuario = 'MODDATOS';
      $password = 'moddatos';
    }
    
    $method = 'sendSummary'; // cuando son resumenes
    //$method = 'sendBill'; //cuando son facturas, boletas, notas de credito, debito...

    //$dirRepost = dirname(__FILE__);
    $dirRepost = DATA_DIR.DS.'tmp'.DS.'facturas';

    $xmlService = new \Sabre\Xml\Service();
    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
                                 'http://service.sunat.gob.pe' => 'ser',
                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

    $feedSoapContent = (new Facturial\Invoice\FeedSoapContent())
                            ->setMethod($method) 
                            ->setUserName($nroRuc.$usuario)
                            ->setPassword($password)
                            ->setFileName($nroRuc.'-'.$codigoDoc.'-'.$serieNroDoc.'.zip')
                            ->setContentFile(base64_encode(file_get_contents($dirRepost.DS.$nroRuc.'-'.$codigoDoc.'-'.$serieNroDoc.'.zip')));


    $strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);

    //echo $strXML; exit();

    //$url ='https://www.sunat.gob.pe/ol-ti-itcpfegem/billService?wsdl';
    //$url ='https://www.sunat.gob.pe/ol-ti-itcpgem-beta/billService?wsdl';
    //$url ='https://www.sunat.gob.pe/ol-ti-itemision-otroscpe-gem/billService?wsdl';
    //$url ='https://www.sunat.gob.pe/ol-ti-itcpgem-beta/billService?wsdl';
    //$url ='https://e-beta.sunat.gob.pe/ol-ti-itemision-otroscpe-gem-beta/billService?wsdl';
    //$url ='https://www.sunat.gob.pe/ol-ti-itcpgem-sqa/billService?wsdl';

    if($isHomologacion)
    {     
      $url ='https://www.sunat.gob.pe/ol-ti-itcpgem-sqa/billService?wsdl';
    }
    else
    {
      $url ='https://e-beta.sunat.gob.pe/ol-ti-itcpfegem-beta/billService?wsdl';
      //$url ='https://e-beta.sunat.gob.pe/ol-ti-itemision-otroscpe-gem-beta/billService?wsdl';
    }


   /* $client = new \SoapClient($url, array('trace' => true));
    $client->__call('sendBill');
    echo ($client->__getLastResponse());*/

    $soapCliente = new Facturial\Invoice\FeedSoap($url,['trace' => 1, 'exceptions' => 0], $strXML);
    //$soapCliente->__soapCall('sendBill', array());
    $soapCliente->__soapCall($method, array());
    //echo $soapCliente->getFunction();
    $xmlResponse = $soapCliente->getLastReponse();
    //var_dump($soapCliente->getFunction());

    $service = new Sabre\Xml\Service();
    $arrayResponse = $service->parse($xmlResponse);
    
    if($isHomologacion)
    {
      $contenidoResponse = $arrayResponse[0]['value'][0]['value'][0]['value'];
    }
    else
    {
      $contenidoResponse = $arrayResponse[1]['value'][0]['value'][0]['value'];  
    }

    //var_dump($contenidoResponse);
    if($contenidoResponse != '')
    {
      $decode = base64_decode($contenidoResponse);

      //echo $decode;
      file_put_contents($dirRepost.DS.'respuestas'.DS . 'R-'.$nroRuc.'-'.$codigoDoc.'-'.$serieNroDoc.'.zip', $decode);
    }

    echo $xmlResponse;
  }
}
