<?php
	
	//Entidad de DB:Webapp Table:ws_persona_ws_empresa_organizacion

	class Personas_Ds_PersonaEmpresaOrganizacion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_ws_empresa_organizacion';
		private $depPrimary = 'ws_persona';
		private $depSecondary = 'ws_empresa_organizacion';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		protected function _prepare($type = '', $listDatos = [])
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('po' => $this->tableName), array('peo_id','peo_estado'))
					->joinInner(array('pe' => $this->depPrimary), 'po.peo_prs_id = pe.prs_id',array('prs_id'))
					->joinInner(array('eo' => $this->depSecondary), 'po.peo_emo_id = eo.emo_id', array('emo_id', 'emo_organizacion', 'emo_loc_id'));
					
			if(is_array($listDatos))
			{
				foreach($listDatos as $key => $val)
				{
					$sql->where($key . ' = ?', $val);
				}
			}
			//echo $sql->query();
			$sql->prepare();
			
			switch ($type)
			{
				case 'val':
					if($sql->fetchRow())
					{
						return true;
					}
					else
					{
						return false;
					}
				break;
				
				case 'row':
					return $sql->fetchRow();
				break;
				
				case 'all':
					return $sql->fetchAll();
				break;

				default:
					return false;
				break;
			}
		}

		public function insertar($post = [])
		{
			if(count($post) > 0)
			{
				$datos = array('peo_prs_id' => $post['NP_iptIdPersona'],
											 'peo_emp_id' => $post['NP_iptEmpresa'],
											 'peo_emo_id' => $post['NP_iptEmpresaOrganizacion'],
											 'peo_estado' => 1,
											 'peo_principal' => 1);
			
				return $this->insert($datos);
			}

			return FALSE;
		}

		public function actualizar($post = [])
		{
			if(count($post) > 0)
			{
				$datos = array('peo_emp_id' => $post['NP_iptEmpresa'],
											 'peo_emo_id' => $post['NP_iptEmpresaOrganizacion'],
											 );
			
				return $this->update($datos, array('conditions' => 'peo_id = ?', 'bind' => $post['NP_iptIdPersonaEmpresaOrganizacion']));
			}

			return FALSE;
		}

		public function insertarSecundario($datos =[])
		{
			if(is_array($datos) && count($datos) > 0)
			{
				$datosInsertar = array('peo_prs_id' => $datos['idPersona'],
											         'peo_emp_id' => $datos['idEmpresa'],
											         'peo_emo_id' => $datos['idOrganizacion'],
											         'peo_estado' => 1,
											 				 'peo_principal' => 0,
											 				 'peo_tipo' => 1,
											         'peo_almacenero' => $datos['esAlmacenero']);
			
				return $this->insert($datosInsertar);
			}

			return FALSE;
		}

		public function getPersonaEmpresaOrganizacion()
		{	
			$tblRegistry = new Fw_Ds_Registry();

			$tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

			$rsRegistry = $tblRegistry->getRow(array('reg_clave' => 'EMPRESA_ORGANIZACION_DEFAULT'));

			$listDatos = array('peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_estado' => 1);

			if($rsRegistry !== FALSE)
			{
				$rsUsuarioRegistry = $tblUsuarioRegistry->getRow(array('ure_reg_id' => $rsRegistry['reg_id'], 'ure_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));
				
				if($rsUsuarioRegistry !== FALSE)
				{
					$listDatos['peo_emp_id'] = $rsUsuarioRegistry['ure_valor'];
				}
			}
			

			return $this->_prepare('row', $listDatos);
		}

		/*public function getConfigPersonaEmpresaOrganizacion()
		{	
			$tblRegistry = new Fw_Ds_Registry();

			$tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

			$rsRegistry = $tblRegistry->getRow(array('reg_clave' => 'EMPRESA_ORGANIZACION_DEFAULT'));

			$listDatos = array('peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_estado' => 1);
			
			$existeOrganizacion = TRUE;
			
			if($rsRegistry !== FALSE)
			{
				$rsUsuarioRegistry = $tblUsuarioRegistry->getRow(array('ure_reg_id' => $rsRegistry['reg_id'], 'ure_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));
				
				if($rsUsuarioRegistry !== FALSE)
				{
					$listDatos['peo_emo_id'] = $rsUsuarioRegistry['ure_valor'];
					
					$rsPersonaEmpresaOrganizacion = $this->_prepare('row', $listDatos);
			
					if($rsPersonaEmpresaOrganizacion !== FALSE)
					{
						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion'] = $rsPersonaEmpresaOrganizacion;
					}
					else
					{
						$existeOrganizacion = FALSE;
					}
				}
				else
				{
					$existeOrganizacion = FALSE;
				}
			}
			else
			{
				$existeOrganizacion = FALSE;
			}
			
			if(!$existeOrganizacion) //cuando no esta definido una organizacion al usuario se usara el prederterminado
			{
				//$listDatos = array('peo_principal' => 1, 'peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id']);
				$listDatos = array('peo_principal' => 1, 'peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id']);
				//var_dump($listDatos);
				$rsPersonaEmpresaOrganizacion = $this->_prepare('row', $listDatos);
				//var_dump($rsPersonaEmpresaOrganizacion);
				if($rsPersonaEmpresaOrganizacion !== FALSE)
				{
					$rsPersonaEmpresaOrganizacion['predeterminado'] = 1;
					$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion'] = $rsPersonaEmpresaOrganizacion;
				}
			}
		}
		
		public function getConfigPersonaEmpresaOrganizacionAlmacen()
		{
			$tblRegistry = new Fw_Ds_Registry();

			$tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

			$rsRegistry = $tblRegistry->getRow(array('reg_clave' => 'EMPRESA_ORGANIZACION_ALMACEN_DEFAULT'));
			
			$existeAlmacen = TRUE;

			if($rsRegistry !== FALSE)
			{
				$listDatos = array('peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_estado' => 1);
				
				$rsUsuarioRegistry = $tblUsuarioRegistry->getRow(array('ure_reg_id' => $rsRegistry['reg_id'], 'ure_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));
				
				if($rsUsuarioRegistry !== FALSE)
				{
					$listDatos['peo_emo_id'] = $rsUsuarioRegistry['ure_valor'];
					
					$rsPersonaEmpresaOrganizacion = $this->_prepare('row', $listDatos);
				
					if($rsPersonaEmpresaOrganizacion !== FALSE)
					{
						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_almacen'] = $rsPersonaEmpresaOrganizacion;
					}
					else
					{
						$existeAlmacen = FALSE;
					}
				}
				else
				{
					$existeAlmacen = FALSE;
				}
			}
			else
			{
				$existeAlmacen = FALSE;
			}
			
			if(!$existeAlmacen) //cuando no esta definido una organizacion (almacen) al usuario se usara el prederterminado
			{
				$tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

				$rsPersonaEmpresaOrganizacion = $this->getRow(array('peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_principal' => 1));

				if($rsPersonaEmpresaOrganizacion !== FALSE)
				{
					$rsEmpresaOrganizacionArea = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPersonaEmpresaOrganizacion['peo_emo_id']));
				}
				
				if(isset($rsEmpresaOrganizacionArea) && (int)$rsEmpresaOrganizacionArea['emo_almacen'] == 1)
				{
					$rsEmpresaOrganizacionArea['predeterminado'] = 1;
					$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_almacen'] = $rsEmpresaOrganizacionArea;
				}
				else
				{
					$listDatos = array('emo_predeterminado' => 1, 'emo_almacen' => 1, 'emo_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id']);
			
					$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow($listDatos);
					
					if($rsEmpresaOrganizacion !== FALSE)
					{
						$rsEmpresaOrganizacion['predeterminado'] = 1;
						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_almacen'] = $rsEmpresaOrganizacion;
					}
				}
			}
		}*/

		/*
		* funcion que obtiene la organización donde esta asignado en planilla
		*/
		public function getConfigPersonaEmpresaOrganizacion()
		{
			$listDatos = array('peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_estado' => 1, 'peo_principal' => 1);

			$rsPersonaEmpresaOrganizacion = $this->_prepare('row', $listDatos);

			if($rsPersonaEmpresaOrganizacion !== FALSE)
			{
				$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion'] = $rsPersonaEmpresaOrganizacion;
			}
		}

		/*
		* funcion que obtiene la organización donde sera su entorno de trabajo, caso no este asignado sera el mismo  que el principal
		* es necesario que la funcion getConfigPErsonaEmpersaOrganizacion se llame primero
		*/
		public function getConfigPersonaEmpresaOrganizacionEntornoTrabajo()
		{
			$listDatos = array('peo_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'peo_estado' => 1, 'peo_tipo' => 1,'peo_entorno_trabajo' => 1);

			$rsPersonaEmpresaOrganizacion = $this->_prepare('row', $listDatos);

			if($rsPersonaEmpresaOrganizacion !== FALSE)
			{
				$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo'] = $rsPersonaEmpresaOrganizacion;
			}
			else
			{
				if(isset($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']))
				{
					$tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

					$listDatos = array('emo_predeterminado' => 1, 'emo_almacen' => 1, 'emo_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']);

					$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow($listDatos);
					
					if($rsEmpresaOrganizacion !== FALSE)
					{
						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo'] = $rsEmpresaOrganizacion;
					}
				}				
			}
		}

		/*
		*	function de asignación de la organización para el entorno de trabajo
		*/
		public function setConfigPersonaEmpresaOrganizacionEntornoTrabajo($idEmpresa = '', $idOrganizacion = '')
		{
			if($idEmpresa != '' && $idOrganizacion != '')
			{
				$listaDatosUpdate = array('peo_entorno_trabajo' => 0);

				$this->update($listaDatosUpdate, array('conditions' => 'peo_prs_id = ?', 'bind' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']));

				$listaDatosUpdate = array('peo_entorno_trabajo' => 1);

				$this->update($listaDatosUpdate, array('conditions' => 'peo_prs_id = ? AND peo_emp_id = ? AND peo_emo_id = ?', 'bind' => array($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], $idEmpresa, $idOrganizacion)));
			}
		}
		
		public function getDatosPersonaEmpresaOrganizacionPrincipal($idPersona = '')
		{
			if($idPersona != '')
			{
				return $this->getRow(array('peo_prs_id' => $idPersona, 'peo_estado' => 1, 'peo_principal' => 1));
			}

			return false;
		}

		public function getEmpresaOrganizacionesPersona($idEmpresa = '', $idPersona = '')
		{
			if($idEmpresa != '')
			{
				$nIdEmpresa = $idEmpresa;				
			}
			else
			{
				$nIdEmpresa = $_SESSION[FE_USER_SESSION]['__empresa']['emp_id'];
			}

			if($idPersona != '')
			{
				$nIdPersona = $idPersona;
			}
			else
			{
				$nIdPersona = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
			}

			$listDatos = array('peo_emp_id' => $nIdEmpresa, 'peo_prs_id' => $nIdPersona, 'peo_estado' => 1);

			$rsEmpresOrganizacion = $this->_prepare('all', $listDatos);

			return $rsEmpresOrganizacion;
		}
		
		public function getEmpresaOrganizacionesAlmacenPersona($idEmpresa = '', $idPersona = '') //deprecated
		{
			if($idEmpresa != '')
			{
				$nIdEmpresa = $idEmpresa;				
			}
			else
			{
				$nIdEmpresa = $_SESSION[FE_USER_SESSION]['__empresa']['emp_id'];
			}

			if($idPersona != '')
			{
				$nIdPersona = $idPersona;
			}
			else
			{
				$nIdPersona = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
			}

			$listDatos = array('peo_emp_id' => $nIdEmpresa, 'peo_prs_id' => $nIdPersona, 'peo_estado' => 1, 'peo_tipo' => 1);

			$rsEmpresOrganizacion = $this->_prepare('all', $listDatos);



			return $rsEmpresOrganizacion;
		}

		// Lista de ids de las organizaciones de la persona(usuario)
		public function getListaEmpresaOrganizaciones($idPersona = '')
		{
			if($idPersona != '')
			{
				return $this->getAll(array('peo_prs_id' => $idPersona, 'peo_estado' => 1));
			}

			return FALSE;
		}

		/**
		*	@param $idEmpresa
		* @param $idPersona
		* @param $tipo; 1:por defecto solo almacenes; 0: solo áeras; 3:ambos 
		**/
		public function getEmpresaOrganizacionesEntornoTrabajoPersona($idEmpresa = '', $idPersona = '', $tipo = 1)
		{
			if($idEmpresa != '')
			{
				$nIdEmpresa = $idEmpresa;				
			}
			else
			{
				$nIdEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
			}

			if($idPersona != '')
			{
				$nIdPersona = $idPersona;
			}
			else
			{
				$nIdPersona = $_SESSION[FE_USER_SESSION]['usu_prs_id'];
			}

			$listDatos = array('peo_emp_id' => $nIdEmpresa, 'peo_prs_id' => $nIdPersona, 'peo_estado' => 1);

			if($tipo == 1 || $tipo == 0)
			{
				$listDatos['peo_tipo'] = $tipo;
			}
			//var_dump($listDatos);
			$rsEmpresOrganizacion = $this->_prepare('all', $listDatos);



			return $rsEmpresOrganizacion;
		}

		public function getPersonaEmpresaOrganizaciones($idPersona = '', $idEmpresa = '')
		{
			$rsFormated = array();

			if($idPersona != '' && $idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('po' => $this->tableName))
						->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'po.peo_emo_id = eo.emo_id', array('emo_id', 'emo_codigo', 'emo_organizacion'))
						->where('po.peo_prs_id = ?', $idPersona)
						->where('po.peo_emp_id = ?', $idEmpresa);

				$sql->prepare();

				$rsEmpresaOrganizaciones = $sql->fetchAll();

				if($rsEmpresaOrganizaciones !== FALSE)
				{
					foreach($rsEmpresaOrganizaciones as $item)
					{
						$rsFormated[] = array('id' => $item['emo_id'],
																	'codigo' => $item['emo_codigo'],
																	'organizacion' => $item['emo_organizacion']);
					}
				}
			}

			return $rsFormated;
		}

		public function getOrganizacionPrincipal($idPersona = '', $idEmpresa = '')
		{
			$rsFormated = array();

			if($idPersona != '' && $idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('peo' => $this->tableName))
						->joinLeft(array('emo' => TBL_EMPRESA_ORGANIZACION), 'peo.peo_emo_id = emo.emo_id')
						->where('peo.peo_principal = ?',1)
						->where('peo.peo_tipo = ?', 0)
						->where('peo_prs_id = ?', $idPersona)
						->where('peo_emp_id = ?', $idEmpresa);
				//echo $sql->query();
				$sql->prepare();

				$rsOrganizacion = $sql->fetchRow();	

				if($rsOrganizacion !== FALSE)
				{
					$rsFormated = array('id' => $rsOrganizacion['emo_id'],
															'codigo' => $rsOrganizacion['emo_codigo'],
															'organizacion' => $rsOrganizacion['emo_organizacion']);
				}
			}

			return $rsFormated;
		}

		public function getPersonaOrganizaciones($idPersona = '')
		{
			$rsFormated = array();

			if($idPersona != '')
			{
				$rsOrganizaciones = $this->getAll(array('peo_prs_id' => $idPersona, 'peo_estado' => 1/*, 'peo_principal' => 0, 'peo_tipo' => 1*/));

				if($rsOrganizaciones !== FALSE)
				{
					foreach($rsOrganizaciones as $item)
					{
						$rsFormated[] = array('id' => $item['peo_id'],
																	'id_organizacion' => $item['peo_emo_id'],
																	'tipo' => $item['peo_tipo'],
																	'almacenero' => $item['peo_almacenero']);
					}
				}
			}

			return $rsFormated;
		}

		public function eliminarSecundarios($idPersona = '')
		{
			if($idPersona != '')
			{
				$this->delete('peo_prs_id = '.$idPersona.' AND peo_principal = 0 AND peo_tipo = 1');
			}
		}

		public function getPersonaEmpresaOrganizacionLocalidades($idPersona = '')
		{
			if($idPersona != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['po' => $this->tableName], ['peo_id', 'peo_prs_id'])
						->joinLeft(['us' => TBL_USUARIO], 'po.peo_prs_id = us.usu_prs_id', ['usu_id'])
						->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'po.peo_emo_id = eo.emo_id', ['emo_loc_id'])
						->where('po.peo_prs_id = ?', $idPersona)
						->where('po.peo_estado = ?', 1);

				$sql->prepare();

				$rsPersonaEmpresaOrganizacionLocalidades = $sql->fetchAll();

				if(count($rsPersonaEmpresaOrganizacionLocalidades) > 0)
				{
					$localidades = [];

					foreach ($rsPersonaEmpresaOrganizacionLocalidades as $item)
					{
						if(!in_array(['loc_id' => $item['emo_loc_id']], $localidades))
						{
							$localidades[] = ['loc_id' => $item['emo_loc_id']];
						}
					}

					return $localidades;
				}
			}

			return FALSE;
		}

		/**
		* function para obtener las personas(usuarios) que son almaceneros
		**/
		public function getUsuariosAlmaceneros($idOrganizacion = '')
		{
			if($idOrganizacion != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('po' => $this->tableName), array('peo_id', 'peo_prs_id'))
						->joinLeft(array('us' => TBL_USUARIO), 'po.peo_prs_id = us.usu_prs_id', array('usu_id'))
						->where('peo_emo_id = ?', $idOrganizacion)
						->where('peo_estado = ?', 1)
						->where('peo_almacenero = ?', 1);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return FALSE;
		}

		public function getUsuariosEncargadosPedidoServicio($idEmpresa = '', $idLocalidad = '')
		{
			if($idEmpresa != '' && $idLocalidad != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['po' => $this->tableName], ['peo_id', 'peo_prs_id'])
						->joinLeft(['us' => TBL_USUARIO], 'po.peo_prs_id = us.usu_prs_id', ['usu_id'])
						->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'po.peo_emo_id = eo.emo_id', ['emo_loc_id'])
						->where('po.peo_emp_id = ?', $idEmpresa)
						->where('po.peo_estado = ?', 1)
						->where('eo.emo_loc_id = ?', $idLocalidad);

				$sql->prepare();

				$rsPersonaEmpresaOrganizacion = $sql->fetchAll();

				if(count ( $rsPersonaEmpresaOrganizacion >= 1))
				{
					$sql->select()
							->from(['um' => TBL_USUARIO_MODULO], ['uhm_usu_id', 'uhm_mod_id'])
							->where('uhm_mod_id = ?', MOD_SUB_SERVICIOS)
							->where('uhm_tipo = ?', 3); //ojo con este tipo

					$sql->prepare();

					$rsUsuarioModulo = $sql->fetchAll();

					if(count($rsUsuarioModulo) > 0)
					{
						$usuariosEncargados = [];

						foreach($rsUsuarioModulo as $itemUsuarioModulo)
						{
							foreach ($rsPersonaEmpresaOrganizacion as $itemPersonaEmpresaOrganizacion)
							{
								if($itemPersonaEmpresaOrganizacion['usu_id'] == $itemUsuarioModulo['uhm_usu_id'])
								{
									if(!in_array(['usu_id' => $itemUsuarioModulo['uhm_usu_id']], $usuariosEncargados))
									{
										$usuariosEncargados[] = ['usu_id' => $itemUsuarioModulo['uhm_usu_id']];
									}
								}
							}
						}

						if(count($usuariosEncargados) > 0)
						{
							return $usuariosEncargados;
						}
					}
				}
			}

			return FALSE;
		}
	}