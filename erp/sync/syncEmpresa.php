#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncEmpresa');

//sincronizar los datos de la tabla BDWENCO.EMPRESA del MSSQL

$rsEmpresas = mainGetAll('_MAIN_FETCH_ALL', 'BDWENCO', 'EMPRESA');

if (count($rsEmpresas) > 0) {
    $fechaRegistro = new DateTime();

    foreach ($rsEmpresas as $rsEmpresa) {
        $tblEmpresa = new Empresas_Ds_Empresa();

        $listDatos = array('emp_codigo' => $rsEmpresa['EMP_CODIGO']);

        if (!$tblEmpresa->rowExists($listDatos)) {
            $datosEmpresa = array(
                'emp_codigo'            => $rsEmpresa['EMP_CODIGO'],
                'emp_tdi_id'            => 7,
                'emp_tdi_codigo'        => $rsEmpresa['TIPODOC_CODIGO'],
                'emp_nombre'            => bmgIsoToUtf($rsEmpresa['EMP_RAZON_NOMBRE']),
                'emp_razon_social'      => bmgIsoToUtf($rsEmpresa['EMP_RAZON_NOMBRE']),
                'emp_ruc'               => $rsEmpresa['EMP_RUC_DOCUMENTO'],
                'emp_direccion'         => bmgIsoToUtf($rsEmpresa['EMP_DIRECCION']),
                'emp_estado'            => 1,
                'emp_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'emp_hora_registro'     => $fechaRegistro->format('H:i:s')
            );

            $idEmpresa = $tblEmpresa->insert($datosEmpresa);

            var_dump($idEmpresa);
        }
    }
}

regCronLog('Finalizó', 'syncEmpresa');
