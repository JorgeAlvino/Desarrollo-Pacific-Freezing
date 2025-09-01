#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticuloStock');

//Sincronizar los datos ded la tabla *BDCOMUN.STKART del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlStocks = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART');

        if (count($rsSqlStocks)) {
            foreach ($rsSqlStocks as $rsSqlStock) {
            	
                $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

                $tblArticuloStock = new Articulos_Ds_ArticuloStock();

                $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();
                
                $tblArticulo = new Articulos_Ds_Articulo();

                $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

                $rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

                if ($rsEmpresaOrganizancion !== FALSE) {
                	
                	$rsArticulo = $tblArticulo->getRow(['art_codigo' => trim($rsSqlStock['STCODIGO']), 'art_estado' => 1 ]);
   
                    $listDatos = array('are_art_id' => $rsArticulo['art_id'], 'are_emp_id' => $rsEmpresa['emp_id']);

                    $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

                    if ($rsArticuloEmpresa !== FALSE) {
                    	
                        $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsArticulo['art_codigo']);

                        $rsArticuloStocks = $tblArticuloStock->getAll($listDatos);
                        
                        foreach($rsArticuloStocks as $rsArticuloStock){
                        	
                        	if($rsArticuloStock['ars_art_id'] != $rsArticulo['art_id']){
                        		
                        		R::update(TBL_ARTICULO_STOCK, ['ars_inactivo' => 1], 'ars_id', $rsArticuloStock['ars_id']);	
                        		
                        	}else{
                        		
                        		R::update(TBL_ARTICULO_STOCK, ['ars_inactivo' => 0], 'ars_id', $rsArticuloStock['ars_id']);	
                        		
                        	}
                        	
                        }
                        
                    	$listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_id' => $rsArticulo['art_id'], 'ars_inactivo' => 0);
                    	
                        $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                        if ($rsArticuloStock !== FALSE) {
                            // verificar los stocks de cada item
                            $datosArticuloStock = array(
                                'ars_disponible' => $rsSqlStock['STSKDIS'],
                                'ars_precio' => ($rsSqlStock['STKPREPRO'] == '') ? NULL : $rsSqlStock['STKPREPRO'],
                                'ars_ultimo' => $rsSqlStock['STKPREULT']
                            );

                            $respuesta = $tblArticuloStock->update($datosArticuloStock, array('conditions' => 'ars_id = ?', 'bind' => array($rsArticuloStock['ars_id'])));

                            if ($respuesta) {
                                var_dump($rsArticuloStock['ars_id']);
                                var_dump($rsSqlStock['STKPREPRO']);
                            }
                        } else {
                            $datosArticuloStock = array(
                                'ars_emp_id' => $rsEmpresa['emp_id'],
                                'ars_art_id' => $rsArticuloEmpresa['are_art_id'],
                                'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                'ars_disponible' => $rsSqlStock['STSKDIS'],
                                'ars_precio' => ($rsSqlStock['STKPREPRO'] == '') ? NULL : $rsSqlStock['STKPREPRO'],
                                'ars_ultimo' => $rsSqlStock['STKPREULT'],
                                'ars_precio_venta' => (end($rsArticuloStocks)['ars_precio_venta'] == '') ?  NULL :  end($rsArticuloStocks)['ars_precio_venta']
                            );

                            $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);

                            var_dump($idArticuloStock);
                        }
                    }
            	}
            }
        }
    }
}

regCronLog('Finalizó', 'syncArticuloStock');
