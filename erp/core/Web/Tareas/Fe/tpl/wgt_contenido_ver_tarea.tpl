<div class="mdl-grid">
	<div class="mdl-cell mdl-cell--12-col">
		
			<div class="mdl-grid">
				<div class="mdl-cell mdl-cell--4-col graybox">
        			<p><small><strong>Módulo:</strong></small></p>
        			<p>{{datos['mod_nombre']}}</p>
    			</div>
    			<div class="mdl-cell mdl-cell--3-col graybox">
        			<p><small><strong>Estado:</strong></small></p>
        			<p>{{datos['tar_estado']}}</p>
    			</div>
    			<div class="mdl-cell mdl-cell--3-col graybox">
    				<p><small><strong>Aviso:</strong></small></p>
        			<p>{{datos['tar_tipo']}}</p>
    			</div>
    			<div class="mdl-cell mdl-cell--2-col">
					<p><small><strong>Fecha límite:</strong></small></p>
        			<p>{% if datos['tar_fecha_limite'] != '' %}{{datos['tar_fecha_limite']}} {% else %} --- {% endif %}</p>
				</div>
				
			</div>
		
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		
			<div class="mdl-grid">
				<div class="mdl-cell mdl-cell--4-col graybox">
        			<p><small><strong>Empresa:</strong></small></p>
        			<p>{{datos['emp_nombre']}}</p>
    			</div>
    			<div class="mdl-cell mdl-cell--3-col graybox">
        			<p><small><strong>Localidad:</strong></small></p>
        			<p>{{datos['loc_nombre']}}</p>
    			</div>
				<div class="mdl-cell mdl-cell--3-col graybox">
    				<p><small><strong>Codigo:</strong></small></p>
        			<p>{{datos['tar_item_id']}} {% if datos['tar_sub_item_id'] != '' %} - {{ datos['tar_sub_item_id'] }} {% endif %}</p>
    			</div>
    			<div class="mdl-cell mdl-cell--2-col">
					<p><small><strong>Tipo Documento:</strong></small></p>
        			<p>{{documento['tdo_nombre']}}</p>
				</div>
		
    			
    		
				
			</div>
		
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<hr>
	</div>
		<div class="mdl-cell mdl-cell--12-col">
		<p><small><strong>Registrado por:</strong></small></p>
	</div>
	
	
	<div class="mdl-cell mdl-cell--6-col">
		
		<div class="mdl-grid ">
			
			<div class="mdl-cell mdl-cell--12-col">
				<ul class="demo-list-two mdl-list" style="border-right: 1px solid;">
				  <li class="mdl-list__item mdl-list__item--two-line" >
				    <span class="mdl-list__item-primary-content">
				      <i class="material-icons mdl-list__item-icon" style="color: blue;">add_task</i>
				      <span style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">{{datos['prs_nombres']}} {{datos['prs_apellido_paterno']}}</span>
				      <span class="mdl-list__item-sub-title">{{ rsOrganizacionPrincipalCreador['organizacion'] }} - {{ rsEmpresaPrincipalCreador['cargo'] }}</span>
				    </span>
				    <span class="mdl-list__item-secondary-content">
				    </span>
				  </li>
				</ul>
			</div>
			
		</div>
	</div>
	
	<div class="mdl-cell mdl-cell--6-col">
		
		<div class="mdl-grid">
			
			<div class="mdl-cell mdl-cell--6-col">
        		<p><small><strong>Estado inicial del proceso:</strong></small></p>
        		<p>{% if datos['hito_creado'] != '' %} {{ datos['hito_creado'] }} {% else %} --- {% endif %}</p>
    		</div>
    		<div class="mdl-cell mdl-cell--6-col">
        		<p><small><strong>Fecha creada:</strong></small></p>
        		<p>{{datos['tar_fecha_registro']}}</p>
    		</div>
    		<div class="mdl-cell mdl-cell--12-col">
    			<hr>
    		</div>
			
		</div>
		
	</div>
	
	<div class="mdl-cell mdl-cell--12-col">
		<p><small><strong>Completado por:</strong></small></p>
	</div>
	
	<div class="mdl-cell mdl-cell--6-col">
		
		<div class="mdl-grid ">
			
			<div class="mdl-cell mdl-cell--12-col">
				<ul class="demo-list-two mdl-list" style="border-right: 1px solid;">
				  <li class="mdl-list__item mdl-list__item--two-line" >
				    <span class="mdl-list__item-primary-content">
				    	{% if datos['tar_prs_id_completado'] != '' %}
				    		<i class="material-icons mdl-list__item-icon" style="color: green;">done</i>
				    		<span style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">{{datos['prs_nombres_']}} {{datos['prs_apellido_paterno_']}}</span>
				    		<span class="mdl-list__item-sub-title">{{ rsOrganizacionPrincipalCompleto['organizacion'] }} - {{ rsEmpresaPrincipalCompleto['cargo'] }}</span>
				    	{% else %}
				    		<i class="material-icons mdl-list__item-icon" style="color: grey;">hourglass_empty</i>  <!--priority_high-->
				    		<span>---</span>
				    		<span class="mdl-list__item-sub-title">---</span>
				    	{% endif %}
				    </span>
				    <span class="mdl-list__item-secondary-content">
				    </span>
				  </li>
				</ul>
			</div>
			
		</div>
	</div>
	
	<div class="mdl-cell mdl-cell--6-col">
		
		<div class="mdl-grid">
			
			<div class="mdl-cell mdl-cell--6-col">
        		<p><small><strong>Estado final del proceso:</strong></small></p>
        		<p>{% if datos['hito_asignado'] != '' %} {{ datos['hito_asignado'] }} {% else %} --- {% endif %}</p>
    		</div>
    		<div class="mdl-cell mdl-cell--6-col">
        		<p><small><strong>Fecha completado:</strong></small></p>
        		<p>{% if datos['tar_fecha_completado'] != '' %} {{datos['tar_fecha_completado']}} {% else %} --- {% endif %}</p>
    		</div>
    		<div class="mdl-cell mdl-cell--12-col">
    			<hr>
    		</div>
			
		</div>
		
	</div>

	
</div>

