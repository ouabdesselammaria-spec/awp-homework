# Advanced Web Programming - Homework
**Student Name:** Maria (مارية)

## Tutorial 3 (AJAX) - Exercise 7

### 1. Proposed Use Case & Benefit
- **Use Case:** Auto-save Attendance & Participation via AJAX. Whenever the professor checks or unchecks the "Present" or "Participated" checkbox for a student on the session page, an asynchronous POST request is sent to the server (`update_attendance.php`) to update the database immediately without reloading the page.
- **Benefit to the User:** Provides a fast, seamless user experience without interrupting the professor's workflow with page reloads or manual "Save" button clicks, and prevents accidental data loss if the browser closes or loses connection.

### 2. jQuery Code
See `ajax_autosave.js` for the complete jQuery implementation.
