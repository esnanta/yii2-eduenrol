<?php

namespace tests\backend\functional;

use backend\modules\rbac\models\RbacAuthAssignment;
use common\models\project\Staff;
use common\models\User;
use common\models\UserToken;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use tests\common\_support\DisposableDatabase;
use Yii;
use yii\helpers\Url;

/**
 * Only administrators may reach the rbac module.
 */
class RbacAccessCest
{
    private const MANAGER_ID = 2;
    private const ADMINISTRATOR_ID = 1;

    private const INDEX_ROUTES = [
        '/rbac/rbac-auth-assignment/index',
        '/rbac/rbac-auth-item/index',
        '/rbac/rbac-auth-item-child/index',
        '/rbac/rbac-auth-rule/index',
    ];

    public function guestIsAskedToLogInBeforeManagingUsers(FunctionalTester $I): void
    {
        $I->amOnRoute('/user/index');
        $I->seeElement('#login-form');
        $I->dontSeeElement('.user-index');
    }

    public function managerCannotManageUserAccounts(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::MANAGER_ID);
        $I->amOnRoute('/timeline-event/index');
        $I->dontSeeElement('.main-sidebar a[href*="/user/index"]');

        $I->amOnRoute('/user/update', ['id' => self::ADMINISTRATOR_ID]);
        $I->seeResponseCodeIs(403);
    }

    public function inactiveAccountCannotLogInEvenWithBackendPermission(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $account = new User([
            'username' => 'inactive-backend',
            'email' => 'inactive-backend@example.test',
            'status' => User::STATUS_NOT_ACTIVE,
        ]);
        $account->setPassword('fixture-inactive-password');
        Assert::assertTrue($account->save());
        $account->afterSignup();
        $auth = Yii::$app->authManager;
        $auth->assign($auth->getPermission('loginToBackend'), $account->id);

        LoginPage::openBy($I)->login($account->username, 'fixture-inactive-password');
        $I->see('Incorrect username or password.', '.alert.alert-danger');
        $I->dontSeeLink('Logout');
    }

    public function administratorActivatesAPendingAccountWithTheDefaultRole(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/user/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $pending = new User([
            'username' => 'pending-activation',
            'email' => 'pending-activation@example.com',
            'status' => User::STATUS_NOT_ACTIVE,
        ]);
        $pending->setPassword('fixture-pending-password');
        Assert::assertTrue($pending->save(), implode(', ', $pending->getFirstErrors()));
        $pending->afterSignup();
        $token = UserToken::create($pending->id, UserToken::TYPE_ACTIVATION, 300);

        $auth = Yii::$app->getAuthManager();
        Assert::assertSame([User::ROLE_USER], array_keys($auth->getAssignments($pending->id)));
        $auth->revoke($auth->getRole(User::ROLE_USER), $pending->id);

        $I->sendAjaxPostRequest(Url::toRoute(['/user/update', 'id' => $pending->id]), [
            'UserForm' => [
                'username' => $pending->username,
                'email' => $pending->email,
                'status' => User::STATUS_ACTIVE,
                'roles' => '',
            ],
        ]);

        $I->seeRecord(User::class, ['id' => $pending->id, 'status' => User::STATUS_ACTIVE]);
        $I->dontSeeRecord(UserToken::class, ['token' => $token->token]);
        Assert::assertSame([User::ROLE_USER], array_keys($auth->getAssignments($pending->id)));
        Assert::assertFalse($auth->checkAccess($pending->id, 'loginToBackend'));
    }

    public function passwordUpdatesPreserveAssignmentsUnlessTheAdministratorChangesRoles(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $account = new User([
            'username' => 'password-update',
            'email' => 'password-update@example.test',
            'status' => User::STATUS_ACTIVE,
        ]);
        $account->setPassword('fixture-original-password');
        Assert::assertTrue($account->save());
        $account->afterSignup();
        $auth = Yii::$app->getAuthManager();
        $permission = $auth->getPermission('loginToBackend');
        Assert::assertNotNull($permission);
        $auth->assign($permission, $account->id);

        $url = Url::toRoute(['/user/update', 'id' => $account->id]);
        $data = [
            'username' => $account->username,
            'email' => $account->email,
            'status' => $account->status,
        ];
        $I->sendAjaxPostRequest($url, ['UserForm' => $data + ['password' => 'fixture-updated-password']]);
        $account->refresh();
        Assert::assertTrue($account->validatePassword('fixture-updated-password'));
        Assert::assertNotNull($auth->getAssignment(User::ROLE_USER, $account->id));
        Assert::assertNotNull($auth->getAssignment($permission->name, $account->id));

        $I->sendAjaxPostRequest($url, ['UserForm' => $data + ['roles' => '', 'password' => 'fixture-cleared-roles']]);
        $account->refresh();
        Assert::assertTrue($account->validatePassword('fixture-cleared-roles'));
        Assert::assertNull($auth->getAssignment(User::ROLE_USER, $account->id));
        Assert::assertNotNull($auth->getAssignment($permission->name, $account->id));

        $I->sendAjaxPostRequest($url, ['UserForm' => $data + ['roles' => [User::ROLE_MANAGER]]]);
        Assert::assertNotNull($auth->getAssignment(User::ROLE_MANAGER, $account->id));
        Assert::assertNull($auth->getAssignment(User::ROLE_USER, $account->id));
        Assert::assertNotNull($auth->getAssignment($permission->name, $account->id));
    }

    public function administratorCannotDeleteAnAccountLinkedToStaff(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/user/index');
        $I->seeResponseCodeIs(200);
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $staff = new Staff(['initial' => 'RBAC', 'user_id' => self::MANAGER_ID]);
        Assert::assertTrue($staff->save(), implode(', ', $staff->getFirstErrors()));
        Assert::assertInstanceOf(User::class, $staff->getUser()->one());

        $I->amOnRoute('/user/delete', ['id' => self::MANAGER_ID]);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest(Url::toRoute(['/user/delete', 'id' => self::MANAGER_ID]));
        $I->seeResponseCodeIs(409);

        $I->seeRecord(User::class, ['id' => self::MANAGER_ID]);
        $I->seeRecord(Staff::class, ['id' => $staff->id, 'user_id' => self::MANAGER_ID]);
        $I->seeRecord(RbacAuthAssignment::class, [
            'item_name' => User::ROLE_MANAGER,
            'user_id' => self::MANAGER_ID,
        ]);
    }

    public function administratorDeletesAnUnlinkedAccountAndItsAssignment(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/user/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $userId = 3;
        $assignment = ['item_name' => User::ROLE_USER, 'user_id' => $userId];
        $I->seeRecord(RbacAuthAssignment::class, $assignment);

        $I->sendAjaxPostRequest(Url::toRoute(['/user/delete', 'id' => $userId]));
        $I->dontSeeRecord(User::class, ['id' => $userId]);
        $I->dontSeeRecord(RbacAuthAssignment::class, $assignment);
    }

    public function managerCannotOpenRbacRoutes(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);

        foreach (self::INDEX_ROUTES as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(403);
        }
    }

    public function managerCannotCreateAssignment(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);

        $I->amOnRoute('/timeline-event/index');
        $I->sendAjaxPostRequest(Url::toRoute(['/rbac/rbac-auth-assignment/create']), [
            'RbacAuthAssignment' => [
                'item_name' => 'administrator',
                'user_id' => self::MANAGER_ID,
            ],
        ]);

        $I->seeResponseCodeIs(403);
        $I->dontSeeRecord(RbacAuthAssignment::class, [
            'item_name' => 'administrator',
            'user_id' => self::MANAGER_ID,
        ]);
    }

    public function moduleFilterDeniesManagerWithoutGlobalRules(FunctionalTester $I)
    {
        Yii::$app->detachBehavior('globalAccess');
        $I->amLoggedInAs(self::MANAGER_ID);

        foreach (self::INDEX_ROUTES as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(403);
        }
    }

    public function moduleFilterAllowsAdministratorWithoutGlobalRules(FunctionalTester $I)
    {
        Yii::$app->detachBehavior('globalAccess');
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);

        $I->amOnRoute('/rbac/rbac-auth-assignment/index');
        $I->seeResponseCodeIs(200);
    }

    public function administratorCanOpenRbacRoutes(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);

        foreach (self::INDEX_ROUTES as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(200);
        }
    }

    public function menuHidesRbacEntryFromManager(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);
        $I->amOnRoute('/timeline-event/index');
        $I->seeResponseCodeIs(200);
        $I->dontSeeElement('a[href*="rbac-auth-assignment"]');
    }

    public function menuShowsRbacEntryToAdministrator(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/timeline-event/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('a[href*="rbac-auth-assignment"]');
    }
}
