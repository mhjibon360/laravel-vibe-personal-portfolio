<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Setting;
use App\Models\UserMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BackendController extends Controller
{
    public function index(): View
    {
        $counts = DB::table(DB::raw('(SELECT 1) as stats'))
            ->selectRaw('
                (SELECT COUNT(*) FROM skills) as skills,
                (SELECT COUNT(*) FROM portfolio_items) as portfolio_items,
                (SELECT COUNT(*) FROM blog_posts) as blog_posts,
                (SELECT COUNT(*) FROM clients) as clients,
                (SELECT COUNT(*) FROM user_messages) as messages,
                (SELECT COUNT(*) FROM user_messages WHERE status = 0) as unread_messages,
                (SELECT COUNT(*) FROM features) as features,
                (SELECT COUNT(*) FROM portfolio_categories) as portfolio_categories,
                (SELECT COUNT(*) FROM blog_categories) as blog_categories
            ')
            ->first();

        $stats = [
            'skills' => (int) $counts->skills,
            'portfolio_items' => (int) $counts->portfolio_items,
            'blog_posts' => (int) $counts->blog_posts,
            'clients' => (int) $counts->clients,
            'messages' => (int) $counts->messages,
            'unread_messages' => (int) $counts->unread_messages,
            'features' => (int) $counts->features,
            'portfolio_categories' => (int) $counts->portfolio_categories,
            'blog_categories' => (int) $counts->blog_categories,
        ];

        $recentMessages = UserMessage::query()->latest()->limit(5)->get();
        $recentPosts = BlogPost::query()->with('category')->latest()->limit(5)->get();
        $setting = Setting::query()->first();

        return view('backend.pages.dashboard.index', compact('stats', 'recentMessages', 'recentPosts', 'setting'));
    }

    public function profile(): View
    {
        return view('backend.pages.profile.index');
    }

    public function password(): View
    {
        return view('backend.pages.profile.password');
    }
}
