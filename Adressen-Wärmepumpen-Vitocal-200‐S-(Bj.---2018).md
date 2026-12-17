Datenpunkte für eine Viessmann Vitocal 200-S. Laut `0x00F8` (Anlagentyp) Register `204d` (`CU401B_S`), da aber die bestehende `DP_Liste` für meine Vitocal Baujahr 2018 nicht gepasst hat (Beispiel Außentemperatur auf Adresse `0x0101` statt `0x01C1`) habe ich folgende Liste aus verschiedenen Quellen zusammengetragen und verifiziert:

## [Optolink-Splitter](https://github.com/philippoo66/optolink-splitter) READ Format:

```
read;0x00F8;2;'raw';False -> devType (Information - Allgemein: Anlagentyp (204D))
read;0x0074;16;'raw' -> name
read;0x0078;3;'raw' -> ibnDate
read;0x0080;1;'raw' -> sysStatus
read;0x7700;1;1;True -> vitoAnlagenschema (Anlagenschema)
read;0x06EE;2;'raw' -> kaeltekreisID (Bestimmt einen speziellen Sub-Typ des Kaeltekreises)
read;0x08E0;8;'raw' -> dateTime (BCD YY YY MM DD WD HH mm ss, WD = Wochentag, 00 = Montag)
read;0x08E0;8;'raw';True -> dateTimeBCD (BCD YY YY MM DD WD HH mm ss, WD = Wochentag, 00 = Montag)
read;0x08E1;4;'raw';False -> dateTimeUTC (Unix Timestamp localtime)
read;0x08E8;4;'raw';False -> dateTimeLastSet (Zuletzt von Hand eingestellte Zeit)
read;0x011E;2;0.1;True -> tempSauggas (Temperatur Sauggas in Grad C)
read;0x013B;2;0.1;True -> tempFluessiggas (Temperatur Fluessiggas in Grad C)
read;0x013C;2;0.1;True -> tempSauggasRev (Temperatur Reversibles Sauggas in Grad C)
read;0x013D;2;0.1;True -> tempVLWT (Temperatur Sekundär Vorlauf an Wärmetauscher in Grad C)
read;0x0E03;3;0.1;True -> tempSauggas2 (Compressor suction gas temperature - Gleich wie getTempSauggas)
read;0x0E04;3;0.1;True -> tempSauggas3 (Suction gas temperature)
read;0x0E07;3;0.1;True -> tempSubCool (Subcooling Temp PHX)
read;0x0E10;3;0.1;True -> tempEvap (Evaporating temperature (Saturated temperature of suction pressure))
read;0x0E12;3;0.1;True -> tempCondensing (Condensing temperature)
read;0x0E1B;3;0.1;True -> tempDischarge (Discharge gas temperature)
read;0x0E1E;3;0.1;True -> tempV1 (Motor stator temperature)
read;0x0E50;3;0.1;True -> tempPWT (Water temperature - Gleich wie getTempVLWT)
read;0x0E51;3;0.1;True -> tempIndoorEvap (IndorEvapTemp)
read;0x0E52;3;0.1;True -> tempIndoorEvapSuct (IndorEvapSuctTemp - Gleich wie getTempSauggasRev)
read;0x0E69;3;0.1;True -> tempEvapWater (Evaporator Water Temp)
read;0x0E6A;3;0.1;True -> tempEvap2 (Evaporator Temperatur - Gleich wie getTempFluessiggas)
read;0x0E6B;3;0.1;True -> tempEvapSuct (Evaporator Suction Temperatur - Gleich wie getTempSauggasRev)
read;0x0E73;3;0.1;True -> tempOutdoorUnitPFC (Vss PFC temp)
read;0x0E74;3;0.1;True -> tempOutdoorUnitIPM (Vss IPM temp)
read;0x0101;2;0.1;True -> tempA (Information - Allgemein: Aussentemperatur (-40..70))
read;0x0105;2;0.1;True -> tempSekHK1VL (Information - Heizkreis HK1: Vorlauftemperatur Sekundaer bzw. WW-Kreis (0..95))
read;0x0114;2;0.1;True -> tempSekHK2VL (Information - Heizkreis HK2: Vorlauftemperatur Sekundaer (0..95))
read;0x0106;2;0.1;True -> tempSekRL (Information - Anlagenuebersicht: Ruecklauftemperatur Sekundaer (0..95))
read;0x010C;2;0.1;True -> tempExtWE (Information - Temperatur externer Wärmeerzeuger (0..95))
read;0x010D;2;0.1;True -> tempWWIstOben (Information - Warmwasser: Warmwassertemperatur oben (0..95))
read;0x010E;2;0.1;True -> tempWWIstUnten (---Information - Warmwasser: Warmwassertemperatur unten (0..95))
read;0x0103;2;0.1;True -> tempPriVL (Diagnose - Anlagenuebersicht: Vorlauftemperatur Primaerquelle (-20..95))
read;0x0E10;3;0.1;True -> tempPriRL (Diagnose - Anlagenuebersicht: Ruecklauftemperatur Primaerquelle (-20..95))
read;0x010B;2;0.1;True -> tempPufferIst (Information - Allgemein: Pufferspeichertemperatur (0..95))
read;0x0116;2;0.1;True -> tempRaumIst (Information - Heizkreis HK1: Raumtemperatur HK1 (0..40))
read;0x0117;2;0.1;True -> tempRaumIst2 (Information - Heizkreis HK2: Raumtemperatur HK2 (0..40))
read;0x0119;2;0.1;True -> tempKuehlVL (Information - Kuehlkreis: Vorlauftemperatur Kuehlkreis (0..95))
read;0x011A;2;0.1;True -> tempRaumKuehl (Information - Kuehlkreis: Raumtemperatur Kuehlkreis (0..95))
read;0x011B;2;0.1;True -> tempRaumSoll (Information - Heizkreis HK1: Raumsolltemperatur HK1 von FB (10..30))
read;0x011C;2;0.1;True -> tempRaumSoll2 (Information - Heizkreis HK2: Raumsolltemperatur HK2 von FB (10..30))
read;0x16B2;2;0.1;True -> tempSekVLMittel (Statistik - Energiebilanz: mittlere sek. Vorlauftemperatur (0..95))
read;0x16B3;2;0.1;True -> tempSekRLMittel (Statistik - Energiebilanz: mittlere sek.Temperatur RL1 (0..95))
read;0x1800;2;0.1;True -> tempVLSoll (Diagnose - Heizkreis HK1: Vorlaufsolltemperatur HK1 (0..95))
read;0x1801;2;0.1;True -> tempVLSoll2 (Diagnose - Heizkreis HK2: Vorlaufsolltemperatur HK2 (0..95))
read;0x2000;2;0.1;True -> tempRaumSollNormal (Bedienung HK1 - Heizkreis 1: Raumsolltemperatur normal (10..30))
read;0x2001;2;0.1;True -> tempRaumSollRed (Bedienung HK1 - Heizkreis 1: Raumsolltemperatur reduzierter Betrieb (10..30))
read;0x2006;2;0.1;True -> HKLNiveau (Bedienung HK1 - Heizkreis 1: Niveau der Heizkennlinie (-15..40))
read;0x2007;2;0.1;True -> HKLNeigung (Bedienung HK1 - Heizkreis 1: Neigung der Heizkennlinie (0..35))
read;0x2022;2;0.1;True -> tempRaumSollParty (Bedienung HK1 - Heizkreis 1: Party Solltemperatur (10..30))
read;0x3000;2;0.1;True -> tempRaumSollNormal2 (Bedienung HK2 - Heizkreis 2: Raumsolltemperatur normal (10..30))
read;0x3001;2;0.1;True -> tempRaumSollRed2 (Bedienung HK2 - Heizkreis 2: Raumsolltemperatur reduzierter Betrieb (10..30))
read;0x3006;2;0.1;True -> HKLNiveau2 (Bedienung HK2 - Heizkreis 2: Niveau der Heizkennlinie (-15..40))
read;0x3007;2;0.1;True -> HKLNeigung2 (Bedienung HK2 - Heizkreis 2: Neigung der Heizkennlinie (0..35))
read;0x3022;2;0.1;True -> tempRaumSollParty2 (Bedienung HK2 - Heizkreis 2: Party Solltemperatur (10..30))
read;0x6000;2;0.1;True -> tempWWSoll (Bedienung WW - Betriebsdaten WW: Warmwassersolltemperatur (10..60 (95)))
read;0x600C;2;0.1;True -> tempWWSoll2 (Bedienung WW - Betriebsdaten WW: Zweiter Sollwert (10..60 (95)))
read;0x0E11;3;0.1;True -> deltaSuperheatComp (Delta Compressor superheat)
read;0x0E08;3;0.1;True -> deltaSuperheatEvap (Evaporator superheat)
read;0x0E09;3;0.1;True -> deltaSuperheatEvapSetpoint (Evaporator superheat setpoint)
read;0x0E55;3;0.1;True -> deltaTempDefrost (Defrost delta)
read;0xB000;1;'raw';False -> betriebsart (---Bedienung HK1 - Heizkreis 1: Betriebsart (0..4))
read;0xB001;1;'raw';False -> betriebsart2 (Bedienung HK2 - Heizkreis 2: Betriebsart (0..4))
read;0xB020;1;'raw';False -> 1xWW (1 malige Warmwasserbereitung aktiv?)
read;0x71FE;1;1;True -> freigabeAC2 (Freigabe active cooling (0=AUS, 1=EIN))
read;0x7100;1;1;True -> freigabeAC (Freigabe active cooling (0=AUS, 1=EIN))
read;0x0480;1;1;True -> statusV1 (---Diagnose - Anlagenuebersicht: Verdichter 1 (Schuetz) (0..1))
read;0x0481;1;1;True -> statusV2 (Diagnose - Anlagenuebersicht: Verdichter 2 (Schuetz) (0..1))
read;0x0482;1;1;True -> statusQuellePri1 (Diagnose - Anlagenuebersicht: Primaerquelle 1 (Vent. oder Primaerpumpe (0..1))
read;0x0483;1;1;True -> statusQuellePri2 (Diagnose - Anlagenuebersicht: Primaerquelle 2 (Primaerpumpe) (0..1))
read;0x0484;1;1;True -> statusSekPumpe (Diagnose - Anlagenuebersicht: Sekundaerpumpe 1 (0..1))
read;0x048B;1;1;True -> statusExtW (Diagnose - Allgemein: Relais Ansteuerung ext. Waermeerzeuge (0..1))
read;0x048C;1;1;True -> statusAC (Diagnose - Allgemein: Relais Ansteuerung Active Cooling (0..1))
read;0x048D;1;1;True -> statusPumpeHK1 (---Information - Heizkreis HK1: Heizkreispumpe (0..1))
read;0x048E;1;1;True -> statusPumpeHK2 (Information - Heizkreis HK2: Heizkreispumpe (0..1))
read;0x0490;1;1;True -> statusPumpeZirk (Information - Warmwasser: Zirkulationspumpe (0..1))
read;0x0494;1;1;True -> statusVentilWW (Diagnose - Waermepumpe: 3-W-Ventil Heizen WW1 (0 (Heizen)..1 (WW)))
read;0x0495;1;1;True -> statusVentilWW2 (Diagnose - Waermepumpe: 3-W-Ventil Heizen WW2 (0 (Heizen)..1 (WW)))
read;0x0496;1;1;True -> statusSpeicherPumpe (Information - Warmwasser: Speicherladepumpe (0..1))
read;0x04B3;1;1;True -> statusPufferBrueckKuehl (Information - Puffer-Überbrückung bei Kühlbetrieb (0..1))
read;0x04C1;1;1;True -> statusBegleitheiz (Information - Abtauband (elektr. Begleitheizung) (0..1))
read;0x04C6;1;1;True -> statusAbtaupuffer (Information - Abtaupuffer (0..1))
read;0x096C;1;1;True -> freigabeACHK1 (Information - Heizkreis HK1: Kuehlung fuer HK1 freigegeben (0..1))
read;0x096D;1;1;True -> freigabeACHK2 (Information - Heizkreis HK2: Kuehlung fuer HK2 freigegeben (0..1))
read;0x0E1A;3;'raw';False -> V1AppState (Information - Verdichter: Application state)
read;0x0E2E;3;'raw';False -> V1OpMode (Information - Verdichter: Operating mode)
read;0x3005;1;1;True -> raumtempRegelungsart (Raumtemperaturregelung (0..2))
read;0x300B;1;1;True -> raumtempAufschaltung (Raumtemperaturaufschaltung (0..3))
read;0x7110;2;0.1;True -> KKLNiveau (Bedienung Kuehlkreis: Niveau Kuehlkennlinie (-15..40))
read;0x7111;2;0.1;True -> KKLNeigung (Bedienung Kuehlkreis: Neigung Kuehlkennlinie (0..35))
read;0x5005;2;1;True -> minLaufzeit (Mindestlaufzeit der Wärmepumpe in [s]. Vor Ablauf dieser Zeitspanne schaltet die Wärmepumpe nicht ab)
read;0x7203;2;0.1;True -> hysterese (Hysterese bei Pufferbetrieb in Kelvin)
read;0x0500;4;1;True -> anzV1 (Statistik - Schaltzyklen: Verdichter 1)
read;0x0504;4;1;True -> anzSekPumpe (Statistik - Schaltzyklen: Sekundaerpumpe)
read;0x0508;4;1;True -> anzHeizstabSt1 (Statistik - Schaltzyklen: Heizstab Stufe 1)
read;0x0509;4;1;True -> anzHeizstabSt2 (Statistik - Schaltzyklen: Heizstab Stufe 2)
read;0x050C;4;1;True -> anzKuehl (Statistik - Schaltzyklen: Kuehlkreis)
read;0x050D;4;1;True -> anzHK1 (---Statistik - Schaltzyklen: Heizkreis)
read;0x050E;4;1;True -> anzHK2 (Statistik - Schaltzyklen: Heizkreis 2)
read;0x0514;4;1;True -> anzVentilWW (Statistik - Schaltzyklen: Warmwasserventil)
read;0x051D;4;1;True -> anzStoerLedFB1 (---Statistik - Schaltzyklen: Stoerungs-LED Fernbedienung 1)
read;0x051C;4;1;True -> anzBetrUmkehr (Statistik - Schaltzyklen: Verdichter Kreislaufumkehrungen)
read;0x051E;4;1;True -> anzStoerLedFB2 (Statistik - Schaltzyklen: Stoerungs-LED Fernbedienung 2)
read;0x0533;4;1;True -> anzPufferBrueckKuehl (Statistik - Schaltzyklen: Puffer-Überbrückung bei Kühlbetrieb)
read;0x0541;4;1;True -> anzBegleitheiz (Statistik - Schaltzyklen: Abtauband (elektr. Begleitheizung) Kältekreis 1)
read;0x0546;4;1;True -> anzAbtaupuffer (Statistik - Schaltzyklen: Abtaupuffer)
read;0x0580;4;0.0002777777777777778;False -> lzV1 (Statistik - Betriebsstunden: Verdichter 1)
read;0x0584;4;0.0002777777777777778;False -> lzSekPumpe (Statistik - Betriebsstunden: Sekundaerpumpe)
read;0x0588;4;0.0002777777777777778;False -> lzHeizstabSt1 (Statistik - Betriebsstunden: Heizstab Stufe 1)
read;0x0589;4;0.0002777777777777778;False -> lzHeizstabSt2 (Statistik - Betriebsstunden: Heizstab Stufe 2)
read;0x058C;4;0.0002777777777777778;False -> lzAC (Statistik - Betriebsstunden: Active Cooling)
read;0x058D;4;0.0002777777777777778;False -> lzPumpeHK1 (---Statistik - Betriebsstunden: Pumpe HK1)
read;0x058E;4;0.0002777777777777778;False -> lzPumpeHK2 (Statistik - Betriebsstunden: Pumpe HK2)
read;0x0594;4;0.0002777777777777778;False -> lzVentilWW (Statistik - Betriebsstunden: Warmwasserventil)
read;0x059C;4;0.0002777777777777778;False -> lzBetrUmkehr (Statistik - Betriebsstunden: Verdichter Kreislaufumkehrungen)
read;0x059D;4;0.0002777777777777778;False -> lzStoerLedFB1 (---Statistik - Betriebsstunden: Stoerungs-LED Fernbedienung 1)
read;0x059E;4;0.0002777777777777778;False -> lzStoerLedFB2 (Statistik - Betriebsstunden: Stoerungs-LED Fernbedienung 2)
read;0x05B3;4;0.0002777777777777778;False -> lzPufferBrueckKuehl (Statistik - Betriebsstunden: Puffer-Überbrückung bei Kühlbetrieb)
read;0x05C1;4;0.0002777777777777778;False -> lzBegleitheiz (Statistik - Betriebsstunden: Abtauband (elektr. Begleitheizung) Kältekreis 1)
read;0x05C6;4;0.0002777777777777778;False -> lzAbtaupuffer (Statistik - Betriebsstunden: Abtaupuffer)
read;0x163F;1;1;True -> energieFaktor (Statistik - Energiebilanz: Faktor Energiebilanz (1 = 0.1 kWh, 10 = 1 kWh, 100 = 10 kWh))
read;0x1640;4;1;False -> energieHeizwaerme (Statistik - Energiebilanz: Heizwärme "Heizbetrieb", Verdichter 1)
read;0x1650;4;1;False -> energieHeizwaermeWW (Statistik - Energiebilanz: Heizwärme "WW-Betrieb", Verdichter 1)
read;0x1660;4;1;False -> energieHeizelektro (Statistik - Energiebilanz: Elektroenergie "Heizbetrieb", Verdichter 1)
read;0x1670;4;1;False -> energieWWelektro (Statistik - Energiebilanz: Elektroenergie "WW-Betrieb", Verdichter 1)
read;0x5030;1;1;True -> pwrSollVerdichter (Diagnose - Anlagenuebersicht: Soll-Leistung Verdichter 1 (0..100))
read;0x1680;1;0.1;True -> JAZ (Statistik - Energiebilanz: Jahresarbeitszahl (0..10))
read;0x1681;1;0.1;True -> JAZHeiz (Statistik - Energiebilanz: Jahresarbeitszahl Heizen (0..10))
read;0x1682;1;0.1;True -> JAZWW (Statistik - Energiebilanz: Jahresarbeitszahl WW (0..10))
read;0x1690;2;0.1;True -> COPHeiz (Statistik - Energiebilanz: COP Heizbetrieb (0..10))
read;0xB420;2;1;False -> speedFanV1 (Drehzahl Lüfter Verdichter)
read;0xB421;2;1;False -> speedSekPumpe (Drehzahl Sekundaerpumpe)
read;0xB423;2;1;False -> leistungV1 (Leistung Verdichter)
read;0xB424;2;1;False -> expansionsventil (Stellung Expansionsventil)
read;0x0700;32;'raw' -> meldungsBitfeld (Bitfeld anstehender Meldungen Wärmepumpenregelung, Belegung gem. Meldungscode)
read;0x0704;32;'raw' -> meldungsBitfeldV1 (Bitfeld der anstehenden Meldungen Verdichter 1)
read;0x0708;32;'raw' -> meldungsBitfeldVerd (Bitfeld der anstehenden Meldungen Verdichter)
read;0x0710;9;'raw';False -> meldungspuffer (Letzte gemeldete Meldung, (Puffer der 6 Eintraege???))
read;0x0740;3;'raw' -> ai1
```

