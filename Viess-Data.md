# Viess-Data 
Software zur Parameteroptimierung, Überwachung, Visualisierung und Kontrolle einer Heizungsanlage (bei mir V200KW2)

Freeware: Ja
Source: Ja, C#

Installationsvoraussetzung: Win XP(32Bit) SP3 (getestet) .net-Framework 3.5
Die Programmierumgebung stellt MS zum Download kostenlos zur Verfügung: Visual Studio 2010 C#.
Programmaufruf: ..\Viess_Data\Viess_Data\bin\Debug\Viess_data.exe

Name: [Viess_Data_02.zip](files_Viess_Data_internet_02.zip)

Stand: 24.12.2011: ß1
Update1: 
Stand: 28.12.2011; Button "AllesSichern" überarbeitet, Länderspezifische Korrekturen



**Zunächst möchte ich allen danken, die hier so hervorragende Pinonierarbeit geleistet haben.** Daher will ich auch meinen Beitrag dazu leisten.

Mein erstes C# Projekt steht als ß-Release. Ich habe daran ca. 1 Jahr in meiner knappen Freizeit gearbeitet. Dazu ist noch zu bemerken,
dass ich eigentlich kein C# Programmierer bin. Also nehmt mir meine Lösungen nicht übel, weil sie vielleicht nicht "sauber" programmiert wurden.
Über konstruktive Kritik jedoch freue ich mich immer.



Ich habe bewust das Fenster auf 800x480 eingestellt, da meine Zielhardware exakt diese Bildschirmgröße hat. Hier werkelt ein Atomprozessor mit 1,6 GHz.
Die Hardware hat eine Leistungsaufnahme unter Windows von ca. 7W, was ich noch erträglich finde bei 365/24. Windows deshalb, weil ich die Harware tauschen kann, ohne die Software neu anpassen zu müssen.

Startbeschreibung: Im Tab-Control die Seite 2 "Einstellung" anwählen. Schnittstelle auswählen und oben den "Play" Button betätigen. Die Einstellung kann mit dem Button oben Links gespeichert werden.
Nun sollte sich die Software connecten und die Steuerung anzeigen. Ich habe leider nur das KW-Protokoll implementieren können, da ich das 300er nicht testen kann. Die Datenpunkte sind aus dem Wiki und aus der Bedienungsanleitung des Herstellers per Dump ermittelt ;-).

nach dem Betätigen des Startbuttons wird nun alle 20 Sekunden die Steuerung abgefragt. Pro Minute wird ein Datensatz in eine csv Datei geschrieben. Pro Woche sind es 10080 Datensätze, deren Werte auch grafisch angezeigt werden können. Wenn ihr meint dass es zu viel ist, dafür gibt es den Source Code ;-). Alle 20 Sekunden habe ich genommen, um mindestens 2 mal pro Minute die Daten zu holen. Ich habe sehr oft Datenfehler und bis die gehandelt sind sind einige Sekunden weg. Als ich die Abfrage noch jede Minute hatte, hatte ich einige Datenausfälle.

(weitere Beschreibung folgt, wenn ich mehr Zeit habe)

Frohes Fest und guten Rutsch wünscht ich allen.
