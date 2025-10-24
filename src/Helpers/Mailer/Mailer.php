<?php

namespace App\Helpers\Mailer;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use App\Core\Config;

class Mailer
{
    protected $mailer;
    protected $config;
    protected $errors = [];

    public function __construct()
    {
        $this->config = Config::getInstance();
        $this->initialize();
    }

    protected function initialize()
    {
        $this->mailer = new PHPMailer(true);

        // Server settings
        $this->mailer->SMTPDebug = $this->config->env('APP_DEBUG') ? 2 : 0; // Enable verbose debug output
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->config->env('MAIL_HOST', 'smtp.mailtrap.io');
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $this->config->env('MAIL_USERNAME');
        $this->mailer->Password = $this->config->env('MAIL_PASSWORD');
        $this->mailer->SMTPSecure = $this->config->env('MAIL_ENCRYPTION', 'tls');
        $this->mailer->Port = $this->config->env('MAIL_PORT', 587);
        $this->mailer->CharSet = 'UTF-8';

        // From email address and name
        $this->mailer->setFrom(
            $this->config->env('MAIL_FROM_ADDRESS', 'no-reply@example.com'),
            $this->config->env('MAIL_FROM_NAME', 'Your Application')
        );
    }

    /**
     * Set the email subject
     *
     * @param string $subject
     * @return $this
     */
    public function subject($subject)
    {
        $this->mailer->Subject = $subject;
        return $this;
    }

    /**
     * Set the email body
     *
     * @param string $body
     * @param bool $isHtml
     * @return $this
     */
    public function body($body, $isHtml = true)
    {
        if ($isHtml) {
            $this->mailer->isHTML(true);
            $this->mailer->Body = $body;
            // For clients that don't support HTML
            $this->mailer->AltBody = strip_tags($body);
        } else {
            $this->mailer->isHTML(false);
            $this->mailer->Body = $body;
        }
        return $this;
    }

    /**
     * Add a recipient
     *
     * @param string $email
     * @param string $name
     * @return $this
     */
    public function to($email, $name = '')
    {
        $this->mailer->addAddress($email, $name);
        return $this;
    }

    /**
     * Add a CC recipient
     *
     * @param string $email
     * @param string $name
     * @return $this
     */
    public function cc($email, $name = '')
    {
        $this->mailer->addCC($email, $name);
        return $this;
    }

    /**
     * Add a BCC recipient
     *
     * @param string $email
     * @param string $name
     * @return $this
     */
    public function bcc($email, $name = '')
    {
        $this->mailer->addBCC($email, $name);
        return $this;
    }

    /**
     * Add an attachment
     *
     * @param string $path
     * @param string $name
     * @return $this
     */
    public function attach($path, $name = '')
    {
        $this->mailer->addAttachment($path, $name);
        return $this;
    }

    /**
     * Send the email
     *
     * @return bool
     */
    public function send()
    {
        try {
            $this->mailer->send();
            return true;
        } catch (PHPMailerException $e) {
            $this->errors[] = $e->getMessage();
            error_log('Mailer Error: ' . $e->getMessage());
            return false;
        } catch (\Exception $e) {
            $this->errors[] = 'An error occurred while sending the email.';
            error_log('Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the last error message
     *
     * @return string
     */
    public function getError()
    {
        return end($this->errors) ?: '';
    }

    /**
     * Get all error messages
     *
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Create a new mailer instance
     *
     * @return static
     */
    public static function create()
    {
        return new static();
    }
}
