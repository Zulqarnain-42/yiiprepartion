<?php

class EmailHelper
{
    /**
     * Sends an email using YiiMail
     *
     * @param string $to Receiver email
     * @param string $subject Subject of the email
     * @param string $view View file name inside views/mail (without .php)
     * @param array $data Data to pass to the view
     * @param string $from Sender email (optional)
     * @return bool Whether the email was sent successfully
     */
    public static function sendEmail($to, $subject, $view, $data = [], $from = 'no-reply@example.com')
    {

        Yii::import('ext.yii-mail.YiiMailMessage');

        $message = new YiiMailMessage();
        $message->setSubject($subject);
        $message->view = $view;                    // ✅ Set view first
        $message->setBody($data, 'text/html');    // ✅ Then set body (data to be passed into view)
        $message->addTo($to);
        $message->from = $from;

        try {
            return Yii::app()->mail->send($message);
        } catch (Exception $e) {
            Yii::log("Email send failed: " . $e->getMessage(), CLogger::LEVEL_ERROR);
            return false;
        }
    }
}
