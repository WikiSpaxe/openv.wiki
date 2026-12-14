# Vitodens 222-F FS2B-19 · Gebläsedrehzahl und Brennerwerte

Für die Vitodens 222-F, Typ FS2B mit 19 kW, lassen sich über Optolink **die vom Gasfeuerungsautomaten vorgegebene Drehzahl, die gemeldete Ist-Drehzahl und die PWM-Vorgabe getrennt lesen**. Dieser Eintrag ergänzt die [Adressentabelle für 20CB](https://github.com/openv/openv/wiki/Adressen) um die am Gerät geprüften GFA-Werte.

Getestet mit Gerätekennung `20CB`, Erweiterung `012B`, Profil `VScotHO1_40`, Codierstecker `235F:0101` und GFA P80/P81/P82 = `23 05 33` hex. P80 = `23` hex kennzeichnet hier den CES-Zweig in Vitosoft. Die Belegung ist chipabhängig. Insbesondere kann P09 bei anderen Geräten eine andere Einheit haben.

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

## Quellen und Vergleich

* [Messbericht und Rückmeldung aus OpenV](https://github.com/openv/openv/discussions/725)
* [Dokumentation zum Aufbau der Vitosoft-XML](https://github.com/sarnau/InsideViessmannVitosoft/blob/main/VitosoftXML.md) und [öffentliches Geräteprofil](https://github.com/SoulSolistice/esphome_vitohome/blob/770a2315ea8873f430ffde20c93ef45e48870c93/example/catalogs/de/vscotho1_40.yaml)
* Vitosoft 300 SID1 8.0.6.4, Datenstand 0.0.26.4683, Profil 306, Gruppe 18630. Alle 59 zugeordneten CES-Felder sind als Lesezugriffe ausgewiesen.

Für einen Vergleich mit einer weiteren FS2B-19 mit `235F:0201` sind der Steckerstand, P80–82, P100, P106, P00, P06, P09, A305 und A38F im stabilen Heizbetrieb hilfreich. Bitte keine Seriennummern oder vollständigen Anlagenexporte veröffentlichen.