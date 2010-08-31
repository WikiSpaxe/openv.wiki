**V-CommDLL**

**License: Freeware**
**Source: Yes**
**Download: http://www.openv.de/upload/v_comm_dll.zip**

[v_comm_dll.zip](files/v_comm_dll.zip)

V-CommDLL ist eine ActiveX DLL zur einfachen Einbindung des Optolink Protokolls in Windows Programme.

Sowohl die Klasse als auch das ActiveX Object mitsamt Beispielen stehen sowohl kompiliert (DLL) als auch als Sourcecode (unter GPL) zur Einbindung in eigene Projekte zur Verfügung.

Das AcitveX Object, kann in so ziemlich jede Windows Applikation eingebunden werden, VB, C++ etc, aber auch Excel oder Access oder in eine .asp Webseite. Beispiele für Visual Basic 6 und MS-Excel liegen bei.

Damit sollte jeder (Hobby-) Programmierer zurechtkommen, das Auslesen eines Wertes aus der Vitotronic lässt sich damit in 2 Zeilen machen:

*v_control.V_Open*
*msgbox "Warmwasser Temp.: " & Str(v_control.V_GetReading(V_Temp_WW))*

Die aktuelle Version unterstützt ausschließlich das 300 Protokoll.
