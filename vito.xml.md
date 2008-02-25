**vito.xml:** Programm-unabhängige XML Konfigurationsdatei. Aktuelle Version im [SVN](http://openv.de/svn/xml).
(Die Konfiguration für vcontrold fidet sich [hier](vcontrold.xml))

Abschnitte:
<devices>:
definiert die unterstützten Anlagentypen

<commands>
definiert die Kommandos pro Device.


**** genaueres folgt noch *

Beispiel:**
```xml

**<vito>
  <devices>
        <device ID="2098" name="V200KW2" protocol="KW2"/>
        <device ID="2053" name="GWG_VBEM" protocol="GWG"/>
        <device ID="20A4" name="V200GW1" protocol="KW2"/>
  </devices>
  <commands>
        <command name='gettempA' protocmd='getaddr'>
             <addr>0800</addr>
             <len>2</len>
             <unit>UT</unit>
             <description>Ermittle die Aussentemeratur in Grad C</description>
             <device ID="2098">
                  <addr>5525</addr>
                  <len>2</len>
                  <unit>UT</unit>
             </device>
             <device ID="2053"/>
        </command>
        <command name='gettempWW' protocmd='getaddr'>
             <addr>0804</addr>
             <len>2</len>
             <unit>UT</unit>
             <description>Ermittle die Warmwassertemepratur in Grad C</description>
             <device ID="2053">
                  <addr>0809</addr>
                  <len>2</len>
                  <unit>UT</unit>
             </device>
        </command>
  </commands>
</vito>**


```

