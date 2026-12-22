<?php

use Plandalf\Checkout\Models\Settings;
use System\Classes\SettingsManager;
use Winter\Storm\Exception\ValidationException;

chdir(__DIR__.'/../.sandbox/winter');
require 'bootstrap/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$plugin = new Plandalf\Checkout\Plugin($app);
$permission = 'plandalf.checkout.settings';
$check(isset($plugin->registerPermissions()[$permission]), 'Permission missing');
SettingsManager::instance()->registerSettingItems('Plandalf.Checkout', $plugin->registerSettings());
$class = new ReflectionClass(System\Controllers\Settings::class);
$controller = $class->newInstanceWithoutConstructor();
foreach ([false, true] as $allowed) {
    $user = new Backend\Models\User();
    $user->permissions = [$permission => $allowed ? 1 : -1];
    $class->getProperty('user')->setValue($controller, $user);
    $found = $class->getMethod('findSettingItem')->invoke($controller, 'plandalf', 'checkout', 'settings');
    $check((bool) $found === $allowed, 'Settings permission mismatch');
}
$check(config('cms.enableCsrfProtection') === true, 'CSRF disabled');
$settings = Settings::instance();
$check(isset($settings->getFieldConfig()->fields['host']), 'Settings fields');
$settings->host = 'a.plandalf.dev@evil.test';
try {
    $settings->beforeSave();
    throw new RuntimeException('Bad host accepted');
} catch (ValidationException $exception) {
    $check((new Plandalf\Checkout\Components\Checkout(null, ['slug' => 'x']))->onRender() === '', 'Bad host visible');
}
$settings->host = 'admin.plandalf.dev';
foreach ($plugin->registerPageSnippets() as $component => $alias) {
    $snippet = Winter\Pages\Classes\SnippetManager::instance()->findByCodeOrComponent(Cms\Classes\Theme::getActiveTheme(), $alias, $component);
    $check($snippet && $snippet->getName() && $snippet->getProperties(), 'Missing snippet '.$alias);
    $element = new $component();
    $check($element->componentDetails()['description'] !== '', 'Missing description');
    $check($element->onRender() === '', 'Visitor saw invalid slug');
    foreach ($element->defineProperties() as $property) {
        $check(!empty($property['title']), 'Missing title');
        foreach ($property['options'] ?? [] as $label) {
            $check(trim($label) !== '', 'Missing option label');
        }
    }
}
echo "Winter permission, fields, validation and snippet checks passed\n";
Backend\Facades\BackendAuth::setUser(Backend\Models\User::firstOrFail());
$check(str_contains($element->onRender(), 'valid Deadline timer slug'), 'Missing backend slug message');
$settings->host = 'invalid.example';
$check(str_contains($element->onRender(), 'valid Plandalf host'), 'Missing backend host message');
echo "Backend warnings passed\n";
