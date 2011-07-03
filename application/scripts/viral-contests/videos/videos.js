$(function()
{
  var s1 = new SWFObject('http://localhost/system/plugins/player/hdplayer.swf','player','640','360','9');
  s1.addParam('allowfullscreen','true');
  s1.addParam('allowscriptaccess','always');
  s1.addParam('wmode','transparent');
  s1.addParam('flashvars','playlistXML=http://localhost/system/plugins/player/xml/playlist.xml')
  s1.write('video');
})
