## It will offer an overview of openv systems. 

All are invited to enter here!
Because unfortunately not sort the tables here, I would suggest the sort vorzuehmen based on the zip code.

| **User** | **Location** | **Heating system / controls** | **Interface** | **Software** | **Computer Hardware** | **Evaluation page** | **Another link** |
|----|----|----|----|----|----|----|----|
|----| Austria |----|----|----|----|----|----|
| whwh | A-2522 | Vitodens300 with Vitotronic 200 (HO1), ZE-ID: CB, Protokoll 300 | Forum USB Optolink | [Vies-sion ](Vies-sion)Eigenbau auf Windows 8.1 | Dell Venue 7 Tablet | local network |   |   |   |
| andyyyy1 | A-8322 | Vitocal 222-G | Forum USB Optolink | PHP application from mimax on a Win-based Apache with MySQL DB | Homeserver Win7 |   |   |
|----| France |----|----|----|----|----|----|
| mqu31 | FR-31270 | Vitodens 222-W, Vitotronic 200H01B,
<span style="background-color: #ffffff;">VScotHO1, 20CB</span> | self-made Optolink + TTL-USB stick | - rvitalk, a ruby implementation for P300 protocol
- an MQTT gateway with optolink, based on vitalk
- dashboard frontends (Cayenne and Android). | - bananaPI
- raspberry PI,
- raspbian
- android [MQTT Dashboard](https://play.google.com/store/apps/details)
- [Cayenne](http://cayenne.mydevices.com) dashboard |   | [rvitalk](https://gist.github.com/mqu/9519e39ccc474f111ffb) (bug and
abandoned) ;
[viessmann-MQTT](https://github.com/mqu/viessmann-mqtt) gateway with dashboards |   |   |
| lanvezhon | FR-35830 | vitodens 300-w, vitronic 200-H01A id=20CB | Optolink +serial/usb | vcontrold, vclient, cron, sqlite | rasberry pi | graph private web |   |   |   |
| [smbunn](mailto:smbunn@orcon.net.nz) | FR-81170 | Vitotronic 200KW2, Vitola 200 | Forum USB Optolink | vcontrold, vclient, apache2, munin | Raspberry Pi, Rev. B | Working, vito.xml and vcontrold.xml in English [Graphs](http://smbunn.redirectme.net/munin) XML files available on GitHub | [Viessmann-Control (github)](https://github.com/smbunn/Viessmann-Control/commit/c89472a963843d2c63cef6cc00010e2a701493eb) |
Angstrom Linux | beaglebone | privat web site |   |   |   |
|----| Germany |----|----|----|----|----|----|
| heat7 | 09224 | VScotHO1, ID=20CB; Protokoll 300 | Optolink | vcontrol, vclient, rrdtool, lighttpd, php, fusioncharts, freeboard,
| OVRalf | 21218 | Vitodens200 with Vitotronic 200 (HO1), Protokoll 300 | Lan-Ethernet | IP-Symcon with adapted scripts from [Coyote](http://www.ip-symcon.de/forum/threads/8810-Abfrage-amp-Steuerung-von-Viessmann-Heizungen) | Thinkpad Z61t | only local | [Anlage](Bauanleitung-LAN-Ethernet-2#Anlage) |   |
| kunksmuhme | 21465 | Vitola 200,
Vitocell 100-H,
Vitotronic 200 (KO1B) | [Eigenbau Optolink-Adapter an GPIO-UART](Bauanleitung-RaspberryPi) | realvnc, vcontrold, vclient, rrdtool | Raspberry Pi 3 über WLAN an Fritzbox | privat | - |   |   |
| V200logger | 28844 | Vitodens 200 | Forum Raspberry Pi | vcontrold/vclient on Raspbian generate *.png files that show up on a website. | Raspberry Pi 2 | [Vitodens 200 aus Baujahr 2000](Vitodens-200-aus-Baujahr-2000-auslesen) |   |
| warmup | 35519 | Vitocal 300 A / Vitotronic 200 (W01B) | Forum USB Optolink | (1) [vcontrold-lite](openv_vcontrold-lite) under Win XP
(2) vcontrold in log und RRDB Linux | Test / EWT: XP in a VirtualBox (Host Mac OS X)
Permant reading: Raspberry PI Rev. B | Page with evaluations and my experiences to Vitocal 300 -
Final Landing: [warmup.mypump.de](http://warmup.mypump.de/) |   |
| M-S-R | 35683 | Vitodens 333-F (B3TA) / VScotHO1 | Forum USB Optolink | vcontrold + vclient, rrdtool, lighttpd webserver, php,
Debian Linux | Raspberry Pi, Rev. B | Website only in home network with active, dayly, weekly and mothly charts and average values |   |
| Klaus R. | 45966 | Vitodens 200 mit Vitotronic 200 (HO1)
devType 20C2 =
VDensHO1 | Forum USB Optolink | vcontrold/vclient on Raspbian | Raspberry Pi 3 | work in progress |   |
| lnx686 | 47800 | Vitogas 100 / Vitotronic 200KW1 | USB optical link adapter from the forum | vcontrold
measurement values ​​are written to MySQL DB and output from rrdtool as a graphic | Linksys NSLU2 (for vcontrold / USB Optolink)
Ubuntu PC for database / analysis | only in home network |   |
| deathrattle | 52152 | Vitocal 300 G / Vitotronic 200 (W01B) | Forum RS-232 Optolink | vcontrold | Raspberry Pi B | work in progress |   |   |
| Hauke | 53... Bonn | Vitovalor 300-P,
Vitotronic 200 RF (HO1E), Vitocom 300 LAN | [Eigenbau Optolink-Adapter an GPIO-UART](Bauanleitung-RaspberryPi) | vcontrold | Raspberry Pi 1 im LAN | privat |  | [Blog post](http://projects.webvoss.de/2017/11/05/interfacing-vitovalor-300-p-with-a-raspberry-pi/) |
| Morg42 | 53773 | Vitocal 200-S (AWB 201.B) | Forum USB Optolink | vcontrold/vclient per UDP an smarthome.py | Raspberry Pi 2B | not yet (private displays per rrdtool) |   |
| der_vitti | 57074 | Vitocal 200-S (AWB 201.B) | Forum USB Optolink | vcontrold, vclient, volkszaehler | Raspberry Pi, Rev. B | coming soon |   |
| fnobis | 59427 | Vitodens 200 + WB2a Vitocell 353
Vitotronic 200 HO1
Vitosolic | Viessmann Optolink USB | VConnect munin +
Linux (Ubuntu), FreeBSD,
Mac OS X | Sheevaplug
512MB DRAM | [Link](http://newgate.radio-do.de/munin/radio-do.de/newgate.radio-do.de/index.html#heizung) | user guest
pw vitoopen |
| kauer_jr | 61209 | Vitocal 200-S (AWS-AC201.B13) | Forum USB Optolink | vcontrold, vclient | Ubuntu 14.04 Server Intel Core2Duo |   |   |   |   |
| Rakon | 61250 | Vitocrossal 300 26kW mit Vitocell 360-M (VScotHO1, ID=20CB; Protokoll 300) | Forum USB Optolink | debian wheezy (raspbian) mit vcontrold, vclient, cron | Raspberry Pi, Rev. B | - |   |
| hermihome | D56294 | Vitodens 200 / VScotHO1
ID = 20CM, Protokoll 300 | Viessmann Optolink USB | Pythonscript - learning by doing -- aaaargh ;-) | Raspberry Pi, Rev.B | only local |   |
| diefenbecker | 65510 | VScotHO1, 20CB | USB optical link adapter from the forum | Debian Linux
vcontrold, RRDB, munin + PHP interface | RaspberryPI, Model B | [Link zum Blog](http://blog.bubux.de/) |   |
| mlorch | 70186 | Vitotronic 200KW4 | USB interface | Ubuntu vcontrold | Ubuntu Server auf Acer 340 | work in progress |   |
| hei-ing | 71032 | (1) Vitodens 300-W
(2) Vitosolic 200 | (1) USB Optical Link Adapter from the forum
(2) serially from Vitosolic | (1) planned VConnect
(2) Ruby visualization on LibreOffice! (Ubuntu) | Dell Inspiron 9000 with Displayitis operation via ssh | [Visualization](http://ubuntuone.com/6YX1wXkAABFjRqt1fG5J9I) |   |
| Sven_A | 71272 | Vitotronic 100 H01B (20CB) | Forum USB Optolink | vcontrold / vclient with croned perl-script uploading the data to my Homematic CCU2 | Raspberry Pi Model B | No Website |   |
| mimax | 71364 | Vitocal 222-G | DIY USB Optolink | Self-made PHP application on a Win-based Apache with MySQL DB | Currently small mini-ITX Pentium Proc. with WinXPSP3 to the 35W | protected access only from outside, Trolley graphically, also PHP |   |
| brain hunter | 73434 | Vitodens 200-W + Expansion Kit | DIY
RS232 Interface Optolink | vcontrold + cacti
Debian Linux | Alix 1.D
500 MHz AMD Geode
256 MB
approx 7W | [Link](http://brainhunter.dyndns.org/cacti/graph_view.php) | Image Link (coming yet) |
| ramack | 74321 | Vitodens 300W WB3D + ext. Adults H1 | Viessmann Optolink RS232 | vcontrold + munin (5min) + 1min dumps into a MySQL DB on Debian Linux | Ledato Nanos G20 (AT91SAM9G20, 400 MHz, 128 MB RAM, <1W) | only in home network |   |
| stevestrong | 81739 | Vitocal 300-A / Vitotronic 200 (WO1B) | Forum RS232 Optolink | Self-made js/php/cron-scripts for Apache/PHP/sqlLite running on a FB7240 | HLK-RM04 WiFi-UART module communicating with FB7240 (TCP/IP) | not public |   |   |
| solar_dens | 84036 | Vitodens 200, Vitocell 300, Solartrol, Bj. 2001 | Raspberry Optolink adapter mit dem V-Adapter von v200logger | vcontrold/vclient per Shell script logfile für FHEM. FHEM Vcontrol module unterstützt die alten GWG Steuerungen anscheinend noch nicht. | Raspberry Pi 3 | Werte werden über FHEM angezeigt. | [Solar_Dens Anlage](openv_Solar_Dens-Anlage) |   |   |
| [kehrenberger](kehrenberger) | 85551 | Vitodens300W, B3HA, 19kW, 1 Heizkreis mit WW-Bereitung, Protokoll 300 | [Forum 3.3V TTL Optolink](Bauanleitung-3.3V-TTL) | [Viessdata 2.0](Viess-Data-2.0) auf Windows Vista
Remote Desktop mit TightVNC | HP Netbook |   |   |   |
| NeillHog | 87484 | <span style="color: #333333; font-family: Verdana; font-size: 12px; vertical-align: baseline;">Vitodens 200-W (type: WB2B) / VScotHO1 (ID = 20CB, protocol = KW)</span> | Viessmann Optolink RS232 | vcontrold, VCLIENT, visualization with php and mySQL. | Zotac ZBOX nano running
Ubuntu 12.04.1 | [www.hogarth.de / heating](http://www.hogarth.de/heating/) | [Description](http://hogarth.de/heating/data.php) (English) |
| Cyber ​​andan | 90425 | Vitodens 300W WB3D | DIY with XPORT | Is probably a perl script | Still nothing | still nothing |   |
| Springdream | 90610 | Vitodend 333-F, Vitronik 200, VScotHO1 | Own Raspery Pi
Viessmann Optolink
USB remote via
Virtualhere | vcontrold/vclient transfer via Dropbox
vclient logging into files
selfmade vito.xml and vcontrol.xml | Raspberry Pi | only local |   |   |   |
| yeti5 | 91054 | Vitotronic 200 KW2 | 3.3V TTL Optolink | Self-made Arduino Code (allows SMS controlled activation/deactivation/Status report) | Arduino Uno Rev.3 + Arduino GSM Shield | - |   |
| Rainer_R | 91083 | Vitotronic 200KW2, Vitola 100 | Eigenbau TTL Optolink | VVT-Manager (HW-SW-Eigenbau) | Arduino Mega + Ethernet Shield | Alle Werte werden im Hausnetz z.V gestellt über Lan + Wlan | [VVT-Manager](http://www.rainer-rebhan.de/proj_vvt_manager.html) |   |   |
| miracoolix_VScotHO1 | 931 | Vitodens 300 (VScotHO1, ID=20CB; Protokoll 300) | Forum USB Optolink | debian wheezy (raspbian) mit vcontrold, vclient, rrdtools, cron, Shellscripts | Raspberry Pi Model B | [Beschreibung](http://energy.michaelpucher.net/cms/) | Siehe auch meine wiki Profilseite |
|----| Sweden |----|----|----|----|----|----|
| sweMon | Sweden | Vitocal 333G, (BWT 331) | Forum USB Optolink | VConnect + rrdtool | Raspberry Pi B | soon |   |

