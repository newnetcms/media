<?php

return [
    /*
     * The disk where files should be uploaded.
     */
    'disk'  => env('MEDIA_DISK', 'public'),

    /*
     * The queue used to perform image conversions.
     * Leave empty to use the default queue driver.
     */
    'queue' => env('MEDIA_QUEUE'),

    /*
     * The fully qualified class name of the media model.
     */
    'model' => Newnet\Media\Models\Media::class,

    /*
     * The Guard for author of the media file.
     */
    'guard' => 'admin',

    /*
     * Default thumbsize conversion
     * Leave null if not create thumb conversion
     * thumbsize = [width, height]
     * thumbsize = null
     */
    'thumbsize' => [300, 300],

    'validatorImage' => 'max:100000',

    'messageMax' => 'Max upload 100MB',

    'itemOnPage' => 24,

    'type_search' => [
        'all' => 'All type',
        'video' => 'Video',
        'image' => 'Image',
        'audio' => 'Audio',
        'text' => 'File',
        'application' => 'Other'
    ],

    'imageproxy' => [
        'enable' => false,
        'server' => env('MEDIA_IMAGEPROXY_SERVER', 'https://img.cdn2n.net'),
        'quality' => 80,
    ],

    'enable_webp' => env('MEDIA_ENABLED_WEBP', true),

    /*
     * Decode rồi encode lại ảnh raster (png/jpg/jpeg/gif/webp/bmp) lúc upload để loại bỏ mọi
     * metadata (EXIF, JFIF comment, ICC, XMP...) — chặn payload giấu trong ảnh hợp lệ kiểu
     * polyglot/EXIF-XSS, kể cả biến thể chưa biết trước (không phải chặn theo signature).
     * Đánh đổi: mất metadata thật của ảnh (thiết bị chụp, khẩu độ, ngày giờ, GPS...) và tốn thêm
     * ~0.1-0.3s mỗi lần upload ảnh vài MB. Mặc định TẮT vì package này dùng chung cho nhiều
     * project (newnetcms/lib) — bật ảnh hưởng hiệu năng/metadata cho mọi nơi dùng chung là không
     * an toàn nếu không có xác nhận riêng; project nào cần thì tự bật qua .env.
     * Khi tắt, ảnh vẫn được quét signature script/exec phổ biến (rejectIfContainsPayload) như các
     * loại file khác — yếu hơn re-encode nhưng không tốn chi phí và không mất metadata.
     */
    'reencode_on_upload' => env('MEDIA_REENCODE_ON_UPLOAD', false),

    /*
     * Bỏ quét signature payload trên byte thô với file có phần mở rộng ảnh (trừ SVG),
     * khi MIME thực tế cũng là image/*. SVG luôn đi qua sanitizeSvg(). Mặc định false.
     * Bật tùy chọn này sẽ giảm khả năng phát hiện payload/polyglot trong file ảnh không re-encode.
     */
    'skip_image_payload_scan' => env('MEDIA_SKIP_IMAGE_PAYLOAD_SCAN', false),

    'accept_upload_extension' => [
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'heic', 'heif', 'svg',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'key', 'odt', 'ppt', 'pptx', 'pps', 'ppsx',
        'mp3', 'ogg', 'wav',
        'mp4', 'm4v', 'mpg', 'mov', 'vtt', 'avi', 'ogv', 'wmv', '3gp', '3g2',
        'xml', 'csv', 'txt', 'zip'
    ],

    'ignore_models' => [],

    'enable_cache' => env('MEDIA_ENABLE_CACHE', false),

    // bật/tắt CDN
    'use_cdn' => env('MEDIA_USE_CDN', false),

    // base url CDN
    'cdn_url' => env('MEDIA_CDN_URL', 'https://cdn2n.net'),
];
