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