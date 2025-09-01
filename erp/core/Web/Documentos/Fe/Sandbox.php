<?php
//require_once('/home/www/erp/core/mssql_pivot.php');
require_once('/home/www/erp/core/mssql_lima.php');
class Documentos_Fe_Sandbox
{

    public function render()
    {
    	$tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
        }
    	
    }

    private function connectionStarSoft()
    {
        $serverConfigMsSql = array(
            'server' => '172.16.1.3',
            'port' => 1433,
            'username' => 'SOPORTE',
            'password' => 'SOPORTE',
            'dbname' => '043BDCOMUN'
        );

        $dbMsSql = new MinMssql($serverConfigMsSql);
        //var_dump($dbMsSql);
        //$sql = "EXEC dbo." . '_MAIN_FETCH_ALL' . " @DB = '" . '042BDCOMUN' . "', @TBL = '" . 'MAEMARCA' . "'";
        //var_dump($sql);
        $sql = 'select * from dbo.MAEMARCA';
        $sql = 'select * from dbo.LINEAS where LIN_CODIGO like \'3333%\'';
        $sql = 'select * from dbo.MAEART where ACODIGO=\'26130101000002\'';
        //$sql = 'select * from dbo.STKART where STCODIGO=\'26020801000011\'';
        $sql = 'select * from dbo.STKART where STCODIGO=\'26130101000001\'';
        //$sql = 'select * from dbo.STKART where STCODIGO like \'26130101%\'';
    	//$sql = 'select * from dbo.STKART';
        //$value = '25010801000014';
        //$sql = "EXEC dbo." . '_MAIN_SELECT_WHERE' . " @DB = '" . '042.BDCOMUN' . "', @TBL = '" . 'STKART' . "', @COLUMN = '" . 'STCODIGO' . "', @VALUE = '" . $value . "'";
        //$rsSqlStocks = getMainSelectWhere('_MAIN_SELECT_WHERE', '042BDCOMUN', 'STKART', 'STCODIGO', $value);
        //$rsSqlStocks = getMainSelectWhere('_MAIN_SELECT_WHERE', '043' . 'BDCOMUN', 'STKART', 'STCODIGO', '26130101000002');
        $rs = $dbMsSql->query($sql);
        echo "<pre>";
        echo var_dump($rs);
        echo "</pre>";
        exit();
    }

    private function test11012022_1()
    {
        exit();
    }

    private function syncArticulo($idEmpresa)
    {
        regCronLog('Inició', 'syncArticulo');

        //sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == $idEmpresa) {
                    $rsSqlArticulos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART');
                    echo count($rsSqlArticulos);exit();
                    if (count($rsSqlArticulos) > 0) {
                        foreach ($rsSqlArticulos as $rsSqlArticulo) {
                            $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
                            $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);
                            $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
                            if ($rsArticuloFamiliaEmpresa === FALSE) {
                                $rsArticuloFamiliaEmpresa['afa_id'] = 0;
                            }

                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
                            $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);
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

                            $tblMoneda = new Main_Ds_Moneda();
                            $listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
                            $rsMoneda = $tblMoneda->getRow($listDatos);

                            /*var_dump($rsArticuloFamiliaEmpresa);
							var_dump($rsArticuloLineaEmpresa);
							var_dump($rsArticuloGrupoEmpresa);
							var_dump($rsArticuloCategoriaEmpresa);
							var_dump($rsUnidadMedidaEmpresa);
							var_dump($rsArticuloTipoEmpresa);
							exit();*/

                            if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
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

                                $listDatos = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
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
                                } else {
                                    $fechaRegistro = new DateTime();

                                    $datosArticulo = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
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

                                    echo $idArticulo;
                                    echo "<br>";
                                }
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticulo');

        exit();
    }

	private function synArticuloStockManual(){
		
		$sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ae' => 'ws_articulo_ws_empresa'))
            ->joinInner(array('ar' => 'ws_articulo'), 'ae.are_art_id=ar.art_id')
            ->where('are_emp_id = ?', 42);

        $sql->prepare();

        $rsPedidoDetalle = $sql->fetchAll();
		foreach($rsPedidoDetalle as $articulo){
			unset($output);
			//echo 'php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php ".$_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen; exit();
			exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $articulo['art_codigo'] . " " . '42' . " " . '216', $output, $status);
			exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $articulo['art_codigo'] . " " . '42' . " " . '235', $output, $status);
			exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $articulo['art_codigo'] . " " . '42' . " " . '236', $output, $status);
		}
		exit();
	}

    private function syncArticuloStock($idEmpresa)
    {
        regCronLog('Inició', 'syncArticuloStock');

        //Sincronizar los datos ded la tabla *BDCOMUN.STKART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == $idEmpresa) {
                    $rsSqlStocks = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART');
                    echo count($rsSqlStocks);
                    exit();
                    if (count($rsSqlStocks)) {
                        foreach ($rsSqlStocks as $rsSqlStock) {
                            $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

                            $tblArticuloStock = new Articulos_Ds_ArticuloStock();

                            $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                            $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

                            $rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

                            if ($rsEmpresaOrganizancion !== FALSE) {
                                $listDatos = array('art_codigo' => trim($rsSqlStock['STCODIGO']), 'are_emp_id' => $rsEmpresa['emp_id']);

                                $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

                                if ($rsArticuloEmpresa !== FALSE) {
                                    $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsSqlStock['STCODIGO']);

                                    $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                                    if ($rsArticuloStock !== FALSE) {
                                        // verificar los stocks de cada item
                                        $datosArticuloStock = array(
                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                            'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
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
                                            'ars_art_id' => $rsArticuloEmpresa['art_id'],
                                            'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                            'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                            'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
                                        );

                                        $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);

                                        var_dump($idArticuloStock);
                                    }
                                }
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloStock');
        exit();
    }

    private function syncArticuloTipoEmpresa()
    {
        regCronLog('Inició', 'syncArticuloTipo');

        //sincronizar los datos de la tabla *BDCOMUN.TIPO_ARTICULO del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == 42) {
                    $rsSqlArticulosTipos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TIPO_ARTICULO');

                    if (count($rsSqlArticulosTipos) > 0) {
                        foreach ($rsSqlArticulosTipos as $rsSqlArticuloTipo) {
                            $tblArticuloTipo = new Articulos_Ds_ArticuloTipo();

                            $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();

                            $listDatos = array('ati_codigo' => $rsSqlArticuloTipo['COD_TIPO']);

                            $rsArticuloTipo = $tblArticuloTipo->getRow($listDatos);

                            if ($rsArticuloTipo !== FALSE) {
                                $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ate_ati_id' => $rsArticuloTipo['ati_id']);

                                if (!$tblArticuloTipoEmpresa->rowExists($listDatos)) {
                                    $aliasTipo = '';

                                    if (trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO'])) != trim($rsArticuloTipo['ati_nombre'])) {
                                        $aliasTipo = trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO']));
                                    }

                                    $datosArticuloTipoEmpresa = array(
                                        'ate_emp_id' => $rsEmpresa['emp_id'],
                                        'ate_ati_id' => $rsArticuloTipo['ati_id'],
                                        'ate_alias' => $aliasTipo
                                    );

                                    $tblArticuloTipoEmpresa->insert($datosArticuloTipoEmpresa);
                                }
                            } else {
                                $datosArticuloTipo = array(
                                    'ati_codigo' => $rsSqlArticuloTipo['COD_TIPO'],
                                    'ati_nombre' => trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO'])),
                                    'ati_estado' => 1
                                );

                                $idArticuloTipo = $tblArticuloTipo->insert($datosArticuloTipo);

                                if ($idArticuloTipo !== FALSE) {
                                    $datosArticuloTipoEmpresa = array(
                                        'ate_emp_id' => $rsEmpresa['emp_id'],
                                        'ate_ati_id' => $idArticuloTipo,
                                    );

                                    $tblArticuloTipoEmpresa->insert($datosArticuloTipoEmpresa);
                                }

                                var_dump($idArticuloTipo);
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloTipo');

        exit();
    }

    private function syncArticuloCategoria()
    {
        regCronLog('Inició', 'syncArticuloCategoria');

        //sincronizar los datos de la tabla *BDCOMUN.MAEMARCA del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == 42) {
                    $rsSqlArticulosCategorias = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEMARCA');
                    echo count($rsSqlArticulosCategorias);
                    exit();
                    if (count($rsSqlArticulosCategorias) > 0) {
                        foreach ($rsSqlArticulosCategorias as $rsSqlArticuloCategoria) {
                            $tblArticuloCategoria = new Articulos_Ds_ArticuloCategoria();

                            $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();

                            $listDatos = array('aca_codigo' => $rsSqlArticuloCategoria['COD_MARCA']);

                            $rsArticuloCategoria = $tblArticuloCategoria->getRow($listDatos);

                            if ($rsArticuloCategoria !== FALSE) {
                                $listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'ace_aca_id' => $rsArticuloCategoria['aca_id']);

                                if (!$tblArticuloCategoriaEmpresa->rowExists($listDatos)) {
                                    $aliasCategoria = '';
                                    //var_dump($rsSqlArticuloCategoria);
                                    if (trim(bmgIsoToUtf($rsSqlArticuloCategoria['DESCRI_MARCA'])) != trim($rsArticuloCategoria['aca_nombre'])) {
                                        $aliasCategoria = trim($rsSqlArticuloCategoria['DESCRI_MARCA']);
                                    }

                                    $datosArticuloCategoriaEmpresa = array(
                                        'ace_emp_id' => $rsEmpresa['emp_id'],
                                        'ace_aca_id' => $rsArticuloCategoria['aca_id'],
                                        'ace_alias' => $aliasCategoria
                                    );

                                    //var_dump($datosArticuloCategoriaEmpresa);

                                    $idArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->insert($datosArticuloCategoriaEmpresa);
                                }
                            } else {
                                $datosArticuloCategoria = array(
                                    'aca_codigo' => $rsSqlArticuloCategoria['COD_MARCA'],
                                    'aca_nombre' => trim(bmgIsoToUtf($rsSqlArticuloCategoria['DESCRI_MARCA'])),
                                    'aca_estado' => 1
                                );

                                $idArticuloCategoria = $tblArticuloCategoria->insert($datosArticuloCategoria);

                                if ($idArticuloCategoria !== FALSE) {
                                    $datosArticuloCategoriaEmpresa = array(
                                        'ace_emp_id' => $rsEmpresa['emp_id'],
                                        'ace_aca_id' => $idArticuloCategoria
                                    );

                                    $idArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->insert($datosArticuloCategoriaEmpresa);
                                }

                                echo $idArticuloCategoria;
                                echo "<br>";
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloCategoria');
        exit();
    }

    private function test09012022()
    {
        $rsSqlAlmacenes = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '043' . 'BDCOMUN', 'TABALM');
        var_dump($rsSqlAlmacenes);
        exit();
    }

    private function test10012022_1()
    {
        regCronLog('Inició', 'syncArticulo');

        //sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $listDatos = array('emp_id' => 43);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                //if($rsEmpresa['emp_id'] == 18)
                //{
                $rsSqlArticulos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART');

                if (count($rsSqlArticulos) > 0) {
                    foreach ($rsSqlArticulos as $rsSqlArticulo) {
                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
                        $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);
                        $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
                        if ($rsArticuloFamiliaEmpresa === FALSE) {
                            $rsArticuloFamiliaEmpresa['afa_id'] = 0;
                        }

                        $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
                        $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);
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

                        $tblMoneda = new Main_Ds_Moneda();
                        $listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
                        $rsMoneda = $tblMoneda->getRow($listDatos);

                        /*var_dump($rsArticuloFamiliaEmpresa);
				var_dump($rsArticuloLineaEmpresa);
				var_dump($rsArticuloGrupoEmpresa);
				var_dump($rsArticuloCategoriaEmpresa);
				var_dump($rsUnidadMedidaEmpresa);
				var_dump($rsArticuloTipoEmpresa);
				exit();*/

                        if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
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

                            $listDatos = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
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
                                $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);

                                if (!$tblArticuloEmpresa->rowExists($listDatos)) {
                                    $aliasArticulo = '';

                                    if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
                                        $aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
                                    }

                                    $datosArticuloEmpresa = array(
                                        'are_emp_id' => $rsEmpresa['emp_id'],
                                        'are_art_id' => $rsArticulo['art_id'],
                                        'are_alias' => $aliasArticulo
                                    );

                                    $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                }
                            } else {
                                $fechaRegistro = new DateTime();

                                $datosArticulo = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
                                    'art_ati_id' => $rsArticuloTipoEmpresa['ati_id'],
                                    'art_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                    'art_aca_id' => $rsArticuloCategoriaEmpresa['aca_id'],
                                    'art_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                                    'art_agr_id' => $rsArticuloGrupoEmpresa['agr_id'],
                                    'art_unm_id' => $rsUnidadMedidaEmpresa['unm_id'],
                                    'art_mon_id' => $rsMoneda['mon_id'],
                                    'art_prv_id' => $idProveedor,
                                    'art_codigo' => $rsSqlArticulo['ACODIGO'],
                                    'art_nombre' => trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),
                                    'art_precio' => $rsSqlArticulo['APRECIO'],
                                    'art_descuento' => $rsSqlArticulo['ADESCTO'],
                                    'art_precio_compra' => $rsSqlArticulo['APRECOM'],
                                    'art_fecha_vencimiento' => $fechaVencimientoFormat,
                                    'art_estado' => 1,
                                    'art_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                    'art_hora_registro' => $fechaRegistro->format('H:i:s'),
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
                //} //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticulo');
    }

    private function test10012022_2()
    {

        regCronLog('Inició', 'syncArticuloStock');

        //Sincronizar los datos ded la tabla *BDCOMUN.STKART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $listDatos = array('emp_id' => 43);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                //if($rsEmpresa['emp_id'] == 11)
                //{
                $rsSqlStocks = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART');

                if (count($rsSqlStocks)) {
                    foreach ($rsSqlStocks as $rsSqlStock) {
                        $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

                        $tblArticuloStock = new Articulos_Ds_ArticuloStock();

                        $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                        $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

                        $rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

                        if ($rsEmpresaOrganizancion !== FALSE) {
                            $listDatos = array('art_codigo' => trim($rsSqlStock['STCODIGO']), 'are_emp_id' => $rsEmpresa['emp_id']);

                            $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

                            if ($rsArticuloEmpresa !== FALSE) {
                                $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsSqlStock['STCODIGO']);

                                $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                                if ($rsArticuloStock !== FALSE) {
                                    // verificar los stocks de cada item
                                    $datosArticuloStock = array(
                                        'ars_disponible' => $rsSqlStock['STSKDIS'],
                                        'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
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
                                        'ars_art_id' => $rsArticuloEmpresa['art_id'],
                                        'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                        'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                        'ars_disponible' => $rsSqlStock['STSKDIS'],
                                        'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
                                        'ars_ultimo' => $rsSqlStock['STKPREULT']
                                    );

                                    $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);

                                    var_dump($idArticuloStock);
                                }
                            }
                        }
                    }
                }
                //} //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloStock');
        exit();
    }
    
    
    private function other(){
    	header('Content-Type: application/json');
        $rsEmpresas = mainGetAll('_MAIN_FETCH_ALL', 'BDWENCO', 'EMPRESA');
        return var_dump($rsEmpresas);
        exit();

        echo "<pre>";
        var_dump($_SESSION);
        echo "</pre>";
        exit();
        $sql = new Fw_Ds_Select;
        $sql->select()
            ->from(array('do' => TBL_DCN_DOCUMENTO), array('dcu_id', 'dcu_estado'))
            ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
            ->where('do.dcu_emp_id = :empresa', array('empresa' => 20), TRUE)
            ->where('do.dcu_loc_id = :localidad', array('localidad' => 1), TRUE)
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE)
            ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => 112), TRUE)
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $sql->prepare();
        $items = $sql->fetchAll();
        $count = 0;
        foreach ($items as $key => $item) {
            if ($item['op_estado'] != null) { //Es documento nuevo
                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $count++;
                }
            } else { //Es documento antiguo
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $count++;
                }
            }
        }

        echo "<pre>";
        //echo var_dump($items);
        echo "</pre>";
        echo $count;
        exit();

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $documentosPendientes = $tblDcnDocumento->getDocumentosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
        echo "<pre>";
        var_dump($documentosPendientes);
        echo "</pre>";
        exit();
        $tblPersona = new Personas_Ds_Persona();
        $rsPersonaTmp = $tblPersona->getPersonaIdToDni("44781227");
        echo "<pre>";
        var_dump($rsPersonaTmp);
        echo "</pre>";
        exit();

        echo 1.1;
        exit();
        $generator = new Picqer\Barcode\BarcodeGeneratorSVG();

        $barcode = $generator->getBarcode('3UQDLNG5GWUAGSU6LPYW', $generator::TYPE_CODE_128, 0.76, 45);
        echo $barcode;
        exit();
        $file = "/home/www/erp/data/documentos/tmp/20600866932-01-F002-00000527.xml";
        $página_inicio = file_get_contents($file);
        echo $página_inicio;
        exit();
        //$img = "/home/www/erp/public/fotocheck/empresas/11.png"; //farms
        //$img = "/home/www/erp/public/fotocheck/empresas/archivo_45332.png"; //new farms
        //$img = "/home/www/erp/public/fotocheck/empresas/19.png"; //mai shi
        //$img = "/home/www/erp/public/fotocheck/empresas/archivo_45333.png"; //new mai shi
        //$img = "/home/www/erp/public/fotocheck/empresas/20.png"; //pfz
        $img = "/home/www/erp/public/fotocheck/empresas/archivo_45334.png"; //new pfz
        $dat = base64_encode(file_get_contents($img));
        $src = 'data:' . mime_content_type($img) . ';base64,' . $dat;
        echo "<img src=\"$src\">";
        exit();
        exit();
        //$ids = array(6782,6781,6780,6514,6513,6512,6496,6403,6360,4575,4461,4460,4345,4344);
        //$ids = array(6859,6856,6667,6544,6520,6500,6432,6431,5453,4751,4667,4666,4664,2737,2736,2735,2734);
        //$ids = array(773,1931,4666,4667,6500,6545,6569,6856,6859);
        $ids = array(3597, 5121, 5343, 5344, 5345, 5395, 5550, 5551, 5552, 2892, 3823, 4318, 4391, 4392, 4394, 4395, 4396, 4397, 4398, 4399, 4400, 4455, 4456, 4457, 5419, 5443, 5548, 5549, 3905, 3919, 3920, 3922, 3925, 3934, 4276, 4277, 4278, 4279, 4519, 4520, 4521, 4522, 4523, 4524, 4525, 4526, 4527, 4528, 4529, 4530, 4531, 4532, 4533, 4534, 4535, 4536, 4537, 4538, 4539, 4540, 4541, 4542, 4543, 4544, 4545, 4546, 4547, 4548, 4549, 4550, 4551, 4552, 4553, 4554, 4555, 4556, 4557, 4558, 4559);

        foreach ($ids as $id) {

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(["fd" => TBL_FCT_DOCUMENTO])
                ->joinInner(["em" => TBL_EMPRESA], "em.emp_id = fd.doc_emp_id")
                ->joinInner(["ftd" => TBL_FCT_TIPO_DOCUMENTO], "ftd.tdd_id = fd.doc_tdd_id")
                ->joinInner(["mo" => TBL_FCT_TIPO_MONEDA], "mo.tim_id = fd.doc_tim_id")
                ->where("fd.doc_id = :id", ["id" => $id], TRUE);

            $sql->prepare();

            $documentoBaja = $sql->fetchRow();

            $ruc = (string) $documentoBaja["emp_ruc"];
            $tipoDoc = (string) $documentoBaja["tdd_codigo"];
            $serie = (string) $documentoBaja["doc_dos_serie"];
            $correlativo = (string) $documentoBaja["doc_codigo"];
            $fechaEmision = DateTime::createFromFormat('Y-m-d', $documentoBaja["doc_fecha_emision"]);
            $fechaEmision = $fechaEmision->format("d/m/Y");
            $importe = (string) $documentoBaja["doc_total"];
            $tipoMoneda = (string) $documentoBaja["tim_codigo"];
            switch ($documentoBaja["doc_estado"]) {
                case 0:
                    $estado = "Registrado";
                    break;
                case 1:
                    $estado = "Ingresado";
                    break;
                case 2:
                    $estado = "En aprobación";
                    break;
                case 3:
                    $estado = "Aprobado";
                    break;
                default:
                    $estado = "";
                    break;
            }
            switch ($documentoBaja["doc_estado_sunat"]) {
                case 0:
                    $estadoSunat = "No enviado";
                    break;
                case 1:
                    $estadoSunat = "Con excepciones";
                    break;
                case 2:
                    $estadoSunat = "Con errores";
                    break;
                case 3:
                    $estadoSunat = "Con observaciones";
                    break;
                case 4:
                    $estadoSunat = "Enviado";
                    break;
                default:
                    $estadoSunat = "";
                    break;
            }
            //echo $documentoBaja["doc_id"] . "\t" . $ruc . "\t" . $tipoDoc . "\t" . $serie . "\t" . $correlativo . "\t" . $fechaEmision . "\t" . $importe . "\t";

            try {
                $responseSunat = Api_Cpe::consultaValidezCpe($ruc, $tipoDoc, $serie, $correlativo, $fechaEmision, $importe);

                if ($responseSunat != false) {
                    $code = $responseSunat->cpe;
                    $description = $responseSunat->str->cpe;
                    echo $id . " / " . $documentoBaja["emp_abreviatura"] . " / " . $documentoBaja["tdd_nombre"] . " / " . $documentoBaja["doc_serie_codigo"] . " / Estado SUNAT: " . $description;
                    echo "<br>";
                } else {
                    $response = ['status' => 3, 'error' => "No hubo respuesta de Sunat"];
                    echo json_encode($response);
                }
            } catch (Exception $e) {
                $response = ['status' => 3, 'error' => "La consulta a SUNAT ha fallado, escriba ACEPTADO o RECHAZADO según resultado SUNAT"];
                echo json_encode($response);
            }
        }

        exit();

        //Script para generar el excel con las facturas a dar de baja

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(["fd" => TBL_FCT_DOCUMENTO])
            ->joinInner(["em" => TBL_EMPRESA], "em.emp_id = fd.doc_emp_id")
            ->joinInner(["ftd" => TBL_FCT_TIPO_DOCUMENTO], "ftd.tdd_id = fd.doc_tdd_id")
            ->joinInner(["mo" => TBL_FCT_TIPO_MONEDA], "mo.tim_id = fd.doc_tim_id")
            ->where("fd.doc_debaja = :baja", ["baja" => 1], TRUE);

        $sql->prepare();

        $rsFctDocumentoBaja = $sql->fetchAll();

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getProperties()->setCreator("Soporte sistema ERP")
            ->setLastModifiedBy("Soporte sistema ERP")
            ->setTitle("Documentos con solicitud de baja")
            ->setSubject("Documentos con solicitud de baja")
            ->setDescription("Documentos con solicitud de baja")
            ->setKeywords("Documentos con solicitud de baja")
            ->setCategory("Documentos con solicitud de baja");

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Emisor')
            ->setCellValue('C1', 'Comprobante')
            ->setCellValue('D1', 'Estado')
            ->setCellValue('E1', 'Estado SUNAT')
            ->setCellValue('F1', 'Estado REAL SUNAT')
            ->setCellValue('G1', 'Serie')
            ->setCellValue('H1', 'Numero')
            ->setCellValue('I1', 'Fecha emisión')
            ->setCellValue('J1', 'Moneda')
            ->setCellValue('K1', 'Importe')
            ->setCellValue('L1', 'Fecha solicitud baja')
            ->setCellValue('M1', 'Motivo baja');

        $objPHPExcel->getActiveSheet()->getStyle('A1:M1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:M1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:M1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);

        $rowsIni = 2;

        foreach ($rsFctDocumentoBaja as $documentoBaja) {
            $ruc = (string) $documentoBaja["emp_ruc"];
            $tipoDoc = (string) $documentoBaja["tdd_codigo"];
            $serie = (string) $documentoBaja["doc_dos_serie"];
            $correlativo = (string) $documentoBaja["doc_codigo"];
            $fechaEmision = DateTime::createFromFormat('Y-m-d', $documentoBaja["doc_fecha_emision"]);
            $fechaEmision = $fechaEmision->format("d/m/Y");
            $importe = (string) $documentoBaja["doc_total"];
            $tipoMoneda = (string) $documentoBaja["tim_codigo"];
            switch ($documentoBaja["doc_estado"]) {
                case 0:
                    $estado = "Registrado";
                    break;
                case 1:
                    $estado = "Ingresado";
                    break;
                case 2:
                    $estado = "En aprobación";
                    break;
                case 3:
                    $estado = "Aprobado";
                    break;
                default:
                    $estado = "";
                    break;
            }
            switch ($documentoBaja["doc_estado_sunat"]) {
                case 0:
                    $estadoSunat = "No enviado";
                    break;
                case 1:
                    $estadoSunat = "Con excepciones";
                    break;
                case 2:
                    $estadoSunat = "Con errores";
                    break;
                case 3:
                    $estadoSunat = "Con observaciones";
                    break;
                case 4:
                    $estadoSunat = "Enviado";
                    break;
                default:
                    $estadoSunat = "";
                    break;
            }
            //echo $documentoBaja["doc_id"] . "\t" . $ruc . "\t" . $tipoDoc . "\t" . $serie . "\t" . $correlativo . "\t" . $fechaEmision . "\t" . $importe . "\t";

            try {
                $responseSunat = Api_Cpe::consultaValidezCpe($ruc, $tipoDoc, $serie, $correlativo, $fechaEmision, $importe);

                if ($responseSunat != false) {
                    $code = $responseSunat->cpe;
                    $description = $responseSunat->str->cpe;

                    $objPHPExcel->setActiveSheetIndex(0)
                        ->setCellValueExplicit('A' . $rowsIni, $documentoBaja["doc_id"])
                        ->setCellValue('B' . $rowsIni, $documentoBaja["emp_nombre"])
                        ->setCellValue('C' . $rowsIni, $documentoBaja["tdd_nombre"])
                        ->setCellValue('D' . $rowsIni, $estado)
                        ->setCellValue('E' . $rowsIni, $estadoSunat)
                        ->setCellValue('F' . $rowsIni, $description)
                        ->setCellValue('G' . $rowsIni, $serie)
                        ->setCellValue('H' . $rowsIni, $correlativo)
                        ->setCellValue('I' . $rowsIni, $fechaEmision)
                        ->setCellValue('J' . $rowsIni, $tipoMoneda)
                        ->setCellValue('K' . $rowsIni, $importe)
                        ->setCellValue('L' . $rowsIni, $documentoBaja['doc_debaja_fecha'])
                        ->setCellValue('M' . $rowsIni, $documentoBaja['doc_debaja_motivo']);

                    $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':M' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                    $rowsIni++;
                } else {
                    $response = ['status' => 3, 'error' => "No hubo respuesta de Sunat"];
                    echo json_encode($response);
                }
            } catch (Exception $e) {
                $response = ['status' => 3, 'error' => "La consulta a SUNAT ha fallado, escriba ACEPTADO o RECHAZADO según resultado SUNAT"];
                echo json_encode($response);
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-dados-de-baja' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }
}
