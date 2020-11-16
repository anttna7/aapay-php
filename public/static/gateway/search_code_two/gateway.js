//异步post提交方法
function ajaxPost(url, data, success, error) {

    //加入csrf
    if (typeof(data._csrf) == "undefined") {
        data._csrf = csrfToken;
    }

    $.post({
        url: url,
        data: data,
        dataType: 'json',
        success: function (response) {
            //额外处理
            success(response);
        },
        error: function (data) {
            //额外处理
            //if (data != null) {
            //    alert(data);
            //}
        }
    });

}