<?php

namespace Api;

define(NONULO    , "00");
define(TBL_UBIGEO, 'fw_ubigeo');

class Ubigeo{

	public function getAllDepartamentos(){

		$criterio = array(
							'CODPROV' => NONULO,
							'CODDIST' => NONULO
							);

		$departamentos = \Ds::getAll( TBL_UBIGEO , $criterio );

		if(count($departamentos)>0){
			return $departamentos;
		}else{
			return false;
		}
	}

	public function getAllProvincias($CODDPTO=""){

		if($CODDPTO!=""){

			$criterio = array(
							'CODDPTO' => $CODDPTO,
							'CODDIST' => NONULO
							);

			$provincias = \Ds::getAll( TBL_UBIGEO , $criterio );

			if(count($provincias)>0){

				foreach ($provincias as $p => $v) {

					if($v->CODPROV == NONULO){
						unset($provincias[$p]);
						break;
					}
				}

				return $provincias;
			}else{
				return false;
			}

		}else{
			return false;
		}
	}

	public function getAllDistritos($CODDPTO="", $CODPROV=""){

		if($CODDPTO!="" && $CODPROV!=""){

			$criterio = array(
							'CODDPTO' => $CODDPTO,
							'CODPROV' => $CODPROV
							);

			$distritos = \Ds::getAll( TBL_UBIGEO , $criterio );

			if(count($distritos)>0){

				foreach ($distritos as $p => $v) {

					if($v->CODDIST == NONULO){
						unset($distritos[$p]);
						break;
					}
				}

				return $distritos;
			}else{
				return false;
			}

		}else{
			return false;
		}
	}

	public function codificarUbigeo($CODDPTO="", $CODPROV="", $CODDIST=""){

		if($CODDPTO!="" && $CODPROV!="" && $CODDIST!=""){

			$ubigeoCodificado = $CODDPTO.$CODPROV.$CODDIST;

			return $ubigeoCodificado;
		}
	}

	public function decodificarUbigeo($ubigeoCodificado=""){

		if($ubigeoCodificado!=""){

			$longitudUnidad = 2;

			$data 	= str_split( $ubigeoCodificado , $longitudUnidad );

			$CODDPTO=$data[0];
			$CODPROV=$data[1];
			$CODDIST=$data[2];

			# BUSQUEDA DEL DEPARTAMENTO

			if($CODDPTO!=null && $CODDPTO!=""){

				$criterio 	  = array(	
								'CODDPTO' => $CODDPTO,
								'CODPROV' => NONULO,
								'CODDIST' => NONULO
								);

				$departamento = \Ds::get( TBL_UBIGEO , $criterio );

			}else{
				$departamento = false;
			}

			

			# BUSQUEDA DEL PROVINCIA 

			if($CODPROV!=null && $CODPROV!=""){

				$criterio  = array(	
								'CODDPTO' => $CODDPTO,
								'CODPROV' => $CODPROV,
								'CODDIST' => NONULO
								);

				$provincia = \Ds::get( TBL_UBIGEO , $criterio );
				
			}else{

				$provincia = false;
			}

			# BUSQUEDA DEL DISTRITO

			if($CODDIST!=null && $CODDIST!=""){

				$criterio  = array(	
								'CODDPTO' => $CODDPTO,
								'CODPROV' => $CODPROV,
								'CODDIST' => $CODDIST
								);

				$distrito  = \Ds::get( TBL_UBIGEO , $criterio );
				
			}else{

				$distrito = false;
			} 

			

			if($departamento && $provincia && $distrito){

				$ubigeoDescodificado = new \StdClass();

				$ubigeoDescodificado->departamento = $departamento;
				$ubigeoDescodificado->provincia    = $provincia;
				$ubigeoDescodificado->distrito     = $distrito;

				return $ubigeoDescodificado;

			}else{

				return false;
			}

		}else{
			return false;
		}
	}

}
