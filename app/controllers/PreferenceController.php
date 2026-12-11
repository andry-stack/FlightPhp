<?php

namespace app\controllers;

use app\models\UserPreference;
use app\utils\CsrfHelper;
use app\utils\FlashHelper;
use \Flight;

class PreferenceController
{
    private UserPreference $userPreference;

    public function __construct()
    {
        $this->userPreference = new UserPreference();
    }

    public function edit(): void
    {
        $preferences = $this->userPreference->getOrCreate((int) $_SESSION['user_id']);
        Flight::render('preferences/edit', [
            'preferences' => $preferences,
            'success' => FlashHelper::get('success'),
            'error' => FlashHelper::get('error'),
            'errors' => FlashHelper::get('errors', [])
        ]);
    }

    public function update(): void
    {
        $submitted = Flight::request()->data->getData();
        $csrfToken = is_string($submitted['csrf_token'] ?? null) ? $submitted['csrf_token'] : null;
        if (!CsrfHelper::validateToken($csrfToken)) {
            FlashHelper::error(__('common.form_expired'));
            Flight::redirect('/preferences');
            return;
        }

        $current = $this->userPreference->getOrCreate((int) $_SESSION['user_id']);
        $localeValue = $submitted['locale'] ?? null;
        if ($localeValue !== null && !is_string($localeValue)) {
            FlashHelper::set('errors', ['locale' => __('common.invalid_language')]);
            Flight::redirect('/preferences');
            return;
        }
        $locale = $localeValue ?? $current['locale'];
        $notificationsValue = $submitted['notifications_enabled'] ?? null;
        if ($notificationsValue === null) {
            $notificationsEnabled = $current['notifications_enabled'];
        } elseif (is_scalar($notificationsValue) && in_array((string) $notificationsValue, ['0', '1'], true)) {
            $notificationsEnabled = (string) $notificationsValue === '1';
        } else {
            FlashHelper::set('errors', ['notifications_enabled' => __('common.invalid_notifications')]);
            Flight::redirect('/preferences');
            return;
        }

        if (!in_array($locale, ['fr', 'mg'], true)) {
            FlashHelper::set('errors', ['locale' => __('common.invalid_language')]);
            Flight::redirect('/preferences');
            return;
        }

        $this->userPreference->update((int) $_SESSION['user_id'], $locale, $notificationsEnabled);
        $_SESSION['locale'] = $locale;
        $_SESSION['notifications_enabled'] = $notificationsEnabled;

        FlashHelper::success(__('common.preferences_saved'));
        Flight::redirect('/preferences');
    }
}
