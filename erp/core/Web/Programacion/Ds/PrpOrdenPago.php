<?php

class Programacion_Ds_PrpOrdenPago extends Fw_Ds_Ds
{
	private $tableName = TBL_PRP_ORDEN_PAGO;
	private $tableId = 'pop_id';
	private $tableEstado = 'pop_estado';

	public function getTable() {
		return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
	}

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function Listado($datos){

		$listaCampos = [];

		$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [

		];
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
			->from(['_pop' => $this->tableName]);
		
		return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

	}


	public function getPagosPrepare($idsPagos = [], $params = '')
	{
		$listaCampos =	[
			'id_pago'    		=> 'pd.pgd_id',
			'semana'  			=> 'pi.pdi_id',
			'nombre_proveedor'  => 'do.dcu_rte_nombre',
			'codigo_proveedor'  => 'do.dcu_rte_numero',
			'serie_documento'  	=> 'do.dcu_serie',
			'numero_documento'  => 'do.dcu_numero',
			'tipo_pago'  		=> 'tp.ptp_id',
			'forma_pago' 		=> 'fp.pfp_id',
			'tipo_moneda'		=> 'mo.tim_id',
			'banco'				=> 'IF(ef.efi_id != "", efi_id, "0")',
			'area'        		=> 'ea.ema_area',
			'localidad'			=> 'lo.loc_id',
			'importe'     		=> 'pd.pgd_monto_pago',
			'f_registro'  		=> 'pd.pgd_fecha_registro',
			'h_registro'		=> 'pd.pgd_hora_registro'
		];

		$listaOperadores =	[
			'eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), array('pgd_id', 'pgd_monto_pago', 'pgd_fecha_registro', 'pgd_hora_registro', 'pgd_emp_id', 'pgd_estado'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
			->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
			->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id', 'drc_por_defecto'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "N/A")'))
			->joinLeft(array('tc' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = tc.tcu_id', array('tcu_id', 'tcu_abreviatura' => 'IF(tc.tcu_abreviatura != "", tc.tcu_abreviatura, "- - -")'))
			// CUOTAS
			->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
			->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero_cuota' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, "- - -")'))
			->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dcu.dcc_id', array('dre_id'))
			->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
			->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")'))
			->joinLeft(array('ctc' => TBL_TIPO_CUENTA), 'crc.drc_tcu_id = ctc.tcu_id', array('tcu_id', 'tcu_abreviatura_cuota' => 'IF(ctc.tcu_abreviatura != "", ctc.tcu_abreviatura, "- - -")'))
			->where('pd.pgd_estado in (:pendiente, :reprogramado)', array('pendiente' => 0, 'reprogramado' => 3), TRUE)
			->where('pd.pgd_situacion = :en_proceso', ['en_proceso' => 2], TRUE)
			->where('pd.pgd_eliminado = :eliminado', ['eliminado' => 0], TRUE);

		if (is_array($idsPagos) && count($idsPagos) > 0) {
			$sql->where('pd.pgd_id IN(' . implode(',', $idsPagos) . ')', [], FALSE);
		} else {
			$sql->where('pd.pgd_id IN(:idpago)', ['idpago' => 0], TRUE);
		}

		$order = 'pd.pgd_id DESC';

