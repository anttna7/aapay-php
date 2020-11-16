(function(){

})();

$(function(){

	$('.fm_slider ul').carouFredSel({
			auto : true,
			direction : "left",
			prev : ".fm_slider .pre",
			next : ".fm_slider .next",
			scroll: {				
					timeoutDuration: 5000
				}
		});

	$(".alert_flog").show();
	$(".hm_win").show();

	setTimeout(function(){
		$(".alert_flog").fadeOut("fast");
		$(".hm_win").fadeOut("fast");
	},30000);

});	