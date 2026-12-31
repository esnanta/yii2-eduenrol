<?php

namespace common\commands;

use Symfony\Component\Mailer\Exception\ExceptionInterface as MailerException;
use trntv\bus\interfaces\SelfHandlingCommand;
use Yii;
use yii\base\BaseObject;
use yii\base\ErrorException;
use yii\base\InvalidConfigException;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
class SendEmailCommand extends BaseObject implements SelfHandlingCommand
{
    /**
     * @var mixed
     */
    public $from;
    /**
     * @var mixed
     */
    public $to;
    /**
     * @var string
     */
    public $subject;
    /**
     * @var string
     */
    public $view;
    /**
     * @var array
     */
    public $params;
    /**
     * @var string
     */
    public $body;
    /**
     * @var bool
     */
    public $html = true;

    /**
     * Command init
     */
    public function init()
    {
        $this->from = $this->from ?: \Yii::$app->params['robotEmail'];
    }

    /**
     * @param \common\commands\SendEmailCommand $command
     * @return bool
     */
    public function handle($command)
    {
        try {
            $mailer = Yii::$app->mailer;
            if (!$command->body) {
                $message = $mailer->compose($command->view, $command->params);
            } else {
                $message = $mailer->compose();
                if ($command->isHtml()) {
                    $message->setHtmlBody($command->body);
                } else {
                    $message->setTextBody($command->body);
                }
            }

            $message->setFrom($command->from);
            $message->setTo($command->to ?: Yii::$app->params['robotEmail']);
            $message->setSubject($command->subject);

            return $mailer->send($message);
        } catch (MailerException | InvalidConfigException | ErrorException $exception) {
            Yii::warning('Email delivery failed (' . $exception::class . ').', __METHOD__);

            return false;
        }
    }

    /**
     * @return bool
     */
    public function isHtml()
    {
        return (bool)$this->html;
    }
}
