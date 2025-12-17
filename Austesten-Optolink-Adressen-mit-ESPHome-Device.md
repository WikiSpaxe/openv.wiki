# Beschreibung
Die hier vorgestellte ESPHome Device Software in Form eines YAML-Files stellt Funktionen zur Verfügung um Abfragen von Daten / Werten über vorgegebene Adressen mit Optolink kompatiblen Viessmann Heizungen auszutesten oder zu verifizieren. Z.B. bei Geräten oder Adressen, die bisher nicht im openv Wiki aufgeführt wurden.
Siehe auch:
openv Geräte: https://github.com/openv/openv/wiki/Ger%C3%A4te
openv Adressen: https://github.com/openv/openv/wiki/Adressen

Auf der ESPHome Device Webseite wird ein User Interface bereitgestellt, das einfach mit einem Browser auf der IP-Adresse, wo das ESP32 Microcontroller mit Home Assistant und ESPHome Builder verbunden ist, aufgerufen werden kann. Siehe auch Log beim Kompilieren / Installieren vom YAML-File. Hier wird die IP-Adresse, auf der der Microcontroller verbunden wurde, ausgewiesen.

Für die Kommunikation von ESPHome mit der Viessmann Heizungen wird bisher fix das ältere KW/VS1-Protokoll verwendet. https://github.com/openv/openv/wiki/Protokoll-KW
Mit grossem Dank an die Community auf https://github.com/openv/openv.

## Voraussetzungen:
ESP8266 oder besser ESP32 Microcontroller und Optolink Interface mit optischem Sender und Empfänger.
Hardware Aufbauten finden sich bei https://github.com/openv/openv/wiki/ESPHome-Optolink oder https://github.com/JuergenLeber/home-assistant-optolink

Ein Verdrahtungsschema und eine gute Stückliste der am Microcontroller zu verdrahtenden Widerstände, Photo Transistor und Infrarot LED finden sich hier: https://github.com/JuergenLeber/home-assistant-optolink

Die serielle Schnittstelle UART am Microcontroller wird analog den Optolink Vorgaben: 4800 8 E 2, ohne Handshake Protokoll eingestellt.
https://github.com/openv/openv/wiki/Protokoll-KW

Für die Test-Funktionen werden keine externen (custom) Komponenten wie optolink oder esphome_vitoconnect benötigt.

# User Interface
Das ESPHome Device, im YAML-File «Vitocal» benannt, stellt nachfolgendes User Interface zur Verfügung:

<img width="899" height="650" alt="image" src="https://github.com/user-attachments/assets/924673b5-e3b0-4fde-889a-4f76c6de08c5" />

Die dargebotenen Funktionen können auch über das vom ESPHome Builder erzeugte Home Assistant ESPHome Device aufgerufen werden. 

<img width="879" height="1061" alt="image" src="https://github.com/user-attachments/assets/a347a8b3-c07d-4c85-98f1-95732a959f06" />

Allerdings ist hier dann kein Debug / Logger Output sichtbar.


# Funktionen für Abfragen
<img width="928" height="169" alt="image" src="https://github.com/user-attachments/assets/f6e53ef2-bee3-40da-a7b5-7faa8659ef2e" />
 
101: Address [Hex]: 0800 ----> Adresse in Hex, bei der Daten abgefragt werden  
102: Number of Bytes: 1 -----> Anzahl Bytes, die bei der Anfrage gelesen werden (1=ByteWert, 2=Temperatur, 4=Zähler)  
103: Get Value from single Address: ----> Startet die Anfrage  

Anfrage an die Heizung über die Optolink Schnittstelle für die gewählte Adresse. Die Anfrage und die Antwort werden im Debug / Logger Output sichtbar.

<img width="933" height="156" alt="image" src="https://github.com/user-attachments/assets/63e2d751-f49d-4014-a28f-f157ba8259e1" />

