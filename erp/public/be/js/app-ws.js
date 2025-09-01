/*
	websocket
*/
/*var _ws;

$(document).ready(function(){

	var _ws = new WebSocket(WS_URL_PORT + '/?' + WS_TOKEN_USER);

	_ws.onopen = function (e){
		console.log(e);
		//getNotificaciones();
		//getNotificacionesAgenda();
	}

	_ws.onmessage = function (e){

    console.log(e.data);

		var _objData = JSON.parse(e.data);

		switch(_objData.tipo){
			case 1000: //cuando es notificaciones
				switch(_objData.accion){
					case 1001: //cuando recibe notificación
						if(typeof getNotificaciones === 'function'){

              
              Push.Permission.request();

              Push.create('Sistema ERP', {
                      body: "Mensaje de prueba",
                      icon: BASE_WEB_ROOT + "/img/erp-icon-bell.png",
                      timeout: 20000,                  // Timeout before notification closes automatically.
                      vibrate: [100, 100, 100],       // An array of vibration pulses for mobile devices.
                      onClick: function() {
                          window.focus();
                      }
                  });
              

							getNotificaciones(2);
						}
					break;
				}
			break;
			case 2000:
				switch(_objData.accion){
					case 2001: //cuando recibes notificacion agenda
						if(typeof getNotificacionesAgenda === 'function'){
							getNotificacionesAgenda();
						}
					break;
				}
			break;
		}
	}

	_ws.onclose = function (e){
		console.log(e);
	}

	_ws.onerror = function (e)
	{
		console.log(e);
	}

});*/

	//function de interacción

	function getNotificaciones(tipo)
	{
		var _tipo = tipo;

		$.ajax({
			method: 'POST',
			url: '/main/ws/get-notificaciones/' + _tipo,
			//data: {cert: JBBRD_CERT},
			dataType: 'json',
			success: function (data){
				if(data.status == 2)
				{
					var datos = data.data;

					if(datos != '')
					{
						if(datos['tipo'] == 1)
						{
							$('#BP_NotificacionCotent').html(datos['html']);
							$('#BP_NotificacionButton').attr('data-badge', datos['cantidad']);

							if(datos['cantidad'] > 0)
							{
								$('#BP_NotificacionButton').addClass('mdl-badge');
								$('#BP_NotificacionButton').addClass('mdl-badge--overlap')

								$('#BP_NotificacionCotent').perfectScrollbar();
							}
							else
							{
								$('#BP_NotificacionButton').removeClass('mdl-badge');
								$('#BP_NotificacionButton').removeClass('mdl-badge--overlap')
							}

							UpdateMDL();

							if($.isPlainObject(datos['notice']))
							{
								setNotificacion(datos['notice']);
							}
						}
					}
				}
				else
				{
					console.log('error de autentificacion');
				}
			}
		});
	}

	function getNotificacionesAgenda()
	{
		$.ajax({
			method: 'POST',
			url: '/main/ws/get-notificaciones-agenda/',
			//data: {cert: JBBRD_CERT},
			dataType: 'json',
			success: function (data){
				if(data.status == 2)
				{
					var datos = data.data;

					if(datos != '')
					{
						if(datos['tipo'] == 1)
						{
							$('#BP_AgendaCotent').html(datos['html']);
							$('#BP_AgendaButton').attr('data-badge', datos['cantidad']);

							if(datos['cantidad'] > 0)
							{
								$('#BP_AgendaButton').addClass('mdl-badge');
								$('#BP_AgendaButton').addClass('mdl-badge--overlap')

								$('#BP_AgendaCotent').perfectScrollbar();
							}
							else
							{
								$('#BP_AgendaButton').removeClass('mdl-badge');
								$('#BP_AgendaButton').removeClass('mdl-badge--overlap')
							}

							UpdateMDL();

							if($.isPlainObject(datos['notice']))
							{
								setNotificacion(datos['notice']);
							}
						}
					}
				}
				else
				{
					console.log('error de autentificacion');
				}
			}
		});
	}

	function setNotificacion(datos)
	{
		var _datos = datos;

    Push.Permission.request();

    Push.create('Sistema ERP', {
            body: _datos['accion']+"\n"+_datos['actor']+"\n"+_datos['adicional'],
            icon: BASE_WEB_ROOT + "/img/erp-icon-bell.png",
            timeout: 20000,                  // Timeout before notification closes automatically.
            vibrate: [100, 100, 100],       // An array of vibration pulses for mobile devices.
            onClick: function() {
                window.focus();
            }
        });

    /*
		if (Notification)
		{
			if (Notification.permission !== "granted")
			{
				Notification.requestPermission();
			}

			var title = "Sistema ERP"
			var extra = {
				icon:  BASE_WEB_ROOT + "/img/erp-icon-bell.png",
				//body: "Notificación de prueba en Xitrus"
				body: _datos['accion']+"\n"+_datos['actor']+"\n"+_datos['adicional']
			}

			var noticia = new Notification( title, extra);

			noticia.onclick = function() {
				window.focus();
			}
			noticia.onclose = function() {
				window.focus();
			}
			setTimeout( function() { noticia.close() }, 20000)
		}
    */


	}
