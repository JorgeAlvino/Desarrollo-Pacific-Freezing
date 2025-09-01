<?php

class Main_Ds_Persona extends Fw_Ds_Ds
{
	private $tableName = 'ws_persona';

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getPersona()
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from($this->tableName)
			->where('prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

		$sql->prepare();

		return $sql->fetchRow();
	}

	public function setConfigPersona()
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from($this->tableName)
			->where('prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

		$sql->prepare();

		$rsPersona = $sql->fetchRow();

		if ($rsPersona !== false) {
			$_SESSION[FE_USER_SESSION]['__persona'] = $rsPersona;
		}
	}

	public function getDatosPersonaById($idPersona = '')
	{
		if ($idPersona != '') {
			$rsPersona = $this->getRow(array('prs_id' => $idPersona));

			return $rsPersona;
		}

		return false;
	}

	public function getPersonaById($idPersona = '', $idLocalidad = '')
	{
		if ($idPersona != '') {

			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('ps' => TBL_PERSONA))
				->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'ps.prs_id = pl.prl_prs_id')
				->where('ps.prs_id = ?', $idPersona);

			if ($idLocalidad != '') {
				$sql->where('pl.prl_loc_id = ?', $idLocalidad);
			}

			$sql->prepare();

			$rsPersona = $this->getRow(array('prs_id' => $idPersona));

			$rsPersonaFormated = false;

			if ($rsPersona) {
				if ($idLocalidad != '') {
					$rsPersonaFormated = array(
						'prs_nombres'			=> ucwords(mb_strtolower($rsPersona['prs_nombres'])),
						'prs_apellido_paterno'	=> ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
						'prs_apellido_materno'	=> ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
						'prs_doi_numero'		=> $rsPersona['prs_doi_numero'],
						'prs_estado'			=> $rsPersona['prl_estado'],
						'prs_situacion'			=> $rsPersona['prl_situacion']
					);
				} else {
					$rsPersonaFormated = array(
						'prs_nombres'			=> ucwords(mb_strtolower($rsPersona['prs_nombres'])),
						'prs_apellido_paterno'	=> ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
						'prs_apellido_materno'	=> ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
						'prs_doi_numero'		=> $rsPersona['prs_doi_numero'],
						'prs_estado'			=> $rsPersona['prs_estado'],
						'prs_situacion'			=> $rsPersona['prs_situacion']
					);
				}
			}

