<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html dir="ltr" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ constant('APP_TITTLE') }}</title>
</head>
<body>
	<table style="max-width: 600px;">
		<tbody>
			<tr>
				<td align="center">
					<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/empresas/new_freezing.png" alt="" style="margin: 0px 20px; width: 70px;">
					<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/empresas/new_farms.png" alt="" style="margin: 0px 20px; width: 100px;">
					<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/empresas/new_maishi.png" alt="" style="margin: 0px 20px; width: 60px;">
					<img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/empresas/new_marcampo.png" alt="" style="margin: 0px 20px; margin-bottom: -10px; width: 50px;">
				</td>
			</tr>
			<tr class="card">
				<td>
					<table width="100%">
						<tbody>
							<tr align="center">
								<td style="background: rgba(255, 255, 255, 0.331);border-top-left-radius: 10px; border-top-right-radius: 10px;padding: 10px;"><b>Nuevo Permiso Ingresado</b></td>
							</tr>
							<tr>
								<table style="padding: 20px; background: rgba(255, 255, 255, 0.331);" border="0" cellspacing="0" cellpadding="4">
									<tbody>
										<tr>
											<td colspan="4" style="font-size: 13px;"> Hola, {{ para }}: <br><br> Te notificamos sobre el ingreso de un nuevo permiso realizado en el <b>Sistema Web-ERP</b>.<br> A continuaci&oacute;n te detallamos los datos del permiso. </td>
										</tr>
										<tr valign="middle" style="font-size: 13px;">                                          
											<td colspan="2">
												<b>Incidencia Nro.: 99999</b>
											</td>
											<td align="right" colspan="2">
												<b>Estado: Ingresado</b>
											</td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
											<td colspan="2" align="left" style="padding-left: 40px;"><b>Registrado por:</b></td>
											<td colspan="2" align="left" style="padding-left: 80px;"><b>Tipo Permiso:</b></td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;">
											<td colspan="2" align="left" style="padding-left: 40px;">{{ rsPermiso['prs_persona'] }}</td>
											<td colspan="2" align="left" style="padding-left: 80px;">{{ rsPermiso['tpe_nombre'] }}</td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
											<td colspan="2" align="left" style="padding-left: 40px;"><b>Inicio</b></td>
											<td colspan="2" align="left" style="padding-left: 80px;"><b>Final</b></td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;">
											<td colspan="2" align="left" style="padding-left: 40px;">{{ rsPermiso['pep_fecha_inicio_texto'] }} <br> {{ rsPermiso['pep_hora_inicio_texto'] }}</td>
											<td colspan="2" align="left" style="padding-left: 80px;">{{ rsPermiso['pep_fecha_fin_texto'] }}<br> {{ rsPermiso['pep_hora_fin_texto'] }}</td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
											<td colspan="2" align="left" style="padding-left: 40px;"><b>Realizado el:</b></td>
											<td colspan="2" align="left" style="padding-left: 80px;"><b>Adjunto:</b></td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;">
											<td colspan="2" align="left" style="padding-left: 40px;">{{ rsPermiso['pep_fecha_updated_'] }}</td>
											<td colspan="2" align="left" style="padding-left: 80px;">---</td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
											<td colspan="2" align="left" style="padding-left: 40px;"><b>Motivo:</b></td>
											<td colspan="2" align="left" style="padding-left: 80px;"></td>
										</tr>
										<tr align="center" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;">
											<td colspan="4" align="left" style="padding-left: 40px;">{{ rsPermiso['pep_motivo'] }}</td>
										</tr>
										<tr>
											<td colspan="4" style="font-size: 13px;">
												<b>&iquest;Necesita ver el permiso?</b><br>
												Revisa ahora el permiso haciendo <a href="{{ link }}" style="text-decoration:none;color:#4285f4" target="_blank" data-saferedirecturl="">Enviar</a>.
												<br><br>
												No puedes visualizarlo? Si la ruta que hemos colocado no abre o esta roto prueba copiando el siguiente v&iacute;nculo en el navegador que este usando.<br>
												<span style="text-decoration:none;color:#4285f4"><a>{{ link }}</a></span>
											</td>
										</tr>
										<tr>
											<td colspan="4" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:13px;color:#6c6969;line-height:1.5;padding-top:28px">
												Equipo de Sistemas
											</td>
										</tr>
										<tr>
											<td colspan="4" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#b9b9b9;line-height:1.5">
												*Este correo electr&oacute;nico no admite respuestas.
											</td>
										</tr>
										<tr>
											<td colspan="4" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#b9b9b9;line-height:1.5">
												*Para hacernos llegar tus comentarios sobre esta alerta envienos un correo a <a href="#"  style="text-decoration:none;color:#4285f4" target="_blank">elmercastaneda@pacificfreezing.com</a>.<br>
											</td>
										</tr>
									</tbody>
								</table>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
		</tbody>
	</table>
</body>
<style>

:root {
  font-size: 20px;
background: rgb(238,174,202);
background: radial-gradient(circle, rgba(238,174,202,1) 0%, rgba(148,187,233,1) 100%);
}

*,
*:before,
*:after {
  box-sizing: border-box;
}

p {
  margin: 0;
}

p:not(:last-child) {
  margin-bottom: 1.5em;
}

body {
  font: 1em/1.618 Inter, sans-serif;

  display: flex;
  align-items: center;
  justify-content: center;
  
  min-height: 100vh;
  padding: 10px;
  margin: 0;
  
  color: #224;
  background:
    url(https://source.unsplash.com/E8Ufcyxz514/2400x1823)
    center / cover no-repeat fixed;
}

.card {
  min-height: 200px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  width: 100%;
  height: 100%;

  border: 0px solid rgba(255, 255, 255, .25);
  border-radius: 10px;
  background-color: rgba(255, 255, 255, 0.474);
  box-shadow: 10px 10px 10px 2px rgba(0, 0, 0, 0.25);

  backdrop-filter: blur(15px);
}

.card-footer {
  font-size: 0.65em;
  color: #446;
}


    
</style>

</html>