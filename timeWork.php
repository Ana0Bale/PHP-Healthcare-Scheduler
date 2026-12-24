<?php
//This file is in charge of handling the behavior of appointment times given and preferred
    //This function displays the time in HH:MM format
    function timeDisplay($hour, $minute){
        if($hour < 10){
                $hourDisplay = '0' . $hour;
            }
            else{
                $hourDisplay = (string)$hour;
            }
            if($minute < 10){
                $minuteDisplay = '0' . $minute;
            }
            else{
                $minuteDisplay = (string)$minute;
            }
        return $hourDisplay . ':' . $minuteDisplay;
    }
    //This function just sets the current time frame for, preferred times included (optional), and manually handles minutes beyond 60
    function preferredVisitTime($startHour, $startMinute, $duration){
        $startTime = timeDisplay($startHour, $startMinute);

        $endHour = $startHour;
        $endMinute = $startMinute + $duration;

        while($endMinute >= 60){
            $endHour = $endHour + 1;
            $endMinute = $endMinute - 60;
        }

        $endTime = timeDisplay($endHour, $endMinute);
        return $startTime . '-' . $endTime;
    }
    //Takes the set time frame in preferredVisitTime and checks if it aligns with given time
    //This is used for highlighting times in table
    function conflictingTime($appointmentTime, $preferredStart, $preferredEnd){
        $startTime = explode('-', $appointmentTime)[0];
	    $endTime = explode('-', $appointmentTime)[1];

        if(!$preferredStart && !$preferredEnd){
            return false;
        }
        if($startTime < $preferredStart || $endTime > $preferredEnd){
            return true;
        }
        else{
            return false;
        }
    }
    //This function calculated the next patients appointment time given the quarter hour rule
    //DRIVE CALCULATIONS NOT YET HANDLED THIS IS JUST FOR ORGANIZATION PURPOSES
    function nextVisitTime($hour, $minute, $duration, $quarterHour){
        $minute = $minute + $duration + $quarterHour;

        while($minute >= 60){
            $hour = $hour + 1;
            $minute = $minute - 60;
        }
        return ['hour' => $hour, 'minute' => $minute];
    }
?>