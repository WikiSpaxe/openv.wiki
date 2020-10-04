Beim sniffen der Kommunikation zum Bedienteil viel mir auf: 
WO1C Wärmepumpen unterstützen anscheinend sogenannte Function Calls, wie im Protokoll 300 beschrieben.

Die ID B800 scheint da die Energiedaten zu haben.

**ID**: B800  
**Anzahl Bytes**: 2   
**Byte 1**: 2  
**Byte 2**: Wochentag von 0-6  

liefert:  
Anzahl Bytes: 16  
**Byte 1 und 2** wie die Anfrage  
**Byte 3** Jahr?  
**Byte 4** ?  
**Byte 5+6** könnte gelieferte heizenergie sein  
**Byte 7+8** könnte dafür verbrauchte energie sein. (beide zahlen im Verhältnis geben bei mir in etwa die Heiz-COP im Bedienteil)  
**Byte 9+10** könnte gelieferte Warmwasserenergie sein  
**Byte 11+12** könnte dafür verbrauchte energie sein. (beide zahlen im Verhältnis geben bei mit in etwa die Warmwasser-COP im Bedienteil)  
die letzten 4 Byte sind bei mir 0


