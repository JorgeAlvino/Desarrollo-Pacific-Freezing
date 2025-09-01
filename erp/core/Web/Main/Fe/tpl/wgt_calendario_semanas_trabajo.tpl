<style>
h2{
	font-family: 'sans-serif';
	text-align: center;
	margin-bottom: 10px;
}
.mdl-cell, .mdl-cell .mdl-grid{
	float: left;
	width: 100%;	
}
.mdl-cell .mdl-cell{
	float: left;
	width: 23%;
	display: inline-block;
	height: 190px;
	margin: 10px 10px;

}
.mdl-cell .mdl-cell table{
	width: 100%;
	border-collapse: collapse;
	font-family: 'sans-serif';
	font-size: 0.79em;
}
.mdl-cell .mdl-cell table caption{
	padding: 10px; 
	text-transform: uppercase;
	font-weight: 700;
	background-color: #1a5276;
	color: #FFF;
	border-radius: 8px 8px 0px 0px;
}
.mdl-cell .mdl-cell table th{
	padding: 5px;
}
.mdl-cell .mdl-cell table td{
	border: 1px solid #d6dbdf;
	padding: 5px;
	text-align: center;
}
.mdl-cell .mdl-cell table td.nro{
	font-weight: 700;
	border: none;
}
.mdl-cell .mdl-cell table td.dom{
	font-weight: 700;
	background-color: #d6dbdf;
	border: 1px solid #FFF;
}
</style>

<div class="mdl-cell mdl-cell--12-col mdl-card mdl-shadow--2dp">
<div class="mdl-grid">
<h2>CALENDARIO PROCESOS 2017</h2>
{% for itemCalendario in calendario %}
	<div class="mdl-cell mdl-cell--4-col">
		<table class="mdl-data-table mdl-js-data-table">
			<caption>{{ itemCalendario['nombre_mes'] }}</caption>
			<thead>
	      <tr>
	        <th>N°</th>
	        <th>J</th>
	        <th>V</th>
	        <th>S</th>
	        <th>D</th>
	        <th>L</th>
	        <th>M</th>
	        <th>M</th>
	      </tr>
	    </thead>
	    <tbody>
	    {% for key, itemSemana in itemCalendario['semanas'] %}
	    	<tr>
	    	<td class="nro">{{ key }}</td>
	    	{% for kdia, itemDia in itemSemana %}
	    		{% if kdia == 'D' %}
	    	<td class="dom">{{ itemDia }}</td>
	    		{% else %}
	    	<td>{{ itemDia }}</td>
	    		{% endif %}
	    	{% endfor %}
	    	</tr>
	    {% endfor %}
	    </tbody>
		</table>
	</div>
{% endfor %}
</div>
</div>