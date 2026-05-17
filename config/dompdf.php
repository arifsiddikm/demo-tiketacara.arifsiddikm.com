<?php
// config/dompdf.php
return [
    'show_warnings'   => false,
    'orientation'     => 'portrait',
    'defines'         => [
        'DOMPDF_ENABLE_REMOTE'      => true,  // ← allow external images (QR API)
        'DOMPDF_ENABLE_HTML5PARSER' => true,
        'DOMPDF_ENABLE_CSS_FLOAT'   => true,
        'DOMPDF_DPI'                => 150,
        'DOMPDF_CHROOT'             => realpath(base_path()),
        'DOMPDF_TEMP_DIR'           => sys_get_temp_dir(),
        'DOMPDF_DEFAULT_PAPER_SIZE' => 'a4',
        'DOMPDF_DEFAULT_MEDIA_TYPE' => 'print',
    ],
    'options' => [
        'isRemoteEnabled'  => true,
        'isHtml5ParserEnabled' => true,
        'isCssFloatEnabled'   => true,
        'defaultPaperSize'    => 'a4',
        'defaultFont'         => 'DejaVu Sans',
        'dpi'                 => 150,
        'debugPng'            => false,
        'debugKeepTemp'       => false,
        'debugLayout'         => false,
        'debugLayoutLines'    => false,
        'debugLayoutBlocks'   => false,
        'debugLayoutInline'   => false,
        'debugLayoutPaddingBox' => false,
        'font_cache'          => storage_path('fonts/'),
        'chroot'              => realpath(base_path()),
        'allowed_protocols'   => ['https://', 'http://', 'file://'],
        'artifactPathValidation' => false,
    ],
];
