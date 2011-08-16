**Adressen um Werte abzufragen oder zu setzen**
|   |   |   ||||| V333MW1 |   ||||| V100GC1 |   ||||| VDensHO1 |   ||||| V200GW1 |   ||||| V200KW2 |   ||||| VPlusH01 |   ||||| Vitocal 300A |   ||||| Vitocal 300G |   |
|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|----|
|   |   |   | Addr | Values
Factor | Bytes |   | Addr | Values
Factor | Bytes |   | Addr | Values
Factor | Bytes |   | Addr | Values
Factor | Bytes |   | Addr | Values
Factor | Bytes |   | Addr | Value Factor | Bytes |   | Addr | Value
Factor | Bytes |   | Addr | Value Factor | Bytes |   |
| Gerätekennung |   |   | 0x00F8 | 20B8 | 2 |   | 0x00F8 | 20A0 | 2 |   | 0x00F8 | 20C2 | 2 |   | 0x00F8 | 20A4 | 2 |   | 0x00F8 | 2098 | 2 |   | 0x00F8 | 20C8 | 2 |   | 0x00F8 | 2047 | 2 |   | 0x00F8 | 2046 | 2 |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Temperaturen (Ist-Werte)** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Aussentemperatur (Sensor 1) | ATS |   | 0x0800 | / 10 | 2 |   |   |   |   |   |   |   |   |   | 0x0800 | / 10 | 2 |   | 0x0800 | / 10 | 2 |   |   |   |   |   | 0x0101 | / 10 | 2 |   | 0x0101 | /10 | 2 |   |
| Kesseltemperatur (Sensor 3) | KTS |   | 0x0802 | / 10 | 2 |   | 0x0802 | / 10 | 2 |   |   |   |   |   | 0x0802 | / 10 | 2 |   | 0x0802 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Speichertemperatur (Sensor 5) | STS1 |   | 0x0804 | / 10 | 2 |   | 0x0804 | / 10 | 2 |   |   |   |   |   | 0x0804 | / 10 | 2 |   | 0x0804 | / 10 | 2 |   |   |   |   |   | 0x010b | / 10 | 2 |   | 0x010B | /10 | 2 |   |
| Speichertemperatur 2 (Sensor 5B) | STS2 |   | 0x0806 | / 10 | 2 |   | 0x0806 | / 10 | 2 |   |   |   |   |   | 0x0806 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| WW Oben ( Brauchwasser) |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x010d | /10 | 2 |   | 0x010D | /10 | 2 |   |
| WW Unten (Brauchwasser) |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x010E | /10 | 2 |   |
| Abgastemperatur (Sensor 15) | AGTS |   |   |   |   |   | 0x0808 | / 10 | 2 |   |   |   |   |   | 0x0808 | / 10 | 2 |   | 0x0808 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Rücklauftemperatur (17A) | RLTS |   | 0x080A | / 10 | 2 |   | 0x080A | / 10 | 2 |   | 0x0808 | / 10 | 2 |   | 0x080A | / 10 | 2 |   | 0x080A | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlauftemperatur (17B) | VLTS |   | 0x080C | / 10 | 2 |   | 0x080C | / 10 | 2 |   |   |   |   |   | 0x080C | / 10 | 2 |   | 0x080C | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlauftemperatur Anlage |   |   | 0x0950 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x010A | / 10 | 2 |   | 0x010A | /10 | 2 |   |
| Aussentemperatur Tiefpass |   |   | 0x5525 | / 10 | 2 |   |   |   |   |   | 0x5525 | / 10 | 2 |   | 0x5525 | / 10 | 2 |   | 0x5525 | / 10 | 2 |   | 0x5525 | /10 | 2 |   |   |   |   |   |   |   |   |   |
| Aussentemperatur gedämpft |   |   | 0x5527 | / 10 | 2 |   |   |   |   |   | 0x5527 | / 10 | 2 |   | 0x5527 | / 10 | 2 |   | 0x5527 | / 10 | 2 |   | 0x5527 | /10 | 2 |   |   |   |   |   |   |   |   |   |
| Kesseltemperatur Kessel1 |   |   | 0xA202 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesseltemperatur Kessel2 |   |   | 0xA242 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesseltemperatur Kessel3 |   |   | 0xA282 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesseltemperatur Kessel4 |   |   | 0xA2C2 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlauftemperatur A1M1 |   |   | 0x2900 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlauftemperatur M2 |   |   | 0x3900 | / 10 | 2 |   |   |   |   |   | 0x3900 | / 10 | 2 |   |   |   |   |   | 0x3900 | / 10 | 2 |   | 0x3900 | /10 | 2 |   | 0x0116 | / 10 | 2 |   | 0x0114 | /10 | 2 |   |
| Vorlauftemperatur M3 |   |   | 0x4900 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0115 | /10 | 2 |   |
| Rücklauftemperatur M2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x3902 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesseltemperatur |   |   |   |   |   |   | 0xA309 | / 100 | 2 |   | 0xA393 | / 100 | 2 |   | 0xA309 | / 100 | 2 |   | 0xA309 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesseltemperatur Tiefpass |   |   | 0x0810 | / 10 | 2 |   | 0x0810 | / 10 | 2 |   | 0x0810 | / 10 | 2 |   | 0x0810 | / 10 | 2 |   | 0x0810 | / 10 | 2 |   | 0x0810 | / 10 | 2 |   |   |   |   |   |   |   |   |   |
| Speichertemperatur Tiefpass | STS1 |   | 0x0812 | / 10 | 2 |   | 0x0812 | / 10 | 2 |   | 0x0812 | / 10 | 2 |   | 0x0812 | / 10 | 2 |   | 0x0812 | / 10 | 2 |   | 0x0812 | /10 | 2 |   |   |   |   |   |   |   |   |   |
| Speichertemperatur 2 Tiefpass | STS2 |   | 0x0814 | / 10 | 2 |   | 0x0814 | / 10 | 2 |   | 0x0814 | / 10 | 2 |   | 0x0814 | / 10 | 2 |   | 0x0814 | / 10 | 2 |   | 0x0814 | /10 | 2 |   |   |   |   |   |   |   |   |   |
| Abgastemperatur Tiefpass | AGTS |   |   |   |   |   | 0x0816 | / 10 | 2 |   |   |   |   |   | 0x0816 | / 10 | 2 |   | 0x0816 | / 10 | 2 |   | 0x0816 | /10 | 2 |   |   |   |   |   |   |   |   |   |
| Rücklauftemperatur (17A) Tiefpass |   |   | 0x0818 | / 10 | 2 |   | 0x0818 | / 10 | 2 |   |   |   |   |   | 0x0818 | / 10 | 2 |   | 0x0818 | / 10 | 2 |   | 0x0818 | /10 | 2 |   |   |   |   |   |   |   |   |   |
| Rück/Vorlauftemperatur (17B) Tiefpass |   |   | 0x081A | / 10 | 2 |   | 0x081A | / 10 | 2 |   |   |   |   |   | 0x081A | / 10 | 2 |   | 0x081A | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Raumtemperatur A1M1 Tiefpass | RTS |   | 0x0896 | / 10 | 2 |   |   |   |   |   |   |   |   |   | 0x0896 | / 10 | 2 |   | 0x0896 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Raumtemperatur M2 Tiefpass |   |   | 0x0898 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Raumtemperatur M3 Tiefpass |   |   | 0x089A | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Maximal erreichte Abgastemperatur |   |   |   |   |   |   | 0x089F | / 10 | 2 |   |   |   |   |   | 0x089F | / 10 | 2 |   | 0x089F | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Temperaturen (aktuelle Soll-Werte)** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlaufsolltemperatur Anlage |   |   | 0x5600 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlaufsolltemperatur A1M1 |   |   | 0x2544 | / 10 | 2 |   | 0x2544 | / 10 | 2 |   | 0x2544 | / 10 | 2 |   | 0x2544 | / 10 | 2 |   | 0x2544 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlaufsolltemperatur M2 |   |   | 0x3544 | / 10 | 2 |   |   |   |   |   | 0x3544 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Vorlaufsolltemperatur M3 |   |   | 0x4544 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x1004 | /10 | 2 |   |
| Rücklaufsolltemperatur Anlage |   |   | 0x56A0 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesselsolltemperatur |   |   |   |   |   |   | 0x555A | / 10 | 2 |   | 0x555A | / 10 | 2 |   | 0x555A | / 10 | 2 |   | 0x555A | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesselsolltemperatur Kessel1 |   |   | 0xA226 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesselsolltemperatur Kessel2 |   |   | 0xA266 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesselsolltemperatur Kessel3 |   |   | 0xA2A6 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesselsolltemperatur Kessel4 |   |   | 0xA2E6 | / 100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Brenner** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| aktuelle Stufe (Brennerstatus) |   |   |   |   |   |   | 0x551E | 0..2 | 1 |   |   |   |   |   | 0x551E | 0..2 | 1 |   | 0x551E | 0..2 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| aktuelle Leistung (0..100%) |   |   |   |   |   |   | 0x55E3 | / 2 | 1 |   |   |   |   |   | 0x55E3 | / 2 | 1 |   | 0x55E3 | / 2 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Brennerstörung |   |   |   |   |   |   | 0x0883 | 0..1 | 1 |   |   |   |   |   | 0x0883 | 0..1 | 1 |   | 0x0883 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Zustand 1. Stufe |   |   |   |   |   |   | 0x0842 | 0..1 | 1 |   |   |   |   |   | 0x0842 | 0..1 | 1 |   | 0x0842 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Zustand 2. Stufe |   |   |   |   |   |   | 0x0849 | 0..1 | 1 |   |   |   |   |   | 0x0849 | 0..1 | 1 |   | 0x0849 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Oelverbrauch |   |   |   |   |   |   | 0x7574 | / 1000 | 4 |   |   |   |   |   | 0x7574 | / 1000 | 4 |   | 0x7574 | / 1000 | 4 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Brennerstarts |   |   |   |   |   |   | 0x088A |   | 4 |   | 0x088A |   | 4 |   | 0x088A |   | 4 |   | 0x088A |   | 4 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Betriebsstunden Stufe 1 |   |   |   |   |   |   | 0x0886 | Sek | 4 |   | 0x0886 | Sek | 4 |   | 0x0886 | Sek | 4 |   | 0x08A7 | Sek | 4 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Betriebsstunden Stufe 2 |   |   |   |   |   |   | 0x08A3 | Sek | 4 |   |   |   |   |   | 0x08A3 | Sek | 4 |   | 0x08AB | Sek | 4 |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Solar** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kollektortemperatur |   |   |   |   |   |   |   |   |   |   | 0x6564 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0111 | /10 | 2 |   |
| Betriebsstunden |   |   |   |   |   |   |   |   |   |   | 0x6568 |   | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Nachladeunterdrückung |   |   |   |   |   |   |   |   |   |   | 0x6551 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Solarpumpe |   |   |   |   |   |   |   |   |   |   | 0x6552 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Speichertemperatur |   |   |   |   |   |   |   |   |   |   | 0x6566 | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0113 | /10 | 2 |   |
| Wärmemenge |   |   |   |   |   |   |   |   |   |   | 0x6560 | kWh | 4 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Zustände Pumpen, Mischer, etc.** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Speicherladepumpe |   |   | 0x0845 | 0..1 | 1 |   |   |   |   |   | 0x6513 | 0..1 | 1 |   | 0x0845 | 0..1 | 1 |   | 0x0845 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Zirkulationspumpe |   |   | 0x0846 | 0..1 | 1 |   |   |   |   |   | 0x6515 | 0..1 | 1 |   | 0x0846 | 0..1 | 1 |   | 0x0846 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Mischerposition M1 (0..100%) |   |   | 0x254C | / 2 | 1 |   |   |   |   |   |   |   |   |   | 0x254C | / 2 | 1 |   | 0x254C | / 2 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Mischerposition M2 (0..100%) |   |   | 0x354C | / 2 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Mischerposition M4 (0..100%) |   |   | 0x454C | / 2 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Heizkreispumpe A1M1 |   |   | 0x2906 | 0..1 | 1 |   |   |   |   |   | 0x7663 | 0..1
0..100 | 2 |   | 0x2906 | 0..1 | 1 |   | 0x2906 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Heizkreispumpe M2 |   |   | 0x3906 | 0..1 | 1 |   |   |   |   |   | 0x7665 | 0..1
0..100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Heizkreispumpe M3 |   |   | 0x4906 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Drosselklappenposition (0..100%) |   |   |   |   |   |   | 0x5555 | / 2 | 1 |   |   |   |   |   | 0x5555 | / 2 | 1 |   | 0x5555 | / 2 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Interne Pumpe |   |   |   |   |   |   |   |   |   |   | 0x7660 | 0..1
0..100 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Umschaltventil |   |   |   |   |   |   |   |   |   |   | 0x0A10 | 0..3 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Betriebszustände (read only)** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Sammelstörung |   |   | 0x0847 | 0..1 | 1 |   | 0x0847 | 0..1 | 1 |   | 0x0A82 | 0..1 | 1 |   | 0x0847 | 0..1 | 1 |   | 0x0847 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| aktuelle Betriebsart A1M1 |   |   | 0x2500 |   | 22 |   | 0x2500 |   | 22 |   | 0x2500 |   | 22 |   | 0x2500 |   | 22 |   | 0x2500 |   | 22 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| aktuelle Betriebsart M2 |   |   | 0x3500 |   | 22 |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x3500 |   | 22 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| aktuelle Betriebsart M3 |   |   | 0x4500 |   | 22 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Anlagen Ist-Leistung |   |   | 0xA38F | 0..200
0..1 | 2 |   | 0xA38F | 0..200
0..1 | 2 |   | 0xA38F | 0..200
0..1 | 2 |   | 0xA38F | 0..200
0..1 | 2 |   | 0xA38F | 0..200
0..1 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Kesselleistung |   |   |   |   |   |   | 0xA305 | 0..200
0..1 | 2 |   |   |   |   |   | 0xA305 | 0..200
0..1 | 2 |   | 0xA305 | 0..200
0..1 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Funktionen** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| maximal erreichte Abgastemp. zurücksetzen |   |   |   |   |   |   | 0x08A1 | 0 | 2 |   |   |   |   |   | 0x08A1 | 0 | 2 |   | 0x08A1 | 0 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Bedienung (read write)** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Betriebsart A1M1 |   |   | 0x2301 |   | 1 |   |   |   |   |   | 0x2323 |   | 1 |   | 0x2301 |   | 1 |   | 0x2301 |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Betriebsart M2 |   |   | 0x3301 |   | 1 |   |   |   |   |   | 0x3323 |   | 1 |   |   |   |   |   | 0x3301 |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Betriebsart M3 |   |   | 0x4301 |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Sparbetrieb A1M1 |   |   | 0x2302 | 0..1 | 1 |   |   |   |   |   | 0x2302 | 0..1 | 1 |   | 0x2302 | 0..1 | 1 |   | 0x2302 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Sparbetrieb M2 |   |   | 0x3302 | 0..1 | 1 |   |   |   |   |   | 0x3302 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Sparbetrieb M3 |   |   | 0x4302 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Partybetrieb A1M1 |   |   | 0x2303 | 0..1 | 1 |   |   |   |   |   | 0x2303 | 0..1 | 1 |   | 0x2303 | 0..1 | 1 |   | 0x2303 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Partybetrieb M2 |   |   | 0x3303 | 0..1 | 1 |   |   |   |   |   | 0x3303 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Partybetrieb M3 |   |   | 0x4303 | 0..1 | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
||||||||||| **Betriebszustand detailliert (read only)**
**(M2: 0x35.., M3: 0x45.., wo vorhanden)** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Betriebsart |   |   | 0x2501 |   | 1 |   | 0x2501 |   | 1 |   | 0x2501 |   | 1 |   | 0x2501 |   | 1 |   | 0x2501 |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Timer Aufheizphase |   |   | 0x2502 | / 10 | 4 |   |   |   |   |   |   |   |   |   | 0x2502 | / 10 | 4 |   | 0x2502 | / 10 | 4 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Warmwasser Freigabe |   |   | 0x2508 |   | 1 |   | 0x2508 |   | 1 |   |   |   |   |   | 0x2508 |   | 1 |   | 0x2508 |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Heizkreispumpe |   |   | 0x250A |   | 1 |   |   |   |   |   |   |   |   |   | 0x250A |   | 1 |   | 0x250A |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Raumaufschaltung |   |   | 0x250B |   | 1 |   |   |   |   |   |   |   |   |   | 0x250B |   | 1 |   | 0x250B |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Raum Solltemperatur |   |   | 0x250C | / 10 | 2 |   |   |   |   |   | 0x250C | / 10 | 2 |   | 0x250C | / 10 | 2 |   | 0x250C | / 10 | 2 |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Frostgefahr |   |   | 0x2510 |   | 1 |   |   |   |   |   | 0x2510 |   | 1 |   | 0x2510 |   | 1 |   | 0x2510 |   | 1 |   |   |   |   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| **Wärmepumpe** |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |
| Primärkreis Vorlauftemperatur (Luft) [°C] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0103 | /10 | 2 |   | 0x0103 | /10 | 2 |   |
| Primärkreis Rücklauftemperatur (Luft) [°C] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0104 | /10 | 2 |   | 0x0104 | /10 | 2 |   |
| Sekundärkreis Vorlauftemperatur (Wasser) [°C] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0105 | /10 | 2 |   | 0x0105 | /10 | 2 |   |
| Sekundärkreis Rücklauftemperatur (Wasser) [°C] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0106 | /10 | 2 |   | 0x0106 | /10 | 2 |   |
| Druck im Verdampfer [bar] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0680 | /10 | 2 |   |   |   |   |   |
| Druck im Kondensator [bar] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0682 | /10 | 2 |   |   |   |   |   |
| Temperatur im Verdampfer [°C] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0102 | /10 | 2 |   |   |   |   |   |
| Betriebsstunden Verdichter [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0580
0x05A2 | /3600 | 4 |   | 0x0580 | /3600 | 4 |   |
| Betriebsstunden Primärquelle [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0582 | /3600 | 4 |   |
| Betriebsstunden Sekundärquelle [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0584 | /3600 | 4 |   |
| Betriebsstunden Durchlauferh. Stufe1 [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0588 | /3600 | 4 |   |
| Betriebsstunden Durchlauferh. Stufe2 [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0589 | /3600 | 4 |   |
| Betriebsstunden Heizkreis A1 [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x058D | /3600 | 4 |   |
| Betriebsstunden Heizkreis M2 [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x058E | /3600 | 4 |   |
| Betriebsstunden Heizkreis M3 [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x058F | /3600 | 4 |   |
| Betriebsstunden Zusatzausgang (Z-Pumpe) [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0590 | /3600 | 4 |   |
| Betriebsstunden Sammelmeldung [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0591 | /3600 | 4 |   |
| Betriebsstunden Umschaltventil Heizen/Warmw. [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0594 | /3600 | 4 |   |
| Betriebsstunden Speicherladepumpe [h] |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0596 | /3600 | 4 |   |
| Anzahl Einschaltungen Verdichter |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0500 |   | 4 |   |
| Anzahl Einschaltungen Primärquelle |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0502 |   | 4 |   |
| Anzahl Einschaltungen Sekundärquelle |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0504 |   | 4 |   |
| Anzahl Einschaltungen Durchlauferh. Stufe1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0508 |   | 4 |   |
| Anzahl Einschaltungen Druchlauferh. Stufe2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0509 |   | 4 |   |
| Anzahl Einschaltungen Heizkreis A1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x050D |   | 4 |   |
| Anzahl Einschaltungen Heizkreis M2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x050E |   | 4 |   |
| Anzahl Einschaltungen Heizkreis M3 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x050F |   | 4 |   |
| Anzahl Einschaltungen
Zusatzausgang (Z-Pumpe) |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0510 |   | 4 |   |
| Anzahl Einschaltungen Sammelmeldung |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0511 |   | 4 |   |
| Anzahl Einschaltungen Umschaltventil Heizen/Warmwasser |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0514 |   | 4 |   | 0x0514 |   | 4 |   |
| Anzahl Einschaltungen Speicherladepumpe |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0516 |   | 4 |   |
| Status Ein/Aus (läuft)
Verdichter |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0400 | 0..1 | 1 |   | 0x0400 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Primärquelle |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0402 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Sekundärquelle |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0404 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Durchlauferh. Stufe1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0408 | 0..1 | 1 |   | 0x0408 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Durchlauferh. Stufe2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0409 | 0..1 | 1 |   | 0x0409 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Pumpe Heizkreis A1 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x040D | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Pumpe Heizkreis M2 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x040E | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Pumpe Heizkreis M3 |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x040F | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Zusatzausgang (Z-Pumpe) |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0410 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Sammelmeldung |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0411 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Umschaltventil Heizen/Warmwasser |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0414 | 0..1 | 1 |   |
| Status Ein/Aus (läuft)
Speicherladepumpe |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   |   | 0x0416 | 0..1 | 1 |   | 0x0416 | 0..1 | 1 |   |

