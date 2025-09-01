#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticuloTipo');

//sincronizar los datos de la tabla *BDCOMUN.TIPO_ARTICULO del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlArticulosTipos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TIPO_ARTICULO');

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

regCronLog('Finalizó', 'syncArticuloTipo');
