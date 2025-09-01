#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticuloFamilia');

//sincronizar los datos de la tabla *BDCOMUN.FAMILIA del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlArticulosFamilias = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'FAMILIA');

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

regCronLog('Finalizó', 'syncArticuloFamilia');
