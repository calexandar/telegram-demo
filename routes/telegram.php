<?php
/** @var SergiX44\Nutgram\Nutgram $bot */

use SergiX44\Nutgram\Nutgram;

/*
|--------------------------------------------------------------------------
| Nutgram Handlers
|--------------------------------------------------------------------------
|
| Here is where you can register telegram handlers for Nutgram. These
| handlers are loaded by the NutgramServiceProvider. Enjoy!
|
*/

$bot->onCommand('start', function (Nutgram $bot) {
    $bot->sendMessage('Welcome! 👋');
})->description('Welcome message');

$bot->onCommand('help', function (Nutgram $bot) {
    $bot->sendMessage('Available commands: /start, /help, /refund');
})->description('Show available commands');

$bot->onCommand('refund {email}', function (Nutgram $bot, string $email) {
    $bot->sendMessage("Processing refund for: {$email}");
})->description('Process refund for email');
