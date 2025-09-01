<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

//GRUPO 9 VENTAS INAFECTAS Y/O EXONERADAS

class Facturacion_Fe_Svc_Grupo9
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

  //Boletas
  public function f63()
  { 
    $serieNroDoc = 'BB12-01';

    $factura = new Facturial\Invoice\DOCBoleta();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '1588.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '20',
                                       'producto_codigo' => 'XS895',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '65.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '65.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1300.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '12',
                                       'producto_codigo' => 'DS254',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '24.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '24.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '288.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '3225.42']);*/
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '1588.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '48.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '74.07']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'SON MIL QUINIENTOS OCHENTA Y OCHO CON 00/100']);
      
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

  public function f64()
  { 
    $serieNroDoc = 'BB12-02';

    $factura = new Facturial\Invoice\DOCBoleta();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '3400.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '50',
                                       'producto_codigo' => 'RE874',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '30.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '30.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1500.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '40',
                                       'producto_codigo' => 'DS254',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '20.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '20.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '800.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '10',
                                       'producto_codigo' => 'DE789',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '10.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '10.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '100.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'producto_codigo' => 'DS695',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '20.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '50.00', //valor total del item incluidos los tributos y/o descuentos por item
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
    
    //Sumatoria IGV
    $factura->setDocumentoTributo(['moneda_codigo' => 'PEN',
                                   'tributo_codigo' => '1000',
                                   'tributo_nombre' => 'IGV',
                                   'tributo_codigo_internacional' => 'VAT',
                                   'valor' => '0.00']);
    
    //Total valor de venta - operaciones gravadas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '3225.42']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '1100.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '2300.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '48.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '74.07']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'SON TRES MIL CUATROCIENTOS CON 00/100']);
      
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

  public function f65()
  { 
    $serieNroDoc = 'BB12-03';

    $factura = new Facturial\Invoice\DOCBoleta();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '5250.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '30',
                                       'producto_codigo' => 'XD785',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '10.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '10.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '300.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '30',
                                       'producto_codigo' => 'DS536',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '15.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '15.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '450.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '30',
                                       'producto_codigo' => 'FD875',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '20.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '20.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '600.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '30',
                                       'producto_codigo' => 'FV236',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '25.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '25.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '750.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '30',
                                       'producto_codigo' => 'SD574',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '30.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '30.00', //valor total del item incluidos los tributos y/o descuentos por item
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
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '6',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '30',
                                       'producto_codigo' => 'GF546',
                                       'producto_descripcion' => 'Descripción del artículo 6',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '35.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '35.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1050.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '7',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '30',
                                       'producto_codigo' => 'BG644',
                                       'producto_descripcion' => 'Descripción del artículo 7',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '40.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '40.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1200.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '3225.42']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '2250.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '3000.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '48.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '74.07']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'SON CINCO MIL DOCIENTOS CINCUENTA CON 00/100']);
      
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

  public function f66()
  { 
    $serieNroDoc = 'BB12-04';

    $factura = new Facturial\Invoice\DOCBoleta();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '840.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '10',
                                       'producto_codigo' => 'XD785',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '8.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '8.00'    , //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '80.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '15',
                                       'producto_codigo' => 'DS536',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '9.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '9.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '135.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '20',
                                       'producto_codigo' => 'FD875',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '8.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '8.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '160.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '25',
                                       'producto_codigo' => 'FV236',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '9.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '9.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '225.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'cantidad' => '30',
                                       'producto_codigo' => 'SD574',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '8.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '8.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '240.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '3225.42']);*/
    
    //Total valor de venta - operaciones inafectas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '625.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '215.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '48.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '74.07']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'SON OCHOCIENTOS CUARENTA CON 00/100']);
      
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

  public function f67()
  { 
    $serieNroDoc = 'BB12-05';

    $factura = new Facturial\Invoice\DOCBoleta();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '200.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '20',
                                       'producto_codigo' => 'CF784',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '10.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '10.00'    , //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '200.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '3225.42']);*/
    
    //Total valor de venta - operaciones inafectas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1002',
                                       'tributo_monto' => '529.66']);*/
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '200.00']);
    
    //Total valor de venta - operaciones gratuitas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1004',
                                       'tributo_monto' => '48.00']);*/
    
    //Total Descuentos
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1005',
                                       'tributo_monto' => '74.07']);*/
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'SON DOCIENTOS CON 00/100']);
      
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

  //Notas de credito
  public function f68()
  {
    $serieNroDoc = 'BB12-01';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '48.00',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB12-01',
                                             'documento_descripcion' => 'Unidades defectuosas']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '2',
                                       'producto_codigo' => 'DS254',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '24.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '24.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '48.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '48.00']);
    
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

  public function f69()
  {
    $serieNroDoc = 'BB12-02';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '225.00',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB12-04',
                                             'documento_descripcion' => 'Unidades defectuosas']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '25',
                                       'producto_codigo' => 'FV236',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '9.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '9.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '225.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '225.00']);
    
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

  public function f70()
  {
    $serieNroDoc = 'BB12-03';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '20.00',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB12-05',
                                             'documento_descripcion' => 'Unidades defectuosas']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '2',
                                       'producto_codigo' => 'CF784',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'PEN',
                                       'valor_unitario' => '10.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '10.00'    , //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '20.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '20.00']);
    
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

  //Notas de debito
  public function f71()
  {
    $serieNroDoc = 'BB12-01';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '158.80',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB12-01',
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
                                       'valor_unitario' => '158.80', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '158.80'    , //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '158.80', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '0.00']);
    
    //Total valor de venta - operaciones exoneradas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '158.80']);
    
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

  public function f72()
  {
    $serieNroDoc = 'BB12-02';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '31.25',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB12-04',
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
                                       'valor_unitario' => '31.25', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '31.25'    , //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '31.25', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '31.25']);
    
    //Total valor de venta - operaciones exoneradas
    /*$factura->setDocumentoOtroTributo(['moneda_codigo' => 'PEN',
                                       'tributo_codigo' => '1003',
                                       'tributo_monto' => '158.80']);*/
    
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

  public function f73()
  {
    $serieNroDoc = 'BB12-03';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'PEN',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '12.00',
                            'referencia' => ['documento_tipo' => '03', //cuando es Boleta
                                             'documento_nro' => 'BB12-05',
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
                                       'valor_unitario' => '12.00', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '12.00'    , //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '12.00', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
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
                                       'tributo_monto' => '12.00']);
    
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