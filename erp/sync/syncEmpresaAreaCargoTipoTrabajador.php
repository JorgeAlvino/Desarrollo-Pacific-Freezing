<?php
require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

$empresas = [
    19 => 'PLMSG',
    20 => 'PLPFZ',
    31 => 'PLPSW',
    31 => 'PLPSWAKA',
    42 => 'PLMARCAMPO',
    43 => 'PLPFM',
];

$fechaRegistro = (new DateTime())->format('Y-m-d H:i:s');

function syncEmpresaArea()
{
    global $empresas, $fechaRegistro;
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    regCronLog('Inició', 'syncEmpresaArea');
    foreach ($empresas as $keyEmpresa => $empresa) {
        $areas = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'AREASTRAB');
        foreach ($areas as $area) {
            $dataEmpresaArea = [
                'ema_codigo' => $area['CODCCOSTO'],
                'ema_emp_id' => $keyEmpresa,
            ];
            $rsEmpresaArea = $tblEmpresaArea->getRow($dataEmpresaArea);
            $dataEmpresaArea['ema_area'] = trim(bmgIsoToUtf($area['NOMBRE']));
            $dataEmpresaArea['ema_estado'] = 1;
            $dataEmpresaArea['ema_fecha_sync'] = $fechaRegistro;
            if ($rsEmpresaArea === false) {
                $tblEmpresaArea->insert($dataEmpresaArea);
            } else {
                $tblEmpresaArea->update($dataEmpresaArea, ['conditions' => 'ema_id = ?', 'bind' => [$rsEmpresaArea['ema_id']]]);
            }
        }
    }
    regCronLog('Finalizó', 'syncEmpresaArea');
}

function syncEmpresaCargo()
{
    global $empresas, $fechaRegistro;
    $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
    regCronLog('Inició', 'syncEmpresaCargo');
    foreach ($empresas as $keyEmpresa => $empresa) {
        $cargos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'CARGOS');
        foreach ($cargos as $cargo) {
            $dataEmpresaCargo = [
                'emc_codigo' => $cargo['CODIGO'],
                'emc_emp_id' => $keyEmpresa,
            ];
            $rsEmpresaCargo = $tblEmpresaCargo->getRow($dataEmpresaCargo);
            $dataEmpresaCargo['emc_cargo'] = trim(bmgIsoToUtf($cargo['CARGO']));
            $dataEmpresaCargo['emc_estado'] = 1;
            $dataEmpresaCargo['emc_fecha_sync'] = $fechaRegistro;
            if ($rsEmpresaCargo === false) {
                $tblEmpresaCargo->insert($dataEmpresaCargo);
            } else {
                $tblEmpresaCargo->update($dataEmpresaCargo, ['conditions' => 'emc_id = ?', 'bind' => [$rsEmpresaCargo['emc_id']]]);
            }
        }
    }
    regCronLog('Finalizó', 'syncEmpresaCargo');
}

function syncEmpresaTipoTrabajador()
{
    global $empresas, $fechaRegistro;
    $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
    regCronLog('Inició', 'syncEmpresaTipoTrabajador');
    foreach ($empresas as $keyEmpresa => $empresa) {
        $tipoTrabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TIPOSTRAB');
        foreach ($tipoTrabajadores as $tipoTrabajador) {
            $dataEmpresaTipoTrabajador = [
                'etr_codigo' => $tipoTrabajador['TIPTRAB'],
                'etr_emp_id' => $keyEmpresa,
            ];
            $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow($dataEmpresaTipoTrabajador);
            $dataEmpresaTipoTrabajador['etr_descripcion'] = trim(bmgIsoToUtf($tipoTrabajador['DESCRIP']));
            $dataEmpresaTipoTrabajador['etr_estado'] = 1;
            $dataEmpresaTipoTrabajador['etr_fecha_sync'] = $fechaRegistro;
            if ($rsEmpresaTipoTrabajador === false) {
                $tblEmpresaTipoTrabajador->insert($dataEmpresaTipoTrabajador);
            } else {
                $tblEmpresaTipoTrabajador->update($dataEmpresaTipoTrabajador, ['conditions' => 'etr_id = ?', 'bind' => [$rsEmpresaTipoTrabajador['etr_id']]]);
            }
        }
    }
    regCronLog('Finalizó', 'syncEmpresaTipoTrabajador');
}

regCronLog('Inició', 'syncEmpresaAreaCargoTipoTrabajador');
syncEmpresaArea();
syncEmpresaCargo();
syncEmpresaTipoTrabajador();
regCronLog('Finalizó', 'syncEmpresaAreaCargoTipoTrabajador');
