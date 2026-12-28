<?php

namespace ErrorHeroModule\Spec\Handler\Formatter;

use ErrorHeroModule\Controller\ErrorPreviewController;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\MvcEvent;
use Laminas\EventManager\EventManager;
use Laminas\Mvc\Controller\AbstractController;
use Laminas\Http\PhpEnvironment\Request;
use Laminas\Http\PhpEnvironment\Response;
use Laminas\Mvc\DispatchListener;
use Laminas\Mvc\Application;
use DateTime;
use ErrorHeroModule\Handler\Formatter\Json;

describe('Json', function (): void {

    describe('->format()', function (): void {

        it('format json', function (): void {

            $event = [
              'timestamp' => DateTime::__set_state([
                 'date' => '2016-12-30 00:42:49.558706',
                 'timezone_type' => 3,
                 'timezone' => 'Asia/Jakarta',
              ]),
              'priority' => 3,
              'priorityName' => 'ERR',
              'message' => '1: a sample exception preview',
              'extra' => [
                    'url' => 'http://localhost/error-preview?foo=bar&page=1',
                    'file' => '/path/to/app/vendor/samsonasik/error-hero-module/src/Controller/ErrorPreviewController.php',
                    'line' => 11,
                    'error_type' => 'Exception',
                    'trace' => '#0 /path/to/app/vendor/laminas/laminas-mvc/src/Controller/AbstractActionController.php(78): ' . ErrorPreviewController::class . '->exceptionAction()
                                #1 /path/to/app/vendor/laminas/laminas-eventmanager/src/EventManager.php(322): ' . AbstractActionController::class . '->onDispatch(Object(' . MvcEvent::class . '))
                                #2 /path/to/app/vendor/laminas/laminas-eventmanager/src/EventManager.php(179): ' . EventManager::class . '->triggerListeners(Object(' . MvcEvent::class . '), Object(Closure))
                                #3 /path/to/app/vendor/laminas/laminas-mvc/src/Controller/AbstractController.php(105): ' . EventManager::class . '->triggerEventUntil(Object(Closure), Object(' . MvcEvent::class . '))
                                #4 /path/to/app/vendor/laminas/laminas-mvc/src/DispatchListener.php(119): ' . AbstractController::class . '->dispatch(Object(' . Request::class . '), Object(' . Response::class . '))
                                #5 /path/to/app/vendor/laminas/laminas-eventmanager/src/EventManager.php(322): ' . DispatchListener::class . '->onDispatch(Object(' . MvcEvent::class . '))
                                #6 /path/to/app/vendor/laminas/laminas-eventmanager/src/EventManager.php(179): ' . EventManager::class . '->triggerListeners(Object(' . MvcEvent::class . '), Object(Closure))
                                #7 /path/to/app/vendor/laminas/laminas-mvc/src/Application.php(332): ' . EventManager::class . '->triggerEventUntil(Object(Closure), Object(' . MvcEvent::class . '))
                                #8 /path/to/app/public/index.php(40): ' . Application::class . '->run()
                                #9 {main}',
                    'request_data' => [
                      'request_method' => 'GET',
                      'query_data' => [
                        'foo' => 'bar',
                        'page' => '1',
                      ],
                      'body_data' => [],
                      'raw_data' => '',
                      'files_data' => [],
                      'cookie_data' => [],
                      'ip_address'  => '10.1.1.1',
                    ],
                ],
            ];

            expect('json_encode')->toBeCalled();
            $actualOld = (new Json())->format($event);

            // idempotent format call will use old timestamp
            $event['timestamp'] = DateTime::__set_state([
                'date' => '2016-12-30 00:42:55.558706',
                'timezone_type' => 3,
                'timezone' => 'Asia/Jakarta',
            ]);

            $actualNew = (new Json())->format($event);
            expect($actualNew)->toBe($actualOld);

        });

    });

});
