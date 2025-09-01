$(function() {
    $.fn.size = function() {
        return this.length;
    }
});

function msg(msgg, timeout, typem) {

	Messenger().post({
		message: msgg,
		hideAfter: timeout,
		type: typem,
		id: 'globalContextMsg'
	});

}

$(document).ready(function () {

	/*$("#btnCerrarModal").click(function() {
		$("#pantalla_bloqueo").fadeOut();
	});*/

	$('#mdlMainMenu').perfectScrollbar();
	$('#content').perfectScrollbar();

	$("#aui-confirm-dialog-close-button").click(function (e) {
		e.preventDefault();
		AJS.dialog2("#confirm-dialog").hide();
	});


	$('#mainmenu a').click(function () {

		$('#mainmenu li').removeClass('active');

		if ($(this).attr('href') != '#') {
			$(this).parent().addClass('active');
		}

	});

	/*$('#content').height($(window).height() - 46); //in load

	$( window ).resize(function() {
	  resizeScreen();
	  $('#content').height($(window).height() - 46); //in resize
	});*/

	//$('#content').height($(window).height() - 46); //in load
	$('#content').height($('#content').parent().height() - 1); //in load



	$(window).resize(function () {
		resizeScreen();
		//$('#content').height($('#content div').first().height() - 46); //in resize
		$('#content').height($('#content').parent().height() - 1); //in load
	});

	var closedSign = 'keyboard_arrow_right';
	var openedSign = 'keyboard_arrow_down';
	var speed = 200;
	var accordion = true;

	d = $('#mdlMenuPrincipal');
	d.find("li").each(function () {
		0 !== $(this).find("ul").size() && ($(this).find("a:first").append("<b class='material-icons'>" + closedSign + "</b>"), "#" == $(this).find("a:first").attr("href") && $(this).find("a:first").click(function () {
			return !1
		}))
	}), d.find("li.active").each(function () {
		$(this).parents("ul").slideDown(speed), $(this).parents("ul").parent("li").find("b:first").html(openedSign), $(this).parents("ul").parent("li").addClass("open")
	}), d.find("li a").click(function () {
		0 !== $(this).parent().find("ul").size() && (accordion && ($(this).parent().find("ul").is(":visible") || (parents = $(this).parent().parents("ul"), visible = d.find("ul:visible"), visible.each(function (a) {
			var b = !0;
			parents.each(function (c) {
				return parents[c] == visible[a] ? (b = !1, !1) : void 0
			}), b && $(this).parent().find("ul") != visible[a] && $(visible[a]).slideUp(speed, function () {
				$(this).parent("li").find("b:first").html(closedSign), $(this).parent("li").removeClass("open")
			})
		}))), $(this).parent().find("ul:first").is(":visible") && !$(this).parent().find("ul:first").hasClass("active") ? $(this).parent().find("ul:first").slideUp(speed, function () {
			$(this).parent("li").removeClass("open"), $(this).parent("li").find("b:first").delay(speed).html(closedSign)
		}) : $(this).parent().find("ul:first").slideDown(speed, function () {
			$(this).parent("li").addClass("open"), $(this).parent("li").find("b:first").delay(speed).html(openedSign)
		}))
	})



	var AppRouter = Backbone.Router.extend({
		routes: {
			"*actions": "defaultRoute" // matches http://example.com/#anything-here
		}
	});
	// Initiate the router
	var app_router = new AppRouter();

	app_router.on('route:defaultRoute', function (actions) {

		if (actions === null) {
			actions = 'main/dashboard';
		}


		loadPage(actions);

	})

	// Start Backbone history a necessary step for bookmarkable URL's
	Backbone.history.start();


	Messenger.options = {
		extraClasses: 'messenger-fixed messenger-on-top',
		theme: 'air'
	}

	if (typeof (startMainMenu) !== undefined) {
		startMainMenu();
	}

});

$(document).on('click', '.BP_linkActualizarNotificacion', function (e) {
	//e.preventDefault();
	var _idNotificacion = $(this).data('idnotificacion');

	$.ajax({
		method: 'POST',
		url: '/main/ws/actualizar-notificacion',
		data: {
			idNotificacion: _idNotificacion
		}
	}).done(function () {
		getNotificaciones();
	});
});

$(document).on('click', '.BP_linkVerificarActualizarNotificacion', function (e) {
	//e.preventDefault();
	var _idNotificacion = $(this).data('idnotificacion');

	$.ajax({
		method: 'POST',
		url: '/main/ws/verificar-actualizar-notificacion',
		data: {
			idNotificacion: _idNotificacion
		}
	}).done(function () {
		getNotificaciones();
	});
});

