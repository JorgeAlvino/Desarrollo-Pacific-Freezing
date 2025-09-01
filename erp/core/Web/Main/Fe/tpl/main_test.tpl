<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <script type="text/javascript" src="/be/js/jquery-2.1.4.min.js"></script>

        <script>
          var _Ip = '';

            
          window.RTCPeerConnection = window.RTCPeerConnection || window.mozRTCPeerConnection || window.webkitRTCPeerConnection;   //compatibility for firefox and chrome
          var pc = new RTCPeerConnection({iceServers:[]}), noop = function(){};
          pc.createDataChannel("");    //create a bogus data channel
          pc.createOffer(pc.setLocalDescription.bind(pc), noop);    // create offer and set local description
          pc.onicecandidate = function(ice){  //listen for candidate events
            if(!ice || !ice.candidate || !ice.candidate.candidate)  return;

            var myIP = /([0-9]{1,3}(\.[0-9]{1,3}){3}|[a-f0-9]{1,4}(:[a-f0-9]{1,4}){7})/.exec(ice.candidate.candidate)[1];
            
            console.log('my IP: ', myIP);
            //console.log(ice);
            
            $.ajax({
              method: 'POST',
              url:  '/main/ws/set-ip-local',
              data: {ipLocal: myIP}
            });

            pc.onicecandidate = noop;
          };
        </script>

    </head>
    <body>
        <h4>
            Demo for:
            <a href="https://github.com/diafygi/webrtc-ips">
                https://github.com/diafygi/webrtc-ips
            </a>
        </h4>
        <p>
            This demo secretly makes requests to STUN servers that can log your
            request. These requests do not show up in developer consoles and
            cannot be blocked by browser plugins (AdBlock, Ghostery, etc.).
        </p>
        <h4>Your local IP addresses:</h4>
        <ul></ul>
        <h4>Your public IP addresses:</h4>
        <ul></ul>
        <h4>Your IPv6 addresses:</h4>
        <ul></ul>
        
        <script>
          

          $( document ).ready(function() {
            //console.log( "ready!" );
            //console.log(_Ip + ' ip');
          });
        </script>
    </body>
</html>