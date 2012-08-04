// @todo Send presence packet every once in a while to show we are still in the room
var connection;
var server = /https?:\/\/([^\/]*)\//.exec($('#base_url').val())[1];
var connected = false;
var rooms = new Array();
var callbacks = new Array();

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
        connected = true;

        for(i = 0; i < rooms.length; i++)
        {
            connection.muc.join(rooms[i]+'@comments.'+server, $('#username').val(), callbacks[i]);
        }
    }
}

function XMPPJoinRoom(room, callback)
{
    rooms.push(room);
    callbacks.push(callback);
    
    if(connected)
    {
        connection.muc.join(room+'@comments.'+server, $('#username').val(), callback);
    }
}

function XMPPLeaveRoom(room)
{
    var i = rooms.indexOf(room);
    if(i == -1)
    {
        return;
    }

    rooms.splice(i, 1);
    callbacks.splice(i, 1);

    if(connected)
    {
        connection.muc.leave(room+'@comments.'+server, $('#username').val());
    }
}

function XMPPSendComment(room, message)
{
    // Check that we are in the room
    if(rooms.indexOf(room) == -1)
    {
        return;
    }

    connection.muc.message(room+'@comments.'+server, null, message, null, "groupchat");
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
    if($('#username').length == 0 || $('#username').val() == "" || $('#sid').length == 0 || $('#sid').val() == "")
    {
        return;
    }
	
    // Create XMPP connection
	connection = new Strophe.Connection($("#base_url").val() + "http-bind/");
    // Add our SASL mechanism to enable single sign on suport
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
                // Openfire Base64 decodes the SASL text when submitted by HTTP
            	.t(Base64.encode($('#sid').val())).tree();
        }
    });

    // Use blank password since we will authenticate using the session ID
	connection.connect($('#username').val()+"@hiretheworld.com", "", onConnect);

	//Strophe.log = function (level, msg) { console.log('LOG: ' + msg); };
	connection.rawInput = function (data) { console.log('RECV: ' + data); };
    connection.rawOutput = function (data) { console.log('SEND: ' + data); };


    window.onbeforeunload = function(e) 
    {
        connection.sync = true;
        for(i = 0; i < rooms.length; i++)
        {
            connection.muc.leave(rooms[i]+'@comments.'+server, $('#username').val());
        }
        return null;
        connection.flush();
        connection.disconnect();
    };

    function sendComment()
    {
        /*getFile(function(filename, file) 
        {
            if(typeof file != 'undefined' || typeof file != 'null')
            {
                msg.c('file', {'name': filename}, Base64.encode(file)).up();
            }
            connection.send(msg);
        });*/
        //connection.muc.message(room+'@comments.'+server, null, $('input[name="message"]').val(), null, "groupchat");
    }
});