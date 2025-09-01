/*
** Código extendido para las diferentes operaciones en tiempo real.
** dependencias:
** - /be/js/jquery-2.1.4.min.js
** - /be/js/app.js
*/

$(document).ready(function(){
	JBBRD_Conectar();
	getNotificaciones(1);
});

function JBBRD_Conectar()
{
	if(BOSH_SERVICE !== undefined && JBBRD_CERT !== undefined)
	{
		$.ajax({
			method: 'POST',
			url: '/main/ws/get-jabberd',
			data: {cert: JBBRD_CERT},
			dataType: 'json',
			success: function (data){
				if(data.status == 2)
				{
					connection = new Strophe.Connection(BOSH_SERVICE);
  				connection.connect(data.data['user'] + '@' + data.data['host'], data.data['pss'], onConnect);
				}
				else
				{
					console.log('error de autentificacion');
				}
			}
		});
	}
	else
	{
		console.log('servicio no definido');
	}
}

function onConnect(status)
{
	if (status == Strophe.Status.CONNECTING)
	{
	  log('Strophe is connecting.');
	}
	else if (status == Strophe.Status.CONNFAIL)
	{
	  log('Strophe failed to connect.');
	  //$('#connect').get(0).value = 'connect';
	}
	else if (status == Strophe.Status.DISCONNECTING)
	{
	  log('Strophe is disconnecting.');
	}
	else if (status == Strophe.Status.DISCONNECTED)
	{
	  log('Strophe is disconnected.');
	  //$('#connect').get(0).value = 'connect';
	}
	else if (status == Strophe.Status.CONNECTED)
	{
	  log('Strophe is connected.');
	  //$('#to').get(0).value = connection.jid; // full JID
	  // set presence
	  connection.send($pres());
	  // set handlers
	  connection.addHandler(onMessage, null, 'message', null, null, null);
	  /*connection.addHandler(onSubscriptionRequest, null, "presence", "subscribe");
	  connection.addHandler(onPresence, null, "presence");*/
		    
	}
}

function onMessage(msg)
{
  var to = msg.getAttribute('to');
  var from = msg.getAttribute('from');
  var type = msg.getAttribute('type');
	var elems = msg.getElementsByTagName('body');
	
	if (type == "chat" && elems.length > 0)
	{

		var msjJsn = $.parseJSON(Strophe.getText(elems[0]));
		
		if(msjJsn != '')
		{
			if(msjJsn['status'] == 2 && msjJsn['type'] == 1 && msjJsn['user'] == USER_ID)
			{
				getNotificaciones(2);
			}
		}

		//var body = elems[0];

	  /*var json = body.replace(/<[^>]*>?/g, '');*/
	  
	  //console.log($.parseJSON(Strophe.getText(body))); /* ESTO FUNCIONA */
	  
	  //alert('Mensaje recibido: ' + Strophe.getText(body));

	  //getNotificaciones();
	  /*var body = elems[0];
	  log('CHAT: I got a message from ' + from + ': ' + Strophe.getText(body));*/
	}
	// we must return true to keep the handler alive.  
	// returning false would remove it after it finishes.
	return true;
}

function log(msg)
{
	console.log(msg);
}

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

function setNotificacion(datos)
{
	var _datos = datos;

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
}