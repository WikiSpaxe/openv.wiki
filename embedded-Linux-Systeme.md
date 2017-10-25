Dieser Bereich soll Anleitungen für embedded Linux Systeme (auch Plug Computer) sammeln bzw. fertige Installation Packages für diverse Linux Distributionen verlinken.

Mögliche Hardware Plattformen könnten (nicht abschließend) folgende sein:
| **Gerät** | **OS** | **SoC** | **Architecture** | **CPU** | **Packages** | **CPU (MHz)** | **Flash**
**(MB)** | **RAM (MB)** | **USB** | **other** | **eth** | **wlan** | **Status** | **Preis**
(ca.) | **Links** |
|----|----|----|:----:|----|----|----:|----:|----:|:----:|:----:|----|:----:|:----:|----|----|
| [ALIX Boards](http://www.alix-board.de/produkte/alix3d2.html) | Debian | AMD Geode | x86 |   |   | 433-500 | - | 128/256 | 2x2.0 | 1x CF/IDE
MiniPci
Serial
(LPT) | (1-3)x 100 | - | working | 100€ | [Bucht](http://shop.ebay.de/) |
| [Bifferboard](http://bifferos.co.uk/) | OpenWrt |   | <span style="font-family: arial,sans-serif; font-size: 13px;">486SX</span> | <span style="font-family: arial,sans-serif; font-size: 13px;">S3282</span> |   | 150 | 8 | 32 | 1x2.0 | Serial
6x Gpio | 1x 100 | - |   | 40€ | [Bucht](http://shop.ebay.de/) [Infos](http://www.mikrocontroller.net/articles/Bifferboard) |
| [D-Link DIR 505](http://wiki.openwrt.org/toh/d-link/dir-505) | [OpenWrt 14.07 Barrier Breaker](http://wiki.openwrt.org/doc/barrier.breaker) | Atheros AR9331 | <span style="display: block; text-align: center;">ar71xx</span> | AR1311-AL1A | [ar71xx](https://github.com/probonopd/vcontrold-for-openwrt/releases) |   | <span style="display: block; text-align: right;">8</span> | <span style="display: block; text-align: right;">64</span> | <span style="display: block; text-align: center;">1x2.0</span> | <span style="display: block; text-align: center;">WLAN</span> | 1x 100 | b/g/n | [working](https://github.com/probonopd/vcontrold-for-openwrt) | 22€ | [HeisePreis](http://www.heise.de/preisvergleich/d-link-dir-505-a796785.html) |
| [EFIKA MX Smarttop](http://www.genesi-usa.com/products/efika) | Ubuntu 10.10 | Freescale | ARM | i.MX515 |   | 800 | 8GB SSD | 512 | 2x2.0 | HDMI, SDHC, Audio, internal Speaker | 1x100 | b/g/n |   | 129€ |   |
| Linksys NSLU2 | [unslung](http://www.nslu2-linux.org/) | Intel XScale | armeb | IXP420 | nslu2 | 266 | 8 | 32 | 2x2.0 | serial (intern) | 1x 100 | - | working |   | [Bucht](http://shop.ebay.de/) |
| [Motorola VIP1710](http://www.mikrocontroller.net/articles/MOTOROLA_VIP1710) |   | ATI Xilleon 210 | MIPS |   |   | 300? | 32 | 128 | 1x2.0 | serial (intern) | 1x 100 |   |   | [1] | [Bucht](http://shop.ebay.de/) |
| [Raspberry Pi](http://www.raspberrypi.org/) Model A | Debian/Fedora | Broadcom | ARM11 | BCM2835 |   | 700 | - | 256 | 1x2.0 | 1xSD/SDHC
HDMI, GPIO | - | - | ??? | 25$ | [Pixels](https://www.google.com/search) [Web](https://www.google.com/search) |
| [Raspberry Pi](http://www.raspberrypi.org/) Model B | Debian/Fedora | Broadcom | ARM11 | BCM2835 |   | 700 | - | 256
ab 10.12 512 | 2x2.0 | 1xSD/SDHC
HDMI, GPIO | 1x 100 | - | working | 35$ | [Pixels](https://www.google.com/search) [Web](https://www.google.com/search) |
| [Seagate Dockstar](http://www.mikrocontroller.net/articles/Dockstar) | Debian/ OpenWRT | Marvell Kirkwood | ARMv5te | 88F6281 | cs08q1armel | 1200 | 256/512 | 128 | 3x2.0
1x2.0 mini | (1xSD mit Löten) | 1x 1000 | - | ?? | 60€ | [Bucht](http://www.ebay.de/sch/i.html) |
| [Sheevaplug](https://www.globalscaletechnologies.com/t-sheevaplugdetails.aspx) | Ubuntu 9.04 | Marvell Kirkwood | ARM9E | 88F6281 | cs08q1armel | 1200 | 512 | 512 | 1x2.0 | 1xSD |   |   |   |   | [Bucht](http://shop.ebay.de/) |
| [Guruplug](https://www.globalscaletechnolog/) | Debian | Marvell Kirkwood | ARM9E | 88F6281 | cs08q1armel | 1200 | 512 | 512 | 1x2.0 | Bluetooth 2.1 | 1x 1000 | b/g |   |   | [Bucht](http://shop.ebay.de/) |
| [Synology USB Station 2](http://www.synology.com/products/product.php) | Busybox 1.16.1
Synology DSM 3.2-1944 | Marvell Kirkwood | ARMv5te | 88F6180 | [cs08q1armel](http://ipkg.nslu2-linux.org/feeds/optware/cs08q1armel/cross/stable/syno-mvkw-bootstrap_1.2-7_arm.xsh) | 800 |   | 128 | 2x2.0 | - | 1x 1000 | - | [working](openv_vcontrold-mit-Synology-USB-Station-2) | €80 | [Bucht](http://www.ebay.de/sch/i.html)
[ämson](http://www.amazon.de/Synology-USB-Station-Geh%C3%A4use-NAS-Server/dp/B00466VR4C)
[alternate_FW](http://synology.itolosa.com/) |
| TP-Link [TL-MR3020](http://wiki.openwrt.org/toh/tp-link/tl-mr3020) | [OpenWRT (trunk)](http://wiki.openwrt.org/toh/tp-link/tl-mr3020) | Atheros AR7240 | <span style="display: block; text-align: center;">ar71xx</span> |   | [ar71xx](https://github.com/probonopd/vcontrold-for-openwrt/releases) | 400 | 4
(too litle?) | 32 | <span class="notrans">1x2.0</span> | - | <span class="notrans">1x 100</span> | b/g/n | ??? | €35 | [Bucht](http://www.ebay.de/sch/i.html) [Zone](http://www.amazon.de/s/ref=nb_sb_noss)
[Shop](http://www.google.de/search) [Pixels](http://www.google.de/search) [Web](http://www.google.de/search) |
| TP-Link [TL-WR710N](http://wiki.openwrt.org/toh/tp-link/tl-wr710n) | [OpenWrt 14.07 Barrier Breaker](http://wiki.openwrt.org/doc/barrier.breaker) | Atheros AR9331 | <span style="display: block; text-align: center;">ar71xx</span> | AR9331 | [ar71xx](https://github.com/probonopd/vcontrold-for-openwrt/releases) | <span style="display: block; text-align: right;">400</span> | <span style="display: block; text-align: right;">8</span> | <span style="display: block; text-align: right;">32</span> | <span style="display: block; text-align: center;">1x2.0</span> | <span style="display: block; text-align: center;">WLAN, Ethernet</span> | 2x 100 | <span style="display: block; text-align: center;">b/g/n</span> | [working](https://github.com/probonopd/vcontrold-for-openwrt) | €23 | [HeisePreis](http://www.heise.de/preisvergleich/tp-link-tl-wr710n-a944471.html) |
| [OpenWRT kompatible Geräte](http://wiki.openwrt.org/toh/start) | [OpenWrt 14.07 Barrier Breaker](http://wiki.openwrt.org/doc/barrier.breaker) |   |   |   | [ar71xx, kirkwood, lantiq, ramips_24kec](https://github.com/probonopd/vcontrold-for-openwrt/releases) |   | 8 |   |   |   |   |   |   |   | [HeisePreis](http://www.heise.de/preisvergleich/) |

[1]: Ehemals 5€ bei Pollin. Inzwischen Ausverkauft.
