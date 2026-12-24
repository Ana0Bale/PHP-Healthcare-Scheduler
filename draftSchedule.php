<?php
//This file is in charge of taking the txt file data, input data, and calculations from other files to compose a final draft of a schedule
session_start();
//Uses function's logic to determine the appointment times for each patient 
include 'timeWork.php';
//Uses function's logic to determine time to drive between patients
include 'driveCalculations.php';

    $finalSchedule = [];
    //checks that the form in uploadWork.php was "activated" by interacting with button
    if(isset($_POST['submit'])){
        $content = $_SESSION['patients'];

        $startHour = 9;
        $startMinute = 0;

        //Iterate through patient data to ensure each one gets their manually inputted type (new/freq.) and requested times (if any)
        for($i = 0; $i < count($content); $i++){
            $patientInfo = $content[$i];

            $patientInfo['type'] = $_POST['type'][$i];
            
            if(isset($_POST['requestStart'][$i])){
                $patientInfo['requestStart'] = $_POST['requestStart'][$i];
            }
            else{
                $patientInfo['requestStart'] = '';
            }

            if(isset($_POST['requestEnd'][$i])){
                $patientInfo['requestEnd'] = $_POST['requestEnd'][$i];
            }
            else{
                $patientInfo['requestEnd'] = '';
            }

            //Depending on new/freq., appointment duration is set
            $type = $patientInfo['type'];
            if($type == 'New'){
                $duration = 60;
            }
            else{
                $duration = 30;
            }

            $driveTime = 0;
            //Because we don't care about drive time from clinic to patient, we make sure to skip the 1st patient to calculate the drives onward
            if($i > 0){
                $houseA = $finalSchedule[$i-1]['addressCode'];
                $houseB = $patientInfo['addressCode'];
                $driveTimeOG = distanceFormula($houseA, $houseB);

                //Ensures there is an appointment time every quarter hour by just manipulating those drives between patients that are less than a quarter hour (15min)
                if($driveTimeOG < 15){
                    $driveTime = 15;
                }
                else{
                    $driveTime = $driveTimeOG;
                }

                //Manually handles calculated times that have minutes over 60 (i.e., 13:75)
                $startMinute += $driveTime;
                while($startMinute >= 60){
                    $startHour = $startHour + 1;
                    $startMinute = $startMinute - 60;
                }

                //Ensures clinicians have their hour lunch at noon (12PM)
                if(($startHour == 12)){
                    $startHour = $startHour + 1;
                    $startMinute = 0;
                }
            }
            $patientInfo['commute'] = $driveTime;

	        $patientInfo['appointmentTime'] = preferredVisitTime($startHour, $startMinute, $duration);

            $nextVisit = nextVisitTime($startHour, $startMinute, $duration, 0);
            $startHour = $nextVisit['hour'];
            $startMinute = $nextVisit['minute'];

            $finalSchedule[] = $patientInfo;
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Today's Schedule</title>
<!--This is for printing purposes, this allows color to be printed. Forces the colors to be included in browser print settings-->
	<style>
	   @media print{
		th{
		   background-color: LightBlue !important;
		   -webkit-print-color-adjust: exact;
		}
		td.highlight{
		   background-color: red !important;
		   -webkit-print-color-adjust: exact;	
		}
	   }
	   td.highlight{
		   background-color: red !important;
		   -webkit-print-color-adjust: exact;	
		}
	</style>
    </head>
    <body>
        <table border = "1">
            <tr>
                <th style="background-color: LightBlue">Appointment</th>
                <th style="background-color: LightBlue">Name</th>
                <th style="background-color: LightBlue">Address</th>
                <th style="background-color: LightBlue">Address Code</th>
                <th style="background-color: LightBlue">Birthday</th>   
                <th style="background-color: LightBlue">Patient Type</th>
                <th style="background-color: LightBlue">Preferred Start Time</th>
		        <th style="background-color: LightBlue">Preferred End Time</th>  
            </tr>

            <?php 
                for($i = 0; $i < count($finalSchedule); $i++){
                    $preferredStart = $finalSchedule[$i]['requestStart'];
                    $preferredEnd = $finalSchedule[$i]['requestEnd'];
                    $ogTime = $finalSchedule[$i]['appointmentTime'];
		 
                    //sets drive times in its own row, not including drive time from clinic to 1st patient
                    if($i != 0){
                        echo "<tr>";
                            echo "<td colspan = '8'><strong>Drive Time: </strong>" . htmlspecialchars($finalSchedule[$i]['commute']) . " minutes</td>";
                        echo "</tr>";
                    }

                    echo "<tr>";
                        echo "<td>" . htmlspecialchars($finalSchedule[$i]['appointmentTime']) . "</td>";
                        echo "<td>" . htmlspecialchars($finalSchedule[$i]['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($finalSchedule[$i]['address']) . "</td>";
                        echo "<td>" . htmlspecialchars($finalSchedule[$i]['addressCode']) . "</td>";
                        echo "<td>" . htmlspecialchars($finalSchedule[$i]['birthday']) . "</td>";
                        echo "<td>" . htmlspecialchars($finalSchedule[$i]['type']) . "</td>";
                        //if there is a conflict between preferred times and given appointment, red highlight
                        if(conflictingTime($ogTime, $preferredStart, $preferredEnd)){
                            echo "<td class='highlight'>" . htmlspecialchars($finalSchedule[$i]['requestStart']) . "</td>";
                            echo "<td class='highlight'>" . htmlspecialchars($finalSchedule[$i]['requestEnd']) . "</td>";
                        }
                        else{
                            echo "<td>" . htmlspecialchars($finalSchedule[$i]['requestStart']) . "</td>";
                            echo "<td>" . htmlspecialchars($finalSchedule[$i]['requestEnd']) . "</td>";
                        }
	           echo "</tr>";
                }
            ?>
	    </table>
	    <br>
        <!--Print button with color-->
	    <button type="button" onclick="window.print()">Print Schedule</button>
	</form>
    </body>
</html>