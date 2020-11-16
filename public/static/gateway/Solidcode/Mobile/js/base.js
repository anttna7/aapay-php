(function(){

	//新tabs切换
	function tabs(handles,cons){
		$(handles).each(function(num){
	    	$(this).click(function(){    		
	    		$(handles).removeClass("hover");
	    		$(this).addClass("hover");
	    		$(cons).removeClass("show");
	    		$($(cons)[num]).addClass("show");
	    	});
	    });
	}

	window.tabs = tabs;

})();

$(function(){
	
	$(document.body).css("min-height",$(window).height());
	$(window).resize(function(){		
		$(document.body).css("min-height",$(window).height());
	});

	function copy(id,text){
	        const range = document.createRange();
	        range.selectNode(document.getElementById(id));

	        const selection = window.getSelection();
	        if(selection.rangeCount > 0) selection.removeAllRanges();
	        selection.addRange(range);		
	        document.execCommand('copy');alert(text); 
	}  //id 是要复制的 元素id   text 是要显示的名字


	$('.copy').click(function () {  //点击位置的 class
			copy('article','已复制金额，请黏贴！'); //拷贝文本的id 显示的文字
		})

		$(".tip_win #fuzhi").click(function(){
			$(".tip_win").hide();
		
					$(".alert_flog").hide();
			//copy('article','已复制金额，请黏贴！'); //拷贝文本的id 显示的文字
		});


$("#qx").click(function(){
						$("#tip3").show();
	
			$("#tip2").hide();
		
		});
$("#qxzf").click(function(){
						$("#tip3").show();
	$(".alert_flog").show();
			$("#tip2").hide();
		
		});

$(".gbs").click(function(){
					$(".tip_win").hide();
			$(".alert_flog").hide();
		
		});

$(".closfe").click(function(){
			$(".tip_win").hide();
			$(".alert_flog").hide();
		
		});
});	

function showa(){
	$(".tip_win").hide();
					$(".alert_flog").show();
			$("#tip2").show();
	}