#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticuloCategoria');

//sincronizar los datos de la tabla *BDCOMUN.MAEMARCA del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlArticulosCategorias = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEMARCA');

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
                            'ace_alias' => bmgIsoToUtf($aliasCategoria)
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

regCronLog('Finalizó', 'syncArticuloCategoria');
