<?php

namespace tests\frontend\_pages;

use tests\frontend\AcceptanceTester;
use tests\frontend\FunctionalTester;
use yii\helpers\Url;

/**
 * Represents signup page
 */
class SignupPage
{
    /** @var string */
    public $route = '/user/sign-in/signup';
    /** @var AcceptanceTester|FunctionalTester */
    protected $actor;

    /**
     * LoginPage constructor.
     * @param $actor
     */
    public function __construct($actor)
    {
        $this->actor = $actor;
        if ($actor instanceof FunctionalTester) {
            $actor->amOnRoute($this->route);
        } else {
            $actor->amOnPage(Url::to($this->route));
        }
    }

    /**
     * @param $actor
     * @return SignupPage
     */
    public static function openBy($actor)
    {
        return new self($actor);
    }

    /**
     * @param array $signupData
     */
    public function submit(array $signupData)
    {
        foreach ($signupData as $field => $value) {
            $inputType = $field === 'body' ? 'textarea' : 'input';
            $this->actor->fillField($inputType . '[name="SignupForm[' . $field . ']"]', $value);
        }
        $this->actor->click('signup-button');
    }
}
