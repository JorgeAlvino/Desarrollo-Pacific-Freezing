<?php

//Entidad de DB:Webapp Table:ws_fct_documento

class Facturacion_Ds_FctDocumento extends Fw_Ds_Ds
{
	private $tableName = TBL_FCT_DOCUMENTO;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getCorrelativo($idEmpresa = '', $idSerie = '')
	{
		if ($idEmpresa != '' && $idSerie != '') {
			$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();

			if ($tblFctDocumentoSerie->rowExists(['dos_id' => $idSerie, 'dos_emp_id' => $idEmpresa])) {
				$sql = new Fw_Ds_Select();

				$sql->select()
					->from(['dc' => TBL_FCT_DOCUMENTO], ['actual' => 'MAX(doc_correlativo)'])
					->where("doc_correlativo IS NOT NULL OR doc_correlativo != ''", [], false)
					->where('doc_emp_id = :emp_id', ['emp_id' => $idEmpresa], true)
					->where('doc_dos_id = :dos_id', ['dos_id' => $idSerie], true);

				$sql->prepare();

				$rsRecord = $sql->fetchRow();

				if ($rsRecord['actual'] !== NULL) {
					return $rsRecord['actual'];
				} else {
					return 0;
				}
			}
		}

		return false;
	}

	public function getTipoDocumento($idDocumento = '')
	{
		if ($idDocumento != '') {
			$rsFctDocumento = $this->getRow(['doc_id' => $idDocumento]);

			if ($rsFctDocumento !== false) {
				return $rsFctDocumento['doc_tdd_id'];
			}
		}

		return 0;
	}