$(document).on('click', '.BP_linkCerrarNotificacion', function (e) {
	e.preventDefault();
	var _idNotificacion = $(this).data('idnotificacion');

	$.ajax({
		method: 'POST',
		url: '/main/ws/actualizar-notificacion',
		data: {
			idNotificacion: _idNotificacion
		}
	}).done(function () {
		getNotificaciones();
	});
});

$(document).on('click', '.BP_linkActualizarNotificacionAgenda', function (e) {
	//e.preventDefault();
	var _idNotificacion = $(this).data('idnotificacion');

	$.ajax({
		method: 'POST',
		url: '/main/ws/actualizar-notificacion',
		data: {
			idNotificacion: _idNotificacion
		}
	}).done(function () {
		getNotificacionesAgenda();
	});
});

$(document).on('click', '.BP_linkVerificarActualizarNotificacionAgenda', function (e) {
	//e.preventDefault();
	var _idNotificacion = $(this).data('idnotificacion');

	$.ajax({
		method: 'POST',
		url: '/main/ws/verificar-actualizar-notificacion',
		data: {
			idNotificacion: _idNotificacion
		}
	}).done(function () {
		getNotificacionesAgenda();
	});
});

$(document).on('click', '.BP_linkCerrarNotificacionAgenda', function (e) {
	e.preventDefault();
	var _idNotificacion = $(this).data('idnotificacion');

	$.ajax({
		method: 'POST',
		url: '/main/ws/actualizar-notificacion',
		data: {
			idNotificacion: _idNotificacion
		}
	}).done(function () {
		getNotificacionesAgenda();
	});
});

function loadPage(actions) {
	$.ajax({
		url: ROOTPAGE + actions,
		dataType: 'json',
		method: 'POST',
		beforeSend: function (xhr) {
			$('#content').html('');
			freeze();
		}
	}).done(function (data) {

		if (data.status == ISLOGOUT) {
			unfreeze();
			html = $.parseHTML(data.html, true);
			$('#login-dialog').html(html);
			AJS.dialog2("#login-dialog").show();
			loginStartPage();

		} else {
			//$('#content').children().detach(); //ojo		  	
			html = $.parseHTML(data.html, true);
			$('#content').html(html);
			UpdateMDL(); //update mdl
			startPage();
			resizeScreen();
			unfreeze();
		}

	}).

	fail(function () {

		unfreeze();

		//$('#content').html('<h4>Error cargando /' + actions + '</h4>');
		$('#content').html('<div class="mdl-grid"><div class="mdl-cell mdl-cell--12-col"><h4>Error cargando /' + actions + '</h4></div></div>')

	});

	//componentHandler.upgradeDom('mdlPageContent');

}


function freeze() {
	unfreeze();
	$('body').append('<div id="freezescreen"></div>');
	kendo.ui.progress($("#freezescreen"), true);
}

function unfreeze() {

	var freezeEl = $("#freezescreen");


	if (freezeEl !== null) {
		$('#freezescreen').remove();
		kendo.ui.progress($("#freezescreen"), false);
	}



}

/*function resizeScreen()
{
	if($("#grid").length === 0) {
		//$('#content').css('padding','10px 14px');
		$('.fixed-ribbon #content').css('padding-top','40px');
		
		$('body').css('overflow','scroll');
		
	}else{
		
		//$('#content').css('padding','10px 0');
		$('.fixed-ribbon #content').css('padding-top','40px');
		
		var gridElement = $("#grid");

		if(gridElement!=null)
		{
			var dataArea = gridElement.find(".k-grid-content");
			var newHeight = ($(window).height()-80);
			var diff = gridElement.innerHeight() - dataArea.innerHeight();
			gridElement.height(newHeight);
			dataArea.height(newHeight - diff);

      $('body').css('overflow','hidden');
		}
		
	}
	
}*/

