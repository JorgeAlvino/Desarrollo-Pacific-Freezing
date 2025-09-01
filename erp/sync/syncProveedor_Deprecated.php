#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_lima.php');

regCronLog('Inició', 'syncProveedor');

//Sincronizar los datos ded la tabla *BDCOMUN.MAEPROV del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();

$rsEmpresas = $tblEmpresa->getAll(['emp_estado' => 1]);

if($rsEmpresas)
{
	foreach($rsEmpresas as $rsEmpresa)
	{
		$rsSqlProveedores = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEPROV');

					if(count($rsSqlProveedores) > 0)
					{
						foreach($rsSqlProveedores as $rsSqlProveedor)
						{
							$tblProveedor = new Main_Ds_Proveedor();

							$tblProveedorEmpresa = new Main_Ds_ProveedorEmpresa();

							$listDatos = array('prv_codigo' => $rsSqlProveedor['PRVCCODIGO']);

							$rsProveedor = $tblProveedor->getRow($listDatos);

							if($rsProveedor !== FALSE)
							{
								$listDatos = array('pve_emp_id' => $rsEmpresa['emp_id'], 'prv_codigo' => $rsSqlProveedor['PRVCCODIGO']);

								if(!$tblProveedorEmpresa->rowExists($listDatos))
								{
									$aliasProveedor = '';

									if(trim(bmgIsoToUtf($rsSqlProveedor['PRVCNOMBRE'])) != trim($rsProveedor['prv_nombre']))
									{
										$aliasProveedor = trim(bmgIsoToUtf($rsSqlProveedor['PRVCNOMBRE']));
									}

									$datosProveedorEmpresa = array('pve_emp_id' => $rsEmpresa['emp_id'],
																								 'pve_prv_id' => $rsProveedor['prv_id'],
																								 'pve_alias' => $aliasProveedor
																								);

									$tblProveedorEmpresa->insert($datosProveedorEmpresa);
								}
							}
							else
							{
								$datosProveedor = array('prv_codigo' => $rsSqlProveedor['PRVCCODIGO'],
																				'prv_nombre' => trim(bmgIsoToUtf($rsSqlProveedor['PRVCNOMBRE'])),
																				'prv_ruc' => $rsSqlProveedor['PRVCRUC'],
																				'prv_direccion' => trim(bmgIsoToUtf($rsSqlProveedor['PRVCDIRECC'])),
																				'prv_telefono_1' => trim($rsSqlProveedor['PRVCTELEF1'])
																				);

								$idProveedor = $tblProveedor->insert($datosProveedor);

								if($idProveedor !== FALSE)
								{
									$datosProveedorEmpresa = array('pve_emp_id' => $rsEmpresa['emp_id'],
																								 'pve_prv_id' => $idProveedor,
																								);

									$tblProveedorEmpresa->insert($datosProveedorEmpresa);									
								}
								var_dump($idProveedor);
							}
						}
					}
	}
}

regCronLog('Finalizó', 'syncProveedor');