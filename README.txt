LABORATORY 2 - STUDENT RECORD MANAGEMENT SYSTEM (CREATE, READ, UPDATE and DELETE)
==================================================================================

Project name : Student Record Management System
Domain       : Student Record Management System
Database     : student_management   (table: students)
Stack        : PHP (PDO), MySQL, HTML5, Bootstrap 5 + custom CSS

This laboratory continues the Laboratory 1 project. The same database and table
are used. UPDATE and DELETE were added, and all four CRUD operations were
integrated and tested in one application.

FEATURES
--------
CREATE (create.php)
  - Form with text, email, date, dropdown, radio and textarea fields
  - Server-side validation: required fields, student number format (YYYY-NNNNN),
    names (letters only), valid email, valid birthdate (not future, at least 15 years old),
    course and year level restricted to the allowed lists
  - Duplicate student number / email detection
  - Prepared INSERT statement; redirects to the records page with a success message

READ (index.php)
  - SELECT query, newest records first
  - Responsive table (becomes stacked cards on mobile)
  - "No records found." message when the table is empty
  - Edit and Delete buttons for every record
  - All output escaped with htmlspecialchars() via the e() helper (XSS protection)

UPDATE (edit.php)
  - Edit button on each record opens edit.php?id=<id>
  - The id is validated as a positive integer, then the record is retrieved with a
    prepared SELECT statement
  - Invalid or nonexistent ids show a message and return to the records page
  - The form is pre-filled with the current values; the ID (primary key) is shown
    but cannot be edited
  - Submitted using POST; all fields are validated again on the server
    (same rules as create.php)
  - Saved with a prepared UPDATE statement using WHERE id = :id
  - Duplicate student number / email detection
  - Success message after saving; the records page shows the updated values
  - Clear error messages if validation or the update fails
  - Cancel button returns to the records page without saving

DELETE (delete.php)
  - Delete button on each record inside an HTML form that uses the POST method
  - A confirmation dialog appears first; choosing Cancel deletes nothing
  - Requests that are not POST are rejected (typing delete.php in the address bar
    does nothing)
  - The id is validated and checked to confirm the record exists
  - Deleted with a prepared DELETE statement using WHERE id = :id
  - Success message after deletion; the records page shows the latest data
  - A suitable message is shown for an invalid id or a record that no longer exists

SETUP INSTRUCTIONS (XAMPP)
--------------------------
1. Install and open XAMPP. Start Apache and MySQL.
2. Copy the project folder into  C:\xampp\htdocs\  (htdocs\student-management).
3. Open http://localhost/phpmyadmin
4. Click "Import", choose  database/project.sql , then click "Go".
   This creates the database student_management, the students table and 5 sample records.
   (Importing again resets the table to the 5 sample records.)
5. Check db.php. The default XAMPP user is root with an empty password.
   The port is set to 3306. If your MySQL runs on a different port
   (see the XAMPP Control Panel), change DB_PORT in db.php.
6. Visit  http://localhost/student-management/

HOW TO RUN AND USE THE APPLICATION
----------------------------------
- Student records (index.php)  : view all students
- Add a student (create.php)   : fill in the form and click "Save student"
- Edit                         : click "Edit" beside a student, change the values,
                                 then click "Update student" (or "Cancel")
- Delete                       : click "Delete" beside a student and confirm in the
                                 dialog that appears

NOTE: Bootstrap loads from a CDN, so an internet connection is needed for Bootstrap styling.

FILE STRUCTURE
--------------
student-management/
  index.php            READ: display saved records, with Edit and Delete buttons
  create.php           CREATE: form, validation, insertion
  edit.php             UPDATE: retrieve a record, pre-filled form, validation, update
  delete.php           DELETE: process a confirmed POST deletion
  db.php               PDO connection + e() escape helper
  includes/header.php  shared header / navigation
  includes/footer.php  shared footer
  assets/css/style.css custom CSS
  database/project.sql table structure + sample data
  README.txt

TABLE STRUCTURE (students)
--------------------------
id (PK, auto-increment), student_number (unique), first_name, last_name,
email (unique), birthdate, course, year_level, address (nullable in the database,
required by the forms), status, created_at (timestamp)

The table structure is unchanged from Laboratory 1.

HOW THE APPLICATION IDENTIFIES THE SELECTED RECORD AND USES PREPARED STATEMENTS
-------------------------------------------------------------------------------
Every record is identified by its primary key, "id".

- For UPDATE, the Edit link passes the id in the URL (edit.php?id=3). The edit form
  also keeps it in a hidden field so it is sent again when the form is submitted.
- For DELETE, the Delete button submits a form by POST with the id in a hidden field.

On the server, the id is never trusted. It is validated as a positive integer
(filter_var with FILTER_VALIDATE_INT), and then a prepared SELECT confirms that a
record with that id exists. The UPDATE and DELETE statements both use
"WHERE id = :id", so only the selected record can be changed or removed.

All SELECT, INSERT, UPDATE and DELETE queries that use user-provided values are
PDO prepared statements with bound named parameters (for example :id, :fn, :email).
User input is never concatenated into the SQL, which prevents SQL injection.
Output is escaped with htmlspecialchars() through the e() helper to prevent XSS,
and deletion is only accepted through POST after a confirmation prompt.

TESTING CHECKLIST
-----------------
[x] All CREATE and READ features from Laboratory 1 still work
[x] Each record has an Edit action that opens the correct record
[x] The edit form is pre-filled with the selected record values
[x] Submitting valid changes updates only the selected record
[x] Missing or invalid values are rejected with clear feedback
[x] An invalid or nonexistent id is handled safely
[x] Each record has a Delete action
[x] The application asks for confirmation before deletion
[x] Canceling confirmation does not delete the record
[x] Confirming deletion removes only the selected record
[x] UPDATE and DELETE use prepared statements and appropriate POST handling
[x] Opening delete.php directly (GET request) does not delete anything
[x] The records page reflects the latest database contents
[x] The application remains usable on desktop and mobile

SCOPE: Laboratory 2 implements UPDATE and DELETE and integrates all four CRUD
       operations. Authentication, pagination, search and soft deletion are not
       included, as they are outside the scope of this laboratory.