## Hier soll eine Übersicht der openv Anlagen entstehen. 

Alle sind dazu eingeladen sich hier einzutragen!
Da sich die Tabellen hier leider nicht sortieren lassen, würde ich vorschlagen die Sortierung anhand der PLZ vorzuehmen.

| **Benutzer** | **Standort** | **Heizungsanlage/Steuerung** | **Interface** | **Software** | **Computer Hardware** | **Auswertungsseite** | **Weiterer Link** |
|----|----|----|----|----|----|----|----|
| warmup | 35519 | Vitocal 300 A / Vitotronic 200 (W01B) | Selbstbau
Rs232 Optolink Interface | (1) [vcontrold-lite](openv_vcontrold-lite) unter Win XP
(2) vcontrold in Log und RRDB unter Linux | Test/EWT: XP in einer VirtualBox (Host Mac OS X)
Permantes Lesen: Synology USB Station 2 | Seite mit Auswertungen und meinen Erfahrungen zur Vitocal 300 -
entgültiger Landeplatz: [warmup.mypump.de](http://warmup.mypump.de/) |   |
| lnx686 | 47800 | Vitogas 100 / Vitotronic 200KW1 | USB Optolink Adapter aus dem Forum | vcontrold
Messwerte werden in MySQL DB geschrieben und über rrdtool als Grafik ausgegeben | Linksys NSLU2 (für vcontrold / USB Optolink)
Ubuntu-PC für datenbank/Auswertung | nur im Hausnetz |   |
| fnobis | 59427 | Vitodens 200 WB2A + Vitocell 353
Vitotronic 200 HO1
Vitosolic | Viessmann Optolink USB | vconnect + munin
Linux(Ubuntu), FreeBSD
Mac OS X | Sheevaplug
512MB DRAM | [Link](http://newgate.radio-do.de/munin/radio-do.de/newgate.radio-do.de/index.html#heizung) | user guest
pw vitoopen |
| diefenbecker | 65510 | VScotHO1, 20CB | USB Optolink Adapter aus dem Forum | Debian-Linux
vcontrold, rrdb, munin + PHP-Oberfläche | RaspberryPI, Model B | [Link](http://bubux.dyndns.org/) |   |
| mlorch | 70186 | Vitotronic 200KW1 | USB Interface | Debian, vcontrold | RaspberryPI, Rev. B | in Arbeit |   |
| hei-zung | 71032 | (1) Vitodens 300-W
(2) Vitosolic 200 | (1) USB Optolink Adapter aus dem Forum
(2) seriell von Vitosolic | (1) vconnect geplant
(2) Ruby Visualisierung über LibreOffice ! (Ubuntu) | Dell Inspiron 9000 mit Displayitis Bedienung über ssh | [Visualisierung](http://ubuntuone.com/6YX1wXkAABFjRqt1fG5J9I) |   |
| mimax | 71364 | Vitocal 222-G | Selbstbau USB Optolink | Selfmade-PHP-Anwendung unter einem Win-basierten Apache mit MySQL-DB | Aktuell kleinen Mini-ITX mit Pentium-Proz. mit WinXPSP3, um die 35W | nur geschützer Zugang von außen, Ausw. grafisch,ebenfalls PHP |   |
| brainhunter | 73434 | Vitodens 200-W + Erweiterungssatz | Selbstbau
Rs232 Optolink Interface | vcontrold + cacti
Debian Linux | Alix 1.D
500 MHz AMD Geode
256 MByte
ca. 7W | [Link](http://brainhunter.dyndns.org/cacti/graph_view.php) | Bilder Link (kommt noch) |
| ramack | 74321 | Vitodens 300W WB3D + ext. Erw. H1 | Viessmann Optolink RS232 | vcontrold + munin (5min) + 1min dumps in eine Mysql DB auf Debian Linux | Ledato Nanos G20(AT91SAM9G20, 400 MHz, 128 MB RAM, < 1W) | nur im Hausnetz |   |
| Cyberandan | 90425 | Vitodens 300W WB3D | Selbstbau mit XPORT | Wird wohl ein perl script | Noch nix | noch nix |   |
| NeillHog | 87484 | <span style="color: #333333; font-family: Verdana; font-size: 12px; vertical-align: baseline;">Vitodens 200-W (Typ: WB2B) / VScotHO1 (ID=20CB, Protokoll=KW)</span> | Viessmann Optolink RS232 | vcontrold, vclient, Visualisierung mit php und mySQL. | ZOTAC ZBox nano running
Ubuntu 12.04.1 | [www.hogarth.de/heating](http://www.hogarth.de/heating/) | [Beschreibung](http://hogarth.de/heating/data.php) (Englisch) |
| sweMon | Sweden | Vitocal 333G,(BWT 331) | Forum USB Optolink | vConnect+rrdtool | Raspberry Pi B | soon |   |

