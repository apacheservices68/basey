$( document ).ready(function() {
    let role = CheckUser();
    let port_socket = SocketPort();
    let domain = window.location.hostname;
    if (port_socket != 0 && role !=0) {
        var socket = io.connect(domain, {
            path: '/sk/socket.io'
        });
        socket.io.on('connect_error', function(err) {
            socket.disconnect();
            console.log('Error connecting to socket server!');
        });
        socket.on('notification', function (data) {

            var message = JSON.parse(data);

            $.notify(message.message, {
                newest_on_top: true,
                allow_duplicates: false,
                allow_dismiss: true,
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
                delay: 5000,
                timer: 2000,
            });

        });
    } else {
        if (role == 0) {
            console.log('Permission denied !');
        }
        else if (port_socket == 0 && role != 0) {
            console.log('Please check SOCKET_PORT in env !');
        }
    }




    function CheckUser() {
        var isRole = 0;
        $.ajax({
            async: false,
            url: '/site/check-user',
            type: 'POST',
            success: function (data) {
                isRole = data;
            }
        });
        return isRole;
    }

    function SocketPort() {
        var port = 0;
        $.ajax({
            async: false,
            url: '/site/socket-port',
            type: 'POST',
            success: function (data) {
                port = data;
            }
        });
        return port;
    }

});
