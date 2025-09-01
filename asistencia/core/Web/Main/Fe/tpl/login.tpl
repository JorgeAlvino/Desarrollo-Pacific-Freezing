<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="ERP">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>{{ titulo }}</title>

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

    <!-- SEO: If your mobile URL is different from the desktop URL, add a canonical link to the desktop page https://developers.google.com/webmasters/smartphone-sites/feature-phones -->
    <!--
    <link rel="canonical" href="http://www.example.com/">
    -->

    <link rel="stylesheet" href="/be/fonts/source_sans_pro.css">
    <link rel="stylesheet" href="/be/fonts/material_icons.css">
    <!--<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:regular,bold,italic,thin,light,bolditalic,black,medium&amp;lang=en">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel='stylesheet prefetch' href='https://cdnjs.cloudflare.com/ajax/libs/dialog-polyfill/0.4.2/dialog-polyfill.min.css'>-->
    <link rel="stylesheet" href="/assets/default/css/asistencia-mdl-1.2.css">
    <link rel="stylesheet" href="/assets/default/css/extended-mdl.css?2">
    
    
    <link href="https://cdn.hostper.com/fomantic/semantic.min.css" rel="stylesheet" type="text/css" />
    <!-- Square card -->
    <style>    
    .demo-card-square .mdl-card__title {
      height: 160px;
      color: #fff;
      background: url('/img/ocean-flat.jpg') center;
    }
    .img-space{
      margin-left: 10px;
      margin-right: 10px;
    }
    </style>
  </head>
  <body>
    <div class="mdl-layout__container">
      <div class="mdl-layout mdl-js-layout">
        <main class="mdl-layout__content">
          <form class="mdl-grid" id="loginForm" action="{#BASE_WEB_ROOT#}/main/ws/do-login" method="post" autocomplete="off">
            <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center"><img src="/img/new_pacific_freezing.jpg" width="150px" alt=""></div>
              <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center mdl-color-text--grey-400">
              	<h3 class="ui icon header">
              		<i class="address card outline icon"></i>
              		<div class="content">
              			Sistema de Gestion de Asistencia
              			<div class="sub header"></div>
              		</div>
              	</h3>
              	</div>
              
            <div class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-cell--hide-phone"></div> 
            
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center mdl-color-text--grey-500">                
                <!--<div id="p2" class="mdl-progress mdl-js-progress mdl-progress__indeterminate"></div>-->
                
                <div class="card">
                	<br>
                	<div class="description">
                	<div class="ui fluid icon input">
                		<input type="text" placeholder="Usuario" name="iptUsuario" id="iptUsuario" required>
                		<i class="user icon" style="color: blue"></i>
                	</div>
                	<br>
                	<div class="ui fluid icon input">
                		<input type="password" placeholder="Contraseña" name="iptPassword" id="iptPassword" required>
                		<i class="key icon" style="color: green"></i>
                	</div>
                	<br>
                <!--	
                	<select class="ui fluid selection dropdown" name="iptLocalidad" id="iptLocalidad" required>
                		<option value="">Localidad</option>
                		<option value="1">Lima</option>
                		<option value="2">Paita</option>
                		<option value="3">Sullana</option>
                		<option value="4">Chalacala</option>
                	</select>
                	
                	<br>-->
                	</div>
                	<div class="ui green button" id="btnInicarSesion">
                		<i class="sign in alternate icon"></i>
                		Ingresar
                	</div>
                </div>
                
              </div>
              <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
              <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-cell--hide-phone"></div> 


              <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                <img class="img-space" src="/img/new_pacific_freezing.jpg" width="80px" alt="">
                <img class="img-space" src="/img/pacific_farms_min.png" width="80px" alt="">
                <img class="img-space" src="/img/new_maishi.jpg" width="80px" alt="">
                <img class="img-space" src="/img/new_marco_campo.jpg" width="80px" alt="">
              </div>

          </form>
        </main>
      </div>
    </div>

  <!--<script src='https://cdnjs.cloudflare.com/ajax/libs/dialog-polyfill/0.4.2/dialog-polyfill.min.js'></script>
  <script src="https://code.getmdl.io/1.1.3/material.min.js"></script>
  <script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>-->
  <script src="/be/mdl/1.1.3/material.min.js"></script>
  <script src="/be/js/jquery-3.3.1.min.js"></script>
  
  <script src="/be/js/jquery.form.min.js"></script>
  <script src="/be/js/app-local-data.js?{{ keyStringRand }}"></script>
  
  <script src="https://cdn.hostper.com/fomantic/semantic.min.js"></script>
  
  <script type="text/javascript">
  
  $(function() {
  	
  	$('.ui.dropdown').dropdown();
  	

    {% if tokken != '' %}
      location.href = '/main/svc/auto-login/{{ tokken }}';
    {% endif %}

  
    $('#loginForm').ajaxForm({
	    dataType: 'json',
	    success: function (data) {
	      if (data.status == 1) {
	      	
	      	$.each(data.error, function(index, value){
	      		
	      		$("#"+index).parent().removeClass('success');
	      		$("#"+index).parent().addClass('error');
	      		
	      		$.toast({
	      			class: 'error',
	      			message: value
	      		});
	      		
	      	});
	      	
	      	$.each(data.check, function(index, value){
	      		
	      		$("#"+index).parent().removeClass('error');
	      		$("#"+index).parent().addClass('success');
	      		
	      		
	      	});
	      

	      } else if (data.status == 2) {
	        location.href='/main/new-main/';
	      }

	    }

  	});
  	
  	

    $('#iptUsuario').change(function(){      
      $('#LG_cntAvatar').load('/main/svc/preview-avatar', {usuario: $(this).val()});
    });

  $( "#btnInicarSesion" ).click(function(e){
  	e.preventDefault();
  	$('#loginForm').submit();
  	
  });
  
  $("#iptPassword").keypress(function(e){
  	
  	if (e.which == 13) { //cuando es ENTER
  		$('#loginForm').submit();
  	}
  	
  });
  
  $("#iptUsuario").keypress(function(e){
  	
  	if (e.which == 13) { //cuando es ENTER
  		$('#loginForm').submit();
  	}
  	
  });
	
    //setInterval( "autoLoging()", 6000 );

  });
/*
  function autoLoging()
  {
    $.ajax({
        method: 'POST',
        url: '/main/ws/auto-login'
      })
      .done(function(jsn){
        console.log(jsn);

        if(jsn.status == 1)
        {
         //location.href='/';
        }

        if(jsn.status == 2)
        {
          location.href = '/';
        }

      });
  }*/

</script>

  </body>
</html>
