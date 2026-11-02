<?php

/*
 * ZFE – платформа для построения редакторских интерфейсов.
 */

use PHPUnit\Framework\TestCase;

class ZFE_Controller_Action_Helper_AbstractSendTest extends TestCase
{
    /** @var string */
    private $logPath;

    /** @var string|false */
    private $errorLog;

    /** @var string|false */
    private $displayErrors;

    protected function setUp(): void
    {
        $this->logPath = tempnam(sys_get_temp_dir(), 'zfe');
        $this->errorLog = ini_set('error_log', $this->logPath);
        $this->displayErrors = ini_set('display_errors', '0');
        error_clear_last();
    }

    protected function tearDown(): void
    {
        ini_set('error_log', (string) $this->errorLog);
        ini_set('display_errors', (string) $this->displayErrors);
        error_clear_last();
        unlink($this->logPath);
    }

    public function testErrorIsLoggedAndDoesNotStopSending()
    {
        @trigger_error('Устаревший вызов', E_USER_DEPRECATED);
        $this->assertNotNull(error_get_last());

        $this->handleLastError();

        // Выполнение дошло до этой строки, значит отправка файла не прервана
        $this->assertStringContainsString('Устаревший вызов', file_get_contents($this->logPath));
    }

    public function testNothingIsLoggedWithoutError()
    {
        $this->handleLastError();

        $this->assertSame('', file_get_contents($this->logPath));
    }

    private function handleLastError()
    {
        $helper = new class extends ZFE_Controller_Action_Helper_AbstractSend {
            public function run()
            {
                $this->handleLastError();
            }
        };
        $helper->run();
    }
}