## [Optolink-Splitter](https://github.com/philippoo66/optolink-splitter) `settings_ini.py` Format:

```
    ("devType", 0x00F8, 2, "raw", False),
    ("name", 0x0074, 16),
    ("ibnDate", 0x0078, 3),
    ("sysStatus", 0x0080, 1),
    ("vitoAnlagenschema", 0x7700, 1, 1, True),
    ("kaeltekreisID", 0x06EE, 2),
    ("dateTime", 0x08E0, 8),
    ("dateTimeBCD", 0x08E0, 8, "raw", True),
    ("dateTimeUTC", 0x08E1, 4, "raw", False),
    ("dateTimeLastSet", 0x08E8, 4, "raw", False),
    ("tempSauggas", 0x011E, 2, 0.1, True),
    ("tempFluessiggas", 0x013B, 2, 0.1, True),
    ("tempSauggasRev", 0x013C, 2, 0.1, True),
    ("tempVLWT", 0x013D, 2, 0.1, True),
    ("tempSauggas2", 0x0E03, 3, 0.1, True),
    ("tempSauggas3", 0x0E04, 3, 0.1, True),
    ("tempSubCool", 0x0E07, 3, 0.1, True),
    ("tempEvap", 0x0E10, 3, 0.1, True),
    ("tempCondensing", 0x0E12, 3, 0.1, True),
    ("tempDischarge", 0x0E1B, 3, 0.1, True),
    ("tempV1", 0x0E1E, 3, 0.1, True),
    ("tempPWT", 0x0E50, 3, 0.1, True),
    ("tempIndoorEvap", 0x0E51, 3, 0.1, True),
    ("tempIndoorEvapSuct", 0x0E52, 3, 0.1, True),
    ("tempEvapWater", 0x0E69, 3, 0.1, True),
    ("tempEvap2", 0x0E6A, 3, 0.1, True),
    ("tempEvapSuct", 0x0E6B, 3, 0.1, True),
    ("tempOutdoorUnitPFC", 0x0E73, 3, 0.1, True),
    ("tempOutdoorUnitIPM", 0x0E74, 3, 0.1, True),
    ("tempA", 0x0101, 2, 0.1, True),
    ("tempSekHK1VL", 0x0105, 2, 0.1, True),
    ("tempSekHK2VL", 0x0114, 2, 0.1, True),
    ("tempSekRL", 0x0106, 2, 0.1, True),
    ("tempExtWE", 0x010C, 2, 0.1, True),
    ("tempWWIstOben", 0x010D, 2, 0.1, True),
    ("tempWWIstUnten", 0x010E, 2, 0.1, True),
    ("tempPriVL", 0x0103, 2, 0.1, True),
    ("tempPriRL", 0x0E10, 3, 0.1, True),
    ("tempPufferIst", 0x010B, 2, 0.1, True),
    ("tempRaumIst", 0x0116, 2, 0.1, True),
    ("tempRaumIst2", 0x0117, 2, 0.1, True),
    ("tempKuehlVL", 0x0119, 2, 0.1, True),
    ("tempRaumKuehl", 0x011A, 2, 0.1, True),
    ("tempRaumSoll", 0x011B, 2, 0.1, True),
    ("tempRaumSoll2", 0x011C, 2, 0.1, True),
    ("tempSekVLMittel", 0x16B2, 2, 0.1, True),
    ("tempSekRLMittel", 0x16B3, 2, 0.1, True),
    ("tempVLSoll", 0x1800, 2, 0.1, True),
    ("tempVLSoll2", 0x1801, 2, 0.1, True),
    ("tempRaumSollNormal", 0x2000, 2, 0.1, True),
    ("tempRaumSollRed", 0x2001, 2, 0.1, True),
    ("HKLNiveau", 0x2006, 2, 0.1, True),
    ("HKLNeigung", 0x2007, 2, 0.1, True),
    ("tempRaumSollParty", 0x2022, 2, 0.1, True),
    ("tempRaumSollNormal2", 0x3000, 2, 0.1, True),
    ("tempRaumSollRed2", 0x3001, 2, 0.1, True),
    ("HKLNiveau2", 0x3006, 2, 0.1, True),
    ("HKLNeigung2", 0x3007, 2, 0.1, True),
    ("tempRaumSollParty2", 0x3022, 2, 0.1, True),
    ("tempWWSoll", 0x6000, 2, 0.1, True),
    ("tempWWSoll2", 0x600C, 2, 0.1, True),
    ("deltaSuperheatComp", 0x0E11, 3, 0.1, True),
    ("deltaSuperheatEvap", 0x0E08, 3, 0.1, True),
    ("deltaSuperheatEvapSetpoint", 0x0E09, 3, 0.1, True),
    ("deltaTempDefrost", 0x0E55, 3, 0.1, True),
    ("betriebsart", 0xB000, 1, "raw", False),
    ("betriebsart2", 0xB001, 1, "raw", False),
    ("1xWW", 0xB020, 1, "raw", False),
    ("freigabeAC2", 0x71FE, 1, 1, True),
    ("freigabeAC", 0x7100, 1, 1, True),
    ("statusV1", 0x0480, 1, 1, True),
    ("statusV2", 0x0481, 1, 1, True),
    ("statusQuellePri1", 0x0482, 1, 1, True),
    ("statusQuellePri2", 0x0483, 1, 1, True),
    ("statusSekPumpe", 0x0484, 1, 1, True),
    ("statusExtW", 0x048B, 1, 1, True),
    ("statusAC", 0x048C, 1, 1, True),
    ("statusPumpeHK1", 0x048D, 1, 1, True),
    ("statusPumpeHK2", 0x048E, 1, 1, True),
    ("statusPumpeZirk", 0x0490, 1, 1, True),
    ("statusVentilWW", 0x0494, 1, 1, True),
    ("statusVentilWW2", 0x0495, 1, 1, True),
    ("statusSpeicherPumpe", 0x0496, 1, 1, True),
    ("statusPufferBrueckKuehl", 0x04B3, 1, 1, True),
    ("statusBegleitheiz", 0x04C1, 1, 1, True),
    ("statusAbtaupuffer", 0x04C6, 1, 1, True),
    ("freigabeACHK1", 0x096C, 1, 1, True),
    ("freigabeACHK2", 0x096D, 1, 1, True),
    ("V1AppState", 0x0E1A, 3, "raw", False),
    ("V1OpMode", 0x0E2E, 3, "raw", False),
    ("raumtempRegelungsart", 0x3005, 1, 1, True),
    ("raumtempAufschaltung", 0x300B, 1, 1, True),
    ("KKLNiveau", 0x7110, 2, 0.1, True),
    ("KKLNeigung", 0x7111, 2, 0.1, True),
    ("minLaufzeit", 0x5005, 2, 1, True),
    ("hysterese", 0x7203, 2, 0.1, True),
    ("anzV1", 0x0500, 4, 1, True),
    ("anzSekPumpe", 0x0504, 4, 1, True),
    ("anzHeizstabSt1", 0x0508, 4, 1, True),
    ("anzHeizstabSt2", 0x0509, 4, 1, True),
    ("anzKuehl", 0x050C, 4, 1, True),
    ("anzHK1", 0x050D, 4, 1, True),
    ("anzHK2", 0x050E, 4, 1, True),
    ("anzVentilWW", 0x0514, 4, 1, True),
    ("anzStoerLedFB1", 0x051D, 4, 1, True),
    ("anzBetrUmkehr", 0x051C, 4, 1, True),
    ("anzStoerLedFB2", 0x051E, 4, 1, True),
    ("anzPufferBrueckKuehl", 0x0533, 4, 1, True),
    ("anzBegleitheiz", 0x0541, 4, 1, True),
    ("anzAbtaupuffer", 0x0546, 4, 1, True),
    ("lzV1", 0x0580, 4, 0.0002777777777777778, False),
    ("lzSekPumpe", 0x0584, 4, 0.0002777777777777778, False),
    ("lzHeizstabSt1", 0x0588, 4, 0.0002777777777777778, False),
    ("lzHeizstabSt2", 0x0589, 4, 0.0002777777777777778, False),
    ("lzAC", 0x058C, 4, 0.0002777777777777778, False),
    ("lzPumpeHK1", 0x058D, 4, 0.0002777777777777778, False),
    ("lzPumpeHK2", 0x058E, 4, 0.0002777777777777778, False),
    ("lzVentilWW", 0x0594, 4, 0.0002777777777777778, False),
    ("lzBetrUmkehr", 0x059C, 4, 0.0002777777777777778, False),
    ("lzStoerLedFB1", 0x059D, 4, 0.0002777777777777778, False),
    ("lzStoerLedFB2", 0x059E, 4, 0.0002777777777777778, False),
    ("lzPufferBrueckKuehl", 0x05B3, 4, 0.0002777777777777778, False),
    ("lzBegleitheiz", 0x05C1, 4, 0.0002777777777777778, False),
    ("lzAbtaupuffer", 0x05C6, 4, 0.0002777777777777778, False),
    ("energieFaktor", 0x163F, 1, 1, True),
    ("energieHeizwaerme", 0x1640, 4, 1, False),
    ("energieHeizwaermeWW", 0x1650, 4, 1, False),
    ("energieHeizelektro", 0x1660, 4, 1, False),
    ("energieWWelektro", 0x1670, 4, 1, False),
    ("pwrSollVerdichter", 0x5030, 1, 1, True),
    ("JAZ", 0x1680, 1, 0.1, True),
    ("JAZHeiz", 0x1681, 1, 0.1, True),
    ("JAZWW", 0x1682, 1, 0.1, True),
    ("COPHeiz", 0x1690, 2, 0.1, True),
    ("speedFanV1", 0xB420, 2, 1, False),
    ("speedSekPumpe", 0xB421, 2, 1, False),
    ("leistungV1", 0xB423, 2, 1, False),
    ("expansionsventil", 0xB424, 2, 1, False),
    ("meldungsBitfeld", 0x0700, 32),
    ("meldungsBitfeldV1", 0x0704, 32),
    ("meldungsBitfeldVerd", 0x0708, 32),
    ("meldungspuffer", 0x0710, 9, "raw", False),
    ("ai1", 0x0740, 3),
```