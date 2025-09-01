#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncAlmacen');

//Sincronizar los datos ded la tabla *BDCOMUN.TABALM del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();

$rsEmpresas = $tblEmpresa->getAll();

if ($rsEmpresas) {
    foreach ($rsEmpresas as $rsEmpresa) {
        $rsSqlAlmacenes = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TABALM');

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
                        'emo_emp_id'            => $rsEmpresa['emp_id'],
                        'emo_codigo'            => $rsSqlAlmacen['TAALMA'],
                        'emo_organizacion'      => trim(bmgIsoToUtf($rsSqlAlmacen['TADESCRI'])),
                        'emo_descripcion'       => trim(bmgIsoToUtf($rsSqlAlmacen['TADISTRI'])),
                        'emo_direccion'         => trim(bmgIsoToUtf($rsSqlAlmacen['TADIRECC'])),
                        'emo_telefono'          => trim($rsSqlAlmacen['TATELEFO']),
                        'emo_padre_id'          => 0,
                        'emo_principal_id'      => 0,
                        'emo_estado'            => 1,
                        'emo_ati_id'            => $tipoAlmacen != '' ? $tipoAlmacen : NULL,
                        'emo_tactlnum_'         => $rsSqlAlmacen['TACTLNUM'],
                        'emo_tipo_almacen_'     => $rsSqlAlmacen['TIPO_ALMACEN'],
                        'emo_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'emo_hora_registro'     => $fechaRegistro->format('H:i:s')
                    );

                    $idAlmacen = $tblAlmacen->insert($datosAlmacen);

                    var_dump($idAlmacen);
                }
            }
        }
    }
}

regCronLog('Finalizó', 'syncAlmacen');
