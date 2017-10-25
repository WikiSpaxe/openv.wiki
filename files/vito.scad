$fn=500;

difference(){
    //4 is height/length of leds
    linear_extrude(height=4, center=true){
        difference(){
            //d=34 is the diameter of the round area
            circle(d=34, center=true);
            
            translate([7,0,0]){
                //hole for led, diameter 3mm + epsilon
                circle(d=3.2);
                }
            translate([-7,0,0]){
                //hole for led, diameter 3mm + epsilon
                circle(d=3.2);
                }
        }
    
    }
    translate([0,0,-3]){
        #linear_extrude(height=3){
        translate([7,2.5,0]){
            mirror([1,0,0]){
                // T for Transmit from the Micro Controller's View
                text("T", font="Arial:style=Bold", size=7, halign="center");
                }
            }
        translate([-7,2.5,0]){
            mirror([1,0,0]){
                // R for Receive from the Micro Controller's View
                text("R", font="Arial:style=Bold", size=7, halign="center");
                }
            }
        }
    }
}

translate([0,0,5]){
    #linear_extrude(height=7, center=true){
        translate([0,-2,0]){
            // The Viessmann key
            text("V", font="Arial:style=Bold", size=7, halign="center");
        }
    }
}