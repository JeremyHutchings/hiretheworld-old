var connection;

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
		console.log('ECHOBOT: Send a message to ' + connection.jid + ' to talk to me.');

		connection.addHandler(onIQ, null, 'iq', null, null,  null); 
    }
}

function onIQ(iq)
{
	if($(iq).find("comment").length > 0)
	{
		onComment($(iq).find("comment"));
	}
}

function onComment(comment)
{
	alert($(comment).find("message").text());
}

$(function()
{
	// Create XMPP connection
	connection = new Strophe.Connection("http://localhost/http-bind/");
	connection.connect("kevinxmpp@hiretheworld.com", "1234", onConnect);

	//Strophe.log = function (level, msg) { console.log('LOG: ' + msg); };
	connection.rawInput = function (data) { console.log('RECV: ' + data); };
    connection.rawOutput = function (data) { console.log('SEND: ' + data); };

	$('form#set').live('submit', function(ev)
	{
		ev.preventDefault();
		ev.stopPropagation();
		var to = $('input[name="to"]').val();
		var from = $('input[name="from"]').val();
		var message = $('input[name="message"]').val();

		var msg = new Strophe.Builder("iq", {'type': 'set'});
		msg.c('query', {'xmlns':'com:hiretheworld:xmpp:iq:comment'}).up();
		msg.c('comment', {'to':to, 'from':from});
		msg.c('message', {}, message).up();

		connection.send(msg);
	});

	$('form#get').live('submit', function(ev)
	{
		ev.preventDefault();
		ev.stopPropagation();
		var id = $('input[name="id"]').val();
		var msg = new Strophe.Builder("iq", {'type': 'get'});
		msg.c('query', {'xmlns':'com:hiretheworld:xmpp:iq:comment'}).up();
		msg.c('comment', {'id':id});

		connection.send(msg);
	});
});