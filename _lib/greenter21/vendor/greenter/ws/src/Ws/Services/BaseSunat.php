<?php
/**
 * Created by PhpStorm.
 * User: Giansalex
 * Date: 15/07/2017
 * Time: 23:13.
 */

namespace Greenter\Ws\Services;

use Greenter\Model\Response\BillResult;
use Greenter\Model\Response\Error;
use Greenter\Validator\ErrorCodeProviderInterface;
use Greenter\Ws\Reader\CdrReaderInterface;
use Greenter\Ws\Reader\DomCdrReader;
use Greenter\Zip\CompressInterface;
use Greenter\Zip\DecompressInterface;
use Greenter\Zip\ZipFileDecompress;
use Greenter\Zip\ZipFly;

/**
 * Class BaseSunat.
 */
class BaseSunat
{
    const NUMBER_PATTERN = '/[^0-9]+/';

    /**
     * @var CompressInterface
     */
    private $compressor;

    /**
     * @var DecompressInterface
     */
    private $decompressor;

    /**
     * @var CdrReaderInterface
     */
    private $cdrReader;

    /**
     * @var WsClientInterface
     */
    private $client;

    /**
     * @var ErrorCodeProviderInterface
     */
    private $codeProvider;

    /**
     * @param ErrorCodeProviderInterface $codeProvider
     */
    public function setCodeProvider(ErrorCodeProviderInterface $codeProvider)
    {
        $this->codeProvider = $codeProvider;
    }

    /**
     * BaseSunat constructor.
     */
    public function __construct()
    {
        //TODO: Inject
        $this->compressor = new ZipFly();
        $this->decompressor = new ZipFileDecompress();
        $this->cdrReader = new DomCdrReader();
    }

    /**
     * @return WsClientInterface
     */
    public function getClient()
    {
        return $this->client;
    }

    /**
     * @param WsClientInterface $client
     *
     * @return BaseSunat
     */
    public function setClient($client)
    {
        $this->client = $client;

        return $this;
    }

    /**
     * Get error from Fault Exception.
     *
     * @param \SoapFault $fault
     *
     * @return Error
     */
    protected function getErrorFromFault(\SoapFault $fault)
    {
        $error = $this->getErrorByCode($fault->faultcode, $fault->faultstring);

        if (empty($error->getMessage())) {
            $error->setMessage(isset($fault->detail) ? $fault->detail->message : $fault->faultstring);
        }

        return $error;
    }

    /**
     * @param string $code
     * @param string $optional Intenta obtener el codigo de este parametro sino $codigo no es válido.
     *
     * @return Error
     */
    protected function getErrorByCode($code, $optional = '')
    {
        $error = new Error();
        $error->setCode($code);
        $code = preg_replace(self::NUMBER_PATTERN, '', $code);
        $message = '';

        if (empty($code) && $optional) {
            $code = preg_replace(self::NUMBER_PATTERN, '', $optional);
        }

        if ($code) {
            $message = $this->getMessageError($code);
            $error->setCode($code);
        }

        return $error->setMessage($message);
    }

    /**
     * @param string $filename
     * @param string $xml
     *
     * @return string
     */
    protected function compress($filename, $xml)
    {
        return $this->compressor->compress($filename, $xml);
    }

    /**
     * @param $zipContent
     *
     * @return \Greenter\Model\Response\CdrResponse
     */
    protected function extractResponse($zipContent)
    {
        $xml = $this->getXmlResponse($zipContent);
      
        return $this->cdrReader->getCdrResponse($xml);
    }

    /**
     * @param $code
     *
     * @return string
     */
    protected function getMessageError($code)
    {
        if (empty($this->codeProvider)) {
            return '';
        }

        return $this->codeProvider->getValue($code);
    }

    protected function isExceptionCode($code)
    {
        $value = intval($code);

        return $value >= 100 && $value <= 1999;
    }

    protected function loadErrorByCode(BillResult $result, $code)
    {
        $error = $this->getErrorByCode($code);

        if (empty($error->getMessage()) && $result->getCdrResponse()) {
            $error->setMessage($result->getCdrResponse()->getDescription());
        }

        $result
            ->setSuccess(false)
            ->setError($error);
    }

