<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="ERP">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title><?= constant('APP_TITLE') ?></title>

    <!-- Add to homescreen for Chrome on Android -->
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="icon" sizes="192x192" href="images/android-desktop.png">

    <!-- Add to homescreen for Safari on iOS -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Material Design Lite">
    <link rel="apple-touch-icon-precomposed" href="images/ios-desktop.png">

    <!-- Tile icon for Win8 (144x144 + tile color) -->
    <meta name="msapplication-TileImage" content="images/touch/ms-touch-icon-144x144-precomposed.png">
    <meta name="msapplication-TileColor" content="#3372DF">

    <link rel="shortcut icon" href="images/favicon.png">

    <link href="/be/aui/css/aui.css?<?= $keyStringRand ?>" rel="stylesheet" type="text/css" />
    <link href="/be/aui/css/aui-experimental.css" rel="stylesheet" type="text/css" />
    <!--<link href="/be/kendoui/styles/kendo.common-material.min.css?<?= $keyStringRand ?>" rel="stylesheet"
        type="text/css" />
    <link href="/be/kendoui/styles/kendo.material.min.css?<?= $keyStringRand ?>" rel="stylesheet" type="text/css" />-->
    
    <link href="/be/newkendoui/styles/material-nova.css?<?= $keyStringRand ?>" rel="stylesheet" type="text/css" />
    
    <link href="https://cdn.hostper.com/fomantic/semantic.min.css" rel="stylesheet" type="text/css" />
    

    <?php if ($tailwind) { ?>
    <link rel="stylesheet" href="/be/css/tailwind.css">
    <?php } else { ?>
    <link rel="stylesheet" href="/be/css/cards.css">
    <link rel="stylesheet" href="/be/fonts/source_sans_pro.css">
    <link rel="stylesheet" href="/be/fonts/material_icons.css">
    <link rel="stylesheet" href="/assets/<?= $dirTheme ?>/css/mdl-1.2.css?<?= $keyStringRand ?>" id="cssMdl">
    <link rel="stylesheet" href="/assets/<?= $dirTheme ?>/css/extended-mdl.css?<?= $keyStringRand ?>" id="cssExt">
    <link rel="stylesheet" href="/assets/<?= $dirTheme ?>/css/kendo.custom.css?<?= $keyStringRand ?>" id="cssKndCst">
    <link rel="stylesheet" href="/assets/<?= $dirTheme ?>/css/kendo-mdl.css?<?= $keyStringRand ?>" id="cssKnd">
    <!--<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">-->
    <link rel="stylesheet" href="/be/css/jquery-ui.css">
    <link rel="stylesheet" href="/be/perfect-scrollbar/css/perfect-scrollbar.min.css">
    <link rel="stylesheet" href="/be/materialui/css/materialize-0.97.7.css">
    <?php } ?>

    <script type="text/javascript">
        var BASE_WEB_ROOT="<?= $BASE_WEB_ROOT ?>";
        var BEUI_ROOT="<?= $BEUI_STATIC ?>";
        var STATUS_OK = 2;
        var STATUS_FAIL = 1;
        var ISLOGOUT = 9;
        var ROOTPAGE = '';
        var USER_ID = '<?= $USER_ID ?>';

        //datos de conexión
        var WS_URL_PORT = '<?= $WS_URL_PORT ?>';
        var WS_TOKEN_USER = '<?= $WS_TOKEN_USER ?>';
    </script>
    <!--<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.js"></script>-->
    <script type="text/javascript" src="/be/js/jszip.js"></script>
    <!-- highcharts -->
    <script src="/be/highcharts/highcharts.js"></script>
    <script src="/be/highcharts/treemap.js"></script>
    <script src="/be/highcharts/exporting.js"></script>
    <script src="/be/highcharts/accessibility.js"></script>
    
    <!--<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.min.js"></script>-->
    
</head>

