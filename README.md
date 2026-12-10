# Web Development II - Lecture 05

Date, Time & Time Zone Management in PHP

## Practical labs

| Lab | Exercise | File | Slide |
| --- | --- | --- | --- |
| 01 | Date Formatter | [lab-01-date-formatter.php](lab-01-date-formatter.php) | 78 |
| 02 | Event Countdown | [lab-02-event-countdown.php](lab-02-event-countdown.php) | 79 |
| 03 | Appointment Form | [lab-03-appointment-form.php](lab-03-appointment-form.php) | 80 |
| 04 | Age Calculator | [lab-04-age-calculator.php](lab-04-age-calculator.php) | 81 |
| 05 | Assignment Deadline | [lab-05-assignment-deadline.php](lab-05-assignment-deadline.php) | 82 |
| 06 | Time Zone Converter | [lab-06-timezone-converter.php](lab-06-timezone-converter.php) | 83 |
| 07 | Date Range Generator | [lab-07-date-range-generator.php](lab-07-date-range-generator.php) | 84 |
| 08 | Activity Log | [lab-08-activity-log.php](lab-08-activity-log.php) | 85 |

## How to run

1. Extract the project to `C:\xampp\htdocs\web2\web2-lecture-05-date-time`.
2. Start Apache in XAMPP (PHP 8+). MySQL is not needed.
3. Visit `http://localhost/web2/web2-lecture-05-date-time/` and select a lab.

Alternatively, run `php -S localhost:8000` from the project folder and open `http://localhost:8000/`.

## Notes

- All local dates are interpreted in Asia/Kabul; Lab 6 explicitly converts from UTC to other named time zones.
- The countdown starts with an example event 14 days ahead, at midnight. Choose another date to test a past event.
- The deadline defaults to seven days ahead at 23:59 and closes at the deadline itself. Choose a fixed deadline to keep it the same across days.
- Lab 7 includes both ends of the date range. Saturday and Sunday are used as the example weekend; change the condition if another convention is required. The range is limited to 366 days.
- Lab 8 creates `activity.log` automatically in a private temporary directory (`web2-lab05-<project hash>/data` under `sys_get_temp_dir()`). This is classroom storage, not permanent production storage. Use only sample activities. The input limit is 200 bytes; embedded control characters are rejected. Refresh after saving uses GET rather than repeating POST.
- Lab 3 validates appointments but does not persist bookings. No database is required.

## Suggested tests

| Lab | Test | Expected result |
| --- | --- | --- |
| 01 | Open page | Five date formats, two time formats, weekday/month and character explanations |
| 02 | Choose yesterday / future date | Event passed / remaining days |
| 03 | Submit past date or invalid date / future date | Validation error / formatted appointment |
| 04 | Submit future date or invalid leap date / valid birth date | Error / age in years, months and days |
| 05 | Choose past or future deadline | Closed / Open; before, at and after test rows |
| 06 | Compare UTC and Kabul | Same instant, Kabul offset +04:30 |
| 07 | Choose 2026-12-11 to 2026-12-13 | Three rows; Saturday and Sunday highlighted |
| 08 | Save two activities, then refresh | Two log entries, ISO 8601 timestamps, no duplicated entry |

Capture browser screenshots after running each lab and place them in `screenshots/`.
