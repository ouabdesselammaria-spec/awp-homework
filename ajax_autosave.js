$(document).ready(function() {
    $('.present-checkbox, .participated-checkbox').change(function() {
        var row = $(this).closest('tr');
        var studentId = row.data('student-id');
        var isPresent = row.find('.present-checkbox').is(':checked') ? 1 : 0;
        var isParticipated = row.find('.participated-checkbox').is(':checked') ? 1 : 0;

        $.ajax({
            url: 'update_attendance.php',
            type: 'POST',
            data: {
                student_id: studentId,
                present: isPresent,
                participated: isParticipated
            },
            success: function(response) {
                $('#save-status').text('Attendance updated automatically!').fadeIn().delay(2000).fadeOut();
            },
            error: function() {
                alert('Error saving attendance data.');
            }
        });
    });
});
