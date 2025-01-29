<?php

declare(strict_types=1);

namespace App\Exceptions;

final class NotifierNotSendNotify extends Exception
{
    public $message = 'Ошибка отправки уведомления';
}
