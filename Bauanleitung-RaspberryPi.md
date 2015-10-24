Ich hatte mir die anderen Bauanleitungen alle angeschaut und immer wieder überlegt, ob man das nicht alles auch direkt mit den Raspberry Pi PINs umsetzen kann. Strom ist da. RX,TX ist da. Alles da. Aus meiner Sicht war der Schaltplan von Reiner Ziegler für einen [LAN-Ethernet-Adapter](Bauanleitung-LAN-Ethernet) am besten geeignet ihn auf den UART vom Raspberry Pi zu adaptieren. Gesagt getan und es funktioniert. Im Folgenden mein Schaltplan, welcher im Original von Reiner Ziegler stammt.
![RaspberryPiOptoLink.png](files/RaspberryPiOptoLink.png)(file:RaspberryPiOptoLink.png)
Ich hab die Stromversorgung (die kommt jetzt vom Pi) entfernt und dann alles mit den entsprechenden PINs verknüpft. Etwas weiteres was ich gelernt habe ist, man sollte wirklich exakt die ausgewiesen IR-Sender (SFH487-2) und -Empfänger (SFH309FA) verwenden. Alle anderen funktionierten bei mir nicht. Ich hatte mich von einem Verkäufer die Variante des SFH309FA ohne schwarzes Gehäuse aufzuschwatzen lassen. Schlechte Idee. Die grün leuchtende LED der Heizung hat das IR-Signal überdeckt. Für den SFH309FA hatte ich erst eine Variante mit einem breiterem Streuwinkel. Da kam dann zu wenig IR bei der Heizung an. Die angegeben Elemente sind wirklich die die man braucht.

Um das dann alles auf eine Platine zu bringen und richtig anzuordnen, habe ich mich dann weitestgehend wieder an die Bauanleitungen für den [LAN-Ethernet-Adapter](Bauanleitung-LAN-Ethernet) gehalten. Die hat gut funktioniert. Später hat mir dann ein Kumpel aus einem Plastikblock eine Front mit eine "V" und den passenden Löchern für die Sender und Empfänger gefräst. Das ist auch eine feine Sache.

Auf dem Raspberry Pi hab ich dann [vcontrold](vcontrold) installiert und ein kleines Ruby-Skript geschrieben, das mir in 5min-Intervallen alle Temperaturen ausliest. Mit [gnuplot](http://de.wikipedia.org/wiki/Gnuplot) lasse ich mir am Ende des Tages eine schönes Diagramm erstellen, auf dass ich dann über den Webserver des Raspberry Pi von überall zugreifen kann.

Hier mal der Anfang von meinem /etc/vcontrold/vcontrold.xml :
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"><?xml version="1.0"?></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"><V-Control xmlns:vcontrol="http://www.openv.de/vcontrol"></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <unix></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <config></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <serial></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <tty>/dev/ttyAMA0</tty></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> </serial></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <net></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <port>3002</port></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <allow ip='127.0.0.1'/></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <allow ip='192.168.0.0/16'/></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> </net></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <logging></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <file>/var/log/vcontrold.log</file></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <syslog>n</syslog></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <debug>n</debug></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> </logging></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> <device ID="20CB"/></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> </config></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;"> </unix></span>
<span style="background-color: #d6d6d6; display: block; font-family: "Courier New",Courier,monospace; font-size: 90%; text-align: left;">[...]</span>
