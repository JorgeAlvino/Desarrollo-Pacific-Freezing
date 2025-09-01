#! /bin/php -c /etc/php.ini

<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_lima.php');

$codigoArticulo = $argv[1];
$idEmpresa = $argv[2];
$idAlmacen = $argv[3];

if ($codigoArticulo != '' && $idEmpresa != '' && $idAlmacen != '') {
	$tblEmpresa = new Empresas_Ds_Empresa();

	$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $idEmpresa]);

	if ($rsEmpresa !== FALSE) {
		$rsSqlArticulos = getMainSelectWhere('_MAIN_SELECT_WHERE', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART', 'ACODIGO', $codigoArticulo);

		if (count($rsSqlArticulos) > 0) {
			//Creado por Carlos Rivera
			//$tblArticulo $estadoArticulo y el if else
			//foreach ya existía antes
			//Verificar si el artículo se encuentra eliminado
			$tblArticuloEstado = new Articulos_Ds_Articulo();
			$estadoArticulo = $tblArticuloEstado->estadoArticulo($codigoArticulo);
			if ($estadoArticulo == 1) {
				foreach ($rsSqlArticulos as $rsSqlArticulo) {
					$tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
					$listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);
					$rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
					if ($rsArticuloFamiliaEmpresa === FALSE) {
						$rsArticuloFamiliaEmpresa['afa_id'] = 0;
					}

					$tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
					$listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);
					$rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);
					if ($rsArticuloLineaEmpresa === FALSE) {
						$rsArticuloLineaEmpresa['ali_id'] = 0;
					}

					$tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();
					$listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'agr_codigo' => $rsSqlArticulo['AGRUPO']);
					$rsArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->getRow($listDatos);
					if ($rsArticuloGrupoEmpresa === FALSE) {
						$rsArticuloGrupoEmpresa['agr_id'] = 0;
					}

					$tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();
					$listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'aca_codigo' => $rsSqlArticulo['AMARCA']);
					$rsArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->getRow($listDatos);
					if ($rsArticuloCategoriaEmpresa === FALSE) {
						$rsArticuloCategoriaEmpresa['aca_id'] = 0;
					}

					$tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
					$listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlArticulo['AUNIDAD']);
					$rsUnidadMedidaEmpresa = $tblUnidadMedidaEmpresa->getRow($listDatos);
					if ($rsUnidadMedidaEmpresa === FALSE) {
						$rsUnidadMedidaEmpresa['unm_id'] = 0;
					}

					$tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();
					$listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlArticulo['ATIPO']);
					$rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);
					if ($rsArticuloTipoEmpresa === FALSE) {
						$rsArticuloTipoEmpresa['ati_id'] = 0;
					}

					$tblMoneda = new Main_Ds_Moneda();
					$listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
					$rsMoneda = $tblMoneda->getRow($listDatos);

					if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
						$tblArticulo = new Articulos_Ds_Articulo();

						$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

						$listDatos = array(
							'art_ati_id' => $rsArticuloTipoEmpresa['ati_id'],
							'art_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
							'art_aca_id' => $rsArticuloCategoriaEmpresa['aca_id'],
							'art_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
							'art_agr_id' => $rsArticuloGrupoEmpresa['agr_id'],
							'art_unm_id' => $rsUnidadMedidaEmpresa['unm_id'],
							'art_codigo' => $rsSqlArticulo['ACODIGO'],
							'art_estado' => 1,
						);

						$rsArticulo = $tblArticulo->getRow($listDatos);

						if ($rsArticulo !== FALSE) {
							$idArticulo = $rsArticulo['art_id'];

							$listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);

							if (!$tblArticuloEmpresa->rowExists($listDatos)) {
								$aliasArticulo = '';

								if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
									$aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
								}

								$datosArticuloEmpresa = array(
									'are_emp_id' => $rsEmpresa['emp_id'],
									'are_art_id' => $rsArticulo['art_id'],
									'are_alias' => $aliasArticulo
								);

								$tblArticuloEmpresa->insert($datosArticuloEmpresa);
							}

							$tblArticulo->update(['art_nombre' => bmgIsoToUtf($rsSqlArticulo['ADESCRI'])], array('conditions' => 'art_id = ?', 'bind' => array($idArticulo)));
						} else { //Si no existe el artículo o no cumple las condiciones de $tblArticulo->getRow($listDatos)/Psdt: se puede llegar a duplicar el articulo

							//Agregado por Carlos Rivera
							//Primero veremos si existen artículos con el mismo art_codigo
							$tblArticuloDuplicados = new Articulos_Ds_Articulo();

							$listDatos = array(
								'art_codigo' => $rsSqlArticulo['ACODIGO']
							);

							$rsArticulosDuplicados = $tblArticuloDuplicados->getAll($listDatos);

							//Si ya existen artículos con el mismo código, los deshabilitamos: art_estado = 0
							if (count($rsArticulosDuplicados) > 0) {
								(new R())->update(TBL_ARTICULO, ['art_estado' => 0], 'art_codigo', $rsSqlArticulo['ACODIGO']);
							}

							//Una vez deshabilitados los artículos con código duplicado, procedemos a crear el artículo
							$fechaRegistro = new DateTime();

							$datosArticulo = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
								'art_ati_id'			=> $rsArticuloTipoEmpresa['ati_id'],
								'art_afa_id'			=> $rsArticuloFamiliaEmpresa['afa_id'],
								'art_aca_id'			=> $rsArticuloCategoriaEmpresa['aca_id'],
								'art_ali_id'			=> $rsArticuloLineaEmpresa['ali_id'],
								'art_agr_id'			=> $rsArticuloGrupoEmpresa['agr_id'],
								'art_unm_id'			=> $rsUnidadMedidaEmpresa['unm_id'],
								'art_mon_id'			=> $rsMoneda['mon_id'],
								'art_prv_id'			=> $idProveedor,
								'art_codigo'			=> $rsSqlArticulo['ACODIGO'],
								'art_nombre'			=> trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),
								'art_precio'			=> $rsSqlArticulo['APRECIO'],
								'art_descuento'			=> $rsSqlArticulo['ADESCTO'],
								'art_precio_compra'		=> $rsSqlArticulo['APRECOM'],
								'art_fecha_vencimiento'	=> $fechaVencimientoFormat,
								'art_estado'			=> 1,
								'art_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
								'art_hora_registro'		=> $fechaRegistro->format('H:i:s'),
							);
							//var_dump($rsSqlArticulo); exit();
							$idArticulo = $tblArticulo->insert($datosArticulo);

							if ($idArticulo !== FALSE) {
								$datosArticuloEmpresa = array(
									'are_emp_id' => $rsEmpresa['emp_id'],
									'are_art_id' => $idArticulo,
								);

								$tblArticuloEmpresa->insert($datosArticuloEmpresa);
							}
						}

						//actualizar o registrar el stock
						if ($idArticulo != '') {
							$rsSqlStocks = getMainSelectWhere('_MAIN_SELECT_WHERE', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART', 'STCODIGO', $codigoArticulo);

							$tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

							$tblArticuloStock = new Articulos_Ds_ArticuloStock();

							$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

							$forzarRegistro = TRUE;

							if (count($rsSqlStocks) > 0) {
								foreach ($rsSqlStocks as $rsSqlStock) {
									$listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

									$rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

									if ($rsEmpresaOrganizancion !== FALSE) {
										//$listDatos = array('art_codigo' => trim($rsSqlStock['STCODIGO']), 'are_emp_id' => $rsEmpresa['emp_id']);
										$listDatos = array('are_art_id' => $idArticulo, 'are_emp_id' => $rsEmpresa['emp_id']);

										$rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

										if ($rsArticuloEmpresa !== FALSE) {
											if ($rsEmpresaOrganizancion['emo_id'] == $idAlmacen) {
												$forzarRegistro = FALSE;
											}
											
											$listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $codigoArticulo);

                        					$rsArticuloStocks = $tblArticuloStock->getAll($listDatos);

											//$listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsSqlStock['STCODIGO']);
											$listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_id' => $idArticulo);

											$rsArticuloStock = $tblArticuloStock->getRow($listDatos);

											if ($rsArticuloStock !== FALSE) {
												
												array_pop($rsArticuloStocks);
												
												$datosArticuloStock = array(
													'ars_disponible' => $rsSqlStock['STSKDIS'],
													'ars_precio' => $rsSqlStock['STKPREPRO'],
													'ars_ultimo' => $rsSqlStock['STKPREULT'],
													'ars_precio_venta' => ($rsArticuloStock['ars_precio_venta'] == NULL) ? end($rsArticuloStocks)['ars_precio_venta'] : $rsArticuloStock['ars_precio_venta'] 
												);
												
												$rsArticuloStocksReverse = array_reverse($rsArticuloStocks);
												
												foreach($rsArticuloStocksReverse as $rsItem){
													
													if($datosArticuloStock['ars_precio_venta'] == NULL){
														
														$datosArticuloStock['ars_precio_venta'] = $rsItem['ars_precio_venta'];
													}
												}
										
												$tblArticuloStock->update($datosArticuloStock, array('conditions' => 'ars_id = ?', 'bind' => array($rsArticuloStock['ars_id'])));
												
											} else {
												$datosArticuloStock = array(
													'ars_emp_id' => $rsEmpresa['emp_id'],
													'ars_art_id' => $idArticulo,
													'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
													'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
													'ars_disponible' => $rsSqlStock['STSKDIS'],
													'ars_precio' => $rsSqlStock['STKPREPRO'],
													'ars_ultimo' => $rsSqlStock['STKPREULT'],
													'ars_precio_venta' => (end($rsArticuloStocks)['ars_precio_venta'] == '') ?  NULL :  end($rsArticuloStocks)['ars_precio_venta']
												);
												
												$rsArticuloStocksReverse = array_reverse($rsArticuloStocks);
												
												foreach($rsArticuloStocksReverse as $rsItem){
													
													if($datosArticuloStock['ars_precio_venta'] == NULL){
														
														$datosArticuloStock['ars_precio_venta'] = $rsItem['ars_precio_venta'];
													}
												}
												
												$idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);
											}
										}
									}
								}
							}

							//forzar el registro
							if ($forzarRegistro) {
								$listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $idAlmacen, 'ars_art_id' => $idArticulo);

								$rsArticuloStock = $tblArticuloStock->getRow($listDatos);

								if ($rsArticuloStock === FALSE) {
									$datosArticuloStock = array(
										'ars_emp_id' => $rsEmpresa['emp_id'],
										'ars_art_id' => $idArticulo,
										'ars_emo_id' => $idAlmacen,
										'ars_art_codigo' => $codigoArticulo,
										'ars_disponible' => 0,
										'ars_precio' => 0,
										'ars_ultimo' => 0
									);
									//var_dump($datosArticuloStock);
									$idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);
								}
							}

							$response = ['status' => 2, 'articulo_id' => $idArticulo, 'msj' => 'Se ha completado exitosamente, el proceso de actualizacion'];

							echo json_encode($response);
						}
					} else {
						$response = ['status' => 1, 'msj' => 'No esta bien definido los datos necesarios para el filtrado'];

						echo json_encode($response);
					}
				}
			} else {
				$response = ['status' => 1, 'msj' => 'Código deshabilitado'];

				echo json_encode($response);
			}
		} else {
			$response = ['status' => 1, 'msj' => 'No se encuentra el código en la empresa indicada'];

			echo json_encode($response);
		}
	}
} else {
	$response = ['status' => 1, 'msj' => 'No estan definido los datos necesarios'];

	echo json_encode($response);
}
