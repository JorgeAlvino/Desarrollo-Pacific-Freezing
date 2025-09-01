<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

//GRUPO 2 VENTAS INAFECTAS Y/O EXONERADAS

class Facturacion_Fe_Svc_Grupo2
{
  private $nroRuc = '20305673669';

  private $certPrivate = DOC_ROOT.DS.'cert'.DS.'Certificado_Sunat_PFX_Pacific.Freezing.Company.pfx';

  private $cliente = ['razon_social' => ['id' => '6',
                                             'ruc' => '20536985141',
                                             'nombre' => 'BLUE MEDIA GROUP S.A.C']];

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

  //Facturas
  public function f12()
  { 
    $serieNroDoc = 'FF12-01';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '3800.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '100',
                                       'producto_codigo' => 'FX2014',
                                       'producto_descripcion' => 'Descripcion del articulo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '38.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '38.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '3800.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
      
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '3800.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'TRES MIL OCHOCIENTOS CON 00/100']);
    
    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-01-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }
    
  public function f13()
  { 
    $serieNroDoc = 'FF12-02';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '10381.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '72',
                                       'producto_codigo' => 'DE574',
                                       'producto_descripcion' => 'Descripcion del articulo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '51.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '51.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '3672.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '80',
                                       'producto_codigo' => 'D5242',
                                       'producto_descripcion' => 'Descripcion del articulo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '65.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '65.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '5200.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '64',
                                       'producto_codigo' => 'WS865',
                                       'producto_descripcion' => 'Descripcion del articulo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '12.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '12.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '768.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '4',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '78',
                                       'producto_codigo' => 'XD012',
                                       'producto_descripcion' => 'Descripcion del articulo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '9.50', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '9.50', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '741.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
      
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '10381.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'DIEZ MIL TRECIENTOS OCHENTA Y UNO CON 00/100']);
    
    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-01-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }
  
  public function f14()
  { 
    $serieNroDoc = 'FF12-03';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '19873.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '65',
                                       'producto_codigo' => 'RE002',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '24.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '24.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1560.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '47',
                                       'producto_codigo' => 'WS001',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '54.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '54.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '2538.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '24',
                                       'producto_codigo' => 'QA007',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '75.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '75.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1800.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '4',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '35',
                                       'producto_codigo' => '7EW01',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '36.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '36.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1260.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '5',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '74',
                                       'producto_codigo' => 'RR543',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '65.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '65.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '4810.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '6',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '69',
                                       'producto_codigo' => 'ES201',
                                       'producto_descripcion' => 'Descripción del artículo 6',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '95.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '95.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '6555.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '7',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '54',
                                       'producto_codigo' => 'XS002',
                                       'producto_descripcion' => 'Descripción del artículo 7',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '25.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '25.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1350.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
      
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '12715.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '7158.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'DIECINUEVE MIL OCHOCIENTOS SETENTA Y TRES CON 00/100']);
    
    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-01-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }
  
  public function f15()
  { 
    $serieNroDoc = 'FF12-04';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '13790.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '60',
                                       'producto_codigo' => 'OG002',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '120.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '120.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '7200.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '45',
                                       'producto_codigo' => 'WE745',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '40.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '40.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1800.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '70',
                                       'producto_codigo' => 'FF015',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '60.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '60.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '4200.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '4',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '20',
                                       'producto_codigo' => 'VV542',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '25.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '25.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '500.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '5',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '10',
                                       'producto_codigo' => 'HJ012',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '9.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '9.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '90.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
      
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '4790.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '9000.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'TRECE MIL SETECIENTOS NOVENTA CON 00/100']);
    
    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-01-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }
  
  public function f16()
  { 
    $serieNroDoc = 'FF12-05';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '14600.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '70',
                                       'producto_codigo' => 'DR012',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '25.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '25.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1750.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'producto_codigo' => 'DR022',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '75.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '75.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '3750.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'producto_codigo' => 'DR210',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '35.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '35.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '2100.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '4',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '40',
                                       'producto_codigo' => 'DR875',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '25.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '25.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1000.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '5',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '90',
                                       'producto_codigo' => 'DR965',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '45.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '45.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '4050.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '6',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '30',
                                       'producto_codigo' => 'DR032',
                                       'producto_descripcion' => 'Descripción del artículo 6',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '65.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '65.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1950.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
      
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '7150.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '7450.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'CATORCE MIL SEISCIENTOS CON 00/100']);
    
    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-01-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  //Notas de credito
  public function f17()
  {
    $serieNroDoc = 'FF12-01';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '380.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF12-01',
                                             'documento_descripcion' => 'Unidades defectuosas, No estan operativas']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '10',
                                       'producto_codigo' => 'FX2014',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '38.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '38.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '38.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
        
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '644.07']);*/
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '380.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-07-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  public function f18()
  {
    $serieNroDoc = 'FF12-02';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '920.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF12-03',
                                             'documento_descripcion' => 'Unidades defectuosas, No estan operativas']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '5',
                                       'producto_codigo' => 'WS001',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '54.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '54.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '270.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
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
                                       'cantidad' => '10',
                                       'producto_codigo' => 'RR543',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '65.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '65.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '650.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
        
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '644.07']);*/
            
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '650.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '270.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-07-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  public function f19()
  {
    $serieNroDoc = 'FF12-03';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '900.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF12-05',
                                             'documento_descripcion' => 'Unidades defectuosas, No estan operativas']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '20',
                                       'producto_codigo' => 'DR965',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '45.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '45.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '900.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
        
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '644.07']);*/
            
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '900.00']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '270.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-07-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  //Notas de debito
  public function f20()
  {
    $serieNroDoc = 'FF12-01';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '760.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF12-01',
                                             'documento_descripcion' => 'Aplicación de intereses, conforme a lo convenido en el contrato']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '760.0', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '760.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '760.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '169.49']);*/
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '760.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-08-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  public function f21()
  {
    $serieNroDoc = 'FF12-02';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '2384.76',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF12-03',
                                             'documento_descripcion' => 'Aplicación de intereses, conforme a lo convenido en el contrato']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '858.96', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '858.96', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '858.96', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '20', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '2',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '1525.80', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '1525.80', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1525.80', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '169.49']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '1525.80']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '858.96']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-08-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }

  public function f22()
  {
    $serieNroDoc = 'FF12-03';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '572.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF12-05',
                                             'documento_descripcion' => 'Aplicación de intereses, conforme a lo convenido en el contrato']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '572.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '572.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '572.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '30', //Afectación al IGV
                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
                                       /*'isc_valor' => '',
                                       'isc_tipo' => '', //Tipo del sistema ISC
                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
                                       'isc_codigo_internacional' => 'EXC'*/]);
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '169.49']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '572.00']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '858.96']);*/
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',$strXML
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '30.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    /*$factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'OCHO MIL SETECIENTOS CUARENTA CON 00/100']);*/
    

    $strXML = $factura->getXML();
    
    $datos = ['url_private_key' => $this->certPrivate,
              //'url_public_key'  => $certPublic,
              'es_pfx'          => true,
              'pass_pfx'        => 'IUY7654RFGV',
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-08-'.$serieNroDoc,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);    
  }
}