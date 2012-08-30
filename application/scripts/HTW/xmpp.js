var connection;
var server = "chat.hiretheworld.com";

var connected = false;
var connectionFailed = false;
var closing = false;
var initMUC = true;
var debug = true;

var rooms = new Array();
var msgCallbacks = new Array();
var presenceCallbacks = new Array();

var fileReaders = new Array();
var filenames = new Array();
var fileData = new Array();

var pingInterval;

function roomPing()
{
    // Send a presence avaliable packet to the room every minute to indicate we are still active
    for(room in rooms)
    {
        connection.muc.setStatus(rooms[room]+'@comments.'+server, $('#username').val());
    }
}

function onConnect(status)
{
    if (status == Strophe.Status.CONNECTING) 
    {
		if(debug) 
        {
            console.log('Strophe is connecting.');
        }
        connected = false;
        connectionFailed = false;
    } 
    else if (status == Strophe.Status.CONNFAIL) 
    {
        if(debug) 
        {
		  console.log('Strophe failed to connect.');
        }
        connected = false;
        connectionFailed = true;
    }
    else if (status == Strophe.Status.DISCONNECTING) 
    {
        if(debug) 
        {
		  console.log('Strophe is disconnecting.');
        }
        connected = false;
        connectionFailed = false;
    }
    else if (status == Strophe.Status.DISCONNECTED) 
    {
        if(debug) 
        {
		  console.log('Strophe is disconnected.');
        }
        connected = false;
        connectionFailed = false;

        if(!closing)
        {
            connection.connect($('#username').val()+"@hiretheworld.com", "", onConnect);
            initMUC = true;
        }
    }
    else if (status == Strophe.Status.CONNECTED) 
    {
        if(debug) 
        {
		  console.log('Strophe is connected.');
        }

        connected = true;
        connectionFailed = false;

        if(initMUC)
        {
            initMUC = false;
            connection.muc.init(connection);
            for(i = 0; i < rooms.length; i++)
            {
                connection.muc.join(rooms[i]+'@comments.'+server, $('#username').val(), msgCallbacks[i], presenceCallbacks[i]);
            }
        }

        clearTimeout(pingInterval);
        pingInterval = setInterval(function() {
            roomPing();
        }, 60000);
    }
}

function XMPPJoinRoom(room, msgCallback, presenceCallback)
{
    rooms.push(room);
    msgCallbacks.push(msgCallback);
    presenceCallbacks.push(presenceCallback);
    
    if(connected)
    {
        connection.muc.join(room+'@comments.'+server, $('#username').val(), msgCallback, presenceCallback);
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
    msgCallbacks.splice(i, 1);
    presenceCallbacks.splice(i, 1);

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

    while(fileReaders.length > 0)
    {
        if(fileReaders[0].readyState == 2)
        {
            fileReaders.splice(0, 1);
        }
        else
        {
            setTimeout( function() {
                    XMPPSendComment(room, message);
                },100);
            return true;
        }
    }

    if(!connection && !connectionFailed)
    {
        setTimeout( function() {
            XMPPSendComment(room, message);
        },100);
        return true;
    }
    else if(connectionFailed)
    {
        return false;
    }

    connection.muc.message(room+'@comments.'+server, null, message, null, "groupchat");
    $.modal.close();
    return true;
}


function XMPPSendCommentNotification(room, commentID)
{
    // Check that we are in the room
    if(rooms.indexOf(room) == -1)
    {
        return;
    }

    if(!connection && !connectionFailed)
    {
        setTimeout( function() {
            XMPPSendCommentNotification(room, commentID);
        },100);
        return true;
    }
    else if(connectionFailed)
    {
        return false;
    }

    room = room+'@comments.'+server;
    msg = $msg({
        to: room,
        from: connection.jid,
        type: "groupchat",
        id: connection.getUniqueId()
      }).c("body", { xmlns: Strophe.NS.CLIENT }).t("");
      msg.up();
    
    msg.c("base_url", {xmlns: "com:hiretheworld:xmpp"}, $('#base_url').val());
    msg.c("new_comment", {xmlns: "com:hiretheworld:xmpp"}, commentID.toString());
    connection.send(msg);

    return true;
}

function XMPPDeleteComment(room, commentID)
{
    // Check that we are in the room
    if(rooms.indexOf(room) == -1)
    {
        return;
    }

    if(!connection && !connectionFailed)
    {
        setTimeout( function() {
            XMPPSendCommentNotification(room, commentID);
        },100);
        return true;
    }
    else if(connectionFailed)
    {
        return false;
    }

    room = room+'@comments.'+server;
    var msg;
    msg = $msg({
        to: room,
        from: connection.jid,
        type: "groupchat",
        id: connection.getUniqueId()
      }).c("body", { xmlns: Strophe.NS.CLIENT }).t("");
      msg.up();
    
    msg.c("base_url", {xmlns: "com:hiretheworld:xmpp"}, $('#base_url').val());
    msg.c("delete", {xmlns: "com:hiretheworld:xmpp"}, commentID.toString());
    connection.send(msg);
    return true;
}

function XMPPReadFile(field, fileTooLargeCallback)
{
    if(typeof field == "undefined")
    {
        return;
    }

    var reader = new FileReader();
    var filename = field.files[0].name;
    reader.onload = function(evt)
    { 
        // Check the file size
        // Max file size 20M
        if(evt.total > 20971520)
        {
            if(typeof fileTooLargeCallback == "function")
            {
                fileTooLargeCallback(filename, evt.total);
            }
        }
        else
        {
            filenames.push(filename);
            fileData.push(evt.target.result);            
        }
    };
    reader.readAsBinaryString(field.files[0]);
    fileReaders.push(reader);
    $(field).val('');
}

function attachFiles(msg)
{
    msg.c("base_url", {xmlns: "com:hiretheworld:xmpp"}, $('#base_url').val());
    if(filenames.length != fileData.length)
    {
        return false;
    }

    for(i = 0; i < filenames.length; i++)
    {
        msg.c("file", {xmlns: "com:hiretheworld:xmpp", filename: filenames[i]}, Base64.encode(fileData[i]));
    }
    msg.up();
    
    filenames = new Array();
    fileData = new Array();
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
    initMUC = true;

    if(debug)
    {
        connection.rawInput = function (data) { console.log('RECV: ' + data); };
        connection.rawOutput = function (data) { console.log('SEND: ' + data); };
    }

    window.onbeforeunload = function(e) 
    {
        closing = true;
        clearTimeout(pingInterval);
        connection.sync = true;
        for(i = 0; i < rooms.length; i++)
        {
            connection.muc.leave(rooms[i]+'@comments.'+server, $('#username').val());
        }
        connection.flush();
        connection.disconnect();
    };
});