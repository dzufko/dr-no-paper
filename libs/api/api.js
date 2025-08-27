const api = function(method,url,data="",complete=function(){}){
	$.ajax({
	  url: url,
	  type: method,
	  data: data,
	  complete: function(xhr){
	  	complete(xhr);
	  }
	});
}


const apia = function(method,jwt,url,data="",complete=function(){}){
	$.ajax({
	  url: url,
	  type: method,
	  data: data,
	  headers: {
	      Authorization: 'Bearer '+ jwt
	  },
	  complete: function(xhr){
	  	complete(xhr);
	  }
	});
}