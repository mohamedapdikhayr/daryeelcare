# DaryeelCare Part B — setup and testing

## Before opening the site

1. Keep the project folder named `daryeelcare` directly inside the XAMPP `htdocs` folder.
2. Check `includes/config.php`. It currently expects MySQL at `localhost`, database `daryeelcare_db`, user `root`, and an empty password. Change only these values if your local database uses different credentials.
3. Open phpMyAdmin and select `daryeelcare_db`.
4. Check whether all four Part B tables exist: `doctor_schedules`, `appointments`, `visits`, and `lab_results`.
5. Only if those tables do not exist, use phpMyAdmin's SQL tab to run `database/phase3_tables.sql` once. Do not run it again after the tables have been created.
6. Make sure Apache and the correct MySQL/MariaDB service are running, then open `http://localhost/daryeelcare/`.

## Test in this order

### Admin
- Sign in with the admin account already configured in your database.
- Open Schedules, add a schedule for a doctor and a weekday.
- Try adding the same doctor/day again; it must be rejected.
- Try an end time earlier than the start time; it must be rejected.
- Edit the schedule and then delete it.
- Check Today in numbers. It should show zeroes if there are no appointments today.

### Patient
- Register a patient account or use an existing patient account.
- As admin, make sure the doctor has a schedule for the weekday you plan to test.
- As patient, book a date from tomorrow through 30 days ahead.
- Try booking the same doctor/date/time twice; the second booking must fail.
- Cancel a future booked appointment with a reason. Confirm that the appointment becomes cancelled and the time can be booked again.
- Check My history after a doctor records a visit.

### Doctor
- Sign in as the doctor whose schedule was created.
- Open Today and record a visit for a booked appointment.
- Confirm the appointment status becomes completed.
- Open patient history and add a lab result. Test a PDF/JPG/PNG under 5 MB.
- Check that the patient can see the lab result and open the uploaded file.
- For another booked appointment scheduled today, test No-show.

## Important

- This package has passed PHP syntax checks (`php -l`) for all PHP files.
- Syntax checks do not replace browser/database testing. Test using a local copy of your database before relying on the system.
- The upload directory contains an `.htaccess` rule to prevent uploaded PHP files from executing. Keep that file in place.
- Export the final database from phpMyAdmin after testing: `daryeelcare_db` → Export → Go. Save the export as `database/daryeelcare_full.sql` before submitting.
- Create your own GitHub repository and push the project. Do not include real passwords or private patient data in a public repository.
