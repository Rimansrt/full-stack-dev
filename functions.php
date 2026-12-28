
<?php

// Format course duration
function formatDuration($weeks) {

    return $weeks == 1 ? "1 week" : $weeks . " weeks";

}


// Calculate total duration of all courses
function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        function ($total, $course) {

            return $total + (int)$course['DurationWeeks'];

        },
        0
    );

}


// Get course summaries
function getCourseSummaries($courses) {

    return array_map(
        function ($course) {

            return $course['CourseName'] .
                   ' (' .
                   formatDuration($course['DurationWeeks']) .
                   ')';

        },
        $courses
    );

}


// Get courses by level is no longer included because
// your current Courses table does not have a CourseLevel column.

?>
    