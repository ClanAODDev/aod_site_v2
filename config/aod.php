<?php

return [

    'intro_video_id' => env('INTRO_VIDEO_ID', 'lJxoKZgCmvc'),
    'hero_video_id' => env('HERO_VIDEO_ID', 'fEVGn3eRABI'),
    'foundations_era_video_id' => env('HISTORY_FOUNDATIONS_ERA_VIDEO_ID', 'KN6yvG9aJsg'),
    'modern_era_video_id' => env('HISTORY_MODERN_ERA_VIDEO_ID', 'XHgfL_Av_r4'),

    /**
     * Seasonal touches, by month-day (a range may wrap the new year). Effects:
     * snow, embers (particles over the hero) and hat (a Santa hat on the hero's mark).
     */
    'seasons' => [
        ['id' => 'winter', 'start' => '11-28', 'end' => '01-05', 'effects' => ['snow', 'hat']],
        ['id' => 'halloween', 'start' => '10-20', 'end' => '10-31', 'effects' => ['embers']],
    ],
];
