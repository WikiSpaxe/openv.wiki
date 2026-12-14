# Vitodens 222-F FS2B-19 · Gebläsedrehzahl und Brennerwerte

Für die Vitodens 222-F, Typ FS2B mit 19 kW, lassen sich über Optolink **die vom Gasfeuerungsautomaten vorgegebene Drehzahl, die gemeldete Ist-Drehzahl und die PWM-Vorgabe getrennt lesen**. Dieser Eintrag ergänzt die [Adressentabelle für 20CB](https://github.com/openv/openv/wiki/Adressen) um die am Gerät geprüften GFA-Werte.

Getestet mit Gerätekennung `20CB`, Erweiterung `012B`, Profil `VScotHO1_40`, Codierstecker `235F:0101` und GFA P80/P81/P82 = `23 05 33` hex. P80 = `23` hex kennzeichnet hier den CES-Zweig in Vitosoft. Die Belegung ist chipabhängig. Insbesondere kann P09 bei anderen Geräten eine andere Einheit haben.

## Welche Daten brauche ich für welche Frage?

| Frage | Geeignete Datenpunkte | Was beim Auswerten wichtig ist |
|---|---|---|
| Brennt die Flamme? | `55D3[5]` und `55DD[0]`, jeweils Bit 5 | Auch `01` ist ungleich null, das Flammenbit ist dann aber aus. |
| Was fordert der Feuerungsautomat vom Gebläse? | P09 und P10 | P09 ist eine Drehzahl, P10 ein Tastverhältnis. |
| Wie schnell läuft das Gebläse? | P06 im Vergleich zu P09 | Bei einer Laständerung können Soll und Ist auseinanderlaufen. |
| Wie weit moduliert das Gerät herunter? | P84, Flammenbit, P06, P09, A305 und A38F über mehrere Abfragen | Heizbetrieb, Speicherladung, Start und Nachlauf getrennt betrachten. |
| Gibt es eine feste externe Leistungsvorgabe? | `0xA380`, beide Bytes | Den Status mit auswerten. `00 FF` bedeutet Automatik. |
| Wie viel Gas verbraucht das Gerät? | Differenz zweier Gaszählerstände und Zeitabstand | P05 ist ein elektrisches Signal. Die Prozentanzeigen ersetzen den Zähler nicht. |

## Zwei getrennte Adressräume

Die normale Regelungsabfrage verwendet `Virtual_READ`. Die P-Werte stammen aus `GFA_READ`. Die Adresse allein identifiziert einen Datenpunkt nicht. Beispielsweise bezeichnet `0x4009` in einer älteren virtuellen Zuordnung den Integralanteil eines Raumreglers. Bei der hier geprüften GFA-Abfrage ist es der Drehzahl-Sollwert.

Für die Messung teilten sich die normalen vcontrold-Abfragen und ein lesender Diagnoseclient die Schnittstelle mit einer gemeinsamen Sperre. Der Client nutzte für die GFA-Abfrage das [KW-Leseverfahren](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/docs/kw_protocol.md#L143-L200) und für die Regelungswerte P300. Eine Messreihe braucht mehrere Sekunden. Die Werte werden nacheinander erfasst. Zum Vergleich eignen sich stabile Betriebsphasen.

### Regelung

Bytepositionen beginnen bei null. Rohbytes sind in Hexadezimalschreibweise angegeben. Die Prozent- und Drehzahlwerte sind dezimal.

| Größe | Adresse | Blocklänge | Auswertung | Unterer beobachteter Lastpunkt |
|---|---|---:|---|---|
| Modulationsgrad | [`0xA305`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L426-L437) | 2 | Byte 0 ÷ 2 | `2E 01` → 23 % |
| Anlagen-Istleistung | [`0xA38F`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L3367-L3377) | 2 | Byte 0 ÷ 2, Byte 1 = Status | `2B 01` → 21,5 %, ein |
| Flamme | [`0x55D3`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L3566-L3574) | 9 | Byte 5, Maske `0x20` | `21` → ein |
| Flammensignal | [`0x55DD`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L3910-L3919) | 1 | Byte 0, Maske `0x20` | `21` → ein |

Bei `0xA38F` ist der [Status](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L9676-L9686) separat definiert. Bei `0xA305` führt der aktuelle Profilzweig 306 nur das Wertfeld. Die ältere XML führt zu beiden Adressen ein Statusfeld. Wer bei der Ausgabe auf ganze Prozent rundet, sieht 22 % für `2B`. Das ganze Bytepaar als 16-Bit-Leistung zu deuten wäre falsch.

Im ersten Byte des Blocks `0x55D3` standen bei einer Messung `20` hex, also 32 dezimal. Das entsprach hier P00. Für die Flammenanzeige ist das Bit im sechsten Byte maßgeblich. Bei Stillstand wurden dort und bei `0x55DD` jeweils `01` gelesen, die Maske `0x20` war beide Male null.

### Blocklänge und Feldlänge bei der Steckerkennung

Vitosoft führt bei Ereignis 486 eine Blocklänge von 16 und eine Feldlänge von zwei Bytes. Die zwei Bytes für die [Kennziffer](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L1178-L1187) reichen zum Lesen des Feldes. Bei der untersuchten FS2B-19 war auch der ganze Block lesbar.

| Adresse | Empfangene Bytes in Originalreihenfolge |
|---|---|
| `0x7656` | `23 5F 01 01` |
| `0x1040` | `01 5F 23`, gefolgt von 13 Nullbytes |

Die ersten drei Bytes von `0x1040` stimmen hier mit Byte 2, 1 und 0 von `0x7656` überein. Das dritte Byte ist im Profil an dieser Stelle nicht als eigenes Feld definiert. Für Vergleiche der GWG- und GFA-Revision deshalb die vier Bytes von `0x7656` angeben.

### Feuerungsautomat CES

Jeder Datenpunkt der Tabelle belegt ein Byte im GFA-Adressraum. Die P-Nummern sind dezimal, die Adressen hexadezimal. Die Umrechnungen beziehen sich auf den jeweiligen Rohwert. Alle folgenden Abfragen waren reine Lesezugriffe.

| P | Adresse | Bedeutung | Umrechnung |
|---|---|---|---|
| 00 | `0x4000` | Momentane Leistung | direkt in % |
| 05 | `0x4005` | Ansteuersignal Gasstellglied | × 0,3922 in % |
| 06 | `0x4006` | Drehzahl-Istwert | × 30 in U/min |
| 09 | [`0x4009`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L2347-L2358) | Drehzahl-Sollwert | × 30 in U/min |
| 10 | `0x400A` | PWM-Sollwert Gebläse | × 0,4 in % |
| 13 / 14 / 15 | `0x400D` / `0x400E` / `0x400F` | Ionisation Ist, Basis, Soll | Punkte, direkt |
| 80 / 81 / 82 | `0x4050` / `0x4051` / `0x4052` | Chip, FA-Version, FA-Revision | hex anzeigen |
| 84 | `0x4054` | Betriebsphase | Rohcode |
| 100 | [`0x4064`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L2654-L2666) | Minimale Leistung | × 0,3922 in % |
| 106 | [`0x406A`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L2719-L2727) | CRC Codierstecker | Prüfwert, Rohbyte |

### Beispielmessungen

| Zustand | P00 | P06 Ist | P09 Soll | P05 | A305 | A38F | P100 |
|---|---:|---:|---:|---:|---:|---:|---:|
| Brenner und Gebläse aus | 0 % | 0 | 0 | 0 % | 0 % | 0 % | 32,6 % |
| Kleine Leistung | 32 % | 1.530 | 1.530 | 35,7 % | 23 % | 21,5 % | 32,6 % |
| Teillast | 45 % | 2.130 | 2.130 | 38,0 % | 41 % | 40 % | 32,6 % |
| Veränderte Last | 78 % | 3.690 | 3.660 | 47,5 % | 77 % | 76,5 % | 32,6 % |

Drehzahlen in U/min. P05 beschreibt die Ansteuerung des Gasstellglieds. Der tatsächliche Gasvolumenstrom lässt sich daraus allein nicht bestimmen. P106 war auf diesem Gerät `25` hex. P100 blieb auch bei stehendem Gebläse bei `53` hex. Das sind 83 × 0,3922 = 32,5526 %. Für die Anzeigen P00, P100, A305 und A38F ist kein gemeinsamer kW-Bezug nachgewiesen.

**Prüfbeispiel für den Decoder.** Bei kleiner Last wurden P00, P05, P06, P09, P10 und P100 in dieser Sortierung als `20 5B 33 33 24 53` gelesen. `33` hex ergibt 51 × 30 = 1.530 U/min. `24` hex ergibt 36 × 0,4 = 14,4 %. Die Zahlen beziehen sich auf die Diagnoseauflösung.

## Geräteprofil und Steckerstand prüfen

1. Die **Regelung** identifizieren. Hier wurden `20CB` und die Erweiterung `012B` ermittelt. Die Kennung allein beschreibt den Feuerungsautomaten noch nicht.
2. Den **FA-Chip** bestimmen. Hier lieferten die [Kopie in der Regelung bei `0x7650`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L739-L747) und [P80 im GFA bei `0x4050`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L9650-L9671) übereinstimmend `23` hex, also 35 dezimal. P81 und P82 sind die Softwarekennung des FA. `2B` aus der Geräteabfrage gehört zur Regelung.
3. Die **Einheit für diesen Chip** prüfen. Im selben Profil sind für `0x4009` sowohl [Drehzahl in U/min](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L2345-L2358) als auch [Modulationssollwert in Prozent](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L2854-L2868) hinterlegt. Für `0x23` gilt hier die erste Variante. Ein Decoder, der nur nach der Adresse sucht, kann einen plausiblen, aber falschen Wert liefern.
4. Den **Stecker** separat erfassen. Im [Block `0x7656`](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L694-L737) stehen nacheinander Typ, Gerätekennung, Revision GWG und Revision GFA. Bei `235F:0101` gegenüber `235F:0201` ändert sich damit die GWG-Revision. Die ausgewiesene GFA-Revision bleibt `01`. Sie sagt allein nichts über die Gleichheit aller Daten aus.

Die [Sachnummer](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L9086-L9095) lässt sich in den ersten sieben Bytes des 16-Byte-Blocks `0x1010` als ASCII lesen. `37 38 33 34 30 33 31` ergibt hier `7834031`. Das ist die Sachnummer des Steckers. Die Herstellnummer der Anlage wird für diesen Vergleich nicht benötigt.

### Weitere lesbare CES-Werte

| P | GFA-Adresse | Größe | Beispiel oder Auswertung |
|---|---|---|---|
| 01 | `0x4001` | Aktueller Störcode | `00` bei den regulären Stichproben |
| 07 / 08 | `0x4007` / `0x4008` | Letzter Fehler und damalige Phase | Historische Angaben getrennt von P01 und P84 halten |
| 16 | `0x4010` | Kalibrationsleistung | `87` hex × 0,3906 ergibt rund 52,7 %. Anderer Faktor als bei P100. |
| 17 | `0x4011` | Flammenbildungszeit | `0F` hex ÷ 10 ergibt 1,5 s |
| 25 / 27 / 28 | `0x4019` / `0x401B` / `0x401C` | Io-Kalibrationsmaximum, Kompensation, Minimum nach Zündung | Rohwerte in Punkten. Die Einheit µA ist dafür nicht belegt. |
| 26 | `0x401A` | Zündungen bis zur nächsten Kalibration | [CES-Zuordnung](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L2416-L2427). Der Wert nahm in den Stichproben von 147 auf 142 ab. Für die Zahl der Brennerstarts einen eigenen Zähler verwenden. |
| 83 / 90 | `0x4053` / `0x405A` | Gerätekonfiguration und FA-Typ des Steckers | `21` / `02` hex |
| 101 / 102 | `0x4065` / `0x4066` | Zwei Kennbytes des Steckers | `5F 01` hex |
| 103 / 104 | `0x4067` / `0x4068` | Tag und Monat laut Profil | `19 02` hex. Aus diesen zwei Bytes ergibt sich kein Jahr. |
| 107 / 108 | `0x406B` / `0x406C` | Kennbytes FA40 und FA41 | `05 00` hex |

Im Datenstand 0.0.26.4683 enthält das Geräteprofil 306 insgesamt 94 Einträge mit `GFA_READ` für verschiedene FA-Typen. Die zugehörige CES-Menügruppe 18630 enthält 59 Felder. Die Tabelle ist eine Auswahl. Die [XML-Dokumentation](https://github.com/sarnau/InsideViessmannVitosoft/blob/main/VitosoftXML.md) hilft bei abweichenden Datenständen. In der geprüften älteren mitgelieferten `ecnEventType.xml` standen A305 und A38F bereits mit `Div2`, aber es gab dort keinen Eintrag mit `FCRead = GFA_READ`.

### Drei häufige Verwechslungen

* **32,5 oder 32,6 % bei P100.** Das Rohbyte `53` ist dezimal 83. Mit `83 × 100 / 255 = 32,5490…` zeigt ein Programm 32,5 % an. Mit dem Profilfaktor `83 × 0,3922 = 32,5526` zeigt es 32,6 % an. Beide Anzeigen können von exakt demselben Byte stammen. Deshalb P100 beim Vergleichen immer auch in Hex angeben.
* **5 % bei GWG71.** Im Block `0x1070` stehen am Anfang `05 05`. [GWG71](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L1206-L1218) ist das zweite Byte. Das erste gehört zur minimalen Kesseltemperatur. Die [Mindestdrehzahl bei Offset 5](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L1374-L1386) betrifft die interne Pumpe. Aus den 5 % lässt sich keine Gasleistung in kW ableiten.
* **Null mit Status AUTO.** Der externe Leistungsbefehl `nviCFDMProdCmd` bei `0xA380` ergab hier im Stillstand, bei kleiner und bei höherer Last jeweils `00 FF`. Der zweite Wert kennzeichnet Automatik. Der Eingang ist daher ungeeignet, um daraus die gerade intern angeforderte Brennerleistung abzulesen. Zur Bedeutung des Status siehe [Viessmann LON-Handbuch, S. 61–62](https://assets.unilogcorp.com/267/ITEM/DOC/VIESSMANN_7179_113_Catalog.pdf#page=61).

## Was passiert bei wechselnder Last?

**Beobachtung am Gerät.** In einer Reihe von 68 regulären Abfragen blieb P100 immer bei 32,6 %. Bei 42 Abfragen mit P84 = 6 waren P06 und P09 jeweils positiv. 24-mal standen beide bei 1.530 U/min. Die höchste in dieser Reihe gemessene Ist-Drehzahl war 4.680 U/min. Der kleinste beobachtete Sollwert bei laufendem Brenner war 1.530 U/min. Ein dauerhafter Abstand zwischen einem niedrigeren Sollwert und einem bei 1.530 U/min verharrenden Gebläse war nicht zu sehen.

**Gegenprobe beim Abschalten.** Einmal zeigten P09 und P10 bereits null, P06 noch 1.290 U/min und P00 noch 27 %. P84 war 0, A305 ebenfalls 0 %. Das Gebläse lief aus. Wer nur nach `P00 > 0` oder `P06 > 0` filtert, kann so einen vermeintlichen Betriebspunkt unter der Mindestlast finden. Die zuvor gespeicherte Anlagen-Istleistung war in diesem Moment noch nicht aktualisiert.

### Wie gut folgt P00 der Drehzahl?

Der ganzzahlige Anteil von `100 × P06 / 4680` passte bei 41 von 42 Abfragen mit P84 = 6 zu P00. Beim Auslaufen ergeben sich `100 × 1290 / 4680 ≈ 27,56` und damit ebenfalls die beobachteten 27 %. Eine Abweichung gab es bei 2.220 U/min mit P00 = 48 % statt der errechneten 47 %. Die Drehzahlen werden in Schritten zu 30 U/min gemeldet. Die 4.680 U/min sind hier ein **empirischer Bezugswert**. Das ist keine allgemeine Formel für alle Vitodens.

### Wie können 32 %, 23 % und 21,5 % zusammenpassen?

**Messwerte.** Im 16-Byte-Block `0x1090` stehen an den Positionen 1 bis 10 die [Kennlinienpunkte GWG91 bis GWG9A](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L1458-L1596). Der betrachtete `235F:0101` lieferte folgende Werte.

| Leistung laut Feldbezeichnung in % | 10 | 20 | 30 | 40 | 50 | 60 | 70 | 80 | 90 | 100 |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| Rohbyte hex | 18 | 1D | 25 | 2C | 34 | 3E | 47 | 50 | 5A | 64 |
| Modulationsgrad laut Feldbezeichnung in % | 24 | 29 | 37 | 44 | 52 | 62 | 71 | 80 | 90 | 100 |

**Hypothese zur Anzeige.** Die folgenden Rechenschritte rekonstruieren Messwerte dieser Anlage. Der interne Algorithmus ist unbekannt. Die Halbprozentauflösung im letzten Schritt ist durch das Geräteprofil belegt.

1. Das erste Byte von `55D3` ergibt 32 dezimal. Auf der Kennlinie liegt das zwischen 29 und 37. Die Rückrechnung ergibt `20 + 10 × (32 − 29) / (37 − 29) = 23,75`. Abrunden liefert die gemessenen **23 %** bei A305.
2. Mit einem aus den Messwerten abgeleiteten Raster von 60 Einheiten und ganzzahliger Division ergibt sich `(23 × 60) // 100 = 13`, danach `(13 × 200) // 60 = 43`. Das entspricht dem Byte `2B` hex und **21,5 %** bei A38F. Die 60 sind keine nachgewiesene Zahl physischer Leistungsstufen.
3. Dieselbe Rechnung liefert für 45 zunächst 41 % und dann 40 %. Für 78 ergeben sich 77 % und 76,5 %. Bei neun von zehn zusammengehörigen Abfragen einschließlich Stillstand stimmten beide berechneten Anzeigen mit den gelesenen Werten überein. Für Stillstand wurden beide Werte direkt als null angesetzt.

**Abweichung bei veränderlicher Last.** Innerhalb einer Abfragefolge standen zuerst P00 = 69, dann `55D3[0]` = 67, A305 = 65 % und A38F = 66,5 %. Mit 67 ergibt das Modell 65 % für beide Anzeigen. Die 66,5 % passen zum früheren Wert 69. Zeitversetzte Abfragen und unterschiedliche Aktualisierungszeitpunkte sind mögliche Ursachen. Zur Prüfung der Hypothese eignen sich vor allem länger konstante Lasten oberhalb des Minimums.

## Decoder ohne Optolink testen

Dieses Python-Beispiel prüft ausschließlich die dokumentierten Umrechnungen an einer realen Abfragefolge. Es öffnet keine Verbindung. Die Modellrechnung aus dem vorherigen Abschnitt ist für das Dekodieren der gelesenen Bytes nicht erforderlich.

```python
a305 = bytes.fromhex("2E 01")
a38f = bytes.fromhex("2B 01")
b55d3 = bytes.fromhex("20 72 78 00 00 21 0B 62 00")
b55dd = bytes.fromhex("21")

# Sechs einzelne GFA-Antworten in der angegebenen Reihenfolge
p00, p05, p06, p09, p10, p100 = bytes.fromhex("20 5B 33 33 24 53")
assert (a305[0] / 2, a38f[0] / 2, a38f[1]) == (23, 21.5, 1)
assert b55d3[0] == p00 == 32
assert (b55d3[5] & 0x20) and (b55dd[0] & 0x20)
assert (30 * p06, 30 * p09) == (1530, 1530)
assert round(0.4 * p10, 1) == 14.4
assert round(0.3922 * p05, 1) == 35.7
assert round(0.3922 * p100, 1) == 32.6
```

## Hinweise für vcontrold und Home Assistant

* Im Test lief vcontrold mit normalen P300-Abfragen und einem separaten Diagnoseclient über dieselbe vcontrold-Instanz. Beide nutzten dieselbe Sperre. So ließ sich vermeiden, dass der reguläre Abruf und die Diagnose gleichzeitig auf die Schnittstelle zugreifen. Ein weiterer direkter Zugriff auf den seriellen Adapter war nicht nötig.
* Für die langsamere GFA-Abfrage hat sich hier ein eigenes Intervall von fünf Minuten bewährt. Kurze Startphasen können zwischen zwei solchen Messungen liegen. Die normalen Werte der Regelung wurden häufiger gelesen. Den Zeitstempel jeder Diagnose mit übertragen, damit ein alter Wert erkennbar bleibt.
* Bei einer fehlgeschlagenen Messung den Wert als fehlend behandeln. Null ist bei Drehzahl, PWM und Leistung ein regulärer Messwert. In Home Assistant für A305 und A38F eine Nachkommastelle behalten. Wenn bereits bei der Übergabe auf 22 % gerundet wurde, kann eine geänderte Anzeigepräzision die 21,5 % nicht wiederherstellen.
* Auch die Zuordnung der Temperaturfühler prüfen. In einer Konfiguration zeigten `getTempRL17A` und `getTempAbgas` beide auf `0x0808`. Damit hat man keine unabhängige Rücklaufmessung. Das Profil führt die [gefilterte Abgastemperatur](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml#L456-L468) bei `0x0816` mit zwei Bytes und dem Teiler 10.
* Für eine Vergleichsmessung bei normaler Wärmeabnahme auf stabile Flammensignale, unveränderten Brennerstartzähler und den Status der Speicherladepumpe achten. Die hier beschriebenen Messungen erforderten keine Änderung der Heizkurve oder der Verbrennungseinstellungen.

### Vorlage für einen Vergleich in der [Diskussion](https://github.com/openv/openv/discussions/725#discussioncomment-20399097)

```text
Modell und Nennleistung, Regelungskennung, Profil
Steckerkennung (7656), Sachnummer (1010, erste 7 ASCII-Zeichen)
P80 / P81 / P82, P100 und P106 jeweils als Hex-Rohbyte
Betriebsart, Dauer der stabilen Phase, Abstand der Abfragen
P84 als Rohcode, P00 in %, P06 und P09 in U/min, P10 in %, Flammenbit
55D3 Byte 0, A305 und A38F jeweils mit Rohbytes und Anzeige
Optional GWG91 bis GWG9A, ohne weiteren Anlagenexport
```

## Quellen und Vergleich

* [Messbericht und Rückmeldung aus OpenV](https://github.com/openv/openv/discussions/725)
* [Dokumentation zum Aufbau der Vitosoft-XML](https://github.com/sarnau/InsideViessmannVitosoft/blob/main/VitosoftXML.md) und [öffentliches Geräteprofil](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml)
* Vitosoft 300 SID1 8.0.6.4, Datenstand 0.0.26.4683, Profil 306, Gruppe 18630. Alle 59 zugeordneten CES-Felder sind als Lesezugriffe ausgewiesen.

Für einen Vergleich mit einer weiteren FS2B-19 mit `235F:0201` sind der Steckerstand, P80–82, P100, P106, P00, P06, P09, A305 und A38F im stabilen Heizbetrieb hilfreich. Bitte keine Seriennummern oder vollständigen Anlagenexporte veröffentlichen.