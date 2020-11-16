<?php
return [

    // 应用调试模式
    'app_debug'              => false,
    // 应用Trace
    'app_trace'              => false,

    'view_replace_str'       => [
        '_PUBLICSTATIC_'=>'/static/common',
        '_STATIC_'=>'/static/gateway',
    ],

    'log'   => [
        // 日志记录方式，支持 file socket
        'type' => 'File',
        //日志保存目录
        'path' => LOG_PATH.'gateway',
        //单个日志文件的大小限制，超过后会自动记录到第二个文件
        'file_size'     =>2097152,
        //日志的时间格式，默认是` c `
        'time_format'   =>'c',
        'apart_level'   =>  ['error','sql'],
    ],

];
