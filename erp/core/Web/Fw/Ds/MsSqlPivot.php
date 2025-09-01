<?php

/****
	
	Clase que interactua con las base de datos del MsSql.
 
 ****/

class Fw_Ds_MsSqlPivot
{
    public function mainGetAll($procedure = '', $db = '', $table = '')
    {
        if ($db == '' && $procedure == '' && $table == '') {
            throw new Exception("No esta asignado la DB y Table");
        } else {
            global $serverConfigMsSql;
            $dbMsSql = new MinMssql($serverConfigMsSql);

            $rsRecords = array();

            try {
                $sql = "EXEC dbo." . $procedure . " @DB = '" . $db . "', @TBL = '" . $table . "'"; //EXEC dbo._MAIN_FETCH_ALL @DB = 43

                $rsRecords = $dbMsSql->query($sql);
            } catch (Exception $e) {
                echo $e->getMessage();
            }

            return $rsRecords;
        }
    }

    public function mainGetAllWhere($db = '', $table = '', $where = '')
    {
        if ($db == '' && $table == '' && $where == '') {
            throw new Exception("No esta asignado la DB y Table");
        } else {
            global $dbMsSql;

            $sql = "EXEC dbo._MAIN_SELECT @DB = '" . $db . "', @TBL = '" . $table . "', @CNS = '" . $where . "'";

            return $dbMsSql->query($sql);
        }
    }

    public function mainGetTipoCambio($db = '')
    {
        if ($db == '' && $table == '') {
            throw new Exception("No esta asignado la DB y Table");
        } else {
            global $dbMsSql;

            $sql = "EXEC dbo.GET_LAST_TIPO_CAMBIO @DB = '" . $db . "'";

            return $dbMsSql->query($sql);
        }
    }

    function getWhereIn($procedure = '', $db = '', $table = '', $column = '', $wheres = '')
    {
        if ($db == '' && $procedure == '' && $table == '' && $column == '' && $wheres == '') {
            throw new Exception("No esta asignado la DB y Table");
        } else {
            //global $dbMsSql;
            global $dbMsSqlPaita;

            $rsRecords = array();

            try {
                $sql = "EXEC dbo." . $procedure . " @DB = '" . $db . "', @TBL = '" . $table . "', @COLUMN = '" . $column . "', @WHEREIN = '" . $wheres . "'";
                //echo $sql;
                $rsRecords = $dbMsSqlPaita->query($sql);
            } catch (Exception $e) {
                echo $e->getMessage();
            }

            return $rsRecords;
        }
    }

    function getMainSelectWhere($procedure = '', $db = '', $table = '', $column = '', $value = '')
    {
        if ($db == '' && $procedure == '' && $table == '' && $column == '' && $value == '') {
            throw new Exception("No esta asignado la Conexión, DB y/o Table");
        } else {
            //global $dbMsSql;
            global $serverConfigMsSql;
            $dbMsSql = new MinMssql($serverConfigMsSql);
            //global $cnx;

            $rsRecords = array();

            try {
                $sql = "EXEC dbo." . $procedure . " @DB = '" . $db . "', @TBL = '" . $table . "', @COLUMN = '" . $column . "', @VALUE = '" . $value . "'";
                //echo $sql;
                $rsRecords = $dbMsSql->query($sql);
            } catch (Exception $e) {
                echo $e->getMessage();
            }

            return $rsRecords;
        }
    }

    public function syncEmpresa()
    {
        //sincronizar los datos de la tabla BDWENCO.EMPRESA del MSSQL

        $rsEmpresas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', 'BDWENCO', 'EMPRESA');

        if (count($rsEmpresas) > 0) {
            $fechaRegistro = new DateTime();

            foreach ($rsEmpresas as $rsEmpresa) {
                $tblEmpresa = new Empresas_Ds_Empresa();

                $listDatos = array('emp_codigo' => $rsEmpresa['EMP_CODIGO']);

                if (!$tblEmpresa->rowExists($listDatos)) {
                    $datosEmpresa = array(
                        'emp_codigo' => $rsEmpresa['EMP_CODIGO'],
                        'emp_tdo_id' => 7,
                        'emp_tdo_codigo' => $rsEmpresa['TIPODOC_CODIGO'],
                        'emp_nombre' => bmgIsoToUtf($rsEmpresa['EMP_RAZON_NOMBRE']),
                        'emp_razon_social' => bmgIsoToUtf($rsEmpresa['EMP_RAZON_NOMBRE']),
                        'emp_ruc' => $rsEmpresa['EMP_RUC_DOCUMENTO'],
                        'emp_direccion' => bmgIsoToUtf($rsEmpresa['EMP_DIRECCION']),
                        'emp_estado' => 1,
                        'emp_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                        'emp_hora_registro' => $fechaRegistro->format('H:i:s')
                    );

                    $idEmpresa = $tblEmpresa->insert($datosEmpresa);

                    var_dump($idEmpresa);
                }
            }
        }
    }

