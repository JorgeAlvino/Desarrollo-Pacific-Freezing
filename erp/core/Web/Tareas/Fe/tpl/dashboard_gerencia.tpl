<div class="mdl-grid mdl-grid--no-margin_ext">
    <div class="mdl-cell mdl-cell--6-col">
        <figure class="highcharts-figure">
            <div id="container_dashboard_documentos"></div>
        </figure>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        <figure class="highcharts-figure">
            <div id="container_dashboard_programaciones"></div>
        </figure>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        <figure class="highcharts-figure">
            <div id="container_dashboard_ordenes_pago"></div>
        </figure>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        <figure class="highcharts-figure">
            <div id="container_dashboard_fondos"></div>
        </figure>
    </div>
</div>

<script type="text/javascript" charset="utf-8">
    if ($('#container_dashboard_documentos').length) {
        var _documentosPendientes = JSON.parse('{{documentosPendientes}}');

        var points = [],
            empresaP,
            empresaVal,
            empresaI = 0,
            localidadP,
            localidadI,
            estadoP,
            estadoI,
            clasificacionP,
            clasificacionI,
            empresa,
            localidad,
            estado,
            clasificacion,
            estadoName = {
                'DOCUMENTOS_POR_INGRESAR': 'POR INGRESAR',
                'DOCUMENTOS_POR_APROBAR': 'POR APROBAR',
                'DOCUMENTOS_POR_APROBAR_ADM': 'POR APROBAR ADM',
                'DOCUMENTOS_POR_VERIFICAR': 'POR VERIFICAR',
                'DOCUMENTOS_POR_PROGRAMAR': 'POR PROGRAMAR',
                //'DOCUMENTOS_POR_REGULARIZAR': 'POR REGULARIZAR',
            },
            clasificacionName = {
                'Financiero': 'FINANCIERO',
                'Interno': 'INTERNO',
                'Servicios publicos': 'SERVICIOS PÚBLICOS',
                'Otros': 'OTROS',
                'Notas': 'NOTAS'
            },
            empresaId = {
                'PACIFIC FARMS SAC 2021': 11,
                'MAI SHI GROUP SAC': 19,
                'PACIFIC FREEZING COMPANY SAC': 20,
                'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31,
                'MARCAMPO S.A.C 2021': 39,
                'MARCAMPO PERÚ SAC': 42,
                'PACIFIC FARMS PERÚ SAC': 43,
            },
            localidadId = {
                'Lima': 1,
                'Paita': 2,
                'Sullana': 3,
                'Chalacala': 4
            },
            clasificacionId = {
                'Financiero': '1',
                'Interno': '2',
                'Servicios publicos': '3',
                'Otros': '4',
                'Notas': '5'
            },
            colors = {
                'DOCUMENTOS_POR_INGRESAR': '#ADD7F3',
                'DOCUMENTOS_POR_APROBAR': '#4C9ACD',
                'DOCUMENTOS_POR_APROBAR_ADM': '#7BD6E3',
                'DOCUMENTOS_POR_VERIFICAR': '#B7950B',
                'DOCUMENTOS_POR_PROGRAMAR': '#9B59B6',
                'DOCUMENTOS_POR_REGULARIZAR': '#2ECC71'
            };

        for (empresa in _documentosPendientes) {
            if (_documentosPendientes.hasOwnProperty(empresa)) {
                empresaVal = 0;
                empresaP = {
                    id: 'id_' + empresaI,
                    name: empresa,
                };
                localidadI = 0;

                for (localidad in _documentosPendientes[empresa]) {
                    if (_documentosPendientes[empresa].hasOwnProperty(localidad)) {
                        localidadP = {
                            id: empresaP.id + '_' + localidadI,
                            name: localidad,
                            parent: empresaP.id,
                        };
                        points.push(localidadP);
                        estadoI = 0;

                        for (estado in _documentosPendientes[empresa][localidad]) {
                            if (_documentosPendientes[empresa][localidad].hasOwnProperty(estado)) {
                                estadoP = {
                                    id: localidadP.id + '_' + estadoI,
                                    name: estadoName[estado],
                                    parent: localidadP.id,
                                    color: colors[estado],
                                };
                                points.push(estadoP);
                                clasificacionI = 0;

                                for (clasificacion in _documentosPendientes[empresa][localidad][estado]) {
                                    if (_documentosPendientes[empresa][localidad][estado].hasOwnProperty(
                                            clasificacion)) {
                                        clasificacionP = {
                                            id: estadoP.id + '_' + clasificacionI,
                                            name: clasificacion,
                                            parent: estadoP.id,
                                            value: Math.round(+_documentosPendientes[empresa][localidad][estado][
                                                clasificacion
                                            ])
                                        };
                                        points.push(clasificacionP);
                                        clasificacionI = clasificacionI + 1;
                                    }
                                }
                                estadoI = estadoI + 1;
                            }
                        }
                        localidadI = localidadI + 1;
                    }
                }
                points.push(empresaP);
                empresaI = empresaI + 1;
            }
        }

        Highcharts.chart('container_dashboard_documentos', {
            series: [{
                name: 'Empresas',
                type: 'treemap',
                layoutAlgorithm: 'squarified',
                allowTraversingTree: true,
                animationLimit: 1000,
                dataLabels: {
                    enabled: false,
                    style: {
                        fontSize: '15px'
                    },
                    useHTML: true
                },
                levels: [{
                    level: 1,
                    dataLabels: {
                        enabled: true
                    },
                    borderWidth: 3,
                    levelIsConstant: false,
                }],
                data: points
            }],
            title: {
                text: 'RESUMEN DE PENDIENTES EN EL MÓDULO DE DOCUMENTOS',
                style: {
                    fontSize: '20px',
                    fontWeight: 'bold'
                }
            },
            lang: {
                viewFullscreen: 'Ver en pantalla completa',
                printChart: 'Imprimir gráfico',
                downloadPNG: 'Descargar imagen PNG',
                downloadJPEG: 'Descargar imagen JPEG',
                downloadPDF: 'Descargar PDF',
                downloadSVG: 'Descargar imagen vectorial SVG',
                exitFullscreen: 'Salir de pantalla completa',
            },
        });
    }

    if ($('#container_dashboard_programaciones').length) {
        var _programacionesPendientes = JSON.parse('{{programacionesPendientes}}');

        var pointsP = [],
            p_empresaP,
            p_empresaVal,
            p_empresaI = 0,
            p_localidadP,
            p_localidadI,
            p_empresa,
            p_localidad,
            p_estadoName = {
                'PROGRAMACIONES_POR_COMPLETAR': 'POR COMPLETAR',
            },
            p_empresaId = {
                'PACIFIC FARMS SAC 2021': 11,
                'MAI SHI GROUP SAC': 19,
                'PACIFIC FREEZING COMPANY SAC': 20,
                'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31,
                'MARCAMPO S.A.C 2021': 39,
                'MARCAMPO PERÚ SAC': 42,
                'PACIFIC FARMS PERÚ SAC': 43,
            },
            p_localidadId = {
                'Lima': 1,
                'Paita': 2,
                'Sullana': 3,
                'Chalacala': 4
            },
            p_localidadName = {
                'Lima': 'LIMA',
                'Paita': 'PAITA',
                'Sullana': 'SULLANA',
                'Chalacala': 'CHALACALA'
            },
            p_colors = {
                'PACIFIC FARMS SAC 2021': '#29A358',
                'MAI SHI GROUP SAC': '#F57F17',
                'PACIFIC FREEZING COMPANY SAC': '#2F8BC7',
                'PROVEEDORA DE SERVICIOS WAKA S.A.C': '#2F8BC7',
                'MARCAMPO S.A.C 2021': '#660066',
                'MARCAMPO PERÚ SAC': '#660066',
                'PACIFIC FARMS PERÚ SAC': '#29A358',
            };


        for (p_empresa in _programacionesPendientes) {
            if (_programacionesPendientes.hasOwnProperty(p_empresa)) {
                p_empresaVal = 0;
                p_empresaP = {
                    id: 'id_' + p_empresaI,
                    name: p_empresa,
                    color: p_colors[p_empresa],
                };
                p_localidadI = 0;

                for (p_localidad in _programacionesPendientes[p_empresa]) {
                    if (_programacionesPendientes[p_empresa].hasOwnProperty(p_localidad)) {
                        p_localidadP = {
                            id: p_empresaP.id + '_' + p_localidadI,
                            name: p_localidad,
                            parent: p_empresaP.id,
                            value: Math.round(+_programacionesPendientes[p_empresa][p_localidad]),
                        };
                        pointsP.push(p_localidadP);
                        p_localidadI = p_localidadI + 1;
                    }
                }
                pointsP.push(p_empresaP);
                p_empresaI = p_empresaI + 1;
            }
        }

        Highcharts.chart('container_dashboard_programaciones', {
            series: [{
                name: 'Empresas',
                type: 'treemap',
                layoutAlgorithm: 'squarified',
                allowDrillToNode: true,
                animationLimit: 1000,
                dataLabels: {
                    enabled: false,
                    style: {
                        fontSize: '15px'
                    },
                    useHTML: true
                },
                levels: [{
                    level: 1,
                    dataLabels: {
                        enabled: true
                    },
                    borderWidth: 3,
                    levelIsConstant: false,
                }],
                data: pointsP
            }],
            title: {
                text: 'RESUMEN DE PROGRAMACIONES PENDIENTES',
                style: {
                    fontSize: '20px',
                    fontWeight: 'bold'
                }
            },
            lang: {
                viewFullscreen: 'Ver en pantalla completa',
                printChart: 'Imprimir gráfico',
                downloadPNG: 'Descargar imagen PNG',
                downloadJPEG: 'Descargar imagen JPEG',
                downloadPDF: 'Descargar PDF',
                downloadSVG: 'Descargar imagen vectorial SVG',
                exitFullscreen: 'Salir de pantalla completa',
            },
        });
    }

    if ($('#container_dashboard_ordenes_pago').length) {
        var _ordenesPagoPendientes = JSON.parse('{{ordenesPagoPendientes}}');

        var pointsO = [],
            o_empresaP,
            o_empresaVal,
            o_empresaI = 0,
            o_localidadP,
            o_localidadI,
            o_estadoP,
            o_estadoI,
            o_empresa,
            o_localidad,
            o_estado,
            o_estadoName = {
                'ORDENES_PAGO_POR_INGRESAR': 'POR INGRESAR',
                'ORDENES_PAGO_POR_APROBAR': 'POR APROBAR',
            },
            o_empresaId = {
                'PACIFIC FARMS SAC 2021': 11,
                'MAI SHI GROUP SAC': 19,
                'PACIFIC FREEZING COMPANY SAC': 20,
                'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31,
                'MARCAMPO S.A.C 2021': 39,
                'MARCAMPO PERÚ SAC': 42,
                'PACIFIC FARMS PERÚ SAC': 43,
            },
            o_localidadId = {
                'Lima': 1,
                'Paita': 2,
                'Sullana': 3,
                'Chalacala': 4,
            },
            o_localidadName = {
                'Lima': 'LIMA',
                'Paita': 'PAITA',
                'Sullana': 'SULLANA',
                'Chalacala': 'CHALACALA',
            },
            o_colors = {
                'PACIFIC FARMS SAC 2021': '#29A358',
                'MAI SHI GROUP SAC': '#F57F17',
                'PACIFIC FREEZING COMPANY SAC': '#2F8BC7',
                'PROVEEDORA DE SERVICIOS WAKA S.A.C': '#2F8BC7',
                'MARCAMPO S.A.C 2021': '#660066',
                'MARCAMPO PERÚ SAC': '#660066',
                'PACIFIC FARMS PERÚ SAC': '#29A358',
            };

        for (o_empresa in _ordenesPagoPendientes) {
            if (_ordenesPagoPendientes.hasOwnProperty(o_empresa)) {
                o_empresaP = {
                    id: 'id_' + o_empresaI,
                    name: o_empresa,
                    color: o_colors[o_empresa]
                };
                o_localidadI = 0;

                for (o_localidad in _ordenesPagoPendientes[o_empresa]) {
                    if (_ordenesPagoPendientes[o_empresa].hasOwnProperty(o_localidad)) {
                        o_localidadP = {
                            id: o_empresaP.id + '_' + o_localidadI,
                            name: o_localidad,
                            parent: o_empresaP.id
                        };
                        pointsO.push(o_localidadP);
                        o_estadoI = 0;

                        for (o_estado in _ordenesPagoPendientes[o_empresa][o_localidad]) {
                            if (_ordenesPagoPendientes[o_empresa][o_localidad].hasOwnProperty(o_estado)) {
                                o_estadoP = {
                                    id: o_localidadP.id + '_' + o_estadoI,
                                    name: o_estadoName[o_estado],
                                    value: Math.round(+_ordenesPagoPendientes[o_empresa][o_localidad][o_estado]),
                                    parent: o_localidadP.id
                                };
                                pointsO.push(o_estadoP);
                                o_estadoI = o_estadoI + 1;
                            }
                        }
                        o_localidadI = o_localidadI + 1;
                    }
                }
                pointsO.push(o_empresaP);
                o_empresaI = o_empresaI + 1;
            }
        }

        Highcharts.chart('container_dashboard_ordenes_pago', {
            series: [{
                name: 'Empresas',
                type: 'treemap',
                layoutAlgorithm: 'squarified',
                allowDrillToNode: true,
                animationLimit: 1000,
                dataLabels: {
                    enabled: false,
                    style: {
                        fontSize: '15px'
                    },
                    useHTML: true
                },
                levels: [{
                    level: 1,
                    dataLabels: {
                        enabled: true
                    },
                    borderWidth: 3,
                    levelIsConstant: false,
                }],
                data: pointsO
            }],
            title: {
                text: 'RESUMEN DE PENDIENTES EN LAS ÓRDENES DE PAGO',
                style: {
                    fontSize: '20px',
                    fontWeight: 'bold'
                }
            },
            lang: {
                viewFullscreen: 'Ver en pantalla completa',
                printChart: 'Imprimir gráfico',
                downloadPNG: 'Descargar imagen PNG',
                downloadJPEG: 'Descargar imagen JPEG',
                downloadPDF: 'Descargar PDF',
                downloadSVG: 'Descargar imagen vectorial SVG',
                exitFullscreen: 'Salir de pantalla completa',
            },
        });
    }

    if ($('#container_dashboard_fondos').length) {
        var _fondosPendientes = JSON.parse('{{fondosPendientes}}');

        var pointsF = [],
            f_empresaP,
            f_empresaVal,
            f_empresaI = 0,
            f_localidadP,
            f_localidadI,
            f_estadoP,
            f_estadoI,
            f_empresa,
            f_localidad,
            f_estado,
            f_estadoName = {
                'FONDOS_POR_INGRESAR': 'POR INGRESAR',
                'FONDOS_POR_APROBAR': 'POR APROBAR',
                'FONDOS_POR_SUSTENTAR': 'POR SUSTENTAR',
            },
            f_empresaId = {
                'PACIFIC FARMS SAC 2021': 11,
                'MAI SHI GROUP SAC': 19,
                'PACIFIC FREEZING COMPANY SAC': 20,
                'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31,
                'MARCAMPO S.A.C 2021': 39,
                'MARCAMPO PERÚ SAC': 42,
                'PACIFIC FARMS PERÚ SAC': 43,
            },
            f_localidadId = {
                'Lima': 1,
                'Paita': 2,
                'Sullana': 3,
                'Chalacala': 4,
            },
            f_localidadName = {
                'Lima': 'LIMA',
                'Paita': 'PAITA',
                'Sullana': 'SULLANA',
                'Chalacala': 'CHALACALA',
            },
            f_colors = {
                'FONDOS_POR_INGRESAR': '#ADD7F3',
                'FONDOS_POR_APROBAR': '#4C9ACD',
                'FONDOS_POR_SUSTENTAR': '#B2BABB',
            };

        for (f_empresa in _fondosPendientes) {
            if (_fondosPendientes.hasOwnProperty(f_empresa)) {
                f_empresaP = {
                    id: 'id_' + f_empresaI,
                    name: f_empresa,
                };
                f_localidadI = 0;

                for (f_localidad in _fondosPendientes[f_empresa]) {
                    if (_fondosPendientes[f_empresa].hasOwnProperty(f_localidad)) {
                        f_localidadP = {
                            id: f_empresaP.id + '_' + f_localidadI,
                            name: f_localidad,
                            parent: f_empresaP.id
                        };
                        pointsF.push(f_localidadP);
                        f_estadoI = 0;

                        for (f_estado in _fondosPendientes[f_empresa][f_localidad]) {
                            if (_fondosPendientes[f_empresa][f_localidad].hasOwnProperty(f_estado)) {
                                f_estadoP = {
                                    id: f_localidadP.id + '_' + f_estadoI,
                                    name: f_estadoName[f_estado],
                                    parent: f_localidadP.id,
                                    color: f_colors[f_estado],
                                    value: Math.round(+_fondosPendientes[f_empresa][f_localidad][f_estado])
                                };
                                pointsF.push(f_estadoP);
                                f_estadoI = f_estadoI + 1;
                            }
                        }
                        f_localidadI = f_localidadI + 1;
                    }
                }
                pointsF.push(f_empresaP);
                f_empresaI = f_empresaI + 1;
            }
        }

        Highcharts.chart('container_dashboard_fondos', {
            series: [{
                name: 'Empresas',
                type: 'treemap',
                layoutAlgorithm: 'squarified',
                allowDrillToNode: true,
                animationLimit: 1000,
                dataLabels: {
                    enabled: false,
                    style: {
                        fontSize: '15px'
                    },
                    useHTML: true
                },
                levels: [{
                    level: 1,
                    dataLabels: {
                        enabled: true
                    },
                    borderWidth: 3,
                    levelIsConstant: false,
                }],
                data: pointsF
            }],
            title: {
                text: 'RESUMEN DE PENDIENTES EN EL MÓDULO DE FONDOS',
                style: {
                    fontSize: '20px',
                    fontWeight: 'bold'
                }
            },
            lang: {
                viewFullscreen: 'Ver en pantalla completa',
                printChart: 'Imprimir gráfico',
                downloadPNG: 'Descargar imagen PNG',
                downloadJPEG: 'Descargar imagen JPEG',
                downloadPDF: 'Descargar PDF',
                downloadSVG: 'Descargar imagen vectorial SVG',
                exitFullscreen: 'Salir de pantalla completa',
            },
        });
    }

    var startPage = function() {}
</script>