<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

//GRUPO 12 VENTAS CON OTRO TIPO MONEDA

class Facturacion_Fe_Svc_Grupo13
{
  private $nroRuc = '20305673669';

  private $certPrivate = DOC_ROOT.DS.'cert'.DS.'Certificado_Sunat_PFX_Pacific.Freezing.Company.pfx';

  private $esPfx = true;

  private $passPfx = 'IUY7654RFGV';

  private $emisor = ['razon_social' => ['id' => '6',
                                        'ruc' => '20305673669',
                                        'nombre' => 'PACIFIC FREEZING COMPANY S.A.C.']];

  private $dirFactura = DATA_DIR.DS.'tmp'.DS.'facturas';

  public function doIt()
  {
    $prm = bmgPrm(3);
    
    $this->$prm();
    
    //echo $prm;
  }

  public function f99() // resumen diarios de boletas venta  
  {
    $serieNroDoc = '20170320-00002'; //RC-YYYYMMDD-00000

    $resumen = new Facturial\Invoice\DOCResumenDiarioBoleta();

    $resumen->setDocumento(['fecha_emision' => '2017-03-20',
                            'fecha_generacion' => '2017-03-19',
                            'documento_nro' => 'RC-' . $serieNroDoc]);
    
    $resumen->setEmisor($this->emisor);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'documento_tipo' => '03',
                                       'documento_serie' => 'BA98',
                                       'documento_rango_incio' => '456',
                                       'documento_rango_fin' => '764',
                                       'moneda_codigo' => 'PEN',
                                       'total_ventas' => [
                                                            ['codigo' => '01', //op. gravadas
                                                             'monto' => '98232.00'
                                                            ],
                                                            ['codigo' => '02',//op. exoneradas
                                                             'monto' => '0.00'
                                                            ],
                                                            ['codigo' => '03',//op. inafectas
                                                             'monto' => '232.00'
                                                            ]
                                                         ],
                                       'tributos' => [
                                                        ['codigo' => '2000',
                                                         'nombre' => 'ISC',
                                                         'internacional' => 'EXC',
                                                         'monto' => '0.00'
                                                        ],
                                                        ['codigo' => '1000',
                                                         'nombre' => 'IGV',
                                                         'internacional' => 'VAT',
                                                         'monto' => '17681.76'
                                                        ],
                                                        ['codigo' => '9999',
                                                         'nombre' => 'OTROS',
                                                         'internacional' => 'OTH',
                                                         'monto' => '1200.00'
                                                        ]
                                                     ],
                                       'total_otros_cargos' => '5.00',
                                       'total_importe' => '117350.76'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '2',
                                       'documento_tipo' => '03',
                                       'documento_serie' => 'BC23',
                                       'documento_rango_incio' => '789',
                                       'documento_rango_fin' => '932',
                                       'moneda_codigo' => 'PEN',
                                       'total_ventas' => [
                                                            ['codigo' => '01', //op. gravadas
                                                             'monto' => '78223.00'
                                                            ],
                                                            ['codigo' => '02',//op. exoneradas
                                                             'monto' => '24423.00'
                                                            ],
                                                            ['codigo' => '03',//op. inafectas
                                                             'monto' => '0.00'
                                                            ]
                                                         ],
                                       'tributos' => [
                                                        ['codigo' => '2000',
                                                         'nombre' => 'ISC',
                                                         'internacional' => 'EXC',
                                                         'monto' => '0.00'
                                                        ],
                                                        ['codigo' => '1000',
                                                         'nombre' => 'IGV',
                                                         'internacional' => 'VAT',
                                                         'monto' => '14080.14'
                                                        ],
                                                        ['codigo' => '9999',
                                                         'nombre' => 'OTROS',
                                                         'internacional' => 'OTH',
                                                         'monto' => ''
                                                        ]
                                                     ],
                                       'total_otros_cargos' => '0.00',
                                       'total_importe' => '116726.14'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '3',
                                       'documento_tipo' => '07',
                                       'documento_serie' => 'BC11',
                                       'documento_rango_incio' => '23',
                                       'documento_rango_fin' => '89',
                                       'moneda_codigo' => 'PEN',
                                       'total_ventas' => [
                                                            ['codigo' => '01', //op. gravadas
                                                             'monto' => '23223.00'
                                                            ],
                                                            ['codigo' => '02',//op. exoneradas
                                                             'monto' => '0.00'
                                                            ],
                                                            ['codigo' => '03',//op. inafectas
                                                             'monto' => '0.00'
                                                            ]
                                                         ],
                                       'tributos' => [
                                                        ['codigo' => '2000',
                                                         'nombre' => 'ISC',
                                                         'internacional' => 'EXC',
                                                         'monto' => '0.00'
                                                        ],
                                                        ['codigo' => '1000',
                                                         'nombre' => 'IGV',
                                                         'internacional' => 'VAT',
                                                         'monto' => '4180.14'
                                                        ],
                                                        ['codigo' => '9999',
                                                         'nombre' => 'OTROS',
                                                         'internacional' => 'OTH',
                                                         'monto' => ''
                                                        ]
                                                     ],
                                       'total_otros_cargos' => '0.00',
                                       'total_importe' => '27403.14'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '4',
                                       'documento_tipo' => '03',
                                       'documento_serie' => 'BD21',
                                       'documento_rango_incio' => '12',
                                       'documento_rango_fin' => '230',
                                       'moneda_codigo' => 'PEN',
                                       'total_ventas' => [
                                                            ['codigo' => '01', //op. gravadas
                                                             'monto' => '71242.00'
                                                            ],
                                                            ['codigo' => '02',//op. exoneradas
                                                             'monto' => '78829.00'
                                                            ],
                                                            ['codigo' => '03',//op. inafectas
                                                             'monto' => '5103.00'
                                                            ]
                                                         ],
                                       'tributos' => [
                                                        ['codigo' => '2000',
                                                         'nombre' => 'ISC',
                                                         'internacional' => 'EXC',
                                                         'monto' => '2342.00'
                                                        ],
                                                        ['codigo' => '1000',
                                                         'nombre' => 'IGV',
                                                         'internacional' => 'VAT',
                                                         'monto' => '12823.56'
                                                        ],
                                                        ['codigo' => '9999',
                                                         'nombre' => 'OTROS',
                                                         'internacional' => 'OTH',
                                                         'monto' => ''
                                                        ]
                                                     ],
                                       'total_otros_cargos' => '345.00',
                                       'total_importe' => '170684.56'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '5',
                                       'documento_tipo' => '08',
                                       'documento_serie' => 'B234',
                                       'documento_rango_incio' => '902',
                                       'documento_rango_fin' => '1459',
                                       'moneda_codigo' => 'PEN',
                                       'total_ventas' => [
                                                            ['codigo' => '01', //op. gravadas
                                                             'monto' => '64434.00'
                                                            ],
                                                            ['codigo' => '02',//op. exoneradas
                                                             'monto' => '0.00'
                                                            ],
                                                            ['codigo' => '03',//op. inafectas
                                                             'monto' => '12567.95'
                                                            ]
                                                         ],
                                       'tributos' => [
                                                        ['codigo' => '2000',
                                                         'nombre' => 'ISC',
                                                         'internacional' => 'EXC',
                                                         'monto' => '0.00'
                                                        ],
                                                        ['codigo' => '1000',
                                                         'nombre' => 'IGV',
                                                         'internacional' => 'VAT',
                                                         'monto' => '11598.12'
                                                        ],
                                                        ['codigo' => '9999',
                                                         'nombre' => 'OTROS',
                                                         'internacional' => 'OTH',
                                                         'monto' => ''
                                                        ]
                                                     ],
                                       'total_otros_cargos' => '0.00',
                                       'total_importe' => '88600.07'
                                       ]);
      
    $strXML = $resumen->getXML();
    //print_r($resumen->getErrores());
    //echo $strXML; exit();

    $datos = ['url_private_key' => $this->certPrivate,
              'url_public_key'  => $this->certPublic,
              'es_pfx'          => $this->esPfx,
              'pass_pfx'        => $this->passPfx,
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-RC-'.$serieNroDoc,
              'nivel'           => 0,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);
  }

  public function f100() //comunicacion de baja
  { 
    $serieNroDoc = '20170320-00001'; //RA-YYYYMMDD-00000

    $resumen = new Facturial\Invoice\DOCComunicacionBaja();

    $resumen->setDocumento(['fecha_emision' => '2017-03-20',
                            'fecha_generacion' => '2017-03-19',
                            'documento_nro' => 'RA-' . $serieNroDoc]);
    
    $resumen->setEmisor($this->emisor);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '1',
                                       'documento_tipo' => '01',
                                       'documento_serie' => 'FF11',
                                       'documento_numero' => '06',
                                       'documento_descripcion' => 'ANULACIONDE LA FACTURA 6'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '2',
                                       'documento_tipo' => '01',
                                       'documento_serie' => 'FF11',
                                       'documento_numero' => '07',
                                       'documento_descripcion' => 'ANULACIONDE LA FACTURA 7'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '3',
                                       'documento_tipo' => '01',
                                       'documento_serie' => 'FF11',
                                       'documento_numero' => '08',
                                       'documento_descripcion' => 'ANULACIONDE LA FACTURA 8'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '4',
                                       'documento_tipo' => '01',
                                       'documento_serie' => 'FF11',
                                       'documento_numero' => '09',
                                       'documento_descripcion' => 'ANULACIONDE LA FACTURA 9'
                                       ]);
    
    $resumen->setDocumentoDetalleItem(['nro_orden' => '5',
                                       'documento_tipo' => '01',
                                       'documento_serie' => 'FF11',
                                       'documento_numero' => '10',
                                       'documento_descripcion' => 'ANULACIONDE LA FACTURA 10'
                                       ]);
      
    $strXML = $resumen->getXML();
    
    //echo $strXML; exit();

    $datos = ['url_private_key' => $this->certPrivate,
              'url_public_key'  => $this->certPublic,
              'es_pfx'          => $this->esPfx,
              'pass_pfx'        => $this->passPfx,
              'dir_name'        => $this->dirFactura,
              'file_name'       => $this->nroRuc.'-RA-'.$serieNroDoc,
              'nivel'           => 0,
              'str_xml'         => $strXML
             ];
    
    $certificador = new Facturial\Invoice\Certificador($datos);
    
    $result = $certificador->generar();
    
    var_dump($result);
  }

}