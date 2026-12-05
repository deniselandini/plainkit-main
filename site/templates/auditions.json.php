<?php
$headerImg    = $page->header_image()->toFile();
$downloadFile = $page->download_file()->toFile();

$auditionDates = $page->auditions_list()->toStructure()->map(function ($item) {
    $fullLabel = $item->audition_date()->toDate('d.m.y') . ', ' . $item->audition_place()->value();
    return [
        'value' => $fullLabel,
        'label' => $fullLabel,
    ];
})->values();

$experiences = $page->experiences_list()->toStructure()->map(function ($item) {
    return [
        'id' => $item->experience_id()->value(),
        'value' => $item->experience_name()->value(),
    ];
})->values();

$hearAboutUs = $page->hear_about_us_list()->toStructure()->map(function ($item) {
    return [
        'id' => $item->option_id()->value(),
        'value' => $item->option_name()->value(),
    ];
})->values();

return [
    'header' => [
        'title' => $page->header_title()->value(),
        'intro' => $page->header_intro()->value(),
        'image' => $headerImg ? $headerImg->url() : null,
    ],
    'video_auditions_label' => $page->video_auditions_label()->value(),
    'live_auditions_label' => $page->live_auditions_label()->value(),
    'in_person_auditions_label' => $page->in_person_auditions_label()->value(),
    'auditions_list'      => $auditionDates,
    'image_upload_text'   => $page->image_upload_text()->value(),
    'experiences_list'    => $experiences,
    'hear_about_us_list'  => $hearAboutUs,
    'settings' => [
        'auditions_active'   => $page->auditions_active()->toBool(),
        'download_link_text' => $page->download_link_text()->value(),
        'download_file'      => $downloadFile ? $downloadFile->url() : null,
    ],
];