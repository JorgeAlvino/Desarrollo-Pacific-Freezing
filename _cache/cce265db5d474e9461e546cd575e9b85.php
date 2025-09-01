<html>

<style>
        /* Estilo para las tablas */
        table {
            display: inline-block; /* Cambiar el flujo a horizontal */
            margin-right: 20px; /* Espacio entre las tablas */
            vertical-align: top; /* Alineación vertical superior */
            text-align: center;
            margin: 2px;
            font-family: Courier New;
        }

        img {
        	width: 100px;
        }
        
 
        
    </style>

<body>

	<?php foreach ($rsTarjetaTransporte as $TarjetaTransporte) { ?>
		
		<table>
			<tr>
				<td rowspan="3"><img src="https://img.freepik.com/vector-premium/icono-bus_609277-1777.jpg"></td>
				<td><b>Tarjeta <?= $rsLocalidad['loc_nombre'] ?></b></td>
			</tr>	
			<tr>
				<td class="codeBar"><b><?= $TarjetaTransporte['tar_tan_codigo'] ?></b></td>
			</tr>
			<tr>
				<td class="codeBar"><?= $TarjetaTransporte['barcode'] ?></td>
			</tr>
		</table>
		
	<?php } ?>
</body>
</html>