#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncCentroCostos');

//Sincronizar los datos del centro de costos de las bases de datos *BDCONTABILIDAD
$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado'     => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

$niveles = array('2' => 1, '4' => 2, '6' => 3, '8' => 4, '10' => 5, '12' => 6);

if ($rsEmpresas !== FALSE) {
    $tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlCentroCostos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCONTABILIDAD', 'CENTRO_COSTOS');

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
                } else {
                    $datosCentroCosto = ['ecc_descripcion' => trim(bmgIsoToUtf($item['CENCOST_DESCRIPCION']))];

                    $tblEmpresaCentroCosto->update($datosCentroCosto, ['conditions' => 'ecc_id = ?', 'bind' => [$rsEmpresaCentroCosto['ecc_id']]]);

                    var_dump(trim(bmgIsoToUtf($item['CENCOST_DESCRIPCION'])));
                }
            }
        }
    }
}

regCronLog('Finalizó', 'syncCentroCostos');
