var connection;
var room = null;
var server = /https?:\/\/([^\/]*)\//.exec($('#base_url').val())[1];

function onConnect(status)
{
    if (status == Strophe.Status.CONNECTING) 
    {
		console.log('Strophe is connecting.');
    } 
    else if (status == Strophe.Status.CONNFAIL) 
    {
		console.log('Strophe failed to connect.');
    }
    else if (status == Strophe.Status.DISCONNECTING) 
    {
		console.log('Strophe is disconnecting.');
    }
    else if (status == Strophe.Status.DISCONNECTED) 
    {
		console.log('Strophe is disconnected.');
    }
    else if (status == Strophe.Status.CONNECTED) 
    {
		console.log('Strophe is connected.');
        connection.muc.init(connection);
    }
}

function userMessage(message)
{ 
    // Add the message to the chat list
    if($(message).find('body').length > 0)
    {
        var text = $(message).find('body').text();
        $('#chat-log').html($('#chat-log').html() + '<br />' + $(message).find('body').text());
    }
    return true; // Return true so we stay on the handlers list
}

function getFile(fileReadCompleteCallback)
{
    var reader = new FileReader();
    var filename = $("#attachment")[0].files[0].name;
    reader.onload = function(evt)
    {  
        fileReadCompleteCallback(filename, evt.target.result);
    };
    var attachment = $("#attachment");
    reader.readAsBinaryString($("#attachment")[0].files[0]);
}

$(function()
{
	// Create XMPP connection
	connection = new Strophe.Connection($("#base_url").val() + "http-bind/");
	connection.addSASLMechanism("X-HIRETHEWORLD-SESSION", 
	{
        'priority': 100000,
        'anonymous': true,
        'success_handler': connection._sasl_success_cb,
        'failure_handler': connection._sasl_failure_cb,
        'message_tree': function() 
        {
            return $build("auth", 
                {
                    xmlns: Strophe.NS.SASL,
                    mechanism: "X-HIRETHEWORLD-SESSION" 
                })
                // I don't know what does a base64 decode, but somewhere between here and evaluateResponse on the server, the text is base64 decoded
            	.t(Base64.encode($('#sid').val())).tree();
        }
    });

	connection.connect($('#username').val()+"@hiretheworld.com", "1234", onConnect);

	//Strophe.log = function (level, msg) { console.log('LOG: ' + msg); };
	connection.rawInput = function (data) { console.log('RECV: ' + data); };
    connection.rawOutput = function (data) { console.log('SEND: ' + data); };

	$('form#join').live('submit', function(ev)
	{
		ev.preventDefault();

        if($('input[name="room"]').val() == "")
        {
            alert("Please enter a room to join");
            return;
        }

        if(room != null)
        {
            connection.muc.leave(room+'@comments.'+server, $('#username').val());
        }

        connection.muc.join( $('input[name="room"]').val()+'@comments.'+server, $('#username').val(), userMessage);
        room = $('input[name="room"]').val();
	});

	$('form#send').live('submit', function(ev)
	{
		ev.preventDefault();

        if(room == null)
        {
            alert("Please join a room first.");
            return;
        }

        /* Old code for uploading a file with the message
        var to = $('input[name="to"]').val();
        var from = $('input[name="from"]').val();
        var message = $('input[name="message"]').val();

        var msg = new Strophe.Builder("iq", {'type': 'set'});
        msg.c('query', {'xmlns':'com:hiretheworld:xmpp:iq:comment'}).up();
        msg.c('comment', {'to':to, 'from':from});
        msg.c('message', {}, message);

        getFile(function(filename, file) 
        {
            if(typeof file != 'undefined' || typeof file != 'null')
            {
                msg.c('file', {'name': filename}, Base64.encode(file)).up();
            }
            connection.send(msg);
        });*/

        connection.muc.message(room+'@comments.'+server, null, $('input[name="message"]').val(), null, "groupchat");
	});
});

// Base64 Encoede/Decode Functions
var Base64 = {
// private property
_keyStr : "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",

// public method for encoding
encode : function (input) {
    var output = "";
    var chr1, chr2, chr3, enc1, enc2, enc3, enc4;
    var i = 0;

    while (i < input.length) {

        chr1 = input.charCodeAt(i++);
        chr2 = input.charCodeAt(i++);
        chr3 = input.charCodeAt(i++);

        enc1 = chr1 >> 2;
        enc2 = ((chr1 & 3) << 4) | (chr2 >> 4);
        enc3 = ((chr2 & 15) << 2) | (chr3 >> 6);
        enc4 = chr3 & 63;

        if (isNaN(chr2)) {
            enc3 = enc4 = 64;
        } else if (isNaN(chr3)) {
            enc4 = 64;
        }

        output = output +
        Base64._keyStr.charAt(enc1) + Base64._keyStr.charAt(enc2) +
        Base64._keyStr.charAt(enc3) + Base64._keyStr.charAt(enc4);

    }

    return output;
},

// public method for decoding
decode : function (input) {
    var output = "";
    var chr1, chr2, chr3;
    var enc1, enc2, enc3, enc4;
    var i = 0;

    input = input.replace(/[^A-Za-z0-9\+\/\=]/g, "");

    while (i < input.length) {

        enc1 = Base64._keyStr.indexOf(input.charAt(i++));
        enc2 = Base64._keyStr.indexOf(input.charAt(i++));
        enc3 = Base64._keyStr.indexOf(input.charAt(i++));
        enc4 = Base64._keyStr.indexOf(input.charAt(i++));

        chr1 = (enc1 << 2) | (enc2 >> 4);
        chr2 = ((enc2 & 15) << 4) | (enc3 >> 2);
        chr3 = ((enc3 & 3) << 6) | enc4;

        output = output + String.fromCharCode(chr1);

        if (enc3 != 64) {
            output = output + String.fromCharCode(chr2);
        }
        if (enc4 != 64) {
            output = output + String.fromCharCode(chr3);
        }

    }

    return output;

},

// private method for UTF-8 encoding
_utf8_encode : function (string) {
    string = string.replace(/\r\n/g,"\n");
    var utftext = "";

    for (var n = 0; n < string.length; n++) {

        var c = string.charCodeAt(n);

        if (c < 128) {
            utftext += String.fromCharCode(c);
        }
        else if((c > 127) && (c < 2048)) {
            utftext += String.fromCharCode((c >> 6) | 192);
            utftext += String.fromCharCode((c & 63) | 128);
        }
        else {
            utftext += String.fromCharCode((c >> 12) | 224);
            utftext += String.fromCharCode(((c >> 6) & 63) | 128);
            utftext += String.fromCharCode((c & 63) | 128);
        }

    }

    return utftext;
}
}