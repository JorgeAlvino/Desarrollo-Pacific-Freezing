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
	
	
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="/login/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="/login/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="/login/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="/login/vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="/login/css/util.css">
	<link rel="stylesheet" type="text/css" href="/login/css/main.css">
	
	
    <link rel="stylesheet" href="/be/fonts/source_sans_pro.css">
    <link rel="stylesheet" href="/be/fonts/material_icons.css">
    <link rel="stylesheet" href="/assets/default/css/mdl-1.2.css">
    <link rel="stylesheet" href="/assets/default/css/extended-mdl.css">
 
</head>
<body>
    
    
    <div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-pic js-tilt" data-tilt id="LG_cntAvatar">
					 <div class="" id="LG_cntAvatar" style="text-align: center;">
					 	<i class="material-icons mdl-avatar-_ext" style="margin: 30%; width: 150px; height: 150px; font-size: 150px;">person</i>
					 </div>
				</div>

				<form class="login100-form validate-form" id="loginForm" action="{#BASE_WEB_ROOT#}/main/ws/do-login" method="post" autocomplete="off">
					<span class="login100-form-title">
						Sistema Integrado de Gestión
					</span>

					<div class="wrap-input100 validate-input" data-validate = "Ingrese su usuario.">
						<input class="input100" type="text" name="iptUsuario" placeholder="Usuario" id="iptUsuario">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-user" aria-hidden="true"></i>
						</span>
					</div>
					<div class="wrap-input100 validate-input" data-validate = "Ingrese la contraseña">
						<input class="input100" type="password" name="iptPassword" placeholder="Contraseña" id="iptPassword">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					</div>
					
					<div class="container-login100-form-btn" id="btnInicarSesion">
						<button class="login100-form-btn">
							Ingresar
						</button>
					</div>

					<div class="text-center p-t-12">
						<span class="txt1">
							Acceda para continuar en el sistema
						</span>
					</div>
				</form>
			</div>
		</div>
	</div>
	
	
	<!--===============================================================================================-->	
	<script src="/login/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="/login/vendor/bootstrap/js/popper.js"></script>
	<script src="/login/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="/login/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="/login/vendor/tilt/tilt.jquery.min.js"></script>
	<script >
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
<!--===============================================================================================-->
	<script src="/login/js/main.js"></script>

    <script src="/be/js/jquery.form.min.js"></script>

    <script type="text/javascript">
        $(function() {

            $('#loginForm').ajaxForm({
                dataType: 'json',
                success: function (data) {
                    if (data.status == 1) {
                        msg = data.data.loginmsg;
						alert(msg);
                        $('#errorLogin').html(msg);
                        //$('#error_login').show();
                        
                        $('#login-form').clearForm();

                    } else if (data.status == 2) {
                        var url = location.href;                        
                        window.location.href = url;
                        window.location.reload();
                    }

                }

            });

            $('#iptUsuario').change(function(){      
                $('#LG_cntAvatar').load('/main/svc/preview-avatar', {usuario: $(this).val()});
            });

        //$( "#btnInicarSesion" ).on( "click", function() {
          //      $('#loginForm').submit();
           // });

        });
    </script>

</body>
</html>
