#! /usr/bin/env php
<?php

/**
 * mail.php
 * @Auteur: Christophe Dufour
 * 
 * Mail permet l'envoi d'un email simple et rapide en ligne de commande
 */

use ChrisDfr\Mail\Mail;

/**
 * Afficher une erreur et quitter
 *  
 * @return never
 */
function exceptionHandler(Throwable $exception): never
{
    fwrite(STDERR, basename(__FILE__) . ": " . $exception->getMessage() . PHP_EOL);
    fwrite(STDERR, "Saisissez « mail.php --help » pour plus d'informations." . PHP_EOL);
    exit(1);
}

// Est-on bien en mode console ?
if(php_sapi_name() !== "cli") {
    fwrite(STDERR, basename(__FILE__) . ": Ce script ne peut être utilisé qu'en ligne de commande." . PHP_EOL);
    exit(1);
}

// Autoload de Composer
require __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, "/vendor/autoload.php");

set_exception_handler("exceptionHandler");

$mail = new Mail(__DIR__);
$mail->run();

// Fin du script
exit(0);
