
function msg(msgg,timeout, typem)
{
	
	Messenger().post({
				  message: msgg,
				  hideAfter: timeout,
				  type:typem,
				  id:'globalContextMsg'
				});	

}

$(document).ready(function(){
	
	$( "#aui-confirm-dialog-close-button").click(function(e){
		e.preventDefault();
		AJS.dialog2("#confirm-dialog").hide();
	});
	
	
	$('#slide-out a').click(function(){
		
		$('#slide-out li').removeClass('active');
		
		if($(this).attr('href')!='#')
		{
			$(this).parent().addClass('active');	
		}
		
	});
	
	

	$( window ).resize(function() {
	  resizeScreen();
	});



	/*
	var closedSign='<em class="fa fa-plus-square-o"></em>';
	var openedSign='<em class="fa fa-minus-square-o"></em>';
	var speed=200;
	var accordion=true;

	d = $('#mainmenu');
  d.find("li").each(function() {
      0 !== $(this).find("ul").size() && ($(this).find("a:first").append("<b class='collapse-sign'>" + closedSign + "</b>"), "#" == $(this).find("a:first").attr("href") && $(this).find("a:first").click(function() {
          return !1
      }))
  }), d.find("li.active").each(function() {
      $(this).parents("ul").slideDown(speed), $(this).parents("ul").parent("li").find("b:first").html(openedSign), $(this).parents("ul").parent("li").addClass("open")
  }), d.find("li a").click(function() {
      0 !== $(this).parent().find("ul").size() && (accordion && ($(this).parent().find("ul").is(":visible") || (parents = $(this).parent().parents("ul"), visible = d.find("ul:visible"), visible.each(function(a) {
          var b = !0;
          parents.each(function(c) {
              return parents[c] == visible[a] ? (b = !1, !1) : void 0
          }), b && $(this).parent().find("ul") != visible[a] && $(visible[a]).slideUp(speed, function() {
              $(this).parent("li").find("b:first").html(closedSign), $(this).parent("li").removeClass("open")
          })
      }))), $(this).parent().find("ul:first").is(":visible") && !$(this).parent().find("ul:first").hasClass("active") ? $(this).parent().find("ul:first").slideUp(speed, function() {
          $(this).parent("li").removeClass("open"), $(this).parent("li").find("b:first").delay(speed).html(closedSign)
      }) : $(this).parent().find("ul:first").slideDown(speed, function() {
          $(this).parent("li").addClass("open"), $(this).parent("li").find("b:first").delay(speed).html(openedSign)
      }))
  })
  */         
	
	
	var AppRouter = Backbone.Router.extend({
        routes: {
            "*actions": "defaultRoute" // matches http://example.com/#anything-here
        }
    });
    // Initiate the router
    var app_router = new AppRouter();

    app_router.on('route:defaultRoute', function(actions) {
    	
    	if(actions===null)
    	{
    		actions='main/dashboard';
    	}
    	
    	
    	loadPage(actions);
    
    })

    // Start Backbone history a necessary step for bookmarkable URL's
    Backbone.history.start();

	
	Messenger.options = {
	    extraClasses: 'messenger-fixed messenger-on-top',
	    theme: 'air'
	}
	
	

});

function loadPage(actions)
{
  $.ajax({
			  url: ROOTPAGE + actions,
			  dataType :'json',
			  method:'POST',
			  beforeSend: function( xhr ) {
			  	$('#content').html('');
			    freeze();
			  }
			})
			
			.done(function( data ) {

		  	if(data.status==ISLOGOUT)
		  	{
		  		unfreeze();
		  		html=$.parseHTML(data.html,true);
		    	$('#login-dialog').html(html);
		    	AJS.dialog2("#login-dialog").show();
		    	loginStartPage();
		    	
		  	}else{
		  	
		    	html=$.parseHTML(data.html,true);
		    	$('#content').html(html);
		    
		  		startPage();
		    	resizeScreen();
		    	unfreeze();
		  	}
		  	
		  }).
		  
		  error(function(){
		  	
		  	unfreeze();
		  	
		  	$('#content').html('<h1>Error cargando /' + actions + '</h1>');
		  	
		  });
}


function freeze()
{
	unfreeze();
	$('body').append('<div id="freezescreen"></div>');
	kendo.ui.progress($("#freezescreen"), true);
}

function unfreeze()
{
	
	var freezeEl = $("#freezescreen");
	
	
	if(freezeEl!==null)
	{
		$('#freezescreen').remove();
		kendo.ui.progress($("#freezescreen"), false);
	}
	
	
	
}

function resizeScreen()
{
	if($("#grid").length === 0) {
		//$('#content').css('padding','10px 14px');
		//$('.fixed-ribbon #content').css('padding-top','40px');
		
		$('body').css('overflow','scroll');
		
	}else{
		
		//$('#content').css('padding','10px 0');
		//$('.fixed-ribbon #content').css('padding-top','40px');
		
		var gridElement = $("#grid");

		if(gridElement!=null)
		{
			var dataArea = gridElement.find(".k-grid-content");
			var newHeight = ($(window).height()-80);
			var diff = gridElement.innerHeight() - dataArea.innerHeight();
			gridElement.height(newHeight);
			dataArea.height(newHeight - diff);

      $('body').css('overflow','hidden');
		}
		
	}
	
}

function showConfirm(title, msg, buttonConfirm)
{
	//$( "#aui-confirm-dialog-close-button").unbind( "click" );
	
	
	if(title===undefined)
	{
		title='';
	}
	
	if(buttonConfirm===undefined)
	{
		buttonConfirm='Aceptar';
	}
	
	$('#aui-confirm-dialog-content').html(msg);
	$('#aui-confirm-dialog-title').html(title);
	$('#aui-confirm-dialog-accept-button').html(buttonConfirm);
	
	AJS.dialog2("#confirm-dialog").show();
	
	
	
}

function ajxUpd(el, ds) {
  $(el).click(function (e) {
    e.preventDefault();
    var l = $(this).attr('href');
    var msg = $(this).attr('rel');

    if (msg !== '') {
    	
    	showConfirm('Confirmar',msg,'Proceder');
    	
    	$( "#aui-confirm-dialog-accept-button").unbind( "click" );
	
			$( "#aui-confirm-dialog-accept-button").click(function(e){
				e.preventDefault();
				
				$.ajax({
            url: l,
            dataType: 'json',
            success: function (data) {
              if (data.status == 2) {
                ds.read();
              } else {
                ds.read();
              }
            }
          });
          
          AJS.dialog2("#confirm-dialog").hide();

			})
    
   
    } else {

      $.ajax({
        url: l,
        dataType: 'json',
        success: function (data) {
          if (data.status == 2) {
            //bootbox.alert(data.data);
						ds.read();
          } else {
            ds.read();
          }
        }
      });
    }


  })
}

