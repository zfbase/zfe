<?php

/*
 * ZFE – платформа для построения редакторских интерфейсов.
 */

/**
 * Абстрактный помощник отправки сформированного файла.
 */
abstract class ZFE_Controller_Action_Helper_AbstractSend extends Zend_Controller_Action_Helper_Abstract
{
    /**
     * Обработать последнюю ошибку PHP перед отправкой файла.
     *
     * error_get_last() помнит любую ошибку запроса, в том числе скрытую через error_reporting или @,
     * и файлу она обычно не мешает, поэтому отправка продолжается, а ошибка пишется в лог.
     * При включенном display_errors текст ошибки мог попасть в вывод и испортить файл,
     * поэтому вместо файла показывается ошибка.
     */
    protected function handleLastError(): void
    {
        $err = error_get_last();
        if (!$err) {
            return;
        }

        if (filter_var(ini_get('display_errors'), FILTER_VALIDATE_BOOLEAN)) {
            Zend_Debug::dump($err);
            exit();
        }

        error_log(sprintf('Ошибка перед отправкой файла: %s in %s:%d', $err['message'], $err['file'], $err['line']));
    }
}
