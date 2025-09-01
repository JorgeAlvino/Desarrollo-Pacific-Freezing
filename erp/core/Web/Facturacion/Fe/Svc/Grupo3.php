<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

//GRUPO 3 VENTAS GRATUITAS

class Facturacion_Fe_Svc_Grupo3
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
  public function f23()
  { 
    $serieNroDoc = 'FF13-01';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF078',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '125.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF032',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '654.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF014',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '234.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF357',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '85.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF012',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '45.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF965',
                                       'producto_descripcion' => 'Descripción del artículo 6',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '98.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'FF654',
                                       'producto_descripcion' => 'Descripción del artículo 7',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '65.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones inafectas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '4790.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '9000.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '1306.00']);
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1002',
                                       'leyenda_descripcion' => 'ARTÍCULOS GRATUITOS']);
    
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
  
  public function f24()
  { 
    $serieNroDoc = 'FF13-02';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'XZ254',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '250.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'XZ369',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '180.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones inafectas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '4790.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '9000.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '430.00']);
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1002',
                                       'leyenda_descripcion' => 'ARTÍCULOS GRATUITOS']);
    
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
  
  public function f25()
  { 
    $serieNroDoc = 'FF13-03';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'GT951',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '15.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'YG698',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '25.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'JH4521',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '15.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'YTGH2',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '25.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'RE865',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '15.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones inafectas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '4790.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '9000.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '95.00']);
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1002',
                                       'leyenda_descripcion' => 'ARTÍCULOS GRATUITOS']);
    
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
  
  public function f26()
  { 
    $serieNroDoc = 'FF13-04';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'CV025',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '70.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'CV101',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '60.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'CV985',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '30.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'CV362',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '100.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones inafectas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '4790.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '9000.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '260.00']);
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1002',
                                       'leyenda_descripcion' => 'ARTÍCULOS GRATUITOS']);
    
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
  
  public function f27()
  { 
    $serieNroDoc = 'FF13-05';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'MM365',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '90.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'MM852',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '80.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
                                       'cantidad' => '1',
                                       'producto_codigo' => 'MM741',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '70.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones inafectas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '4790.00']);*/
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '9000.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '240.00']);
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '59230.51']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1002',
                                       'leyenda_descripcion' => 'ARTÍCULOS GRATUITOS']);
    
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
  public function f28()
  {
    $serieNroDoc = 'FF13-01';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-02-09',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF13-02',
                                             'documento_descripcion' => 'Unidades defectuosas, no leen CD que contengan archivos MP3']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'XZ254',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '250.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.0']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '250.00']);
    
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


  public function f29()
  {
    $serieNroDoc = 'FF13-02';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-02-09',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '0.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF13-03',
                                             'documento_descripcion' => 'Unidades defectuosas, no leen CD que contengan archivos MP3']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '1',
                                       'producto_codigo' => 'XZ369',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '0.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '0.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '02', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '180.00', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '0.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '0.00', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '11', //Afectación al IGV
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.0']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
    //Total valor de venta - operaciones gratuitas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '180.00']);
    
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
  public function f30()
  {
    $serieNroDoc = 'FF13-01';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-02-06',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '68.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF13-02',
                                             'documento_descripcion' => 'Aplicación de costo de envio y enpaque']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '57.63', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '68.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '57.63', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '10.37', //valor de 18% del valor de venta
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
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '10.37']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '57.63']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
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

  public function f31()
  {
    $serieNroDoc = 'FF13-02';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-02-06',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '43.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF13-03',
                                             'documento_descripcion' => 'Aplicación de costo de envio y enpaque']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'ZZ',
                                       'cantidad' => '1',
                                       'producto_codigo' => '',
                                       'producto_descripcion' => 'Descripción del debito 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '36.44', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '43.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '36.44', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '6.56', //valor de 18% del valor de venta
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
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '6.56']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '36.44']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '12350.00']);*/
    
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