111: Start Address [Hex]: 0800 ----> Start Adresse in Hex für den Loop  
112: End Address [Hex]:	0810 -----> End Adresse in Hex für den Loop  
113: Number of Bytes: 1 -----------> Anzahl Bytes, die pro Anfrage gelesen werden  (1=ByteWert, 2=Temperatur, 4=Zähler=  
115: Get all Values from Start- to End-Address (Script): ---> Startet den Loop im YAML Script  

Das im YAML File hinterlegte Script macht in einem Loop pro Adresse eine Anfrage an die Heizung über die Optolink Schnittstelle. Die Anfragen und Antworten werden im Debug / Logger Output sichtbar.

<img width="930" height="136" alt="image" src="https://github.com/user-attachments/assets/10771ba5-4895-4394-a756-e1d28d942593" />
 
180: Get Device ID: --------------> Anfrage Device ID. Adresse: 00F8, 8 Bytes  
181: Get Aussentemperatur: ----> Anfrage Aussentemperatur, Adresse: 0800, 2 Bytes  

# Antworten
Die Heizung sendet über Optolink periodisch jede Sekunde ein 0x05. Siehe auch https://github.com/openv/openv/wiki/Protokoll-KW.

Das von der Heizung periodisch gesendete 0x05 muss von den empfangenen Bytes (Antwort) separiert werden, wenn es in der Antwortzeile im Log enthalten sein sollte. Z.B. wenn die Aussentemperatur abgefragt wird:
	>>> 01:F7:08:00:01
	<<< 05:27:00   --> 05 muss entfernt werden, es bleibt 27:00 --> 3.9 Grad
Die einzelnen Bytes der Antwort werden im Log in der Reihenfolge, wie sie empfangen wurden, also von links nach rechts, in die Zeile eingeschoben. Höherwertige Bytes stehen daher rechts in der Zeile. Niederwertige links.

Da am Anfang von einem Testing mit einem nicht oder wenig bekannten Gerät nicht unbedingt genau gekannt ist wieviel von den angeforderten Bytes wirklich in der Antwort enthalten sind, ist keine Logik im YAML eingebaut, die das 0x05 automatisch ausfiltert.

# Debug / Logger Output

Zur Demonstration wurden die vier folgenden Funktionen aufgerufen
Get Value from single Address
Get all Values from Start- to End-Address (Script), Start.Adress = 0800, End-Address = 0803
Get Device ID	
Get Aussentemperatur
Die aufgerufenen Funktionen erzeugen folgenden Debug / Logger Output:

## Auf ESPHome Device Webseite
<img width="766" height="1133" alt="image" src="https://github.com/user-attachments/assets/0e3d1b84-acbe-47ce-92bf-0c65b124e3f3" />

Alle gesendeten (Anfrage) und empfangenen (Antwort) Bytes werden im Log in Hex dargestellt. Jedes Byte wird im Debug / Logger Output für die bessere Lesbarkeit getrennt mit einem Doppelpunkt  «:». In der Antwort vom Gerät sind Doppelpunkte effektiv nicht enthalten.
Hinweis: In dem dargestellten Beispiel diente als Test Gerät eine Viessmann Wärmepumpe Vitocal 200-G BWP 108 Jahrgang 2008.

## Auf Device ESPHome Builder
Der selbe Debug / Logger Output kann auch im ESPHome Builder nachvollzogen werden. (ESPHome Builder -> Device <Vitocal> -> LOGS)
<img width="996" height="922" alt="image" src="https://github.com/user-attachments/assets/68816875-c330-4c03-9461-366c5ce6cbc0" />

***
# YAML File für das ESPHome Device
	#============================================================================= 
	# Title       : ESPHome Optolink testing / scanning
	# Purpose     : Provides user interface and functions in ESPHome for testing / scanning optolink communication with Viessmann heating devices.
	#               The web user interface can be reached by opening a browser on IP address where the esp32 is connected to. For example 192.168.xx.yy.
	#               For the communication with the  Viessmann heating devices the KW/VS1-Protokoll is used. https://github.com/openv/openv/wiki/Protokoll-KW
	#               Wiht great help of the community on https://github.com/openv/openv.
	# Requirements: ESP8266 und ESP32 Microcontroller and optolink interface with optical sender and receiver for example: 
	#               https://github.com/openv/openv/wiki/ESPHome-Optolink or https://github.com/JuergenLeber/home-assistant-optolink
	#               No custom components like optolink or esphome_vitoconnect are needed for this testing
	# Author      : AutoLotion
	#-----------------------------------------------------------------------------
	# Version History
	#         |   |
	# 16.12.25|1.0|- First version for testing / scanning optolink communication in ESPHome with Viessmann Vitocal 200-G BWP 108
	#         |   |
	#-----------------------------------------------------------------------------
	# HA Core                : 2025.12.3
	# HA Supervisor          : 2025.12.3
	# HA Operating System    : 16.3
	# HA Frontend            : 20251203.2
	# ESPHome Device Builder : 2025.11.5
	#============================================================================= 

	#-- ESPHome documentation https://next.esphome.io/components/

	esphome:
	  name: vitocal
	  friendly_name: Vitocal

	esp32:
	  board: esp32dev   #-- for example WEMOS D1 MINI ESP32 https://www.espboards.dev/esp32/d1-mini32/
	  framework:
		type: arduino    #-- must be arduino if optolink external component is used, not esp-idf

	#-- Enable logging
	logger:
	  hardware_uart: UART0
	  baud_rate: 0      #-- in case logger and optolink share the same UART, deactivate the logging to UART0 with a baudrate value of 0. Even if you deactivate logging on UART0, the log outputs can be seen on the local computer via the esphome command line utility
	  level: DEBUG

	#-- Enable Home Assistant API
	api:
	  encryption:
		key: "youKey"

	ota:
	  - platform: esphome
		password: "yourPassword"

	wifi:
	  ssid: !secret wifi_ssid
	  password: !secret wifi_password
	  #reboot_timeout: 30min  #-- The amount of time to wait before rebooting when no WiFi connection exists. Can be disabled by setting this to 0s, but note that the low level IP stack currently seems to have issues with WiFi where a full reboot is required to get the interface back working. Defaults to 15min
	  #-- Enable fallback hotspot (captive portal) in case wifi connection fails
	  ap:
		ssid: "Vitocal Fallback Hotspot"
		password: "yourPassword"

	captive_portal:

	web_server:
	  port: 80    #-- To reach the web user interface, open browser on IP address where the esp32 is connected to. For example 192.168.xx.yy

	#-- Define UART for optolink communication
	#-- optolink interface https://github.com/openv/openv/wiki/ESPHome-Optolink
	uart:
	  id: uart_1
	  rx_pin: GPIO16        #-- for example RX Pin for WEMOS D1 MINI ESP32 https://www.espboards.dev/esp32/d1-mini32/
	  tx_pin: GPIO17        #-- for example TX Pin for WEMOS D1 MINI ESP32 https://www.espboards.dev/esp32/d1-mini32/
	  #-- Die Optolink Schnittstelle wird immer mit 4800 bps, 8 Bits, Even Parity (gerade Parität) und 2 Stopbits (4800,8,E,2) betrieben.
	  #-- https://github.com/openv/openv/wiki/Die-Optolink-Schnittstelle
	  baud_rate: 4800
	  stop_bits: 2
	  parity: EVEN

	#-- Define debugg options of uart bus for debugging all optolink communication over the selected UART
	  debug:
		dummy_receiver: true    #-- seams to be a MUST for debugging received uart data
		direction: BOTH
	#    after:
	#      delimiter: [0x05]    #-- delimiter: [0x05] does not work properly for optolink, sending 0x05 on TX within the address tiggers also the delimiter, received values too
		sequence:
		  - lambda: |-
			  //-- Log all transmitted and received bytes
			  //UARTDebug::log_string(direction, bytes);
			  UARTDebug::log_hex(direction, bytes, ':');
			  //UARTDebug::log_int(direction, bytes, ',');
			  //ESP_LOGD("UART Debugging", "Bytes size: %d", bytes.size());

			  if (direction == UART_DIRECTION_RX)                        //-- Check message direction (Change to TX if required)
				{
				  std::string str(bytes.begin(), bytes.end());   //-- Pack all received bytes into a string
				  //id(test_rec).publish_state(str.c_str());     //-- Publish results to an existing text sensor.
				}          

	globals:
	  - id: address_g                 #-- global variable to increment address in script
		type: uint16_t
		restore_value: no

	number:
	  - platform: template
		name: "102: Number of Bytes:"
		id: number_bytes_0
		mode: BOX
		optimistic: True
		min_value: 1
		max_value: 64
		step: 1
		initial_value: 1

	  - platform: template
		name: "113: Number of Bytes:"
		id: number_bytes_1
		mode: BOX
		optimistic: True
		min_value: 1
		max_value: 64
		step: 1
		initial_value: 1

	text:
	  - platform: template
		name: "101: Address [Hex]:"
		id: optolink_address
		mode: TEXT 
		optimistic: true
		min_length: 4
		max_length: 4
		initial_value: "0800"   #-- For example Aussentemperatur

	  - platform: template
		name: "111: Start Address [Hex]:"
		id: start_address
		mode: TEXT 
		optimistic: true
		min_length: 4
		max_length: 4
		initial_value: "0800"

	  - platform: template
		name: "112: End Address [Hex]:"
		id: end_address
		mode: TEXT 
		optimistic: true
		min_length: 4
		max_length: 4
		initial_value: "0810"

	button:
	  - platform: template
		name: "103: Get Value from single Address"
		icon: "mdi:button-pointer"
		on_press:
	#      - uart.write: [0x01, 0xF7]    #-- initiate optolink reading from address
			#-- get address from text field for example 0800 for Aussentemperatur
		  - lambda: |-
			  id(uart_1).write_byte(0x01);   //-- initiate optolink communication sequence
			  id(uart_1).write_byte(0xF7);   //-- initiate requesting value from address

			  std::string msg = id(optolink_address).state;
			  std::string hex;
			  for (char c : msg) {
				if (!isspace(c)) hex += c;
			  }
			  for (size_t i = 0; i < hex.size(); i += 2) {
				if (i + 1 < hex.size()) {
				  std::string byte_str = hex.substr(i, 2);
				  uint8_t value = (uint8_t) strtol(byte_str.c_str(), nullptr, 16);
				  uart::UARTComponent *uart_dev = id(uart_1);
				  if (uart_dev) {
					uart_dev->write_byte(value);
				  }
				}
			  }
			  
			  id(uart_1).write_byte(id(number_bytes_0).state);   //-- send number of bytes at the end of sequence

			  //-- logger and UART debug output
			  //-- [10:49:20.990][D][uart_debug:114]: <<< 05
			  //-- [10:49:21.861][D][button:023]: '103: Get Value from single Address' Pressed.
			  //-- [10:49:21.918][D][uart_debug:114]: >>> 01:F7:08:00:01
			  //-- [10:49:22.055][D][uart_debug:114]: <<< 1C:00
			  //-- [10:49:23.038][D][uart_debug:114]: <<< 05

	  - platform: template
		name: "180: Get Device ID"
		icon: "mdi:button-pointer"
		on_press:
		  then:
			- uart.write: [0x01,0xF7, 0x00, 0xF8, 0x08]
			  #-- logger and UART debug output
			  #-- 11:42:50	[D]	[uart_debug:114]  <<< 05
			  #-- 11:42:51	[D]	[uart_debug:114]  <<< 05
			  #-- 11:42:52	[D]	[uart_debug:114]  <<< 05
			  #-- 11:42:52	[D]	[button:023] '180: Get Device ID' Pressed.
			  #-- 11:42:52	[D]	[uart_debug:114]  >>> 01:F7:00:F8:08
			  #-- 11:42:52	[D]	[uart_debug:114]  <<< 20:00:45:00:04:00:16:00
			  #-- 11:42:53	[D]	[uart_debug:114]  <<< 05
			  #-- 11:42:54	[D]	[uart_debug:114]  <<< 05

	  - platform: template
		name: "181: Get Aussentemperatur"
		icon: "mdi:button-pointer"
		on_press:
		  then:
			- uart.write: [0x01, 0xF7, 0x08, 0x00, 0x02]

	  - platform: template
		name: "115: Get all Values from Start- to End-Address (Script)"
		icon: "mdi:gesture-tap-button"
		id: get_optolink_values_button_2
		on_press:
		  - script.execute:
			  id: get_optolink_values_script_2
			  start_address: !lambda 'return id(start_address).state;'
			  end_address: !lambda 'return id(end_address).state;'
			  number_bytes: !lambda 'return id(number_bytes_1).state;'

	script:
	  #----------------------------------------------------------------------------------------
	  #-- This script uses the optolink protocoll KW (VS1) for requesting data from a vitocal device
	  #-- https://github.com/openv/openv/wiki/Protokoll-KW
	  #-- Example for getting device ID: 01F700F802, or "Aussentemperatur": 01F7080002
	  #----------------------------------------------------------------------------------------

	  - id: get_optolink_values_script_2
		mode: queued    #-- Start a new run after previous runs complete
		parameters:
		  start_address: string
		  end_address: string
		  number_bytes: uint8_t
		then:
			#-- set global variables for the use in the while loop
		  - globals.set:
			  id: address_g
			  value: !lambda 'return (int) strtol(start_address.c_str(), nullptr, 16);'

		  - logger.log:
			  format: "Script called with start_address: %s, end_address: %s, number_bytes: %i"
			  args: ['start_address.c_str()', 'end_address.c_str()', 'number_bytes']

		  - while:
			  condition:
				- lambda: 'return id(address_g) <= (int)strtol(end_address.c_str(), nullptr, 16);'
			  then:
				- uart.write: [0x01, 0xF7]    #-- initiate optolink communication, a read sequence
				  #-- write address to optolink UART
				  #-- uart.write: [0x08, 0x00]   #-- sample address for getting "Aussentemperatur"
				#- lambda: |-
				#    ESP_LOGD("script", "Address (int): %i, High-Byte: %i, Low-Byte %i", id(address_g), ((id(address_g) >> 8) & 0xFF), (id(address_g) & 0xFF));
				- uart.write: !lambda 'return {(uint8_t)((id(address_g) >> 8) & 0xFF)};'  #-- write high byte of address to optolink UART
				- uart.write: !lambda 'return {(uint8_t)(id(address_g) & 0xFF)};'         #-- write low byte of address to optolink UART
			  
				- uart.write: !lambda 'return {number_bytes};'    #-- at the end of optolink communication sequence write number of requested bytes to optolink UART

				- lambda: |-
					id(address_g) += 1;   //-- increment address for the next iteration
				- delay: 3s   #-- wait 3 seconds before next communication, we also wait for a possible answer.

				  #-- logger and UART debug output
				  #-- [10:49:29.191][D][uart_debug:114]: <<< 05
				  #-- [10:49:30.042][D][text:050]: '112: End Address [Hex]:' - Setting text value: 0802
				  #-- [10:49:30.044][D][text:018]: '112: End Address [Hex]:': Sending state 0802
				  #-- [10:49:30.231][D][uart_debug:114]: <<< 05
				  #-- [10:49:31.250][D][uart_debug:114]: <<< 05
				  #-- [10:49:32.271][D][uart_debug:114]: <<< 05
				  #-- [10:49:33.292][D][uart_debug:114]: <<< 05
				  #-- [10:49:33.732][D][number:065]: '113: Number of Bytes:': Setting value
				  #-- [10:49:33.733][D][number:124]:   New value: 2.000000
				  #-- [10:49:33.738][D][number:035]: '113: Number of Bytes:': Sending state 2.000000
				  #-- [10:49:33.765][D][button:023]: '115: Get all Values from Start- to End-Address (Script)' Pressed.
				  #-- [10:49:33.765][D][main:379]: Write request to optolink UART
				  #-- [10:49:33.765][D][main:382]: Script called with start_address: 0800, end_address: 0802, number_bytes: 2
				  #-- [10:49:33.881][D][uart_debug:114]: >>> 01:F7:08:00:02
				  #-- [10:49:34.342][D][uart_debug:114]: <<< 1D:00
				  #-- [10:49:35.343][D][uart_debug:114]: <<< 05
				  #-- [10:49:36.364][D][uart_debug:114]: <<< 05
				  #-- [10:49:36.880][D][uart_debug:114]: >>> 01:F7:08:01:02
				  #-- [10:49:37.425][D][uart_debug:114]: <<< 70:00
				  #-- [10:49:38.412][D][uart_debug:114]: <<< 05
				  #-- [10:49:39.453][D][uart_debug:114]: <<< 05
				  #-- [10:49:39.888][D][uart_debug:114]: >>> 01:F7:08:02:02
				  #-- [10:49:40.501][D][uart_debug:114]: <<< 1D:00
				  #-- [10:49:41.487][D][uart_debug:114]: <<< 05


