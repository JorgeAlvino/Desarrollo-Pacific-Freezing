
<?php

require 'vendor/autoload.php';

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

use ForceUTF8\Encoding;

regCronLog('Inició', 'syncArticuloNuevo');

//sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

xlog('start');

foreach ($rsEmpresas as $rsEmpresa) {
	
	//-------------------------------Familia Articulo---------------------------------------------------------------//
	$arArticuloEmpresaFamilia = [];
	$tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
    $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id']); 
    $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getAll($listDatos);
    
    foreach($rsArticuloFamiliaEmpresa as $rsArticuloFamiliaEmp)
    {
    	$arArticuloEmpresaFamilia[$rsArticuloFamiliaEmp['afa_id']] = $rsArticuloFamiliaEmp['afa_codigo'];
    }
    
    xlog('rsArticuloFamiliaEmpresa cargados',$rsEmpresa['emp_id']);
    //--------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Linea Articulo-----------------------------------------------------------------//
    $arArticuloEmpresaLinea = [];
    $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
    $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id']);
	$rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getAll($listDatos);
	
	foreach($rsArticuloLineaEmpresa as $rsArticuloLineaEmp)
	{
		$arArticuloEmpresaLinea[$rsArticuloLineaEmp['ali_id']] = $rsArticuloLineaEmp['ali_codigo'];
	}
	
	xlog('rsArticuloLineaEmpresa cargados',$rsEmpresa['emp_id']);
	
    //---------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Grupo Articulo------------------------------------------------------------------//
    $arArticuloEmpresaGrupo = [];
    $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();
	$listDatos = array('age_emp_id' => $rsEmpresa['emp_id']);
	$rsArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->getAll($listDatos);
	
	foreach($rsArticuloGrupoEmpresa as $rsArticuloGrupoEmp)
	{
		$arArticuloEmpresaGrupo[$rsArticuloGrupoEmp['agr_id']] = $rsArticuloGrupoEmp['agr_codigo'];
	}
	
	xlog('rsArticuloGrupoEmpresa cargados',$rsEmpresa['emp_id']);
    //----------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Categoria Articulo---------------------------------------------------------------//
    $arArticuloEmpresaCategoria = [];
    $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();
	$listDatos = array('ace_emp_id' => $rsEmpresa['emp_id']);
	$rsArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->getAll($listDatos);
	
	foreach($rsArticuloCategoriaEmpresa as $rsArticuloCategoriaEmp)
	{
		$arArticuloEmpresaCategoria[$rsArticuloCategoriaEmp['aca_id']] = $rsArticuloCategoriaEmp['aca_codigo'];
	}
	
	xlog('rsArticuloCategoriaEmpresa cargados',$rsEmpresa['emp_id']);
    //----------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Medida Articulo------------------------------------------------------------------//
    $arArticuloEmpresaMedida = [];
    $tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
	$listDatos = array('une_emp_id' => $rsEmpresa['emp_id']);
	$rsUnidadMedidaEmpresa = $tblUnidadMedidaEmpresa->getAll($listDatos);
	
	foreach($rsUnidadMedidaEmpresa as $rsUnidadMedidaEmp)
	{
		$arArticuloEmpresaMedida[$rsUnidadMedidaEmp['unm_id']] = $rsUnidadMedidaEmp['unm_codigo'];
	}
	
	xlog('rsUnidadMedidaEmpresa cargados',$rsEmpresa['emp_id']);
    //----------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Tipo Articulo--------------------------------------------------------------------//
    $arArticuloEmpresaTipo = [];
    $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();
	$listDatos = array('ate_emp_id' => $rsEmpresa['emp_id']);
	$rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getAll($listDatos);
	
	foreach($rsArticuloTipoEmpresa as $rsArticuloTipoEmp)
	{
		$arArticuloEmpresaTipo[$rsArticuloTipoEmp['ati_id']] = $rsArticuloTipoEmp['ati_codigo'];
	}
	
	xlog('rsArticuloTipoEmpresa cargados',$rsEmpresa['emp_id']);
    //----------------------------------------------------------------------------------------------------------------//
    
    $rsSqlArticulos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART');
    
    foreach ($rsSqlArticulos as $rsSqlArticulo) {
    	
    //-------------------------------Familia Articulo----------------------------------------------------------------//
     	$claveArticuloEmpresaFamilia = array_search( Encoding::fixUTF8($rsSqlArticulo['AFAMILIA']), $arArticuloEmpresaFamilia) ?: 0;
    //---------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Linea Articulo------------------------------------------------------------------//
		$claveArticuloEmpresaLinea = array_search( Encoding::fixUTF8($rsSqlArticulo['AMODELO']), $arArticuloEmpresaLinea) ?: 0;
    //---------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Grupo Articulo------------------------------------------------------------------//
    	$claveArticuloEmpresaGrupo = array_search( Encoding::fixUTF8($rsSqlArticulo['ACODIGO']), $arArticuloEmpresaGrupo) ?: 0;
    //---------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Categoria Articulo--------------------------------------------------------------//
    	$claveArticuloEmpresaCategoria = array_search( Encoding::fixUTF8($rsSqlArticulo['AMARCA']), $arArticuloEmpresaCategoria) ?: 0;
    //---------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Medida Articulo-----------------------------------------------------------------//
    	$claveArticuloEmpresaMedida = array_search( Encoding::fixUTF8($rsSqlArticulo['AUNIDAD']), $arArticuloEmpresaMedida) ?: 0;
    //---------------------------------------------------------------------------------------------------------------//
    
    //-------------------------------Tipo Articulo-------------------------------------------------------------------//
    	$claveArticuloEmpresaTipo = array_search( Encoding::fixUTF8($rsSqlArticulo['ATIPO']), $arArticuloEmpresaTipo) ?: 0;
    //---------------------------------------------------------------------------------------------------------------//

		if ($claveArticuloEmpresaFamilia !== FALSE && $claveArticuloEmpresaLinea !== FALSE && $claveArticuloEmpresaGrupo !== FALSE && $claveArticuloEmpresaCategoria !== FALSE && $claveArticuloEmpresaMedida !== FALSE && $claveArticuloEmpresaTipo !== FALSE) 
		{
			
			 $tblArticulo = new Articulos_Ds_Articulo();
			 
			 $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();
			 
			 $listDatos = array(
                        'art_ati_id' => $claveArticuloEmpresaTipo,
                        'art_afa_id' => $claveArticuloEmpresaFamilia,
                        'art_aca_id' => $claveArticuloEmpresaCategoria,
                        'art_ali_id' => $claveArticuloEmpresaLinea,
                        'art_agr_id' => $claveArticuloEmpresaGrupo,
                        'art_unm_id' => $claveArticuloEmpresaMedida,
                        'art_codigo' =>  Encoding::fixUTF8($rsSqlArticulo['ACODIGO'])
                    );

            $rsArticulo = $tblArticulo->getRow($listDatos);
            
//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------            
           	if ($rsArticulo !== FALSE) {
                    	
                    $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);
                        
                    $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);
                    
                        
                    if (!$rsArticuloEmpresa) {
                    	
                        $aliasArticulo = '';

                            if (Encoding::fixUTF8(trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']))) != trim($rsArticulo['art_nombre'])) {
                                $aliasArticulo = Encoding::fixUTF8(trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])));
                            }

                            $datosArticuloEmpresa = array(
                                'are_emp_id'    => $rsEmpresa['emp_id'],
                                'are_art_id'    => $rsArticulo['art_id'],
                                'are_alias'     => $aliasArticulo
                            );
        					
        					
                            $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                            
                            xlog($aliasArticulo, 'Alias insertado');
                            
                        }else{
                        	
                            $datosArticuloEmpresa = array(
                                'are_alias'     => Encoding::fixUTF8(trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])))
                            );
                           
                            $tblArticuloEmpresa->update($datosArticuloEmpresa, array('conditions' => 'are_id = ?', 'bind' => array($rsArticuloEmpresa['are_id'])));
                            
                            xlog(trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),'Alias actualizado');
                 
                        }
                        
                        $tblArticulo->update(['art_nombre' => Encoding::fixUTF8(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),'art_estado'=> 1], array('conditions' => 'art_id = ?', 'bind' => array($rsArticulo['art_id'])));
                        
                        xlog($rsSqlArticulo['ADESCRI'], 'Articulo actualizado');
                        
                        
                }else{
                	
                		$tblMoneda = new Main_Ds_Moneda();
					    $listDatos = array('mon_codigo' => Encoding::fixUTF8($rsSqlArticulo['ACODMON']));
					    $rsMoneda = $tblMoneda->getRow($listDatos);
					                	
	                	if (Encoding::fixUTF8($rsSqlArticulo['AFECVEN']) != '') {
	                        $fechaVencimiento = new DateTime($rsSqlArticulo['AFECVEN']);
	
	                        $fechaVencimientoFormat = $fechaVencimiento->format('Y-m-d');
	                    } else {
	                        $fechaVencimientoFormat = NULL;
	                    }
	
	                    if (Encoding::fixUTF8($rsSqlArticulo['ACODPRO']) != '') {
	                        $tblProveedor = new Main_Ds_Proveedor();
	
	                        $listDatos = array('prv_codigo');
	
	                        $rsProveedor = $tblProveedor->getRow($listDatos);
	
	                        $idProveedor = $rsProveedor['prv_id'];
	                    } else {
	                        $idProveedor = NULL;
	                    }
                	
                        $fechaRegistro = new DateTime();

                        $datosArticulo = array(
                            'art_ati_id'            => $claveArticuloEmpresaTipo,
                            'art_afa_id'            => $claveArticuloEmpresaFamilia,
                            'art_aca_id'            => $claveArticuloEmpresaCategoria,
                            'art_ali_id'            => $claveArticuloEmpresaLinea,
                            'art_agr_id'            => $claveArticuloEmpresaGrupo,
                            'art_unm_id'            => $claveArticuloEmpresaMedida,
                            'art_mon_id'            => $rsMoneda['mon_id'],
                            'art_prv_id'            => $idProveedor,
                            'art_codigo'            => Encoding::fixUTF8($rsSqlArticulo['ACODIGO']),
                            'art_nombre'            => Encoding::fixUTF8(trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']))),
                            'art_precio'            => Encoding::fixUTF8($rsSqlArticulo['APRECIO']),
                            'art_descuento'         => Encoding::fixUTF8($rsSqlArticulo['ADESCTO']),
                            'art_precio_compra'     => Encoding::fixUTF8($rsSqlArticulo['APRECOM']),
                            'art_fecha_vencimiento' => $fechaVencimientoFormat,
                            'art_estado'            => 1,
                            'art_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                            'art_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        );

                        $idArticulo = $tblArticulo->insert($datosArticulo);
                        
                        xlog($rsSqlArticulo['ACODIGO'],'Articulo creado');

                        if ($idArticulo !== FALSE) {
                            $datosArticuloEmpresa = array(
                                'are_emp_id' => $rsEmpresa['emp_id'],
                                'are_art_id' => $idArticulo,
                            );
                            
                            
                            $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                            
                            xlog($rsSqlArticulo['ACODIGO'],'Articulo empresa creado');
                        }

                        //var_dump($idArticulo);
                }

//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			
		}else{
			
			xlog($rsSqlArticulo['ACODIGO'],'No procesado');
			
		}
		
		
    }
  	
}

regCronLog('Finalizó', 'syncArticuloNuevo');
