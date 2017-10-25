<!DOCTYPE HTML>
<html>
<head>
  <script type="text/javascript">
  window.onload = function () {
    var chart = new CanvasJS.Chart("chartContainer", {
        zoomEnabled: true,
      title:{
        text: "Heizungs-Monitor"
      },
      legend: {
       horizontalAlign: "center", // "center" , "right"
       verticalAlign: "bottom",  // "top" , "bottom"
       fontSize: 13,
       fontFamily: "Verdana"
      },
      data: [//array of dataSeries
        { //dataSeries object
         /*** Change type "column" to "bar", "area", "line" or "pie"***/
         type: "line",
         xValueType: "dateTime",
        showInLegend: true,
      legendText: "Außentemperatur",
         dataPoints: [<?php
require_once 'MDB2.php';
$dsn = array(
    'phptype'  => 'mysql',
    'username' => 'openhap',
    'password' => 'cfkmbgtvf85tu8E',
    'hostspec' => 'localhost', //normally localhost
    'database' => 'openhab',
);
$mdb2 =& MDB2::connect($dsn);
if (PEAR::isError($mdb2)) {
    die($mdb2->getMessage());
}
// load data for first line
$query1 = "SELECT UNIX_TIMESTAMP(Time)*1000, Value FROM Item4 where value < 100";
 
$res =$mdb2->query($query1);
while (($row = $res->fetchRow())) {
echo "{x: ".$row[0].", y: ".$row[1]." },\n"; //load lines
}
?>         
] // close previous dataPoints
}, // close previosus line 
{ // open next line and set some options
                                type: "line",
                                xValueType: "dateTime",
                                showInLegend: true,
                                name: "Kesseltemperatur",
                                lineThickness: 2,
 
                                dataPoints: [<?php
// load data for second line
$query2 = "SELECT UNIX_TIMESTAMP(Time)*1000, Value FROM Item2";
 
$res =$mdb2->query($query2);
while (($row = $res->fetchRow())) {
echo "{x: ".$row[0].", y: ".$row[1]." },\n";
}
?>        
         ]
},
{ // open next line and set some options
                                type: "column",
                                xValueType: "dateTime",
                                showInLegend: true,
                                name: "Brenner",
                                lineThickness: 2,
 
                                dataPoints: [<?php
// load data for second line
$query2 = "SELECT UNIX_TIMESTAMP(Time)*1000,value  FROM Item32 where value < 20000 GROUP BY value HAVING COUNT(value)=1";
 
$res =$mdb2->query($query2);
while (($row = $res->fetchRow())) {
echo "{x: ".$row[0].", y: 40 },\n";
}
?>        
         ]
}
       ]
     });
    chart.render()};
  </script>
  <script type="text/javascript" src="canvasjs.min.js"></script>
</head>    
<body>
<div id="chartContainer" style="height: 300px; width: 800px;"></div>
</body>
</html>    
