<?php
use frontend\modules\user\models\LoginForm;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
$layout_asset = \lib\single\ZyzHelpers::publishAsset(Yii::getAlias('@asset/desktop/news'))[1];
$model = new LoginForm();
?>
<header id="navigation">
    <div class="navbar navbar-expand-lg" role="banner">
        <div class="container">
            <a class="secondary-logo" href="index.html">
                <img class="img-fluid" src="<?php echo $layout_asset;?>/images/presets/preset1/logo.png" alt="logo">
            </a>
        </div>
        <div class="topbar">
            <div class="container">
                <div id="topbar" class="navbar-header">
                    <a class="navbar-brand" href="index.html">
                        <img class="main-logo img-fluid" src="<?php echo $layout_asset;?>/images/presets/preset1/logo.png" alt="logo">
                    </a>
                    <div id="topbar-right">
                        <div class="dropdown language-dropdown">
                            <a data-toggle="dropdown" href="#"><span class="change-text"><?php
                                    echo ucfirst(Yii::$app->language);
                                    ?></span> <i
                                    class="fa fa-angle-down"></i></a>
                            <?php
                            echo \yii\bootstrap4\Dropdown::widget([
                                //                                'label'=>Yii::t('frontend', 'Language'),
                                'items'=>array_map(function ($code) {
                                    return [
                                        'label' => Yii::$app->params['availableLocales'][$code],
                                        'url' => ['/site/set-locale', 'locale'=>$code],
                                        'active' => Yii::$app->language === $code,
                                        'options' => []
                                    ];
                                }, array_keys(Yii::$app->params['availableLocales'])),
                            ]);
                            ?>
                            <ul class="dropdown-menu language-change">
                                <li><a href="#">EN</a></li>
                                <li><a href="#">FR</a></li>
                                <li><a href="#">GR</a></li>
                                <li><a href="#">ES</a></li>
                            </ul>
                        </div>
                        <div id="date-time"></div>
                        <div id="weather">
							<span class="weather-icon">
								<img src="<?php echo $layout_asset;?>/images/others/weather.png" alt="Icon" class="img-fluid">
							</span>
                            <span class="temp"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="menubar" class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainmenu"
                    aria-controls="mainmenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"><i class="fa fa-align-justify"></i></span>
            </button>
            <a class="navbar-brand d-lg-none" href="index.html">
                <img class="main-logo img-fluid" src="<?php echo $layout_asset;?>/images/presets/preset1/logo.png" alt="logo">
            </a>
            <nav id="mainmenu" class="navbar-left navbar-collapse collapse">
				<?=$menus?>
                <?php /*echo \yii\bootstrap4\Nav::widget([
                    'options' => ['class' => ['navbar-nav']],
                    'items' => [
                        ['label' => Yii::t('frontend', 'Home'), 'url' => ['/site/index']],
                        ['label' => Yii::t('frontend', 'About'), 'url' => ['/page/view', 'slug'=>'about']],
                        ['label' => Yii::t('frontend', 'Articles'), 'url' => ['/article/index']],
                        ['label' => Yii::t('frontend', 'Contact'), 'url' => ['/site/contact']],
                        ['label' => Yii::t('frontend', 'Signup'), 'url' => ['/user/sign-in/signup'], 'visible'=>Yii::$app->user->isGuest],
                        ['label' => Yii::t('frontend', 'Login'), 'url' => ['/user/sign-in/login'], 'visible'=>Yii::$app->user->isGuest],
                        [
                            'label' => Yii::$app->user->isGuest ? '' : Yii::$app->user->identity->getPublicIdentity(),
                            'visible'=>!Yii::$app->user->isGuest,
                            'items'=>[
                                [
                                    'label' => Yii::t('frontend', 'Settings'),
                                    'url' => ['/user/default/index']
                                ],
                                [
                                    'label' => Yii::t('frontend', 'Backend'),
                                    'url' => Yii::getAlias('@backendUrl'),
                                    'visible'=>Yii::$app->user->can('manager')
                                ],
                                [
                                    'label' => Yii::t('frontend', 'Logout'),
                                    'url' => ['/user/sign-in/logout'],
                                    'linkOptions' => ['data-method' => 'post']
                                ]
                            ],
                            'dropdownOptions' => []
                        ],
                        [
                            'label'=>Yii::t('frontend', 'Language'),
                            'items'=>array_map(function ($code) {
                                return [
                                    'label' => Yii::$app->params['availableLocales'][$code],
                                    'url' => ['/site/set-locale', 'locale'=>$code],
                                    'active' => Yii::$app->language === $code,
                                ];
                            }, array_keys(Yii::$app->params['availableLocales'])),
                            'class'=> ['dropdown']
                        ]
                    ]
                ]); */ ?>
            </nav>
            <div class="searchNlogin">
                <ul>
                    <li class="search-icon">
						<i class="fa fa-search"></i>
					</li>
                    <li class="dropdown user-panel">
						<?php if(Yii::$app->user->isGuest): ?>
							<a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown">
								<i class="fa fa-user"></i>
							</a>
							<div class="dropdown-menu top-user-section">
								<div class="top-user-form">
                                    <?php $form = ActiveForm::begin(['id' => 'top-login','action' => \yii\helpers\Url::toRoute('/user/sign-in/login')]); ?>
                                    <?php echo $form->field($model, 'identity' , [
                                        'options' =>
                                            [
                                                'class' => 'input-group',
                                                'id' => 'top-login-username',
                                            ]
                                    ])
                                        ->label(false);?>
                                    <?php echo $form->field($model, 'password' , [
                                        'options' =>
                                            [
                                                'class' => 'input-group',
                                                'id' => 'top-login-password',
                                            ]
                                    ])->passwordInput()
                                        ->label(false);?>

									<div>
										<p class="reset-user">
                                            <?php echo Html::a(Yii::t('frontend', 'Forgot your password?'), ['sign-in/request-password-reset']) ?>
										</p>
                                        <?php echo Html::submitButton(Yii::t('frontend', 'Login'), ['class' => 'btn btn-danger', 'name' => 'login-button']) ?>
									</div>
									<!--                                </form>-->
                                    <?php ActiveForm::end(); ?>
								</div>
								<div class="create-account">
                                    <?php echo Html::a(Yii::t('frontend', 'Create a New Account'), ['register']) ?>
								</div>
							</div>
						<?php else: ?>
							<div class="dropdown">
								<a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown">
									<i class="fa fa-user"></i>
								</a>
                                <?php
                                echo \yii\bootstrap4\Dropdown::widget(['items' =>[
                                    [
                                        'label' => Yii::t('frontend', 'Settings'),
                                        'url' => ['/user/default/index']
                                    ],
                                    [
                                        'label' => Yii::t('frontend', 'Backend'),
                                        'url' => Yii::getAlias('@backendUrl'),
                                        'visible'=>Yii::$app->user->can('manager')
                                    ],
                                    [
                                        'label' => Yii::t('frontend', 'Logout'),
                                        'url' => ['/user/sign-in/logout'],
                                        'linkOptions' => ['data-method' => 'post']
                                    ]
                                ]]);
                                ?>
							</div>
						<a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown">

						</a>
						<?php endif;?>


                    </li>
                </ul>
                <div class="search">
                    <form role="form">
                        <input type="text" class="search-form" autocomplete="off" placeholder="Type & Press Enter">
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>