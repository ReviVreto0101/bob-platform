<?php

namespace App\Helpers;

class MessageHelper
{
  protected static $messages = [
    'success' => 'Operation completed successfully!',
    'error' => 'Something went wrong, please try again.',
    'welcome' => 'Welcome, :name!',
  ];

  public static function notify($type, $message = null)
  {
    $msg = $message ?? (self::$messages[$type] ?? 'Message not defined.');
    return [
      [$type, $msg]
    ];
  }
}
