var debug = false;

var connection;
var server = "chat.hiretheworld.com";

var connected = false;
var connectionFailed = false;
var closing = false;
var initMUC = true;

var rooms = new Array();
var msgCallbacks = new Array();
var presenceCallbacks = new Array();

var fileReaders = new Array();
var filenames = new Array();
var fileData = new Array();

var pingInterval;

// msgInFligh keeps track of the current message that has been sent, but
// for which no response has been received.  There should only be one
// message in flight at a time
var msgInFlight = null;

// If onConnectedChange is not null, it should be a function that will
// be called by onConnect if the 'connected' variable changes state.
// Return false if this function handles the state change, else return
// true to continue (with a possible re-connection)
var onConnectedChange = null;

// Generates the username as the HTW username - SessionID
function getUsername()
{
  return $('#username').val() + '-' + connection.sid;
}

// Send a presence avaliable packet to the room every minute to indicate we are still active
function roomPing()
{
  for (room in rooms)
  {
    // IE javascript is dumb, and has an extra element at the end which
    // we don't want
    if (isNaN(parseFloat(room)))
    {
      break;
    }

    connection.muc.setStatus(rooms[room] + '@comments.' + server, getUsername());
  }
}

// Callback from Strophe when connection status changes
function onConnect(status)
{
  var lastConnected = connected;
  var doReconnect = false;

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

    if (!closing)
    {
      doReconnect = true;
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

    connection.muc.init(connection);
    for(i = 0; i < rooms.length; i++)
    {
      // Only pass in callbacks on the first join
      // If we pass in callbacks on reconnect, the handlers will be called multiple times
      if(initMUC)
      {
        connection.muc.join(rooms[i] + '@comments.' + server, getUsername(), msgCallbacks[i], presenceCallbacks[i]);
      }
      else
      {
       connection.muc.join(rooms[i] + '@comments.' + server, getUsername());
      }
    }

    clearTimeout(pingInterval);
    pingInterval = setInterval(function() {
      roomPing();
    }, 60000);
    initMUC = false;
  }

  // extra callback to support comments.js
  if (onConnectedChange && (lastConnected != connected))
  {
    doReconnect &= onConnectedChange(connected);
  }

  // attempt to reconnect? (set in DISCONNECTED handler)
  if (doReconnect)
  {
    connection.connect(getUsername(), "", onConnect);
  }

}

/**
 * Call this function for join a comment room
 *
 * @param room The name of the room to join
 * @param msgCallback This handler will be called when a new message arrives in the room
 * @param presenceCallback This handler will be called when a new presence is received from the room
 */
function XMPPJoinRoom(room, msgCallback, presenceCallback)
{
  rooms.push(room);
  msgCallbacks.push(msgCallback);
  presenceCallbacks.push(presenceCallback);

  if(connected)
  {
    connection.muc.join(room + '@comments.' + server, getUsername(), msgCallback, presenceCallback);
  }
}

/**
 * Call this function to notify Openfire that we are leaving the room
 * @param room The name of the room we are leaving
 */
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
    connection.muc.leave(room + '@comments.' + server, getUsername());
  }
}

/**
 * Send a mesage to a room
 *
 * @param room The name of the room we are sending the message to
 * @param message The text of the message we are sending
 */
function XMPPSendComment(room, message)
{
  // Check that we are in the room
  if(rooms.indexOf(room) == -1)
  {
    return;
  }

  // Wait until FileReaders have finished reading the files to upload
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

  // If we aren't connected set a timeout to try sending again in 100ms
  if(!connection && !connectionFailed)
  {
    setTimeout( function() {
      XMPPSendComment(room, message);
    },100);
    return true;
  }
  else if(connectionFailed) // If we couldn't connect to Openfire, we can't send messages
  {
    return false;
  }

  // Send the message.  Strophe.cm.js should prevent us from losing the
  // message if the connection drops, but this doesn't currently work.
  // Only close #ajax-loader after msgInFlight is cleared
  msgInFlight = connection.muc.message(room + '@comments.' + server, null, message, null, "groupchat");

  return true;
}

/**
 * Notify Openfire that we submitted a comment via AJAX
 *
 * @param room The name of the room we sent the message to
 * @param commentID The id of comment which was saved into DB
 * @param files (optional) array of files (path, name)
 */
function XMPPSendCommentNotification(room, commentID, files)
{
  // Check that we are in the room
  if(rooms.indexOf(room) == -1)
  {
    return;
  }

  if(!connection && !connectionFailed)
  {
    setTimeout( function() {
      XMPPSendCommentNotification(room, commentID, files);
    }, 100);
    return true;
  }
  else if(connectionFailed)
  {
    return false;
  }

  // basic xmpp message
  room = room + '@comments.' + server;
  msg = $msg({
    to: room,
    from: connection.jid,
    type: "groupchat",
    id: connection.getUniqueId()
  }).c("body", { xmlns: Strophe.NS.CLIENT }).t("");
  msg.up();

  msg.c("base_url", {xmlns: "com:hiretheworld:xmpp"}, $('#base_url').val());
  msg.c("new_comment", {xmlns: "com:hiretheworld:xmpp"}, commentID.toString());

  // add files
  if (typeof(files) == "object")
  {
    for (var path in files)
    {
      var name = files[path];
      msg.c("file", {xmlns: "com:hiretheworld:xmpp", filename: name}, path);
    }

  }

  connection.send(msg);

  return true;
}

/**
 * Delete a comment
 *
 * @param room The name of the room we are deleting the message from
 * @param commentID The id of comment which we are deleting
 */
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

  room = room + '@comments.' + server;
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


/**
 * Use the FileReader api to read a file and store the data
 *
 * @param field The HTML input field
 * @param fileTooLargeCallback The function called if the file exceeds 20MB
 */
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

/**
 * Called by Strophe to attach files and base_url before sending a message
 *
 * @param msg The Strophe message object
 */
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

  // Set the ping interval to 50 seconds and the server timeout interval to 100 seconds
  connection.connectionmanager.configure(
  {
    receiveTimeout: 100, // in seconds
    pingTimeout: 50, // in seconds
  });

  // Use blank password since we will authenticate using the session ID
  connection.connect(getUsername(), "", onConnect);

  if(debug)
  {
    connection.rawInput = function (data) { console.log('RECV: ' + data); };
    connection.rawOutput = function (data) { console.log('SEND: ' + data); };
  }

  // Before the window closings or we go to another page, leave all the rooms and disconnect
  window.onbeforeunload = function(e)
  {
    closing = true;
    clearTimeout(pingInterval);
    connection.sync = true;
    for(i = 0; i < rooms.length; i++)
    {
      connection.muc.leave(rooms[i] + '@comments.' + server, getUsername());
    }
    connection.flush();
    connection.disconnect();
  };
});