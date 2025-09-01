<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticulo');

//sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

foreach ($rsEmpresas as $rsEmpresa) {
	
	$tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
    $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id']);  //26
    $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getAll($listDatos);
    
    foreach($rsArticuloFamiliaEmpresa as $rsArticuloFamiliaEmP)
    {
    	
    	$arArticulEmpresaFamilia[$rsEmpresa->emp_id][$rsArticuloFamiliaEmP['afa_codigo']] = $rsArticuloFamiliaEmP;
    	
    }
	
}



if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlArticulos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART');

        if (count($rsSqlArticulos) > 0) {
            foreach ($rsSqlArticulos as $rsSqlArticulo) {
            	
            	/*
                $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
                $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);  //26
                $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
                if ($rsArticuloFamiliaEmpresa === FALSE) {
                    $rsArticuloFamiliaEmpresa['afa_id'] = 0;
                }
                
                
                

                $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
                $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);  //219
                $rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);
                if ($rsArticuloLineaEmpresa === FALSE) {
                    $rsArticuloLineaEmpresa['ali_id'] = 0;
                }

                $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();
                $listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'agr_codigo' => $rsSqlArticulo['AGRUPO']);
                $rsArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->getRow($listDatos);
                if ($rsArticuloGrupoEmpresa === FALSE) {
                    $rsArticuloGrupoEmpresa['agr_id'] = 0;
                }

                $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();
                $listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'aca_codigo' => $rsSqlArticulo['AMARCA']);
                $rsArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->getRow($listDatos);
                if ($rsArticuloCategoriaEmpresa === FALSE) {
                    $rsArticuloCategoriaEmpresa['aca_id'] = 0;
                }

                $tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
                $listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlArticulo['AUNIDAD']);
                $rsUnidadMedidaEmpresa = $tblUnidadMedidaEmpresa->getRow($listDatos);
                if ($rsUnidadMedidaEmpresa === FALSE) {
                    $rsUnidadMedidaEmpresa['unm_id'] = 0;
                }

                $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();
                $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlArticulo['ATIPO']);
                $rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);
                if ($rsArticuloTipoEmpresa === FALSE) {
                    $rsArticuloTipoEmpresa['ati_id'] = 0;
                }
                */

                $tblMoneda = new Main_Ds_Moneda();
                $listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
                $rsMoneda = $tblMoneda->getRow($listDatos);
                
                if (isset($arArticulEmpresaFamilia[$rsEmpresa->emp_id][$rsSqlArticulo['AFAMILIA']]) !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
                	

                //if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
                    if ($rsSqlArticulo['AFECVEN'] != '') {
                        $fechaVencimiento = new DateTime($rsSqlArticulo['AFECVEN']);

                        $fechaVencimientoFormat = $fechaVencimiento->format('Y-m-d');
                    } else {
                        $fechaVencimientoFormat = NULL;
                    }

                    if ($rsSqlArticulo['ACODPRO'] != '') {
                        $tblProveedor = new Main_Ds_Proveedor();

                        $listDatos = array('prv_codigo');

                        $rsProveedor = $tblProveedor->getRow($listDatos);

                        $idProveedor = $rsProveedor['prv_id'];
                    } else {
                        $idProveedor = NULL;
                    }

                    $tblArticulo = new Articulos_Ds_Articulo();

                    $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                    $listDatos = array(
                        'art_ati_id' => $rsArticuloTipoEmpresa['ati_id'],
                        'art_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                        'art_aca_id' => $rsArticuloCategoriaEmpresa['aca_id'],
                        'art_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                        'art_agr_id' => $rsArticuloGrupoEmpresa['agr_id'],
                        'art_unm_id' => $rsUnidadMedidaEmpresa['unm_id'],
                        'art_codigo' => $rsSqlArticulo['ACODIGO']
                    );

                    $rsArticulo = $tblArticulo->getRow($listDatos);

                    if ($rsArticulo !== FALSE) {
                    	
                    	/*
                        $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);

                        if (!$tblArticuloEmpresa->rowExists($listDatos)) {
                            $aliasArticulo = '';

                            if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
                                $aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
                            }

                            $datosArticuloEmpresa = array(
                                'are_emp_id'    => $rsEmpresa['emp_id'],
                                'are_art_id'    => $rsArticulo['art_id'],
                                'are_alias'     => $aliasArticulo
                            );

                            $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                        }

                        $tblArticulo->update(['art_nombre' => bmgIsoToUtf($rsSqlArticulo['ADESCRI'])], array('conditions' => 'art_id = ?', 'bind' => array($rsArticulo['art_id'])));
                        */
                        
                        $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);
                        
                        $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);
                        
                        if (!$rsArticuloEmpresa) {
                            $aliasArticulo = '';

                            if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
                                $aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
                            }

                            $datosArticuloEmpresa = array(
                                'are_emp_id'    => $rsEmpresa['emp_id'],
                                'are_art_id'    => $rsArticulo['art_id'],
                                'are_alias'     => $aliasArticulo
                            );
        					
        					
                            $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                        }else{
                        	
                            $datosArticuloEmpresa = array(
                                'are_alias'     => trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']))
                            );
                            
                            
                            $tblArticuloEmpresa->update($datosArticuloEmpresa, array('conditions' => 'are_id = ?', 'bind' => array($rsArticuloEmpresa['are_id'])));
                        	
                        }
                        
                        
                        $tblArticulo->update(['art_nombre' => bmgIsoToUtf($rsSqlArticulo['ADESCRI']),'art_estado'=> 1], array('conditions' => 'art_id = ?', 'bind' => array($rsArticulo['art_id'])));
                        
                    } else {
                        $fechaRegistro = new DateTime();

                        $datosArticulo = array(
                            'art_ati_id'            => $rsArticuloTipoEmpresa['ati_id'],
                            'art_afa_id'            => $rsArticuloFamiliaEmpresa['afa_id'],
                            'art_aca_id'            => $rsArticuloCategoriaEmpresa['aca_id'],
                            'art_ali_id'            => $rsArticuloLineaEmpresa['ali_id'],
                            'art_agr_id'            => $rsArticuloGrupoEmpresa['agr_id'],
                            'art_unm_id'            => $rsUnidadMedidaEmpresa['unm_id'],
                            'art_mon_id'            => $rsMoneda['mon_id'],
                            'art_prv_id'            => $idProveedor,
                            'art_codigo'            => $rsSqlArticulo['ACODIGO'],
                            'art_nombre'            => trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),
                            'art_precio'            => $rsSqlArticulo['APRECIO'],
                            'art_descuento'         => $rsSqlArticulo['ADESCTO'],
                            'art_precio_compra'     => $rsSqlArticulo['APRECOM'],
                            'art_fecha_vencimiento' => $fechaVencimientoFormat,
                            'art_estado'            => 1,
                            'art_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                            'art_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        );

                        $idArticulo = $tblArticulo->insert($datosArticulo);

                        if ($idArticulo !== FALSE) {
                            $datosArticuloEmpresa = array(
                                'are_emp_id' => $rsEmpresa['emp_id'],
                                'are_art_id' => $idArticulo,
                            );

                            $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                        }

                        var_dump($idArticulo);
                    }
                }
            }
        }
    }
}

regCronLog('Finalizó', 'syncArticulo');
