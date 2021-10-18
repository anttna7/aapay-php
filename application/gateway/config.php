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

    'log'                    => [
        // 日志记录方式，内置 file socket 支持扩展
        'type'  => 'File',
        // 日志必须要设置文件大小，否则会以2M分页，非常麻烦。这里设为20G
        'file_size' => 1024 * 1024 * 1024 * 20,
        // 日志保存目录 默认在runtime下
        'path'  => LOG_PATH.'gateway/',    
        // 日志记录级别
        'level' => ['error', 'debug', 'sql', 'alert'],
        // 分离设置不起作用，且不能和level一起使用
        'apart_level' => ['error', 'debug', 'alert'], 
    ],

];
