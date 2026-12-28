<?php declare(strict_types=1);
// Copy to amhl-private/deployment.php, outside public_html, during staging setup.
return [
 'configured'=>false,
 'indexingApproved'=>false, // Leave false until public launch is explicitly approved.
 'allowedHosts'=>['amadablamhydro.com.np','www.amadablamhydro.com.np'],
 'cmsRoot'=>__DIR__.'/cms',
 'storageRoot'=>__DIR__.'/storage',
];
