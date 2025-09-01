<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_solicitud_detalle

	class Pedidos_Ds_PedidoSolicitudDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_PEDIDO_SOLICITUD_DETALLE;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getPedidoSolicitudDetalles($idPedidoSolicitud)
		{
			if($idPedidoSolicitud != '')
			{
				$sql = new Fw_Ds_Select();
				$sql->select()
						->from(array('ad' => TBL_PEDIDO_SOLICITUD_DETALLE))
						->joinLeft(array('pd' => TBL_PEDIDO_DETALLE), 'ad.psd_pdd_id = pd.pdd_id')
						->where('ad.psd_pes_id = ?', $idPedidoSolicitud);

				$sql->prepare();

				$rsPedidoSolicitudDetalle = $sql->fetchAll();

				if($rsPedidoSolicitudDetalle !== FALSE)
				{
					foreach($rsPedidoSolicitudDetalle as $key => $itemDetalle)
					{
						if($itemDetalle['pdd_ecc_id'] != '')
						{
							$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

							$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemDetalle['pdd_ecc_id']);

							if($rsCentroCosto === FALSE)
							{
								$rsCentroCosto = array('id' => '---', 'codigo' => '---', 'descripcion' => '---');
							}
						}
						else
						{
							$rsCentroCosto = array('id' => '---', 'codigo' => '---', 'descripcion' => '---');
						}

						$rsPedidoSolicitudDetalle[$key]['centro_costos'] = $rsCentroCosto;

						if($itemDetalle['pdd_descontar'] == 0)
						{
							$rsPedidoSolicitudDetalle[$key]['pdd_descontar_format'] = 'No';
						}
						else
						{
							$rsPedidoSolicitudDetalle[$key]['pdd_descontar_format'] = 'Si';
						}

						if($itemDetalle['pdd_art_id'] == 0)
						{
							if($itemDetalle['pdd_art_id_asignado'] == 0)
							{
								$rsPedidoSolicitudDetalle[$key]['art_nombre_format'] = ucwords(mb_strtolower($itemDetalle['pdd_art_nombre']));
							}
							else
							{
								$rsPedidoSolicitudDetalle[$key]['art_nombre_antiguo_format'] = ucwords(mb_strtolower($itemDetalle['pdd_art_nombre']));

								$sql = new Fw_Ds_Select();

								$sql->select()
										->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre'))
										->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', 'are_id', 'are_alias')
										->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_disponible', 'ars_precio', 'ars_ultimo'))
										->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_codigo', 'unm_nombre'))
										->where('are_emp_id = :are_emp_id', array('are_emp_id' => (int)$itemDetalle['pdd_emp_id_destino']), TRUE)
										->where('art_id = :art_id', array('art_id' => (int)$itemDetalle['pdd_art_id_asignado']), TRUE)
										->where('ars_emp_id = :ars_emp_id', array('ars_emp_id' => (int)$itemDetalle['pdd_emp_id_destino']), TRUE)
										->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$itemDetalle['pdd_emo_id_destino']), TRUE);
								
								$sql->prepare();

								$rsPedidoProducto = $sql->fetchRow();

								if($rsPedidoProducto !== FALSE)
								{
									$rsPedidoSolicitudDetalle[$key]['art_codigo'] = $rsPedidoProducto['art_codigo'];
									$rsPedidoSolicitudDetalle[$key]['art_nombre_format'] = ucwords(mb_strtolower($rsPedidoProducto['are_alias'] != '' ? $rsPedidoProducto['are_alias'] : $rsPedidoProducto['art_nombre']));
									$rsPedidoSolicitudDetalle[$key]['art_unidad_medida'] = $rsPedidoProducto['unm_nombre'];
									$rsPedidoSolicitudDetalle[$key]['art_unidad_codigo'] = $rsPedidoProducto['unm_codigo'];
								}
							}
						}
						else
						{
							$sql = new Fw_Ds_Select();

							$sql->select()
									->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre'))
									->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', 'are_id', 'are_alias')
									->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_disponible', 'ars_precio', 'ars_ultimo'))
									->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_codigo', 'unm_nombre'))
									->where('are_emp_id = :are_emp_id', array('are_emp_id' => (int)$itemDetalle['pdd_emp_id_destino']), TRUE)
									->where('art_id = :art_id', array('art_id' => (int)$itemDetalle['pdd_art_id']), TRUE)
									->where('ars_emp_id = :ars_emp_id', array('ars_emp_id' => (int)$itemDetalle['pdd_emp_id_destino']), TRUE)
									->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$itemDetalle['pdd_emo_id_destino']), TRUE);
							
							$sql->prepare();

							$rsPedidoProducto = $sql->fetchRow();

							if($rsPedidoProducto !== FALSE)
							{
								$rsPedidoSolicitudDetalle[$key]['art_codigo'] = $rsPedidoProducto['art_codigo'];
								$rsPedidoSolicitudDetalle[$key]['art_nombre_format'] = ucwords(mb_strtolower($rsPedidoProducto['are_alias'] != '' ? $rsPedidoProducto['are_alias'] : $rsPedidoProducto['art_nombre']));
								$rsPedidoSolicitudDetalle[$key]['art_unidad_medida'] = $rsPedidoProducto['unm_nombre'];
								$rsPedidoSolicitudDetalle[$key]['art_unidad_codigo'] = $rsPedidoProducto['unm_codigo'];
							}
						}
					}

					return $rsPedidoSolicitudDetalle;
				}
			}

			return FALSE;
		}
	}