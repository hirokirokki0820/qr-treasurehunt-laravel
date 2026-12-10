<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * 受付を停止しているあいだ（config/services.php の kobapp.closed）は、入口のページにお知らせを出し、
 * 主催者の画面は管理者（kobapp の区分 admin）だけが使えるようにする。
 * 参加者の画面（参加・宝箱・マイページ）は、管理者が作ったイベントで試せるよう、そのまま通す。
 */
class ShowClosedNotice
{
    /**
     * 誰が開いてもお知らせを出す入口のページ
     *
     * @var list<string>
     */
    private const NOTICE_PAGES = ['home', 'guest.home', 'guest.switch-to-organizer'];

    /**
     * 主催者としてログインしていても、管理者でなければお知らせにするルート（ログアウトだけは通す）
     *
     * @var list<string>
     */
    private const LOGOUT = ['logout', 'login.kobapp.logout'];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('services.kobapp.closed')) {
            return $next($request);
        }

        $host = Auth::guard('web')->user();
        $isAdmin = $host !== null && $host->plan === 'admin';
        $isHostPage = $host !== null && $request->is('host', 'host/*') && ! $request->routeIs(...self::LOGOUT);

        if (! $isAdmin && ($request->routeIs(...self::NOTICE_PAGES) || $isHostPage)) {
            $status = $request->isMethod('GET') || $request->isMethod('HEAD') ? 200 : 403;

            return response()
                ->view('closed', ['villageUrl' => (string) config('services.kobapp.village_url')], $status)
                ->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $next($request);
    }
}
