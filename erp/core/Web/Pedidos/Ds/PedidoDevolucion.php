<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_devolucion

	class Pedidos_Ds_PedidoDevolucion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_devolucion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		 public function getPedidoDevoluciones($params = '',$post = '')
    	{
    		
         $listaCampos =    [
            'id_pe'     	=> 'pd.ped_id',
            'periodo'		=> 'pd.ped_periodo',
            'correlativo'	=> 'pd.ped_correlativo',
            'f_created_'    => 'pde.pdde_fecha_created_',
            'f_updated_'    => 'pde.pdde_fecha_updated_',
            'f_completo'    => 'ta.tar_fecha_completado',
            'idTarea'   	=> 'ta.tar_id',
            'idTareaItem'   => 'ta.tar_item_id',
            'idTareaSubItem'=> 'ta.tar_sub_item_id'
        ]; 

         $listaOperadores =    [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        
        
        
        $sql = new Fw_Ds_Select();

         $sql->select()
            ->from(array('pde' => $this->tableName))
            ->joinLeft(array('pd' => TBL_PEDIDO), 'pd.ped_id = pde.pdde_ped_id');
            
            
        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('pd.ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('pd.ped_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);


        $order = 'pde.pdde_fecha_updated_ DESC';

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
        						if ($iFilter->field == 'f_created_') // Excepción para campo del tipo fecha
        						{
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$iValFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} elseif ($iFilter->field == 'f_updated_') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						}elseif ($iFilter->field == 'f_completo') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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
        					if ($filter->field == 'f_created_') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_updated_') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_completo') {
        							if ($filter->value != '') {
        								$fechaFiltro = new DateTime($filter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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
        						if ($iFilter->field == 'f_created_') // Excepción para campo del tipo fecha
        						{
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$iValFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} elseif ($iFilter->field == 'f_updated_') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						}elseif ($iFilter->field == 'f_completo') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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
        					if ($filter->field == 'f_created_') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_updated_') {
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					}elseif ($filter->field == 'f_completo') {
        							if ($filter->value != '') {
        								$fechaFiltro = new DateTime($filter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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


	}