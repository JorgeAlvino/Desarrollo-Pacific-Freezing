<?php

class Encuestas_Fe_Svc_ProcesosRegistroEncuesta
{
	public function guardarEncuesta()
	{
		header('Content-Type: application/json');

		$tblEncuesta = new Encuestas_Ds_Encuesta();
		$fechaRegistro = new DateTime();

		if( $_POST['pregunta1'] >= 37.5 || $_POST['pregunta2'] == 2 || $_POST['pregunta3'] == 2 || $_POST['pregunta4'] == 2 || $_POST['pregunta5'] == 2 || $_POST['pregunta6'] == 2 || $_POST['pregunta7'] == 2 ||
			$_POST['pregunta8'] == 2 || $_POST['pregunta9'] == 2 || $_POST['pregunta10'] == 2 || $_POST['pregunta11'] == 2 || $_POST['pregunta12'] == 2 || $_POST['pregunta13'] == 2)
		{
			$estado = 1; // En riesgo
		}
		else
		{
			$estado = 0; // Normal
		}

		if($_POST['pregunta1'] >= 37.5 || $_POST['pregunta9'] == 2 || $_POST['pregunta10'] == 2) // Mensaje covid
		{
			$mensajeCovid = 1;
		}
		else
		{
			$contadorPreguntas = 0;

			if($_POST['pregunta2'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta3'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta4'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta5'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta6'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta7'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta8'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta11'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta12'] == 2)
			{
				$contadorPreguntas++;
			}
			if($_POST['pregunta13'] == 2)
			{
				$contadorPreguntas++;
			}

			if($contadorPreguntas >= 5)
			{
				$mensajeCovid = 1;
			}
			else
			{
				$mensajeCovid = 0;
			}
		}

		$dataEncuesta =	[	'enc_loc_id'				=> $_POST['colaborador_localidad'],
							'enc_prs_doi_numero'		=> $_POST['colaborador_doc_identidad'],
							'enc_prs_nombres'			=> $_POST['colaborador_nombres'],
							'enc_prs_apellido_paterno'	=> $_POST['colaborador_apellido_paterno'],
							'enc_prs_apellido_materno'	=> $_POST['colaborador_apellido_materno'],
							'enc_pregunta_1'			=> $_POST['pregunta1'],
							'enc_pregunta_2'			=> $_POST['pregunta2'],
							'enc_pregunta_3'			=> $_POST['pregunta3'],
							'enc_pregunta_4'			=> $_POST['pregunta4'],
							'enc_pregunta_5'			=> $_POST['pregunta5'],
							'enc_pregunta_6'			=> $_POST['pregunta6'],
							'enc_pregunta_7'			=> $_POST['pregunta7'],
							'enc_pregunta_8'			=> $_POST['pregunta8'],
							'enc_pregunta_9'			=> $_POST['pregunta9'],
							'enc_pregunta_10'			=> $_POST['pregunta10'],
							'enc_pregunta_11'			=> $_POST['pregunta11'],
							'enc_pregunta_12'			=> $_POST['pregunta12'],
							'enc_pregunta_13'			=> $_POST['pregunta13'],
							'enc_check_terminos'		=> $_POST['check_terminos'],
							'enc_estado'				=> $estado,
							'enc_fecha_registro'		=> $fechaRegistro->format('Y-m-d'),
							'enc_hora_registro'			=> $fechaRegistro->format('H:i:s')
						];

		$idEncuesta = $tblEncuesta->insert($dataEncuesta);

		if($idEncuesta !== FALSE)
		{
			echo json_encode(['status' => 2, 'estado' => $estado, 'mensaje_covid' => $mensajeCovid]);
			exit();
		}
	}
}