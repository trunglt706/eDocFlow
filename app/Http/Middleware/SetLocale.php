<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App as AppFacade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class SetLocale
{
    private const DEFAULT_LOCALE = 'jp';
    private const SUPPORTED_LOCALES = ['vi', 'en', 'jp'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $this->determineLocale($request);

        AppFacade::setLocale($locale);
        Config::set('app.locale', $locale);
        $request->session()->put('locale', $locale);

        return $next($request);
    }

    private function determineLocale(Request $request): string
    {
        if ($user = Auth::user()) {
            $preference = $this->fetchUserLocalePreference($user->getKey());
            if ($this->isSupported($preference)) {
                return $preference;
            }
        }

        $routeLocale = $request->route('locale');
        if (is_string($routeLocale) && $this->isSupported($routeLocale)) {
            return $routeLocale;
        }

        $sessionLocale = $request->session()->get('locale');
        if (is_string($sessionLocale) && $this->isSupported($sessionLocale)) {
            return $sessionLocale;
        }

        $configured = Config::get('app.locale', self::DEFAULT_LOCALE);
        if (is_string($configured) && $this->isSupported($configured)) {
            return $configured;
        }

        return self::DEFAULT_LOCALE;
    }

    private function isSupported(?string $locale): bool
    {
        return is_string($locale) && in_array($locale, self::SUPPORTED_LOCALES, true);
    }

    private function fetchUserLocalePreference(int $userId): ?string
    {
        if (! Schema::hasTable('user_preferences')) {
            return null;
        }

        try {
            $locale = DB::table('user_preferences')
                ->where('user_id', $userId)
                ->where('key', 'locale')
                ->value('value');

            if (is_string($locale) && $this->isSupported($locale)) {
                return $locale;
            }
        } catch (\Throwable $exception) {
            return null;
        }

        return null;
    }
}
