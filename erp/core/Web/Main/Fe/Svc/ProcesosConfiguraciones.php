<?php
class Main_Fe_Svc_ProcesosConfiguraciones
{
	public function getTema()
	{
		if ($_POST['idTema'] != '') {
			$tblTema = new Main_Ds_TemaApp();

			$rsTema = $tblTema->getRow(['tem_id' => $_POST['idTema']]);

			if ($rsTema !== FALSE) {
				$strRandom = bmgRandomString(7);

				$dataTema = [
					'cssMdl' => $rsTema['tem_ruta'] . 'css/mdl-1.2.css?' . $strRandom,
					'cssExt' => $rsTema['tem_ruta'] . 'css/extended-mdl.css?' . $strRandom,
					'cssKndCst' => $rsTema['tem_ruta'] . 'css/kendo.custom.css?' . $strRandom,
					'cssKnd' => $rsTema['tem_ruta'] . 'css/kendo-mdl.css?' . $strRandom,
				];
			}
		}
	}

	public function contenidoCambiarPassword()
	{
		(new Main_Fe_Wgt_ContenidoCambiarPassword)->render();
	}

	public function cambiarPassword()
	{
		try {
			header('Content-Type: application/json');

			$idUsuario = $_SESSION[FE_USER_SESSION]['usu_id'];
			$limit = 3;

			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblUsuarioClaveHistorial = new Usuarios_Ds_UsuarioClaveHistorial();

			$rsUsuario = $tblUsuario->getRow(['usu_id' => $idUsuario]);

			if ($_POST['password_old'] == '') {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_old' => 'Ingrese la contraseña actual.']];
				echo json_encode($response);
				exit();
			}

			if ($_POST['password_old'] != ftnDecrypt($rsUsuario['usu_clave_'])) {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_old' => 'La contraseña actual es errónea.']];
				echo json_encode($response);
				exit();
			}

			if ($_POST['password_new'] == '') {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_new' => 'Ingrese la nueva contraseña.']];
				echo json_encode($response);
				exit();
			}

			if (strlen($_POST['password_new']) < 8) {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_new' => 'Debe contener mínimo 8 caracteres.']];
				echo json_encode($response);
				exit();
			}

			if (preg_match('/[a-z]/', $_POST['password_new']) != 1 && preg_match('/[A-Z]/', $_POST['password_new']) != 1) {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_new' => 'La contraseña debe contener mínimo una letra.']];
				echo json_encode($response);
				exit();
			}

			if (preg_match('/\d/', $_POST['password_new']) != 1) {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_new' => 'La contraseña debe contener mínimo un número.']];
				echo json_encode($response);
				exit();
			}

			$rsClaveHistorial = $tblUsuarioClaveHistorial->getClaveHistorial($idUsuario, $limit);

			if (count($rsClaveHistorial) == 0) {
				if (
					$tblUsuarioClaveHistorial->insert([
						'uch_usu_id'			=> $idUsuario,
						'uch_clave_historial'	=> $rsUsuario['usu_clave_'],
					]) === false
				) {
					$response = ['status' => STATUS_FAIL, 'error' => ['update' => 'Error al almacenar el historial de contraseñas.']];
					echo json_encode($response);
					exit();
				}

				if ((string) ftnDecrypt($rsUsuario['usu_clave_']) === (string) $_POST['password_new']) {
					$response = ['status' => STATUS_FAIL, 'error' => ['password_new' => "La nueva contraseña no puede ser igual a las $limit últimas."]];
					echo json_encode($response);
					exit();
				}
			} else {
				foreach ($rsClaveHistorial as $key => $clave) {
					if ((string) ftnDecrypt($clave['uch_clave_historial']) === (string) $_POST['password_new']) {
						$response = ['status' => STATUS_FAIL, 'error' => ['password_new' => "La nueva contraseña no puede ser igual a las $limit últimas."]];
						echo json_encode($response);
						exit();
					}
				}
			}

			if ($_POST['password_confirm'] == '') {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_confirm' => 'Tiene que confirmar la contraseña.']];
				echo json_encode($response);
				exit();
			}

			if ($_POST['password_new'] != $_POST['password_confirm']) {
				$response = ['status' => STATUS_FAIL, 'error' => ['password_confirm' => 'La contraseña de confirmación no coincide con la nueva contraseña.']];
				echo json_encode($response);
				exit();
			}

			$passwordNewEncrypt = ftnEncrypt($_POST['password_new']);

			if ($tblUsuario->update([
				'usu_clave_'		=> $passwordNewEncrypt,
				'usu_verificado_en'	=> (new DateTime())->format('Y-m-d H:i:s'),
			], ['conditions' => 'usu_id = ?', 'bind' => [$idUsuario]]) === false) {
				$response = ['status' => STATUS_FAIL, 'error' => ['update' => 'Error al actualizar la contraseña.']];
				echo json_encode($response);
				exit();
			}

			if (
				$tblUsuarioClaveHistorial->insert([
					'uch_usu_id'			=> $idUsuario,
					'uch_clave_historial'	=> $passwordNewEncrypt,
				]) === false
			) {
				$response = ['status' => STATUS_FAIL, 'error' => ['update' => 'Error al almacenar el historial de contraseñas.']];
				echo json_encode($response);
				exit();
			}

			if (count($rsClaveHistorial) == $limit) {
				if ($tblUsuarioClaveHistorial->delete("uch_usu_id = $idUsuario limit 1") === false) {
					$response = ['status' => STATUS_FAIL, 'error' => ['update' => 'Error limpiar el historial de contraseñas.']];
					echo json_encode($response);
					exit();
				}
			}

			echo json_encode(['status' => STATUS_OK]);
			exit();
		} catch (\Throwable $th) {
			$response = ['status' => STATUS_FAIL, 'error' => ['db' => $th]];
			echo json_encode($response);
			exit();
		}
	}

	//Borrar si se quiere
	//https://es.stackoverflow.com/questions/352350/validar-que-una-variable-contenga-letras-y-al-menos-un-numero-y-un-caracter-espe
	private function check_pcomplex($string, $minchar, $level)
	{
		/* $level = 1- Requerido al menos una letra de cualquier tipo o numeros, especiales son validos
		$level = 2- Lo del $level 1, pero con al menos una minuscula obligatoria
		$level = 3- Lo del $level 2, pero con al menos un numero obligatorio
		$level = 4- Lo del $level 3, pero con al menos una mayuscula, obligatoria
		$level = 5- Lo del $level 4, pero con al menos un caracter especial, obligatorio. */

		$lowcase = preg_match('/[a-z]/', $string);
		$uppcase = preg_match('/[A-Z]/', $string);
		$numbers = preg_match('/\d/', $string);
		$special = preg_match('/[^a-zA-Z\d]/', $string);

		$passed = true;
		switch ($level) {
			case 5:
				$passed = ($passed and $special);
			case 4:
				$passed = ($passed and $uppcase);
			case 3:
				$passed = ($passed and $numbers);
			case 2:
				$passed = ($passed and $lowcase);
			case 1:
				$passed = ($passed and ($lowcase or $uppcase or $numbers));
			case 0:
				$passed = ($passed and (strlen($string) >= $minchar));
				break;
			default:
				$passed = false;
		}
		return $passed;
	}
}
