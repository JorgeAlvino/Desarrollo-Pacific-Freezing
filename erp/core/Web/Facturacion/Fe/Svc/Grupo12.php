<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

//GRUPO 12 VENTAS CON OTRO TIPO MONEDA

class Facturacion_Fe_Svc_Grupo12
{
  private $nroRuc = '20305673669';

  private $certPrivate = DOC_ROOT.DS.'cert'.DS.'Certificado_Sunat_PFX_Pacific.Freezing.Company.pfx';

  private $esPfx = true;

  private $passPfx = 'IUY7654RFGV';

  private $cliente = ['razon_social' => ['id' => '1',
                                             'ruc' => '00078647',
                                             'nombre' => 'Soledad Asunción Carrasco Perez']];

  private $emisor = ['razon_social' => ['id' => '6',
                                            'ruc' => '20305673669',
                                            'nombre' => 'PACIFIC FREEZING COMPANY S.A.C.'],
                         'nombre_comercial' => 'PACIFIC FREEZING COMPANY S.A.C.',
                         'domicilio_fiscal' => ['id' => '150140',
                                                'direccion' => 'AV. JAVIER PRADO ESTE NRO. 4065',
                                                'urbanizacion' => 'URB. SANTA CONSTANZA',
                                                'provincia' => 'LIMA',
                                                'departamento' => 'LIMA',
                                                'distrito' => 'SANTIAGO DE SURCO',
                                                'pais' => 'PE']];

  private $dirFactura = DATA_DIR.DS.'tmp'.DS.'facturas';



  public function doIt()
  {
    $prm = bmgPrm(3);
    
    $this->$prm();
    
    //echo $prm;
  }


  public function f96()
  { 
    $serieNroDoc = 'BB50-01';

    $factura = new Facturial\Invoice\DOCBoleta();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'USD',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '1370.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '40',
                                       'producto_codigo' => 'RR3695',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '6.78', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '8.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '271.19', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '48.81', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '2',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '50',
                                       'producto_codigo' => 'GG0413',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '7.63', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '9.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '381.36', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '68.64', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '3',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '60',
                                       'producto_codigo' => 'TG3654',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '8.47', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '10.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '508.47', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '91.53', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'USD',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '208.98']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '1161.02']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '48.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '74.07']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'SON MIL TRECIENTOS SETENTA CON 00/100']);
      
    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              'url_public_key'  => $this->certPublic,
              'es_pfx'          => $this->esPfx,
              'pass_pfx'        => $this->passPfx,
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-03-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  //Nota Crédito
  public function f97()
  {
    $serieNroDoc = 'BB50-01';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'USD',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '82.20',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB50-01',
                                             'documento_descripcion' => 'Descuentos de 6%']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descuentos de 6%',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '69.66', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '82.20', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '69.66', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '12.54', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'USD',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '12.54']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '69.66']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              'url_public_key'  => $this->certPublic,
              'es_pfx'          => $this->esPfx,
              'pass_pfx'        => $this->passPfx,
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-07-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  //Nota Débito
  public function f98()
  {
    $serieNroDoc = 'BB50-01';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'USD',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '95.90',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB50-01',
                                             'documento_descripcion' => 'Aplicación de intereses, conforme a lo convenido en el contrato']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 1',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '81.27', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '95.90', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '81.27', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '14.63', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'USD',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '14.63']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '81.27']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              'url_public_key'  => $this->certPublic,
              'es_pfx'          => $this->esPfx,
              'pass_pfx'        => $this->passPfx,
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-08-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }
}