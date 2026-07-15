<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Отримуємо мову з URL (перший сегмент)
        $locale = $request->segment(1);
        
        // Доступні мови
        $availableLocales = ['uk', 'ru', 'en'];
        
        if (in_array($locale, $availableLocales)) {
            // Встановлюємо мову
            App::setLocale($locale);
            Session::put('locale', $locale);
        } else {
            // Якщо мова не вказана - беремо з сесії або за замовчуванням
            $locale = Session::get('locale', config('app.locale'));
            App::setLocale($locale);
        }
        
        return $next($request);
    }
}