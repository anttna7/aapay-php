
			
			
			$('.leftmenu>ul>li>a').click(function(e) {
				$('.leftmenu>ul>li>a').removeClass('on');
                $(this).addClass('on');
				$('.leftmenu>ul>li ul').slideUp();
				$(this).next('ul').slideDown();
            });
			
			$('.tabtitle span').click(function(e) {
				$('.tabtitle span').removeClass('on');
                $(this).addClass('on');
            });


















