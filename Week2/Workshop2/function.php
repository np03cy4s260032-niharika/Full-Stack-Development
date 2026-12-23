<?php

// Function 1: Format course duration
function formatDuration($weeks) {

    $weeks = (int)$weeks;

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}


// Function 2: Filter courses using array_filter()
function getCoursesByLevel($courses, $level) {

    return array_filter($courses, function($course) use ($level) {

        return $course["category"]["Level"] === $level;

    });

}


// Function 3: Get course summaries using array_map()
function getCourseSummaries($courses) {

    return array_map(function($course) {

        return $course["title"] . " (" .
               formatDuration($course["category"]["Length"]) . ")";

    }, $courses);

}


// Function 4: Calculate total weeks using array_reduce()
function getTotalWeeks($courses) {

    return array_reduce($courses, function($total, $course) {

        return $total + (int)$course["category"]["Length"];

    }, 0);

}

?>
