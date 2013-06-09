Hallo zusammen,

heiße Spur gefunden, siehe Nachtrag unten.


mein Raspi ist seit einiger Zeit schon im Dauereinsatz und liefert mir in 2-Minuten-Takt Daten. Neben Außen-, Wasser- und Kesseltemperatur und den Betriebsstunden frage ich als erstes auch die Anlagenuhrzeit ab.

<device ID="20C8"/>

<unit name='DateTime' >
<abbrev>TI</abbrev>
<type>systime</type>
</unit>

<command name='getSystemTimex' protocmd='getaddr' >
<addr>088E</addr>
<len>8</len>
<unit>TI</unit>
<description>Anlagenzeit</description>
</command>

Diese wird auch korrekt ermittelt und außerhalb von "-s /dev/stdout" in eine Datei geschrieben, die anderen Daten werden mittels "-s /dev/stdout" hinzugefügt.
Irgendwann ist es aber soweit, spät nachts am Samstag kommt der "Zeitsprung" hinein in den Sonntag.
Genau ab diesem Zeitpunkt wird mein "getSystemTimex" nicht mehr weiterverarbeitet und damit auch nicht protokolliert.
Im vcontrol-Logfile erscheint folgender Eintrag:
||||||||||||| [16609] Sun Jun 2 00:00:03 2013 : Fehler Unit Wandlung:Fehler Tagwandlung: 07 |
|----|----|----|----|----|----|----|----|----|----|----|----|
||||||||| [16609] Sun Jun 2 00:00:03 2013 : Process 16609 released lock |   |   |
||||||||||||| [16609] Sun Jun 2 00:00:03 2013 : Fehler beim ausfuehren von getSystemTimex |

Tagumwandlung 07 = Sonntag ???

Mein Verdacht auf einen Fehler in der Tagumwandlung 07 erhärtet sich, nachdem mir bei einer Änderung des Anlagendatums (2 Tage zurück) wieder ein korrekter Wert angezeigt wurde:

||||||||| [3921] Sun Jun 2 15:24:03 2013 : Process 3921 released lock |
|----|----|----|----|----|----|----|----|
||||||||| [3921] Sun Jun 2 15:24:03 2013 : Fr,31.05.2013 15:24:14 |
||||||| [3921] Sun Jun 2 15:24:03 2013 : Befehl: quit |


Hier folgend noch 3 Protokollzyklen, der erste ist der noch letzte korrekt ablaufende Prozess (16556),
dann folgt der erste Prozess mit dem Fehler (16609), die folgenden Prozesse (16679) bringen dann weiter hin diesen Fehler (es ist ja noch Sonntag ! ?).