	public function getlistaDocumento($valor = '', $idSerie = '', $idMoneda = '', $rucCliente = '', $esPagoAnticipo = 0)
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['dc' => TBL_FCT_DOCUMENTO])
			->joinLeft(['tm' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = tm.tim_id')
			->where('doc_emp_id = :emp_id', ['emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);

		if ($idSerie != '') {

			$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();

			$rsFctDocumentoSerie = $tblFctDocumentoSerie->getRow(['dos_id' => $idSerie]);

			if ($rsFctDocumentoSerie !== false && $rsFctDocumentoSerie['dos_tdd_id_padre'] > 0) {
				$rsFctDocumentoSeriePadre = $tblFctDocumentoSerie->getRow(['dos_emp_id' => $rsFctDocumentoSerie['dos_emp_id'], 'dos_tdd_id' => $rsFctDocumentoSerie['dos_tdd_id_padre'], 'dos_fsr_id' => $rsFctDocumentoSerie['dos_fsr_id']]);

				if ($rsFctDocumentoSeriePadre !== false) {
					$sql->where('doc_dos_id = :dos_id', ['dos_id' => (int)$rsFctDocumentoSeriePadre['dos_id']], true);
				}
			}
		}

		if ($idMoneda != '') {
			$sql->where('doc_tim_id = :tim_id', ['tim_id' => (int)$idMoneda], true);
		}

		if ($rucCliente != '' && $rucCliente != '0') {
			$sql->where('doc_cli_nro_documento = :ruc_cliente', ['ruc_cliente' => $rucCliente], true);
		}

		if ($esPagoAnticipo == 1) {
			$sql->where('doc_pago_anticipado = :anticipado', ['anticipado' => 1], true);
		}

		if ($valor != '') {
			$sql->where("CONCAT_WS(' ',doc_serie_codigo, doc_cli_nombre, doc_cli_nro_documento) LIKE :valor", array('valor' => '%' . $valor . '%'), true);
		}

		$sql->prepare();
		//echo $sql->query();
		//var_dump($sql->debug());
		$rsDocumentos = $sql->fetchAll();

		$rsFormated = [];

		if ($rsDocumentos !== false) {
			foreach ($rsDocumentos as $item) {
				if ($esPagoAnticipo == 1) {
					$documentoCliente = $item['doc_serie_codigo'] . ': ' . $item['tim_simbolo'] . ' ' . $item['doc_total'];
				} else {
					$documentoCliente = $item['doc_serie_codigo'] . ': ' . $item['doc_cli_nombre'] . ' - ' . $item['doc_cli_nro_documento'];
				}

				$rsFormated[] = [
					'id' => $item['doc_id'],
					'documento' => $item['doc_serie_codigo'],
					'documento_cliente' => $documentoCliente,
					'cliente' => $item['doc_cli_nombre'] . ' - ' . $item['doc_cli_nro_documento'],
					'total' => $item['tim_simbolo'] . ' ' . $item['doc_total'],
					'moneda' => $item['tim_simbolo'],
					'monto' => $item['doc_total']
				];
			}
		}

		return $rsFormated;
	}

	// Para el grid de kendoui
	public function getDocumentos($params = '', $tipoUsuario = 0)
	{
		$listaCampos = [
			'doc_id'			 	=> 'dc.doc_id',
			'empresa'      	=> 'em.emp_id',
			'documento'    	=> 'dt.tdd_id',
			'estado'       	=> 'dc.doc_estado',
			'estado_sunat' 	=> 'dc.doc_estado_sunat',
			'serie'        	=> 'dc.doc_dos_serie',
			'codigo'       	=> 'dc.doc_codigo',
			'razon_social' 	=> 'dc.doc_cli_nombre',
			'f_emision'    	=> 'dc.doc_fecha_emision',
			'h_emision'    	=> 'dc.doc_hora_emision',
			'moneda'     		=> 'mn.tim_id',
			'total'        	=> 'dc.doc_total',
			'f_registro'   	=> 'dc.doc_fecha_registro',
			'h_registro' 		=> 'dc.doc_hora_registro',
			'creador' 			=> 'CONCAT_WS(" ",prs_nombres,prs_apellido_paterno,prs_apellido_materno)',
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
			'contains' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s%%'],
			'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
			'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
			'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['dc' => TBL_FCT_DOCUMENTO], ['doc_id', 'doc_codigo_local', 'doc_dos_serie', 'doc_codigo', 'doc_serie_codigo', 'doc_cli_id', 'doc_cli_nombre', 'doc_cli_nro_documento', 'doc_total_gravadas', ' doc_total_inafectas', 'doc_total_exoneradas', 'doc_total_gratuitas', 'doc_otros_cargos', 'doc_igv', 'doc_total', 'doc_estado', 'doc_estado_sunat', 'doc_fecha_registro', 'doc_hora_registro', 'doc_prs_id_creador', 'doc_nro_contenedor', 'doc_condicion_venta', 'doc_fecha_emision', 'doc_hora_emision', 'doc_orden_compra_nro', 'doc_orden_compra_fecha', 'doc_debaja_estado'])
			->joinLeft(['em' => TBL_EMPRESA], 'dc.doc_emp_id = em.emp_id', ['emp_id', 'emp_abreviatura'])
			->joinLeft(['dt' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = dt.tdd_id', ['tdd_id', 'tdd_nombre'])
			->joinLeft(['cl' => TBL_CLIENTE], 'dc.doc_cli_id = cl.cli_id', ['cli_razon_social'])
			->joinLeft(['mn' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = mn.tim_id', ['tim_descripcion', 'tim_simbolo'])
			->joinLeft(['ps' => TBL_PERSONA], 'dc.doc_prs_id_creador = ps.prs_id', ['prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno']);
		//->where('dc.doc_eliminado = :eliminado', ['eliminado' => 0], true);
		//->order('dc.doc_id DESC');

		// Filtros aplicables desde el listado
		$iWhere = [];
		$iValWhere = [];
		$iExpWhere = '';

		$where = [];
		$valWhere = [];
		$expWhere = '';

		$order = 'dc.doc_id DESC';

		if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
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
								} elseif ($iFilter->field == 'f_emision') // excepcion para campo del tipo fecha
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

							//$sql->where($iExpWhere, $iValWhere, true);
						} else {
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} elseif ($filter->field == 'f_emision') // excepcion para campo del tipo fecha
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

					//$sql->where($expWhere, $valWhere, true);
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
								} elseif ($iFilter->field == 'f_emision') // excepcion para campo del tipo fecha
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

							//$sql->where($iExpWhere, $iValWhere, true);
						} else {
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} elseif ($filter->field == 'f_emision') // excepcion para campo del tipo fecha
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
					//$sql->where($expWhere, $valWhere, true);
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

		if ($tipoUsuario == 1)  // usuario operador
		{
			$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

			$listaIdsCompartidos = $tblUsuarioModulo->getUsuarioModuloCompartido($_SESSION[FE_USER_SESSION]['usu_id'], MOD_FACTURACION);

			$sql->where('dc.doc_eliminado = :eliminado', ['eliminado' => 0], true);
			//$sql->where('dc.doc_fecha_registro >= :doc_fecha_registro', ['doc_fecha_registro' => '2019-08-13'], true); // 2019-08-13 Fecha en la que se envía documentos a efact

			if (count($listaIdsCompartidos) > 0) {
				$sql->where('doc_usu_id_creador IN (' . $_SESSION[FE_USER_SESSION]['usu_id'] . ', ' . implode(', ', $listaIdsCompartidos) . ')', [], false);
			} else {
				$sql->where('doc_usu_id_creador = :usu_id', ['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']], true);
			}

			if (count($iWhere) > 0 && count($iValWhere) > 0 && $iExpWhere != '') {
				$sql->where($iExpWhere, $iValWhere, true);
			}

			if (count($where) > 0 && count($valWhere) > 0 && $expWhere != '') {
				$sql->where($expWhere, $valWhere, true);
			}
		} elseif ($tipoUsuario == 2) // usuario supervisor
		{

			$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();

			$listaIdsDependientes = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FACTURACION);

			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

			$rsEmpresas = $tblPersonaEmpresa->getPersonaEmpresas($_SESSION[FE_USER_SESSION]['usu_prs_id']);

			$listaEmpresas = [];

			if (count($rsEmpresas) > 0) {
				foreach ($rsEmpresas as $itemEmpresa) {
					$listaEmpresas[] = $itemEmpresa['id_empresa'];
				}
			}

			$valWherePrev = [];
			$expWherePrev = '';

			if (count($iWhere) > 0 && count($iValWhere) > 0 && $iExpWhere != '') {
				foreach ($iValWhere as $iKey => $iValue) {
					$valWherePrev[$iKey] = $iValue;
				}

				$expWherePrev = ' AND (' . $iExpWhere . ')';
			}

			if (count($where) > 0 && count($valWhere) > 0 && $expWhere != '') {
				foreach ($valWhere as $fKey => $fValue) {
					$valWherePrev[$fKey] = $fValue;
				}

				$expWherePrev .= ' AND (' . $expWhere . ')';
			}

			if (count($listaIdsDependientes) > 0) {
				$valWhereFinal = $valWherePrev;
				$valWhereFinal['eliminado'] = 0;
				$valWhereFinal['estado'] = 0;

				$sql->where('(dc.doc_eliminado = :eliminado) AND (doc_estado > :estado) AND doc_prs_id_creador IN (' . implode(', ', $listaIdsDependientes) . ') AND doc_emp_id IN (' . implode(', ', $listaEmpresas) . ')' . $expWherePrev, $valWhereFinal, true);

				$valWhereFinalOr = $valWherePrev;
				$valWhereFinalOr['eliminado1'] = 0;
				$valWhereFinalOr['estado1'] = 0;

				$sql->whereOr('(dc.doc_eliminado = :eliminado1) AND (doc_estado >= :estado1) AND doc_prs_id_creador IN (' . $_SESSION[FE_USER_SESSION]['usu_prs_id'] . ') AND doc_emp_id IN (' . implode(', ', $listaEmpresas) . ')' . $expWherePrev, $valWhereFinalOr, true);
			} else {
				$valWhereFinal = $valWherePrev;
				$valWhereFinal[0]['eliminado'] = 0;
				$valWhereFinal[0]['estado'] = 0;

				$sql->whereOr('(dc.doc_eliminado = :eliminado) AND (doc_estado >= :estado) AND doc_prs_id_creador IN (' . $_SESSION[FE_USER_SESSION]['usu_prs_id'] . ') AND doc_emp_id IN (' . implode(', ', $listaEmpresas) . ')' . $expWherePrev, $valWhereFinal, true);
			}

			//$sql->where('doc_usu_id_creador IN ('.implode(', ', $listaIdsDependientes).')', [], false);
			//$sql->where('doc_prs_id_creador IN ('.implode(', ', $listaIdsDependientes).')', [], false);
			//$sql->where('dc.doc_fecha_registro >= :doc_fecha_registro', ['doc_fecha_registro' => '2019-08-13'], true); // 2019-08-13 Fecha en la que se envía documentos a efact

		} elseif ($tipoUsuario == 3) // usuario administrador
		{
			$sql->where('dc.doc_eliminado = :eliminado', ['eliminado' => 0], true);
			//$sql->where('dc.doc_fecha_registro >= :doc_fecha_registro', ['doc_fecha_registro' => '2019-08-13'], true); // 2019-08-13 Fecha en la que se envía documentos a efact
			//puede ver todo registros

			if (count($iWhere) > 0 && count($iValWhere) > 0 && $iExpWhere != '') {
				$sql->where($iExpWhere, $iValWhere, true);
			}

			if (count($where) > 0 && count($valWhere) > 0 && $expWhere != '') {
				$sql->where($expWhere, $valWhere, true);
			}
		} else {
			$sql->where('dc.doc_eliminado = :eliminado', ['eliminado' => 0], true);
			//$sql->where('dc.doc_fecha_registro >= :doc_fecha_registro', ['doc_fecha_registro' => '2019-08-13'], true); // 2019-08-13 Fecha en la que se envía documentos a efact

			if (count($iWhere) > 0 && count($iValWhere) > 0 && $iExpWhere != '') {
				$sql->where($iExpWhere, $iValWhere, true);
			}

			if (count($where) > 0 && count($valWhere) > 0 && $expWhere != '') {
				$sql->where($expWhere, $valWhere, true);
			}
		}

		$sql->prepare();

		//echo $sql->query();
		//var_dump($sql->debug());

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function getDocumento($idFctDocumento = '')
	{
		if ($idFctDocumento != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['dc' => TBL_FCT_DOCUMENTO])
				->joinLeft(['dt' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = dt.tdd_id')
				->joinLeft(['ct' => TBL_FCT_CODIGO_TIPO_OPERACION], 'dc.doc_cto_id = ct.cto_id')
				->joinLeft(['cl' => TBL_CLIENTE], 'dc.doc_cli_id = cl.cli_id')
				->joinLeft(['di' => TBL_FCT_TIPO_DOCUMENTO_IDENTIDAD], 'dc.doc_cli_tdc_id = tdc_id')
				->joinLeft(['mn' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = mn.tim_id')
				->joinLeft(['pc' => TBL_PLAN_CUENTA_NACIONAL], 'dc.doc_pcn_id = pc.pcn_id')
				->joinLeft(['cd' => TBL_FCT_CODIGO_BIEN_SERVICIO_DETRACCION], 'dc.doc_detraccion_cbs_id = cd.cbs_id')
				->where('dc.doc_id = :doc_id', ['doc_id' => $idFctDocumento], true);

			$sql->prepare();

			$rsFctDocumento = $sql->fetchRow();

			if ($rsFctDocumento !== false) {
				$esExportacion = false;
				$totalValorVenta = 0;

				// guias
				$sql->select()
					->from(['dg' => TBL_FCT_DOCUMENTO_GUIA])
					->joinLeft(['dt' => TBL_FCT_TIPO_DOCUMENTO], 'dg.dog_doc_id = dt.tdd_id')
					->where('dg.dog_doc_id = :doc_id', ['doc_id' => $idFctDocumento], true);

				$sql->prepare();

				$rsFctDocumentoGuias = $sql->fetchAll();

				if (count($rsFctDocumentoGuias) > 0) {
					$rsFctDocumento['guias'] = $rsFctDocumentoGuias;
				}

				// anticipos
				$sql->select()
					->from(['da' => TBL_FCT_DOCUMENTO_ANTICIPO])
					->joinLeft(['dc' => TBL_FCT_DOCUMENTO], 'da.doa_doc_id_anticipo = dc.doc_id', ['doc_total'])
					->joinLeft(['td' => TBL_FCT_TIPO_DOCUMENTO], 'da.doa_doc_tdd_id = td.tdd_id', ['tdd_nombre'])
					->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = ti.tim_id', ['tim_simbolo'])
					->where('da.doa_doc_id = ?', $idFctDocumento);

				$sql->prepare();

				$rsFctDocumentoAnticipos = $sql->fetchAll();

				if (count($rsFctDocumentoAnticipos) > 0) {
					$rsFctDocumento['anticipos'] = $rsFctDocumentoAnticipos;
				}

				$sql->select()
					->from(['dd' => TBL_FCT_DOCUMENTO_DETALLE])
					->joinLeft(['tu' => TBL_FCT_TIPO_UNIDAD_MEDIDA_COMERCIAL], 'dd.dod_tun_id = tu.tun_id')
					->joinLeft(['ai' => TBL_FCT_TIPO_AFECTACION_IGV], 'dd.dod_tai_id = ai.tai_id')
					->joinLeft(['tp' => TBL_FCT_TIPO_PRECIO_VENTA_UNITARIO], 'ai.tai_tpv_id = tp.tpv_id')
					->joinLeft(['cs' => TBL_FCT_CODIGO_PRODUCTO_SUNAT], 'dd.dod_cps_id = cs.cps_id', ['cps_codigo_producto', 'cps_producto'])
					->where('dd.dod_eliminado = :eliminado', ['eliminado' => 0], true)
					->where('dd.dod_doc_id = :doc_id', ['doc_id' => $idFctDocumento], true);

				$sql->prepare();

				$rsFctDocumentoDetalle = $sql->fetchAll();

				$nroItems = 0;

				if (count($rsFctDocumentoDetalle) > 0) {
					foreach ($rsFctDocumentoDetalle as $key => $itemDetalle) {
						if ($itemDetalle['dod_tai_id'] == 18) {
							$esExportacion = true;
						}

						$totalValorVenta += $itemDetalle['dod_sub_total'];

						$sql->select()
							->from(['tt' => TBL_FCT_TIPO_TRIBUTO]);

						if ($itemDetalle['tai_grupo'] == 1) {
							if ($itemDetalle['tai_id'] == 1) {
								$sql->where('tit_id = ?', 1);
							} elseif ($itemDetalle['tai_id'] == 8) {
								//aqui tambien puede ser 2 o 5 ahora usaremos 5
								$sql->where('tit_id = ?', 5);
							} else {
								$sql->where('tit_id = ?', 5);
							}
						} elseif ($itemDetalle['tai_grupo'] == 2) {
							if ($itemDetalle['tai_id'] == 11) {
								$sql->where('tit_id = ?', 7);
							} elseif ($itemDetalle['tai_id'] == 18) {
								//aqui tambien se puede usar el 4 o 5 ahora usaremos 4
								$sql->where('tit_id = ?', 4);
							} else {
								$sql->where('tit_id = ?', 5);
							}
						} elseif ($itemDetalle['tai_grupo'] == 3) {
							$sql->where('tit_id = ?', 6);
						} elseif ($itemDetalle['tai_grupo'] == 4) {
							$sql->where('tit_id = ?', 5);
						}

						$sql->prepare();

						$rsFctDocumentoDetalle[$key]['tributo'] = $sql->fetchRow();

						$nroItems++;
					}


					$rsFctDocumento['detalle'] = $rsFctDocumentoDetalle;
				}

				$rsFctDocumento['es_exportacion'] = $esExportacion;
				$rsFctDocumento['total_valor_venta'] = $totalValorVenta;
				$rsFctDocumento['nro_items'] = $nroItems;

				return $rsFctDocumento;
			}
		}

		return false;
	}

	public function getDocumentoCabecera($idFctDocumento = '')
	{
		if ($idFctDocumento != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['dc' => TBL_FCT_DOCUMENTO])
				->joinLeft(['dt' => TBL_FCT_TIPO_DOCUMENTO], 'dc.doc_tdd_id = dt.tdd_id')
				->joinLeft(['cl' => TBL_CLIENTE], 'dc.doc_cli_id = cl.cli_id')
				->joinLeft(['mn' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = mn.tim_id')
				->joinLeft(['pc' => TBL_PLAN_CUENTA_NACIONAL], 'dc.doc_pcn_id = pc.pcn_id')
				->where('dc.doc_id = :doc_id', ['doc_id' => $idFctDocumento], true);

			$sql->prepare();

			return $sql->fetchRow();
		}

		return false;
	}

	public function getCliente($idFctDocumento = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['dc' => TBL_FCT_DOCUMENTO], ['doc_cli_id', 'doc_cli_nombre', 'doc_cli_tdc_id', 'doc_cli_nro_documento', 'doc_cli_email', 'doc_cli_direccion'])
			->where('doc_id = ?', $idFctDocumento);

		$sql->prepare();

		$rsCliente = $sql->fetchRow();

		if ($rsCliente !== false) {
			return $rsCliente;
		}

		return false;
	}

	public function actualizarEstado($idDocumento = '', $estado = '', $fechaEmisionFormat = '')
	{
		if ($idDocumento != '' && $estado != '') {
			//registro sucesos
			global $scs;

			//registro notificacion
			global $ntf;

			$listaEstadoFctDocumento = array(
				1 => HITO_FCT_DOCUMENTO_INGRESADO,
				2 => HITO_FCT_DOCUMENTO_APROBADO_PARCIAL,
				3 => HITO_FCT_DOCUMENTO_APROBADO,
				4 => HITO_FCT_DOCUMENTO_ENVIADO
			);

			$listaEstadoFctDocumentoItem = array(
				1 => HITO_FCT_DOCUMENTO_ITEM_INGRESADO,
				2 => HITO_FCT_DOCUMENTO_ITEM_APROBADO_PARCIAL,
				3 => HITO_FCT_DOCUMENTO_ITEM_APROBADO,
				4 => HITO_FCT_DOCUMENTO_ITEM_ENVIADO
			);

			$rsFctDocumento = $this->getRow(['doc_id' => $idDocumento]);

			if ($rsFctDocumento !== false) {
				$this->update(['doc_estado' => $estado], ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);

				/*registrar suceso*/
				$idSuceso = $scs->registrarSuceso(PROC_FCT_DOCUMENTO, $idDocumento, $listaEstadoFctDocumento[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

				if ($idSuceso !== false) {
					if ($estado == 1) // documento Ingresado
					{
						$ntf->notificarIngresoFctDocumento($idSuceso, $idDocumento);
					}

					if ($estado == 2) // documento aprobacion parcial
					{
						/*registar accion del pedido*/
						$tblFctDocumentoAprobacion = new Facturacion_Ds_FctDocumentoAprobacion();

						$fechaRegistro = new DateTime();

						$datosDocumentoAprobacion = array(
							'dca_doc_id' => $idDocumento,
							'dca_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
							'dca_nivel' => 1,
							'dca_fecha_registro' => $fechaRegistro->format('Y-m-d'),
							'dca_hora_registro' => $fechaRegistro->format('H:i:s')
						);

						$tblFctDocumentoAprobacion->insert($datosDocumentoAprobacion);

						//notificar al supervisor
						$ntf->notificarAprobacionParcialFctDocumento($idSuceso, $idDocumento);

						//notifica al creador del documento
						$ntf->notificarAprobacionParcialFctDocumentoCreador($idSuceso, $idDocumento);
					}

					if ($estado == 3) //documento aprobado
					{
						//Asingar el correlativo y la fecha de emisión del documento

						$correlativo = $this->getCorrelativo($rsFctDocumento['doc_emp_id'], $rsFctDocumento['doc_dos_id']);

						if ($correlativo !== false) {

							if ($fechaEmisionFormat != '') {
								$fechaEmision = DateTime::createFromFormat('d/m/Y', $fechaEmisionFormat);
							} else {
								$fechaEmision = new DateTime();
							}


							$datosDocumento = [
								'doc_correlativo' => (int)$correlativo + 1,
								'doc_codigo' => str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT),
								'doc_serie_codigo' => $rsFctDocumento['doc_dos_serie'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT),
								'doc_fecha_emision' => $fechaEmision->format('Y-m-d'),
								'doc_hora_emision' => $fechaEmision->format('H:i:s')
							];

							$this->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);

							/*registar accion del pedido*/
							$tblFctDocumentoAprobacion = new Facturacion_Ds_FctDocumentoAprobacion();

							$fechaRegistro = new DateTime();

							$datosDocumentoAprobacion = array(
								'dca_doc_id' => $idDocumento,
								'dca_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
								'dca_nivel' => 2,
								'dca_fecha_registro' => $fechaRegistro->format('Y-m-d'),
								'dca_hora_registro' => $fechaRegistro->format('H:i:s')
							);

							$tblFctDocumentoAprobacion->insert($datosDocumentoAprobacion);

							//notificar al supervisor
							$ntf->notificarAprobacionFctDocumento($idSuceso, $idDocumento);

							//notifica al creador del documento
							$ntf->notificarAprobacionFctDocumentoCreador($idSuceso, $idDocumento);
						}
					}
				}

				$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

				$tblFctDocumentoDetalle->update(['dod_estado' => $estado], ['conditions' => 'dod_doc_id = ?', 'bind' => [$idDocumento]]);

				$rsFctDocumentoDetalle = $tblFctDocumentoDetalle->getAll(['dod_doc_id' => $idDocumento]);

				if ($rsFctDocumentoDetalle !== false) {
					foreach ($rsFctDocumentoDetalle as $item) {
						/*registrar suceso*/ //ojo con los datos de empresa y almacen
						$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ITEM, $item['dod_id'], $listaEstadoFctDocumentoItem[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
					}
				}
			}
		}
	}

	public function darBajaDocumento($idDocumento = '', $motivo = '')
	{
		if ($idDocumento != '' && $motivo != '') {
			//registro sucesos
			global $scs;

			$rsFctDocumento = $this->getRow(['doc_id' => $idDocumento]);

			if ($rsFctDocumento !== false) {
				$fechaHoy = new DateTime();

				$datos = [
					'doc_debaja' => 1,
					'doc_debaja_fecha' => $fechaHoy->format('Y-m-d'),
					'doc_debaja_motivo' => $motivo
				];

				$this->update($datos, ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);

				/*registrar suceso*/
				$idSuceso = $scs->registrarSuceso(PROC_FCT_DOCUMENTO, $idDocumento, HITO_FCT_DOCUMENTO_DE_BAJA, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
			}
		}
	}

	public function eliminarDocumento($idDocumento = '')
	{
		if ($idDocumento != '') {
			//registro sucesos
			global $scs;

			$rsFctDocumento = $this->getRow(['doc_id' => $idDocumento]);

			if ($rsFctDocumento !== false) {
				$this->update(['doc_eliminado' => 1], ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);

				/*registrar suceso*/
				$idSuceso = $scs->registrarSuceso(PROC_FCT_DOCUMENTO, $idDocumento, HITO_FCT_DOCUMENTO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

				$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

				$tblFctDocumentoDetalle->update(['dod_eliminado' => 1], ['conditions' => 'dod_doc_id = ?', 'bind' => [$idDocumento]]);

				$rsFctDocumentoDetalle = $tblFctDocumentoDetalle->getAll(['dod_doc_id' => $idDocumento]);

				if ($rsFctDocumentoDetalle !== false) {
					foreach ($rsFctDocumentoDetalle as $item) {
						/*registrar suceso*/ //ojo con los datos de empresa y almacen
						$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ITEM, $item['dod_id'], HITO_FCT_DOCUMENTO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
					}
				}
			}
		}
	}

	public function getFechaUltimaEmision($idEmpresa = '', $idTipoDocumento = '', $idSerieDocumento = '')
	{
		if ($idEmpresa != '' && $idTipoDocumento != '' && $idSerieDocumento != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['fc' => TBL_FCT_DOCUMENTO])
				->where('fc.doc_emp_id = :emp_id', ['emp_id' => $idEmpresa], true)
				->where('fc.doc_correlativo > :correlativo', ['correlativo' => 1], true)
				->where('fc.doc_tdd_id = :tipoDocumento', ['tipoDocumento' => $idTipoDocumento], true)
				->where('fc.doc_dos_id = :serieDocumento', ['serieDocumento' => $idSerieDocumento], true)
				->order('doc_correlativo DESC')
				->limit(1);

			$sql->prepare();

			$rsFctDocumento = $sql->fetchRow();

			if ($rsFctDocumento !== false) {
				return $rsFctDocumento['doc_fecha_emision'];
			}
		}

		$fechaHoy = new DateTime();

		$fechaHoy->sub(new DateInterval('P6D'));

		return $fechaHoy->format('Y-m-d');
	}

	/****
		FUNCIONES DE ACCESO
	 ****/

	public function verificarVerDocumento($idFctDocumento = '')
	{
		if ($idFctDocumento != '') {
			$rsFctDocumento = $this->getRow(['doc_id' => $idFctDocumento]);

			if ($rsFctDocumento !== false) {
				if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1 || $_SESSION[FE_USER_SESSION]['usu_id'] == 11) {
					return true;
				}

				if ($rsFctDocumento['doc_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
					return true;
				}

				$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

				$tblUsuario = new Usuarios_Ds_Usuario();
				$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
				if ($rsUsuario['usu_nuevo_permiso'] == 0) {
					$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_FACTURACION);
				} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
					$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 17);
				}

				if ($tipoUsuario == 1) { //cuando es operador
					$listaIdsCompartidos = $tblUsuarioModulo->getUsuarioModuloCompartido($_SESSION[FE_USER_SESSION]['usu_id'], MOD_FACTURACION);

					if ($rsFctDocumento['doc_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
						return true;
					} elseif (in_array($rsFctDocumento['doc_usu_id_creador'], $listaIdsCompartidos)) {
						return true;
					}
				} elseif ($tipoUsuario == 2) { //cuando es supervisor
					if ($rsFctDocumento['doc_estado'] > 0) {
						$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
						$tblUsuario = new Usuarios_Ds_Usuario();

						$idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsFctDocumento['doc_usu_id_creador']);

						if ($idPersona !== false) {
							return $tblPersonaPersonaModulo->verificarPersonaDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], $idPersona, MOD_FACTURACION);
							//return true;
						}
					}
				} elseif ($tipoUsuario == 3) { //cuando es administrador
					return true;
				}
			}
		}

		return false;
	}
}