function resizeScreen() {
	//kendo auto size solo width
	if ($('.k-grid-resizable-only-width-_ext').length) {
		var _onlyWidthCntPPPGrid = $('.k-grid-resizable-only-width-_ext').parent().parent().width();

		//console.log(_onlyWidthCntPPPGrid);
		$('.k-grid-resizable-only-width-_ext').width(_onlyWidthCntPPPGrid - 20);

		$('.k-grid-resizable-only-width-_ext').data("kendoGrid").resize();
	}

	//kendo auto size with y height;
	if ($('.k-grid-resizable-_ext').length) {
		var _widthCntPPPGrid = $('.k-grid-resizable-_ext').parent().parent().parent().width();

		console.log(_widthCntPPPGrid);
		$('.k-grid-resizable-_ext').width(_widthCntPPPGrid - 40);

		//$('#content').height($('#content').parent().height() - 1);
		$('.k-grid-resizable-_ext').height($('#content').parent().height() - 85);

		$('.k-grid-resizable-_ext').data("kendoGrid").resize();
	}

}

function showConfirm(title, msg, buttonConfirm) {
	//$( "#aui-confirm-dialog-close-button").unbind( "click" );


	if (title === undefined) {
		title = '';
	}

	if (buttonConfirm === undefined) {
		buttonConfirm = 'Aceptar';
	}

	$('#aui-confirm-dialog-content').html(msg);
	$('#aui-confirm-dialog-title').html(title);
	$('#aui-confirm-dialog-accept-button').html(buttonConfirm);

	AJS.dialog2("#confirm-dialog").show();



}

function ajxUpd(el, ds) {
	$(el).click(function (e) {
		e.preventDefault();
		var l = $(this).attr('href');
		var msg = $(this).attr('rel');

		if (msg !== '') {

			showConfirm('Confirmar', msg, 'Proceder');

			$("#aui-confirm-dialog-accept-button").unbind("click");

			$("#aui-confirm-dialog-accept-button").click(function (e) {
				e.preventDefault();

				$.ajax({
					url: l,
					dataType: 'json',
					success: function (data) {
						if (data.status == 2) {
							ds.read();
						} else {
							ds.read();
						}
					}
				});

				AJS.dialog2("#confirm-dialog").hide();

			})


		} else {

			$.ajax({
				url: l,
				dataType: 'json',
				success: function (data) {
					if (data.status == 2) {
						//bootbox.alert(data.data);
						ds.read();
					} else {
						ds.read();
					}
				}
			});
		}


	})
}

//funciones para el MDL

//actualiza el material design despues de una llamada ajax
function UpdateMDL() {
	componentHandler.upgradeDom();
}



function SetKdDtMDL(id) {
	var _type = $(id).attr('type');
	var _tagName = $(id).prop('tagName');
	//console.log(_type);
	if (_type == 'text' || _tagName == 'SELECT') {
		$(id).parent().parent().parent().addClass('is-dirty');
	}
}

//asigna la class is-dirty cuando usas kendo
function SetKNDtoMDL(id, typKendo) {
	var _tagName = $(id).prop('tagName');

	if (_tagName == 'SELECT') {
		if (typKendo == 'multiselect') {
			$(id).parent().parent().addClass('is-dirty');
		}
	}
}

//asigna un valor
function SetValMDL(id, val, isKendo) {
	var _type = $(id).attr('type');
	var _tagName = $(id).prop('tagName');

	if (isKendo) {
		if (_type == 'text' || _tagName == 'SELECT' || _type == 'number') {
			if ($(id).data('role') == 'datepicker') {
				$(id).parent().parent().parent().addClass('is-dirty');
			} else {
				$(id).parent().parent().addClass('is-dirty');
			}
		} else if (_type == 'radio' || _type == 'checkbox') {
			$(id).parent().parent().addClass('is-checked');
		}
	} else {
		if (_type == 'text' || _tagName == 'SELECT' || _type == 'number') {
			$(id).parent().addClass('is-dirty');
		} else if (_type == 'radio' || _type == 'checkbox') {
			$(id).parent().addClass('is-checked');
		}
	}

	if (_tagName !== undefined) {
		if (_tagName == 'INPUT') {
			if (_type == 'text' || _type == 'number') {
				$(id).val(val);
			} else if (_type == 'hidden') {
				$(id).val(val);
			} else if (_type == 'radio') {
				$(id).prop("checked", true);
			} else if (_type == 'checkbox') {
				$(id).prop("checked", true);
			}
		} else if (_tagName == 'SELECT') {
			$(id).val(val);
		} else if (_tagName == 'TEXTAREA') {
			$(id).val(val);
		}
	}
}

// asigna error
function SetErrMDL(id, isKendo, isDate) {
	if (isKendo) {
		if (isDate) {
			$(id).parent().parent().parent().addClass('is-invalid');
		} else {
			$(id).parent().parent().addClass('is-invalid');
		}
	} else {
		$(id).parent().addClass('is-invalid');
	}
}

