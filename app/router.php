<?php declare(strict_types=1);
// Development entry point only; production uses deployment/public_html/index.php.
require_once __DIR__.'/RequestGate.php';
\Amadablam\RequestGate::dispatch();
