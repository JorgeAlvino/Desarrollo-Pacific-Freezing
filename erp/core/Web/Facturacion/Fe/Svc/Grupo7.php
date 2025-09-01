<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';


//GRUPO 7 OPERACIONES CON OTRO TIPO DE MONEDA

class Facturacion_Fe_Svc_Grupo7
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

  public function f49()
  {
    $serieNroDoc = 'FF50-01';

    $factura = new Facturial\Invoice\DOCFactura();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'USD',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '14271.00']);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '74',
                                       'producto_codigo' => 'FX587',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '82.20', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '97.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '6083.05', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '1094.95', //valor de 18% del valor de venta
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
                                       'cantidad' => '45',
                                       'producto_codigo' => 'FX365',
                                       'producto_descripcion' => 'Descripción del artículo 2',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '38.14', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '45.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1716.10', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '308.90', //valor de 18% del valor de venta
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
                                       'cantidad' => '25',
                                       'producto_codigo' => 'FX147',
                                       'producto_descripcion' => 'Descripción del artículo 3',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '47.46', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '56.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1186.44', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '213.56', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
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
                                       'cantidad' => '64',
                                       'producto_codigo' => 'FX951',
                                       'producto_descripcion' => 'Descripción del artículo 4',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '29.66', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '35.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1898.31', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '341.69', //valor de 18% del valor de venta
                                       'igv_afectacion_codigo' => '10', //Afectación al IGV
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
                                       'cantidad' => '34',
                                       'producto_codigo' => 'FX753',
                                       'producto_descripcion' => 'Descripción del artículo 5',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '35.59', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '42.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '1210.17', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '217.83', //valor de 18% del valor de venta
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
                                   'valor' => '2176.93']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '12094.07']);
    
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
    
    $factura->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
                                       'leyenda_descripcion' => 'CATORCE MIL DOCIENTOS SETENTA Y UNO CON 00/100']);
    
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
  public function f50()
  {
    $serieNroDoc = 'FF50-01';

    $factura = new Facturial\Invoice\DOCNotaCredito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'USD',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '388.00',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF50-01',
                                             'documento_descripcion' => 'Unidades defectuosas, devolución']
                           ]);
    
    $factura->setEmisor($this->emisor);
    
    $factura->setCliente($this->cliente);
    
    $factura->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'unidad_medida' => 'NIU',
                                       'cantidad' => '4',
                                       'producto_codigo' => 'FX587',
                                       'producto_descripcion' => 'Descripción del artículo 1',
                                       'moneda_codigo' => 'USD',
                                       'valor_unitario' => '82.20', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '97.00', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '328.81', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '59.19', //valor de 18% del valor de venta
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
                                   'valor' => '59.19']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '328.81']);
    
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
  public function f51()
  {
    $serieNroDoc = 'FF50-01';

    $factura = new Facturial\Invoice\DOCNotaDedito();

    $factura->setDocumento(['fecha_emision' => '2017-03-20',
                            'moneda_codigo' => 'USD',
                            'documento_nro' => $serieNroDoc,
                            'importe_total_venta' => '428.13',
                            'referencia' => ['documento_tipo' => '01', //cuando es factura
                                             'documento_nro' => 'FF50-01',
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
                                       'valor_unitario' => '362.82', //Valor del item sin incluir ningun tipo de tributo ni cargos globales
                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT
                                       'precio_venta' => '428.13', //valor total del item incluidos los tributos y/o descuentos por item
                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
                                       'valor_venta' => '362.82', //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
                                       'igv_valor' => '65.31', //valor de 18% del valor de venta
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
                                   'valor' => '65.31']);
    
    //Total valor de venta - operaciones gravadas
    $factura->setDocumentoOtroTributo(['moneda_codigo' => 'USD',
                                       'tributo_codigo' => '1001',
                                       'tributo_monto' => '362.82']);
    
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