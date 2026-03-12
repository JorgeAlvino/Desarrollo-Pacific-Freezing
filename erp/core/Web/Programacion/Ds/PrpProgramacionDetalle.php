<?php

//Entidad de DB:Webapp Table:ws_dcn_programacion_detalle

class Programacion_Ds_PrpProgramacionDetalle extends Fw_Ds_Ds
{
	private $tableName = TBL_PRP_PROGRAMACION_DETALLE;
	private $tableId = 'pgd_id';
	private $tableEstado = 'pgd_estado';

	public function getTable() {
		return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
	}

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function Listado($datos){

		$listaCampos = [
			'pgd_id' => '_pgd.pgd_id',
			'pgd_situacion' => '_pgd.pgd_situacion',
			'pgd_estado' => '_pgd.pgd_estado',
			'pgd_eliminado' => '_pgd.pgd_eliminado',
			'pgd_emp_id' => '_pgd.pgd_emp_id',
			'pgd_loc_id' => '_pgd.pgd_loc_id'
		];

		$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [
			'forma_pago' => $jsonJoin->forma_pago ?? false,
			'tipo_pago' => $jsonJoin->tipo_pago ?? false,
			'tipo_moneda' => $jsonJoin->tipo_moneda ?? false,
			'documento_orden_pago' => $jsonJoin->documento_orden_pago ?? false,
			'empresa_area' => $jsonJoin->empresa_area ?? false,
			'localidad' => $jsonJoin->localidad ?? false,
			'documento' => $jsonJoin->documento ?? false,
			'tipo_documento' => $jsonJoin->tipo_documento ?? false,
			'periodo_semana' => $jsonJoin->periodo_semana ?? false,
			'documento_remitente_cuenta' => $jsonJoin->documento_remitente_cuenta ?? false,
			'remitente_cuenta' => $jsonJoin->remitente_cuenta ?? false,
			'entidad_financiera' => $jsonJoin->entidad_financiera ?? false,
			'tipo_cuenta' => $jsonJoin->tipo_cuenta ?? false,
			'documento_cuota' => $jsonJoin->documento_cuota ?? false,
			'periodo_semana_cuota' => $jsonJoin->periodo_semana_cuota ?? false,
			'documento_remitente_cuenta_cuota' => $jsonJoin->documento_remitente_cuenta_cuota ?? false,
			'remitente_cuenta_cuota' => $jsonJoin->remitente_cuenta_cuota ?? false,
			'entidad_financiera_cuota' => $jsonJoin->entidad_financiera_cuota ?? false,
			'tipo_cuenta_cuota' => $jsonJoin->tipo_cuenta_cuota ?? false
		];
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
			->from(['_pgd' => $this->tableName]);

		if($joins['forma_pago']){ $sql->joinLeft(['_pfp' => TBL_PRP_FORMA_PAGO], '_pfp.pfp_id = _pgd.pgd_pfp_id', ['pfp_id', 'pfp_nombre']); }

		if($joins['tipo_pago']){ $sql->joinLeft(['_ptp' => TBL_PRP_TIPO_PAGO], '_ptp.ptp_id = _pgd.pgd_ptp_id', ['ptp_id', 'ptp_nombre']); }

		if($joins['tipo_moneda']){ $sql->joinLeft(['_tim' => TBL_FCT_TIPO_MONEDA], '_tim.tim_id = _pgd.pgd_tim_id', ['tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion']); }

		if($joins['documento_orden_pago']){ $sql->joinLeft(['_op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO], '_op.op_id = _pgd.pgd_op_id', ['op_importe']); }

		if($joins['empresa_area']){ $sql->joinLeft(['_ema' => TBL_EMPRESA_AREA], '_ema.ema_id = _pgd.pgd_ema_id', ['ema_id', 'ema_area']); }

		if($joins['localidad']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _pgd.pgd_loc_id', ['loc_id', 'loc_nombre']); }

		if($joins['documento']){ $sql->joinLeft(['_dcu' => TBL_DCN_DOCUMENTO], '_dcu.dcu_id = _pgd.pgd_dcu_id', ['dcu_id', 'dcu_serie', 'dcu_numero', 'dcu_fecha_vencimiento', 'dcu_rte_nombre', 'dcu_rte_numero', 'dcu_bloqueo']); }

		if($joins['tipo_documento']){ $sql->joinLeft(['_tdo' => TBL_DCN_TIPO_DOCUMENTO], '_tdo.tdo_id = _dcu.dcu_tdo_id', ['tdo_id', 'tdo_nombre']); }

		if($joins['periodo_semana']){ $sql->joinLeft(['_pdi' => TBL_PERIODO_SEMANA_ISO], '_pdi.pdi_id = _dcu.dcu_pdi_id', ['pdi_id', 'pdi_numero']); }

		if($joins['documento_remitente_cuenta']){ $sql->joinLeft(['_dre' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA], '_dre.dre_dcu_id = _dcu.dcu_id', ['dre_id']); }

		if($joins['remitente_cuenta']){ $sql->joinLeft(['_drc' => TBL_DCN_REMITENTE_CUENTA], '_drc.drc_id = _dre.dre_drc_id', ['drc_id', 'drc_por_defecto']); }

		if($joins['entidad_financiera']){ $sql->joinLeft(['_efi' => TBL_ENTIDAD_FINANCIERA], '_efi.efi_id = _drc.drc_efi_id', ['efi_id', 'efi_abreviacion']); }

		if($joins['tipo_cuenta']){ $sql->joinLeft(['_tcu' => TBL_TIPO_CUENTA], '_tcu.tcu_id = _drc.drc_tcu_id', ['tcu_id', 'tcu_abreviatura']); }


		if($joins['documento_cuota']){ $sql->joinLeft(['_dcc' => TBL_DCN_DOCUMENTO_CUOTA], '_dcc.dcc_id = _pgd.pgd_dcc_id', ['dcc_id', 'dcc_numero']); }

		if($joins['periodo_semana_cuota']){ $sql->joinLeft(['_pdic' => TBL_PERIODO_SEMANA_ISO], '_pdic.pdi_id = _dcc.dcc_pdi_id', ['pdi_id_c' => '_pdic.pdi_id' , 'pdi_numero_c' => '_pdic.pdi_numero']); }

		if($joins['documento_remitente_cuenta_cuota']){ $sql->joinLeft(['_drec' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA], '_drec.dre_dcc_id = _dcc.dcc_id', ['dre_id_c' => '_drec.dre_id']); }

		if($joins['remitente_cuenta_cuota']){ $sql->joinLeft(['_drcc' => TBL_DCN_REMITENTE_CUENTA], '_drcc.drc_id = _drec.dre_drc_id', ['drc_id_c' => '_drcc.drc_id', 'drc_por_defecto_c' => '_drcc.drc_por_defecto']); }

		if($joins['entidad_financiera_cuota']){ $sql->joinLeft(['_efic' => TBL_ENTIDAD_FINANCIERA], '_efic.efi_id = _drcc.drc_efi_id', ['efi_id_c' => '_efic.efi_id', 'efi_abreviacion_c' => '_efic.efi_abreviacion']); }

		if($joins['tipo_cuenta_cuota']){ $sql->joinLeft(['_tcuc' => TBL_TIPO_CUENTA], '_tcuc.tcu_id = _drcc.drc_tcu_id', ['tcu_id_c' => '_tcuc.tcu_id', 'tcu_abreviatura_c' => '_tcuc.tcu_abreviatura']); }
		
		return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

	}

	public function getListaDocumentosDetalle($params = '', $idProgramacion = 0)
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['pd' => $this->tableName])
			->joinLeft(['do' => TBL_DCN_DOCUMENTO], 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(['mo' => TBL_FCT_TIPO_MONEDA], 'do.dcu_tim_id = mo.tim_id')
			->joinLeft(['em' => TBL_EMPRESA], 'do.dcu_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
			->joinLeft(['ea' => TBL_EMPRESA_AREA], 'do.dcu_ema_id = ea.ema_id', ['ema_id', 'ema_area'])
			->joinLeft(['lo' => TBL_LOCALIDAD], 'do.dcu_loc_id = lo.loc_id', ['loc_id', 'loc_nombre'])
			->where('pd.pgd_prg_id = :idProgramacion', ['idProgramacion' => $idProgramacion], TRUE)
			->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE);

		$order = 'pd.pgd_id DESC';

		$sql->prepare();

		$TotalRegistros = count($sql->fetchAll());

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function getListaVerDocumentosDetalle($params = '')
	{
		$listaCampos = [
			'clase'    		=> 'do.dcu_cdo_id',
			'tipo'       	=> 'do.dcu_tdo_id',
			'empresa'   	=> 'do.dcu_emp_id',
			'area'      	=> 'do.dcu_ema_id',
			'localidad'		=> 'do.dcu_loc_id',
			'ruc_dni' 		=> 'do.dcu_rte_numero',
			'persona' 		=> 'do.dcu_rte_nombre',
			'estado'    	=> 'do.dcu_estado',
			'importe'   	=> 'do.dcu_importe',
			'f_registro'	=> 'do.dcu_fecha_registro'
		];

		$listaOperadores = [
			'eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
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
			'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['pd' => $this->tableName])
			->joinLeft(['do' => TBL_DCN_DOCUMENTO], 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(['mo' => TBL_FCT_TIPO_MONEDA], 'do.dcu_tim_id = mo.tim_id')
			->joinLeft(['em' => TBL_EMPRESA], 'do.dcu_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
			->joinLeft(['ea' => TBL_EMPRESA_AREA], 'do.dcu_ema_id = ea.ema_id', ['ema_id', 'ema_area'])
			->joinLeft(['lo' => TBL_LOCALIDAD], 'do.dcu_loc_id = lo.loc_id', ['loc_id', 'loc_nombre'])
			->where('pd.pgd_eliminado = :eliminado', ['eliminado' => 0], TRUE);

		$order = 'pd.pgd_id DESC';

		$idProgramacion = 0;

		if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
		{
			if ($params[0]->idProgramacion != '') {
				$idProgramacion = $params[0]->idProgramacion;
			}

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

		$sql->where('pd.pgd_prg_id = :idProgramacion', ['idProgramacion' => $idProgramacion], TRUE);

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

	public function getListaProgramacionDetalle($params = '')
	{
		$listaCampos = [
			'id_item'    		=> 'pd.pgd_id',
			'estado'      		=> 'pd.pgd_estado',
			'contiene'          => 'do.dcu_contiene',
			'f_vencimiento'		=> 'do.dcu_fecha_vencimiento',
			'nombre_proveedor'	=> 'do.dcu_rte_nombre',
			'codigo_proveedor'	=> 'do.dcu_rte_numero',
			'tipo_documento'	=> 'td.tdo_id',
			'serie_documento'	=> 'do.dcu_serie',
			'numero_documento'	=> 'do.dcu_numero',
			'area'        		=> 'ea.ema_area',
			'localidad'			=> 'lo.loc_nombre',
			'tipo_pago'  		=> 'tp.ptp_id',
			'forma_pago' 		=> 'fp.pfp_id',
			'tipo_moneda'		=> 'mo.tim_id',
			'importe'     		=> 'pd.pgd_monto_pago',
			'banco'				=> 'IF(ef.efi_id != "", efi_id, "0")',
			'f_registro'  		=> 'pd.pgd_fecha_registro',
			'h_registro'		=> 'pd.pgd_hora_registro',
			'empresa'     		=> 'pd.pgd_emp_id'
		];

		$listaOperadores = [
			'eq' 				=> ['expr' => '%s = :%s', 						'val' => '%s'],
			'neq' 				=> ['expr' => '%s != :%s',						'val' => '%s'],
			'isnull' 			=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
			'isnotnull' 		=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
			'lt' 				=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
			'lte' 				=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
			'gt' 				=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
			'gte' 				=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
			'startswith' 		=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
			'endswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
			'contains' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
			'isempty' 			=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pd' => $this->tableName), array('pgd_id', 'pgd_op_id', 'pgd_monto_pago', 'pgd_fecha_registro', 'pgd_hora_registro', 'pgd_emp_id', 'pgd_estado'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_simbolo', 'tim_descripcion', 'tim_codigo'))
			->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id', array('dcu_version', 'dcu_id', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_vencimiento' => 'IF(dcu_fecha_vencimiento != "", dcu_fecha_vencimiento, "0000-01-01")', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_nota_dcu_id'))
			->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
			->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre'))
			->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "N/A")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
			->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
			->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id', 'drc_por_defecto'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "- - -")'))
			// CUOTAS
			->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
			->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dcu.dcc_id', array('dre_id'))
			->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
			->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id_cuota' => 'cef.efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")'))
			->where('pd.pgd_eliminado = :eliminado', ['eliminado' => 0], TRUE);

		$order = 'pd.pgd_id DESC';

		$idProgramacion = 0;

		if ($params[0]->idProgramacion != '') {
			$idProgramacion = $params[0]->idProgramacion;
		}

		if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
		{
			if ($params[0]->idProgramacion != '') {
				$idProgramacion = $params[0]->idProgramacion;
			}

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
								} elseif ($iFilter->field == 'f_vencimiento') {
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
							} elseif ($filter->field == 'f_vencimiento') // Excepción para campo del tipo fecha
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
								} elseif ($iFilter->field == 'f_vencimiento') {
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
							} elseif ($iFilter->field == 'f_vencimiento') {
								if ($iFilter->value != '') {
									$fechaFiltro = new DateTime($iFilter->value);
									$iValFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$iValFilter = $iFilter->value;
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

		$sql->where('pd.pgd_prg_id = :idProgramacion', ['idProgramacion' => $idProgramacion], TRUE);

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

	public function cambiarEstado($idItemProgramacion = '', $estado = '')
	{
		if ($idItemProgramacion != '' && !is_null($estado)) {
			$this->update(['pgd_estado' => $estado], ['conditions' => 'pgd_id = ?', 'bind' => [$idItemProgramacion]]);
		}
	}

	public function cambiarSituacion($idItemProgramacion = '', $situacion = '')
	{
		if ($idItemProgramacion != '' && $situacion != '') {
			$this->update(['pgd_situacion' => $situacion], ['conditions' => 'pgd_id = ?', 'bind' => [$idItemProgramacion]]);
		}
	}

	public function getProgramacionItemPorId($idProgramacionItem = '')
	{
		if ($idProgramacionItem != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['pi' => $this->tableName])
				->joinLeft(['do' => TBL_DCN_DOCUMENTO], 'pi.pgd_dcu_id = do.dcu_id')
				->joinLeft(['em' => TBL_EMPRESA], 'pi.pgd_emp_id = em.emp_id')
				->joinLeft(['ea' => TBL_EMPRESA_AREA], 'pi.pgd_ema_id = ea.ema_id')
				->joinLeft(['lo' => TBL_LOCALIDAD], 'pi.pgd_loc_id = lo.loc_id')
				->joinLeft(['tp' => TBL_PRP_TIPO_PAGO], 'pi.pgd_ptp_id = tp.ptp_id')
				->joinLeft(['fp' => TBL_PRP_FORMA_PAGO], 'pi.pgd_pfp_id = fp.pfp_id')
				->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'pi.pgd_tim_id = ti.tim_id')
				->where('pgd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
				->where('pgd_id = :idprogramacionitem', array('idprogramacionitem' => $idProgramacionItem), TRUE);

			$sql->prepare();

			$rsProgramacionItem = $sql->fetchRow();
			/*
				if($rsProgramacionItem !== FALSE)
				{
					$sql->select()
							->from(['pp' => TBL_PRP_PROGRAMACION_DETALLE_PEDIDO])
							->where('pgp_pgd_id = :idprogramacionitem', ['idprogramacionitem' => $idProgramacionItem], TRUE);

					$sql->prepare();

					$rsProgramacionItemPedidos = $sql->fetchAll();

					if(count($rsProgramacionItemPedidos) > 0)
					{
						$rsProgramacionItem['pedidos'] = $rsProgramacionItemPedidos;
					}

					return $rsProgramacionItem;
				}
				*/
			return $rsProgramacionItem;
		}

		return FALSE;
	}

	public function getProgramacionPendienteFueraFecha()
	{
		$semanaActual = ((new Main_Ds_PeriodoSemanaIso())->getPeriodoSemanaActual())['pdi_id'];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pd' => 'ws_prp_programacion_detalle'))
			->where('pd.pgd_pdi_id < :semanaActual', ['semanaActual' => $semanaActual], true)
			->where('pd.pgd_eliminado = :eliminado', ['eliminado' => 0], true)
			->where('pd.pgd_estado != :pagado', ['pagado' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO], true);
		$sql->prepare();

		return $sql->fetchAll();
	}
}
