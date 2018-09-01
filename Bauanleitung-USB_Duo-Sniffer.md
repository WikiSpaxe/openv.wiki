## Warum ein weiterer Optolink-USB-Adapter?

Mit dieser Bauanleitung sollen folgende Eigenschaften eines Adapters realisiert werden, die bisherige Veröffentlichungen in dieser Kombination nicht erfüllen:

1. Die optische Schnittstelle soll mechanisch so aussehen, dass auch bei älteren Heizungsgeräten (~Baujahr 2008) während des Betriebs die Abdeckung geschlossen werden kann. Trotzdem müssen die Betriebs- und die Störungs-LED der Heizung sichtbar bleiben.
1. Verwendung des Adapters auch bei den neueren Heizungsgeräten mit Schiebeabdeckung.
1. Mechanische und elektrische Kompatibilität mit den aktuellen Optolink-Adaptern des Herstellers Viessmann.
1. Mitlesen des Datenverkehrs der Heizung/vitotronic durch möglichen Snifferbetrieb. Das heißt z.B., dass Sende- und Empfangs-Datenströme zwischen mehreren Steuergeräten (hier zwei) und der Heizung auf der seriellen Ebene in Echtzeit mitgelesen werden kann - ohne den Datenverkehr zu beeinflussen.
1. Wechselseitige Schreib-/Lesetests originaler Viessmann-Hardware (z.B. [vitoconnect 100](https://github.com/openv/openv/wiki/Vitoconnect-100)) überwachen, um Korrektheit von Adressen oder Neuerungen im Datenaustausch-Protokoll zu ermitteln. Tatsächlich verwendet Viessmann jetzt Telegramm-Bytes, die zurzeit der [Protokollbeschreibung](https://github.com/openv/openv/wiki/Protokoll-300) nicht bekannt waren. Einzelheiten siehe hier unter (["Hinweise zum Aufbau und Betrieb"] (https://github.com/openv/openv/wiki/Bauanleitung-USB_Duo-Sniffer#hinweise-zum-aufbau-und-betrieb)).

## Schaltung

|Stromlaufplan Optolink-Adapter "USB-Duo/Sniffer"|
|:---:|
|![Stromlaufplan Adapter USB-Duo/Sniffer](https://godemann.de/test/git/OptolinkDuo_SCH.JPG)|
|[Stromlaufplan als PDF-Datei](https://godemann.de/test/git/OptolinkDuo_SCH.pdf)|

## Platinen



## Hinweise zum Aufbau und Betrieb


