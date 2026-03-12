<div style="width: 100%; background: white; height: 100%;">
	<div class="ui top attached tabular menu" id="menuTotal">
		<a class="item violet" data-tab="gestion"><i class="mobile alternate icon"></i>&nbsp;Gestion</a>
		<a class="item right violet disabled" data-tab="duda"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>
	<div class="ui bottom attached tab segment" data-tab="gestion" style="height: calc(100%);">
		<h3 class="ui block header">
			<i class="mobile alternate icon"></i>
			Panel de Gestión
		</h3>
		
		<!--<button id="btnmap">map</button>-->
		
		<div class="ui stackable two column grid">
			<div class="column">
				
				<div class="ui teal fluid link card">
					<div class="content" style="max-width: 100%;">
						
						<div class="description">
							
							<div class="ui basic segment">
								<div class="ui fluid steps">
									<div class="ui inverted dimmer">
										<div class="ui active blue elastic loader"></div>
									</div>
										
									<div class="link step" onclick="AbrirCamara($(this));" id="stepCamara">
										<i class="ticket alternate icon"></i>
										<div class="content center aligned" style="width: 90%;">
											<div class="title"></div>
											<div class="description"><span class="ui teal text">Click aqui para escanear la tarjeta <i class="hand point up outline icon"></i></span></div>
										</div>
									</div>
								</div>
								
							</div>
							
							<!--<div id="map" style="height: 500px;"></div>-->
						</div>
					</div>
					
					<div class="extra content">
						<div class="center aligned author status">
							<span class="ui teal text"><i class="chevron up icon"></i> Ingresar la Tarjeta </span>
						</div>
					</div>
				</div>
					
				<div class="ui teal fluid link card disabled">
					<div class="content">
						<h5 class="ui header">
							<i class="sign in alternate icon"></i>
							<div class="content">
								Ingresar Datos
							</div>
						</h5>
							
						<div class="description">
							
							<input type="hidden" class="Obligatorio" id="tran_asis_id" value="" name="tran_asis_id" data-error="No se encuentra la ruta activa.">
								
							<div class="ui basic segment">
								
								<div class="ui fluid steps">
										
									<div class="step">
										<i class="tachometer alternate icon"></i>
										<div class="content center aligned" style="width: 90%;">
											<div class="title">
												<div class="ui mini fluid icon input">
													<i class="tachometer alternate icon"></i>
													<input type="text" class="Obligatorio" name="tran_asis_kilometraje_final" placeholder="Kilometraje" data-error="Ingrese el Kilometraje">
												</div>
											</div>
											<div class="description"><span class="ui teal text">Ingrese el kilometraje de la unidad <i class="caret square up outline icon"></i></span></div>
										</div>
									</div>
								</div>
								
							</div>
								
							<div class="ui basic segment">
									
								<div class="ui fluid steps">
									<div class="ui inverted dimmer">
										<div class="ui active blue elastic loader"></div>
									</div>
										
									<div class="link step" onclick="UbicacionActual($(this));" id="stepUbicacion">
										<i class="map marker alternate icon"></i>
										<div class="content center aligned" style="width: 90%;">
											<div class="title"></div>
											<div class="description"><span class="ui teal text">Click aqui para obtener la Ubicación Actual <i class="hand point up outline icon"></i></span></div>
											<input type="hidden" class="Obligatorio" name="tran_asis_localizacion_final" data-error="Ingrese su Ubicación">
										</div>
									</div>
								</div>
									
							</div>
								
							<div class="ui basic segment">
								<button class="ui green fluid right labeled icon button looping pulsating transition" onclick="ValidarRuta();">
									<i class="right arrow icon"></i>
									Completar Destino
								</button>
							</div>
						</div>
					</div>
				
					<div class="extra content">
						<div class="center aligned author status">
							<span class="ui teal text"><i class="chevron up icon"></i> Ingrese los datos</span>
						</div>
					</div>
				</div>
			</div>
				
			<div class="column">
					
				<div class="ui teal fluid link card disabled" >
					<div class="content">
						<h5 class="ui header">
							<i class="list icon"></i>
							<div class="content">
								Datos de la Ruta
							</div>
						</h5>
						<div class="description">
							
							<div class="ui fluid steps" >
								<div class="ui inverted dimmer">
									<div class="ui active blue elastic loader"></div>
								</div>
								
								<div class="link step" onclick="GPS($(this));" id="stepGPS">
									<i class="broadcast tower icon"></i>
									<div class="content center aligned" style="width: 90%;">
										<div class="title"></div>
										<div class="description"><span class="ui teal text">Click aqui para enviar ubicación en tiempo real <i class="hand point up outline icon"></i></span></div>
									</div>
								</div>
							</div>
								
							<div class="ui fluid tini steps">
								<div class="step">
									<i class="user icon"></i>
									<div class="content center aligned">
										<div class="title" id="tran_con_nombres">---</div>
										<div class="description" id="tran_con_num_licencia">---</div>
									</div>
								</div>
							</div>
								
							<div class="ui fluid tini steps">
								<div class="step">
									<i class="truck icon"></i>
									<div class="content center aligned">
										<div class="title" id="tran_uni_placa">---</div>
										<div class="description" id="tran_tip_name">---</div>
									</div>
								</div>
							</div>
								
							<div class="ui fluid tini steps">
								<div class="step">
									<i class="clipboard outline icon"></i>
									<div class="content center aligned">
										<div class="title" id="tran_act_name">---</div>
										<div class="description"></div>
									</div>
								</div>
							</div>
							
							<div class="ui threaded comments" style="max-width: 100%;">
								<div class="comment" id="RutaOrigen">
									<div class="content">
										<div class="ui fluid steps">
											<div class="fluid active step">
												<i class="map marker icon"></i>
												<div class="content">
													<div class="title" id="tran_asis__tran_rut_id__origen">---</div>
													<div class="description">Punto Inicial</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="comment" id="" style="position: unset;">
									<div class="comments" style="box-shadow: -3px 0 0 rgba(0, 156, 255, 1)">
										<div class="comment">
											<div class="content">
												<div class="ui fluid steps">
													<div class="step">
														<div class="ui active inline loader"></div>
														<div class="content" style="width: 90%;">
															<div class="description">
																<form class="ui form">
																	<div class="field">
																		<label>Tiempo Transcurrido:</label>
																		<div class="ui calendar">
																			<div class="ui fluid input icon">
																				<i class="time icon"></i>
																				<input class="" value="" id="reloj" name="tiempo" type="text" placeholder="Tiempo" data-error="Ingrese Tiempo Promedio" readonly>
																			</div>
																		</div>
																	</div>
																</form>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="content">
										<div class="ui fluid steps">
											<div class="step">
												<i class="map marker alternate icon"></i>
												<div class="content">
													<div class="title" id="tran_asis__tran_rut_id__destino">---</div>
													<div class="description">Nuevo Destino</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
					
					<div class="extra content">
						<div class="center aligned author status">
							<span class="ui teal text"><i class="chevron up icon"></i> Datos de la Ruta </span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="ui bottom attached tab segment" data-tab="duda" style="height: calc(100% - 15%);">
		<h1>Dudas</h1>
	</div>
