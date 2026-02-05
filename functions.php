<?php

function calculateAverage($grades) {
    $sum = 0;
    foreach ($grades as $grade) {
        $sum += $grade;
    }
    return $sum / count($grades);
}

function getPerformance($average) {
    if ($average < 10) {
        return "Fail";
    } elseif ($average < 15) {
        return "Good Performance";
    } elseif ($average < 18) {
        return "Very Good Performance";
    } else {
        return "Excellent Performance";
    }
}

function getResultMessage($average) {
    if ($average >= 10) {
        return "The student has passed successfully.";
    } else {
        return "The student has failed.";
    }
}
?>
