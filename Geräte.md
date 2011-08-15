Es gibt eine Vielzahl verschiedener Vitotronic Steuerungen für diverse Geräte.
Jede Steuerung hat eine eindeutige zwei Byte Lange ID. Die ID kann über die Adresse 0xF8 abgefragt werden.
Einzelne Steuerungen werden erst durch die erweiterte Kennung (1 Byte, Adresse 0xFA) eindeutig identifiziert.
Je nach Gerät unterscheiden sich die [Adressen](Adressen) und das [Protokoll](Protokolle).

| **Gerät** | **ID** | **Protokol**l | Bemerkungen |
|----|----|----|----|
| GWG_BT2 | 2054 | GWG | Gaswandgerät mit Bedienteil BT2 und Feuerungsautomat LGM29 |
| GWG_VBEM
GWG_VBES
GWG_VWMS
GWG_VBT2 | 2053 | GWG | Unterscheidung der Geräte durch die erweiterte Kennung:
00 = VBEM: Gaswandgerät mit VR20 Regelung, Bedienteil BEM und Feuerungsautomat LGM29
02 = VBES: Gaswandgerät mit VR20 Regelung, Bedienteil BES und Feuerungsautomat LGM29
08 = VWMS: Gaswandgerät mit VR20 Regelung, Bedienteil BES im Wandmontagesockel WMS und Feuerungsautomat LGM29
10 = VBT2: Gaswandgerät mit VR20 Regelung, Bedienteil BT2 und Feuerungsautomat LGM29 |
| V050HK1M | 20B4 | KW | Vitotronic 050 HK1M |
| V050HK1S | 20AC | KW | Vitotronic 050 HK1S |
| V050HK1W | 20AA | KW | Vitotronic 050 HK1W |
| V050HK3S | 20AD | KW | Vitotronic 050 HK3S |
| V050HK3W | 20AB | KW | Vitotronic 050 HK3W |
| V100GC1 | 20A0 | KW | Vitotronic 100 GC1 |
| V100KC2 | 2091 | KW | Vitotronic 100 KC2 |
| V150KB1 | 2092 | KW | Vitotronic 150 KB1 |
| V200GW1 | 20A4 | KW | Vitotronic 200 GW1 |
| V200KW1 | 2094 | KW | Vitotronic 200 KW1 |
| V200KW2 | 2098 | KW | Vitotronic 200 KW2 |
| V300GW2 | 20A5 | KW | Vitotronic 300 GW2 |
| V300KW3 | 209C | KW | Vitotronic 300 KW3 |
| V333MW1 | 20B8 | 300,KW | Vitotronic 333 MW1 |
| V333MW1S | 20B9 | 300,KW | Vitotronic 333 MW1S |
| V333MW2 | 20BA | 300,KW | Vitotronic 333 MW2 |
| VDensHC1 | 20C0 | 300,KW |   |
| VDensHC2 | 20C1 | 300,KW |   |
| VDensHO1 | 20C2 | 300,KW |   |
| VPendHC1 | 20C3 | 300,KW |   |
| VPendHC2 | 20C4 | 300,KW |   |
| VPendHO1 | 20C5 | 300,KW |   |
| VPlusHC1 | 20C6 | 300,KW |   |
| VPlusHC2 | 20C7 | 300,KW |   |
| VPlusHO1 | 20C8 | 300,KW | Vitotronic 200 KW6 |
| VScotHC1 | 20C9 | 300,KW |   |
| VScotHC2 | 20CA | 300,KW |   |
| VScotHO1 | 20CB | 300,KW |   |
| VBC700_AW | 2047 | 300,KW | Vitocal-A |
| VBC700_BW_WW | 2046 |   | Vitocal-G |
| VBC550S | 2032 |   | Vitolig Scheitholzkessel |
| VBC550P | 2033 | 300,KW | Vitolig Pelletkessel, Vitoligno 300-P |