		if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes segun envío del kendo
		{
			if (is_object($params[0]->filter)) {
				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}

							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}
							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				}
			}

			if (is_array($params[0]->sort)) {
				$orders = [];

				foreach ($params[0]->sort as $sort) {
					$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
				}

				if (count($orders) > 0) {
					$sql->order(implode(', ', $orders));
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
		} else {
			$sql->order($order);
		}

		$sql->prepare();

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function getListadoOrdenesPagoPendientes($idUsuario)
	{
		if ($idUsuario != '') {
			$sql = new Fw_Ds_Select;

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
			}

			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_PAGOS);

			if (count($rsPersonaUsuario) > 0) {
				foreach ($rsPersonaUsuario as $item) {
					$listaPersonaUsuario[] = $item['usu_id'];
				}
			}

			if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
				/* POR INGRESAR (ACCIÓN QUE DEBO HACER) */
				$sql->select()
					->from(array('op' => $this->tableName), array('pop_id'))
					->where('op.pop_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
					->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO), TRUE)
					->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), TRUE);

				$sql->prepare();
				$itemsPorIngresar = $sql->fetchAll();

				foreach ($itemsPorIngresar as $item) {
					$total['ORDENES_PAGO_POR_INGRESAR'][] = $item['pop_id'];
				}

				/* SI SOY SUPERVISOR */
				if (!empty($rsPersonaUsuario)) {
					foreach ($rsPersonaUsuario as $item) {
						$listaItems[] = $item['usu_id'];
					}

					/* POR APROBAR (ACCIÓN QUE DEBO HACER) */
					$sql->select()
						->from(array('op' => $this->tableName), array('pop_id'))
						->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO), TRUE)
						->where('op.pop_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE)
						->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), TRUE);

					$sql->prepare();
					$itemsPorAprobar = $sql->fetchAll();

					foreach ($itemsPorAprobar as $item) {
						$total['ORDENES_PAGO_POR_APROBAR'][] = $item['pop_id'];
					}
				} else {
					/* PENDIENTES POR APROBAR (ACCIÓN QUE MI SUPERVISOR DEBE HACER) */
					$sql->select()
						->from(array('op' => $this->tableName), array('pop_id'))
						->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO), TRUE)
						->where('op.pop_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
						->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), TRUE);

					$sql->prepare();
					$itemsPendientesPorAprobar = $sql->fetchAll();

					foreach ($itemsPendientesPorAprobar as $item) {
						$total['ORDENES_PAGO_PENDIENTES_POR_APROBAR'][] = $item['pop_id'];
					}
				}
			}

			return $total;
		}

		return 0;
	}

	public function getOrdenesPagoPendientes($idUsuario)
	{
		if ($idUsuario != '') {
			$sql = new Fw_Ds_Select;

			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$tblLocalidad = new Main_Ds_Localidad();

			$empresasAsignadas = $tblPersonaEmpresa->getEmpresasEntornoTrabajoPersona();

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
			}

			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_PAGOS);

			if (count($rsPersonaUsuario) > 0) {
				foreach ($rsPersonaUsuario as $item) {
					$listaPersonaUsuario[] = $item['usu_id'];
				}
			}

			if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
				/* PENDIENTES POR INGRESAR */
				foreach ($empresasAsignadas as $empresa) {
					$localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

					foreach ($localidadesAsignadas as $localidad) {
						$sql->select()
							->from(array('op' => $this->tableName), array('items' => 'COUNT(op.pop_id)'))
							->where('op.pop_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
							->where('op.pop_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
							->where('op.pop_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
							->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO), TRUE)
							->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), TRUE);

						$sql->prepare();
						$items = $sql->fetchRow();

						$total['ORDENES_PAGO_POR_INGRESAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
					}
				}

				/* SI SOY SUPERVISOR */
				if (!empty($rsPersonaUsuario)) {
					foreach ($rsPersonaUsuario as $item) {
						$listaItems[] = $item['usu_id'];
					}

					foreach ($empresasAsignadas as $empresa) {
						$localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

						foreach ($localidadesAsignadas as $localidad) {
							$sql->select()
								->from(array('op' => $this->tableName), array('items' => 'COUNT(op.pop_id)'))
								->where('op.pop_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
								->where('op.pop_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
								->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO), TRUE)
								->where('op.pop_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE)
								->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), TRUE);

							$sql->prepare();
							$items = $sql->fetchRow();

							$total['ORDENES_PAGO_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
						}
					}
				} else {
					foreach ($empresasAsignadas as $empresa) {
						$localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

						foreach ($localidadesAsignadas as $localidad) {
							$sql->select()
								->from(array('op' => $this->tableName), array('items' => 'COUNT(op.pop_id)'))
								->where('op.pop_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
								->where('op.pop_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
								->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO), TRUE)
								->where('op.pop_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
								->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), TRUE);

							$sql->prepare();
							$items = $sql->fetchRow();

							$total['ORDENES_PAGO_PENDIENTES_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
						}
					}
				}
			}

			return $total;
		}

		return 0;
	}

	public function getOrdenesPagoPendientesGerencia()
	{
		$sql = new Fw_Ds_Select;

		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblLocalidad = new Main_Ds_Localidad();

		$empresas = $tblEmpresa->getAll(['emp_estado' => 1]);
		$localidades = $tblLocalidad->getAll(['loc_estado' => 1]);

		foreach ($empresas as $empresa) {
			foreach ($localidades as $localidad) {
				$sql->select()
					->from(array('op' => $this->tableName), array('items' => 'COUNT(op.pop_id)'))
					->where('op.pop_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
					->where('op.pop_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
					->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO), true)
					->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), true);

				$sql->prepare();
				$items = $sql->fetchRow();

				$total[$empresa['emp_nombre']][$localidad['loc_nombre']]['ORDENES_PAGO_POR_INGRESAR'] = $items['items'];
			}
		}

		foreach ($empresas as $empresa) {
			foreach ($localidades as $localidad) {
				$sql->select()
					->from(array('op' => $this->tableName), array('items' => 'COUNT(op.pop_id)'))
					->where('op.pop_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
					->where('op.pop_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
					->where('op.pop_estado = :estado', array('estado' => PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO), true)
					->where('op.pop_eliminado = :eliminado', array('eliminado' => 0), true);

				$sql->prepare();
				$items = $sql->fetchRow();

				$total[$empresa['emp_nombre']][$localidad['loc_nombre']]['ORDENES_PAGO_POR_APROBAR'] = $items['items'];
			}
		}

		return $total;
	}

	public function getCorrelativo($idEmpresa)
	{
		if ($idEmpresa != '') {
			$sql = new Fw_Ds_Select();

			$tblPeriodo = new Main_Ds_Periodo();

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

			$sql->select()
				->from(array('op' => $this->tableName), array('actual' => 'MAX(pop_correlativo)'))
				->where('op.pop_prd_id = ?', $rsPeriodo['prd_id'])
				->where('op.pop_emp_id = ?', $idEmpresa);

			$sql->prepare();

			$rsRecord = $sql->fetchRow();

			if ($rsRecord['actual'] !== NULL) {
				return $rsRecord['actual'];
			} else {
				return 0;
			}
		}

		return FALSE;
	}

	public function getOrdenPagoByDocumento($idDocumento)
	{
		if ($idDocumento != '') {
			$sql = new Fw_Ds_Select;

			$sql->select()
				->from(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), array('ppd_id', 'ppd_pop_id'))
				->joinLeft(array('op' => TBL_PRP_ORDEN_PAGO), 'od.ppd_pop_id = op.pop_id', array('pop_id'))
				->joinLeft(array('oa' => TBL_PRP_ORDEN_PAGO_ARCHIVO), 'oa.poa_pop_id = op.pop_id', array('poa_nombre_archivo', 'poa_extension', 'poa_dir_archivo'))
				->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_dcu_id'))
				->where('pd.pgd_dcu_id = :iddocumento', array('iddocumento' => $idDocumento), TRUE)
				->where('od.ppd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
				->where('oa.poa_tipo_archivo = :tipoarchivo', array('tipoarchivo' => 2), TRUE);

			$sql->prepare();

			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return 0;
	}

	public function getOrdenPagoByCuota($idCuota)
	{
		if ($idCuota != '') {
			$sql = new Fw_Ds_Select;

			$sql->select()
				->from(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), array('pgd_id', 'pgd_dcc_id'))
				->joinLeft(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), 'pd.pgd_id = od.ppd_pgd_id', array('ppd_id'))
				->joinLeft(array('op' => TBL_PRP_ORDEN_PAGO), 'od.ppd_pop_id = op.pop_id', array('pop_id'))
				->joinLeft(array('oa' => TBL_PRP_ORDEN_PAGO_ARCHIVO), 'oa.poa_pop_id = op.pop_id', array('poa_nombre_archivo', 'poa_extension', 'poa_dir_archivo'))
				->where('pd.pgd_dcc_id = :idcuota', array('idcuota' => $idCuota), TRUE)
				->where('od.ppd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
				->where('oa.poa_tipo_archivo = :tipoarchivo', array('tipoarchivo' => 2), TRUE);

			$sql->prepare();

			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return 0;
	}

	public function getOrdenPagoByOrden($idOrden)
	{
		if ($idOrden != '') {
			$sql = new Fw_Ds_Select;

			$sql->select()
				->from(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), array('pgd_id', 'pgd_op_id'))
				->joinLeft(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), 'pd.pgd_id = od.ppd_pgd_id', array('ppd_id'))
				->joinLeft(array('op' => TBL_PRP_ORDEN_PAGO), 'od.ppd_pop_id = op.pop_id', array('pop_id'))
				->joinLeft(array('oa' => TBL_PRP_ORDEN_PAGO_ARCHIVO), 'oa.poa_pop_id = op.pop_id', array('poa_nombre_archivo', 'poa_extension', 'poa_dir_archivo'))
				->where('pd.pgd_op_id = :idorden', array('idorden' => $idOrden), TRUE)
				->where('od.ppd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
				->where('oa.poa_tipo_archivo = :tipoarchivo', array('tipoarchivo' => 2), TRUE);

			$sql->prepare();

			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return 0;
	}

	public function getNumeroSumatoriaPagosOrdenPago($idOrdenPago)
	{
		if ($idOrdenPago != '') {
			$sql = new Fw_Ds_Select;

			$sql->select()
				->from(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), array('numero_pagos' => 'COUNT(pd.pgd_id)', 'importe_sumado' => 'SUM(op.op_importe)'))
				//->from(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), array('numero_pagos' => 'COUNT(pd.pgd_id)', 'importe_sumado' => 'SUM(pd.pgd_monto_pago)'))
				->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago'))
				->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
				->where('od.ppd_pop_id = :idordenpago', array('idordenpago' => $idOrdenPago), TRUE)
				->where('od.ppd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
				->group('od.ppd_pop_id');

			$sql->prepare();

			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return 0;
	}

	public function getOrdenPago($idOrdenPago)
	{
		if ($idOrdenPago != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('op' => $this->tableName), array('pop_id', 'pop_emp_id', 'pop_efi_id', 'pop_codigo', 'pop_usu_id_creador', 'pop_fecha_registro', 'pop_hora_registro', 'pop_estado', 'pop_tip_id', 'pop_fecha_proceso', 'pop_hora_proceso', 'pop_validacion', 'numero_pagos' => 'COUNT(pd.pgd_id)', 'importe_sumado' => 'SUM(_op.op_importe)'))
				//->from(array('op' => $this->tableName), array('pop_id', 'pop_emp_id', 'pop_efi_id', 'pop_codigo', 'pop_usu_id_creador', 'pop_fecha_registro', 'pop_hora_registro', 'pop_estado', 'pop_tip_id', 'pop_fecha_proceso', 'pop_hora_proceso', 'pop_validacion', 'numero_pagos' => 'COUNT(pd.pgd_id)', 'importe_sumado' => 'SUM(pd.pgd_monto_pago)'))
				->joinLeft(array('pe' => TBL_PERIODO), 'op.pop_prd_id = pe.prd_id', array('prd_id', 'prd_periodo'))
				->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.pop_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
				->joinLeft(array('em' => TBL_EMPRESA), 'op.pop_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
				->joinLeft(array('lo' => TBL_LOCALIDAD), 'op.pop_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
				->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'op.pop_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
				->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'op.pop_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
				->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'op.pop_efi_id = ef.efi_id', array('efi_id', 'efi_nombre_comercial', 'efi_abreviacion'))
				->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'op.pop_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
				->joinLeft(array('pr' => TBL_PRP_TIPO_PROCESO), 'op.pop_tip_id = pr.tip_id', array('tip_id', 'tip_abreviacion'))
				->joinLeft(array('dc' => TBL_DCN_DESTINATARIO_CUENTA), 'op.pop_ddc_id = dc.ddc_id', array('ddc_id', 'ddc_numero_cuenta', 'ddc_tcu_id'))
				->joinLeft(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), 'od.ppd_pop_id = op.pop_id', array('ppd_id', 'ppd_pgd_id'))
				->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago'))
				->joinLeft(array('_op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), '_op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
				->where('op.pop_id = :idordenpago', ['idordenpago' => $idOrdenPago], TRUE)
				->where('op.pop_eliminado = :eliminado', ['eliminado' => 0], TRUE)
				->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], TRUE)
				->group('op.pop_id');

			$sql->prepare();

			$rsOrdenPago = $sql->fetchRow();

			return $rsOrdenPago;
		}

		return FALSE;
	}

	public function getOrdenesPagoAdministrador($params = '', $esReporte = false)
	{
		$listaCampos =	[
			'id_ordenpago'			=> 'op.pop_id',
			'periodo'       		=> 'pe.prd_periodo',
			'semana'				=> 'pi.pdi_numero',
			'codigo'  				=> 'op.pop_codigo',
			'empresa' 				=> 'em.emp_id',
			'localidad'				=> 'lo.loc_id',
			'entidad_financiera'	=> 'ef.efi_id',
			'moneda'				=> 'mo.tim_id',
			'tipo_pago'				=> 'tp.ptp_id',
			'forma_pago'			=> 'fp.pfp_id',
			'estado'     			=> 'op.pop_estado',
			'numero_pagos'  		=> 'numero_pagos',
			'importe_sumado'		=> 'importe_sumado',
			'f_registro'  			=> 'op.pop_fecha_registro',
			'h_registro'			=> 'op.pop_hora_registro'
		];

		$listaOperadores =	[
			'eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('op' => $this->tableName), array('pop_id', 'pop_codigo', 'pop_fecha_registro', 'pop_usu_id_creador', 'pop_hora_registro', 'pop_estado', 'numero_pagos' => 'COUNT(pd.pgd_id)', 'importe_sumado' => 'CONCAT(mo.tim_simbolo, " ", SUM(dop.op_importe))'))
			->joinLeft(array('pe' => TBL_PERIODO), 'op.pop_prd_id = pe.prd_id', array('prd_id', 'prd_periodo'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.pop_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('em' => TBL_EMPRESA), 'op.pop_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'op.pop_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'op.pop_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'op.pop_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'op.pop_efi_id = ef.efi_id', array('efi_id', 'efi_nombre_comercial'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'op.pop_tim_id = mo.tim_id', array('tim_id', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), 'od.ppd_pop_id = op.pop_id', array('ppd_id', 'ppd_pgd_id'))
			->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago'))
			->joinLeft(array('dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'dop.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
			->where('op.pop_eliminado = :eliminado', ['eliminado' => 0], TRUE)
			->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], TRUE)
			->group('op.pop_id');

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('op.pop_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('op.pop_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

		$order = 'op.pop_id DESC';

		if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
		{
			if (is_object($params[0]->filter)) {
				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}

							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}
							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
							//var_dump($iValWhere);
							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				}
			}

			if (is_array($params[0]->sort)) {
				$orders = [];

				foreach ($params[0]->sort as $sort) {
					$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
				}

				if (count($orders) > 0) {
					$sql->order(implode(', ', $orders));
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
		} else {
			$sql->order($order);
		}

		$sql->prepare();

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function getOrdenesPagoFinanzas($params = '', $esReporte = false)
	{
		$listaCampos =	[
			'id_ordenpago'			=> 'op.pop_id',
			'periodo'       		=> 'pe.prd_periodo',
			'semana'				=> 'pi.pdi_numero',
			'codigo'  				=> 'op.pop_codigo',
			'empresa' 				=> 'em.emp_id',
			'localidad'				=> 'lo.loc_id',
			'entidad_financiera'	=> 'ef.efi_id',
			'moneda'				=> 'mo.tim_id',
			'tipo_pago'				=> 'tp.ptp_id',
			'forma_pago'			=> 'fp.pfp_id',
			'estado'     			=> 'op.pop_estado',
			'numero_pagos'  		=> 'numero_pagos',
			'importe_sumado'		=> 'importe_sumado',
			'f_registro'  			=> 'op.pop_fecha_registro',
			'h_registro'			=> 'op.pop_hora_registro'
		];

		$listaOperadores =	[
			'eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('op' => $this->tableName), array('pop_id', 'pop_codigo', 'pop_fecha_registro', 'pop_hora_registro', 'pop_estado', 'pop_usu_id_creador', 'numero_pagos' => 'COUNT(pd.pgd_id)', 'importe_sumado' => 'CONCAT(mo.tim_simbolo, " ", SUM(dop.op_importe))'))
			->joinLeft(array('pe' => TBL_PERIODO), 'op.pop_prd_id = pe.prd_id', array('prd_id', 'prd_periodo'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.pop_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('em' => TBL_EMPRESA), 'op.pop_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'op.pop_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'op.pop_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'op.pop_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'op.pop_efi_id = ef.efi_id', array('efi_id', 'efi_nombre_comercial'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'op.pop_tim_id = mo.tim_id', array('tim_id', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('od' => TBL_PRP_ORDEN_PAGO_DETALLE), 'od.ppd_pop_id = op.pop_id', array('ppd_id', 'ppd_pgd_id'))
			->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago'))
			->joinLeft(array('dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'dop.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
			->where('op.pop_eliminado = :eliminado', ['eliminado' => 0], TRUE)
			->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], TRUE)
			->group('op.pop_id');

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('op.pop_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('op.pop_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_PAGOS);

		if ($rsPersonaUsuario !== FALSE) {
			foreach ($rsPersonaUsuario as $item) {
				$listaItems[] = $item['usu_id'];
			}

			$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

			$sql->where('pop_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);

			// if ($whereOrCreator) {
			// 	$sql->whereOr('pop_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
			// } else {
			// 	$sql->where('pop_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
			// }
		} else {
			$sql->where('pop_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
		}

		$order = 'op.pop_id DESC';

		if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
		{
			if (is_object($params[0]->filter)) {
				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}

							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}
							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
							//var_dump($iValWhere);
							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				}
			}

			if (is_array($params[0]->sort)) {
				$orders = [];

				foreach ($params[0]->sort as $sort) {
					$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
				}

				if (count($orders) > 0) {
					$sql->order(implode(', ', $orders));
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
		} else {
			$sql->order($order);
		}

		$sql->prepare();

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	

	public function getPagosPendientes($params = '')
	{
		$listaCampos =	[
			'id_pago'    		=> 'pd.pgd_id',
			'semana'  			=> 'pi.pdi_numero',
			'nombre_proveedor'  => 'do.dcu_rte_nombre',
			'codigo_proveedor'  => 'do.dcu_rte_numero',
			'serie_documento'  	=> 'do.dcu_serie',
			'numero_documento'  => 'do.dcu_numero',
			'tipo_pago'  		=> 'tp.ptp_id',
			'forma_pago' 		=> 'fp.pfp_id',
			'tipo_moneda'		=> 'mo.tim_id',
			'banco'				=> 'IF(ef.efi_id != "", efi_id, "0")',
			'area'        		=> 'ea.ema_area',
			'localidad'			=> 'lo.loc_id',
			'importe'     		=> 'pd.pgd_monto_pago',
			'f_registro'  		=> 'pd.pgd_fecha_registro',
			'h_registro'		=> 'pd.pgd_hora_registro'
		];

		$listaOperadores =	[
			'eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), array('pgd_id', 'pgd_op_id', 'pgd_monto_pago', 'pgd_fecha_registro', 'pgd_hora_registro', 'pgd_emp_id', 'pgd_estado'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
			->joinLeft(array('do_pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = do_pi.pdi_id', array('_do_pdi_id' => 'do_pi.pdi_id', '_do_pdi_numero' => 'do_pi.pdi_numero'))
			->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
			->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id', 'drc_por_defecto'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "- - -")'))
			->joinLeft(array('tc' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = tc.tcu_id', array('tcu_id', 'tcu_abreviatura' => 'IF(tc.tcu_abreviatura != "", tc.tcu_abreviatura, "- - -")'))
			// CUOTAS
			->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
			->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero_cuota' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, "- - -")'))
			->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dcu.dcc_id', array('dre_id'))
			->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
			->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id_cuota' => 'cef.efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")'))
			->joinLeft(array('ctc' => TBL_TIPO_CUENTA), 'crc.drc_tcu_id = ctc.tcu_id', array('tcu_id', 'tcu_abreviatura_cuota' => 'IF(ctc.tcu_abreviatura != "", ctc.tcu_abreviatura, "- - -")'))
			->where('pd.pgd_estado in (:pendiente, :reprogramado)', array('pendiente' => 0, 'reprogramado' => 3), TRUE)
			->where('pd.pgd_situacion = :fuera_orden_pago', array('fuera_orden_pago' => 1), TRUE)
			->where('pd.pgd_eliminado = :eliminado', array('eliminado' => 0), TRUE);
			//->where('do.dcu_id in (79732)', array('eliminado' => 0), TRUE);

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('pd.pgd_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('pd.pgd_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

		$order = 'pd.pgd_id DESC';

		$idProgramacion = 0;

		if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
		{
			if (is_object($params[0]->filter)) {
				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}

							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}
							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				}
			}

			if (is_array($params[0]->sort)) {
				$orders = [];

				foreach ($params[0]->sort as $sort) {
					$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
				}

				if (count($orders) > 0) {
					$sql->order(implode(', ', $orders));
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
		} else {
			$sql->order($order);
		}

		$sql->prepare();

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function actualizarEstado($idOrdenPago = '', $estado = '', $motivo = '')
	{
		if ($idOrdenPago != '' && $estado != '') {
			//registro sucesos
			global $scs;

			//registro notificacion
			global $ntf;

			$listaEstadoOrdenPago = [
				1 => HITO_PROGRAMACION_ORDEN_PAGO_INGRESADO,
				2 => HITO_PROGRAMACION_ORDEN_PAGO_APROBADO,
				3 => HITO_PROGRAMACION_ORDEN_PAGO_DESAPROBADO,
				4 => HITO_PROGRAMACION_ORDEN_PAGO_EJECUTADO,
				5 => HITO_PROGRAMACION_ORDEN_PAGO_PAGADO
			];

			$listaEstadoOrdenPagoDetalle = [
				1 => HITO_PROGRAMACION_ORDEN_PAGO_ITEM_INGRESADO,
				2 => HITO_PROGRAMACION_ORDEN_PAGO_ITEM_APROBADO,
				3 => HITO_PROGRAMACION_ORDEN_PAGO_ITEM_DESAPROBADO,
				4 => HITO_PROGRAMACION_ORDEN_PAGO_ITEM_EJECUTADO,
				5 => HITO_PROGRAMACION_ORDEN_PAGO_ITEM_PAGADO
			];

			$this->update(['pop_estado' => $estado], ['conditions' => 'pop_id = ?', 'bind' => [$idOrdenPago]]);

			/*registrar suceso*/
			$idSuceso = $scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO, $idOrdenPago, $listaEstadoOrdenPago[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			if ($idSuceso !== FALSE) {
				if ($estado == PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO) {
					// Registrar la acción
					$tblPrpOrdenPagoAccion = new Programacion_Ds_PrpOrdenPagoAccion();

					$fechaRegistro = new DateTime();

					$datosOrdenPagoAccion = [
						'ppa_pop_id' 	=> $idOrdenPago,
						'ppa_usu_id' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ppa_prs_id' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						'ppa_tipo' 		=> PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO,
						'ppa_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
						'ppa_hora_registro' 	=> $fechaRegistro->format('H:i:s')
					];

					if ($motivo != '') {
						$datosOrdenPagoAccion['ppa_observacion'] = $motivo;
					} else {
						$datosOrdenPagoAccion['ppa_observacion'] = '';
					}

					$tblPrpOrdenPagoAccion->insert($datosOrdenPagoAccion);

					// Notificar al supervisor
					//$ntf->notificarIngresoOrdenPagoSupervisor($idSuceso, $idOrdenPago);
				}

				if ($estado == PRP_ORDEN_PAGO_ESTADO_ID_APROBADO) {
					// Registrar la acción
					$tblPrpOrdenPagoAccion = new Programacion_Ds_PrpOrdenPagoAccion();

					$fechaRegistro = new DateTime();

					$datosOrdenPagoAccion = [
						'ppa_pop_id' 	=> $idOrdenPago,
						'ppa_usu_id' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ppa_prs_id' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						'ppa_tipo' 		=> PRP_ORDEN_PAGO_ESTADO_ID_APROBADO,
						'ppa_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
						'ppa_hora_registro' 	=> $fechaRegistro->format('H:i:s')
					];

					if ($motivo != '') {
						$datosOrdenPagoAccion['ppa_observacion'] = $motivo;
					} else {
						$datosOrdenPagoAccion['ppa_observacion'] = '';
					}

					$tblPrpOrdenPagoAccion->insert($datosOrdenPagoAccion);

					// Notifica al creador de la orden de pago
					//$ntf->notificarAprobacionOrdenPagoCreador($idSuceso, $idOrdenPago);						
				}

				if ($estado == PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO) {
					// Registrar la acción
					$tblPrpOrdenPagoAccion = new Programacion_Ds_PrpOrdenPagoAccion();

					$fechaRegistro = new DateTime();

					$datosOrdenPagoAccion = [
						'ppa_pop_id' 	=> $idOrdenPago,
						'ppa_usu_id' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ppa_prs_id' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						'ppa_tipo' 		=> PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO,
						'ppa_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
						'ppa_hora_registro' 	=> $fechaRegistro->format('H:i:s')
					];

					if ($motivo != '') {
						$datosOrdenPagoAccion['ppa_observacion'] = $motivo;
					} else {
						$datosOrdenPagoAccion['ppa_observacion'] = '';
					}

					$tblPrpOrdenPagoAccion->insert($datosOrdenPagoAccion);

					// Notifica al creador de la orden de pago
					//$ntf->notificarDesaprobacionOrdenPagoCreador($idSuceso, $idOrdenPago);
				}

				if ($estado == PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO) {
					// Registrar la acción
					$tblPrpOrdenPagoAccion = new Programacion_Ds_PrpOrdenPagoAccion();

					$fechaRegistro = new DateTime();

					$datosOrdenPagoAccion = [
						'ppa_pop_id' 	=> $idOrdenPago,
						'ppa_usu_id' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ppa_prs_id' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						'ppa_tipo' 		=> PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO,
						'ppa_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
						'ppa_hora_registro' 	=> $fechaRegistro->format('H:i:s')
					];

					if ($motivo != '') {
						$datosOrdenPagoAccion['ppa_observacion'] = $motivo;
					} else {
						$datosOrdenPagoAccion['ppa_observacion'] = '';
					}

					$tblPrpOrdenPagoAccion->insert($datosOrdenPagoAccion);

					// Notifica al creador de la orden de pago
					//$ntf->notificarDesaprobacionOrdenPagoCreador($idSuceso, $idOrdenPago);
				}

				if ($estado == PRP_ORDEN_PAGO_ESTADO_ID_PAGADO) {
					// Registrar la acción
					$tblPrpOrdenPagoAccion = new Programacion_Ds_PrpOrdenPagoAccion();

					$fechaRegistro = new DateTime();

					$datosOrdenPagoAccion = [
						'ppa_pop_id' 	=> $idOrdenPago,
						'ppa_usu_id' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
						'ppa_prs_id' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						'ppa_tipo' 		=> PRP_ORDEN_PAGO_ESTADO_ID_PAGADO,
						'ppa_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
						'ppa_hora_registro' 	=> $fechaRegistro->format('H:i:s')
					];

					if ($motivo != '') {
						$datosOrdenPagoAccion['ppa_observacion'] = $motivo;
					} else {
						$datosOrdenPagoAccion['ppa_observacion'] = '';
					}

					$tblPrpOrdenPagoAccion->insert($datosOrdenPagoAccion);

					// Notifica al creador de la orden de pago
					//$ntf->notificarDesaprobacionOrdenPagoCreador($idSuceso, $idOrdenPago);
				}
				
				try {
                 		
                 		//$prpOrdenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrden]);
                        //Completar tarea de registrado
                        $tblTarea = new Tareas_Ds_Tarea();
                        $tblTarea->crearTarea($idOrdenPago,'', $listaEstadoOrdenPago[$estado], MOD_SUB_ORDENES_PAGO);
                        //$tblTarea->completarTareaDocumentoNuevoPorIngresar($idOrden);
                        //$tblTarea->crearTareaDocumentoNuevoPorAprobar($idOrden);
                    } catch (\Throwable $th) {
                        $fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
                        $str = $th->getMessage();
                        fwrite($fd, $th->getMessage() . "\n\n");
                        fclose($fd);
                    }
			}

			$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();

			$tblPrpOrdenPagoDetalle->update(['ppd_estado' => $estado], ['conditions' => 'ppd_pop_id = ?', 'bind' => [$idOrdenPago]]);

			$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getAll(['ppd_pop_id' => $idOrdenPago]);

			if ($rsPrpOrdenPagoDetalle !== FALSE) {
				foreach ($rsPrpOrdenPagoDetalle  as $item) {
					// Registrar suceso
					$scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO_DETALLE, $item['ppd_id'], $listaEstadoOrdenPagoDetalle[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
				}
			}
		}
	}
}
