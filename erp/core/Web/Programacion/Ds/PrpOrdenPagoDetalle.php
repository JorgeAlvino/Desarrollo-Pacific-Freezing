<?php

//Entidad de DB:Webapp Table:ws_prp_orden_pago_detalle

class Programacion_Ds_PrpOrdenPagoDetalle extends Fw_Ds_Ds
{
	private $tableName = TBL_PRP_ORDEN_PAGO_DETALLE;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getOrdenPagoItems($idOrdenPago = '')
	{
		/*if ($idOrdenPago != '') {
            $sql = new Fw_Ds_Select();
            $sql->select()
                ->from(array('od' => $this->tableName))
                ->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id')
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id', array('dcu_id', 'dcu_tdo_id', 'dcu_rte_nombre', 'dcu_rte_numero', 'dcu_serie', 'dcu_numero', 'dcu_serie_numero' => 'IF(dcu_serie_numero != "", dcu_serie_numero, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento'))
                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', array('op_id, op_pdi_id'))
                ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
                ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'do.dcu_id = dr.dre_dcu_id and dr.dre_dcc_id IS NULL', array('dre_tipo'))
                ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'rc.drc_id = dr.dre_drc_id', array('drc_id'))
                ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion'))
                ->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
                ->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
                ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
                ->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
                ->joinLeft(array('pe' => TBL_PERSONA), 'od.ppd_prs_id_creador = pe.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_email_3'))
                // CUOTAS
                ->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
                ->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, pi.pdi_numero)'))
                ->joinLeft(array('cdr' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdr.dre_dcc_id = dcu.dcc_id', array('dre_tipo' => 'IF(cdr.dre_tipo != "", cdr.dre_tipo, dr.dre_tipo)'))
                ->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdr.dre_drc_id = crc.drc_id', array('drc_id', 'drc_tcu_id' => 'IF(crc.drc_tcu_id != "", crc.drc_tcu_id, rc.drc_tcu_id)', 'drc_tim_id' => 'IF(crc.drc_tim_id != "", crc.drc_tim_id, rc.drc_tim_id)', 'drc_numero_cuenta' => 'IF(crc.drc_numero_cuenta != "", crc.drc_numero_cuenta, rc.drc_numero_cuenta)', 'drc_codigo_cuenta_interbancaria' => 'IF(crc.drc_codigo_cuenta_interbancaria != "", crc.drc_codigo_cuenta_interbancaria, rc.drc_codigo_cuenta_interbancaria)'))
                ->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, ef.efi_abreviacion)'))
                ->where('od.ppd_pop_id = :ordenpago', ['ordenpago' => $idOrdenPago], true)
                ->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], true);
            $sql->prepare();
            return $sql->fetchAll();
        }*/

		if ($idOrdenPago != '') {
			$sql = new Fw_Ds_Select();
			$sql->select()
				->from(array('od' => $this->tableName))
				->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id')
				->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id', array('dcu_id', 'dcu_version', 'dcu_tdo_id', 'dcu_rte_nombre', 'dcu_rte_numero', 'dcu_serie', 'dcu_numero', 'dcu_serie_numero' => 'IF(dcu_serie_numero != "", dcu_serie_numero, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_importe_neto'))
				//->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', array('op_id, op_pdi_id'))
				->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
				->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
				->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'do.dcu_id = dr.dre_dcu_id and dr.dre_dcc_id IS NULL', array('dre_tipo'))
				->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'rc.drc_id = dr.dre_drc_id', array('drc_id'))
				->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion'))
				->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
				->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
				->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
				->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
				->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
				->joinLeft(array('pe' => TBL_PERSONA), 'od.ppd_prs_id_creador = pe.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_email_3'))
				// CUOTAS
				->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
				->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, pi.pdi_numero)'))
				->joinLeft(array('cdr' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdr.dre_dcc_id = dcu.dcc_id', array('dre_tipo' => 'IF(cdr.dre_tipo != "", cdr.dre_tipo, dr.dre_tipo)'))
				->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdr.dre_drc_id = crc.drc_id', array('drc_id', 'drc_tcu_id' => 'IF(crc.drc_tcu_id != "", crc.drc_tcu_id, rc.drc_tcu_id)', 'drc_tim_id' => 'IF(crc.drc_tim_id != "", crc.drc_tim_id, rc.drc_tim_id)', 'drc_numero_cuenta' => 'IF(crc.drc_numero_cuenta != "", crc.drc_numero_cuenta, rc.drc_numero_cuenta)', 'drc_codigo_cuenta_interbancaria' => 'IF(crc.drc_codigo_cuenta_interbancaria != "", crc.drc_codigo_cuenta_interbancaria, rc.drc_codigo_cuenta_interbancaria)'))
				->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, ef.efi_abreviacion)'))
				->where('od.ppd_pop_id = :ordenpago', ['ordenpago' => $idOrdenPago], true)
				->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], true)
				->where('op_id is :nulo', ['nulo' => null], true);
			$sql->prepare();
			$array1 = $sql->fetchAll();

			$sql = new Fw_Ds_Select();
			$sql->select()
				->from(array('od' => $this->tableName))
				->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id')
				->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id', array('dcu_id', 'dcu_version', 'dcu_tdo_id', 'dcu_rte_nombre', 'dcu_rte_numero', 'dcu_serie', 'dcu_numero', 'dcu_serie_numero' => 'IF(dcu_serie_numero != "", dcu_serie_numero, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_importe_neto'))
				//->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', array('op_id, op_pdi_id'))
				->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'op.op_id = pd.pgd_op_id', ['op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'])
				->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
				->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'do.dcu_id = dr.dre_dcu_id and dr.dre_dcc_id IS NULL', array('dre_tipo'))
				->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'rc.drc_id = dr.dre_drc_id', array('drc_id'))
				->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion'))
				->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
				->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
				->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
				->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
				->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
				->joinLeft(array('pe' => TBL_PERSONA), 'od.ppd_prs_id_creador = pe.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_email_3'))
				// CUOTAS
				->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
				->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, pi.pdi_numero)'))
				->joinLeft(array('cdr' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdr.dre_dcc_id = dcu.dcc_id', array('dre_tipo' => 'IF(cdr.dre_tipo != "", cdr.dre_tipo, dr.dre_tipo)'))
				->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdr.dre_drc_id = crc.drc_id', array('drc_id', 'drc_tcu_id' => 'IF(crc.drc_tcu_id != "", crc.drc_tcu_id, rc.drc_tcu_id)', 'drc_tim_id' => 'IF(crc.drc_tim_id != "", crc.drc_tim_id, rc.drc_tim_id)', 'drc_numero_cuenta' => 'IF(crc.drc_numero_cuenta != "", crc.drc_numero_cuenta, rc.drc_numero_cuenta)', 'drc_codigo_cuenta_interbancaria' => 'IF(crc.drc_codigo_cuenta_interbancaria != "", crc.drc_codigo_cuenta_interbancaria, rc.drc_codigo_cuenta_interbancaria)'))
				->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, ef.efi_abreviacion)'))
				->where('od.ppd_pop_id = :ordenpago', ['ordenpago' => $idOrdenPago], true)
				->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], true)
				->where('op.op_eliminado = :op_eliminado', ['op_eliminado' => 0], true)
				->where('op_id is not :nulo', ['nulo' => null], true);
			$sql->prepare();
			$array2 = $sql->fetchAll();

			$result = array_merge($array1, $array2);
			return $result;
		}

		return [];
	}

	public function getOrdenPagoDetalle($idOrdenPago = '', $params = '')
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
			'eq'				=> ['expr' => '%s = :%s', 'val' => '%s'],
			'neq'				=> ['expr' => '%s != :%s', 'val' => '%s'],
			'isnull' 			=> ['expr' => '%s IS NULL', 'val' => '%s'],
			'isnotnull' 		=> ['expr' => '%s IS NOT NULL', 'val' => '%s'],
			'lt' 				=> ['expr' => '%s < :%s', 'val' => '%s'],
			'lte' 				=> ['expr' => '%s <= :%s', 'val' => '%s'],
			'gt' 				=> ['expr' => '%s > :%s', 'val' => '%s'],
			'gte' 				=> ['expr' => '%s >= :%s', 'val' => '%s'],
			'startswith' 		=> ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
			'endswith' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
			'contains' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
			'isempty' 			=> ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
			'isnotempty' 		=> ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['od' => $this->tableName])
			->joinLeft(array('da' => TBL_PRP_ORDEN_PAGO_DETALLE_ARCHIVO), 'od.ppd_id = da.oda_ppd_id and da.oda_tipo_archivo = 1', array('oda_id', 'oda_codigo', 'oda_nombre_archivo', 'oda_dir_archivo', 'oda_observacion'))
			->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago', 'pgd_fecha_registro', 'pgd_hora_registro', 'pgd_emp_id', 'pgd_estado'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
			->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "N/A")'))
			->joinLeft(array('tc' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = tc.tcu_id', array('tcu_id', 'tcu_abreviatura' => 'IF(tc.tcu_abreviatura != "", tc.tcu_abreviatura, "- - -")'))
			// CUOTAS
			->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
			->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero_cuota' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, "- - -")'))
			->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dcu.dcc_id', array('dre_id'))
			->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
			->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")'))
			->joinLeft(array('ctc' => TBL_TIPO_CUENTA), 'crc.drc_tcu_id = ctc.tcu_id', array('tcu_id', 'tcu_abreviatura_cuota' => 'IF(ctc.tcu_abreviatura != "", ctc.tcu_abreviatura, "- - -")'))
			->where('od.ppd_pop_id = :idordenpago', ['idordenpago' => $idOrdenPago], TRUE)
			->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], TRUE);

		$order = 'od.ppd_id DESC';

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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

	public function getOrdenesPagoDetalleAdministrador($params = '')
	{
		$listaCampos =	[
			'id_pago'    		=> 'pd.pgd_id',
			'estado'			=> 'od.ppd_estado',
			'codigo_orden'		=> 'op.pop_codigo',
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
			'eq'				=> ['expr' => '%s = :%s', 'val' => '%s'],
			'neq'				=> ['expr' => '%s != :%s', 'val' => '%s'],
			'isnull' 			=> ['expr' => '%s IS NULL', 'val' => '%s'],
			'isnotnull' 		=> ['expr' => '%s IS NOT NULL', 'val' => '%s'],
			'lt' 				=> ['expr' => '%s < :%s', 'val' => '%s'],
			'lte' 				=> ['expr' => '%s <= :%s', 'val' => '%s'],
			'gt' 				=> ['expr' => '%s > :%s', 'val' => '%s'],
			'gte' 				=> ['expr' => '%s >= :%s', 'val' => '%s'],
			'startswith' 		=> ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
			'endswith' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
			'contains' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
			'isempty' 			=> ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
			'isnotempty' 		=> ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['od' => $this->tableName])
			->joinLeft(array('op' => TBL_PRP_ORDEN_PAGO), 'od.ppd_pop_id = op.pop_id', array('pop_id', 'pop_codigo'))
			->joinLeft(array('da' => TBL_PRP_ORDEN_PAGO_DETALLE_ARCHIVO), 'od.ppd_id = da.oda_ppd_id and da.oda_tipo_archivo = 1', array('oda_id', 'oda_codigo', 'oda_nombre_archivo', 'oda_dir_archivo', 'oda_observacion'))
			->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago', 'pgd_fecha_registro', 'pgd_hora_registro', 'pgd_emp_id', 'pgd_estado'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
			->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "N/A")'))
			->joinLeft(array('tc' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = tc.tcu_id', array('tcu_id', 'tcu_abreviatura' => 'IF(tc.tcu_abreviatura != "", tc.tcu_abreviatura, "- - -")'))
			// CUOTAS
			->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
			->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero_cuota' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, "- - -")'))
			->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dcu.dcc_id', array('dre_id'))
			->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
			->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")'))
			->joinLeft(array('ctc' => TBL_TIPO_CUENTA), 'crc.drc_tcu_id = ctc.tcu_id', array('tcu_id', 'tcu_abreviatura_cuota' => 'IF(ctc.tcu_abreviatura != "", ctc.tcu_abreviatura, "- - -")'))
			->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], TRUE);

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('op.pop_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('op.pop_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

		$order = 'od.ppd_id DESC';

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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

	public function getOrdenesPagoDetalleFinanzas($params = '')
	{
		$listaCampos =	[
			'id_pago'    		=> 'pd.pgd_id',
			'codigo_orden'		=> 'op.pop_codigo',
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
			'eq'				=> ['expr' => '%s = :%s', 'val' => '%s'],
			'neq'				=> ['expr' => '%s != :%s', 'val' => '%s'],
			'isnull' 			=> ['expr' => '%s IS NULL', 'val' => '%s'],
			'isnotnull' 		=> ['expr' => '%s IS NOT NULL', 'val' => '%s'],
			'lt' 				=> ['expr' => '%s < :%s', 'val' => '%s'],
			'lte' 				=> ['expr' => '%s <= :%s', 'val' => '%s'],
			'gt' 				=> ['expr' => '%s > :%s', 'val' => '%s'],
			'gte' 				=> ['expr' => '%s >= :%s', 'val' => '%s'],
			'startswith' 		=> ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
			'endswith' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
			'contains' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
			'isempty' 			=> ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
			'isnotempty' 		=> ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['od' => $this->tableName])
			->joinLeft(array('op' => TBL_PRP_ORDEN_PAGO), 'od.ppd_pop_id = op.pop_id', array('pop_id', 'pop_codigo'))
			->joinLeft(array('da' => TBL_PRP_ORDEN_PAGO_DETALLE_ARCHIVO), 'od.ppd_id = da.oda_ppd_id and da.oda_tipo_archivo = 1', array('oda_id', 'oda_codigo', 'oda_nombre_archivo', 'oda_dir_archivo', 'oda_observacion'))
			->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'od.ppd_pgd_id = pd.pgd_id', array('pgd_id', 'pgd_monto_pago', 'pgd_fecha_registro', 'pgd_hora_registro', 'pgd_emp_id', 'pgd_estado'))
			->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'pd.pgd_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
			->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'pd.pgd_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
			->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'pd.pgd_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
			->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pd.pgd_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'pd.pgd_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
			->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'pd.pgd_dcu_id = do.dcu_id')
			->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre'))
			->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
			->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
			->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(ef.efi_abreviacion != "", ef.efi_abreviacion, "N/A")'))
			->joinLeft(array('tc' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = tc.tcu_id', array('tcu_id', 'tcu_abreviatura' => 'IF(tc.tcu_abreviatura != "", tc.tcu_abreviatura, "- - -")'))
			// CUOTAS
			->joinLeft(array('dcu' => TBL_DCN_DOCUMENTO_CUOTA), 'pd.pgd_dcc_id = dcu.dcc_id', array('dcc_id', 'dcc_numero'))
			->joinLeft(array('cpi' => TBL_PERIODO_SEMANA_ISO), 'dcu.dcc_pdi_id = cpi.pdi_id', array('pdi_id', 'pdi_numero_cuota' => 'IF(cpi.pdi_numero != "", cpi.pdi_numero, "- - -")'))
			->joinLeft(array('cdc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'cdc.dre_dcc_id = dcu.dcc_id', array('dre_id'))
			->joinLeft(array('crc' => TBL_DCN_REMITENTE_CUENTA), 'cdc.dre_drc_id = crc.drc_id', array('drc_id'))
			->joinLeft(array('cef' => TBL_ENTIDAD_FINANCIERA), 'crc.drc_efi_id = cef.efi_id', array('efi_id', 'efi_abreviacion_cuota' => 'IF(cef.efi_abreviacion != "", cef.efi_abreviacion, "- - -")'))
			->joinLeft(array('ctc' => TBL_TIPO_CUENTA), 'crc.drc_tcu_id = ctc.tcu_id', array('tcu_id', 'tcu_abreviatura_cuota' => 'IF(ctc.tcu_abreviatura != "", ctc.tcu_abreviatura, "- - -")'))
			->where('od.ppd_eliminado = :eliminado', ['eliminado' => 0], TRUE);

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

			if ($whereOrCreator) {
				$sql->whereOr('ppd_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
			} else {
				$sql->where('ppd_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
			}
		} else {
			$sql->where('ppd_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
		}

		$order = 'od.ppd_id DESC';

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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

	public function eliminarItemOrdenPago($idOrdenPagoItem = '')
	{
		if ($idOrdenPagoItem != '') {
			$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle;
			$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle;

			$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_id' => $idOrdenPagoItem]);

			$this->update(['ppd_eliminado' => 1], ['conditions' => 'ppd_id = ?', 'bind' => [$idOrdenPagoItem]]);

			$tblPrpProgramacionDetalle->cambiarSituacion($rsPrpOrdenPagoDetalle['ppd_pgd_id'], 1); // Fuera de orden de pago

			//registrar suceso
			global $scs;
			$scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO_DETALLE, $idOrdenPagoItem, HITO_PROGRAMACION_ORDEN_PAGO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
		}
	}
}
