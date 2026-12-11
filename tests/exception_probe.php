<?php

require dirname(__DIR__) . '/config/constants.php';
require dirname(__DIR__) . '/vendor/autoload.php';
ErrorHandler::register();
throw new RuntimeException('private exception probe marker');