<body>

    <div class="general-content pusher" id="general-content">

        <div id="loader-wrapper">
            <div id="loader"></div>
        </div>

        <div class="mdl-layout__container">
            <!--<div class="mdl-countdown-_ext"><span id="cdInfo"></span><span id="cdClock"></span></div>-->
            <div class="mdl-countdown-_ext" style="height: 48px;">
            	<div class="ui grid" style="height: 48px;">
            		<div class="computer only column row">
            			<div class="ui mini size vertical inverted header">
		            		<!--<i class="chalkboard teacher large icon link" onclick="verAreaTrabajo(<?= $Session_Datos ?>);"></i>-->
		            		<i class="chalkboard teacher large icon"></i>
		            		<div class="content"> <?= $Empresa ?> | <?= $Localidad ?>
		            			<div class="sub header"><span id="cdInfo"></span><span id="cdClock"></span></div>
		            		</div>
		            	</div>
            		</div>
            	</div>
            	
            </div>

            <!--<div class="mdl-layout mdl-js-layout mdl-layout--fixed-drawer mdl-layout--fixed-header">-->
            <div class="mdl-layout mdl-js-layout mdl-layout--fixed-header">

                <header class="mdl-layout__header mdl-layout__header-_ext">
                    <div class="mdl-layout__header-row">
                        <div class="mdl-layout-spacer"></div>
                        
                         <button  onclick="verNoticiaDashboard();" id="btnVerNoticiasDashboard" class="mdl-button mdl-js-button mdl-button--icon"
                            style="margin-right: 10px;">
                        	<i class="newspaper icon"></i></button>

                        <button onclick="requestFullScreen();" class="mdl-button mdl-js-button mdl-button--icon"
                            style="margin-right: 10px;" title="Pantalla completa"><span
                                class="material-icons">aspect_ratio</span></button>

                        <div id="BP_AgendaButton" class="material-icons mdl-js-button mdl-badge-_ext" data-badge="0"
                            style="margin-right: 10px;">event_note</div>
                        <ul id="BP_AgendaCotent"
                            class="mdl-menu mdl-menu--bottom-right mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext mdl-menu__main-notificacion-_ext"
                            for="BP_AgendaButton">
                            <li class="mdl-menu__item">No hay Eventos</li>
                        </ul>

                        
                      <!--  <div id="BP_ModalNoticias" onclick="activeModalNoticia();" class="material-icons mdl-js-button mdl-badge-_ext"
                            data-badge="0">calendar_today</div>-->
                        <!--<ul id="BP_NotificacionCotent"
                             class="mdl-menu mdl-menu--bottom-right mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext mdl-menu__main-notificacion-_ext"
                             for="BP_NotificacionButton">
                             <li class="mdl-menu__item">No hay Notificaciones</li>
                         </ul>-->

                         <button id="menuMainTopApp" class="mdl-button mdl-js-button mdl-button--icon">
                             <i class="material-icons">more_vert</i>
                         </button>
                         <ul class="mdl-menu mdl-menu--bottom-right mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext"
                             for="menuMainTopApp">
                             <li class="mdl-menu__item"><a href="#"><i class="material-icons">face</i> <span>Mi
                                         cuenta</span></a></li>
                            <!--<li class="mdl-menu__item"><a href="#main/asistencia"><i class="material-icons">perm_contact_calendar</i> <span>Asistencia</span></a></li>-->
                            <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a
                                    href="#main/comisiones-permisos"><i class="material-icons">today</i>
                                    <span>Comisiones y permisos</span></a></li>
                            <li class="mdl-menu__item"><a href="#main/agenda"><i
                                        class="material-icons">calendar_today</i> <span>Agenda</span></a></li>
                            <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a href="#main/actividades"><i
                                        class="material-icons">line_style</i> <span>Actividades</span></a></li>
                            <li class="mdl-menu__item"><a href="#main/helpdesk"><i
                                        class="material-icons">laptop_windows</i> <span>Helpdesk</span></a></li>
                            <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a
                                    href="#main/configuraciones"><i class="material-icons">settings_applications</i>
                                    <span>Configuraciones</span></a></li>
                            <li class="mdl-menu__item"><a href="/main/ws/log-off"><i
                                        class="material-icons">exit_to_app</i> <span>Cerrar sesión</span></a></li>
                        </ul>
                    </div>
                </header>

                <div id="mdlMainMenu" class="mdl-layout__drawer mdl-layout__drawer-_ext">
                    <span class="mdl-layout-title mdl-layout-title_ext"><?= constant('APP_TITLE_HEADER') ?></span>
                    <?= $menuPrincipal ?>
                </div>
                <main class="mdl-layout__content" style="background-color: #F0EDED;">
                    <div class="page-content mdl-main-content-_ext" id="content"></div>
                </main>
            </div>
        </div>

        <div id="BP_MainSnackBar" class="mdl-js-snackbar mdl-snackbar">
            <div class="mdl-snackbar__text"></div>
            <button class="mdl-snackbar__action" type="button"></button>
        </div>

        <section role="dialog" id="BP_DialogMain" class="aui-layer aui-dialog2 aui-dialog2-medium" data-aui-modal="true"
            aria-hidden="true"></section>
        <section role="dialog" id="BP_DialogMainLarge" class="aui-layer aui-dialog2 aui-dialog2-large"
            data-aui-modal="true" aria-hidden="true"></section>
        <section role="dialog" id="BP_DialogMainXlarge" class="aui-layer aui-dialog2 aui-dialog2-xlarge"
            data-aui-modal="true" aria-hidden="true"></section>

        <section role="dialog" id="BP_DialogAlert" class="aui-layer aui-dialog2 aui-dialog2-small" data-aui-modal="true"
            aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content">
                <p></p>
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <button type="button" id="BP_btnDialogAceptar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Aceptar</button>
                </div>
            </footer>
        </section>

        <section role="dialog" id="BP_DialogConfirm" class="aui-layer aui-dialog2 aui-dialog2-small"
            data-aui-modal="true" aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content">
                <p></p>
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <button type="button" id="BP_btnDialogConfirmar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Aceptar</button>
                    <button type="button" id="BP_btnDialogCancelar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
                </div>
            </footer>
        </section>

        <section role="dialog" id="BP_DialogPromptSmall" class="aui-layer aui-dialog2 aui-dialog2-small"
            data-aui-modal="true" aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content">
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <div id="BP_DialogPromptSmallSpinner" class="mdl-spinner mdl-js-spinner is-active"
                        style="float: left; margin-right: 10px; margin-top: 5px; display: none;"></div>
                    <button type="button" id="BP_btnDialogPromptSmallActualizar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>
                    <button type="button" id="BP_btnDialogPromptSmallCancelar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
                </div>
            </footer>
        </section>

        <section role="dialog" id="BP_DialogPromptMedium" class="aui-layer aui-dialog2 aui-dialog2-medium"
            data-aui-modal="true" aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content aui-dialog2-content_-ext-1">
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <!-- MDL Spinner Component -->
                    <div id="BP_DialogPromptMediumSpinner" class="mdl-spinner mdl-js-spinner is-active"
                        style="float: left; margin-right: 10px; margin-top: 5px; display: none;"></div>
                    <button type="button" id="BP_btnDialogPromptMediumActualizar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>
                    <button type="button" id="BP_btnDialogPromptMediumCancelar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
                </div>
            </footer>
        </section>

        <section role="dialog" id="BP_DialogPromptMediumDos" class="aui-layer aui-dialog2 aui-dialog2-medium"
            data-aui-modal="true" aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content aui-dialog2-content_-ext-1">
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <!-- MDL Spinner Component -->
                    <div id="BP_DialogPromptMediumDosSpinner" class="mdl-spinner mdl-js-spinner is-active"
                        style="float: left; margin-right: 10px; margin-top: 5px; display: none;"></div>
                    <button type="button" id="BP_btnDialogPromptMediumDosActualizar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>
                    <button type="button" id="BP_btnDialogPromptMediumDosCancelar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
                </div>
            </footer>
        </section>

        <section role="dialog" id="BP_DialogPromptXlarge" class="aui-layer aui-dialog2 aui-dialog2-xlarge"
            data-aui-modal="true" aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content aui-dialog2-content_-ext-2">
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <div id="BP_DialogPromptXlargeSpinner" class="mdl-spinner mdl-js-spinner is-active"
                        style="float: left; margin-right: 10px; margin-top: 5px; display: none;"></div>
                    <button type="button" id="BP_btnDialogPromptXlargeActualizar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>
                    <button type="button" id="BP_btnDialogPromptXlargeCancelar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
                </div>
            </footer>
        </section>

        <section role="dialog" id="BP_DialogPromptUsuarioInactivo" class="aui-layer aui-dialog2 aui-dialog2-small"
            data-aui-modal="true" aria-hidden="true">
            <header class="aui-dialog2-header">
                <h4 class="aui-dialog2-header-main"></h4>
            </header>
            <div class="aui-dialog2-content aui-dialog2-content_-ext-2">
            </div>
            <footer class="aui-dialog2-footer">
                <div class="aui-dialog2-footer-actions">
                    <div id="BP_DialogPromptUsuarioInactivoSpinner" class="mdl-spinner mdl-js-spinner is-active"
                        style="float: left; margin-right: 10px; margin-top: 5px; display: none;"></div>
                    <button type="button" id="BP_btnDialogPromptUsuarioInactivoActualizar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>
                    <button type="button" id="BP_btnDialogPromptUsuarioInactivoCancelar"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
                </div>
            </footer>
        </section>

        <div id="windowlocked"
            style="display:none; width: 100%; height: 100%; background-color: gray; opacity: 1; z-index: 2990; left: 0px; position: fixed; top: 0px;"
            aria-hidden="true"></div>

    </div>
    
    <div class="ui basic modal" id="modalInactividad">
    	<h2 class="ui icon header">
    		<i class="sign out alternate icon"></i>
    		<div class="content">
    			Se detectó que se ingreso con este usuario en otra maquina. <br>
    			<div class="ui active teal inline loader"></div> <br>
    			Cerrando Sesión...
    		</div>
    	</h2>
    </div>
    
    <div class="ui sidebar top menu aligned center" id="Session_SidebarAreaTrabajo">
    	<div class="ui segments" style="width: 100%;">
    		<div class="ui segment">
    			<h3 class="ui icon header" style="margin: 0;">
    				<div class="content" id="Session_User">
    					<i class="user icon"></i> <span> <?= $SessionUser ?> </span>
    				</div>
    			</h3>
    		</div>
    		<div class="ui horizontal stackable basic segments">
    			<div class="ui segment">
    				<div class="ui basic compact menu">
    					<div class="item">
    						<i class="building outline icon"></i> <span id="Session_Empresa"> <?php if ($SessionEmpresa) { ?> <?= $SessionEmpresa ?> <?php } else { ?> ----- <?php } ?> </span>
    						<div class="left aligned floating ui teal label">Empresa</div>
    					</div>
    				</div>
    			</div>
    			<div class="ui basic segment">
    				<div class="ui basic compact menu">
    					<div class="item">
    						<i class="map marked alternate icon"></i> <span id="Session_Localidad"> <?php if ($SessionLocalidad) { ?> <?= $SessionLocalidad ?> <?php } else { ?> ----- <?php } ?> </span>
    						<div class="left aligned floating ui teal label">Localidad</div>
    					</div>
    				</div>
    			</div>
    			<div class="ui basic segment">
    				<div class="ui basic compact menu">
    					<div class="item">
    						<i class="window maximize outline icon"></i> <span id="Session_Modulo"> <?php if ($SessionModulo) { ?> <?= $SessionModulo ?> <?php } else { ?> ----- <?php } ?> </span>
    						<div class="left aligned floating ui violet label">Modulo</div>
    					</div>
    				</div>
    			</div>
    			<div class="ui basic segment">
    				<div class="ui basic compact menu">
    					<div class="item">
    						<i class="window restore outline icon"></i> <span id="Session_SubModulo"> <?php if ($SessionSubModulo) { ?> <?= $SessionSubModulo ?> <?php } else { ?> ----- <?php } ?> </span>
    						<div class="left aligned floating ui violet label">Sub Modulo</div>
    					</div>
    				</div>
    			</div>
    			<div class="ui basic segment">
    				<div class="ui basic compact menu">
    					<div class="item">
    						<i class="id badge outline icon"></i> <span id="Session_Permiso"> <?php if ($SessionPermiso) { ?> <?= $SessionPermiso ?> <?php } else { ?> ----- <?php } ?> </span>
    						<div class="left aligned floating ui red label">Permiso</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    	
    	
    	
    	<!--<div class="ui stackable two inverted cards" style="min-width: 100%; margin: 0;">
    		<div class="card">
    			<div class="content">
    				
    				<div class="header">Root Root</div>
    				<div class="description">
    					
    					<div class="ui inverted segment">
    						<div class="ui inverted relaxed divided list">
    							<div class="item">
    								<div class="content">
    									<div class="header">Usuario: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">Cargo: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">Area: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">Tipo Trabajador: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    						</div>
    					</div>
    				
    				</div>
    			</div>
    		</div>
    		
    		<div class="card">
    			<div class="content">
    				<div class="description">
    					
    					<div class="ui inverted segment">
    						<div class="ui inverted relaxed divided list">
    							<div class="item">
    								<div class="content">
    									<div class="header">Empresa: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">Localidad: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">Modulo: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">SubModulo: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    							<div class="item">
    								<div class="content">
    									<div class="header">Permiso: <span class="ui info text">---</span></div>
    								</div>
    							</div>
    						</div>
    					</div>
    					
    				</div>
    			</div>
    		</div>
    	</div>-->
    </div>

    <script type="text/javascript" src="/be/js/LAB.min.js"></script>
    <script type="text/javascript" src="/be/js/push.min.js"></script>

    <script type="text/javascript">
    
    	// -------------- Datos Session - Modulo ---------------------- //
    	
	    function verAreaTrabajo(){
	    	
	    	$('#Session_SidebarAreaTrabajo').sidebar({
	    		transition: 'scale down'
	    	}).sidebar('toggle');
	    	
	    }
    
    
        var BP_DialogEditMediumSuccess = false;

        $LAB
            .script("/be/mdl/1.1.3/material.min.js")
            .script("/be/js/jquery-3.6.3.min.js")
            .script("https://cdn.hostper.com/fomantic/semantic.min.js")
            
            // Scripts para transportes //
            //.script("https://maps.googleapis.com/maps/api/js?key=AIzaSyCuS80ghnjYzHM1saEb2eVGB689FXo29n0&libraries=marker,places&v=beta&solution_channel=GMP_CCS_reversegeocoding_v2")
            .script("https://cdn.jsdelivr.net/npm/quagga/dist/quagga.min.js")
            .script("https://momentjs.com/downloads/moment-with-locales.js")
            .script("https://cdn.jsdelivr.net/npm/moment-timer/lib/moment-timer.js")
            //.script("/be/js/jquery-2.1.4.min.js")
            
            //.script("https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js")
            .script("/be/js/jquery-ui.min.js")
            .script("/be/js/underscore-min.js").wait()
            .script("/be/js/backbone-min.js").wait()
            .script("/be/newkendoui/js/kendo.all.min.js?<?= $keyStringRand ?>").wait()
            .script("/be/newkendoui/js/kendo.timezones.min.js").wait()
            .script("/be/newkendoui/js/cultures/kendo.culture.es-PE.min.js").wait()
            .script("/be/messenger/js/messenger.js")
            .script("/be/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js")
            .script("/be/js/jquery.fileDownload.js")
            .script("/be/chartjs/Chart.bundle.min.js")
            .script("/be/materialui/js/materialize-0.97.7.js")
        .script("/be/js/app.js?<?= $keyStringRand ?>").wait(function(){
        init();
        kendo.culture("es-PE");
        })
        .script("/be/pdf/pdf.min.js")
            .script("/be/pdf/pdf.worker.min.js")
            /*.script("/be/js/app-local-data.js?<?= $keyStringRand ?>")*/
            .script("/be/js/jquery.form.min.js")
        .script("/be/js/idle-timer.js?<?= $keyStringRand ?>").wait(function(){

        $(function() {
           /* 
            var intervalcont;
            
            intervalcont = setInterval(function () {
            	
                $.ajax({
                	method: 'POST',
                	url: '/main/ws/validar-usuario-key',
                	
                }).done(function(jsn) {
            	
            		if(jsn.status == 2){
            	
            			$("#modalInactividad").modal({
            				blurring: true,
            				closable: false,
            				 inverted: true
            			}).modal('show');
            			
            			clearInterval(intervalcont);
            			
            			
            			setTimeout(() => {
            				console.log('Recargando pagina...');
            				window.location.reload();
            			}, 5000);
            		}
                
                });	
            	
            }, 5000); */
        	

        	
            var docTimeout = 1320000; // esta conciderandose 22 min
            //var docTimeout = 5000;

            $.ajax({
                method: 'POST',
                url: '/main/ws/get-usuario-actividad',
            }).done(function(jsn) {
                console.log(jsn);
                if (jsn.actividad == 0) { //Inactivo pero recargó la página
                    $('#windowlocked').show();

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Usuario Inactivo',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptUsuarioInactivo',
                        contenido: {
                            url: '/main/wsg/ws/contenido-usuario-inactivo/',
                            datos: {

                            },
                            frmAjx: {
                                idFrm: '#BP_frmUsuarioInactivo',
                                success: function(data) {
                                    if (data.status == 1) {
                                        SetErrMDL('#BP_iptPassword', false);
                                    } else if (data.status == 2) {
                                        $.ajax({
                                            method: 'POST',
                                            url: '/main/ws/set-usuario-activo',
                                        }).done(function(jsn) {
                                            if (jsn.status == 2) {
                                                $('#windowlocked').hide();
                                            } else {
                                                window.location.reload();
                                            }
                                        });
                                    }
                                }
                            },
                            success: function() {
                                UpdateMDL();
                            }
                        },
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogPromptUsuarioInactivoActualizar',
                                visible: true,
                                texto: 'Ingresar'
                            },
                            cancelar: {
                                idCancelar: '#BP_btnDialogPromptUsuarioInactivoCancelar',
                                texto: 'Cerrar sesión',
                                click: function() {
                                    console.log("boton cerrar sesión");
                                    $.ajax({
                                        method: 'POST',
                                        url: '/main/ws/log-off',
                                    }).done(function(jsn) {
                                        window.location.reload();
                                    });
                                }
                            }
                        }
                    });
                }
            });
            console.log("la página ha cargado");

            $(document).on("idle.idleTimer", function(event, elem, obj) {
                //console.log('Inactivo');

                //alert('Su sesión esta por terminar, debido a la inactividad en el sistema');

                $.ajax({
                    method: 'POST',
                    url: '/main/ws/set-usuario-inactivo',
                }).done(function(jsn) {
                    if (jsn.status == 2) {
                    	//clearInterval(intervalcont);
                        $('#windowlocked').show();

                        MainDialog({
                            tipo: 'prompt',
                            titulo: 'Usuario Inactivo',
                            tipoContenido: 'ajax',
                            idDialog: '#BP_DialogPromptUsuarioInactivo',
                            contenido: {
                                url: '/main/wsg/ws/contenido-usuario-inactivo/',
                                datos: {

                                },
                                frmAjx: {
                                    idFrm: '#BP_frmUsuarioInactivo',
                                    success: function(data) {
                                        if (data.status == 1) {
                                            SetErrMDL('#BP_iptPassword', false);
                                        } else if (data.status == 2) {
                                            $.ajax({
                                                method: 'POST',
                                                url: '/main/ws/set-usuario-activo',
                                            }).done(function(jsn) {
                                                if (jsn.status == 2) {
                                                    $('#windowlocked')
                                                        .hide();
                                                } else {
                                                    window.location
                                                        .reload();
                                                }
                                            });
                                        }
                                    }
                                },
                                success: function() {
                                    UpdateMDL();
                                }
                            },
                            botones: {
                                aceptar: {
                                    idAceptar: '#BP_btnDialogPromptUsuarioInactivoActualizar',
                                    visible: true,
                                    texto: 'Ingresar'
                                },
                                cancelar: {
                                    idCancelar: '#BP_btnDialogPromptUsuarioInactivoCancelar',
                                    texto: 'Cerrar sesión',
                                    click: function() {
                                        console.log("boton cerrar sesión");
                                        $.ajax({
                                            method: 'POST',
                                            url: '/main/ws/log-off',
                                        }).done(function(jsn) {
                                            window.location.reload();
                                        });
                                    }
                                }
                            }
                        });
                    } else {
                        window.location.reload();
                    }
                });

            });

            $(document).on("active.idleTimer", function(event, elem, obj, triggerevent) {
                //console.log('Activo');
            });

            $(document).idleTimer(docTimeout);
        });

        $('#loader-wrapper').fadeOut(); // Cerrar el preloader
        })
        .script("/be/aui/js/aui.js")
            .script("/be/aui/js/aui-experimental.js")
            .script("/be/js/list.min.js")
            .script("/be/js/app-ws.js?<?= $keyStringRand ?>")
            .script("/be/countdown/jquery.countdown.min.js").wait(function() {
                var _urlJsonPeriodoActual = '/main/ws/get-datos-periodo-semana-json';
                iniCountDown(_urlJsonPeriodoActual);

            });
           
         
    </script>

    <script>
        // Para pantalla completa
        function requestFullScreen() {

            var el = document.body;

            // Supports most browsers and their versions.
            var requestMethod = el.requestFullScreen || el.webkitRequestFullScreen || el.mozRequestFullScreen || el
                .msRequestFullScreen;

            if (requestMethod) {
                // Native full screen.
                requestMethod.call(el);
            } else if (typeof window.ActiveXObject !== "undefined") {
                // Older IE.
                var wscript = new ActiveXObject("WScript.Shell");

                if (wscript !== null) {
                    wscript.SendKeys("{F11}");
                }
            }
        }

        Push.Permission.request();
        
        
    </script>

    <style type="text/css">
        #atlwdg-trigger {
            z-index: 9999;
        }
        
        	.modal {
		left: auto;
		right: auto;
	}

    </style>
</body>

</html>