[16488] Sat Jun 1 23:56:31 2013 : Verbindung beendet (fd:1)
[16488] Sat Jun 1 23:56:31 2013 : Child Prozess pid:16488 beendet
[1973] Sat Jun 1 23:58:01 2013 : 127.0.0.1 in allowList (127.0.0.1)
[1973] Sat Jun 1 23:58:01 2013 : Client verbunden 127.0.0.1:37601 (FD:1)
[1973] Sat Jun 1 23:58:01 2013 : Child Prozess mit pid:16556 gestartet
[16556] Sat Jun 1 23:58:01 2013 : Befehl: getSystemTimex
[16556] Sat Jun 1 23:58:01 2013 : konfiguriere serielle Schnittstelle /dev/ttyUSB0
[16556] Sat Jun 1 23:58:01 2013 : Process 16556 tries to aquire lock
[16556] Sat Jun 1 23:58:01 2013 : Process 16556 got lock
[16556] Sat Jun 1 23:58:01 2013 : >SEND: 04
[16556] Sat Jun 1 23:58:01 2013 : Warte auf 05
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 05 (410.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : >SEND: 01
[16556] Sat Jun 1 23:58:01 2013 : >SEND: F7
[16556] Sat Jun 1 23:58:01 2013 : >SEND: 08
[16556] Sat Jun 1 23:58:01 2013 : >SEND: 8E
[16556] Sat Jun 1 23:58:01 2013 : >SEND: 08
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 20 (10.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 13 (10.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 06 (0.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 01 (0.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 06 (0.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 23 (10.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 58 (0.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : <RECV: 14 (0.0 ms)
[16556] Sat Jun 1 23:58:01 2013 : Process 16556 released lock
[16556] Sat Jun 1 23:58:01 2013 : Sa,01.06.2013 23:58:14
[16556] Sat Jun 1 23:58:01 2013 : Befehl: quit
[16556] Sat Jun 1 23:58:01 2013 : Verbindung beendet (fd:1)
[16556] Sat Jun 1 23:58:01 2013 : Child Prozess pid:16556 beendet
[1973] Sat Jun 1 23:58:16 2013 : 127.0.0.1 in allowList (127.0.0.1)
[1973] Sat Jun 1 23:58:16 2013 : Client verbunden 127.0.0.1:37602 (FD:1)
[1973] Sat Jun 1 23:58:16 2013 : Child Prozess mit pid:16561 gestartet
[16561] Sat Jun 1 23:58:16 2013 : Befehl: getTempATiefpass
[16561] Sat Jun 1 23:58:16 2013 : konfiguriere serielle Schnittstelle /dev/ttyUSB0



[16561] Sat Jun 1 23:58:30 2013 : Child Prozess pid:16561 beendet
[1973] Sun Jun 2 00:00:01 2013 : 127.0.0.1 in allowList (127.0.0.1)
[1973] Sun Jun 2 00:00:01 2013 : Client verbunden 127.0.0.1:37603 (FD:1)
[1973] Sun Jun 2 00:00:01 2013 : Child Prozess mit pid:16609 gestartet
[16609] Sun Jun 2 00:00:01 2013 : Befehl: getSystemTimex
[16609] Sun Jun 2 00:00:01 2013 : konfiguriere serielle Schnittstelle /dev/ttyUSB0
[16609] Sun Jun 2 00:00:01 2013 : Process 16609 tries to aquire lock
[16609] Sun Jun 2 00:00:01 2013 : Process 16609 got lock
[16609] Sun Jun 2 00:00:01 2013 : >SEND: 04
[16609] Sun Jun 2 00:00:01 2013 : Warte auf 05
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 05 (1360.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : >SEND: 01
[16609] Sun Jun 2 00:00:03 2013 : >SEND: F7
[16609] Sun Jun 2 00:00:03 2013 : >SEND: 08
[16609] Sun Jun 2 00:00:03 2013 : >SEND: 8E
[16609] Sun Jun 2 00:00:03 2013 : >SEND: 08
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 20 (10.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 13 (0.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 06 (0.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 02 (10.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 07 (0.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 00 (0.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 00 (0.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : <RECV: 14 (10.0 ms)
[16609] Sun Jun 2 00:00:03 2013 : Fehler Unit Wandlung:Fehler Tagwandlung: 07
[16609] Sun Jun 2 00:00:03 2013 : Process 16609 released lock
[16609] Sun Jun 2 00:00:03 2013 : Fehler beim ausfuehren von getSystemTimex
[16609] Sun Jun 2 00:00:03 2013 : Befehl: quit
[16609] Sun Jun 2 00:00:03 2013 : Verbindung beendet (fd:1)
[16609] Sun Jun 2 00:00:03 2013 : Child Prozess pid:16609 beendet
[1973] Sun Jun 2 00:00:18 2013 : 127.0.0.1 in allowList (127.0.0.1)
[1973] Sun Jun 2 00:00:18 2013 : Client verbunden 127.0.0.1:37604 (FD:1)
[1973] Sun Jun 2 00:00:18 2013 : Child Prozess mit pid:16614 gestartet
[16614] Sun Jun 2 00:00:18 2013 : Befehl: getTempATiefpass



[16614] Sun Jun 2 00:00:32 2013 : Child Prozess pid:16614 beendet
[1973] Sun Jun 2 00:02:01 2013 : 127.0.0.1 in allowList (127.0.0.1)
[1973] Sun Jun 2 00:02:01 2013 : Client verbunden 127.0.0.1:37605 (FD:1)
[1973] Sun Jun 2 00:02:01 2013 : Child Prozess mit pid:16679 gestartet
[16679] Sun Jun 2 00:02:01 2013 : Befehl: getSystemTimex
[16679] Sun Jun 2 00:02:01 2013 : konfiguriere serielle Schnittstelle /dev/ttyUSB0
[16679] Sun Jun 2 00:02:01 2013 : Process 16679 tries to aquire lock
[16679] Sun Jun 2 00:02:01 2013 : Process 16679 got lock
[16679] Sun Jun 2 00:02:01 2013 : >SEND: 04
[16679] Sun Jun 2 00:02:01 2013 : Warte auf 05
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 05 (1100.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : >SEND: 01
[16679] Sun Jun 2 00:02:02 2013 : >SEND: F7
[16679] Sun Jun 2 00:02:02 2013 : >SEND: 08
[16679] Sun Jun 2 00:02:02 2013 : >SEND: 8E
[16679] Sun Jun 2 00:02:02 2013 : >SEND: 08
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 20 (10.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 13 (0.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 06 (10.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 02 (0.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 07 (0.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 00 (0.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 02 (10.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : <RECV: 14 (0.0 ms)
[16679] Sun Jun 2 00:02:02 2013 : Fehler Unit Wandlung:Fehler Tagwandlung: 07
[16679] Sun Jun 2 00:02:02 2013 : Process 16679 released lock
[16679] Sun Jun 2 00:02:02 2013 : Fehler beim ausfuehren von getSystemTimex
[16679] Sun Jun 2 00:02:02 2013 : Befehl: quit
[16679] Sun Jun 2 00:02:02 2013 : Verbindung beendet (fd:1)
[16679] Sun Jun 2 00:02:02 2013 : Child Prozess pid:16679 beendet
[1973] Sun Jun 2 00:02:17 2013 : 127.0.0.1 in allowList (127.0.0.1)
[1973] Sun Jun 2 00:02:17 2013 : Client verbunden 127.0.0.1:37606 (FD:1)
[1973] Sun Jun 2 00:02:17 2013 : Child Prozess mit pid:16688 gestartet
[16688] Sun Jun 2 00:02:17 2013 : Befehl: getTempATiefpass

Wie und wo da was mit der Tagumwandlung geschieht habe ich nicht ermitteln können.
Wer kann mir hierzu einen Tipp geben?

Nachtrag:

Für die Tagumwandlung habe ich 2 unterschiedliche Formate gefunden, vielleicht liegt es daran:

%u Wochentag (1..7). 1 entspricht dem Montag.
%w Wochentag (0..6). 0 entspricht dem Sonntag.

Das würde auch die richtige Anzeige von Montag (=1) bis Samstag (=6) erklären, da diese Werte bei beiden Formaten identisch sind.
Nur der Sonntag ist einmal eine 7 und das andere Mal eine 0.

Quelle:
http://www.flashsystems.de/articles/1521


Vielen Dank

Franz
|||||||||   |
|----|----|----|----|----|----|----|----|
|||||||||   |
|||||||   |   |

