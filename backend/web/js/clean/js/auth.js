function sendRequest(param , url , obj){
    $.ajax({
        type: 'POST',
        url: url,
        data: {
            param :param
        },
        success: function(json) {
            json = JSON.parse(json);
            obj.show();
            //console.log(json);
        },
        error: function(response){
            console.log(response);
        }
    });
}
