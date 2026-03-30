<?php
/*
Plugin Name: LearnPress Stats Dashboard
Description: Hiển thị thống kê LearnPress trong Dashboard và Shortcode
Version: 1.0
Author: Nam Nguyen
*/

if (!defined('ABSPATH')) {
    exit;
}

/*
------------------------------------
Lấy tổng số khóa học
------------------------------------
*/

function lp_get_total_courses(){

    $args = array(
        'post_type' => 'lp_course',
        'post_status' => 'publish',
        'posts_per_page' => -1
    );

    $courses = get_posts($args);

    return count($courses);
}

/*
------------------------------------
Lấy tổng số học viên
------------------------------------
*/

function lp_get_total_students(){

    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $total = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_id)
        FROM $table
        WHERE item_type = 'lp_course'
    ");

    return $total;
}

/*
------------------------------------
Lấy số khóa học hoàn thành
------------------------------------
*/

function lp_get_completed_courses(){

    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $total = $wpdb->get_var("
        SELECT COUNT(*)
        FROM $table
        WHERE item_type = 'lp_course'
        AND status = 'completed'
    ");

    return $total;
}

/*
------------------------------------
Hiển thị Dashboard Widget
------------------------------------
*/

function lp_stats_dashboard_widget(){

    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Statistics',
        'lp_stats_dashboard_content'
    );

}

add_action('wp_dashboard_setup', 'lp_stats_dashboard_widget');


/*
------------------------------------
Nội dung Dashboard Widget
------------------------------------
*/

function lp_stats_dashboard_content(){

    $courses = lp_get_total_courses();
    $students = lp_get_total_students();
    $completed = lp_get_completed_courses();

    echo "<ul>";
    echo "<li><strong>Total Courses:</strong> $courses</li>";
    echo "<li><strong>Total Students:</strong> $students</li>";
    echo "<li><strong>Completed Courses:</strong> $completed</li>";
    echo "</ul>";

}

/*
------------------------------------
Shortcode hiển thị thống kê
------------------------------------
*/

function lp_total_stats_shortcode(){

    $courses = lp_get_total_courses();
    $students = lp_get_total_students();
    $completed = lp_get_completed_courses();

    $output = "<div class='lp-stats'>";
    $output .= "<h3>LearnPress Statistics</h3>";
    $output .= "<p>Total Courses: $courses</p>";
    $output .= "<p>Total Students: $students</p>";
    $output .= "<p>Completed Courses: $completed</p>";
    $output .= "</div>";

    return $output;
}

add_shortcode('lp_total_stats','lp_total_stats_shortcode');