//Asignar mensaje personalizado al span mdl-textfield__error
function SetErrMsgMDL(id, msg) {
	$(id).parent().children('.mdl-textfield__error').text(msg);
}

// asigna atributo de solo lectura
function SetReadOnlyMDL(id) {
	$(id).prop('readonly', true);
}

// quitar atributo de solo lectura
function RemoveReadOnlyMDL(id) {
	$(id).prop('readonly', false);
}

// asigna como deshabilitado
function SetDsblMDL(id, isKendo, isDate) {
	$(id).prop('disabled', true);
	if (isKendo) {
		if (isDate) {
			$(id).parent().parent().parent().addClass('is-disabled');
		} else {
			$(id).parent().parent().addClass('is-disabled');
		}
	} else {
		$(id).parent().addClass('is-disabled');
	}
}

// asigna como habilitado
function ClsDsblMDL(id, isKendo, isDate) {
	$(id).prop('disabled', false);
	if (isKendo) {
		if (isDate) {
			$(id).parent().parent().parent().removeClass('is-disabled');
		} else {
			$(id).parent().parent().removeClass('is-disabled');
		}
	} else {
		$(id).parent().removeClass('is-disabled');
	}
}

//elimina la marca de error
function ClsErrMDL(id, isKendo, isDate) {
	if (isKendo) {
		if (isDate) {
			$(id).parent().parent().parent().removeClass('is-invalid');
		} else {
			$(id).parent().parent().removeClass('is-invalid');
		}
	} else {
		$(id).parent().removeClass('is-invalid');
	}
}

function RtrMDL(id, isKendo, idDate) {

	var _type = $(id).attr('type');
	var _tagName = $(id).prop('tagName');

	if (_tagName !== undefined) {
		if (_tagName == 'INPUT') {
			if (_type == 'text') {
				$(id).val('');
			} else if (_type == 'hidden') {
				$(id).val('');
			} else if (_type == 'radio') {
				$(id).prop("checked", false);
			} else if (_type == 'checkbox') {
				$(id).prop("checked", false);
			}
		} else if (_tagName == 'TEXTAREA') {
			$(id).val('');
		} else if (_tagName == 'SELECT') {
			$(id + ' option:eq(0)').prop('selected', true);
		}
	}

	if (isKendo) {
		if (idDate) {
			$(id).parent().parent().parent().removeClass('is-invalid');
			$(id).parent().parent().parent().removeClass('is-dirty');
		} else {
			$(id).parent().parent().removeClass('is-invalid');
			$(id).parent().parent().removeClass('is-dirty');
		}
	} else {
		if (_tagName == 'INPUT') {
			if (_type == 'text') {
				$(id).parent().removeClass('is-invalid');
				$(id).parent().removeClass('is-dirty');
			} else if (_type == 'hidden') {
				$(id).parent().removeClass('is-invalid');
				$(id).parent().removeClass('is-dirty');
			} else if (_type == 'checkbox' || _type == 'radio') {
				$(id).parent().removeClass('is-checked');
			}

		} else if (_tagName == 'TEXTAREA') {
			$(id).parent().removeClass('is-invalid');
			$(id).parent().removeClass('is-dirty');
		} else if (_tagName == 'SELECT') {
			$(id).parent().removeClass('is-invalid');
		}
	}
}

