<?php
	
	//Entidad de DB:Webapp Table:ws_tarjeta_asistencia

	class Main_Ds_TarjetaAsistencia extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tarjeta_asistencia';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function generarCodigos($cantidad = 0, $localidad = 0, $tipo = 1)
		{
			if($cantidad > 0 && $localidad > 0 && $tipo > 0)
			{
				$valIni = 1000000000;
				$valFin = 9999999999;

				for($i = 1; $i <= $cantidad; $i++)
				{

					$fechaHoy = new DateTime();

					$datosRegistro = ['taa_fecha_registro' => $fechaHoy->format('Y-m-d'),
														'taa_hora_registro' => $fechaHoy->format('H:i:s'),
														'taa_loc_id' => $localidad,
														'taa_tipo' => $tipo,
														'taa_estado' => 0];

					$idCodigo = $this->insert($datosRegistro);

					if($idCodigo !== FALSE)
					{
						$newValIni = substr($valIni, 0, (strlen($valIni) - strlen($idCodigo)));
						$newValFin = substr($valFin, 0, (strlen($valFin) - strlen($idCodigo)));

						$codigoRand = $idCodigo . random_int($newValIni, $newValFin);

						$noEsUnico = true;

						while($noEsUnico)
						{
							$rsCodigo = $this->rowExists(['taa_codigo' => $codigoRand]);

							if($rsCodigo)
							{
								$codigoRand = $idCodigo . random_int($newValIni, $newValFin);
							}
							else
							{
								$noEsUnico = false;
							}
						}

						$this->update(['taa_codigo' => $codigoRand], ['conditions' => 'taa_id = ?', 'bind' => [$idCodigo]]);						
					}
					echo $codigoRand . '<br>';
				}
			}
		}

		public function getTarjetaAsistencia($codigo = '')
		{
			if($codigo != '')
			{
				$rsCodigo = $this->getRow(['taa_codigo' => $codigo]);
				
				return $rsCodigo;
			}

			return FALSE;
		}

		public function asignarNoDisponible($idTarjeta = '')
		{
			if($idTarjeta != '')
			{
				$datosTarjeta = ['taa_disponible' => 1];

				return $this->update($datosTarjeta, ['conditions' => 'taa_id = ?', 'bind' => [$idTarjeta]]);
			}
		}

		public function asignarDisponible($idTarjeta = '')		
		{
			if($idTarjeta != '')
			{
				$datosTarjeta = ['taa_disponible' => 0];

				return $this->update($datosTarjeta, ['conditions' => 'taa_id = ?', 'bind' => [$idTarjeta]]);
			}
		}

		public function asignarEliminado($idTarjeta = '')
		{
			if($idTarjeta != '')
			{
				$datosTarjeta = ['taa_eliminado' => 1];

				return $this->update($datosTarjeta, ['conditions' => 'taa_id = ?', 'bind' => [$idTarjeta]]);
			}
		}
	}