</div>


<div class="ui basic inverted modal" id="modalVideo">
	<div class="ui dimmer">
		<div class="ui active blue elastic text loader">Cargando...</div>
	</div>
	<i class="close icon"></i>
	<div class="header"><small>Capturar bien la tarjeta para un mejor escaneo.</small></div>
	<div class="content">
		<div id="camara" style="width: 100%;"></div>
	</div>
</div>

<div class="ui basic modal" id="ModalAccion" style="text-align: center;">
	<h2 class="ui icon header">
		<i class="exclamation triangle icon yellow"></i>
		<div class="content">
			Completar Destino
		</div>
	</h2>
	<div class="content">
		Este registro se debe de hacer cuando se encuentra en el punto de destino, desea continuar?
	</div>
	<div class="actions">
		<div class="ui positive ok inverted button">
			<i class="checkmark icon"></i>
			Continuar
		</div>
		<div class="ui red cancel inverted button">
			<i class="times icon"></i>
			cancelar
		</div>
	</div>
</div>

<div class="ui basic modal" id="ModalEmpezarRuta" style="text-align: center;">
	<h2 class="ui icon header">
		<i class="exclamation triangle icon yellow"></i>
		<div class="content">
			Iniciar Ruta
		</div>
	</h2>
	<div class="content">
		La ruta se encuentra en espera..., Desea iniciar la ruta?
	</div>
	<div class="actions">
		<div class="ui positive ok inverted button">
			<i class="checkmark icon"></i>
			Iniciar
		</div>
		<div class="ui red cancel inverted button">
			<i class="times icon"></i>
			cancelar
		</div>
	</div>
