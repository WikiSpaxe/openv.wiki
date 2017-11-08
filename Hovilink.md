### Hovilink

**Ho**mebrew **vi**essmann opto**link** is an optical to serial interface built to connect a Viessmann Vitotronic heating controller to an RS232 host. This design is based on some other designs found on the wiki. This interface translates the optical signal to an RS232 signal. The board is designed with Eagle 7.7 free edition. I ordered it from OSH park.

### Optical interface
The vitotronic has a green LED which also functios as an IR Led: SFH 7222 SMT Multi TOPLED® with IR Emitter and LED (Emission wavelength 880nm). I paired this with a TEMT1020 which has a peak sensitivity at 880 nm. I used the images from the datasheets and the pairing is perfect.

<p align="center"><img src="https://user-images.githubusercontent.com/13467568/32550415-5782b1b6-c48d-11e7-8c4e-10b179b8752a.png" width="300"></p>

The vitotronic's red LED is an IR receiver: SFH 7226 SMT Multi TOPLED® with visible LED and Si-Phototransistor with maximum sensitivity at 860nm. I paired this one with a TSMF1020 which has a peak emission at 850 nm.

<p align="center"><img src="https://user-images.githubusercontent.com/13467568/32550419-57f1529c-c48d-11e7-9648-317506905228.png" width="300"></p>

### Schematic

The schematic is not too complicated. On the left side I have put the optical interfaces. I also added two LEDs to give a visual feedback of the IR signals for easier diagnosing. (And it looks extra geeky) In the middle there is the MAXRS232 with it's buffer capacitors and on the right are the connection pads.

<p align="center"><img src="https://user-images.githubusercontent.com/13467568/32550416-57afa0c2-c48d-11e7-9866-3a85269878a8.PNG" width="500"></p>

### Board design
I set myself the goal to make this fit in the small lowered space on my heater. The board is tiny and two sided. On the bottom side I tried to keep as much free space as possible for the 'V'-sign. 

<p align="center">
<img src="https://user-images.githubusercontent.com/13467568/32550418-57dad94a-c48d-11e7-9e8c-c5edb444e353.PNG" width="500"><br/>
Top<br/>
</p>

<p align="center">
<img src="https://user-images.githubusercontent.com/13467568/32550421-585f4054-c48d-11e7-8677-519815046f30.PNG" width="500"><br/>
Bottom<br/>
</p>

<p align="center">
<img src="https://user-images.githubusercontent.com/13467568/32550422-58752b94-c48d-11e7-89db-deea7d7578f2.png" width="500"><br/>
Dimensions</p>

### Pictures
These are some pictures of the current working prototype.

<p align="center"><img src="https://user-images.githubusercontent.com/13467568/32550417-57c4cf4c-c48d-11e7-8784-4e72fa6f5c58.jpg" width="500"><br/>
Top<p/>

<p align="center"><img src="https://user-images.githubusercontent.com/13467568/32550420-58474c24-c48d-11e7-951a-746514e4ecf0.jpg" width="500"><br/>
Bottom<p/>


### Files
[Schematic.pdf](https://github.com/openv/openv/files/1453935/Hovilink-schematic.pdf)<br>
[Eagle files](https://github.com/openv/openv/files/1453948/Eagle.files.zip)
