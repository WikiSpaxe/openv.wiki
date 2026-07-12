# Adressen Vitocal 300-G VBC700 BW/WW

Diese Seite sammelt Datenpunkt-Adressen fuer Viessmann Vitocal 300-G Anlagen mit `VBC700_BW_WW`.

Die vollstaendige Tabelle liegt als CSV im `esphome_vitoconnect` Repository:

* CSV: https://github.com/MichaelSp/esphome_vitoconnect/blob/main/docs/addresses/vitocal-300g-vbc700-bw-ww.csv
* Rohdaten: https://raw.githubusercontent.com/MichaelSp/esphome_vitoconnect/main/docs/addresses/vitocal-300g-vbc700-bw-ww.csv

## Umfang

Die CSV enthaelt 914 Datenpunkte:

* 632 nur lesbare Werte (`R`)
* 282 les- und schreibbare Werte (`R/W`)
* 198 Werte mit `Div10`
* 13 Werte mit `Div100`
* 62 Werte mit `Sec2Hour`
* 625 Werte ohne Umrechnung (`NoConversion`)

Datentypen:

* 287 `Float`
* 272 `Int`
* 340 `VarChar`
* 13 `Binary`
* 1 `DateTime`
* 1 `NText`

## Spalten

| Spalte | Bedeutung |
| --- | --- |
| `Model` | Modellkennung, hier `VBC700_BW_WW` |
| `Parameter` | Parametername aus der Viessmann Quelle |
| `Address` | Optolink Adresse |
| `Conversion` | Umrechnung, z.B. `Div10`, `Div100`, `Sec2Hour` |
| `ReadWrite` | `R` oder `R/W` |
| `ByteLength` | Laenge fuer ESPHome `length` |
| `Unit` | Einheit aus der Quelle |
| `DataType` | Datentyp |
| `LowerBorder` / `UpperBorder` | Wertebereich, falls vorhanden |
| `Values` / `Descriptions` | Enumerationen und Beschreibungen, falls vorhanden |

## ESPHome Beispiel

```yaml
sensor:
  - platform: vitoconnect
    name: "Aussentemperatur"
    address: 0x0101
    length: 2
    unit_of_measurement: "°C"
    accuracy_decimals: 1
    device_class: temperature
    filters:
      - multiply: 0.1
```

Die Werte fuer `address`, `length` und `filters` werden aus der CSV uebernommen:

* `Address` -> `address`
* `ByteLength` -> `length`
* `Div10` -> `filters: multiply: 0.1`
* `Div100` -> `filters: multiply: 0.01`
* `Sec2Hour` -> Sekundenwert nach Stunden umrechnen

## Hinweise

Schreibbare Werte (`R/W`) sind in der Tabelle enthalten, werden aktuell von der Software aber nicht immer unterstützt.