function MainDialog(prms) // Función para crear los diferentes tipos de Dialog: alert | confirm | prompt
{
	/*MainDialog({
        tipo: 'alert',
        titulo: 'Advertencia!',
        contenido: 'mensaje de prueba',
        idDialog: '#BP_DialogAlert',
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogAceptar',
            click: function(){
              console.log('hizo click en aceptar');
            }            
          }
        }
      });*/

	/*MainDialog({
	  tipo: 'confirm',
	  titulo: 'confirmacion',
	  contenido: 'Mensaje de promtp',
	  idDialog: '#BP_DialogConfirm',
	  botones: {
	    confirmar: {
	      idConfirmar: '#BP_btnDialogConfirmar',
	      click: function(){
	        console.log('asdasdas');
	      }
	    },
	    cancelar: {
	      idCancelar: '#BP_btnDialogCancelar',
	      click: function(){
	        console.log('cerro ventana');
	      }
	    }
	  }
	});*/

	/*MainDialog({
	  tipo: 'prompt',
	  titulo: 'Contendido multiple',
	  tipoContenido: 'ajax',
	  idDialog: '#BP_DialogEditMedium',
	  contenido: {
	    url: '/pedidos/ws/editar-item-pedido/',
	    datos: {idProducto: 8259, idColaborador: 0},
	    frmAjx:{
	      idFrm: '#OA_frmOrdenAtencionActualizarItem',
	      success: function (data){              
	        if (data.status == 1){
	          if(data.error.OA_iptCantidadEdit !== undefined && data.error.OA_iptCantidadEdit != '')
	          {
	            SetErrMDL('OA_iptCantidadEdit', false);
	          }
	          if(data.error.OA_iptNroCuotaEdit !== undefined && data.error.OA_iptNroCuotaEdit != '')
	          {
	            SetErrMDL('OA_iptNroCuotaEdit', false);
	          }
	          //location.href = '/#pedidos/listado-pedido';
	        }
	      }
	    }
	  },
	  botones: {
	    aceptar: {
	      idAceptar: '#BP_btnDialogEditMediumActualizar',
	      click: function(){
	        console.log('asdasdas');
	      }
	    },
	    cancelar: {
	      idCancelar: '#BP_btnDialogEditMediumCancelar',
	      click: function(){
	        console.log('cerro ventana');
	      }
	    }
	  }
	});*/

	var _p = prms;

	if (typeof _p === 'object') {
		var _tDlg = ['alert', 'confirm', 'prompt'];

		if (_tDlg.indexOf(_p.tipo) >= 0) {
			if (typeof _p.idDialog === 'string') {
				if (typeof _p.titulo === 'string') {
					$(_p.idDialog + ' .aui-dialog2-header-main').html(_p.titulo);
				}

				if (_p.tipo == 'alert' || _p.tipo == 'confirm') {
					if (typeof _p.contenido === 'string') {
						$(_p.idDialog + ' .aui-dialog2-content').html(_p.contenido);
					}

					if (typeof _p.botones === 'object') {
						if (typeof _p.botones.aceptar === 'object') {
							if (typeof _p.botones.aceptar.visible === 'boolean') {
								if (!_p.botones.aceptar.visible) {
									$(_p.botones.aceptar.idAceptar).unbind('click');
									$(_p.botones.aceptar.idAceptar).addClass('mdl-hide-_ext');
								} else {
									$(_p.botones.aceptar.idAceptar).removeClass('mdl-hide-_ext');
								}
							}

							if (typeof _p.botones.aceptar.texto === 'string') {
								$(_p.botones.aceptar.idAceptar).html(_p.botones.aceptar.texto);
							} else {
								$(_p.botones.aceptar.idAceptar).html('Aceptar');
							}

							if (typeof _p.botones.aceptar.idAceptar === 'string') {
								$(_p.botones.aceptar.idAceptar).unbind('click');
								$(_p.botones.aceptar.idAceptar).click(function (e) {
									AJS.dialog2(_p.idDialog).hide();
									$(_p.idDialog + ' .aui-dialog2-header-main').html('');
									$(_p.idDialog + ' .aui-dialog2-content').html('');

									if (typeof _p.botones.aceptar.click === 'function') {
										_p.botones.aceptar.click();
									}

								});
							}
						}

						if (typeof _p.botones.cancelar === 'object') {
							if (typeof _p.botones.cancelar.texto === 'string') {
								$(_p.botones.cancelar.idCancelar).html(_p.botones.cancelar.texto);
							} else {
								$(_p.botones.cancelar.idCancelar).html('Cancelar');
							}

							if (typeof _p.botones.cancelar.idCancelar === 'string') {
								$(_p.botones.cancelar.idCancelar).unbind('click');
								$(_p.botones.cancelar.idCancelar).click(function (e) {
									AJS.dialog2(_p.idDialog).hide();
									$(_p.idDialog + ' .aui-dialog2-header-main').html('');
									$(_p.idDialog + ' .aui-dialog2-content').html('');

									if (typeof _p.botones.cancelar.click === 'function') {
										_p.botones.cancelar.click();
									}

								});
							}
						}
					}
				} else if (_p.tipo == 'prompt') {
					if (typeof _p.tipoContenido !== 'undefined') {
						if (_p.tipoContenido == 'ajax') {
							if (typeof _p.contenido === 'object') {
								if (typeof _p.contenido.url !== 'undefined' && _p.contenido.url != '') {
									if (typeof _p.contenido.datos === 'object') {
										_loadDatos = _p.contenido.datos;
									} else {
										_loadDatos = {
											noData: ''
										};
									}

									//add para procesos que demoran
									$(_p.idDialog + 'Spinner').hide();
									$(_p.botones.aceptar.idAceptar).prop('disabled', false);
									$(_p.botones.cancelar.idCancelar).prop('disabled', false);

									$(_p.idDialog + ' .aui-dialog2-content').html('');
									$(_p.idDialog + ' .aui-dialog2-content').load(_p.contenido.url, _loadDatos, function (response, status, xhr) {
										if (status == 'success') {
											if (typeof _p.contenido.success === 'function') {
												_p.contenido.success();
											}

											if (typeof _p.contenido.frmAjx === 'object') {
												if (typeof _p.contenido.frmAjx.idFrm === 'string') {
													if (typeof _p.botones.aceptar === 'object') {
														if (typeof _p.botones.aceptar.visible === 'boolean') {
															if (!_p.botones.aceptar.visible) {
																$(_p.botones.aceptar.idAceptar).unbind('click');
																$(_p.botones.aceptar.idAceptar).addClass('mdl-hide-_ext');
															} else {
																$(_p.botones.aceptar.idAceptar).removeClass('mdl-hide-_ext');
															}
														}

														if (typeof _p.botones.aceptar.texto === 'string') {
															$(_p.botones.aceptar.idAceptar).html(_p.botones.aceptar.texto);
														} else {
															$(_p.botones.aceptar.idAceptar).html('Aceptar');
														}

														if (typeof _p.botones.aceptar.idAceptar === 'string') {
															$(_p.botones.aceptar.idAceptar).unbind('click');
															$(_p.botones.aceptar.idAceptar).click(function (e) {
																//simule submit;
																//add para procesos que demoran
																$(_p.idDialog + 'Spinner').show();

																$(_p.botones.aceptar.idAceptar).prop('disabled', true);
																$(_p.botones.cancelar.idCancelar).prop('disabled', true);
																var _thisFrm = $(_p.contenido.frmAjx.idFrm);
																$.ajax({
																	type: 'POST',
																	url: _thisFrm.attr('action'),
																	data: _thisFrm.serialize()
																}).done(function (data) {

																	if (typeof _p.contenido.frmAjx.success === 'function') {
																		_p.contenido.frmAjx.success(data);
																	}

																	if (data.status == 1) {
																		//add para procesos que demoran
																		$(_p.idDialog + 'Spinner').hide();
																		$(_p.botones.aceptar.idAceptar).prop('disabled', false);
																		$(_p.botones.cancelar.idCancelar).prop('disabled', false);
																	} else if (data.status == 2) {
																		AJS.dialog2(_p.idDialog).hide();
																		$(_p.idDialog + ' .aui-dialog2-header-main').html('');
																		$(_p.idDialog + ' .aui-dialog2-content').html('');

																		if (typeof _p.botones.aceptar.click === 'function') {
																			_p.botones.aceptar.click(data);
																		}
																		console.log('exito');
																	}
																}).fail(function (data) {
																	console.log('fallo');
																});
															});
														}
													}
												}
											} else {
												if (typeof _p.botones.aceptar === 'object') {
													if (typeof _p.botones.aceptar.visible === 'boolean') {
														if (!_p.botones.aceptar.visible) {
															$(_p.botones.aceptar.idAceptar).unbind('click');
															$(_p.botones.aceptar.idAceptar).addClass('mdl-hide-_ext');
														} else {
															$(_p.botones.aceptar.idAceptar).removeClass('mdl-hide-_ext');
														}
													}

													if (typeof _p.botones.aceptar.texto === 'string') {
														$(_p.botones.aceptar.idAceptar).html(_p.botones.aceptar.texto);
													} else {
														$(_p.botones.aceptar.idAceptar).html('Aceptar');
													}

													if (typeof _p.botones.aceptar.idAceptar === 'string') {
														$(_p.botones.aceptar.idAceptar).unbind('click');
														$(_p.botones.aceptar.idAceptar).click(function (e) {
															AJS.dialog2(_p.idDialog).hide();
															$(_p.idDialog + ' .aui-dialog2-header-main').html('');
															$(_p.idDialog + ' .aui-dialog2-content').html('');

															if (typeof _p.botones.aceptar.click === 'function') {
																_p.botones.aceptar.click();
															}
														});
													}
												}
											}
										}
									});
								}
							} else {
								if (typeof _p.botones.aceptar === 'object') {
									if (typeof _p.botones.aceptar.visible === 'boolean') {
										if (!_p.botones.aceptar.visible) {
											$(_p.botones.aceptar.idAceptar).unbind('click');
											$(_p.botones.aceptar.idAceptar).addClass('mdl-hide-_ext');
										} else {
											$(_p.botones.aceptar.idAceptar).removeClass('mdl-hide-_ext');
										}
									}

									if (typeof _p.botones.aceptar.texto === 'string') {
										$(_p.botones.aceptar.idAceptar).html(_p.botones.aceptar.texto);
									} else {
										$(_p.botones.aceptar.idAceptar).html('Aceptar');
									}

									if (typeof _p.botones.aceptar.idAceptar === 'string') {
										$(_p.botones.aceptar.idAceptar).unbind('click');
										$(_p.botones.aceptar.idAceptar).click(function (e) {
											AJS.dialog2(_p.idDialog).hide();
											$(_p.idDialog + ' .aui-dialog2-header-main').html('');
											$(_p.idDialog + ' .aui-dialog2-content').html('');

											if (typeof _p.botones.aceptar.click === 'function') {
												_p.botones.aceptar.click();
											}
										});
									}
								}
							}
						} else {
							if (typeof _p.botones.aceptar === 'object') {
								if (typeof _p.botones.aceptar.visible === 'boolean') {
									if (!_p.botones.aceptar.visible) {
										$(_p.botones.aceptar.idAceptar).unbind('click');
										$(_p.botones.aceptar.idAceptar).addClass('mdl-hide-_ext');
									} else {
										$(_p.botones.aceptar.idAceptar).removeClass('mdl-hide-_ext');
									}
								}

								if (typeof _p.botones.aceptar.texto === 'string') {
									$(_p.botones.aceptar.idAceptar).html(_p.botones.aceptar.texto);
								} else {
									$(_p.botones.aceptar.idAceptar).html('Aceptar');
								}

								if (typeof _p.botones.aceptar.idAceptar === 'string') {
									$(_p.botones.aceptar.idAceptar).unbind('click');
									$(_p.botones.aceptar.idAceptar).click(function (e) {
										AJS.dialog2(_p.idDialog).hide();
										$(_p.idDialog + ' .aui-dialog2-header-main').html('');
										$(_p.idDialog + ' .aui-dialog2-content').html('');

										if (typeof _p.botones.aceptar.click === 'function') {
											_p.botones.aceptar.click();
										}

									});
								}
							}
						}

						if (typeof _p.botones.cancelar === 'object') {
							if (typeof _p.botones.cancelar.texto === 'string') {
								$(_p.botones.cancelar.idCancelar).html(_p.botones.cancelar.texto);
							} else {
								$(_p.botones.cancelar.idCancelar).html('Cancelar');
							}

							if (typeof _p.botones.cancelar.idCancelar === 'string') {
								$(_p.botones.cancelar.idCancelar).unbind('click');
								$(_p.botones.cancelar.idCancelar).click(function (e) {
									AJS.dialog2(_p.idDialog).hide();
									$(_p.idDialog + ' .aui-dialog2-header-main').html('');
									$(_p.idDialog + ' .aui-dialog2-content').html('');
									if (typeof _p.botones.cancelar.click === 'function') {
										_p.botones.cancelar.click();
									}

								});
							}
						}
					} else {
						if (typeof _p.botones === 'object') {
							if (typeof _p.botones.aceptar === 'object') {
								if (typeof _p.botones.aceptar.visible === 'boolean') {
									if (!_p.botones.aceptar.visible) {
										$(_p.botones.aceptar.idAceptar).unbind('click');
										$(_p.botones.aceptar.idAceptar).addClass('mdl-hide-_ext');
									} else {
										$(_p.botones.aceptar.idAceptar).removeClass('mdl-hide-_ext');
									}
								}

								if (typeof _p.botones.aceptar.texto === 'string') {
									$(_p.botones.aceptar.idAceptar).html(_p.botones.aceptar.texto);
								} else {
									$(_p.botones.aceptar.idAceptar).html('Aceptar');
								}

								if (typeof _p.botones.aceptar.idAceptar === 'string') {
									$(_p.botones.aceptar.idAceptar).unbind('click');
									$(_p.botones.aceptar.idAceptar).click(function (e) {
										AJS.dialog2(_p.idDialog).hide();
										$(_p.idDialog + ' .aui-dialog2-header-main').html('');
										$(_p.idDialog + ' .aui-dialog2-content').html('');

										if (typeof _p.botones.aceptar.click === 'function') {
											_p.botones.aceptar.click();
										}

									});
								}
							}

							if (typeof _p.botones.cancelar === 'object') {
								if (typeof _p.botones.cancelar.texto === 'string') {
									$(_p.botones.cancelar.idCancelar).html(_p.botones.cancelar.texto);
								} else {
									$(_p.botones.cancelar.idCancelar).html('Cancelar');
								}

								if (typeof _p.botones.cancelar.idCancelar === 'string') {
									$(_p.botones.cancelar.idCancelar).unbind('click');
									$(_p.botones.cancelar.idCancelar).click(function (e) {
										AJS.dialog2(_p.idDialog).hide();
										$(_p.idDialog + ' .aui-dialog2-header-main').html('');
										$(_p.idDialog + ' .aui-dialog2-content').html('');

										if (typeof _p.botones.cancelar.click === 'function') {
											_p.botones.cancelar.click();
										}

									});
								}
							}
						}
					}
				}

				AJS.dialog2(_p.idDialog).show();

			} else {
				console.log('no esta definido el id del objeto dialog');
			}
		} else {
			console.log('no esta definido el tipo de dialog');
		}
	} else {
		console.log('parametros no definidos correctamente');
	}
}

