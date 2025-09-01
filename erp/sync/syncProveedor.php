#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_lima.php');

regCronLog('Inició', 'syncProveedor');

//Sincronizar los datos ded la tabla *BDCOMUN.MAEPROV del MSSQL

$tblEmpresa = new Empresas_Ds_Empresa();

$rsEmpresas = $tblEmpresa->getAll(['emp_estado' => 1]);

$arrayAnexo = ['04'];

if($rsEmpresas)
{
	foreach($rsEmpresas as $rsEmpresa)
	{

		$listaIds = stripcslashes(addslashes("''" . implode("'', ''", $arrayAnexo) . "''"));
	
		$rsSqlProveedores = getWhereIn('_GET_WHERE_IN', $rsEmpresa['emp_codigo'] . 'BDCONTABILIDAD', 'ANEXO', 'TIPOANEX_CODIGO', $listaIds);

					if(count($rsSqlProveedores) > 0)
					{
						foreach($rsSqlProveedores as $rsSqlProveedor)
						{
							$tblProveedor = new Main_Ds_Proveedor();

							$tblProveedorEmpresa = new Main_Ds_ProveedorEmpresa();

							$listDatos = array('prv_codigo' => $rsSqlProveedor['ANEX_CODIGO']);

							$rsProveedor = $tblProveedor->getRow($listDatos);

							if($rsProveedor !== FALSE)
							{
								$datosUpdateProveedor = array('prv_nombre' => trim(bmgIsoToUtf($rsSqlProveedor['ANEX_DESCRIPCION'])),
																							'prv_ruc' => $rsSqlProveedor['ANEX_RUC'],
																							'prv_direccion' => trim(bmgIsoToUtf($rsSqlProveedor['ANEX_DIRECCION'])),
																							'prv_telefono_1' => trim($rsSqlProveedor['ANEX_TELEFONO'])
																							);
								
								$tblProveedor->update($datosUpdateProveedor, ['conditions' => 'prv_id = ?', 'bind' => [$rsProveedor['prv_id']]]);

								$listDatos = array('pve_emp_id' => $rsEmpresa['emp_id'], 'prv_codigo' => $rsSqlProveedor['ANEX_CODIGO']);

								if(!$tblProveedorEmpresa->rowExists($listDatos))
								{
									$aliasProveedor = '';

									if(trim(bmgIsoToUtf($rsSqlProveedor['ANEX_DESCRIPCION'])) != trim($rsProveedor['prv_nombre']))
									{
										$aliasProveedor = trim(bmgIsoToUtf($rsSqlProveedor['ANEX_DESCRIPCION']));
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
								$datosProveedor = array('prv_codigo' => $rsSqlProveedor['ANEX_CODIGO'],
																				'prv_nombre' => trim(bmgIsoToUtf($rsSqlProveedor['ANEX_DESCRIPCION'])),
																				'prv_ruc' => $rsSqlProveedor['ANEX_RUC'],
																				'prv_direccion' => trim(bmgIsoToUtf($rsSqlProveedor['ANEX_DIRECCION'])),
																				'prv_telefono_1' => trim($rsSqlProveedor['ANEX_TELEFONO'])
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