    private function getXmlResponse($content)
    {
        $filter = function ($filename) {
            return 'xml' === strtolower($this->getFileExtension($filename));
        };
        
        /*
        $files = $this->decompressor->decompress($content, $filter);

        return 0 === count($files) ? '' : $files[0]['content'];
        */
        /*
        return '<?xml version="1.0" encoding="UTF-8"?><ns4:ApplicationResponse xmlns:ns4="urn:oasis:names:specification:ubl:schema:xsd:ApplicationResponse-2" xmlns="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2" xmlns:ns2="urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2" xmlns:ns3="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2"><ns2:UBLExtensions><ns2:UBLExtension><ns2:ExtensionContent><ds:Signature xmlns:ds="http://www.w3.org/2000/09/xmldsig#"><ds:SignedInfo><ds:CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/><ds:SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"/><ds:Reference URI=""><ds:Transforms><ds:Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"/></ds:Transforms><ds:DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/><ds:DigestValue>xUgMiUzEuIYnT2SHrXNq74el6WU=</ds:DigestValue></ds:Reference></ds:SignedInfo><ds:SignatureValue>qrkGXPAHmwnYwmGlcfLJ4IP9IloykkPfH+4Ec3+39NasggnyGOaBUunLGlTE00BmDJ1ZNh6SIsXjSeI3wM8HnOpucBW7cZQDSpN/hvTay2lAeOwNz+G+PqzJZuEVNvab9Ck00Cs5/7bfW/61luDQlMEXcYUj65Ir9jkSByZat3CZ7s0LQNhibnCYQXgfDkJD1rZkflOByt2JcJp6y8cKXLNIToWl/fCAtZXQFRVpQBAvJEnqpqbL3Ckr4FO6crbgdW1C8gZTBr6qMy4cLXn1MUzWCqbxfyLbKJiotiOsiG8r8/dWwPX0ummQBrwC9GeYNiu/JwYvLDe6muKQ/hTcpw==</ds:SignatureValue><ds:KeyInfo><ds:X509Data><ds:X509Certificate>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</ds:X509Certificate><ds:X509IssuerSerial><ds:X509IssuerName>C=PE,O=EFACT S.A.C.,2.5.4.97=#0c0b3230353531303933303335,OU=Issued by IOFE SAC [PE1],OU=20551093035,2.5.4.12=#0c0f474552454e54452047454e4552414c,ST=LIMA - LIMA,L=MIRAFLORES,2.5.4.5=#130d4345583a303030363233303335,2.5.4.4=#0c0942454e475453534f4e,2.5.4.42=#0c074b454e4e455448,CN=KENNETH BENGTSSON,1.2.840.113549.1.9.1=#16136b62656e677473736f6e4065666163742e7065</ds:X509IssuerName><ds:X509SerialNumber>1766624240753958588283</ds:X509SerialNumber></ds:X509IssuerSerial></ds:X509Data></ds:KeyInfo></ds:Signature></ns2:ExtensionContent></ns2:UBLExtension></ns2:UBLExtensions><UBLVersionID>2.1</UBLVersionID><CustomizationID>1.0</CustomizationID><ID>52b352cd-d7e1-4247-8df1-88609bf8b73c</ID><IssueDate>2019-07-08</IssueDate><IssueTime>13:33:03.00380</IssueTime><ResponseDate>2019-07-08</ResponseDate><ResponseTime>13:33:03.00405</ResponseTime><ns3:SenderParty><ns3:PartyLegalEntity><CompanyID schemeAgencyName="PE:SUNAT" schemeID="6" schemeURI="urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo6">20511248044</CompanyID></ns3:PartyLegalEntity></ns3:SenderParty><ns3:ReceiverParty><ns3:PartyLegalEntity><CompanyID schemeAgencyName="PE:SUNAT" schemeID="6" schemeURI="urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo6">20551093035</CompanyID></ns3:PartyLegalEntity></ns3:ReceiverParty><ns3:DocumentResponse><ns3:Response><ReferenceID>F001-00000021</ReferenceID><ResponseCode listAgencyName="PE:SUNAT">0</ResponseCode><Description>La Factura F001-00000021 ha sido aceptada.</Description><ns3:Status><StatusReasonCode listURI="urn:pe:gob:sunat:cpe:see:gem:codigos:codigoretorno">4269</StatusReasonCode><StatusReason> Warning (4269):El dato ingresado como codigo de producto no cumple con el formato establecido.  (node: "cac:SellersItemIdentification/cbc:ID" value: "WM SERVICIO MANTENIMIENTO Y/O REPARACIÓN")</StatusReason></ns3:Status></ns3:Response><ns3:DocumentReference><ID>F001-00000021</ID><IssueDate>2019-07-08</IssueDate><IssueTime>13:32:01</IssueTime><DocumentTypeCode>01</DocumentTypeCode><ns3:Attachment><ns3:ExternalReference><DocumentHash>4aqkEVUq+7Tbz3/aD2nGneSJ19A=</DocumentHash></ns3:ExternalReference></ns3:Attachment></ns3:DocumentReference><ns3:IssuerParty><ns3:PartyLegalEntity><CompanyID schemeID="6">20511248044</CompanyID></ns3:PartyLegalEntity></ns3:IssuerParty><ns3:RecipientParty><ns3:PartyLegalEntity><CompanyID schemeID="6">20305673669</CompanyID></ns3:PartyLegalEntity></ns3:RecipientParty></ns3:DocumentResponse></ns4:ApplicationResponse>';
        */
        
        return  $this->decompressor->decompress($content, $filter);
        

    }

    private function getFileExtension($filename)
    {
        $lastDotPos = strrpos($filename, '.');
        if (!$lastDotPos) {
            return '';
        }

        return substr($filename, $lastDotPos + 1);
    }
}
