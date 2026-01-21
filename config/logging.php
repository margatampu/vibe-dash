<?php

use Carbon\Carbon;
use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Level;
use Monolog\Processor\PsrLogMessageProcessor;

$debugStreamHandler = null;
$infoStreamHandler = null;
$noticeStreamHandler = null;

try {
    $date = Carbon::now()->toDateString();
    $debugStreamHandler = new StreamHandler(storage_path('logs/debug-'.$date.'.log'));
    $infoStreamHandler = new StreamHandler(storage_path('logs/info-'.$date.'.log'));
    $noticeStreamHandler = new StreamHandler(storage_path('logs/notice-'.$date.'.log'));
} catch (Exception $e) {
    //
}

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that is utilized to write
    | messages to your logs. The value provided here should match one of
    | the channels present in the list of "channels" configured below.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | This option controls the log channel that should be used to log warnings
    | regarding deprecated PHP and library features. This allows you to get
    | your application ready for upcoming major versions of dependencies.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Laravel
    | utilizes the Monolog PHP logging library, which includes a variety
    | of powerful log handlers and formatters that you're free to use.
    |
    | Available drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog", "custom", "stack"
    |
    */

    'channels' => [

        'stack' => [
            'driver' => 'stack',
            'channels' => explode(',', env('LOG_STACK', 'single')),
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => env('LOG_DAILY_DAYS', 14),
            'replace_placeholders' => true,
        ],

        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => env('LOG_SLACK_USERNAME', 'Laravel Log'),
            'emoji' => env('LOG_SLACK_EMOJI', ':boom:'),
            'level' => env('LOG_SLACK_LEVEL', 'critical'),
            'replace_placeholders' => true,
        ],

        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://'.env('PAPERTRAIL_URL').':'.env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'handler_with' => [
                'stream' => 'php://stderr',
            ],
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => env('LOG_SYSLOG_FACILITY', LOG_USER),
            'replace_placeholders' => true,
        ],

        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

        'debug' => [
            'driver' => 'monolog',
            'handler' => Monolog\Handler\FilterHandler::class,
            'replace_placeholders' => true,
            'handler_with' => [
                'handler' => $debugStreamHandler,
                'minLevelOrList' => [Level::Debug],
            ],
        ],

        'info' => [
            'driver' => 'monolog',
            'handler' => Monolog\Handler\FilterHandler::class,
            'replace_placeholders' => true,
            'handler_with' => [
                'handler' => $infoStreamHandler,
                'minLevelOrList' => [Level::Info],
            ],
        ],

        'notice' => [
            'driver' => 'monolog',
            'handler' => Monolog\Handler\FilterHandler::class,
            'replace_placeholders' => true,
            'handler_with' => [
                'handler' => $noticeStreamHandler,
                'minLevelOrList' => [Level::Notice],
            ],
        ],

        // 'teams' => [
        //     'driver' => 'custom',
        //     'via' => MargaTampu\LaravelTeamsLogging\LoggerChannel::class,
        //     'level' => 'critical',
        //     'url' => env('LOG_TEAMS_INCOMING_WEBHOOK_URL'),
        //     'style' => 'simple',    // Available style is 'simple' or 'card', default is 'simple'
        //     'name' => env('LOG_TEAMS_USERNAME', 'Laravel Log'),
        // ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Note: Log Level
    |--------------------------------------------------------------------------
    |
    | Log level available from higher to lower
    | emergency => Critical system failure
    | alert =>
    | critical => Major component failure
    | error => Runtime issue
    | warning => Non-critical issues
    | notice => Significant events
    | info => General information
    | debug => Detailed diagnostics
    |
    | e.g.: "debug", "info", "notice", "warning", "error", "critical", "alert", "emergency"
    |
    | Log will separate into 5 different logs
    | Use: LOG_STACK="daily,debug,info,notice"
    |      LOG_LEVEL=warning
    | 1. debug (detailed diagnostics) keep in laravel log (default) including all level of log
    | 2. info (general information) keep in separated info log
    | 3. notice (significant events) keep in separated notice log
    | 4. warning (non-critical issues), error (runtime issue), critical (major component failure), alert and emergency (critical system failure) keep in laravel log
    | 5. emergency (critical system failure) keep in laravel.log (default by laravel)
    |
    | Other additions/options to current log configuration, Log will separate into 6 different logs
    | Use: LOG_STACK="daily,debug,info,notice,slack,teams"
    |      LOG_LEVEL=warning
    | 1. debug (detailed diagnostics) keep in laravel log (default) including all level of log
    | 2. info (general information) keep in separated info log
    | 3. notice (significant events) keep in separated notice log
    | 4. warning (non-critical issues), error (runtime issue), critical (major component failure), alert and emergency (critical system failure) keep in laravel log and sent to slack also
    | 5. critical (major component failure), alert and emergency (critical system failure) keep in laravel log and sent to ms-teams
    | 6. emergency (critical system failure) keep in laravel.log (default by laravel)
     */

];
