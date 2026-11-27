<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Client;
use App\Models\Experience;
use App\Models\Feature;
use App\Models\HeroTypewriter;
use App\Models\HomeHero;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\Setting;
use App\Models\SiteCaption;
use App\Models\Skill;
use App\Models\UserMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FrontendController extends Controller
{
    public function index(): View
    {
        $setting = Setting::query()->first();
        $homeHero = HomeHero::query()->first();
        $heroTypewriters = HeroTypewriter::query()->where('status', true)->latest()->pluck('text');
        $features = Feature::query()->where('status', true)->orderBy('order')->get();
        $about = About::query()->orderByDesc('is_active')->latest()->first();
        $siteCaption = SiteCaption::query()->first();
        $portfolioCategories = PortfolioCategory::query()->where('status', true)->latest()->get();
        $portfolioItems = PortfolioItem::query()->where('status', true)->with('portfolioCategory')->latest()->get();
        $skills = Skill::query()->where('status', true)->latest()->get();
        $experience = Experience::query()->first();
        $clients = Client::query()->where('status', true)->latest()->get();
        $blogPosts = BlogPost::query()->where('status', true)->with('category')->latest()->get();

        return view('frontend.pages.index', compact(
            'setting',
            'homeHero',
            'heroTypewriters',
            'features',
            'about',
            'siteCaption',
            'portfolioCategories',
            'portfolioItems',
            'skills',
            'experience',
            'clients',
            'blogPosts',
        ));
    }

    public function downloadResume(): StreamedResponse
    {
        $about = About::query()->orderByDesc('is_active')->latest()->first();
        $resumeFile = $about?->resume_file;

        abort_unless($resumeFile && Storage::disk('public')->exists($resumeFile), 404);

        return Storage::disk('public')->download($resumeFile, basename($resumeFile));
    }

    public function blogTag(Request $request): View
    {
        $tag = trim((string) $request->string('tag'));
        abort_if($tag === '', 404);

        $normalizedTag = strtolower($tag);
        $setting = Setting::query()->first();

        $blogPosts = BlogPost::query()
            ->where('status', true)
            ->with('category')
            ->latest()
            ->get()
            ->filter(function (BlogPost $post) use ($normalizedTag): bool {
                return collect($this->tagsFrom((string) $post->tags_name))
                    ->contains(fn (string $postTag): bool => strtolower($postTag) === $normalizedTag);
            })
            ->values();

        return view('frontend.pages.blog-archive', [
            'title' => 'Tag: '.$tag,
            'subtitle' => 'All posts tagged with "'.$tag.'".',
            'posts' => $blogPosts,
            'setting' => $setting,
        ]);
    }

    public function blogCategory(BlogCategory $blogCategory): View
    {
        abort_unless($blogCategory->status, 404);

        $setting = Setting::query()->first();
        $blogPosts = BlogPost::query()
            ->where('status', true)
            ->where('category_id', $blogCategory->id)
            ->with('category')
            ->latest()
            ->get();

        return view('frontend.pages.blog-archive', [
            'title' => 'Category: '.$blogCategory->category_name,
            'subtitle' => 'All posts in '.$blogCategory->category_name.'.',
            'posts' => $blogPosts,
            'setting' => $setting,
        ]);
    }

    public function blogDetails(BlogPost $blogPost): View
    {
        abort_unless($blogPost->status, 404);

        $viewedKey = 'viewed_blog_'.$blogPost->id;
        if (! session()->has($viewedKey)) {
            $blogPost->increment('views_count');
            session()->put($viewedKey, true);
        }

        $blogPost->load('category');
        $tags = $this->tagsFrom((string) $blogPost->tags_name);
        $setting = Setting::query()->first();
        $previousPost = BlogPost::query()->where('status', true)->where('id', '<', $blogPost->id)->latest('id')->first();
        $nextPost = BlogPost::query()->where('status', true)->where('id', '>', $blogPost->id)->oldest('id')->first();

        return view('frontend.pages.blog-details', compact('blogPost', 'setting', 'previousPost', 'nextPost', 'tags'));
    }

    /**
     * @return list<string>
     */
    private function tagsFrom(string $tagsName): array
    {
        return collect(explode(',', $tagsName))
            ->map(fn (string $tag): string => trim($tag))
            ->filter()
            ->values()
            ->all();
    }

    public function contact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        UserMessage::query()->create($validated + ['status' => false]);

        return back()->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Your message has been sent successfully.',
        ]);
    }
}
