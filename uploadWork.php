<?php
//This file is in charge of reading the txt file, parsing the data into an associative array, and displaying it in a nice table with HTML
//session starts from the information previously given via the upload button in the main page
session_start();
    //checks that the form in upload.html was "activated" and a txt file was uploaded
    if(isset($_POST['submit'])){
        $fileTmp = $_FILES['patientlist-full']['tmp_name'];

        $content = file($fileTmp, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $patients = [];
        
        //iterates through each line in the file and seperates individual patient info using the comma delimiter
        for($i = 0; $i < count($content); $i++){
            $patientInfo = $content[$i];
            $pieces = explode(',', $patientInfo);

            $patients[] = ['name' => $pieces[0], 'address' => $pieces[1], 'addressCode' => $pieces[2], 'birthday' => $pieces[3]];
        }
        $_SESSION['patients'] = $patients;
    }
    else{
        echo "File not uploaded successfully. Try Again.";
    }
?>
<!DOCTYPE html>
<!--Parsed data is displayed in a table with two new columns for user input-->
<html>
    <head>
        <title>Schedule Maker</title>
    </head>
    <body>
<!--When user clicks "create schedule", the form allows for the parsed data AND manual input to continue to be used in draftSchedule.php-->
	<form method="POST" action="draftSchedule.php">
        <table border = "1">
            <tr>
                <th style="background-color: LightBlue">Name</th>
                <th style="background-color: LightBlue">Address</th>
                <th style="background-color: LightBlue">Address Code</th>
                <th style="background-color: LightBlue">Birthday</th>   
                <th style="background-color: LightBlue">Patient Type</th>
                <th style="background-color: LightBlue">Preferred Start Time</th>
		    <th style="background-color: LightBlue">Preferred End Time</th> 
            </tr>

            <?php 
                for($i = 0; $i < count($patients); $i++){
                    echo "<tr>";
                        echo "<td>" . htmlspecialchars($patients[$i]['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($patients[$i]['address']) . "</td>";
                        echo "<td>" . htmlspecialchars($patients[$i]['addressCode']) . "</td>";
                        echo "<td>" . htmlspecialchars($patients[$i]['birthday']) . "</td>";
                        echo "<td><select name='type[$i]' style='width: 100%'>
                                    <option value='Frequent'>Frequent</option>
                                    <option value='New'>New</option>
                                  </select>
                             </td>";                        
		                echo "<td><input type='time' name='requestStart[$i]' style='width: 100%'></td>";
			            echo "<td><input type='time' name='requestEnd[$i]' style='width: 100%'></td>";
                    echo "</tr>";
                }
            ?>
	    </table>
            <input type="submit" name="submit" value="Create Schedule" style="margin-top: 30px;">
    </form>
    </body>
</html>