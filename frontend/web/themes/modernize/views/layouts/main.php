<?php
/** @var \yii\web\View $this */

/** @var string $content */
use frontend\assets\B5AdminModernizeAsset;
use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\Semester;
use yii\bootstrap5\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$asset = B5AdminModernizeAsset::register($this);
$flash = Yii::$app->session->getFlash('alert');
$user = Yii::$app->user;
$applicantPrint = Yii::$app->controller->id === 'applicant'
    && in_array(Yii::$app->controller->action->id, ['print-card', 'print-card-achievement', 'print-document'], true)
    && ($this->params['applicantPrint'] ?? false);
if (!$applicantPrint && Yii::$app->response->statusCode < 400) {
    $applicant = $user->isGuest ? null : Applicant::find()->withDeleted()
        ->where(['user_id' => $user->id])->orderBy(['id' => SORT_ASC])->one();
    $this->params['showApplicantNavigation'] = $applicant !== null && !$applicant->is_deleted;
    $registrationAvailable = false;
    if ($applicant === null) {
        $period = AdmissionPeriod::find()->where(['is_active' => AdmissionPeriod::ENABLED])->one();
        $registrationAvailable = $period?->isPublicRegistrationAvailable(new DateTimeImmutable('@' . time()), true) ?? false;
    }
    $this->params['showAdmissionRegister'] = $user->isGuest && $registrationAvailable;
    $this->params['showAdmissionPsb'] = !$user->isGuest && $registrationAvailable;
    if ($this->params['showApplicantNavigation']) {
        $this->params['admissionSemesters'] ??= Semester::find()->select(['title', 'id'])
            ->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column();
    }
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>" class="h-100">
    <head>
        <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link rel="shortcut icon" href="<?= Html::encode($asset->baseUrl . '/assets/images/logos/favicon.png') ?>">
        <link rel="stylesheet" href="//fonts.googleapis.com/css?family=Open+Sans%3A400%2C300%2C500%2C600%2C700%7CPlayfair+Display%7CRoboto%7CRaleway%7CSpectral%7CRubik">

        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
    </head>
    <body class="">
        <?php $this->beginBody() ?>
        <?php if ($applicantPrint): ?>
            <main class="container-fluid py-3"><?= $content ?></main>
        <?php else: ?>
        <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
             data-sidebar-position="fixed" data-header-position="fixed">

            <!-- Sidebar Start -->
            <?= $this->render('left.php', ['assetBaseUrl' => $asset->baseUrl]); ?>
            <!--  Sidebar End -->

            <div class="body-wrapper">
                <!--  Header Start -->
                <?= $this->render('header.php', ['assetBaseUrl' => $asset->baseUrl]); ?>
                <!--  Header End -->

                <div class="container-fluid d-flex flex-column min-vh-100">
                    <?=
                    Breadcrumbs::widget([
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                    ])
                    ?>

                    <?php if (is_array($flash) && isset($flash['body'])): ?>
                        <?= Alert::widget(['body' => $flash['body'], 'options' => $flash['options'] ?? []]) ?>
                    <?php endif ?>
                    <?= \common\widgets\DbText::widget(['key' => 'ads-example']) ?>
                    <?= $content ?>

                    <!--  Footer Start -->
                    <?= $this->render('footer.php'); ?>
                    <!--  Footer End -->
                </div>

            </div>

        </div>


        <?php if (!$user->isGuest): ?>
            <?= $this->render('_confirm-action', [
                'id' => 'confirm-logout',
                'title' => Yii::t('frontend', 'Logout'),
                'message' => Yii::t('frontend', 'Do you want to sign out of your account?'),
                'route' => ['/user/sign-in/logout'],
                'fields' => [],
            ]) ?>
        <?php endif ?>
        <?php endif ?>
        <?php $this->endBody() ?>

    </body>
</html>
<?php
$this->endPage();