</div>

<div class="ui basic modal" id="modalAlert">
	<h1 class="ui huge icon header">
		<i class="check icon green" style="font-size: 500px;"></i>
		<br>
		<div class="content titulo" style="font-size: 40px; font-stretch: expanded;">
			---
		</div>
	</h1>
	<div class="content aligned center detalles">
		<p>...</p>
	</div>
</div>

<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuS80ghnjYzHM1saEb2eVGB689FXo29n0&callback=iniciarMap&v=weekly&libraries=marker" defer ></script>-->




<!--<script
src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuS80ghnjYzHM1saEb2eVGB689FXo29n0&callback=initMap&v=weekly&libraries=marker"
defer
></script>
-->

<script type="text/javascript" charset="utf-8">


		var lector = false;
		var timer;
		var gps;

/*		let map;
		
		let marker;
		
		async function initMap(_coords) {
		  //@ts-ignore
		  const { Map } = await google.maps.importLibrary("maps");
		  
		  navigator.geolocation.getCurrentPosition((point) => {
		  	
		  	const position = (_coords) ? _coords : { lat: point.coords.latitude, lng: point.coords.longitude };
		  	
		  	 //const position = { lat: -9.096759, lng: -78.565580 };

			   map = new google.maps.Map(document.getElementById("map"),  {
			    zoom: 17,
			    center: position,
			    mapId: "DEMO_MAP_ID", // Map ID is required for advanced markers.
			  });
			
			    // The advanced marker, positioned at Uluru
			    marker = new google.maps.marker.AdvancedMarkerElement({
			        map: map,
			        position: position,
			        title: 'Uluru',
			        
			    });
			    
			    const geocoder = new google.maps.Geocoder();
			    
			    geocoder.geocode({ location: position }, function(results, status) {
				    if (status === "OK") {
				        // Dirección correspondiente a las coordenadas
				        const direccion = results[0];
				        console.log("Dirección:", direccion);
				    } else {
				        console.error("Error en la geocodificación inversa:", status);
				    }
				});
			      
		  }, (error) => {
		  	
		  	console.log('error');
		  	
		  }, {
		  	enableHighAccuracy: true,
		  	timeout: 1000,
		  	maximumAge: 0,
		
		  });
		    
		  
		}
		
		initMap();
		
		$("#btnmap").click(function(e){
			
			marker.setMap(null);
			
			map.setCenter({lat: -9.095498 , lng: -78.567163});
			
			marker = new google.maps.marker.AdvancedMarkerElement({
				        map,
				        position: {lat: -9.095498 , lng: -78.567163},
				        title: 'Bus',
				    });
			
			 //const response = await geocoder.geocode('Chimbote');
			 console.log(response);
		  	
			
			//initMap({lat: -9.095498, lng: -78.567163});
			
			console.log(marker);
		    
		    if(navigator.geolocation){
			
				navigator.geolocation.watchPosition((point) => {
					console.log(point);
					
					
					const newPosition = new google.maps.LatLng(point.coords.latitude , point.coords.longitude);
					
					console.log(newPosition);
        
				        // Establecer las nuevas coordenadas para el marcador
				        //marker.getPosition(newPosition);
				
				        // Centrar el mapa en las nuevas coordenadas si es necesario
				    map.setCenter(newPosition);
					
					marker.setMap(null);
					
					marker = new google.maps.marker.AdvancedMarkerElement({
				        map,
				        position: {lat: point.coords.latitude , lng: point.coords.longitude},
				        title: 'Bus',
				    });
					
					$('#coordsmap').text(point.coords.latitude+ ' | ' + point.coords.longitude);
					
					//$('input[name="tran_gest__tar_tan_codigo"]').closest('.segment').append('<iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3939.6314454850494!2d'+point.coords.longitude+'!3d'+point.coords.latitude+'!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zOcKwMDUnNTAuMyJTIDc4wrAzMyc1NC4yIlc!5e0!3m2!1ses-419!2spe!4v1715738006196!5m2!1ses-419!2spe" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');
					
					
				}, (error) => {
					
					console.log('error');
					
				}, {
					enableHighAccuracy: true,
					timeout: 1000,
					maximumAge: 0,
				});
				
			}else{
				
				alert('no puedes tener geo');
			}
			
		});
*/

	

	var startPage = function() {
		
		// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
		$("#Session_Modulo").text('<?= $SessionModulo ?>');
		
		console.log('star');
		
		BuscarRuta($("#stepCamara .title").text());
		
		//CargarLector($("#stepCamara"));
		
		ValidacionNumerico({ input: $("input[name='tran_asis_kilometraje_final']"), max: 6});
		
		//$('.ui.steps').dimmer('show');
		
		/*$("#btnmap").click(function(e){
			$('iframe').attr('src', 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3939.6314454850494!2d-9.095498!3d-78.567163!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zOcKwMDUnNTAuMyJTIDc4wrAzMyc1NC4yIlc!5e0!3m2!1ses-419!2spe!4v1715738006196!5m2!1ses-419!2spe');
		});*/
		
		/*if(navigator.geolocation){
			
			navigator.geolocation.watchPosition((point) => {
				console.log(point);
				
				$('#coordsmap').text(point.coords.latitude+ ' | ' + point.coords.longitude);
				
				//$('input[name="tran_gest__tar_tan_codigo"]').closest('.segment').append('<iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3939.6314454850494!2d'+point.coords.longitude+'!3d'+point.coords.latitude+'!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zOcKwMDUnNTAuMyJTIDc4wrAzMyc1NC4yIlc!5e0!3m2!1ses-419!2spe!4v1715738006196!5m2!1ses-419!2spe" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');
				
				
			}, (error) => {
				
				console.log('error');
				
			}, {
				enableHighAccuracy: true,
				timeout: 1000,
				maximumAge: 0,
			});
			
		}else{
			
			alert('no puedes tener geo');
		}*/
		
		$('#menuTotal .item').tab({
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
			
			},
			cache: true
		});
		
	}
	
	function ValidarRuta(){
		
		let _datos = {};
		
		let errores = 0;
		
		$('input.Obligatorio').each(function(index){
			
			console.log($(this));
			
			if($(this).val() == ''){
				
				$(this).closest('.step').transition({
					animation: 'glow',
					 duration  : 5000,
					allowRepeats: true
				});
			
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: $(this).data('error'),
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				errores++;
				
				return false;
			}
			
			_datos[$(this).attr("name")] = $(this).val();	
			
		});
		
		return (errores == 0) ? CompletarRuta(_datos) : false;
		
	}
	
	function CompletarRuta(_datos){
		
		$("#ModalAccion").modal({
			closable: false,
			allowMultiple: true,
			onApprove: function(){
				
				$.ajax({
					method: 'POST',
					url: '/transportes/wsg/procesos-ruta/completar-ruta',
					data: {datos: JSON.stringify(_datos)}
				}).done(function(jsn){
					
					if(jsn.status == 1){
				
						$.toast({
							position: 'bottom attached',
							class: 'error',
							message: jsn.error,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
					}
					
					if(jsn.status == 2){
				
						$.toast({
							position: 'bottom attached',
							class: 'success',
							message: jsn.success,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("input").val('');
						$("#stepUbicacion").removeClass('completed');
						$("#stepUbicacion .title").text('');
						$("#stepUbicacion .description").html('<span class="ui teal text">Click aqui para obtener la Ubicación Actual <i class="hand point up outline icon"></i></span>');
						
						if(!jsn.complete){
							BuscarRuta(jsn.codigo);
						}else{
							
							if(typeof timer == 'object'){
								timer.stop();
							}
						}
						
						
						
						$("#ModalAccion").modal('hide');
						
					}
					
				});
				
				return false;
			}
		}).modal('show');
		
		
	}
	
	function UbicacionActual(input){
		
		input.parent().dimmer('show');
		input.removeClass('completed');
		
		if(navigator.geolocation){
			
			navigator.geolocation.getCurrentPosition(
				(point) => {
					
					const geocoder = new google.maps.Geocoder();
					
					geocoder.geocode({ location: { lat: point.coords.latitude, lng: point.coords.longitude } }, function(results, status) {
						
						if (status === "OK") {
							
							input.find('.title').text(results[0].formatted_address);
							input.find('.description').text('lat: '+point.coords.latitude+ ' | lng: ' + point.coords.longitude);
							input.find('input').val(point.coords.latitude+ '|' + point.coords.longitude);
							input.parent().dimmer('hide');
							input.addClass('completed');
							
						} else {
							
							input.find('.title').text('Ubicación: Desconocido');
							input.find('.description').text('lat: '+point.coords.latitude+ ' | lng: ' + point.coords.longitude);
							input.find('input').val(point.coords.latitude+ '|' + point.coords.longitude);
							
						}
						
					});
					
				},
				(error) => {
					
					$.toast({
						position: 'bottom attached',
						class: 'warning',
						message: 'Hubo un error al procesar la Ubicación.',
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					input.parent().dimmer('hide');
				}, 
				{
					enableHighAccuracy: true,
					timeout: 1000,
					maximumAge: 0,
				});
			
		}else{
			
			$.toast({
				position: 'bottom attached',
				class: 'warning',
				message: 'No se tiene acceso a la ubicación del dispositivo.',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			input.parent().dimmer('hide');
			
		}
		
	}
	
	function AbrirCamara(input){
		
		input.parent().dimmer('show');
		input.removeClass('completed');
		
		$("#modalVideo").modal({
			closable: false,
			allowMultiple: true,
			onShow: function(){
				CargarLector(input);
				
				Quagga.onDetected(function (result) {
					let code = result.codeResult.code;
				
					console.log('code');
				
					input.find('.title').text(code);
					input.addClass('completed');
				
					$('#modalVideo').modal('hide');
				
				});
			},
			onHidden: function(){
				
				Quagga.stop(); // Iniciar el escaneo
				input.parent().dimmer('hide');
				$("#modalVideo").dimmer('hide');
				
				BuscarRuta(input.find('.title').text());
				
			}
			
		}).modal('show');
		
	}
	
	function CargarLector(input){
		
		$("#modalVideo").dimmer('show');
		
		Quagga.init({
				inputStream: {
					name: "Live",
					type: "LiveStream",
					target: document.querySelector('#camara'), // Elemento de video donde se mostrará la vista previa de la cámara
					constraints: {
						facingMode: "environment", // Utilizar cámara trasera
					},
				},
				decoder: {
					readers: ["code_128_reader"] // Tipos de códigos de barras a detectar
				}
			}, function (err) {
				if (err) {
					
					$('#modalVideo').modal('hide');
					
					$.toast({
						position: 'bottom attached',
						class: 'error',
						message: 'Error al iniciar Lector: Permiso denegado.',
						displayTime: 3000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					console.error('Error al iniciar Lector:', err);
					return;
				}
				
				$("#modalVideo").dimmer('hide');
				
				$.toast({
					position: 'bottom attached',
					class: 'success',
					message: 'Lector cargo correctamente.',
					displayTime: 3000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				console.log('Quagga iniciado correctamente');
				Quagga.start(); // Iniciar el escaneo
			});

	}
	
	function BuscarRuta(_cod){
		
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-ruta/buscar-ruta',
			data: { cod : _cod }
		}).done(function(jsn){
					
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$(".card").slice(1).addClass('disabled');
				
				LimpiarDatos();
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				
				$.each(jsn.gestion, function(index, element){
					
					$("#"+index).text(element);
					
				});
				
				if(jsn.asistencia){
					
					$.each(jsn.asistencia, function(index, element){
						
						$("#"+index).text(element);
						$("#"+index).val(element);
						
					});
					
					moment.locale('es');
					
					if(typeof timer == 'object'){
						
						timer.stop();
					}
					
					timer = moment.duration(1, "seconds").timer({loop: true}, function() {
						
						let diff = moment.duration(moment().diff(moment(jsn.asistencia.tran_asis_fecha_inicial)))._data;
						
						let string = '';
						string += (diff.days != 0) ? (diff.days == 1) ? diff.days+' dia  ' : diff.days+' dias  ' : '';
						string += (diff.hours != 0) ? (diff.hours <= 9) ? '0'+diff.hours+':' : diff.hours+':' : '00:';
						string += (diff.minutes != 0) ? (diff.minutes <= 9) ? '0'+diff.minutes+':' : diff.minutes+':' : '00:';
						string += (diff.seconds != 0) ? (diff.seconds <= 9) ? '0'+diff.seconds : diff.seconds  : '00';
						
						$("#reloj").val(string);
					});
					
				/*	moment.duration(5000).timer({ start: true }, function(){
						
						timer.stop();
						
					});
					
					moment.duration(10000).timer({ start: true }, function(){
						
						timer.start();
						
					});*/
					
				}else{
					
					$("#ModalEmpezarRuta").modal({
						closable: false,
						allowMultiple: true,
						onApprove: function(){
							
							if(navigator.geolocation){
								
								navigator.geolocation.getCurrentPosition(
									(point) => {
										
										$.ajax({
											method: 'POST',
											url: '/transportes/wsg/procesos-ruta/iniciar-ruta',
											data: { id: jsn.gestion.tran_gest_id, ubi: point.coords.latitude+ '|' + point.coords.longitude}
										}).done(function(jsn){
											
											if(jsn.status == 1){
							
												$.toast({
													position: 'bottom attached',
													class: 'error',
													message: jsn.error,
													displayTime: 5000,
													showProgress: 'bottom',
													classProgress: 'black'
												});
												
											}
											
											if(jsn.status == 2){
							
												$.toast({
													position: 'bottom attached',
													class: 'success',
													message: jsn.success,
													displayTime: 5000,
													showProgress: 'bottom',
													classProgress: 'black'
												});
												
												BuscarRuta(jsn.codigo);
												
												$("#ModalEmpezarRuta").modal('hide');
												
											}
											
											
										});
										
									},
									(error) => {
										
										$.toast({
											position: 'bottom attached',
											class: 'warning',
											message: 'Hubo un error al procesar la Ubicación.',
											displayTime: 5000,
											showProgress: 'bottom',
											classProgress: 'black'
										});
										
									}, 
									{
										enableHighAccuracy: true,
										timeout: 1000,
										maximumAge: 0,
									});
								
							}
							
							
							
							return false;
							
						}
					}).modal('show');
					
				}
				
				$('.card').removeClass('disabled');
			}
					
		});
		
		
	}
	
	function GPS(step){
		
		if($("input[name='tran_asis_id']").val() != ''){
			
			if(navigator.geolocation){
				
				if(gps == undefined){
					
					gps = navigator.geolocation.watchPosition((point) => {
						
						$.ajax({
							method: 'POST',
							url: '/transportes/wsg/procesos-ruta/registrar-seguimiento',
							data: { id: $("input[name='tran_asis_id']").val(), ubi: point.coords.latitude+ '|' + point.coords.longitude}
						}).done(function(jsn){
							
						});
					
					
					}, (error) => {
						
						console.log('error');
						
					}, {
						enableHighAccuracy: true,
						timeout: 1000,
						maximumAge: 0,
					});
					
					step.closest('.steps').addClass('looping pulsating transition green');
					step.find('.description').html('<span class="ui teal text">Enviando Ubicación GPS <i class="location arrow icon"></i></span>');
						
				}else{
					
					 navigator.geolocation.clearWatch(gps);
					 gps = undefined;
					 
					 step.closest('.steps').removeClass('looping pulsating transition green');
					 step.find('.description').html('<span class="ui teal text">Click aqui para enviar ubicación en tiempo real <i class="hand point up outline icon"></i></span>');
				}
				
			}else{
				
				alert('no puedes tener geo');
			}
			
		}else{
			
			$.toast({
				//position: 'bottom attached',
				class: 'warning',
				message: 'No se encuentra la ruta activa.',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
		}
		
	}
	
	function LimpiarDatos(){
		
		$("input[name='tran_asis_kilometraje_final']").val('');
		$("input[name='tran_asis_id']").val('');
		
		$("#stepUbicacion .title").text('');
		$("#stepUbicacion .description").html('<span class="ui teal text">Click aqui para obtener la Ubicación Actual <i class="hand point up outline icon"></i></span>');
		$("#stepUbicacion input").val('');
		
		$("#tran_con_nombres").text('---');
		$("#tran_con_num_licencia").text('---');
		
		$("#tran_uni_placa").text('---');
		$("#tran_tip_name").text('---');
		
		$("#tran_act_name").text('---');
		
		$("#tran_asis__tran_rut_id__origen").text('---');
		$("#tran_asis__tran_rut_id__destino").text('---');
		
		if(typeof timer == 'object'){
			
			timer.stop();

		}
		
		
		$("#reloj").val('');
		
		
	}
	

	
	//---------------------------- Funciones Reutilizables ---------------------------------------//
	
	function ValidacionNumerico(data){
		
		data.input.on('input', function() {
			
			var valor = $(this).val(); // Obtener el valor del input
			var maxLength = data.max; // Limitar el número máximo de caracteres | Atributo "max" => Cambiar al máximo de caracteres deseado
			
			if (valor.length > maxLength) { // Si el valor excede el máximo de caracteres, truncarlo
			
				valor = valor.slice(0, maxLength);
				
				data.input.transition({
					animation: 'shake',
					queue: false
				});
				
			}
			
			if (/[^0-9]/.test(valor)) { // Validar si el valor contiene solo números
				
				valor = valor.replace(/[^0-9]/g, ''); // Si contiene caracteres no numéricos, eliminarlos del valor
				data.input.transition({
					animation: 'shake',
					queue: false
				});
				
			}
			
			$(this).val(valor); // Actualizar el valor del input
		});
		
	}
	
	function modalAlert(data){
    	
    	$("#modalAlert i").removeClass();
    	
    	(data.type == 1) ? $("#modalAlert i").addClass(' yellow exclamation triangle icon') : '';   // Alerta
    	(data.type == 2) ? $("#modalAlert i").addClass(' red times icon') : ''; // Error
    	(data.type == 3) ? $("#modalAlert i").addClass('green check icon') : ''; // Exito
    	
    	$("#modalAlert .titulo").text(data.msg);
    	$("#modalAlert .detalles p").empty();
    	$("#modalAlert .detalles p").append(data.details);
                
        $('#modalAlert').modal({
        	autofocus: false,
        	closable: false,
        	allowMultiple: false
        }).modal('show');
        $("#modalAlert i").transition({
        	animation: 'tada',
        	duration: 3000,
        	onComplete : function() {
        		$('#modalAlert').modal({
        			onHide: function(){
        				modalRegistroGestiones();
        			}
        		}).modal('hide');
        	}
        });
        
    }
	
	
</script>

<style>
	
	.divider {
		background: transparent;
	}
	main {
		background: white;
	}
	
	#camara video{
		width: 100%;
	}
	
	#camara canvas {
		display: none;
	}
</style>