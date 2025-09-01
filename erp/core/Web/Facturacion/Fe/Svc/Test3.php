<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

class Facturacion_Fe_Svc_Test3
{
  public function doItYY()
  {
    //$ticket = '201700782940148';
    //$ticket = '201700782971976';

    //$ticket = '201700783455861'; // RC

    $ticket = '201700784344987'; // RC

    $serieNroDoc = '20170216-00001';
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
    
    $method = 'getStatus'; // cuando se quiere saber el estado
    //$method = 'sendSummary'; // cuando son resumenes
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
                            ->setTicket($ticket);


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
    $soapCliente->__soapCall('sendBill', array());
    //echo $soapCliente->getFunction();
    $xmlResponse = $soapCliente->getLastReponse();
    //var_dump($soapCliente->getFunction());

    $service = new Sabre\Xml\Service();
    $arrayResponse = $service->parse($xmlResponse);
    
    if($isHomologacion)
    {
      //$contenidoResponse = $arrayResponse[0]['value'][0]['value'][0]['value'];
      $contenidoResponse = $arrayResponse[0]['value'][0]['value'][0]['value'][0]['value'];      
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

  public function doItXXX()
  {
    /*$xml = '<?xml version="1.0"?>
    <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ser="http://service.sunat.gob.pe" xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
     <soapenv:Header>
      <wsse:Security>
       <wsse:UsernameToken>
        <wsse:Username>20305673669MODDATOS</wsse:Username>
        <wsse:Password>moddatos</wsse:Password>
       </wsse:UsernameToken>
      </wsse:Security>
     </soapenv:Header>
     <soapenv:Body>
      <ser:sendBill>
       <fileName>20305673669-01-FF11-01.zip</fileName>
       <contentFile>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</contentFile>
      </ser:sendBill>
     </soapenv:Body>
    </soapenv:Envelope>';*/

    $xml = '<?xml version="1.0" encoding="UTF-8"?><S:Envelope xmlns:S="http://schemas.xmlsoap.org/soap/envelope/"><S:Body><ns2:getStatusResponse xmlns:ns2="http://service.sunat.gob.pe"><status><content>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</content><statusCode>99</statusCode></status></ns2:getStatusResponse></S:Body></S:Envelope>';

    $service = new Sabre\Xml\Service();
    /*$service->elementMap = [
      '{http://service.sunat.gob.pe}sendBill' => 'Sabre\Xml\Deserializer\keyValue',
    ];*/
    $result = $service->parse($xml);
    
    echo $result[1]['value'][0]['value'][0]['value'];
    echo "\n\r";
    echo $result[1]['value'][0]['value'][1]['value'];
    echo "\n\r";
    echo $result[0]['value'][0]['value'][0]['value'][0]['value']; // cuando es consulta
    exit();
    $dirFacturas = DATA_DIR.DS.'tmp'.DS.'facturas';

    $encode = 'UEsDBBQAAgAIAIlcRkoAAAAAAgAAAAAAAAAGAAAAZHVtbXkvAwBQSwMEFAACAAgAiVxGSsmhL3zFAwAAjgsAABwAAABSLTIwMzA1NjczNjY5LTAxLUZGMTEtMDEueG1stVZdj9o6EH3vr4jCQ6XeZu0ECBAFKnbptuhuEQvs7d5Hb2JC2sSObPO1v/7a+SKhWRUqXcGDMz5zZnxmxon76RBH2g4zHlIy1M0bqGuYeNQPSTDUn1b3Rl//NHrnIuaMkyQKPSQkcIF5QgnHmnQm3EFsqG8ZcSjiIXcIijF3eIK9cJ3jne1L5HBvg2PkHLjfRGVYes6GD+JKujsax5R8PghM1DHko6TERPATqffi/RHprYR7jYTozwjHQcBwgARuIvX5UN8IkTgA7Pf7m337hrIAWBBCAAdAYnweBq0CzSlKSnwWiN/ILWVPHdUCYLLDEU0w0EeulNZ5un0oleK/mjJLRUsiV2LkLsOAILFlec0vylP2jXLD/pSs6eidprl3iFAi9YnC11Sjb1hsqK+No4CyUGziN2hNYEJFa+CDZ3hmh7S+S7QSVOmng5S7zPBiUtgpcjViynCLcWTwDeqaVk65wGvM5Dhg7WkxHeq6MkrziiHC15TFPDNUTb8NW5OoKI5v8CL7LPSVpJcIJAnBeebuJAwwF1cqJhVpVXUqef5B0RaPXv6Nfx574XT80Lcs2J8/t4O7wH89IDCZ7ReT+deAWrv1txX8Qh5flx0b3rXj8faH3fvrezL3Fo8CPN52l/HnH/vxcT8boy/PX8n6cTh0QTWKqg8oCyRbDdR7rdoRmceHOQt3cvK0n/iovb/FAs3liMrxxky81wgV2jb5kNFUvNy/8THldJ+7cDBBAmUr5ZXNumSeyfH3Ne9kyvmzgJKhwn/unLJNOd9itsQsRFHVooivp6/4plwZ72wbv2B2PVvNuxqgSBeclAGlWicd5br5TgG/Xj6g4YqSd7cznYzMTt/uQKvbG3Sg6YLcmu2qdCZKTAuaPQNaBmzniHLnBFyFUhcInfRfgaX2FFa8lOqUdoatbdbgKYFpOm3bMQd1cM6NPKciS34EZVk+zcaryqFKIGXHOWLimNnS5dSX6pWvmZJG5tmWP2vQ7Z6IwNtexUbWJsohXVUyyXbAGRK8lZyczlCgqDzgWAjkbeK01Gpf1ZQRFJ2GNo0qr9ZR60wDZcsCNTiB3wUD5zqrR0x8zP4fKUFjgAX2cLi7ImYbdu1e27YHF8dsCDGh3lapUDRekUv5lDZlrqUMcX9vmkYxT9WNWmffUV+OTL2lU1uKmmDusTBJE3tA2j3ypO5IIzIRRrU8wkdtgzQe+lRDHk4E8lFGV3UuTlVN/XSgWtecp16q1YTPpAqTUNovLIdtWLDbtgf9rtkxrylILQpoLglo/pwe/QdQSwECAAAUAAIACACJXEZKAAAAAAIAAAAAAAAABgAAAAAAAAAAAAAAAAAAAAAAZHVtbXkvUEsBAgAAFAACAAgAiVxGSsmhL3zFAwAAjgsAABwAAAAAAAAAAQAAAAAAJgAAAFItMjAzMDU2NzM2NjktMDEtRkYxMS0wMS54bWxQSwUGAAAAAAIAAgB+AAAAJQQAAAAA';

    $decode = base64_decode($encode);

    file_put_contents($dirFacturas.DS.'resp.zip', $decode);
    echo 'asdasd';
  }

  public function doIt()
  {
    $xmlName = '20305673669-01-FF11-03';

    //$xmlCDR = file_get_contents(DIR_FACTURACION_EMP_RESP_20.DS . 'R-'.$xmlName.'.xml');
    $xmlCDR = file_get_contents(DATA_DIR.DS.'tmp'.DS.'facturas'.DS.'respuestas'.DS.'R-'.$xmlName.'.xml');

    //echo $xmlCDR;

    $service = new Sabre\Xml\Service();
    $arrayResponse = $service->parse($xmlCDR);

    var_dump($arrayResponse[11]['value'][0]['value']);
  }
}
