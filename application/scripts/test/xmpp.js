var connection;

$(function()
{
	// Create XMPP connection
	connection = new Strophe.Connection("http://localhost/http-bind/");
	connection.connect("kevinxmpp", "1234", function() 
	{
		var b = 1;
	});

	//Strophe.log = function (level, msg) { console.log('LOG: ' + msg); };
	connection.rawInput = function (data) { console.log('RECV: ' + data); };
    connection.rawOutput = function (data) { console.log('SEND: ' + data); };

	$('form').live('submit', function(ev)
	{
		ev.stopPropagation();
		var to = $('input[name="to"]').val();
		var from = $('input[name="from"]').val();
		var message = $('input[name="message"]').val();
		var type = "test";

		var msg = new Strophe.Builder("iq", null);
		msg.c('query', {'xmlns':'com:hiretheworld:xmpp:iq:comment'}).up();
		msg.c('comment', {'to':to, 'from':from});
		msg.c('body', {}, message).up();

		connection.send(msg);

	//<iq type="set" to="aleander" id="coord">
		//<query xmlns="com:hiretheworld:xmpp:iq:comment"/>
		//<comment type="" to="" from="">
			//<body>
				// Body
			//<body>
			//<file name="">
				// File content
			//</file>
		//</comment>
		//</iq>

	});
});