
function decimalAdjust(type, value, exp)
{
	/**
   * Ajuste decimal de un número.
   *
   * @param {String}  type  El tipo de ajuste. round|floor|ceil
   * @param {Number}  value El numero.
   * @param {Integer} exp   El exponente (el logaritmo 10 del ajuste base).
   * @returns {Number} El valor ajustado.
   */

  // Si el exp no está definido o es cero...
  if (typeof exp === 'undefined' || +exp === 0)
  {
    return Math[type](value);
  }
  
  value = +value;
  exp = +exp;
  
  // Si el valor no es un número o el exp no es un entero...
  if (isNaN(value) || !(typeof exp === 'number' && exp % 1 === 0))
  {
    return NaN;
  }
  
  // Shift
  value = value.toString().split('e');
  value = Math[type](+(value[0] + 'e' + (value[1] ? (+value[1] - exp) : -exp)));
  // Shift back
  value = value.toString().split('e');
  return +(value[0] + 'e' + (value[1] ? (+value[1] + exp) : exp));
}


function calcIGV(_monto, _igv)
{
  if((typeof _monto !== 'undefined' && _monto != '') && (typeof _igv !== 'undefined' && _igv != ''))
  {
    montoIGV = _monto * (_igv/100);

    return decimalAdjust('round', montoIGV, -2);
  }
  else
  {
    return NaN;
  }
}