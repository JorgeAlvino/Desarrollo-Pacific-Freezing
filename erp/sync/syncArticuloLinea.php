#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticuloLinea');

//sincronizar los datos de la tabla *BDCOMUN.LINEAS del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlArticulosLineas = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'LINEAS');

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

regCronLog('Finalizó', 'syncArticuloLinea');
