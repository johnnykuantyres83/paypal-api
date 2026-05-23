<?php

class Logger
{
    protected $logFile;

    public function __construct($logFile)
    {
        $this->logFile = $logFile;
        $dir = dirname($logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    public function debug($message, array $context = array())
    {
        $this->write('DEBUG', $message, $context);
    }

    public function info($message, array $context = array())
    {
        $this->write('INFO', $message, $context);
    }

    public function warning($message, array $context = array())
    {
        $this->write('WARN', $message, $context);
    }

    public function error($message, array $context = array())
    {
        $this->write('ERROR', $message, $context);
    }

    protected function write($level, $message, array $context)
    {
        $line = '[' . date('Y-m-d H:i:s') . '] [' . $level . '] ' . $message;
        if (!empty($context)) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_SLASHES);
        }
        $line .= PHP_EOL;
        @file_put_contents($this->logFile, $line, FILE_APPEND | LOCK_EX);
    }
}

