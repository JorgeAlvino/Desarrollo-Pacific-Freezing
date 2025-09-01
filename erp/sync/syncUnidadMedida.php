#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

regCronLog('Inició', 'syncUnidadMedida');

//Sincronizar los datos ded la tabla *BDCOMUN.TABUNIMED del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();
$listDatos = array('emp_estado' => 1);
$rsEmpresas = $tblEmpresa->getAll($listDatos);

if($rsEmpresas)
{
	foreach($rsEmpresas as $rsEmpresa)
	{
		//if($rsEmpresa['emp_id'] == 18)
		//{
		$rsSqlUnidadesMedidas = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TABUNIMED');

		if(count($rsSqlUnidadesMedidas))
		{
			foreach($rsSqlUnidadesMedidas as $rsSqlUnidadMedida)
			{
				$tblUnidadMedida = new Articulos_Ds_UnidadMedida();

				$tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
							
				$listDatos = array('unm_codigo' => $rsSqlUnidadMedida['UM_ABREV']);

				$rsUnidadMedida = $tblUnidadMedida->getRow($listDatos);

				if($rsUnidadMedida !== FALSE)
				{
					$listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlUnidadMedida['UM_ABREV']);

					if(!$tblUnidadMedidaEmpresa->rowExists($listDatos))
					{
						$aliasUnidadMedida = '';

						if(trim(bmgIsoToUtf($rsSqlUnidadMedida['UM_NOMBRE'])) != trim($rsUnidadMedida['unm_nombre']))
						{
							$aliasUnidadMedida = trim(bmgIsoToUtf($rsSqlUnidadMedida['UM_NOMBRE']));
						}

						$datosUnidadMedidaEmpresa = array('une_emp_id' => $rsEmpresa['emp_id'],
																							'une_unm_id' => $rsUnidadMedida['unm_id'],
																							'une_alias' => $aliasUnidadMedida
																							);

						$tblUnidadMedidaEmpresa->insert($datosUnidadMedidaEmpresa);
					}
				}
				else
				{
					$datosUnidadMedida = array('unm_codigo' => $rsSqlUnidadMedida['UM_ABREV'],
																		 'unm_nombre' => trim(bmgIsoToUtf($rsSqlUnidadMedida['UM_NOMBRE'])),
																		 'unm_estado' => 1
																		);

					$idUnidadMedida = $tblUnidadMedida->insert($datosUnidadMedida);

					if($idUnidadMedida !== FALSE)
					{
						$datosUnidadMedidaEmpresa = array('une_emp_id' => $rsEmpresa['emp_id'],
																							'une_unm_id' => $idUnidadMedida,
																							);

						$tblUnidadMedidaEmpresa->insert($datosUnidadMedidaEmpresa);									
					}

					var_dump($idUnidadMedida);
				}							
			}
		}
		//} //aqui
	}
}

regCronLog('Finalizó', 'syncUnidadMedida');