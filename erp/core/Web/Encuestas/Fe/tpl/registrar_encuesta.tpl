<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
    	<meta name="description" content="ERP">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
		<link rel="stylesheet" href="/be/css/encuesta.css">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
		<link href="/be/aui/css/aui.css?{{ keyStringRand }}" rel="stylesheet" type="text/css" />
		<link href="/be/aui/css/aui-experimental.css" rel="stylesheet" type="text/css" />
		<link href="/be/kendoui/styles/kendo.common-material.min.css?{{ keyStringRand }}" rel="stylesheet" type="text/css" />
		<link href="/be/kendoui/styles/kendo.material.min.css?{{ keyStringRand }}" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="/be/fonts/source_sans_pro.css">
		<link rel="stylesheet" href="/be/fonts/material_icons.css">
		<link rel="stylesheet" href="/assets/{{ dirTheme }}/css/mdl-1.2.css?{{ keyStringRand }}" id="cssMdl">
		<link rel="stylesheet" href="/assets/{{ dirTheme }}/css/extended-mdl.css?{{ keyStringRand }}" id="cssExt">
		<link rel="stylesheet" href="/assets/{{ dirTheme }}/css/kendo.custom.css?{{ keyStringRand }}" id="cssKndCst">
		<link rel="stylesheet" href="/assets/{{ dirTheme }}/css/kendo-mdl.css?{{ keyStringRand }}" id="cssKnd">
		<link rel="stylesheet" href="/be/css/jquery-ui.css">
		<link rel="stylesheet" href="/be/perfect-scrollbar/css/perfect-scrollbar.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
		

		<style type="text/css">
			#regiration_form fieldset:not(:first-of-type) {
				display: none;
			}
		</style>
		<title>EncuestaCovid19</title>
	</head>
	<body style="height: 100%;">
		<div class="container">
			<center>
				<h3>{{ fechaActual }}</h3>
				<strong>
					<h3>Ficha de sintomalogía Covid19</h3>
					<h4>Plan de regreso al trabajo</h4>
					<h5>Declaración jurada</h5>
				</strong>
			</center>
			<hr>
			<div class="progress">
				<div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
			</div>
		
			<form id="regiration_form" novalidate action="/Encuestas/wsg/procesos-registro-encuesta/guardar-encuesta" method="post">
				<fieldset class="bloque_formulario">
					<div class="form-row">
						<div class="col-md-3">
							<input class="form-control" type="text" name="colaborador_doc_identidad" id="colaborador_doc_identidad" placeholder="Ingrese su documento de identidad">
						</div>
						<div class="col-md-3">
							<input class="form-control" type="text" name="colaborador_nombres" id="colaborador_nombres" placeholder="Ingrese su nombre(s)">
						</div>
						<div class="col-md-3">
							<input class="form-control" type="text" name="colaborador_apellido_paterno" id="colaborador_apellido_paterno" placeholder="Ingrese su apellido paterno">
						</div>
						<div class="col-md-3">
							<input class="form-control" type="text" name="colaborador_apellido_materno" id="colaborador_apellido_materno" placeholder="Ingrese su apellido materno">
						</div>
					</div>
					<div><br></div>
					<button type="button" name="data[password]" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario_localidad">
					<center><h4>¿A qué establecimiento estas yendo?</h4></center>
					<br>
					<div class="container">
						<div class="row">
							<div class="col-md-5"></div>
							<div class="col-md-7">
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="colaborador_localidad" id="colaborador_localidad-1" value="1">
									<label class="form-check-label" for="colaborador_localidad-1">LIMA</label>
									<br>
									<input class="form-check-input" type="radio" name="colaborador_localidad" id="colaborador_localidad-2" value="2">
									<label class="form-check-label" for="colaborador_localidad-2">PAITA</label>
									<br>
									<input class="form-check-input" type="radio" name="colaborador_localidad" id="colaborador_localidad-3" value="3">
									<label class="form-check-label" for="colaborador_localidad-3">SULLANA</label>
									<br>
									<input class="form-check-input" type="radio" name="colaborador_localidad" id="colaborador_localidad-4" value="4">
									<label class="form-check-label" for="colaborador_localidad-4">CHALACALA</label>
									<br>
									<label for="colaborador_localidad" class="error">Seleccione una localidad</label>
								</div>
							</div>
						</div>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<div class="form-group">
						<label for="exampleFormControlInput1">¿Cuál es tu temperatura corporal?</label>
						<input class="form-control" type="number" name="pregunta1" id="pregunta1">
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene tos, estornudo o dificultad para respirar?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta2" id="pregunta2-2" value="2">
						<label class="form-check-label" for="pregunta2-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta2" id="pregunta2-1" value="1">
						<label class="form-check-label" for="pregunta2-1">NO</label>
						<br>
						<label for="pregunta2" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene espectoracón o flema amarilla o verdosa?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta3" id="pregunta3-2" value="2">
						<label class="form-check-label" for="pregunta3-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta3" id="pregunta3-1" value="1">
						<label class="form-check-label" for="pregunta3-1">NO</label>
						<br>
						<label for="pregunta3" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene dolor de cabeza?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta4" id="pregunta4-2" value="2">
						<label class="form-check-label" for="pregunta4-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta4" id="pregunta4-1" value="1">
						<label class="form-check-label" for="pregunta4-1">NO</label>
						<br>
						<label for="pregunta4" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene congestión nasal?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta5" id="pregunta5-2" value="2">
						<label class="form-check-label" for="pregunta5-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta5" id="pregunta5-1" value="1">
						<label class="form-check-label" for="pregunta5-1">NO</label>
						<br>
						<label for="pregunta5" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene dolores musculares?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta6" id="pregunta6-2" value="2">
						<label class="form-check-label" for="pregunta6-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta6" id="pregunta6-1" value="1">
						<label class="form-check-label" for="pregunta6-1">NO</label>
						<br>
						<label for="pregunta6" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene dolor de garganta?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta7" id="pregunta7-2" value="2">
						<label class="form-check-label" for="pregunta7-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta7" id="pregunta7-1" value="1">
						<label class="form-check-label" for="pregunta7-1">NO</label>
						<br>
						<label for="pregunta7" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene diarrea(heces líquidas)?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta8" id="pregunta8-2" value="2">
						<label class="form-check-label" for="pregunta8-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta8" id="pregunta8-1" value="1">
						<label class="form-check-label" for="pregunta8-1">NO</label>
						<br>
						<label for="pregunta8" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene problemas con el gusto(sabores)?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta9" id="pregunta9-2" value="2">
						<label class="form-check-label" for="pregunta9-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta9" id="pregunta9-1" value="1">
						<label class="form-check-label" for="pregunta9-1">NO</label>
						<br>
						<label for="pregunta9" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene problemas con el olfato(olores)?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta10" id="pregunta10-2" value="2">
						<label class="form-check-label" for="pregunta10-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta10" id="pregunta10-1" value="1">
						<label class="form-check-label" for="pregunta10-1">NO</label>
						<br>
						<label for="pregunta10" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene malestar general?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta11" id="pregunta11-2" value="2">
						<label class="form-check-label" for="pregunta11-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta11" id="pregunta11-1" value="1">
						<label class="form-check-label" for="pregunta11-1">NO</label>
						<br>
						<label for="pregunta11" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene náuseas o vómito?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta12" id="pregunta12-2" value="2">
						<label class="form-check-label" for="pregunta12-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta12" id="pregunta12-1" value="1">
						<label class="form-check-label" for="pregunta12-1">NO</label>
						<br>
						<label for="pregunta12" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset class="bloque_formulario">
					<h4>¿Tiene sensación de mareo, desmayo o debilidad?</h4>
					<br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="pregunta13" id="pregunta13-2" value="2">
						<label class="form-check-label" for="pregunta13-2">SI</label>
						<label style="width: 50%;"></label>
						<input class="form-check-input" type="radio" name="pregunta13" id="pregunta13-1" value="1">
						<label class="form-check-label" for="pregunta13-1">NO</label>
						<br>
						<label for="pregunta13" class="error">Seleccione una opción</label>
					</div>
					<br>
					<button type="button" name="previous" class="previous btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-left"></i> Anterior</button>
					<button type="button" name="next" class="next btn btn-primary btn-lg btn-block"><i class="fa fa-arrow-right right"></i>Siguiente</button>
				</fieldset>
				<fieldset>
					<h4>VISTA PREVIA ENCUESTA</h4>
					<br>
					<div class="container" style="text-align: center;">
						<div class="row">
							<div class="col-md-6">
								<p><small><strong>LOCALIDAD:</strong></small></p>
								<p id="campo_localidad"></p>
							</div>
							<div class="col-md-6">
								<p><small><strong>DOCUMENTO DE IDENTIDAD:</strong></small></p>
								<p id="campo_doc_identidad"></p>
							</div>
							<div class="col-md-4">
								<p><small><strong>NOMBRES:</strong></small></p>
								<p id="campo_nombres"></p>
							</div>
							<div class="col-md-4">
								<p><small><strong>APELLIDO PATERNO:</strong></small></p>
								<p id="campo_apellido_paterno"></p>
							</div>
							<div class="col-md-4">
								<p><small><strong>APELLIDO MATERNO:</strong></small></p>
								<p id="campo_apellido_materno"></p>
							</div>
						</div>
					</div>
					<br>
					<div>
						<table class="table">
							<thead>
								<tr>
									<th scope="col">Nº</th>
									<th scope="col">Pregunta</th>
									<th scope="col">Respuesta</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th width="10%">1</th>
									<td width="80%">¿Cuál es tu temperatura corporal?</td>
									<td width="10%" id="respuesta1">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">2</th>
									<td width="80%">¿Tiene tos, estornudo o dificultad para respirar?</td>
									<td width="10%" id="respuesta2">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">3</th>
									<td width="80%">¿Tiene espectoracón o flema amarilla o verdosa?</td>
									<td width="10%" id="respuesta3">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">4</th>
									<td width="80%">¿Tiene dolor de cabeza?</td>
									<td width="10%" id="respuesta4">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">5</th>
									<td width="80%">¿Tiene congestión nasal?</td>
									<td width="10%" id="respuesta5">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">6</th>
									<td width="80%">¿Tiene dolores musculares?</td>
									<td width="10%" id="respuesta6">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">7</th>
									<td width="80%">¿Tiene dolor de garganta?</td>
									<td width="10%" id="respuesta7">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">8</th>
									<td width="80%">¿Tiene diarrea(heces líquidas)?</td>
									<td width="10%" id="respuesta8">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">9</th>
									<td width="80%">¿Tiene problemas con el gusto(sabores)?</td>
									<td width="10%" id="respuesta9">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">10</th>
									<td width="80%">¿Tiene problemas con el olfato(olores)?</td>
									<td width="10%" id="respuesta10">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">11</th>
									<td width="80%">¿Tiene malestar general?</td>
									<td width="10%" id="respuesta11">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">12</th>
									<td width="80%">¿Tiene náuseas o vómito?</td>
									<td width="10%" id="respuesta12">PENDIENTE</td>
								</tr>
								<tr>
									<th width="10%">13</th>
									<td width="80%">¿Tiene sensación de mareo, desmayo o debilidad?</td>
									<td width="10%" id="respuesta13">PENDIENTE</td>
								</tr>
							</tbody>
						</table>
						<div class="form-group" style="text-align: center;">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="check_terminos" id="check_terminos" value="1">
								<label class="form-check-label" for="check_terminos">
									Acepto términos y condiciones
								</label>
								<div class="invalid-feedback">
									<button type="button" class="btn btn-link" data-toggle="modal" data-target="#exampleModal">Ver términos</button>
								</div>
							</div>
						</div>
					</div>
					<div style="text-align: center;">
						<button type="button" class="btn btn-danger btn-lg" id="btn_reiniciar">Reiniciar</button>
						<button type="button" class="btn btn-success btn-lg" id="btn_enviar_datos">Enviar datos</button>
					</div>
				</fieldset>
			</form>
			<div id="contenido_enviar_datos" style="display: none;">
				<div class="container">
					<p align="center">
						¡¡Gracias por participar en la encuesta, ya puede cerrar el navegador!!
					</p>
					<hr>
					<center>
						<h4 style="display: none;" id="mensaje_riesgo">
						Según la información que llenó en el formulario, usted es una persona de riesgo. Favor de acercarse al tópico. Gracias.
						</h4>
						<h4 style="display: none; color: red;" id="mensaje_covid">
							Estás presentando sintomas de Covid-19 y no estas en condiciones para trabajar. Por favor, acude a un centro medico lo mas pronto posible.
						</h4>
					</center>
				</div>
			</div>
			<!-- Modal términos y condiciones -->
			<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Ver términos y condiciones</h5>
						</div>
						<div class="modal-body">
							<p align="justify">
								Todos los datos expresados en esta ficha, constituyen declaración jurada de mi  parte. He sido informado que de omitir o falsear 
								información puedo perjudicar la salud de mis compañeros y la mia propia, lo cual constituye una “Falta Grave” a la salud publica , asumo las consecuencias.
							</p>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>

			<!-- Modal enviar datos -->
			<!--
			<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-body">
							<p align="center">
								¡¡Gracias por participar en la encuesta!!
							</p>
							<h4 style="display: none;" id="mensaje_riesgo">
								Según la información que llenó en el formulario, usted es una persona de riesgo. Favor de acercarse al tópico. Gracias.
							</h4>
							<h4 style="display: none; color: red;" id="mensaje_covid">
								Estás presentando sintomas de Covid-19 y no estas en condiciones para trabajar. Por favor, acude a un centro medico lo mas pronto posible.
							</h4>
						</div>
					</div>
				</div>
			</div>-->
			<hr>
		</div>

		<script type="text/javascript" src="/be/tooltipster/jquery.tooltipster.min.js"></script>
		<script type="text/javascript" src="/be/js/app_encuesta.js"></script>
		<script type="text/javascript" src="/be/js/LAB.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/jquery.validate.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/additional-methods.min.js"></script>
	</body>
</html>