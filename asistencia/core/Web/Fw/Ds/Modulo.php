<?php
	
	//Entidad de DB:Webapp Table:ws_modulo

	class Fw_Ds_Modulo extends Fw_Ds_Ds
	{
		private $tableName = TBL_MODULO;

		function __construct()
		{
			$this->table = $this->tableName;
		}		

		public function getListaModulos($idPadre = 0, $listaUsuarioModulo = [])
		{
			$rsModulos = $this->getAll(array('mod_padre_id' => $idPadre, 'mod_estado' => 1));

			if($rsModulos !== FALSE)
			{
				foreach($rsModulos as $mKey => $mVal)
				{
					if(is_array($listaUsuarioModulo))
					{
						foreach ($listaUsuarioModulo as $item)
						{
							if($item['uhm_mod_id'] == $mVal['mod_id'])
							{
								$rsModulos[$mKey]['selected'] = 1;
							}
						}
					}

					$rsModulos[$mKey]['submodulo'] = $this->getListaModulos($mVal['mod_id'], $listaUsuarioModulo);
				}
			}

			return $rsModulos;
		}

		public function getModulosPadre()
		{
			$rsModulos = $this->getAll(['mod_padre_id' => 0]);

			return $rsModulos;
		}
	}