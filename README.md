# PHP Healthcare Scheduler
 
A web app built for visiting nurses with PHP and HTML that creates a day schedule of patients to visit. The created schedule includes estimated drive times and flags for preferred-time conflicts.

Built for CS 3360 (Programming Languages).
 
## Features
 
- Upload a patient list as a `.txt` file
- Mark each patient as **New** (60 minute appointment) or **Frequent** (30 minute appointment)
- Enter optional preferred start and end times
- Calculate drive time between consecutive patients
- Highlight preferred times in red when the appointment falls outside them
- Print the finished schedule
 
## How scheduling works
 
- The first appointment starts at 9:00. Times are shown in 24-hour format.
- Patients are scheduled in the order they appear in the file.
- Drive time is 2 minutes per unit of straight-line distance between address codes (such as `B7`), with a 15-minute minimum.
- A start time that would fall in the 12:00 hour is moved to 13:00 for lunch.
 
## Patient list format
 
One patient per line, with four comma-separated values:
 
```
Name,Address,AddressCode,Birthday
Jane Doe,12 Example Street,C4,01/15/1940
```
 
The address code is one capital letter followed by a number. Names and addresses cannot contain commas.
 
## Files
 
| File | Purpose |
|---|---|
| `upload.html` | Home page with the upload form |
| `uploadWork.php` | Reads the list and collects patient type and preferred times |
| `draftSchedule.php` | Builds and displays the schedule |
| `timeWork.php` | Appointment time calculations and conflict checks |
| `driveCalculations.php` | Drive time calculations |
| `patientlist-full.txt` | Sample patient list |

## Authors and Acknowledgments

Anali Bailey

CS 3360, Programming Languages
