<?php
class Personas_Fe_Svc_ProcesosModificarPersona
{
	public function guardarPersona()
	{
		$tblPersona = new Personas_Ds_Persona();
		$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

		if ($_POST['NP_iptLocalidad'] == '' || $_POST['NP_iptLocalidad'] == '0') {
			$response = array('status' => STATUS_FAIL, 'error' => ['NP_iptLocalidad' => 'Seleccione una localidad.']);
			echo json_encode($response);
			exit();
		}

		$tblPersona->update(['prs_email_3' => $_POST['NP_iptEmailTrabajo']], ['conditions' => 'prs_id = ?', 'bind' => array($_POST['NP_iptIdPersona'])]);

		$tblPersonaLocalidad->actualizarPersonaLocalidad($_POST['NP_iptIdPersona'], $_POST['NP_iptLocalidad']);

		$response = array('status' => STATUS_OK);

		echo json_encode($response);
	}

	public function cargarFoto()
	{
		$idPersona = bmgPrm(4);

		$foto = new Upload($_FILES['OA_iptFoto']);

		if ($foto->uploaded) {
			$foto->file_new_name_body = 'foto-' . $idPersona;
			$foto->image_resize = true;
			$foto->image_convert = 'png';
			$foto->image_x = 600;
			$foto->image_ratio_y = true;
			$foto->process(DATA_DIR . DS . 'img' . DS . 'fotoperfil');

			if ($foto->processed) {
				$foto->Clean();
			}

			$tblPersona = new Personas_Ds_Persona();

			$datosPersona = ['prs_foto_perfil' => 1];

			$tblPersona->update($datosPersona, array('conditions' => 'prs_id = ?', 'bind' => array($idPersona)));
		} else {
			echo 'No cargo archivo';
		}
	}

	public function recargarFoto()
	{
		if (file_exists(DATA_DIR . DS . 'img' . DS . 'fotoperfil' . DS . 'foto-' . $_POST['idPersona'] . '.png')) {
			echo '<img src="/svc/img/160x160/fotoperfil_foto-' . $_POST['idPersona'] . '.png" />';
		} else {
			echo 'No hay imagen a mostrar';
		}
	}
}
