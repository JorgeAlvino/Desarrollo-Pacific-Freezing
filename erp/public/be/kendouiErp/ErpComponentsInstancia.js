// Fuera de tu función, en el namespace ERP
window.ERP = window.ERP || {};

window.ERP.KendoInitMap = {
    'upload':       { fn: window.ERP.Upload,       prop: 'upload' },
    'grid':         { fn: window.ErpGrid,          prop: 'grid' },
    'form':         { fn: window.ERP.Form,         prop: 'form' },
    'datepicker':   { fn: window.ErpDatePicker,    prop: 'datepicker' },
    'dropdownlist': { fn: window.ErpDropDownList,  prop: 'dropdownlist' },
    'textarea':     { fn: window.ErpTextArea,      prop: 'textarea' },
    'listview':     { fn: window.ErpListView,      prop: 'listview' }
};