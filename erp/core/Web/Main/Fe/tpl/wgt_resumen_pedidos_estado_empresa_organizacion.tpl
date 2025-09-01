{% if tipoUsuario == 1 %}
<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
          <h6 class="mdl-title-color-primary_ext">Resumen de los pedidos de {{ datosPersona['prs_nombres'] }} {{ datosPersona['prs_apellido_paterno'] }} {{ datosPersona['prs_apellido_materno'] }}</h6>          
        </div>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Registrados</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoRegistrado" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">        
              <h2>{{ datosEstadoRegistrado['nro_parcial'] }}</h2>
            </div>      
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Ingresados</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoIngresado" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">        
              <h2>{{ datosEstadoIngresado['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">        
              <h6>P. Aprobados</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAprobado" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAprobado['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Aten. Parcial</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAparcial" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAparcial['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Atendidos</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAtendido" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAtendido['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Total</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartPedidoTotal" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoTotal['nro_total'] }}</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
          <div class="mdl-grid">
            <h6>Tipo atención</h6>
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartTipoAtencion" width="100" height="44" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <script type="text/javascript" charset="utf-8">
    function chartPedidosEstadosOperador()
    {
    {% if datosEstadoRegistrado != '' %}
      var chartEstadoRegistrado = new Chart($('#DB_ChartEstadoRegistrado'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoRegistrado['nro_parcial'] }}, {{ datosEstadoRegistrado['nro_diferencia'] }}],
            backgroundColor: [
              "#eb984e",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#f0b27a",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoIngresado != '' %}
      var chartEstadoIngresado = new Chart($('#DB_ChartEstadoIngresado'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoIngresado['nro_parcial'] }}, {{ datosEstadoIngresado['nro_diferencia'] }}],
            backgroundColor: [
              "#af7ac5",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#c39bd3",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAprobado != '' %}
      var chartEstadoAprobado = new Chart($('#DB_ChartEstadoAprobado'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAprobado['nro_parcial'] }}, {{ datosEstadoAprobado['nro_diferencia'] }}],
            backgroundColor: [
              "#5499c7",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#7fb3d5",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAparcial != '' %}
      var chartEstadoAparcial = new Chart($('#DB_ChartEstadoAparcial'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAparcial['nro_parcial'] }}, {{ datosEstadoAparcial['nro_diferencia'] }}],            
            backgroundColor: [
              "#ec7063",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#f1948a",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAtendido != '' %}
      var chartEstadoAtendido = new Chart($('#DB_ChartEstadoAtendido'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAtendido['nro_parcial'] }}, {{ datosEstadoAtendido['nro_diferencia'] }}],            
            backgroundColor: [
              "#48c9b0",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#76d7c4",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoTotal != '' %}
      var chartPedidoTotal = new Chart($('#DB_ChartPedidoTotal'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{            
            data: [{{datosEstadoTotal['total_registrado']}},{{datosEstadoTotal['total_ingresado']}},{{datosEstadoTotal['total_aprobado']}},{{datosEstadoTotal['total_aparcial']}},{{datosEstadoTotal['total_atendido']}}],
            backgroundColor: [
              "#eb984e",
              "#af7ac5",
              "#5499c7",
              "#ec7063",
              "#48c9b0"
            ],
            hoverBackgroundColor:[
              "#f0b27a",
              "#c39bd3",
              "#7fb3d5",
              "#f1948a",
              "#76d7c4"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoPedidoNormal != '' and datosEstadoPedidoUrgencia != '' and datosEstadoPedidoEmergencia != '' %}
      var chartTipoAtencion = new Chart($('#DB_ChartTipoAtencion'), {
        type: 'bar',
        data: {
          labels: ["Registrados", "Ingresados", "Aprobados", "A. Parcial", "Atendidos"],
          datasets: [
            {
              label: "Normal",
              backgroundColor: "#2e86c1",
              data: [{{datosEstadoPedidoNormal['registrado']}}, {{datosEstadoPedidoNormal['ingresado']}}, {{datosEstadoPedidoNormal['aprobado']}}, {{datosEstadoPedidoNormal['aparcial']}}, {{datosEstadoPedidoNormal['atendido']}}]
            },
            {
              label: "Urgencia",
              backgroundColor: "#f5b041",
              data: [{{datosEstadoPedidoUrgencia['registrado']}}, {{datosEstadoPedidoUrgencia['ingresado']}}, {{datosEstadoPedidoUrgencia['aprobado']}}, {{datosEstadoPedidoUrgencia['aparcial']}}, {{datosEstadoPedidoUrgencia['atendido']}}]
            },
            {
              label: "Emergencia",
              backgroundColor: "#c0392b",
              data: [{{datosEstadoPedidoEmergencia['registrado']}}, {{datosEstadoPedidoEmergencia['ingresado']}}, {{datosEstadoPedidoEmergencia['aprobado']}}, {{datosEstadoPedidoEmergencia['aparcial']}}, {{datosEstadoPedidoEmergencia['atendido']}}]
            }
          ]
        },
        options: {        
          responsive: true,
          maintainAspectRatio: true,        
          scales: {
            yAxes: [{
              ticks: {
                min: 0/*,
                stepSize: 50*/
              }
            }]
          },
          legend: {
            display: true
          },
          tooltips: {
            enabled: true
          }
        }
      });
    {% endif %}
    }
  </script>
{% elseif tipoUsuario == 2 %}
<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
          <h6 class="mdl-title-color-primary_ext">Resumen de Pedidos de {{ datosEmpresa['emp_nombre'] }} - {{ datosEmpresaOrganizacion['emo_organizacion'] }}</h6>
        </div>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-grid mdl-grid--no-spacing">      
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Por Atender</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAprobadoAlmacenero" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">        
              <h2>{{ datosEstadoAprobado['nro_parcial'] }}</h2>
            </div>      
          </div>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Aten. Parcial</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAparcialAlmacenero" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">        
              <h2>{{ datosEstadoAparcial['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">        
              <h6>P. Atendidos</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAtendidoAlmacenero" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAtendido['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Total</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartPedidoTotalAlmacenero" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoTotal['nro_total'] }}</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
          <div class="mdl-grid">
            <h6>Tipo atención</h6>
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartTipoAtencionAlmacenero" width="100" height="44" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <script type="text/javascript" charset="utf-8">
    function chartPedidosEstadosAlmacenero()
    {
    {% if datosEstadoAprobado != '' %}
      var chartEstadoAprobadoAlmacenero = new Chart($('#DB_ChartEstadoAprobadoAlmacenero'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAprobado['nro_parcial'] }}, {{ datosEstadoAprobado['nro_diferencia'] }}],
            backgroundColor: [
              "#5499c7",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#7fb3d5",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAparcial != '' %}
      var chartEstadoAparcialAlmacenero = new Chart($('#DB_ChartEstadoAparcialAlmacenero'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAparcial['nro_parcial'] }}, {{ datosEstadoAparcial['nro_diferencia'] }}],
            backgroundColor: [
              "#ec7063",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#f1948a",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAtendido != '' %}
      var chartEstadoAtendidoAlmacenero = new Chart($('#DB_ChartEstadoAtendidoAlmacenero'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAtendido['nro_parcial'] }}, {{ datosEstadoAtendido['nro_diferencia'] }}],
            backgroundColor: [
              "#48c9b0",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#76d7c4",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoTotal != '' %}
      var chartPedidoTotalAlmacenero = new Chart($('#DB_ChartPedidoTotalAlmacenero'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoTotal['total_aprobado'] }}, {{ datosEstadoTotal['total_aparcial'] }}, {{ datosEstadoTotal['total_atendido'] }}],
            backgroundColor: [
              "#5499c7",
              "#ec7063",
              "#48c9b0"
            ],
            hoverBackgroundColor:[
              "#7fb3d5",
              "#f1948a",
              "#76d7c4"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}    

    {% if datosEstadoPedidoNormal != '' and datosEstadoPedidoUrgencia != '' and datosEstadoPedidoEmergencia != '' %}
      var chartTipoAtencionAlmacenero = new Chart($('#DB_ChartTipoAtencionAlmacenero'), {
        type: 'bar',
        data: {
          labels: ["Aprobados", "A. Parcial", "Atendidos"],
          datasets: [
            {
              label: "Normal",
              backgroundColor: "#2e86c1",
              data: [{{datosEstadoPedidoNormal['aprobado']}}, {{datosEstadoPedidoNormal['aparcial']}}, {{datosEstadoPedidoNormal['atendido']}}]
            },
            {
              label: "Urgencia",
              backgroundColor: "#f5b041",
              data: [{{datosEstadoPedidoUrgencia['aprobado']}}, {{datosEstadoPedidoUrgencia['aparcial']}}, {{datosEstadoPedidoUrgencia['atendido']}}]
            },
            {
              label: "Emergencia",
              backgroundColor: "#c0392b",
              data: [{{datosEstadoPedidoEmergencia['aprobado']}}, {{datosEstadoPedidoEmergencia['aparcial']}}, {{datosEstadoPedidoEmergencia['atendido']}}]
            }
          ]
        },
        options: {        
          responsive: true,
          maintainAspectRatio: true,        
          scales: {
            yAxes: [{
              ticks: {
                min: 0/*,
                stepSize: 50*/
              }
            }]
          },
          legend: {
            display: true
          },
          tooltips: {
            enabled: true
          }
        }
      });
    {% endif %}
    }
  </script>
{% elseif tipoUsuario == 3 %}
<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
          <h6 class="mdl-title-color-primary_ext">Resumen de Pedidos de {{ datosEmpresa['emp_nombre'] }} - {{ datosEmpresaOrganizacion['emo_organizacion'] }}</h6>
        </div>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Registrados</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoRegistradoGeneral" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">        
              <h2>{{ datosEstadoRegistrado['nro_parcial'] }}</h2>
            </div>      
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Ingresados</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoIngresadoGeneral" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">        
              <h2>{{ datosEstadoIngresado['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">        
              <h6>P. Aprobados</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAprobadoGeneral" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAprobado['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Aten. Parcial</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAparcialGeneral" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAparcial['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Atendidos</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartEstadoAtendidoGeneral" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoAtendido['nro_parcial'] }}</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
          <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <h6>P. Total</h6>
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartPedidoTotalGeneral" width="100" height="100" />
            </div>
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
              <h2>{{ datosEstadoTotal['nro_total'] }}</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-grid mdl-grid--no-spacing">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
          <div class="mdl-grid">
            <h6>Tipo atención</h6>
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
              <canvas id="DB_ChartTipoAtencionGeneral" width="100" height="44" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <script type="text/javascript" charset="utf-8">
    function chartPedidosEstadosGeneral()
    {
    {% if datosEstadoRegistrado != '' %}
      var chartEstadoRegistradoGeneral = new Chart($('#DB_ChartEstadoRegistradoGeneral'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoRegistrado['nro_parcial'] }}, {{ datosEstadoRegistrado['nro_diferencia'] }}],
            backgroundColor: [
              "#eb984e",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#f0b27a",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoIngresado != '' %}
      var chartEstadoIngresadoGeneral = new Chart($('#DB_ChartEstadoIngresadoGeneral'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoIngresado['nro_parcial'] }}, {{ datosEstadoIngresado['nro_diferencia'] }}],
            backgroundColor: [
              "#af7ac5",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#c39bd3",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAprobado != '' %}
      var chartEstadoAprobadoGeneral = new Chart($('#DB_ChartEstadoAprobadoGeneral'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAprobado['nro_parcial'] }}, {{ datosEstadoAprobado['nro_diferencia'] }}],
            backgroundColor: [
              "#5499c7",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#7fb3d5",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAparcial != '' %}
      var chartEstadoAparcialGeneral = new Chart($('#DB_ChartEstadoAparcialGeneral'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAparcial['nro_parcial'] }}, {{ datosEstadoAparcial['nro_diferencia'] }}],            
            backgroundColor: [
              "#ec7063",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#f1948a",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoAtendido != '' %}
      var chartEstadoAtendidoGeneral = new Chart($('#DB_ChartEstadoAtendidoGeneral'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{
            data: [{{ datosEstadoAtendido['nro_parcial'] }}, {{ datosEstadoAtendido['nro_diferencia'] }}],            
            backgroundColor: [
              "#48c9b0",
              "#d7dbdd"
            ],
            hoverBackgroundColor:[
              "#76d7c4",
              "#e5e7e9"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoTotal != '' %}
      var chartPedidoTotalGeneral = new Chart($('#DB_ChartPedidoTotalGeneral'), {
        type: 'doughnut',
        data: {
          labels: [],
          datasets:[{            
            data: [{{datosEstadoTotal['total_registrado']}},{{datosEstadoTotal['total_ingresado']}},{{datosEstadoTotal['total_aprobado']}},{{datosEstadoTotal['total_aparcial']}},{{datosEstadoTotal['total_atendido']}}],
            backgroundColor: [
              "#eb984e",
              "#af7ac5",
              "#5499c7",
              "#ec7063",
              "#48c9b0"
            ],
            hoverBackgroundColor:[
              "#f0b27a",
              "#c39bd3",
              "#7fb3d5",
              "#f1948a",
              "#76d7c4"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          legend: {
            display: false
          },
          tooltips: {
            enabled: false
          }
        }
      });
    {% endif %}

    {% if datosEstadoPedidoNormal != '' and datosEstadoPedidoUrgencia != '' and datosEstadoPedidoEmergencia != '' %}
      var chartTipoAtencionGeneral = new Chart($('#DB_ChartTipoAtencionGeneral'), {
        type: 'bar',
        data: {
          labels: ["Registrados", "Ingresados", "Aprobados", "A. Parcial", "Atendidos"],
          datasets: [
            {
              label: "Normal",
              backgroundColor: "#2e86c1",
              data: [{{datosEstadoPedidoNormal['registrado']}}, {{datosEstadoPedidoNormal['ingresado']}}, {{datosEstadoPedidoNormal['aprobado']}}, {{datosEstadoPedidoNormal['aparcial']}}, {{datosEstadoPedidoNormal['atendido']}}]
            },
            {
              label: "Urgencia",
              backgroundColor: "#f5b041",
              data: [{{datosEstadoPedidoUrgencia['registrado']}}, {{datosEstadoPedidoUrgencia['ingresado']}}, {{datosEstadoPedidoUrgencia['aprobado']}}, {{datosEstadoPedidoUrgencia['aparcial']}}, {{datosEstadoPedidoUrgencia['atendido']}}]
            },
            {
              label: "Emergencia",
              backgroundColor: "#c0392b",
              data: [{{datosEstadoPedidoEmergencia['registrado']}}, {{datosEstadoPedidoEmergencia['ingresado']}}, {{datosEstadoPedidoEmergencia['aprobado']}}, {{datosEstadoPedidoEmergencia['aparcial']}}, {{datosEstadoPedidoEmergencia['atendido']}}]
            }
          ]
        },
        options: {        
          responsive: true,
          maintainAspectRatio: true,        
          scales: {
            yAxes: [{
              ticks: {
                min: 0/*,
                stepSize: 50*/
              }
            }]
          },
          legend: {
            display: true
          },
          tooltips: {
            enabled: true
          }
        }
      });
    {% endif %}
    }
  </script>
{% endif %}