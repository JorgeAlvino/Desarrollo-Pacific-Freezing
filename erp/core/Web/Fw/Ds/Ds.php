<?php

	//Clase que interacciona con el DB: Wenbapp via class Select

	class Fw_Ds_Ds
	{

		//protected $tableName;
		protected $alias;
		protected $columnasFiltro = [];
		protected $columnasSelect = [];

		protected $table = '';
		private $listaOperadores = [
			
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
		
		public function rowExists($data = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				if(is_array($data) && count($data) > 0)
				{					
					$sql = new Fw_Ds_Select();

					$sql->select()
							->from($this->table)
							->where(key($data).' = ?', $data[key($data)]);

					$sql->prepare();

					if($sql->fetchRow())
					{
						return true;
					}
					else
					{
						return false;
					}
				}
				else
				{
					throw new Exception("Datos de la consulta no definidas", 1);					
				}
			}

			return false;
		}

		public function getRow($listDatos = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from($this->table);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' = ?', $val);
					}
								
					//echo $sql->query();
					$sql->prepare();

					return $sql->fetchRow();
				}
			}

			return false;
		}
		
		public function getRowNuevo($listDatos = [], $listSelect = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{

				$sql = new Fw_Ds_Select();

				$sql->select()
					->from(['_table' => $this->table], $listSelect);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' ?', $val);
					}
								
					//echo $sql->query();
					$sql->prepare();

					return $sql->fetchRow();
				}
			}

			return false;
		}

		public function getAllNuevo($listDatos = [], $listSelect = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
					->from(['_table' => $this->table], $listSelect);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' ?', $val);
					}
				}				
				else
				{
					$sql->where('?', 1);
				}
				
				$sql->prepare();

				return $sql->fetchAll();
			}
		}



		public function getAll($listDatos = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from($this->table);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' = ?', $val);
					}
				}				
				else
				{
					$sql->where('?', 1);
				}
				
				$sql->prepare();

				return $sql->fetchAll();
			}
		}

		public function getAllInOrder($listDatos = [], $order = '')
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from($this->table);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' = ?', $val);
					}
				}				
				else
				{
					$sql->where('?', 1);
				}
				$sql->order($order);
				$sql->prepare();

				return $sql->fetchAll();
			}
		}

		public function insert($arrayValues = [])
		{
			global $db;

			$idInserted = false;

			if(is_array($arrayValues) && count($arrayValues) > 0)
			{
				$db->insertAsDict($this->table, $arrayValues);

				$idInserted = $db->lastInsertId();
			}
			else
			{
				throw new Exception("No se han definido valores de insersión", 1);				
			}

			return $idInserted;
		}

		  public function update($arrayValues = [], $arrayWhere = [])
    {
        global $db;

        $valorRespuesta = false;

        //if (is_array($arrayValues) && count($arrayValues) > 0 && is_array($arrayWhere) && count($arrayWhere) > 0) {
            $valorRespuesta = $db->updateAsDict($this->table, $arrayValues, $arrayWhere);
        //} else {
          //  throw new Exception("No se han definido los valores para la actualización", 1);
        //}

        return $valorRespuesta;
    }

		public function delete($stringWhere = '')
		{
			global $db;

			$valorRespuesta = false;

			if($stringWhere != '')
			{
				$valorRespuesta = $db->delete($this->table, $stringWhere);
			}
			else
			{
				throw new Exception("No se han definido los valores para eliminar", 1);				
			}

			return $valorRespuesta;
		}
		
		public function params($order = '', $sql = '', $params = '', $listaCampos = []){
			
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
									
									if ($iFilter->field == 'f_ingreso') // excepcion para campo del tipo fecha
									{
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
											
										} else {
											$iValFilter = $iFilter->value;
											
										}
										
									} elseif ($iFilter->field == 'f_salida') {
										
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
											
										} else {
											$iValFilter = $iFilter->value;
											
										}
										
									} else {
										$iValFilter = $iFilter->value;
										
									}
									
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
								
							} else {
								
								if ($filter->field == 'f_ingreso') // excepcion para campo del tipo fecha
								{
									if ($filter->value != '') {
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
										
									} else {
										$valFilter = $filter->value;
										
									}
									
								} elseif ($iFilter->field == 'f_salida') {
									
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
										
									} else {
										$iValFilter = $iFilter->value;
										
									}
									
								} else {
									$valFilter = $filter->value;
									
								}
								
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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
									
									if ($iFilter->field == 'f_ingreso') // excepcion para campo del tipo fecha
									{
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
											
										} else {
											
											$iValFilter = $iFilter->value;
											
										}
										
									} elseif ($iFilter->field == 'f_salida') {
										
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
											
										} else {
											$iValFilter = $iFilter->value;
											
										}
										
									} else {
										$iValFilter = $iFilter->value;
										
									}
									
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
								
							} else {
								
								if ($filter->field == 'f_ingreso') // excepcion para campo del tipo fecha
								{
									if ($filter->value != '') {
										
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
										
									} else {
										
										$valFilter = $filter->value;
										
									}
									
								} elseif ($iFilter->field == 'f_salida') {
									
									if ($iFilter->value != '') {
										
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
										
									} else {
										
										$iValFilter = $iFilter->value;
										
									}
									
								} else {
									
									$valFilter = $filter->value;
									
								}
								
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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


		/**
		 * Método para aplicar filtros y ordenes a la consulta
		 * @param string $order
		 * @param object $sql
		 * @param array $params
		 * @param array $listaCampos
		 * @return array
		 */


		public function paramsNuevo($order = '', $sql = '', $params = '', $listaCampos = []){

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
									
									$iValFilter = $iFilter->value;
										
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
								
							} else {
								
								$valFilter = $filter->value;
									
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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
									
									$iValFilter = $iFilter->value;
										
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
								
							} else {
								
								$valFilter = $filter->value;
									
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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

			if ($params != '' && is_array($params)) {
				
				if (is_object($params[0])) {
					
					$sql->limit($params[0]->skip, ($params[0]->pageSize) ? $params[0]->pageSize + 1 : $params[0]->pageSize ); // Se suma +1 para descartar el registro 51 si es que existe
					
				}
				
			}

			$sql->prepare();

			$result = $sql->fetchAll();

			$indice = count($result); // 51 (array_key_last($result) === NULL) ? NULL : array_key_last($result) + 1;

			if ($indice > $params[0]->pageSize && $params[0]->pageSize) { // Si hay más de 50 registros, descarta el registro 51
				$resultNuevo = array_slice($result, 0, 50); // Descarta el registro 51
			} else {
				$resultNuevo = $result;
			}

			$total = $params[0]->skip + $indice; // No suma +1 (última página)

			return ['rs' => $resultNuevo, 'total' => $total];
			
		}


		/**
		 * Estandariza la recepción de Joins desde el frontend (Ajax / Kendo)
		 * Convierte el JSON (incluyendo joins anidados) a un array asociativo limpio.
		 * * @param string|array $joinsData Datos recibidos del request
		 * @return array
		 */
		protected function parsearJoins($joinsData) {
			// 1. Si no viene nada o está vacío, retornamos array vacío para evitar errores
			if (empty($joinsData)) {
				return [];
			}

			// 2. Si por alguna razón el framework ya lo convirtió a array antes, lo usamos tal cual
			if (is_array($joinsData)) {
				return $joinsData;
			}

			// 3. Si es un string (JSON de Kendo), lo decodificamos.
			// IMPORTANTE: El "true" al final convierte los objetos anidados en arrays asociativos.
			// Así podemos hacer: $joins['archivo']['archivo_producto_count']
			$decodificado = json_decode($joinsData, true);

			// 4. Si el JSON venía mal formado y json_decode devuelve null, devolvemos array vacío
			return is_array($decodificado) ? $decodificado : [];
		}

		/**
		 * Función universal para inyectar esta tabla como un JOIN a una consulta principal.
		 * * 💡 GUÍA RÁPIDA DE PARÁMETROS (Origen vs Destino):
		 * -------------------------------------------------------------------------
		 * - ORIGEN  (De dónde vengo): El alias y la columna de la clase en la que 
		 * estás escribiendo el código en este momento.
		 * - DESTINO (Hacia dónde voy): El NUEVO alias que le darás a la tabla que 
		 * estás instanciando y su columna.
		 * * Ejemplo: Si estás en 'Archivo' y quieres unirte a 'Producto':
		 * $dsProd->inyectarJoin($sql, '_arch' [Origen], 'arch_id', '_prod' [Destino], ...)
		 * -------------------------------------------------------------------------
		 * * @param Fw_Ds_Select $sql            El objeto de la consulta SQL compartida.
		 * @param string       $aliasOrigen    Alias SQL de la tabla que está invocando el Join.
		 * @param string       $columnaOrigen  Columna (llave) en la tabla que invoca.
		 * @param string       $aliasDestino   Nuevo alias SQL único para la tabla que se va a unir.
		 * @param array        &$listaCampos   Referencia al mapa global de campos para el frontend.
		 * @param array        $opciones       {
		 * @type array  'configJoin'          Peticiones anidadas del frontend (para los nietos).
		 * @type string 'sufijoFront'         Texto a concatenar en las llaves del mapa (ej: '_prin').
		 * @type string 'tipoJoin'            'left' (default), 'inner' o 'right'.
		 * @type string 'columnaDestino'      Si la llave foránea se llama distinto a la de origen.
		 * @type array  'selectPersonalizado' Para inyectar cálculos como COUNT() en lugar de columnas normales.
		 * }
		 * @return Fw_Ds_Select El objeto SQL con el Join ya inyectado.
		 */
		
		 public function inyectarJoin($sql, $aliasOrigen, $columnaOrigen, $aliasDestino, &$listaCampos, $opciones = []) {
    
			// 1. Extraemos las opciones
			$configJoin          = $opciones['configJoin'] ?? [];
			$sufijoFront         = $opciones['sufijoFront'] ?? '';
			$columnaDestino      = $opciones['columnaDestino'] ?? $columnaOrigen;
			$selectPers          = $opciones['selectPersonalizado'] ?? null;
			$tipoJoin            = strtolower($opciones['tipoJoin'] ?? 'left'); 
		
			// 2. Definir cómo se conectan
			$condicionOn = "{$aliasDestino}.{$columnaDestino} = {$aliasOrigen}.{$columnaOrigen}";
		
			// ---------------------------------------------------------
			// 3. ¿QUÉ COLUMNAS TRAIGO?
			// ---------------------------------------------------------
			$columnasBase = $selectPers ?? $this->columnasSelect;
			$columnasAInyectar = [];

			foreach ($columnasBase as $aliasFront => $columnaBD) {
				
				if (is_string($aliasFront)) {
					// 1. YA TIENE NOMBRE ESTABLECIDO
					// (Ej: 'total' => '_vppo.ven_pro_precio_total' o 'desc' => 'ven_com_descripcion')
					// Lo integramos directamente como array asociativo para que el framework lo procese.
					// Solo le agregamos el sufijo a la llave para que llegue bien al frontend.
					$columnasAInyectar[$aliasFront . $sufijoFront] = $columnaBD;
					
				} else {
					// 2. ES UNA COLUMNA CRUDA SIN ALIAS
					// (Ej: 'ven_prt_id')
					// Solo aquí forzamos el "AS" en texto plano para evitar el error de columnas duplicadas
					// cuando hacemos join a la misma tabla varias veces.
					if ($sufijoFront !== '') {
						$columnasAInyectar[] = "{$columnaBD} AS {$columnaBD}{$sufijoFront}";
					} else {
						$columnasAInyectar[] = $columnaBD;
					}
				}
			}

			// ---------------------------------------------------------
			// 4. HACEMOS EL JOIN DINÁMICO
			// ---------------------------------------------------------
			$tablaJoin = [$aliasDestino => $this->table]; // <-- (Corregido: era tableName)
			
			switch ($tipoJoin) {
				case 'inner':
					$sql->joinInner($tablaJoin, $condicionOn, $columnasAInyectar);
					break;
				case 'right':
					$sql->joinRight($tablaJoin, $condicionOn, $columnasAInyectar);
					break;
				case 'left':
				default:
					$sql->joinLeft($tablaJoin, $condicionOn, $columnasAInyectar);
					break;
			}
		
			// 5. Inyectamos al mapa del frontend (Filtros de Kendo)
			$mapaPropio = $this->generarMapaCampos($aliasDestino, $this->columnasFiltro); 
			
			if ($selectPers) {
				foreach ($selectPers as $aliasSQL => $expresion) {
					if (is_string($aliasSQL)) {
						$mapaPropio[$aliasSQL] = $aliasSQL;
					}
				}
			}
		
			if ($sufijoFront !== '') {
				$mapaConSufijo = [];
				foreach ($mapaPropio as $keyFrontend => $valorSQL) {
					$mapaConSufijo[$keyFrontend . $sufijoFront] = $valorSQL;
				}
				$listaCampos = array_merge($listaCampos, $mapaConSufijo);
			} else {
				$listaCampos = array_merge($listaCampos, $mapaPropio);
			}
		
			// 6. EFECTO DOMINÓ: Procesar relaciones anidadas
			if (is_array($configJoin)) {
				// Validamos si la clase hija tiene el método (por si acaso no extendió correctamente la función vacía)
				$this->procesarRelaciones($sql, $aliasDestino, $listaCampos, $configJoin);
				
			}
		
			return $sql;
		}

		protected function procesarRelaciones($sql, $miAlias, &$listaCampos, $joinsSolicitados) {
			// Por defecto, silencio absoluto.
			return;
		}

		/**
		 * Genera el mapa de campos soportando alias personalizados.
		 */
		protected function generarMapaCampos($alias, $columnas) {
			$mapa = [];

			if (empty($columnas) || !is_array($columnas)) {
				return $mapa;
			}

			foreach ($columnas as $key => $columna) {
				if (is_string($key)) {
					// Si definiste un nombre propio (ej: 'descripcion' => 'ven_com_descripcion')
					// $key es 'descripcion' y $columna es 'ven_com_descripcion'
					$mapa[$key] = $alias . '.' . $columna;
				} else {
					// Comportamiento normal por defecto (ej: solo pusiste 'ven_com_id')
					$mapa[$columna] = $alias . '.' . $columna;
				}
			}

			return $mapa;
		}

		public function paramsNuevoRefactorizado($order = '', $sql, $params = '', $listaCampos = [])
        {
            // Validamos si realmente vino un parámetro válido de Kendo
            $kendo = (is_array($params) && isset($params[0])) ? $params[0] : null;

            if ($kendo) {
                
                // ----------------------------------------------------
                // 1. APLICACIÓN DE FILTROS
                // ----------------------------------------------------
                if (isset($kendo->filter) && is_object($kendo->filter)) {
                    $where = [];
                    $valWhere = [];
                    
                    foreach ($kendo->filter->filters as $key => $filter) {
                        // Si el filtro está anidado (ej. Kendo agrupa filtros)
                        if (isset($filter->filters)) {
                            $iWhere = [];
                            $iValWhere = [];
                            
                            foreach ($filter->filters as $iKey => $iFilter) {
                                // VALIDACIÓN DE SEGURIDAD: Evita errores si el campo no existe en el mapa
                                if (!isset($listaCampos[$iFilter->field])) continue;

                                // ✨ MAGIA AQUÍ (Filtros anidados): Pasamos el valor por el formateador de fechas
                                $iValFilter = $this->formatearFiltroKendo($iFilter->value);
                                
                                $iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            
                            if (!empty($iWhere)) {
                                $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                                $sql->where($iExpWhere, $iValWhere, TRUE);
                            }
                            
                        } else {
                            // Filtro de un solo nivel
                            if (!isset($listaCampos[$filter->field])) continue; // Seguridad

                            // ✨ MAGIA AQUÍ (Filtros simples): Pasamos el valor por el formateador de fechas
                            $valFilter = $this->formatearFiltroKendo($filter->value);
                            
                            $where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }
                    
                    if (!empty($where)) {
                        $expWhere = implode(' ' . $kendo->filter->logic . ' ', $where);
                        $sql->where($expWhere, $valWhere, TRUE);
                    }
                }
                
                // ----------------------------------------------------
                // 2. APLICACIÓN DE ORDEN (SORTS)
                // ----------------------------------------------------
                if (isset($kendo->sort) && is_array($kendo->sort) && count($kendo->sort) > 0) {
                    $orders = [];
                    foreach ($kendo->sort as $sort) {
                        if (isset($listaCampos[$sort->field])) { // Seguridad
                            $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                        }
                    }
                    
                    $sql->order(count($orders) > 0 ? implode(', ', $orders) : $order);
                } else {
                    $sql->order($order);
                }

                // ----------------------------------------------------
                // 3. APLICACIÓN DE PAGINACIÓN (LIMIT)
                // ----------------------------------------------------
                $pageSize = $kendo->pageSize ?? 0;
                $skip = $kendo->skip ?? 0;

                if ($pageSize > 0) {
                    // Pedimos +1 para el truco de saber si hay más páginas sin hacer un COUNT extra
                    $sql->limit($skip, $pageSize + 1);
                }

            } else {
                // Si no hay params de Kendo, aplicamos el orden por defecto
                $sql->order($order);
            }

            // Ejecutamos la consulta
            $sql->prepare();
            $result = $sql->fetchAll();

            // ----------------------------------------------------
            // 4. LÓGICA DE RETORNO Y TOTALES (El truco inteligente)
            // ----------------------------------------------------
            $resultNuevo = $result;
            $cantidadObtenida = count($result);
            $pageSize = $kendo->pageSize ?? 0;
            $skip = $kendo->skip ?? 0;

            // Arreglamos el límite dinámicamente usando el $pageSize
            if ($pageSize > 0 && $cantidadObtenida > $pageSize) {
                $resultNuevo = array_slice($result, 0, $pageSize); // Cortamos al tamaño exacto solicitado
            }

            $total = $skip + $cantidadObtenida; 

            return ['rs' => $resultNuevo, 'total' => $total];
        }

        /**
         * ✨ NUEVA FUNCIÓN HELPER:
         * Detecta y convierte las fechas de Kendo UI (UTC ISO 8601) 
         * al formato nativo de MySQL en la zona horaria local.
         */
        protected function formatearFiltroKendo($valor) {
            if (is_string($valor) && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/', $valor)) {
                try {
                    $fecha = new DateTime($valor);
                    
                    // Convertimos a la zona horaria local (Garantiza que la hora coincida con el servidor de la empresa)
                    $fecha->setTimezone(new DateTimeZone('America/Lima')); 
                    
                    $hora = $fecha->format('H:i:s');
                    
                    // Si es exactamente la medianoche, es un DatePicker normal (columna DATE)
                    if ($hora === '00:00:00') {
                        return $fecha->format('Y-m-d'); 
                    } else {
                        // Si trae horas, es un DateTimePicker (columna DATETIME)
                        return $fecha->format('Y-m-d H:i:s'); 
                    }
                } catch (Exception $e) {
                    return $valor;
                }
            }
            return $valor;
        }


	}

	