function iniCountDown(urlJsonPeriodoActual) {
	var _urlJsonPeriodoActual = urlJsonPeriodoActual;

	$.ajax({
		method: 'POST',
		url: _urlJsonPeriodoActual
	}).done(function (jsn) {
		//console.log(jsn);
		if (jsn.status == 2) {
			$('#cdInfo').html(jsn.data.semana);

			$('#cdClock').countdown(jsn.data.fecha_fin)
				.on('update.countdown', function (event) {
					var format = jsn.data.format;
					if (event.offset.totalDays > 0) {
						format = '%-d día%!d ' + format;
					}
					$(this).html(event.strftime(format));
				})
				.on('finish.countdown', function (event) {
					iniCountDown();

				});
		}
	});

	/*$('#clock').countdown('2016/11/24 17:40:0')
      .on('update.countdown', function(event) {
        var format = '%Hh :%Mm :%Ss';
        if(event.offset.totalDays > 0) {
          format = '%-d días%!d ' + format;
        }
        $(this).html(event.strftime(format));
      })
      .on('finish.countdown', function(event) {
        $(this).html('This offer has expired!')
          .parent().addClass('disabled');

      });*/
}




function iniClock(urlJsonFechaHoraActual) {
	var _urlJsonFechaHoraActual = urlJsonFechaHoraActual;

	var monthNames = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Deciembre"];
	var dayNames = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"]

	$.ajax({
		method: 'POST',
		url: _urlJsonFechaHoraActual
	}).done(function (jsn) {

		if (jsn.status == 2) {
			var newDate = new Date(jsn.data[0], jsn.data[1], jsn.data[2], jsn.data[3], jsn.data[4], jsn.data[5]);
			// Extract the current date from Date object
			//newDate.setDate(newDate.getDate());

			// Output the day, date, month and year    
			//$('#Date').html(dayNames[newDate.getDay()] + " " + newDate.getDate() + ' ' + monthNames[newDate.getMonth()] + ' ' + newDate.getFullYear());

			setInterval(function () {
				$('#Date').html(dayNames[newDate.getDay()] + " " + newDate.getDate() + ' ' + monthNames[newDate.getMonth()] + ' ' + newDate.getFullYear());
			}, 1000);

			setInterval(function () {
				// Create a newDate() object and extract the seconds of the current time on the visitor's
				var seconds = newDate.getSeconds();
				newDate.setSeconds(seconds + 1);
				// Add a leading zero to seconds value
				$("#sec").html((seconds < 10 ? "0" : "") + seconds);
			}, 1000);

			setInterval(function () {
				// Create a newDate() object and extract the minutes of the current time on the visitor's
				var minutes = newDate.getMinutes();
				// Add a leading zero to the minutes value
				$("#min").html((minutes < 10 ? "0" : "") + minutes);
			}, 1000);

			setInterval(function () {
				// Create a newDate() object and extract the hours of the current time on the visitor's
				var hours = newDate.getHours();
				// Add a leading zero to the hours value
				$("#hours").html((hours < 10 ? "0" : "") + hours);
			}, 1000);
		}
	});
}

