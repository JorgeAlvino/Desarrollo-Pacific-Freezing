<html>
<link rel="stylesheet" href="/fotocheck/css/fotocheck.css?{{ randomString }}" />
<body>
<div style="width: 100%;">
	{% for rsTarjeta in rsTarjetasAsistencia %}
	<div style="float:left; padding: 5px;">
		{{ rsTarjeta['tarjeta_asistencia_html'] }}
	</div>
	{% endfor %}
</div>
</body>
<html>