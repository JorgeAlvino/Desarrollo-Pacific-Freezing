<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ constant('APP_TITTLE') }}</title>
    <style type="text/css">
      body {margin: 0; padding: 0; min-width: 100%!important;}
        .content {width: 100%; max-width: 600px;}
    </style>
  </head>
  <body yahoo bgcolor="#FFF">
    <table width="100%" style="min-width:348px;" border="0" cellspacing="0" cellpadding="0">
      <tbody>
        <tr height="32px"></tr>
        <tr align="center">
          <td width="32px"></td>
          <td>
            <table border="0" cellspacing="0" cellpadding="0" style="max-width:600px">
              <tbody>
                <tr>
                  <td>
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tbody>
                        <tr>
                          <td align="center">
                            <img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/pacific_freezing_min.png" alt="" style="margin: 0px 10px;">
                            <img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/pacific_farms_min.png" alt="" style="margin: 0px 10px;">
                            <img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/mai_shi_min.png" alt="" style="margin: 0px 10px;">
                            <img class="img-space" src="{{ constant('BASE_WEB_ROOT') }}/img/marcampo_min.png" alt="" style="margin: 0px 10px;">
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
                <tr height="16"></tr>
                <tr>
                  <td>
                    <table bgcolor="{{ color }}" width="100%" border="0" cellspacing="0" cellpadding="0" style="min-width:332px;max-width:600px;border:1px solid #f0f0f0;border-bottom:0;border-top-left-radius:3px;border-top-right-radius:3px">
                      <tbody>
                        <tr>
                          <td height="72px" colspan="3"></td>
                        </tr>
                        <tr>
                          <td width="32px"></td>
                          <td style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:24px;color:#ffffff;line-height:1.25;min-width:300px">{{ titulo }}</td>
                          <td width="32px"></td>
                        </tr>
                        <tr>
                          <td height="18px" colspan="3"></td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td>
                    <table bgcolor="#FAFAFA" width="100%" border="0" cellspacing="0" cellpadding="0" style="min-width:332px;max-width:600px;border:1px solid #f0f0f0;border-bottom:1px solid #c0c0c0;border-top:0;border-bottom-left-radius:3px;border-bottom-right-radius:3px">
                      <tbody>
                        <tr height="16px">
                          <td width="32px" rowspan="3"></td>
                          <td></td>
                          <td width="32px" rowspan="3"></td>
                          </tr>
                        <tr>
                          <td>
                            <table style="min-width:300px" border="0" cellspacing="0" cellpadding="0">
                              <tbody>
                                  <tr>
                                  <td style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:13px;color:#202020;line-height:1.5;padding-bottom:4px">
                                    Hola, {{ para }}:
                                  </td>
                                </tr>
                                <tr>
                                  <td style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:13px;color:#202020;line-height:1.5;padding:4px 0">
                                    {{ prologo }}

                                    <table border="0" cellspacing="0" cellpadding="4" width="100%">
                                      <tbody>
                                        <tr valign="middle">                                          
                                          <td colspan="2">
                                            <span style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:17px;color:#202020">Permiso Nro.: {{ rsPermiso['pep_id'] }}</span>
                                          </td>
                                          <td align="right" colspan="2">
                                            <span style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:17px;color:#202020">Estado: Registrado</span>
                                          </td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
                                          <td width="25px">&nbsp;</td>
                                          <td><b>Registrado por:</b></td>
                                          <td><b>Tipo permiso:</b></td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;">
                                          <td width="25px">&nbsp;</td>
                                          <td>{{ rsPermiso['prs_nombres'] }} {{ rsPermiso['prs_apellido_paterno'] }} {{ rsPermiso['prs_apellido_materno'] }}</td>
                                          <td>{{ rsPermiso['tpe_nombre'] }}</td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
                                          <td width="25px">&nbsp;</td>
                                          <td><b>Fecha inicio:</b></td>
                                          <td><b>Fecha fin:</b></td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;">
                                          <td width="25px">&nbsp;</td>
                                          <td>{{ rsPermiso['pep_fecha_inicio_format'] }} {{ rsPermiso['pep_hora_inicio_format'] }}</td>
                                          <td>{{ rsPermiso['pep_fecha_fin_format'] }} {{ rsPermiso['pep_hora_fin_format'] }}</td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
                                          <td width="25px">&nbsp;</td>
                                          <td colspan="2"><b>Descripci&oacute;n:</b></td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;">
                                          <td width="25px">&nbsp;</td>
                                          <td colspan="2">{{ rsPermiso['pep_motivo']|nl2br }}</td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#727272;">
                                          <td width="25px">&nbsp;</td>
                                          <td><b>Realizado el:</b></td>
                                          <td><b>&nbsp;</b></td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                        <tr style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;">
                                          <td width="25px">&nbsp;</td>
                                          <td>{{ rsPermiso['pep_fecha_registro_format'] }} a las {{ rsPermiso['pep_hora_registro_format'] }}</td>
                                          <td>&nbsp;</td>
                                          <td width="25px">&nbsp;</td>
                                        </tr>
                                      </tbody>
                                    </table>

                                    <b>&iquest;Necesita ver el permiso?</b><br>
                                    Revisa ahora el permiso haciendo <a href="{{ link }}" style="text-decoration:none;color:#4285f4" target="_blank" data-saferedirecturl="{{ link }}">clic aqu&iacute;</a>.
                                    <br><br>
                                    &iquest;No puedes visualizarlo? Si la ruta que hemos colocado no abre o esta roto prueba copiando el siguiente v&iacute;nculo en el navegador que este usando.<br>
                                    <span style="text-decoration:none;color:#4285f4">{{ link }}</span>
                                  </td>
                                </tr>
                                <tr>
                                  <td style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:13px;color:#202020;line-height:1.5;padding-top:28px">
                                    El equipo del Sistema {{ constant('APP_TILLE') }}
                                  </td>
                                </tr>
                                <tr height="16px"></tr>
                                <tr>
                                  <td>
                                    <table style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:12px;color:#b9b9b9;line-height:1.5">
                                      <tbody>
                                        <tr>
                                          <td>
                                            *Este correo electr&oacute;nico no admite respuestas.<br>
                                          </td>
                                        </tr>
                                        <tr>
                                          <td>
                                            *Para hacernos llegar tus comentarios sobre esta alerta envienos un correo a <a href="#"  style="text-decoration:none;color:#4285f4" target="_blank">elmercastaneda@pacificfreezing.com</a>.<br>
                                          </td>
                                        </tr>                                        
                                      </tbody>
                                    </table>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                        <tr height="32px"></tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
                <tr height="16"></tr>
                <tr>
                  <td style="max-width:600px;font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:10px;color:#bcbcbc;line-height:1.5"></td>
                </tr>
                <tr>
                  <td>
                    <table style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:10px;color:#666666;line-height:18px;padding-bottom:10px">
                      <tbody>
                        <tr height="6px"></tr>                        
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td width="32px"></td>
        </tr>
        <tr height="32px"></tr>
      </tbody>
    </table>
  </body>
</html>