			return $rsPersonaFormated;
		}

		return false;
	}

	public function getPersonaDatosGeneral($datoValor = [])
	{
		$rsFormated = array();

		if (is_array($datoValor)) {
			$sql = new Fw_Ds_Select();

			$nuevoDatoValor = array();

			$sql->select()
				->from(array('p' => $this->tableName))
				->joinLeft(array('ps' => TBL_PERSONA_ESTADO_CIVIL), 'p.prs_stc_id = ps.stc_id', array('stc_nombre'))
				->joinLeft(array('pg' => TBL_PERSONA_GENERO), 'p.prs_gro_id = pg.gro_id', array('gro_nombre'))
				->joinLeft(array('td' => TBL_TIPO_DOCUMENTO_IDENTIDAD), 'p.prs_doi_id = td.tdi_id', array('tdi_nombre'));

			if (key($datoValor) == 'id') {
				$sql->where('prs_id = ?', $datoValor[key($datoValor)]);
			}
			$sql->prepare();

			$rsPersona = $sql->fetchRow();

			if ($rsPersona) {
				$fechaNacimiento = new DateTime($rsPersona['prs_fecha_nacimiento']);

				$rsFormated = array(
					'id'				=> $rsPersona['prs_id'],
					'codigo'			=> $rsPersona['prs_codigo'],
					'nombres'			=> ucwords(mb_strtolower($rsPersona['prs_nombres'])),
					'apellido_paterno'	=> ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
					'apellido_materno'	=> ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
					'genero'			=> ucwords(mb_strtolower($rsPersona['gro_nombre'])),
					'tipo_di'			=> ucwords(mb_strtolower($rsPersona['tdi_nombre'])),
					'nro_di'			=> $rsPersona['prs_doi_numero'],
					'estado_civil'		=> ucwords(mb_strtolower($rsPersona['stc_nombre'])),
					'fecha_nacimiento'	=> $fechaNacimiento->format('d/m/Y'),
					'foto_perfil'		=> $rsPersona['prs_foto_perfil']
				);
			}
		}

		return $rsFormated;
	}

	public function existeDni($dni = '')
	{
		if ($dni != '') {
			return $this->rowExists(array('prs_doi_numero' => $dni));
		}

		return false;
	}

	public function getPersonaOrganizacionAreaCargo($idPersona = '')
	{
		if ($idPersona != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('pe' => TBL_PERSONA), array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
				->joinLeft(array('us' => TBL_USUARIO), 'pe.prs_id = us.usu_prs_id', array('usu_id'))
				->where('prs_id = ?', $idPersona);

			$sql->prepare();

			$rsPersona = $sql->fetchRow();

			if ($rsPersona !== false) {

				$sql->select()
					->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.phe_ema_id = ea.ema_id', array('ema_area'))
					->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
					->where('phe_prs_id = ?', $rsPersona['prs_id'])
					->where('phe_principal = ?', 1);

				$sql->prepare();

				$rsCargo = $sql->fetchRow();

				if ($rsCargo === false) {
					$rsCargo = array();
				}
			}

			return array_merge($rsPersona, $rsCargo);
		}
	}

	public function getPersonaOrganizacionCargo($idPersona = '')
	{
		if ($idPersona != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('pe' => TBL_PERSONA), array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'))
				->where('prs_id = ?', $idPersona);

			$sql->prepare();

			$rsPersona = $sql->fetchRow();

			if ($rsPersona !== false) {
				$sql->select()
					->from(array('po' => TBL_PERSONA_EMPRESA_ORGANIZACION), array('peo_id'))
					->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'po.peo_emo_id = eo.emo_id', array('emo_organizacion'))
					->where('po.peo_prs_id = ?', $rsPersona['prs_id'])
					->where('po.peo_principal = ?', 1);

				$sql->prepare();

				$rsOrganizacion = $sql->fetchRow();

				if ($rsOrganizacion === false) {
					$rsOrganizacion = array();
				}

				$sql->select()
					->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
					->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
					->where('phe_prs_id = ?', $rsPersona['prs_id'])
					->where('phe_principal = ?', 1);

				$sql->prepare();

				$rsCargo = $sql->fetchRow();

				if ($rsCargo === false) {
					$rsCargo = array();
				}
			}

			return array_merge($rsPersona, $rsOrganizacion, $rsCargo);
		}
	}

	public function getPersonaIdToDni($valor = '', $tipo = 1, $valorValidacion = '')
	{ // $tipo = 1: DNI y 2: ID 

		if ($valor != '') { // Dni ingresado si no es vacio se ejecuta 
			if ($tipo == 1) { // Se ejecuta
				if ($valorValidacion != '') {
					if ($valorValidacion == 'CODIGO') {
						$campoNombre = 'prs_codigo_unico';
					} else {
						$campoNombre = 'prs_doi_numero';
					}
				} else {
					if (strlen($valor) == 20) {
						$campoNombre = 'prs_codigo_unico';
					} else {
						$campoNombre = 'prs_doi_numero';
					}
				}
			} else {
				$campoNombre = 'prs_id';
			}

			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['pe' => TBL_PERSONA])
				->where('prs_invisible = ?', 0)
				->where($campoNombre . ' = ?', $valor);

			$sql->prepare();

			$rsPersona = $sql->fetchRow();

			if ($rsPersona !== false) {
				if ($rsPersona['prs_estado'] == 1) {
					$estado = 'Activo';
					$estadoClass = 'mdl-bg-color-activo-_ext';
				} elseif ($rsPersona['prs_estado'] == 2) {
					$estado = 'Bloqueado';
					$estadoClass = 'mdl-bg-color-baja-_ext';
				} else {
					$estado = 'Inactivo';
					$estadoClass = 'mdl-bg-color-inactivo-_ext';
				}

				if ($rsPersona['prs_foto_perfil'] == 1) {
					$htmlImgFotoPerfil = '<img src="' . PRINCIPAL_WEB_ROOT . '/svc/img/x260/fotoperfil_foto-' . $rsPersona['prs_id'] . '.png" alt="" style="width: 100%; height: auto;" />';
				} else {
					$htmlImgFotoPerfil = 'person';
				}

				$datosPersona = [
					'persona_id'					=> $rsPersona['prs_id'],
					'persona_codigo'				=> $rsPersona['prs_codigo_unico'],
					'persona_nombre'				=> $rsPersona['prs_nombres'],
					'persona_apellido_paterno'		=> $rsPersona['prs_apellido_paterno'],
					'persona_apellido_materno'		=> $rsPersona['prs_apellido_materno'],
					'persona_dni'					=> $rsPersona['prs_doi_numero'],
					'persona_estado'				=> $rsPersona['prs_estado'],
					'persona_estado_texto'			=> $estado,
					'persona_estado_class'			=> $estadoClass,
					'persona_foto'					=> $rsPersona['prs_foto_perfil'],
					'persona_ingreso'				=> $rsPersona['prs_ingreso'],
					'persona_html_img_foto_perfil'	=> $htmlImgFotoPerfil
				];

				$sql = new Fw_Ds_Select();

				$sql->select()
					->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
					->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
					->joinLeft(array('et' => TBL_EMPRESA_TIPO_TRABAJADOR), 'pe.phe_etr_id = et.etr_id', array('etr_id', 'etr_codigo', 'etr_descripcion'))
					->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'pe.phe_prs_id = pl.prl_prs_id', array('prl_estado', 'prl_situacion', 'prl_presente', 'prl_loc_id', 'prl_db_origen'))
					->where('phe_prs_id = ?', $rsPersona['prs_id'])
					->where('phe_principal = ?', 1)
					->where('prl_presente = ?', 1);

				$sql->prepare();

				$rsCargoTipoTrabajador = $sql->fetchRow();

				if ($rsCargoTipoTrabajador !== false) {
					$datosPersona['persona_cargo'] = $rsCargoTipoTrabajador['emc_cargo'];
					$datosPersona['persona_tipo_trabajador_id'] = $rsCargoTipoTrabajador['etr_id'];
					$datosPersona['persona_tipo_trabajador'] = $rsCargoTipoTrabajador['etr_descripcion'];
					$datosPersona['persona_localidad_id'] = $rsCargoTipoTrabajador['prl_loc_id'];
				}

				return $datosPersona;
			}
		}

		return false;
	}

	public function asignarIngresado($idPersona = '')
	{
		if ($idPersona != '') {
			$datosPersona = ['prs_ingreso' => 1];

			return $this->update($datosPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
		}
	}

	public function asignarSalida($idPersona = '')
	{
		if ($idPersona != '') {
			$datosPersona = ['prs_ingreso' => 0];

			return $this->update($datosPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
		}
	}
}
