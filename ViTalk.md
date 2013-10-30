Vor einiger Zeit habe ich auch eine Software für das 300er Protokoll geschrieben. Vcontrold konnte da nur KW und vconnect entsprach auch nicht so ganz meinen Vorstellungen.
Wer damit experimentieren möchte, kann es hier downloaden: [vitalk.tgz](files/vitalk.tgz)

Es hat keine XML Konfiguration. Stattdessen gibt es für jeden Parameter eine kleine C-Funktion in der ggf. entsprechende Anpassungen gemacht werden.
Ich benutze es für die Vitodens B3HA und dafür sind in dem Archiv auch die Parameter konfiguriert.

Die Funktionen werden in einer Tabelle verwaltet. Nach dem Start gibt es einen Telnet-Port über den die Bedienung möglich ist.
Die Parameter werden beim Lesezugriff gecached, so dass relativ schnelle Zugriffe auch von verschiedenen Prozessen aus möglich sind.
