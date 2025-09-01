<?php
	
	//Entidad de DB:Webapp Table:ws_fct_comprobante_retencion

	class Retenciones_Ds_FctComprobanteRetencion extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_COMPROBANTE_RETENCION;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getRetencionesOrigen($params = '')
		{

			$listaCampos = ['retencion_empresa' => 'cre_emp_id',
											'serie' => 'cre_serie',
											'numero' => 'cre_codigo',
											'fecha_emision' => 'cre_fecha_emision',
											'ruc' => 'cre_cli_nro_documento',
											'razon_social' => 'cre_cli_nombre',
											'tasa_retencion' => 'cre_tasa_retencion',
											'regimen' => 'cre_regimen',
											'importe_total_retenido' => 'cre_importe_total_retenido',
											'importe_total_pagado' => 'cre_importe_total_pagado',
											'tipo_moneda' => 'cre_9_tasa_retencion',
											'retencion_estado' => 'cre_estado',
											'fecha_registro' => 'cre_fecha_registro'];

			
			 	/*"eq" (equal to)
				"neq" (not equal to)
				"isnull" (is equal to null)
				"isnotnull" (is not equal to null)
				"lt" (less than)
				"lte" (less than or equal to)
				"gt" (greater than)
				"gte" (greater than or equal to)
				"startswith"
				"endswith"
				"contains"
				"doesnotcontain"
				"isempty"
				"isnotempty"*/

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['cr' => TBL_FCT_COMPROBANTE_RETENCION])
					->where('cr.cre_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$idEmpresaActiva = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

			$sql->where('cr.cre_emp_id = :empresa', array('empresa' => $idEmpresaActiva), TRUE);

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

			if($rsPersonaUsuario !== FALSE)
			{
				foreach($rsPersonaUsuario as $item)
				{
					$listaItems[] = $item['usu_id'];
				}

				$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

				if($whereOrCreator)
				{
					$sql->whereOr('cre_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
				else
				{
					$sql->where('cre_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
			}
			else
			{
				$sql->where('cre_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
			}


			$order = 'cr.cre_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{//echo count($params[0]->filter->filters);

					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}


			$sql->prepare();

			//echo $sql->query();
			//var_dump($sql->debug());

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}

		public function getRetencionesAdministrador($params = '')
		{

			$listaCampos = ['retencion_empresa' => 'cre_emp_id',
											'serie' => 'cre_serie',
											'numero' => 'cre_codigo',
											'fecha_emision' => 'cre_fecha_emision',
											'ruc' => 'cre_cli_nro_documento',
											'razon_social' => 'cre_cli_nombre',
											'tasa_retencion' => 'cre_tasa_retencion',
											'regimen' => 'cre_regimen',
											'importe_total_retenido' => 'cre_importe_total_retenido',
											'importe_total_pagado' => 'cre_importe_total_pagado',
											'tipo_moneda' => 'cre_9_tasa_retencion',
											'retencion_estado' => 'cre_estado',
											'fecha_registro' => 'cre_fecha_registro'];

			
			 	/*"eq" (equal to)
				"neq" (not equal to)
				"isnull" (is equal to null)
				"isnotnull" (is not equal to null)
				"lt" (less than)
				"lte" (less than or equal to)
				"gt" (greater than)
				"gte" (greater than or equal to)
				"startswith"
				"endswith"
				"contains"
				"doesnotcontain"
				"isempty"
				"isnotempty"*/

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			/*$sql->select()
					->from(['dc' => TBL_FCT_DOCUMENTO], ['doc_id', 'doc_dos_serie', 'doc_codigo','doc_cli_id', 'doc_cli_nombre', 'doc_total_gravadas',' doc_total_inafectas', 'doc_total_exoneradas', 'doc_total_gratuitas', 'doc_otros_cargos', 'doc_igv', 'doc_total', 'doc_estado', 'doc_fecha_registro', 'doc_hora_registro'])
					->joinLeft(['dt' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = dt.tdd_id', ['tdd_id', 'tdd_nombre'])
					->joinLeft(['cl' => TBL_CLIENTE], 'dc.doc_cli_id = cl.cli_id', ['cli_razon_social'])
					->joinLeft(['mn' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = mn.tim_id', ['tim_descripcion','tim_simbolo'])
					->where('dc.doc_eliminado = :eliminado', ['eliminado' => 0], TRUE);
					//->order('dc.doc_id DESC');*/
			$sql->select()
					->from(['cr' => TBL_FCT_COMPROBANTE_RETENCION])
					->where('cr.cre_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$idEmpresaActiva = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

			$sql->where('cr.cre_emp_id = :empresa', array('empresa' => $idEmpresaActiva), TRUE);

			$order = 'cr.cre_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{//echo count($params[0]->filter->filters);

					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}


			$sql->prepare();

			//echo $sql->query();
			//var_dump($sql->debug());

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}



		public function getRetenciones($params = '')
		{

			$listaCampos = ['retencion_empresa' => 'cre_emp_id',
											'serie' => 'cre_serie',
											'numero' => 'cre_codigo',
											'fecha_emision' => 'cre_fecha_emision',
											'ruc' => 'cre_cli_nro_documento',
											'razon_social' => 'cre_cli_nombre',
											'tasa_retencion' => 'cre_tasa_retencion',
											'regimen' => 'cre_regimen',
											'importe_total_retenido' => 'cre_importe_total_retenido',
											'importe_total_pagado' => 'cre_importe_total_pagado',
											'tipo_moneda' => 'cre_9_tasa_retencion',
											'retencion_estado' => 'cre_estado',
											'fecha_registro' => 'cre_fecha_registro'];

			
			 	/*"eq" (equal to)
				"neq" (not equal to)
				"isnull" (is equal to null)
				"isnotnull" (is not equal to null)
				"lt" (less than)
				"lte" (less than or equal to)
				"gt" (greater than)
				"gte" (greater than or equal to)
				"startswith"
				"endswith"
				"contains"
				"doesnotcontain"
				"isempty"
				"isnotempty"*/

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['cr' => TBL_FCT_COMPROBANTE_RETENCION])
					->where('cr.cre_eliminado = :eliminado', ['eliminado' => 0], TRUE)
					->where('cr.cre_estado = :estado', ['estado' => 1], TRUE);

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

			if($rsPersonaUsuario !== FALSE)
			{
				foreach($rsPersonaUsuario as $item)
				{
					$listaItems[] = $item['usu_id'];
				}

				$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

				if($whereOrCreator)
				{
					$sql->whereOr('cre_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
				else
				{
					$sql->where('cre_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
			}
			else
			{
				$sql->where('cre_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
			}


			$order = 'cr.cre_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{//echo count($params[0]->filter->filters);

					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}


			$sql->prepare();

			//echo $sql->query();
			//var_dump($sql->debug());

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}


		public function actualizarEstado($idRetencion = '', $estado = '')
		{
			if($idRetencion != '' && $estado != '')
			{
				//registro sucesos
				global $scs;

				//registro notificacion
				global $ntf;

				$listaEstadoRetencion = array(1 => HITO_FCT_RETENCION_INGRESADO,
														 	 			  2 => HITO_FCT_RETENCION_APROBADO,
														 			 		3 => HITO_FCT_RETENCION_ENVIADO);

				$listaEstadoRetencionDetalle = array(1 => HITO_FCT_RETENCION_ITEM_INGRESADO,
														 					 	  	 2 => HITO_FCT_RETENCION_ITEM_APROBADO,
														 			 					 3 => HITO_FCT_RETENCION_ITEM_ENVIADO);

				$this->update(array('cre_estado' => $estado), array('conditions' => 'cre_id = ?', 'bind' => array($idRetencion)));
				
				/*registrar suceso*/ //ojo con los datos de empresa y almacen
				$idSuceso = $scs->registrarSuceso(PROC_FCT_RETENCION, $idRetencion, $listaEstadoRetencion[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

				if($idSuceso !== FALSE)
				{
					if($estado == 1) // Retencion Ingresado
					{
						$ntf->notificarIngresoRetencion($idSuceso, $idRetencion);						
					}
				}

				$tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

				$tblFctRetencionDetalle->update(array('crd_estado' => $estado), array('conditions' => 'crd_cre_id = ?', 'bind' => array($idRetencion)));

				$rsFctRetencionDetalle = $tblFctRetencionDetalle->getAll(array('crd_cre_id' => $idRetencion));

				if($rsFctRetencionDetalle !== FALSE)
				{
					foreach ($rsFctRetencionDetalle as $item)
					{
						/*registrar suceso*/ //ojo con los datos de empresa y almacen
						$scs->registrarSuceso(PROC_FCT_RETENCION_ITEM, $item['prd_id'], $listaEstadoRetencionDetalle[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);					
					}
				}exit();
			}
		}
	}