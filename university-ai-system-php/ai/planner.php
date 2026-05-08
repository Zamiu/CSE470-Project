<?php
// Mock AI Planner Logic
function generateStudyPlan($student_id, $courses) {
    // In a real scenario, this would call OpenAI or Gemini API
    // e.g. using curl or an API client
    
    $plan = "Based on your enrolled courses:\n";
    foreach($courses as $course) {
        $plan .= "- " . $course['title'] . ": Study 2 hours on Mon/Wed\n";
    }
    $plan .= "\nRemember to take breaks! This is an AI generated schedule.";
    
    return $plan;
}
?>
