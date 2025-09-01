$(document).ready(function(){

	var current = 1, current_step, next_step, steps;

	steps = $("fieldset").length;

	$(".next").click(function(){

		var form = $("#regiration_form");

		form.validate({
			rules: {
				colaborador_doc_identidad: {
					required: true
				},
				colaborador_nombres: {
					required: true
				},
				colaborador_apellido_paterno: {
					required: true
				},
				colaborador_apellido_materno: {
					required: true
				},
				colaborador_localidad: {
					required: true
				},
				pregunta1: {
					required: true
				},
				pregunta2: {
					required: true
				},
				pregunta3: {
					required: true
				},
				pregunta4: {
					required: true
				},
				pregunta5: {
					required: true
				},
				pregunta6: {
					required: true
				},
				pregunta7: {
					required: true
				},
				pregunta8: {
					required: true
				},
				pregunta9: {
					required: true
				},
				pregunta10: {
					required: true
				},
				pregunta11: {
					required: true
				},
				pregunta12: {
					required: true
				},
				pregunta13: {
					required: true
				},
				pregunta13: {
					required: true
				}
			},
			messages: {
				colaborador_doc_identidad: {
					required: "Ingrese documento identidad"
				},
				colaborador_nombres: {
					required: "Ingrese nombres"
				},
				colaborador_apellido_paterno: {
					required: "Ingrese apellino paterno"
				},
				colaborador_apellido_materno: {
					required: "Ingrese apellido materno"
				},
				colaborador_localidad: {
					required: "Escoja una localidad"
				},
				pregunta1: {
					required: "Ingrese la temperatura"
				},
				pregunta2: {
					required: "Escoja una opción"
				},
				pregunta3: {
					required: "Escoja una opción"
				},
				pregunta4: {
					required: "Escoja una opción"
				},
				pregunta5: {
					required: "Escoja una opción"
				},
				pregunta6: {
					required: "Escoja una opción"
				},
				pregunta7: {
					required: "Escoja una opción"
				},
				pregunta8: {
					required: "Escoja una opción"
				},
				pregunta9: {
					required: "Escoja una opción"
				},
				pregunta10: {
					required: "Escoja una opción"
				},
				pregunta11: {
					required: "Escoja una opción"
				},
				pregunta12: {
					required: "Escoja una opción"
				},
				pregunta13: {
					required: "Escoja una opción"
				}
			}
		});

		if (form.valid() == true)
		{
			current_step = $(this).parent();
			next_step = $(this).parent().next();
			next_step.show();
			current_step.hide();
			setProgressBar(++current);
		}
	});

	$(".previous").click(function(){
		current_step = $(this).parent();
		next_step = $(this).parent().prev();
		next_step.show();
		current_step.hide();
		setProgressBar(--current);
	});

	setProgressBar(current);

	// Change progress bar action
	function setProgressBar(curStep){
		var percent = parseFloat(100 / steps) * curStep;
		percent = percent.toFixed();
		$(".progress-bar")
			.css("width",percent+"%")
			.html(percent+"%");		
	}

	$("#colaborador_doc_identidad").keyup(function() {
		var _colaborador_doc_identidad = $('#colaborador_doc_identidad').val();
		$("#campo_doc_identidad").html(_colaborador_doc_identidad);
	});

	$("#colaborador_nombres").keyup(function() {
		var _colaborador_nombres = $('#colaborador_nombres').val();
		$("#campo_nombres").html(_colaborador_nombres);
	});

	$("#colaborador_apellido_paterno").keyup(function() {
		var _colaborador_apellido_paterno = $('#colaborador_apellido_paterno').val();
		$("#campo_apellido_paterno").html(_colaborador_apellido_paterno);
	});

	$("#colaborador_apellido_materno").keyup(function() {
		var _colaborador_apellido_materno = $('#colaborador_apellido_materno').val();
		$("#campo_apellido_materno").html(_colaborador_apellido_materno);
	});

	$("#pregunta1").keyup(function() {
		var _pregunta1 = $('#pregunta1').val();
		$("#respuesta1").html(_pregunta1);
	});

	$('input[name="colaborador_localidad"]').click(function(e){
		var _localidad = $(this).val();

		if(_localidad == 1)
		{
			$("#campo_localidad").html('LIMA');
		}
		else if(_localidad == 2)
		{
			$("#campo_localidad").html('PAITA');
		}
		else if(_localidad == 3)
		{
			$("#campo_localidad").html('SULLANA');
		}
		else
		{
			$("#campo_localidad").html('CHALACALA');
		}
    });

	$('input[name="pregunta2"]').click(function(e){
		var _pregunta2 = $(this).val();

		if(_pregunta2 == 2)
		{
			$("#respuesta2").html('SI');
		}
		else
		{
			$("#respuesta2").html('NO');
		}
    });

	$('input[name="pregunta3"]').click(function(e){
		var _pregunta3 = $(this).val();

		if(_pregunta3 == 2)
		{
			$("#respuesta3").html('SI');
		}
		else
		{
			$("#respuesta3").html('NO');
		}
    });

	$('input[name="pregunta4"]').click(function(e){
		var _pregunta4 = $(this).val();

		if(_pregunta4 == 2)
		{
			$("#respuesta4").html('SI');
		}
		else
		{
			$("#respuesta4").html('NO');
		}
    });

	$('input[name="pregunta5"]').click(function(e){
		var _pregunta5 = $(this).val();

		if(_pregunta5 == 2)
		{
			$("#respuesta5").html('SI');
		}
		else
		{
			$("#respuesta5").html('NO');
		}
    });

	$('input[name="pregunta6"]').click(function(e){
		var _pregunta6 = $(this).val();

		if(_pregunta6 == 2)
		{
			$("#respuesta6").html('SI');
		}
		else
		{
			$("#respuesta6").html('NO');
		}
    });

	$('input[name="pregunta7"]').click(function(e){
		var _pregunta7 = $(this).val();

		if(_pregunta7 == 2)
		{
			$("#respuesta7").html('SI');
		}
		else
		{
			$("#respuesta7").html('NO');
		}
    });

	$('input[name="pregunta8"]').click(function(e){
		var _pregunta8 = $(this).val();

		if(_pregunta8 == 2)
		{
			$("#respuesta8").html('SI');
		}
		else
		{
			$("#respuesta8").html('NO');
		}
    });

	$('input[name="pregunta9"]').click(function(e){
		var _pregunta9 = $(this).val();

		if(_pregunta9 == 2)
		{
			$("#respuesta9").html('SI');
		}
		else
		{
			$("#respuesta9").html('NO');
		}
    });

	$('input[name="pregunta10"]').click(function(e){
		var _pregunta10 = $(this).val();

		if(_pregunta10 == 2)
		{
			$("#respuesta10").html('SI');
		}
		else
		{
			$("#respuesta10").html('NO');
		}
    });

	$('input[name="pregunta11"]').click(function(e){
		var _pregunta11 = $(this).val();

		if(_pregunta11 == 2)
		{
			$("#respuesta11").html('SI');
		}
		else
		{
			$("#respuesta11").html('NO');
		}
    });

	$('input[name="pregunta12"]').click(function(e){
		var _pregunta12 = $(this).val();

		if(_pregunta12 == 2)
		{
			$("#respuesta12").html('SI');
		}
		else
		{
			$("#respuesta12").html('NO');
		}
    });

	$('input[name="pregunta13"]').click(function(e){
		var _pregunta13 = $(this).val();

		if(_pregunta13 == 2)
		{
			$("#respuesta13").html('SI');
		}
		else
		{
			$("#respuesta13").html('NO');
		}
    });

	$('#btn_enviar_datos').click(function(e){
		e.preventDefault();

		var check_terminos = $('input:checkbox[name=check_terminos]:checked').val();

		if(check_terminos === undefined)
		{
			alert("Debe aceptar los términos y condiciones");
		}
		else
		{
			var url = "/Encuestas/wsg/procesos-registro-encuesta/guardar-encuesta";

			$.ajax({
				type: "POST",
				url: url,
				data: $("#regiration_form").serialize(),
				success: function(data)
				{
					if(data.status == 1)
					{
						alert("Hay errores");
					}
					else
					{
						if(data.estado == 1) // en riesgo
						{
							$("#mensaje_riesgo").fadeIn();
						}

						if(data.mensaje_covid == 1)
						{
							$("#mensaje_covid").fadeIn();
						}

						$("#regiration_form").fadeOut();
						$("#contenido_enviar_datos").fadeIn();
						//$("#exampleModal2").modal("show");
					}
					
				}
			});
		}
    });

	$('#btn_reiniciar').click(function(){
		location.reload();
    });
   
	/*$('#btn_colaborador_sin_encontrar').click(function(){
		//$('#datos_adicionales').fadeIn();
		$('#datos_adicionales').toggle();
	});*/
	/*$("#btn_cerrar_pestana").click(function() {
		window.close();
	});*/
});