    public function syncArticuloTipo()
    {
        //sincronizar los datos de la tabla *BDCOMUN.TIPO_ARTICULO del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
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
            }
        }
    }

    public function syncArticuloFamilia()
    {
        //sincronizar los datos de la tabla *BDCOMUN.FAMILIA del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosFamilias = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'FAMILIA');

                if (count($rsSqlArticulosFamilias) > 0) {
                    foreach ($rsSqlArticulosFamilias as $rsSqlArticuloFamilia) {
                        $tblArticuloFamilia = new Articulos_Ds_ArticuloFamilia();

                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();

                        $listDatos = array('afa_codigo' => $rsSqlArticuloFamilia['FAM_CODIGO']);

                        $rsArticuloFamilia = $tblArticuloFamilia->getRow($listDatos);

                        if ($rsArticuloFamilia !== FALSE) {
                            $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afe_afa_id' => $rsArticuloFamilia['afa_id']);

                            if (!$tblArticuloFamiliaEmpresa->rowExists($listDatos)) {
                                $aliasFamilia = '';

                                if (trim(bmgIsoToUtf($rsSqlArticuloFamilia['FAM_NOMBRE'])) != trim($rsArticuloFamilia['afa_nombre'])) {
                                    $aliasFamilia = trim(bmgIsoToUtf($rsSqlArticuloFamilia['FAM_NOMBRE']));
                                }

                                $datosArticuloFamiliaEmpresa = array(
                                    'afe_emp_id' => $rsEmpresa['emp_id'],
                                    'afe_afa_id' => $rsArticuloFamilia['afa_id'],
                                    'afe_alias' => $aliasFamilia
                                );

                                $idArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->insert($datosArticuloFamiliaEmpresa);
                            }
                        } else {
                            $datosArticuloFamilia = array(
                                'afa_codigo' => $rsSqlArticuloFamilia['FAM_CODIGO'],
                                'afa_nombre' => trim(bmgIsoToUtf($rsSqlArticuloFamilia['FAM_NOMBRE'])),
                                'afa_estado' => 1
                            );

                            $idArticuloFamilia = $tblArticuloFamilia->insert($datosArticuloFamilia);

                            if ($idArticuloFamilia !== FALSE) {
                                $datosArticuloFamiliaEmpresa = array(
                                    'afe_emp_id' => $rsEmpresa['emp_id'],
                                    'afe_afa_id' => $idArticuloFamilia
                                );

                                $idArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->insert($datosArticuloFamiliaEmpresa);
                            }

                            var_dump($idArticuloFamilia);
                        }
                    }
                }
            }
        }
    }

    public function syncArticuloCategoria()
    {
        //sincronizar los datos de la tabla *BDCOMUN.MAEMARCA del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosCategorias = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEMARCA');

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

                                if (trim(bmgIsoToUtf($rsSqlArticuloCategoria['DESCRI_MARCA'])) != trim($rsArticuloCategoria['aca_nombre'])) {
                                    $aliasCategoria = trim($rsSqlArticuloCategoria['DESCRI_MARCA']);
                                }

                                $datosArticuloCategoriaEmpresa = array(
                                    'ace_emp_id' => $rsEmpresa['emp_id'],
                                    'ace_aca_id' => $rsArticuloCategoria['aca_id'],
                                    'ace_alias' => $aliasCategoria
                                );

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

                            var_dump($idArticuloCategoria);
                        }
                    }
                }
            }
        }
    }

    public  function syncArticuloLinea()
    {
        //sincronizar los datos de la tabla *BDCOMUN.LINEAS del MSSQL			

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosLineas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'LINEAS');

                if (count($rsSqlArticulosLineas) > 0) {
                    foreach ($rsSqlArticulosLineas as $rsSqlArticuloLinea) {
                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();

                        $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticuloLinea['FAM_CODIGO']);

                        $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);

                        if ($rsArticuloFamiliaEmpresa !== FALSE) {
                            $tblArticuloLinea  = new Articulos_Ds_ArticuloLinea();

                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();

                            $listDatos = array('ali_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'], 'ali_codigo' => $rsSqlArticuloLinea['LIN_CODIGO']);

                            $rsArticuloLinea = $tblArticuloLinea->getRow($listDatos);

                            if ($rsArticuloLinea !== FALSE) {
                                $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ale_ali_id' => $rsArticuloLinea['ali_id']);

                                if (!$tblArticuloLineaEmpresa->rowExists($listDatos)) {
                                    $aliasLinea = '';

                                    if (trim(bmgIsoToUtf($rsSqlArticuloLinea['LIN_NOMBRE'])) != trim($rsArticuloLinea['ali_nombre'])) {
                                        $aliasLinea = trim(bmgIsoToUtf($rsSqlArticuloLinea['LIN_NOMBRE']));
                                    }

                                    $datosArticuloLineaEmpresa = array(
                                        'ale_emp_id' => $rsEmpresa['emp_id'],
                                        'ale_ali_id' => $rsArticuloLinea['ali_id'],
                                        'ale_alias' => $aliasLinea
                                    );

                                    $idArticuloLineaEmpresa = $tblArticuloLineaEmpresa->insert($datosArticuloLineaEmpresa);
                                }
                            } else {
                                $datosArticuloLinea = array(
                                    'ali_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                    'ali_codigo' => $rsSqlArticuloLinea['LIN_CODIGO'],
                                    'ali_nombre' => trim(bmgIsoToUtf($rsSqlArticuloLinea['LIN_NOMBRE'])),
                                );

                                $idArticuloLinea = $tblArticuloLinea->insert($datosArticuloLinea);

                                if ($idArticuloLinea !== FALSE) {
                                    $datosArticuloLineaEmpresa = array(
                                        'ale_emp_id' => $rsEmpresa['emp_id'],
                                        'ale_ali_id' => $idArticuloLinea
                                    );

                                    $idArticuloLineaEmpresa = $tblArticuloLineaEmpresa->insert($datosArticuloLineaEmpresa);
                                }

                                var_dump($idArticuloLinea);
                            }
                        }
                    }
                }
            }
        }
    }

    public function syncArticuloGrupo()
    {
        //sincronizar los datos de la tabla *BDCOMUN.GRUPO del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosGrupos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'GRUPO');

                if (count($rsSqlArticulosGrupos) > 0) {
                    foreach ($rsSqlArticulosGrupos as $rsSqlArticuloGrupo) {
                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();

                        $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticuloGrupo['FAM_CODIGO']);

                        $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);

                        if ($rsArticuloFamiliaEmpresa !== FALSE) {
                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();

                            $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticuloGrupo['LIN_CODIGO']);

                            $rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);

                            if ($rsArticuloLineaEmpresa !== FALSE) {
                                $tblArticuloGrupo = new Articulos_Ds_ArticuloGrupo();

                                $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();

                                $listDatos = array('agr_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'], 'agr_ali_id' => $rsArticuloLineaEmpresa['ali_id'], 'agr_codigo' => $rsSqlArticuloGrupo['GRU_CODIGO']);

                                $rsArticuloGrupo = $tblArticuloGrupo->getRow($listDatos);

                                if ($rsArticuloGrupo !== FALSE) {
                                    $listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'age_agr_id' => $rsArticuloGrupo['agr_id']);

                                    if (!$tblArticuloGrupoEmpresa->rowExists($listDatos)) {
                                        $aliasGrupo = '';

                                        if (trim(bmgIsoToUtf($rsSqlArticuloGrupo['GRU_NOMBRE'])) != trim($rsArticuloGrupo['agr_nombre'])) {
                                            $aliasGrupo = trim(bmgIsoToUtf($rsSqlArticuloGrupo['GRU_NOMBRE']));
                                        }

                                        $datosArticuloGrupoEmpresa = array(
                                            'age_emp_id' => $rsEmpresa['emp_id'],
                                            'age_agr_id' => $rsArticuloGrupo['agr_id'],
                                            'age_alias' => $aliasGrupo
                                        );

                                        $idArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->insert($datosArticuloGrupoEmpresa);
                                    }
                                } else {
                                    $datosArticuloGrupo = array(
                                        'agr_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                        'agr_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                                        'agr_codigo' => $rsSqlArticuloGrupo['GRU_CODIGO'],
                                        'agr_nombre' => trim(bmgIsoToUtf($rsSqlArticuloGrupo['GRU_NOMBRE'])),
                                    );

                                    $idArticuloGrupo = $tblArticuloGrupo->insert($datosArticuloGrupo);

                                    if ($idArticuloGrupo !== FALSE) {
                                        $datosArticuloGrupoEmpresa = array(
                                            'age_emp_id' => $rsEmpresa['emp_id'],
                                            'age_agr_id' => $idArticuloGrupo
                                        );

                                        $idArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->insert($datosArticuloGrupoEmpresa);
                                    }

                                    var_dump($idArticuloGrupo);
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public function syncAlmacen()
    {
        //Sincronizar los datos ded la tabla *BDCOMUN.TABALM del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();

        $rsEmpresas = $tblEmpresa->getAll();

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlAlmacenes = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TABALM');

                if (count($rsSqlAlmacenes)) {
                    foreach ($rsSqlAlmacenes as $rsSqlAlmacen) {
                        $tipoEmpresa = '';

                        $tblAlmacen = new Empresas_Ds_EmpresaOrganizacion();

                        $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlAlmacen['TAALMA']);

                        if (!$tblAlmacen->rowExists($listDatos)) {
                            if (trim($rsSqlAlmacen['ATIPO']) != '') {
                                $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();

                                $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlAlmacen['ATIPO']);

                                $rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);

                                if ($rsArticuloTipoEmpresa !== FALSE) {
                                    $tipoAlmacen = $rsArticuloTipoEmpresa->ati_id;
                                }
                            }

                            $fechaRegistro = new DateTime();

                            $datosAlmacen = array(
                                'emo_emp_id' => $rsEmpresa['emp_id'],
                                'emo_codigo' => $rsSqlAlmacen['TAALMA'],
                                'emo_organizacion' => trim(bmgIsoToUtf($rsSqlAlmacen['TADESCRI'])),
                                'emo_descripcion' => trim(bmgIsoToUtf($rsSqlAlmacen['TADISTRI'])),
                                'emo_direccion' => trim(bmgIsoToUtf($rsSqlAlmacen['TADIRECC'])),
                                'emo_telefono' => trim($rsSqlAlmacen['TATELEFO']),
                                'emo_padre_id' => 0,
                                'emo_principal_id' => 0,
                                'emo_estado' => 1,
                                'emo_ati_id' => $tipoAlmacen != '' ? $tipoAlmacen : NULL,
                                'emo_tactlnum_' => $rsSqlAlmacen['TACTLNUM'],
                                'emo_tipo_almacen_' => $rsSqlAlmacen['TIPO_ALMACEN'],
                                'emo_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'emo_hora_registro' => $fechaRegistro->format('H:i:s')
                            );

                            $idAlmacen = $tblAlmacen->insert($datosAlmacen);

                            var_dump($idAlmacen);
                        }
                    }
                }
            }
        }
    }

    public function syncUnidadMedida()
    {
        //Sincronizar los datos ded la tabla *BDCOMUN.TABUNIMED del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();

        $rsEmpresas = $tblEmpresa->getAll();

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlUnidadesMedidas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TABUNIMED');

                if (count($rsSqlUnidadesMedidas)) {
                    foreach ($rsSqlUnidadesMedidas as $rsSqlUnidadMedida) {
                        $tblUnidadMedida = new Articulos_Ds_UnidadMedida();

                        $tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();

                        $listDatos = array('unm_codigo' => $rsSqlUnidadMedida['UM_ABREV']);

                        $rsUnidadMedida = $tblUnidadMedida->getRow($listDatos);

                        if ($rsUnidadMedida !== FALSE) {
                            $listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlUnidadMedida['UM_ABREV']);

                            if (!$tblUnidadMedidaEmpresa->rowExists($listDatos)) {
                                $aliasUnidadMedida = '';

                                if (trim(bmgIsoToUtf($rsSqlUnidadMedida['UM_NOMBRE'])) != trim($rsUnidadMedida['unm_nombre'])) {
                                    $aliasUnidadMedida = trim(bmgIsoToUtf($rsSqlUnidadMedida['UM_NOMBRE']));
                                }

                                $datosUnidadMedidaEmpresa = array(
                                    'une_emp_id' => $rsEmpresa['emp_id'],
                                    'une_unm_id' => $rsUnidadMedida['unm_id'],
                                    'une_alias' => $aliasUnidadMedida
                                );

                                $tblUnidadMedidaEmpresa->insert($datosUnidadMedidaEmpresa);
                            }
                        } else {
                            $datosUnidadMedida = array(
                                'unm_codigo' => $rsSqlUnidadMedida['UM_ABREV'],
                                'unm_nombre' => trim(bmgIsoToUtf($rsSqlUnidadMedida['UM_NOMBRE'])),
                                'unm_estado' => 1
                            );

                            $idUnidadMedida = $tblUnidadMedida->insert($datosUnidadMedida);

                            if ($idUnidadMedida !== FALSE) {
                                $datosUnidadMedidaEmpresa = array(
                                    'une_emp_id' => $rsEmpresa['emp_id'],
                                    'une_unm_id' => $idUnidadMedida,
                                );

                                $tblUnidadMedidaEmpresa->insert($datosUnidadMedidaEmpresa);
                            }
                            var_dump($idUnidadMedida);
                        }
                    }
                }
            }
        }
    }

    public function syncArticulo()
    {
        //sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == 31) // 11, 19, 20, 28, 31
                {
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
                                    //$listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'art_codigo' => $rsSqlArticulo['ACODIGO']);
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
                            } else {
                                if ($rsArticuloFamiliaEmpresa !== FALSE) {
                                    $afe = 'AFE: Si ';
                                } else {
                                    $afe = 'AFE: No ';
                                }
                                if ($rsArticuloLineaEmpresa !== FALSE) {
                                    $ale = 'ALE: Si ';
                                } else {
                                    $ale = 'ALE: No ';
                                }
                                if ($rsArticuloGrupoEmpresa !== FALSE) {
                                    $age = 'AGE: Si ';
                                } else {
                                    $age = 'AGE: No ';
                                }
                                if ($rsArticuloCategoriaEmpresa !== FALSE) {
                                    $ace = 'ACE: Si ';
                                } else {
                                    $ace = 'ACE: No ';
                                }
                                if ($rsUnidadMedidaEmpresa !== FALSE) {
                                    $ame = 'AME: Si ';
                                } else {
                                    $ame = 'AME: No ';
                                }
                                if ($rsArticuloTipoEmpresa !== FALSE) {
                                    $ate = 'ATE: Si ';
                                } else {
                                    $ate = 'ATE: No ';
                                }

                                echo 'No paso: ' . $rsSqlArticulo['ACODIGO'] . $afe . $ale . $age . $ace . $ame . $ate . '<br />';

                                /*var_dump($rsSqlArticulo);
								exit();*/
                            }
                        }
                    }
                }
            }
        }
    }

    public function syncArticuloStock()
    {
        //Sincronizar los datos ded la tabla *BDCOMUN.STKART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == 31) // 11, 19, 20, 28, 31
                {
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
                                            'ars_precio' => $rsSqlStock['STKPREPRO'],
                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
                                        );

                                        $respuesta = $tblArticuloStock->update($datosArticuloStock, array('conditions' => 'ars_id = ?', 'bind' => array($rsArticuloStock['ars_id'])));

                                        if ($respuesta) {
                                            var_dump($rsArticuloStock['ars_id']);
                                        }
                                    } else {
                                        $datosArticuloStock = array(
                                            'ars_emp_id' => $rsEmpresa['emp_id'],
                                            'ars_art_id' => $rsArticuloEmpresa['art_id'],
                                            'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                            'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                            'ars_precio' => $rsSqlStock['STKPREPRO'],
                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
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
        }
    }
    /// 
    public function syncProveedor()
    {
        //Sincronizar los datos ded la tabla *BDCOMUN.MAEPROV del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();

        $rsEmpresas = $tblEmpresa->getAll();

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlProveedores = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEPROV');

                if (count($rsSqlProveedores) > 0) {
                    foreach ($rsSqlProveedores as $rsSqlProveedor) {
                        $tblProveedor = new Main_Ds_Proveedor();

                        $tblProveedorEmpresa = new Main_Ds_ProveedorEmpresa();

                        $listDatos = array('prv_codigo' => $rsSqlProveedor['PRVCCODIGO']);

                        $rsProveedor = $tblProveedor->getRow($listDatos);

                        if ($rsProveedor !== FALSE) {
                            $listDatos = array('pve_emp_id' => $rsEmpresa['emp_id'], 'prv_codigo' => $rsSqlProveedor['PRVCCODIGO']);

                            if (!$tblProveedorEmpresa->rowExists($listDatos)) {
                                $aliasProveedor = '';

                                if (trim(bmgIsoToUtf($rsSqlProveedor['PRVCNOMBRE'])) != trim($rsProveedor['prv_nombre'])) {
                                    $aliasProveedor = trim(bmgIsoToUtf($rsSqlProveedor['PRVCNOMBRE']));
                                }

                                $datosProveedorEmpresa = array(
                                    'pve_emp_id' => $rsEmpresa['emp_id'],
                                    'pve_prv_id' => $rsProveedor['prv_id'],
                                    'pve_alias' => $aliasProveedor
                                );

                                $tblProveedorEmpresa->insert($datosProveedorEmpresa);
                            }
                        } else {
                            $datosProveedor = array(
                                'prv_codigo' => $rsSqlProveedor['PRVCCODIGO'],
                                'prv_nombre' => trim(bmgIsoToUtf($rsSqlProveedor['PRVCNOMBRE'])),
                                'prv_ruc' => $rsSqlProveedor['PRVCRUC'],
                                'prv_direccion' => trim(bmgIsoToUtf($rsSqlProveedor['PRVCDIRECC'])),
                                'prv_telefono_1' => trim($rsSqlProveedor['PRVCTELEF1'])
                            );

                            $idProveedor = $tblProveedor->insert($datosProveedor);

                            if ($idProveedor !== FALSE) {
                                $datosProveedorEmpresa = array(
                                    'pve_emp_id' => $rsEmpresa['emp_id'],
                                    'pve_prv_id' => $idProveedor,
                                );

                                $tblProveedorEmpresa->insert($datosProveedorEmpresa);
                            }
                            var_dump($idProveedor);
                        }
                    }
                }
            }
        }
    }

    public function syncTipoDocumentoComercial()
    {
        //sincronizar los datos de la tabla BDWENCO.TDO_TIPDOC del MSSQL

        $rsEmpresas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', 'BDWENCO', 'TDO_TIPDOC');

        if (count($rsEmpresas) > 0) {
            foreach ($rsEmpresas as $rsEmpresa) {
                //ojo
            }
        }
    }

    public function syncArea()
    {
        //Sincronizar los datos ded la tabla _PLANILLA_TEST.RH_Area del MSSQL
        //OJO con los datos de donde se obtienen

        $rsSqlAreas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_TEST', 'RH_Area');

        if (count($rsSqlAreas) > 0) {
            foreach ($rsSqlAreas as $itemArea) {
                $tblEmpresaArea = new Empresas_Ds_EmpresaArea();

                $listDatos = array('ema_codigo' => trim($itemArea['Area_Id']));

                if (!$tblEmpresaArea->rowExists($listDatos)) {
                    $datosEmpresaArea = array(
                        'ema_codigo' => trim($itemArea['Area_Id']),
                        'ema_area' => trim(bmgIsoToUtf($itemArea['Descripcion']))
                    );

                    $idEmpresaArea = $tblEmpresaArea->insert($datosEmpresaArea);

                    var_dump($idEmpresaArea);
                }
            }
        }
    }

    public function syncCargo()
    {
        //Sincronizar los datos ded la tabla _PLANILLA_TEST.Cargo del MSSQL

        $rsSqlCargos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_TEST', 'Cargo');

        if (count($rsSqlCargos) > 0) {
            foreach ($rsSqlCargos as $itemCargo) {
                $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();

                $listDatos = array('emc_codigo' => trim($itemCargo['Cargo_id']));

                if (!$tblEmpresaCargo->rowExists($listDatos)) {
                    $datosEmpresaCargo = array(
                        'emc_codigo' => trim($itemCargo['Cargo_id']),
                        'emc_cargo' => trim(bmgIsoToUtf($itemCargo['Descripcion']))
                    );

                    $idEmpresaCargo = $tblEmpresaCargo->insert($datosEmpresaCargo);

                    var_dump($idEmpresaCargo);
                }
            }
        }
    }

    public function syncPersonaPlanillaPaitaX() // planilla Paita DEPRECATED
    {
        //Sincronizar los datos ded la tabla _PLANILLA_TEST.Personal del MSSQL

        $rsSqlPersona = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_TEST', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '09' => 31, '20' => 31);

        if (count($rsSqlPersona) > 0) {
            foreach ($rsSqlPersona as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //09 - PACIFIC SEAWORK 									 -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
                //20 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '09' || trim($itemPersona['Compania_Id']) == '20') // IDs de las compañias activas del sistema Alvisoft
                {
                    $tblPersona = new Personas_Ds_Persona();
                    //$listDatos = array('prs_codigo' => trim($itemPersona['Personal_Id']));
                    $listDatos = array('prs_doi_numero' => trim($itemPersona['Nro_Doc']));
                    $rsPersona = $tblPersona->getRow($listDatos);

                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $listDatos = array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]);
                    $rsEmpresa = $tblEmpresa->getRow($listDatos);

                    $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
                    $listDatos = array('emc_codigo' => trim($itemPersona['Cargo_Id']));
                    $rsEmpresaCargo = $tblEmpresaCargo->getRow($listDatos);

                    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
                    $listDatos = array('ema_codigo' => trim($itemPersona['Area_Id']));
                    $rsEmpresaArea = $tblEmpresaArea->getRow($listDatos);

                    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

                    if ($rsEmpresa !== FALSE) {
                        if ($rsPersona !== FALSE) {
                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_estado' => 1
                                    );
                                }



                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                        } else {
                            $arrayGenero = array('01' => 1, '02' => 2);
                            $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                            $arrayTipoDocumento = array('01' => 1, '04' => 4);
                            $arrayEstado = array('01' => 1, '02' => 2);

                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_db_origen' => 2
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
                                $listDatos = array('emc_codigo' => trim($itemPersona['Cargo_Id']));
                                $rsEmpresaCargo = $tblEmpresaCargo->getRow($listDatos);

                                $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
                                $listDatos = array('ema_codigo' => trim($itemPersona['Area_Id']));
                                $rsEmpresaArea = $tblEmpresaArea->getRow($listDatos);


                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPersonaPlanillaObreroPaita() //planilla obrero Paita
    {
        //Sincronizar los datos de la tabla PAITA_OBREROS.Personal del MSSQL

        $rsSqlPersonas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', 'PAITA_OBREROS', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '09' => 31, '20' => 31);

        if (count($rsSqlPersonas) > 0) {
            $tblPersona = new Personas_Ds_Persona();
            $tblEmpresa = new  Empresas_Ds_Empresa();
            $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

            foreach ($rsSqlPersonas as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //09 - PACIFIC SEAWORK 									 -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
                //20 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '09' || trim($itemPersona['Compania_Id']) == '20') // IDs de las compañias activas del sistema Alvisoft
                {
                    //$rsEmpresa = $tblEmpresa->getRow($listDatos);

                    //if($rsEmpresa !== FALSE)
                    if ($itemPersona['Tipo_Trabajador_Id'] == '20') // asignado al tipo de trabajador OBRERO
                    {
                        $arrayGenero = array('01' => 1, '02' => 2);
                        $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                        $arrayTipoDocumento = array('01' => 1, '04' => 4);
                        $arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
                        $arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 00: En prueba ; 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

                        $rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
                        $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
                        $rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
                        $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
                        $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

                        if ($rsPersona !== FALSE) {
                            //actualizando  datos de la persona								
                            $datosUpdatePersona = array(
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
                            );
                            //var_dump($rsPersona['prs_id']);
                            $rsp = $tblPersona->update($datosUpdatePersona, array('conditions' => 'prs_id = ?', 'bind' => array($rsPersona['prs_id'])));

                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1
                                    );
                                }

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            } else {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta !== FALSE) {
                                    $datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

                                    $tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
                                }
                            }
                        } else {
                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prs_db_origen' => 2
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPersonaPlanillaEmpleadoPaita() //planilla obrero Paita
    {
        //Sincronizar los datos de la tabla PAITA_EMPLEADOS.Personal del MSSQL

        $rsSqlPersonas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', 'PAITA_EMPLEADOS', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '09' => 31, '20' => 31);

        if (count($rsSqlPersonas) > 0) {
            $tblPersona = new Personas_Ds_Persona();
            $tblEmpresa = new  Empresas_Ds_Empresa();
            $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

            foreach ($rsSqlPersonas as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //09 - PACIFIC SEAWORK 									 -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
                //20 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '09' || trim($itemPersona['Compania_Id']) == '20') // IDs de las compañias activas del sistema Alvisoft
                {
                    //$rsEmpresa = $tblEmpresa->getRow($listDatos);

                    //if($rsEmpresa !== FALSE)
                    if ($itemPersona['Tipo_Trabajador_Id'] == '21') // asignado al tipo de trabajador EMPLEADO
                    {
                        $arrayGenero = array('01' => 1, '02' => 2);
                        $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                        $arrayTipoDocumento = array('01' => 1, '04' => 4);
                        $arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
                        $arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 00: En prueba ; 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

                        $rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
                        $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
                        $rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
                        $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
                        $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

                        if ($rsPersona !== FALSE) {
                            //actualizando  datos de la persona								
                            $datosUpdatePersona = array(
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
                            );
                            //var_dump($rsPersona['prs_id']);
                            $rsp = $tblPersona->update($datosUpdatePersona, array('conditions' => 'prs_id = ?', 'bind' => array($rsPersona['prs_id'])));

                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1
                                    );
                                }

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            } else {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta !== FALSE) {
                                    $datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

                                    $tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
                                }
                            }
                        } else {
                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prs_db_origen' => 2
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPlanillaTipoTrabajadorPaita()
    {
        $rsSqlTipoTrabajador = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_TEST', 'Tipo_Trabajador');

        if (count($rsSqlTipoTrabajador) > 0) {
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

            foreach ($rsSqlTipoTrabajador as $itemTipoTrabajador) {
                if ($itemTipoTrabajador['Tipo_Trabajador_Id'] != '00') {
                    $rsTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => $itemTipoTrabajador['Tipo_Trabajador_Id']));

                    if ($rsTipoTrabajador === FALSE) {
                        $datosTipoTrabajador = array(
                            'etr_codigo' => trim($itemTipoTrabajador['Tipo_Trabajador_Id']),
                            'etr_descripcion' => trim(bmgIsoToUtf($itemTipoTrabajador['Descripcion'])),
                            'etr_abreviatura' => trim(bmgIsoToUtf($itemTipoTrabajador['Abreviatura'])),
                            'etr_sector_privado' => $itemTipoTrabajador['Sector_Privado'],
                            'etr_sector_publico' => $itemTipoTrabajador['Sector_Publico'],
                            'etr_otras_entidades' => $itemTipoTrabajador['Otras_Entidades']
                        );

                        $tblEmpresaTipoTrabajador->insert($datosTipoTrabajador);
                    }
                }
            }
        }
    }


    public function syncPersonaPlanillaSullanaX() // planilla Sullana DEPRECATED
    {
        //Sincronizar los datos ded la tabla _PLANILLA_SULLANA.Personal del MSSQL

        $rsSqlPersona = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_SULLANA', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '13' => 31);

        if (count($rsSqlPersona) > 0) {
            foreach ($rsSqlPersona as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //13 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '13') // IDs de las compañias activas del sistema Alvisoft
                {
                    $tblPersona = new Personas_Ds_Persona();
                    //$listDatos = array('prs_codigo' => trim($itemPersona['Personal_Id']));
                    $listDatos = array('prs_doi_numero' => trim($itemPersona['Nro_Doc']));
                    $rsPersona = $tblPersona->getRow($listDatos);

                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $listDatos = array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]);
                    $rsEmpresa = $tblEmpresa->getRow($listDatos);

                    $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
                    $listDatos = array('emc_codigo' => trim($itemPersona['Cargo_Id']));
                    $rsEmpresaCargo = $tblEmpresaCargo->getRow($listDatos);

                    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
                    $listDatos = array('ema_codigo' => trim($itemPersona['Area_Id']));
                    $rsEmpresaArea = $tblEmpresaArea->getRow($listDatos);

                    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

                    if ($rsEmpresa !== FALSE) {
                        if ($rsPersona !== FALSE) {
                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_estado' => 1
                                    );
                                }



                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                        } else {
                            $arrayGenero = array('01' => 1, '02' => 2);
                            $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                            $arrayTipoDocumento = array('01' => 1, '04' => 4);

                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => 1,
                                'prs_db_origen' => 3
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
                                $listDatos = array('emc_codigo' => trim($itemPersona['Cargo_Id']));
                                $rsEmpresaCargo = $tblEmpresaCargo->getRow($listDatos);

                                $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
                                $listDatos = array('ema_codigo' => trim($itemPersona['Area_Id']));
                                $rsEmpresaArea = $tblEmpresaArea->getRow($listDatos);


                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPersonaPlanillaSullana() //planilla Sullana
    {
        //Sincronizar los datos de la tabla _PLANILLA_SULLANA.Personal del MSSQL

        $rsSqlPersonas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_SULLANA', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '13' => 31);

        if (count($rsSqlPersonas) > 0) {
            $tblPersona = new Personas_Ds_Persona();
            $tblEmpresa = new  Empresas_Ds_Empresa();
            $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

            foreach ($rsSqlPersonas as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //13 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '13') // IDs de las compañias activas del sistema Alvisoft
                {
                    $rsEmpresa = $tblEmpresa->getRow($listDatos);

                    if ($rsEmpresa !== FALSE) {
                        $arrayGenero = array('01' => 1, '02' => 2);
                        $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                        $arrayTipoDocumento = array('01' => 1, '04' => 4);
                        $arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
                        $arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

                        $rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
                        $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
                        $rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
                        $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
                        $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

                        if ($rsPersona !== FALSE) {
                            //actualizando  datos de la persona								
                            $datosUpdatePersona = array(
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
                            );

                            $tblPersona->update($datosUpdatePersona, array('conditions' => 'prs_id = ?', 'bind' => array($rsPersona['prs_id'])));

                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1
                                    );
                                }

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            } else {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta !== FALSE) {
                                    $datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

                                    $tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
                                }
                            }
                        } else {
                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prs_db_origen' => 3
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPlanillaTipoTrabajadorSullana()
    {
        $rsSqlTipoTrabajador = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_SULLANA', 'Tipo_Trabajador');

        if (count($rsSqlTipoTrabajador) > 0) {
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

            foreach ($rsSqlTipoTrabajador as $itemTipoTrabajador) {
                if ($itemTipoTrabajador['Tipo_Trabajador_Id'] != '00') {
                    $rsTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => $itemTipoTrabajador['Tipo_Trabajador_Id']));

                    if ($rsTipoTrabajador === FALSE) {
                        $datosTipoTrabajador = array(
                            'etr_codigo' => trim($itemTipoTrabajador['Tipo_Trabajador_Id']),
                            'etr_descripcion' => trim(bmgIsoToUtf($itemTipoTrabajador['Descripcion'])),
                            'etr_abreviatura' => trim(bmgIsoToUtf($itemTipoTrabajador['Abreviatura'])),
                            'etr_sector_privado' => $itemTipoTrabajador['Sector_Privado'],
                            'etr_sector_publico' => $itemTipoTrabajador['Sector_Publico'],
                            'etr_otras_entidades' => $itemTipoTrabajador['Otras_Entidades']
                        );

                        $tblEmpresaTipoTrabajador->insert($datosTipoTrabajador);
                    }
                }
            }
        }
    }

    public function syncCentroCostos()
    {
        //Sincronizar los datos del centro de costos de las bases de datos *BDCONTABILIDAD
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado'     => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        $niveles = array('2' => 1, '4' => 2, '6' => 3, '8' => 4, '10' => 5, '12' => 6);

        if ($rsEmpresas !== FALSE) {
            $tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlCentroCostos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCONTABILIDAD', 'CENTRO_COSTOS');

                if (count($rsSqlCentroCostos) > 0) {
                    foreach ($rsSqlCentroCostos as $item) {
                        $rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getRow(array('ecc_emp_id' => $rsEmpresa['emp_id'], 'ecc_codigo' => trim($item['CENCOST_CODIGO'])));

                        if ($rsEmpresaCentroCosto === FALSE) {
                            $datosCentroCosto = array(
                                'ecc_emp_id' => $rsEmpresa['emp_id'],
                                'ecc_codigo' => trim($item['CENCOST_CODIGO']),
                                'ecc_descripcion' => trim(bmgIsoToUtf($item['CENCOST_DESCRIPCION'])),
                                'ecc_transferencia' => $item['CENCOST_TRANSFERENCIA'],
                                'ecc_opcion' => $item['CENCOST_OPCION'],
                                'ecc_nivel' => $niveles[strlen($item['CENCOST_CODIGO'])],
                                'ecc_estado' => 1
                            );

                            $idCC = $tblEmpresaCentroCosto->insert($datosCentroCosto);

                            var_dump($idCC);
                        }
                    }
                }
            }
        }
    }



    ///** NUEVAS FUNCIONES PARA PERSONAL**////

    public function syncPersonaPlanillaObreroPaitaNew() //planilla obrero Paita
    {
        //Sincronizar los datos de la tabla PAITA_OBREROS.Personal del MSSQL

        $rsSqlPersonas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', 'PAITA_OBREROS', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '09' => 31, '20' => 31);

        if (count($rsSqlPersonas) > 0) {
            $tblPersona = new Personas_Ds_Persona();
            $tblEmpresa = new  Empresas_Ds_Empresa();
            $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

            foreach ($rsSqlPersonas as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //09 - PACIFIC SEAWORK 									 -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
                //20 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '09' || trim($itemPersona['Compania_Id']) == '20') // IDs de las compañias activas del sistema Alvisoft
                {
                    //$rsEmpresa = $tblEmpresa->getRow($listDatos);

                    //if($rsEmpresa !== FALSE)
                    if ($itemPersona['Tipo_Trabajador_Id'] == '20') // asignado al tipo de trabajador OBRERO
                    {
                        $idDbOrigen = 2; // DB paita obreros
                        $idLocalidad = 2; // ID LOCALIDAD PAITA
                        $arrayGenero = array('01' => 1, '02' => 2);
                        $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                        $arrayTipoDocumento = array('01' => 1, '04' => 4);
                        $arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
                        $arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 00: En prueba ; 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

                        $rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
                        $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
                        $rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
                        $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
                        $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

                        if ($rsPersona !== FALSE) {
                            /*
								//actualizando  datos de la persona								
								$datosUpdatePersona = array('prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
																						'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																						'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]);
								//var_dump($rsPersona['prs_id']);
								$rsp = $tblPersona->update($datosUpdatePersona, array('conditions' => 'prs_id = ?', 'bind' => array($rsPersona['prs_id'])));
								*/

                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow(array('prl_prs_id' => $rsPersona['prs_id'], 'prl_loc_id' => $idLocalidad));

                            if ($rsPersonaLocalidad !== FALSE) {
                                $datosPersonaLocalidadUpdate = array(
                                    'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                    'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
                                );

                                $tblPersonaLocalidad->update($datosPersonaLocalidadUpdate, array('conditions' => 'prl_id = ?', 'bind' => array($rsPersonaLocalidad['prl_id'])));
                            } else {
                                /*if($itemPersona['Estado_Id'] == '01' && ($itemPersona['Situacion_Id'] == '09' || $itemPersona['Situacion_Id'] == '00'))
									{
										$prlPresente = 1;
									}
									else
									{
										$prlPresente = 0;
									}*/

                                $datosPersonaLocalidadInsert = array(
                                    'prl_prs_id' => $rsPersona['prs_id'],
                                    'prl_loc_id' => $idLocalidad, // ID LOCALIDAD PAITA
                                    'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                    'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                    'prl_db_origen' => $idDbOrigen
                                );

                                $tblPersonaLocalidad->insert($datosPersonaLocalidadInsert);
                            }

                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1
                                    );
                                }

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            } else {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta !== FALSE) {
                                    $datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

                                    $tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
                                }
                            }
                        } else {
                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                //'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prs_db_origen' => $idDbOrigen
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);

                                $datosPersonaLocalidad = array(
                                    'prl_prs_id' => $idPersona,
                                    'prl_loc_id' => $idLocalidad, // ID LOCALIDAD PAITA
                                    'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                    'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                    'prl_presente' => 1,
                                    'prl_db_origen' => $idDbOrigen
                                );

                                $tblPersonaLocalidad->insert($datosPersonaLocalidad);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPersonaPlanillaEmpleadoPaitaNew() //planilla obrero Paita
    {
        //Sincronizar los datos de la tabla PAITA_EMPLEADOS.Personal del MSSQL

        $rsSqlPersonas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', 'PAITA_EMPLEADOS', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '09' => 31, '20' => 31);

        if (count($rsSqlPersonas) > 0) {
            $tblPersona = new Personas_Ds_Persona();
            $tblEmpresa = new  Empresas_Ds_Empresa();
            $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

            foreach ($rsSqlPersonas as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //09 - PACIFIC SEAWORK 									 -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
                //20 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '09' || trim($itemPersona['Compania_Id']) == '20') // IDs de las compañias activas del sistema Alvisoft
                {
                    //$rsEmpresa = $tblEmpresa->getRow($listDatos);

                    //if($rsEmpresa !== FALSE)
                    if ($itemPersona['Tipo_Trabajador_Id'] == '21') // asignado al tipo de trabajador EMPLEADO
                    {
                        $idDbOrigen = 3; // DB paita empleados
                        $idLocalidad = 2; // ID LOCALIDAD PAITA
                        $arrayGenero = array('01' => 1, '02' => 2);
                        $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                        $arrayTipoDocumento = array('01' => 1, '04' => 4);
                        $arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
                        $arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 00: En prueba ; 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

                        $rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
                        $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
                        $rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
                        $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
                        $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

                        if ($rsPersona !== FALSE) {
                            /*
								//actualizando  datos de la persona								
								$datosUpdatePersona = array('prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
																						'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																						'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]);
								//var_dump($rsPersona['prs_id']);
								$rsp = $tblPersona->update($datosUpdatePersona, array('conditions' => 'prs_id = ?', 'bind' => array($rsPersona['prs_id'])));*/

                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow(array('prl_prs_id' => $rsPersona['prs_id'], 'prl_loc_id' => $idLocalidad));

                            if ($rsPersonaLocalidad !== FALSE) {
                                /*if($itemPersona['Estado_Id'] == '01' && $itemPersona['Situacion_Id'] == '09')
									{
										$prlPresente = 1;
									}
									else
									{
										$prlPresente = 0;
									}*/

                                $datosPersonaLocalidadUpdate = array(
                                    'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                    'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
                                );

                                $tblPersonaLocalidad->update($datosPersonaLocalidadUpdate, array('conditions' => 'prl_id = ?', 'bind' => array($rsPersonaLocalidad['prl_id'])));
                            } else {
                                /*if($itemPersona['Estado_Id'] == '01' && ($itemPersona['Situacion_Id'] == '09' || $itemPersona['Situacion_Id'] == '00'))
									{
										$prlPresente = 1;
									}
									else
									{
										$prlPresente = 0;
									}*/

                                $datosPersonaLocalidadInsert = array(
                                    'prl_prs_id' => $rsPersona['prs_id'],
                                    'prl_loc_id' => $idLocalidad, // ID LOCALIDAD PAITA
                                    'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                    'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                    'prl_db_origen' => $idDbOrigen
                                );

                                $tblPersonaLocalidad->insert($datosPersonaLocalidadInsert);
                            }

                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id']
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta === FALSE) {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1,
                                        'phe_principal' => 1
                                    );
                                } else {
                                    $datosPersonaEmpresa = array(
                                        'phe_prs_id' => $rsPersona['prs_id'],
                                        'phe_emp_id' => $rsEmpresa['emp_id'],
                                        'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                        'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                        'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                        'phe_estado' => 1
                                    );
                                }

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                            } else {
                                $datosConsulta = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_principal' => 1
                                );

                                $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                                if ($datoRespuesta !== FALSE) {
                                    $datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

                                    $tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
                                }
                            }
                        } else {
                            $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                            $fechaRegistro = new DateTime();

                            $datosPersona = array(
                                'prs_codigo' => trim($itemPersona['Personal_Id']),
                                'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                                'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                                'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                                'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                                'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                                'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                                'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                                'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                                'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                //'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prs_db_origen' => $idDbOrigen
                            );

                            $idPersona = $tblPersona->insert($datosPersona);

                            if ($idPersona !== FALSE) {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $idPersona,
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );

                                $tblPersonaEmpresa->insert($datosPersonaEmpresa);

                                $datosPersonaLocalidad = array(
                                    'prl_prs_id' => $idPersona,
                                    'prl_loc_id' => $idLocalidad, // ID LOCALIDAD PAITA
                                    'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                    'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                    'prl_presente' => 1,
                                    'prl_db_origen' => $idDbOrigen
                                );

                                $tblPersonaLocalidad->insert($datosPersonaLocalidad);
                            }
                            var_dump($idPersona);
                        }
                    }
                }
            }
        }
    }

    public function syncPersonaPlanillaSullanaNew() //planilla Sullana
    {
        //Sincronizar los datos de la tabla _PLANILLA_SULLANA.Personal del MSSQL

        $rsSqlPersonas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '_PLANILLA_SULLANA', 'Personal');

        $arrayEmpresas = array('01' => 20, '04' => 19, '13' => 31);

        if (count($rsSqlPersonas) > 0) {
            $tblPersona = new Personas_Ds_Persona();
            $tblEmpresa = new  Empresas_Ds_Empresa();
            $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

            foreach ($rsSqlPersonas as $itemPersona) {
                // DB alvisoft ----> DB webApp

                //01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
                //04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
                //13 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C

                if (trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '13') // IDs de las compañias activas del sistema Alvisoft
                {
                    $idDbOrigen = 4; // DB sullana
                    $idLocalidad = 3; // ID LOCALIDAD SULLANA
                    $arrayGenero = array('01' => 1, '02' => 2);
                    $arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
                    $arrayTipoDocumento = array('01' => 1, '04' => 4);
                    $arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
                    $arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 00: En prueba ; 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

                    $rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
                    $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
                    $rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
                    $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
                    $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

                    if ($rsPersona !== FALSE) {
                        /*
							//actualizando  datos de la persona								
							$datosUpdatePersona = array('prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
																						'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																						'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]);

							$tblPersona->update($datosUpdatePersona, array('conditions' => 'prs_id = ?', 'bind' => array($rsPersona['prs_id'])));*/

                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow(array('prl_prs_id' => $rsPersona['prs_id'], 'prl_loc_id' => $idLocalidad));

                        if ($rsPersonaLocalidad !== FALSE) {
                            /*if($itemPersona['Estado_Id'] == '01' && $itemPersona['Situacion_Id'] == '09')
								{
									$prlPresente = 1;
								}
								else
								{
									$prlPresente = 0;
								}*/

                            $datosPersonaLocalidadUpdate = array(
                                'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
                            );

                            $tblPersonaLocalidad->update($datosPersonaLocalidadUpdate, array('conditions' => 'prl_id = ?', 'bind' => array($rsPersonaLocalidad['prl_id'])));
                        } else {
                            /*if($itemPersona['Estado_Id'] == '01' && ($itemPersona['Situacion_Id'] == '09' || $itemPersona['Situacion_Id'] == '00'))
								{
									$prlPresente = 1;
								}
								else
								{
									$prlPresente = 0;
								}*/

                            $datosPersonaLocalidadInsert = array(
                                'prl_prs_id' => $rsPersona['prs_id'],
                                'prl_loc_id' => $idLocalidad, // ID LOCALIDAD SULLANA
                                'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prl_db_origen' => $idDbOrigen
                            );

                            $tblPersonaLocalidad->insert($datosPersonaLocalidadInsert);
                        }

                        $datosConsulta = array(
                            'phe_prs_id' => $rsPersona['prs_id'],
                            'phe_emp_id' => $rsEmpresa['emp_id']
                        );

                        $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                        if ($datoRespuesta === FALSE) {
                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_principal' => 1
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta === FALSE) {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1,
                                    'phe_principal' => 1
                                );
                            } else {
                                $datosPersonaEmpresa = array(
                                    'phe_prs_id' => $rsPersona['prs_id'],
                                    'phe_emp_id' => $rsEmpresa['emp_id'],
                                    'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                    'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                    'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                    'phe_estado' => 1
                                );
                            }

                            $tblPersonaEmpresa->insert($datosPersonaEmpresa);
                        } else {
                            $datosConsulta = array(
                                'phe_prs_id' => $rsPersona['prs_id'],
                                'phe_emp_id' => $rsEmpresa['emp_id'],
                                'phe_principal' => 1
                            );

                            $datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

                            if ($datoRespuesta !== FALSE) {
                                $datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

                                $tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
                            }
                        }
                    } else {
                        $fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
                        $fechaRegistro = new DateTime();

                        $datosPersona = array(
                            'prs_codigo' => trim($itemPersona['Personal_Id']),
                            'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
                            'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
                            'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
                            'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
                            'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
                            'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
                            'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                            'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
                            'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                            'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                            'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                            //'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                            'prs_db_origen' => $idDbOrigen
                        );

                        $idPersona = $tblPersona->insert($datosPersona);

                        if ($idPersona !== FALSE) {
                            $datosPersonaEmpresa = array(
                                'phe_prs_id' => $idPersona,
                                'phe_emp_id' => $rsEmpresa['emp_id'],
                                'phe_ema_id' => $rsEmpresaArea['ema_id'],
                                'phe_emc_id' => $rsEmpresaCargo['emc_id'],
                                'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
                                'phe_estado' => 1,
                                'phe_principal' => 1
                            );

                            $tblPersonaEmpresa->insert($datosPersonaEmpresa);

                            $datosPersonaLocalidad = array(
                                'prl_prs_id' => $idPersona,
                                'prl_loc_id' => $idLocalidad, // ID LOCALIDAD SULLANA
                                'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
                                'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
                                'prl_presente' => 1,
                                'prl_db_origen' => $idDbOrigen
                            );

                            $tblPersonaLocalidad->insert($datosPersonaLocalidad);
                        }
                        var_dump($idPersona);
                    }
                }
            }
        }
    }
}
