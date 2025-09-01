#! /bin/php -c /etc/php.ini
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncArticuloGrupo');

//sincronizar los datos de la tabla *BDCOMUN.GRUPO del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if ($rsEmpresas) {
	foreach ($rsEmpresas as $rsEmpresa) {
		$rsSqlArticulosGrupos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'GRUPO');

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

regCronLog('Finalizó', 'syncArticuloGrupo');
