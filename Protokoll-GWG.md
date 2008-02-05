Das älteste bekannte Protokoll ist für die Geräte vom Typ "GasWandGeräte" und wird z.B: von Steuerungen in älteren Vitodens Geräten der Serien 100 und 200 verwendet.

**Serielle Schnittstelle (Optolink):**

* 4800 8 E 2, ohne Handshake Protokoll 

**Kommunikation (alle Werte in Hex)**

* Vitotronic sendet periodisch 0x05 
* Sofort nach dem Empfang von 0x05 kann ein Telegramm gesendet werden und wird sofort beantwortet. 
* Ehe ein weiteres Telegramm gesendet werden kann, muss auf erst das nächste 0x5 gewartet werden. 

**Telegrammdetails:**
