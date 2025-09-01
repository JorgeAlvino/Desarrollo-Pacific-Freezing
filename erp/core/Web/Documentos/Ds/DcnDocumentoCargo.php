<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento_cargo

	class Documentos_Ds_DcnDocumentoCargo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_documento_cargo';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCorrelativo()
		{
			$sql = new Fw_Ds_Select();

			$tblPeriodo = new Main_Ds_Periodo();

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

			$sql->select()
					->from(array('d' => $this->tableName), array('actual'=>'MAX(dcc_correlativo)'))					
					->where('dcc_prd_id = ?', $rsPeriodo['prd_id']);
					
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

		public function getCargosPropietario($params = '')
		{

			$listaCampos = ['codigo'    		=> 'dc.dcc_codigo',
											'persona'      	=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'estado' 				=> 'dc.dcc_estado',
											'f_registro'    => 'do.dcu_fecha_registro'];
		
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
					->from(['dc' => $this->tableName])
					->joinLeft(['ps' => TBL_PERSONA], 'dc.dcc_prs_id_para = ps.prs_id', ['persona' => "CONCAT_WS(' ',prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])					
					->where('dc.dcc_eliminado = :eliminado', ['eliminado' => 0], TRUE)
					->where('dc.dcc_usu_id_creador = :propietario', ['propietario' => $_SESSION[FE_USER_SESSION]['usu_id']], TRUE);
		  
			$order = 'dc.dcc_id DESC';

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
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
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
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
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
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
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
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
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

		public function getCargosPropietarioDestinatario($params = '')
		{
			$listaCampos = ['codigo'    		=> 'dc.dcc_codigo',
											'persona'      	=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'estado' 				=> 'dc.dcc_estado',
											'f_registro'    => 'do.dcu_fecha_registro'];
		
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
					->from(['dc' => $this->tableName])
					->joinLeft(['ps' => TBL_PERSONA], 'dc.dcc_prs_id_para = ps.prs_id', ['persona' => "CONCAT_WS(' ',prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])					
					->where('dc.dcc_eliminado = :eliminado', ['eliminado' => 0], TRUE)
					->where('dc.dcc_prs_id_creador = :propietario OR (dc.dcc_prs_id_para = :destinatario AND (dc.dcc_estado <> :estado1 AND dc.dcc_estado <> :estado2))', ['propietario' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'destinatario' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'estado1' => DCN_DOCUMENTO_CARGO_ESTADO_ID_REGISTRADO, 'estado2' => DCN_DOCUMENTO_CARGO_ESTADO_ID_CANCELADO], TRUE);
		  
			$order = 'dc.dcc_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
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
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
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
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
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
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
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
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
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

		public function verificarSiTieneCargosAceptados($idUsuario = '')
		{
			if ($idUsuario != '') 
			{
				$rsDcnDocumentoCargo = $this->getRow(['dcc_usu_id_para' => $idUsuario, 'dcc_estado' => 2]);

				if ($rsDcnDocumentoCargo !== FALSE) 
				{
					return TRUE;
				}
				else
				{
					return FALSE;
				}
			}
		}

		public function verificarVerCargo($idCargo = '')
		{
			if($idCargo != '')
			{
				$rsDcnDocumentoCargo = $this->getRow(['dcc_id' => $idCargo]);

				if($rsDcnDocumentoCargo !== FALSE)
				{
					if($_SESSION[FE_USER_SESSION]['usu_id'] == 1)
					{
						return TRUE;
					}

					if($rsDcnDocumentoCargo['dcc_usu_id_de'] == $_SESSION[FE_USER_SESSION]['usu_id'] || $rsDcnDocumentoCargo['dcc_usu_id_para'] == $_SESSION[FE_USER_SESSION]['usu_id'])
					{
						return TRUE;
					}
				}
			}

			return FALSE;
		}	

		public function cambiarEstado($idDocumentoCargo = '', $estado = 0)
		{
			if($idDocumentoCargo != '' && $estado != '')
			{
				//registro sucesos
				global $scs;

				//registro notificacion
				global $ntf;

				$this->update(['dcc_estado' => $estado], ['conditions' => 'dcc_id = ?', 'bind' => [$idDocumentoCargo]]);

				if($estado == DCN_DOCUMENTO_CARGO_ESTADO_ID_ENVIADO)
				{
					$idSuceso = $scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $idDocumentoCargo, HITO_DOCUMENTO_CARGO_ENVIADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

					$ntf->notificarEnviarDocumentoCargo($idSuceso, $idDocumentoCargo);
				}
				elseif($estado == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO)
				{
					$idSuceso = $scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $idDocumentoCargo, HITO_DOCUMENTO_CARGO_RECEPCIONADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

					$ntf->notificarRecepcionDocumentoCargo($idSuceso, $idDocumentoCargo);	
				}
				elseif($estado == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECHAZADO)
				{
					$idSuceso = $scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $idDocumentoCargo, HITO_DOCUMENTO_CARGO_RECHAZADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

					$ntf->notificarRechazoDocumentoCargo($idSuceso, $idDocumentoCargo);	
				}
			}
		}

		public function eliminarCargo($idDocumentoCargo = '')
		{
			if($idDocumentoCargo != '')
			{
				$this->update(['dcc_eliminado' => 1], ['conditions' => 'dcc_id = ?', 'bind' => [$idDocumentoCargo]]);
			}
		}
	}