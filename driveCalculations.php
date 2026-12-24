<?php
//This file applies the distance formula to two patient's addresses to calculate drive time between both
    //Since the addressCode is written as B7, all letters are set to their corresponding order number to make calculations easier
    // For example: A -> 1, B -> 2, C -> 3... 
    function letterToNum($letter){
        switch($letter){
            case 'A':
                return 1;
            case 'B':
                return 2;
            case 'C':
                return 3;
            case 'D':
                return 4;
            case 'E':
                return 5;
            case 'F':
                return 6;
            case 'G':
                return 7;
            case 'H':
                return 8;
            case 'I':
                return 9;
            case 'J':
                return 10;
            case 'K':
                return 11;
            case 'L':
                return 12;
            case 'M':
                return 13;
            case 'N':
                return 14;
            case 'O':
                return 15;
            case 'P':
                return 16;
            case 'Q':
                return 17;
            case 'R':
                return 18;
            case 'S':
                return 19;
            case 'T':
                return 20;
            case 'U':
                return 21;
            case 'V':
                return 22;
            case 'W':
                return 23;
            case 'X':
                return 24;
            case 'Y':
                return 25;
            case 'Z':
                return 26;
        }
    }
    //We can't just calculate the distance with something like A3, we need to seperate the values into x and y (to match the formula)
    function obtainAddressCode($addressCode){
        $letter = substr($addressCode, 0, 1); //seperate letter (A) from string A3, located at 0
        $number = (int)substr($addressCode, 1); //seperate number (3) from string A3, located at 1

        $x = letterToNum($letter);
        $y = $number;

        return ['x' => $x, 'y' => $y];
    }
    //This function applies the distance formula multiplied by 2 minutes, given two house addresses
    function distanceFormula($houseA, $houseB){
        $A = obtainAddressCode($houseA);
        $B = obtainAddressCode($houseB);

        $dx = $B['x'] - $A['x'];
        $dy = $B['y'] - $A['y'];

        $distance = (int)(2*(sqrt((pow($dx, 2))+(pow($dy, 2)))));
        return $distance;
    }
?>