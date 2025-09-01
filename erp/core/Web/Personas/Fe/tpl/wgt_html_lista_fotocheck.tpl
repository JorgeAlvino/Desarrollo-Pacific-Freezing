<link rel="stylesheet" href="/fotocheck/css/fotocheck.css?{{ randomString }}" />
<style>
    table {
        width: 100%;
        /*font-size: 0.750em;*/
        /*font-family: 'Courier';*/
        /*font-family: "Courier New", Courier, monospace;*/
        /*font-family: "Times New Roman", Georgia, Serif;*/
        font-family: verdana, arial, sans-serif;
        /*font-family: "Lucida Console", Monaco, monospace;*/
        /*text-transform: uppercase;*/
        letter-spacing: 1.2pt;
        /*ojo*0.5pt*/
        border-collapse: collapse;
        margin-bottom: 10px;
        /*font-weight: 400;*/
    }

    table>thead>tr>th {
        border-bottom: 1px solid #000;
        border-top: 1px solid #000;
        padding: 5px 2px;
    }

    table>tbody>tr>td {
        padding: 5px;
    }

    table>tfoot>tr>td {
        border-top: 1px solid #000;
        padding: 5px;
    }
</style>
<html>

<body>
    <div style="width: 100%;">
        {% for rsPersona in rsPersonas %}
        <div style="float:left; width: 360px; padding: 5px;">
            {{ rsPersona['fotocheck_html'] }}
        </div>
        {% endfor %}
    </div>
</body>
<html>