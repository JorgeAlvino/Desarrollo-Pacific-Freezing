<?php
	
	//Entidad de DB:Webapp Table:ws_sol_solicitud_efectivo

	class Solicitudes_Ds_SolSolicitudEfectivo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_sol_solicitud_efectivo';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getLastInsertId()
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('se' => TBL_SOL_SOLICITUD_EFECTIVO), array('sef_id'))
					//->where('se.csi_usu_creador = ?', $_SESSION[FE_USER_SESSION]['usu_id'])
					->order('se.sef_hora_registro DESC');

			$sql->prepare();

			$LastInsertId = $sql->fetchRow();

			if(count($LastInsertId) > 0)
			{
				return $LastInsertId;
			}

			return FALSE;
		}

		public function getCorrelativo($idEmpresa)
		{
			if($idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();

				$tblPeriodo = new Main_Ds_Periodo();

				$rsPeriodo = $tblPeriodo->getPeriodoActual();

				$sql->select()
						->from(array('se' => TBL_SOL_SOLICITUD_EFECTIVO), array('actual'=>'MAX(sef_correlativo)'))					
						->where('sef_prd_id = ?', $rsPeriodo['prd_id'])
						->where('sef_emp_id_origen = ?', $idEmpresa);
						
				$sql->prepare();

				$rsRecord = $sql->fetchRow();

				if($rsRecord['actual'] !== NULL)
				{
					return $rsRecord['actual'];
				}
				else
				{
					return 0;
				}
			}

			return FALSE;
		}		

		public function getSolicitudesEfectivoAdministrador($params = '')
		{
			$listaCampos = ['idsolicitud' => 'se.sef_id',											
											'periodo'     => 'pr.prd_periodo',
											'codigo'			=> 'se.sef_codigo',
											'semana'     	=> 'ps.pds_numero',
											'empresa'     => 'em.emp_nombre',
											'area' 				=> 'ea.ema_area',
											'localidad'   => 'lo.loc_nombre',
											'f_registro'  => 'se.sef_fecha_registro',
											'h_registro'  => 'se.sef_hora_registro',
											'creador'  	 	=> 'CONCAT_WS(" ",prs_nombres,prs_apellido_paterno,prs_apellido_materno)',
											'estado'   		=> 'se.sef_estado'];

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
					->from(array('se' => TBL_SOL_SOLICITUD_EFECTIVO), array('sef_id', 'sef_codigo', 'sef_fecha_registro', 'sef_hora_registro', 'sef_estado', 'sef_usu_id_creador'))
					->joinLeft(array('pr' => TBL_PERIODO), 'se.sef_prd_id = pr.prd_id', array('prd_id', 'prd_periodo'))
					->joinLeft(array('ps' => TBL_PERIODO_SEMANA), 'se.sef_pds_id = ps.pds_id', array('pds_numero'))
					->joinLeft(array('em' => TBL_EMPRESA), 'se.sef_emp_id_origen = em.emp_id', array('emp_nombre'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.sef_ema_id_origen = ea.ema_id', array('ema_area'))
					->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.sef_loc_id = lo.loc_id', array('loc_nombre'))
					->joinLeft(array('us' => TBL_USUARIO), 'se.sef_usu_id_creador = us.usu_id', array('usu_id'))
					->joinLeft(array('pe' => TBL_PERSONA), 'us.usu_prs_id = pe.prs_id', array('creador' => 'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)'))
					->where('sef_eliminado = :eliminado', array('eliminado' => 0), TRUE);

			$idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

			$sql->where('sef_emp_id_origen = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
			
			$order = 'se.sef_id DESC';

			if($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{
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
									if($iFilter->field == 'f_registro')// Excepción para campo del tipo fecha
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
								if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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
									if($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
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
								if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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

		public function getSolicitudesEfectivoFinanzas($params = '')
		{
			$listaCampos = ['idsolicitud' => 'se.csi_id',											
											'periodo'     => 'pr.prd_periodo',
											'semana'     	=> 'ps.pds_numero',
											'empresa'     => 'em.emp_nombre',
											'area' 				=> 'ea.ema_area',
											'localidad'   => 'lo.loc_nombre',
											'f_registro'  => 'se.csi_fecha_registro',
											'h_registro'  => 'se.csi_hora_registro',
											'creador'  	 	=> 'CONCAT_WS(" ",prs_nombres,prs_apellido_paterno,prs_apellido_materno)',
											'estado'   		=> 'se.csi_estado'];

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
					->from(array('se' => TBL_SOL_SOLICITUD_EFECTIVO), array('sef_id', 'sef_fecha_registro', 'sef_hora_registro', 'sef_estado', 'sef_usu_id_creador'))
					->joinLeft(array('pr' => TBL_PERIODO), 'se.sef_prd_id = pr.prd_id', array('prd_periodo'))
					->joinLeft(array('ps' => TBL_PERIODO_SEMANA), 'se.sef_pds_id = ps.pds_id', array('pds_numero'))
					->joinLeft(array('em' => TBL_EMPRESA), 'se.sef_emp_id_origen = em.emp_id', array('emp_nombre'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.sef_ema_id_origen = ea.ema_id', array('ema_area'))
					->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.sef_loc_id = lo.loc_id', array('loc_nombre'))
					->joinLeft(array('us' => TBL_USUARIO), 'se.sef_usu_id_creador = us.usu_id', array('usu_id'))
					->joinLeft(array('pe' => TBL_PERSONA), 'us.usu_prs_id = pe.prs_id', array('creador' => 'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)'))
					//->where('sef_estado > :estado', array('estado' => 1), TRUE)
					->where('sef_eliminado = :eliminado', array('eliminado' => 0), TRUE); 

			$idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

			$sql->where('sef_emp_id_origen = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
			
			$order = 'se.sef_id DESC';

			if($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{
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
									if($iFilter->field == 'f_registro')// Excepción para campo del tipo fecha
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
								if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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
									if($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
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
								if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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

		public function getSolicitudesEfectivoOrigen($params = '')
		{
			$listaCampos = ['idsolicitud' => 'se.csi_id',											
											'periodo'     => 'pr.prd_periodo',
											'semana'     	=> 'ps.pds_numero',
											'empresa'     => 'em.emp_nombre',
											'area' 				=> 'ea.ema_area',
											'localidad'   => 'lo.loc_nombre',
											'f_registro'  => 'se.csi_fecha_registro',
											'h_registro'  => 'se.csi_hora_registro',
											'creador'  	 	=> 'CONCAT_WS(" ",prs_nombres,prs_apellido_paterno,prs_apellido_materno)',
											'estado'   		=> 'se.csi_estado'];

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
					->from(array('se' => TBL_SOL_SOLICITUD_EFECTIVO), array('sef_id', 'sef_fecha_registro', 'sef_hora_registro', 'sef_estado', 'sef_usu_id_creador'))
					->joinLeft(array('pr' => TBL_PERIODO), 'se.sef_prd_id = pr.prd_id', array('prd_periodo'))
					->joinLeft(array('ps' => TBL_PERIODO_SEMANA), 'se.sef_pds_id = ps.pds_id', array('pds_numero'))
					->joinLeft(array('em' => TBL_EMPRESA), 'se.sef_emp_id_origen = em.emp_id', array('emp_nombre'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.sef_ema_id_origen = ea.ema_id', array('ema_area'))
					->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.sef_loc_id = lo.loc_id', array('loc_nombre'))
					->joinLeft(array('us' => TBL_USUARIO), 'se.sef_usu_id_creador = us.usu_id', array('usu_id'))
					->joinLeft(array('pe' => TBL_PERSONA), 'us.usu_prs_id = pe.prs_id', array('creador' => 'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)'))
					->where('sef_eliminado = :eliminado', array('eliminado' => 0), TRUE);

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_SOLICITUDES);

			if($rsPersonaUsuario !== FALSE)
			{
				foreach($rsPersonaUsuario as $item)
				{
					$listaItems[] = $item['usu_id'];
				}

				$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

				if($whereOrCreator)
				{
					$sql->whereOr('sef_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
				else
				{
					$sql->where('sef_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
			}
			else
			{
				$sql->where('sef_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
			}
			
			$order = 'se.sef_id DESC';

			if($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{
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
									if($iFilter->field == 'f_registro')// Excepción para campo del tipo fecha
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
								if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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
									if($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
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
								if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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

		public function actualizarEstadoSolicitud($idSolicitud = '', $estado = '') 
		{
			if($idSolicitud != '' && $estado != '')
			{
				// Registro sucesos
				global $scs;

				//registro notificacion
				global $ntf;

				$listaEstadoSolicitud = [	1 => HITO_SOLICITUD_EFECTIVO_INGRESADO,
														 			2 => HITO_SOLICITUD_EFECTIVO_APROBADO,
														 			3 => HITO_SOLICITUD_EFECTIVO_ENTREGADO,
														 			4 => HITO_SOLICITUD_EFECTIVO_TERMINADO ];

				$this->update(['sef_estado' => $estado], ['conditions' => 'sef_id = ?', 'bind' => [$idSolicitud]]);
				
				// Registrar suceso
				$idSuceso = $scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO, $idSolicitud, $listaEstadoSolicitud[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

				if($idSuceso !== FALSE)
				{
					if($estado == 1) // Solicitud Ingresada
					{
						// Registrar la acción
						$tblSolicitudEfectivoAccion = new Solicitudes_Ds_SolSolicitudEfectivoAccion();

						$fechaRegistro = new DateTime();

						$datosSolicitudEfectivoAccion = [	'sea_sef_id' 					=> $idSolicitud,
																							'sea_usu_id' 					=> $_SESSION[FE_USER_SESSION]['usu_id'],
																							'sea_tipo'	 					=> 1, // Cuando esta ingresado
																							'sea_comentario'			=> 'Ninguno',
																							'sea_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
																							'sea_hora_registro' 	=> $fechaRegistro->format('H:i:s') ];

						$tblSolicitudEfectivoAccion->insert($datosSolicitudEfectivoAccion);

						// Notificar el ingreso de la solicitud de efectivo al usuario Supervisor
						$ntf->notificarIngresoSolicitudEfectivoSupervisor($idSuceso, $idSolicitud);
					}

					if($estado == 2) // Solicitud Aprobada
					{
						// Registrar la acción
						$tblSolicitudEfectivoAccion = new Solicitudes_Ds_SolSolicitudEfectivoAccion();

						$fechaRegistro = new DateTime();

						$datosSolicitudEfectivoAccion = [	'sea_sef_id' 					=> $idSolicitud,
																							'sea_usu_id' 					=> $_SESSION[FE_USER_SESSION]['usu_id'],
																							'sea_tipo'	 					=> 2, // Cuando esta aprobada
																							'sea_comentario'			=> 'Ninguno',
																							'sea_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
																							'sea_hora_registro' 	=> $fechaRegistro->format('H:i:s') ];

						$tblSolicitudEfectivoAccion->insert($datosSolicitudEfectivoAccion);

						// Notificar la aprobación de la solicitud de efectivo al usuario solicitante
						$ntf->notificarAprobacionSolicitudEfectivoSolicitante($idSuceso, $idSolicitud);

						// Notificar la aprobación de la solicitud de efectivo al usuario de Finanzas
						$ntf->notificarAprobacionSolicitudEfectivoFinanzas($idSuceso, $idSolicitud);
					}

					if($estado == 3) // Solicitud Entregada
					{
						// Registrar la acción
						$tblSolicitudEfectivoAccion = new Solicitudes_Ds_SolSolicitudEfectivoAccion();

						$fechaRegistro = new DateTime();

						$datosSolicitudEfectivoAccion = [	'sea_sef_id' 					=> $idSolicitud,
																							'sea_usu_id' 					=> $_SESSION[FE_USER_SESSION]['usu_id'],
																							'sea_tipo'	 					=> 3, // Cuando esta entregada
																							'sea_comentario'			=> 'Ninguno',
																							'sea_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
																							'sea_hora_registro' 	=> $fechaRegistro->format('H:i:s') ];

						$tblSolicitudEfectivoAccion->insert($datosSolicitudEfectivoAccion);

						// Notificar la entrega de la solicitud de efectivo al usuario Supervisor
						$ntf->notificarEntregaSolicitudEfectivoSupervisor($idSuceso, $idSolicitud);
					}

					if($estado == 4) // Solicitud Terminada
					{
						// Registrar la acción
						$tblSolicitudEfectivoAccion = new Solicitudes_Ds_SolSolicitudEfectivoAccion();

						$fechaRegistro = new DateTime();

						$datosSolicitudEfectivoAccion = [	'sea_sef_id' 					=> $idSolicitud,
																							'sea_usu_id' 					=> $_SESSION[FE_USER_SESSION]['usu_id'],
																							'sea_tipo'	 					=> 4, // Cuando esta terminada
																							'sea_comentario'			=> 'Ninguno',
																							'sea_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
																							'sea_hora_registro' 	=> $fechaRegistro->format('H:i:s') ];

						$tblSolicitudEfectivoAccion->insert($datosSolicitudEfectivoAccion);

						//notificar al encargado
						//$ntf->notificarIngresoServicioEncargado($idSuceso, $idServicio);
					}
				}			
			}
		}

	}

