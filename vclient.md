# **vclient-** Client Programm zu Kommunikation mit dem [vcontrold](vcontrold). 

**Aufruf:**
vclient -h <ip:port> [-c <command1,command2,..>] [-f <commandfile>] [-s <csv-Datei>] [-t <Template-Datei>] [-v]

-h : IP:Port des vcontrold
-c: Liste von auszuführenden Kommandos, durch Komma getrennt
-f: Optional Datei mit Kommandos, pro Zeile ein Kommando
-s: Ausgabe des Ergebnisses im CSV Format zur Weiterverarbeitung
-t: Template, Variablen werden mit zurückgelieferten Werten ersetzt.
-v: Verbose Modus zum testen

## Template Modus 
Im Template Modus (-t) wird ein Template eingelesen und die dort enthaltenen Variablen ersetzt. Die Ausgabe erfolgt dann auf stdout.
Damt ist es einfach möglich, die Messwerte der Heizung auszulesen und direkt in eine Datenbank zu schreiben.

| **Variable** | **Funktion** |
|----|----|
| $1..$n | Rückgabewert gewandelt in Gleitkommazahl |
| $R1..$Rn | Rückgabewert ungewandelt (Text) |
| $C1..$Cn | aufgerufenes Kommando |
| $E1..$En | Fehlermeldung pro Kommando |


### Einfaches Beispiel: 
Datei sql.tmpl
```

cat sql.tmpl
INSERT INTO messwerte values (CURRENT_DATE,$1,$2);

```

Aufruf:
```

./vclient -h 127.0.0.1:1234 -t sql.tmpl -c gettempA,gettempWW
INSERT INTO messwerte values (CURRENT_DATE,-2.600000,54.299999);


```


Diese Werte können nun direkt über ein DB-cli in die Datenbank geschrieben werden.
Die Ausgabe von stderr sollte dafür umgeleitet werden:
```

./vclient -h 127.0.0.1:1234 -t sql.tmpl -c gettempA,gettempWW 2>/dev/null  |mysql -D vito

```

