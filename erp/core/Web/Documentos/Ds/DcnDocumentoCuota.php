<?php
	
//Entidad de DB:Webapp Table:ws_dcn_documento_cuota

class Documentos_Ds_DcnDocumentoCuota extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_DOCUMENTO_CUOTA;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getLastRecord($idDocumento = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('dc' => $this->tableName))
				->where('dc.dcc_dcu_id = ?', $idDocumento)
				->where('dc.dcc_eliminado = ?', 0)
				->order('dc.dcc_id DESC');

		$sql->prepare();

		$LastRecord = $sql->fetchRow();

		if(count($LastRecord) > 0)
		{
			return $LastRecord;
		}

		return FALSE;
	}

	public function getTotalRecords($idDocumento = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('dc' => $this->tableName), array('numero_items' => 'COUNT(*)'))
				->where('dc.dcc_dcu_id = ?', $idDocumento);

		$sql->prepare();

		$rsTotal = $sql->fetchRow();

		if($rsTotal !== FALSE)
		{
			return $rsTotal['total'];
		}

		return 0;
	}

	public function getDocumentoCantidadCuotas($idDocumento)
	{
		if($idDocumento != '')
		{
			$sql = new Fw_Ds_Select;

			$sql->select()
					->from(array('dc' => $this->tableName), array('numero_items' => 'COUNT(*)'))
					->where('dc.dcc_dcu_id = :iddocumento', array('iddocumento' => $idDocumento), TRUE)
					->where('dc.dcc_eliminado = :eliminado', array('eliminado' => 0), TRUE);

			$sql->prepare();
			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return 0;
	}

	public function getDocumentoCantidadCuotasPagadas($idDocumento)
	{
		if($idDocumento != '')
		{
			$sql = new Fw_Ds_Select;

			$sql->select()
					->from(array('dc' => $this->tableName), array('numero_items' => 'COUNT(*)'))
					->where('dc.dcc_dcu_id = :iddocumento', array('iddocumento' => $idDocumento), TRUE)
					->where('dc.dcc_estado = :estado', array('estado' => DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO), TRUE)
					->where('dc.dcc_eliminado = :eliminado', array('eliminado' => 0), TRUE);

			$sql->prepare();
			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return 0;
	}

	public function getDocumentoCuotas($idDocumento, $params = '', $esReporte = false)
	{
		$listaCampos = ['id_cuota'			=> 'dc.dcc_id',
						'id_documento'		=> 'do.dcu_id',
						'semana'			=> 'pi.pdi_numero',
						'numero'      		=> 'dc.dcc_numero',
						'forma'				=> 'dc.dcc_forma',
						'monto_cuota'		=> 'dc.dcc_monto_cuota',
						'estado'			=> 'dc.dcc_estado'
						];

		$listaOperadores = ['eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
							'neq'				=> ['expr' => '%s != :%s',				'val' => '%s'],
							'isnull' 			=> ['expr' =>	'%s IS NULL', 			'val' => '%s'],
							'isnotnull' 		=> ['expr' =>	'%s IS NOT NULL', 		'val' => '%s'],
							'lt' 				=> ['expr' =>	'%s < :%s', 			'val' => '%s'],
							'lte' 				=> ['expr' =>	'%s <= :%s', 			'val' => '%s'],
							'gt' 				=> ['expr' =>	'%s > :%s', 			'val' => '%s'],
							'gte' 				=> ['expr' =>	'%s >= :%s', 			'val' => '%s'],
							'startswith' 		=> ['expr' =>	'%s LIKE :%s', 			'val' => '%s%%'],
							'endswith' 			=> ['expr' =>	'%s LIKE :%s', 			'val' => '%%%s'],
							'contains' 			=> ['expr' =>	'%s LIKE :%s', 			'val' => '%%%s%%'],
							'doesnotcontain'	=> ['expr' =>	'%s NOT LIKE :%s', 		'val' => '%%%s%%'],
							'isempty' 			=> ['expr' =>	'TRIM(%s) IS NULL', 	'val' => ''],
							'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('dc' => $this->tableName))
				->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'dc.dcc_id = pd.pgd_dcc_id', array('pgd_id'))
				->joinLeft(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), 'pd.pgd_id = od.ppd_pgd_id and od.ppd_eliminado = 0', array('ppd_id'))
				->joinLeft(array('da' => TBL_PRP_ORDEN_PAGO_DETALLE_ARCHIVO), 'od.ppd_id = da.oda_ppd_id and da.oda_tipo_archivo = 1', array('oda_id', 'oda_codigo', 'oda_nombre_archivo', 'oda_dir_archivo', 'oda_observacion'))
				->joinLeft(array('op' => TBL_PRP_ORDEN_PAGO), 'od.ppd_pop_id = op.pop_id', array('pop_id'))
				->joinLeft(array('oa' => TBL_PRP_ORDEN_PAGO_ARCHIVO), 'op.pop_id = oa.poa_pop_id and oa.poa_tipo_archivo = 2', array('poa_id', 'poa_dir_archivo', 'poa_extension'))
				->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'dc.dcc_dcu_id = do.dcu_id', array('dcu_id', 'dcu_loc_id', 'dcu_cdo_id', 'dcu_tdo_id', 'dcu_rte_numero', 'dcu_usu_id_propietario', 'dcu_prs_id_propietario'))
				->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
				->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'dc.dcc_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")', 'pdi_fecha_inicio', 'pdi_fecha_fin'))
				// POR DOCUMENTO
				->joinLeft(array('drc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'drc.dre_dcu_id = do.dcu_id and drc.dre_dcc_id IS NULL', array('dre_id'))
				->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'drc.dre_drc_id = rc.drc_id', array('drc_id', 'drc_por_defecto'))
				->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "- - -")' ))
				// POR CUOTA
				->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dc.dcc_id', array('dre_id'))
				->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
				->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id_cuota' => 'cef.efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")' ))
				->where('dc.dcc_dcu_id = :iddocumento', array('iddocumento' => $idDocumento), TRUE)
				->where('dc.dcc_eliminado = :eliminado', array('eliminado' => 0), TRUE);

		$order = 'dc.dcc_id DESC';

		if($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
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
								elseif($iFilter->field == 'f_emision')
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
							elseif($filter->field == 'f_emision')// Excepción para campo del tipo fecha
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
								elseif($iFilter->field == 'f_emision')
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
							elseif($iFilter->field == 'f_emision')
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

		if(!$esReporte)
		{				
			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function actualizarEstado($idCuota = '', $estado, $motivo = '')
	{
		if($idCuota != '' && ($estado >= 0))
		{
			//registro sucesos
			global $scs;

			//registro notificacion
			global $ntf;

			$listaEstadoCuota = [	0 => HITO_DOCUMENTO_CUOTA_REGISTRADO,
									1 => HITO_DOCUMENTO_CUOTA_INGRESADO,
									2 => HITO_DOCUMENTO_CUOTA_APROBADO,
									3 => HITO_DOCUMENTO_CUOTA_DESAPROBADO,
									4 => HITO_DOCUMENTO_CUOTA_VERIFICADO,
									5 => HITO_DOCUMENTO_CUOTA_ANULADO,
									6 => HITO_DOCUMENTO_CUOTA_PROGRAMADO,
									7 => HITO_DOCUMENTO_CUOTA_CANCELADO,
									8 => HITO_DOCUMENTO_CUOTA_EJECUTADO,
									9 => HITO_DOCUMENTO_CUOTA_PAGADO,
									//10 => HITO_DOCUMENTO_EN_CUOTAS,
									11 => HITO_DOCUMENTO_CUOTA_REPROGRAMADO,
									12 => HITO_DOCUMENTO_CUOTA_APROBADO_ADM,
									13 => HITO_DOCUMENTO_CUOTA_DESAPROBADO_ADM
								];

			$this->update(['dcc_estado' => $estado], ['conditions' => 'dcc_id = ?', 'bind' => [$idCuota]]);
				
			/*registrar suceso*/
			$idSuceso = $scs->registrarSuceso(PROC_DOCUMENTO_CUOTA, $idCuota, $listaEstadoCuota[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			if($idSuceso !== FALSE)
			{
				if ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_CANCELADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_CANCELADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_EJECUTADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_EJECUTADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REPROGRAMADO)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_REPROGRAMADO,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
				elseif ($estado == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM)
				{
					// Registrar la acción
					$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

					$fechaRegistro = new DateTime();

					$datosCuotaAccion = [	'duc_dcc_id' 			=> $idCuota,
											'duc_usu_id' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
											'duc_tipo' 				=> DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM,
											'duc_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
											'duc_hora_registro' 	=> $fechaRegistro->format('H:i:s')
										];

					if($motivo != '') 
					{
						$datosCuotaAccion['duc_comentario'] = $motivo;
					}
					else
					{
						$datosCuotaAccion['duc_comentario'] = '';
					}

					$tblDcnDocumentoCuotaAccion->insert($datosCuotaAccion);
				}
			}
		}
		else
		{
			print_r('Faltan datos'); exit();
		}
	}
}