<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Notificaci&oacute;n de Programaci&oacute;n de Exportaciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        .email-header {
            background-color: #007bff;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .email-body {
            padding: 20px;
            color: #333333;
            line-height: 1.6;
        }
        .email-footer {
            background-color: #f4f4f4;
            text-align: center;
            padding: 10px;
            font-size: 12px;
            color: #666666;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Notificaci&oacute;n de Ventas</h1>
        </div>
        <div class="email-body">
            <p>Estimado/a,</p>
            <p>Le informamos que se ha <b>{{ programacion['edo_nombre']}}</b> una programaci&oacute;n. A continuaci&oacute;n, encontrar&aacute; los detalles:</p>
            <ul>
                <li><strong>Semana:</strong> {{ programacion['ven_prog_semana']}} </li>
                <li><strong>Empresa:</strong> {{ empresa }}</li>
                <li><strong>Localidad:</strong> {{ localidad }}</li>
            </ul>
            <p>Por favor, revise los detalles y continue con el proceso de la programaci&oacute;n.</p>
            <a href="{{ url }}" class="button">Ver Detalles</a>
        </div>
        <div class="email-footer">
            <p>Este es un mensaje generado autom&aacute;ticamente. Por favor, no responda a este correo.</p>
        </div>
    </div>
</body>
</html>