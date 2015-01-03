<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">D-Link DIR 505 mit OpenWrt Barrier Breaker 14.07 wurde erfolgreich getestet, aber auch andere Systeme mit mindestens 8 MB Flash-ROM wie der TP-Link TL-WR710N sollten ebenfalls geeignet sein.</span></span>

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Vorkompilierte Pakete für gängige Architekturen gibt es auf <span style="color: #4183c4; text-decoration: none;">[https://github.com/probonopd/vcontrold-for-openwrt/releases](https://translate.googleusercontent.com/translate_c)</span> - diese werden per <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;">.travis.yml</span> -Datei automatisch auf <span style="color: #4183c4; text-decoration: none;">[http://travis-ci.org](https://translate.googleusercontent.com/translate_c)</span> gebaut. Bitte auf GitHub ein Ticket eröffnen, falls andere Plattformen und/oder OpenWrt-Versionen benötigt werden.</span></span>

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Die Schaltung erfolgt gemäß der Anleitung <span style="color: #4183c4; text-decoration: none;">[hier](https://translate.googleusercontent.com/translate_c)</span> mit Material für unter 10 EUR.</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x SFH487-2 Infrarot-LED</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x SFH309FA Infrarot-Phototransistor</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x 100 Ohm oder 330 Ohm (für den Betrieb an 5 V) 1/4 W-Widerstand</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">3x 10 kOhm (für den Betrieb an 3,3 V) oder 15k Ohm (für den Betrieb an 5 V) 1/4 W Widerstände</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x 2N3906 PNP-Transistor</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x BC547A NPN-Transistor</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">4x Jumper (Computer)</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x 170 tie-Punkt-Circuit-Test Steckbrett (eBay/China unter 2 EUR frei Haus)</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">1x PL2303HX USB-RS232-TTL-Umsetzer (die meisten arbeiten mit 5V, eBay/China unter 2 EUR frei Haus)</span></span>
* <span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Verbindungsdrähte</span></span>
<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span style="color: #4183c4; text-decoration: none;">![opto_usb](https://cloud.githubusercontent.com/assets/2480569/5601516/441d5e36-9304-11e4-82c3-bec1304da5fc.png)(@https://cloud.githubusercontent.com/assets/2480569/5601516/441d5e36-9304-11e4-82c3-bec1304da5fc.png)</span></span>
<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Ich habe einen 330 Ohm Widerstand statt des 100 Ohm Widerstands auf dem Bild verwendet. Falls mit 5 V statt 3,3 V gearbeitet wird (einige PL2303HX Adapter haben nur einen 5V-Pin), dann sollten drei 15k-Ohm Widerstände anstatt der drei 10k-Ohm-Widerstände auf dem Bild verwerndet werden (noch nicht verifiziert).</span></span>

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Als nächstes muss der USB-Seriell-Adapter-Treiber auf dem OpenWrt System installiert werden. Für Prolific-basierte Adapter wie dem PL2303HX geht dies mit</span></span>
```

<span style="background-color: #f7f7f7; color: #333333; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><span style="background-color: transparent; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace;">opkg update ; opkg install kmod-usb-serial-pl2303</span></span>

```

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Nun wird <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;">/etc/vcontrold/vcontrold.xml</span> bearbeitet, so dass der richtige serielle Anschluss verwendet wird. Falls nur ein USB-Seriell-Adapter am OpenWrt-System angeschlossen ist, ist dies in der Regel <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;">/dev/ttyUSB0</span>:</span></span>
```

<span style="background-color: #f7f7f7; color: #333333; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><span style="background-color: transparent; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace;"><serial>
    <tty>/dev/ttyUSB0</tty>
</serial></span></span>

```

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Als nächstes muss sichergestellt werden, dass das richtige Gerät ausgewählt ist, wie <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><device ID="2098"/></span> für eine Vitotronic 200 KW 2.</span></span>
<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">**Wichtiger Sicherheitshinweis:** Wenn die Heizungsanlage nicht aus dem gesamten LAN erreichbar sein soll, ist die Zeile entfernen <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><allow ip='192.168.1.0/24'/></span> zu entfernen.</span></span>
<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Nun <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;">/etc/init.d/vcontrold disable</span> aufrufen und das <span style="background-color: rgba(0,0,0,0.0392157); font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;">/etc/init.d/vcontrold</span> Init-Skript bearbeiten, da das mitgelieferte nicht auf OpenWrt funktioniert:</span></span>
```

<span style="background-color: #f7f7f7; color: #333333; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><span style="background-color: transparent; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace;">#!/bin/sh /etc/rc.common

START=90
DAEMON=/usr/sbin/vcontrold

start() {
        service_start $DAEMON
}

stop() {
        service_stop $DAEMON
}</span></span>

```

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Danach kann vcontrold gestartet werden:</span></span>
```

<span style="background-color: #f7f7f7; color: #333333; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><span style="background-color: transparent; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace;">/etc/init.d/vcontrold enable
/etc/init.d/vcontrold restart</span></span>

```

<span style="color: #333333; font-family: 'Helvetica Neue',Helvetica,'Segoe UI',Arial,freesans,sans-serif; font-size: 16px;"><span class="notranslate">Schließlich können Befehle an die Viessmann Heizung geschickt und Antworten empfangen werden:</span></span>
```

<span style="background-color: #f7f7f7; color: #333333; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace; font-size: 14px;"><span style="background-color: transparent; font-family: Consolas,'Liberation Mono',Menlo,Courier,monospace;">root@OpenWrt:~# vclient -h 127.0.0.1:3002 -c getTempA
getTempA:
2.600000 Grad Celsius</span> </span>

```

