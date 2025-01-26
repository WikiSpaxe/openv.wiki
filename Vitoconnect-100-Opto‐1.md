# Vitoconnect 100 
"Das WLAN-Modul Vitoconnect 100 ist die Schnittstelle zwischen Heizkessel und App zum Bedienen der Heizungsanlage sowie zur Fernwartung über Vitoguide. Es wird direkt über ein Kabel an die Vitotronic Regelung angeschlossen."<ref>[Viessman Vitoconnect Webseite](http://www.viessmann.de/de/viessmann-apps/vicare-app/vitoconnect.html)</ref>
## Aufbau 
![Vitoconnect 100 top layer (OPTO1 und OT1 Bestückungsvarianten übereinandergelegt). Bildzitate aus den genannten FCC Dokumenten. Anmerkungen gemäß Bestückungsaufdruck (soweit erkennbar).](files/Viessmann_Vitoconnect_100_PCB_merged_annot.png)
* FCC ID: [2AIZ9-VC0616](https://apps.fcc.gov/oetcf/eas/reports/ViewExhibitReport.cfm)
* Basiert auf dem [Q-Loud Gateway](https://q-loud.de/wp-content/uploads/2014/08/Hardwarekatalog08_16.pdf#page=3&zoom=auto)
* FCC-Fotos zeigen [AR9311](http://web.archive.org/web/20161114104536/https://www.openhacks.com/uploadsproductos/ar9331_datasheet.pdf) MIPS SOC mit 400MHz CPU, 64MByte RAM [W9751G6KB](https://www.winbond.com/resource-files/da00-w9751g6kbg1.pdf), Winbond W25Q64FV (8 MB) SPI-FlashROM, [TI CC110L](http://www.ti.com/product/CC110L) RF Transceiver (868MHz), ein USB 2.0 Port
* USB-Hub IC [FE1.1](http://web.archive.org/web/20161114104601/http://elinux.org/images/e/ee/FE11-datasheet.pdf) verbaut, vermutlich als [Workaround](https://forum.openwrt.org/viewtopic.php)
* Stromversorgung über Mini-USB Buchse (keine USB-Funktionalität)
* USB-Optolink Kabel beliegend (seriell-USB-Konverter *CP210x*) bei Typ OPTO1
* OPTO1 (Anbindung per Optolink) und OT1 (Anbindung per ? Bus an dafür vorgesehene Steuerungen) sind unterschiedliche Bestückungsvarianten der gleichen Platine
* [teilw. Open Source](http://web.archive.org/web/20161114105854/http://www.viessmann.de/content/dam/vi-brands/DE/Apps/Vicare/Open-Source-Lizenzen_Vitoconnect_100_OPTO1.pdf/_jcr_content/renditions/original.media_file.download_attachment.file/Open-Source-Lizenzen_Vitoconnect_100_OPTO1.pdf) (z.B. Linux Kernel, U-Boot, busybox)

## Downloads 
(sh. [Vitoconnect Produktwebseite Viessmann](http://www.viessmann.de/de/viessmann-apps/vicare-app/vitoconnect.html))
* [oss_vc100_v1.2.2.zip](http://www.viessmann.de/content/dam/vi-brands/DE/Apps/Vitoconnect/oss_vc100_v1.2.2.zip/_jcr_content/renditions/original.media_file.download_attachment.file/oss_vc100_v1.2.2.zip)
> Die zur Verfügung gestellten Sourcen sind zum jetzigen Zeitpunkt (2016-12-14) leider nichtmal ansatzweise komplett und weisen Ungereimtheiten auf (z.B. Produkt mit Linux Kernel 3.18.29, aber Linux Kernel 3.14.49 (Vanilla) im ZIP-Archiv).
> Es fehlen ganze Softwares (z.B. *U-Boot*) und vor allem auch die Änderungen/Patches und ggf. Toolchains, um die mit dem Produkt verbreiteten Binaries nachvollziehen zu können.Hier muss Viessmann noch nachbessern (angefragt bei Viessmann per E-Mail 2016-12-14), um den Lizenzbestimmungen der eingesetzten Softwares zu entsprechen!
* [Source Code der Open Source Lizenzen Vitoconnect Version 1.3.1 (ZIP, 202 MB)](https://www.viessmann.de/content/dam/vi-brands/DE/Apps/Vitoconnect/opensource_vitoconnect_v1.3.1.tar/_jcr_content/renditions/original.media_file.download_attachment.file/opensource_vitoconnect_v1.3.1.tar)

## API

Die Kommunikation zwischen VitoConnect und dem Viessmann-Server ist noch nicht bekannt.

Über die Schnittstelle zwischen Apps (Vicare und Vitotrol) und Viessmann-Server gibt es ein paar Erkenntnisse.<br />
Es handelt sich hierbei um eine SOAP bzw. REST Schnittstelle, für die es in https://github.com/thetrueavatar/Viessmann-Api/ eine PHP-Implementierung zur Abfrage von Werten gibt.<br />
Details sind in einem Forumbeitrag [Script pour Gestion Chaudière Viessmann connecté](https://www.jeedom.com/forum/viewtopic.php?f=31&t=31567) zu finden.

## Beurteilung 
  * Bekenntnis zur Tauglichkeit der Optolink-Schnittstelle als Schnittstelle zu Endandwender-Geräten
  * out-of-the-box funktionierendes und für "normale" Endanwender einrichtbares und bedienbares System
  * nachvollziehbarer, wenn auch nicht günstiger Preis
  * anwendungsgerechte, geprüfte Hardware
  * sauber erscheinende, ballastarme Firmware
  * Garantieverlängerung auf 5 Jahre bei dauerhafter Verwendung (siehe Viessmann Webseite: [5 Jahre Garantie bei Aufschaltung über ViCare App](http://www.viessmann.de/de/services/5-jahre-garantie-vicare-app.html))
- Funktion nur mit fremder Cloud-Anbindung gegeben
- keine offenen, dokumentierten Schnittstellen
- keine Integrationsmöglichkeit in bestehende Heimautomatisierung
- kaum Erweiterungsmöglichkeit aufgrund schwachbrüstiger Hardware

Für Bastelwillige erscheint das System wenig attraktiv: die Cloud-Anbindung ist eine Blackbox, die Hardware zu beschränkt und neue Erkenntnisse z.B. hinsichtlich Protokollen oder Adressen können dem Produkt auch nicht entnommen werden.
Die freien Lösungen à la *vcontrold* und Co. müssen also keine Konkurrenz fürchten; einziger Wehmutstropfen ist dann die Garantieverlängerung auf 5 Jahre, die nur durch eine dauerhaft angeschlossene und verbundene Vitoconnect in Anspruch genommen werden kann.

Weitere Details zum Innenleben mit Fotos bei den FCC Unterlagen https://fccid.io/2AIZ9-VC0616
