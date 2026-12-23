<?php

namespace App\Services\History;

use App\Models\CodeSnippet;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\QuizStep;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use App\Support\Html;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * The validation and the HTML clean-up a restored version goes through. The limits are the ones the admin forms use for the same
 * fields (PackageController::save, PostController::save ...), applied to the stored shape of each field. Only the fields that are
 * being restored are checked.
 */
class ContentRules
{
    /** Rich-text columns: run through Html::clean exactly as a normal save does. */
    public const RICH = [
        Package::class => ['description'], TourType::class => ['description'], Destination::class => ['description'], TravelStyle::class => ['description'],
        Post::class => ['body'], Page::class => ['content'],
    ];

    /** Foreign keys and the model they point at (a missing target is a warning, not an error). */
    public const FOREIGN = ['tour_type_id' => TourType::class, 'destination_id' => Destination::class, 'travel_style_id' => TravelStyle::class];

    /** Fields that hold a media-library path. */
    public const MEDIA = ['image', 'og_image', 'map_image', 'photo'];

    private const SEO = ['seo_title' => ['nullable', 'string', 'max:70'], 'meta_description' => ['nullable', 'string', 'max:320']];

    public static function rules(string $class): array
    {
        return match ($class) {
            Package::class => [
                'title' => ['required', 'string', 'max:150'], 'slug' => ['required', 'string', 'max:150'],
                'tour_type_id' => ['required', 'integer'], 'destination_id' => ['nullable', 'integer'], 'region' => ['nullable', 'string', 'max:40'],
                'nights' => ['required', 'integer', 'min:1', 'max:60'],
                'price_from' => ['nullable', 'numeric', 'min:0', 'max:1000000'], 'price_was' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
                'rating' => ['nullable', 'numeric', 'min:0', 'max:5'], 'review_count' => ['nullable', 'integer', 'min:0', 'max:1000000'],
                'currency' => ['required', 'in:USD,EUR,GBP,CAD,AUD'],
                'summary' => ['nullable', 'string', 'max:500'], 'description' => ['nullable', 'string', 'max:50000'],
                'highlights' => ['nullable', 'array', 'max:400'], 'highlights.*.title' => ['nullable', 'string', 'max:300'], 'highlights.*.image' => ['nullable', 'string', 'max:255'], 'highlights.*.image2' => ['nullable', 'string', 'max:255'],
                'itinerary' => ['nullable', 'array', 'max:400'], 'itinerary.*.title' => ['nullable', 'string', 'max:300'], 'itinerary.*.body' => ['nullable', 'string', 'max:20000'],
                'overnights' => ['nullable', 'array', 'max:400'],
                'inclusions' => ['nullable', 'array', 'max:400'], 'inclusions.*' => ['nullable', 'string', 'max:1000'],
                'exclusions' => ['nullable', 'array', 'max:400'], 'exclusions.*' => ['nullable', 'string', 'max:1000'],
                'is_published' => ['boolean'], 'is_featured' => ['boolean'], 'is_sample' => ['boolean'], 'noindex' => ['boolean'],
                'sort' => ['nullable', 'integer', 'min:0'], 'og_image' => ['nullable', 'string', 'max:255'], 'map_image' => ['nullable', 'string', 'max:255'],
                'source_url' => ['nullable', 'string', 'max:500'],
            ] + self::SEO,
            TourType::class => [
                'name' => ['required', 'string', 'max:100'], 'slug' => ['required', 'string', 'max:100'], 'summary' => ['nullable', 'string', 'max:500'],
                'description' => ['nullable', 'string', 'max:50000'], 'sort' => ['nullable', 'integer', 'min:0'], 'icon' => ['nullable', 'string', 'max:30'],
                'highlights' => ['nullable', 'string', 'max:2000'], 'inclusions' => ['nullable', 'string', 'max:1000'], 'image' => ['nullable', 'string', 'max:255'], 'is_active' => ['boolean'],
            ] + self::SEO,
            Destination::class => [
                'name' => ['required', 'string', 'max:100'], 'slug' => ['required', 'string', 'max:100'], 'summary' => ['nullable', 'string', 'max:500'],
                'description' => ['nullable', 'string', 'max:50000'], 'sort' => ['nullable', 'integer', 'min:0'], 'tagline' => ['nullable', 'string', 'max:120'],
                'places' => ['nullable', 'string', 'max:3000'], 'image' => ['nullable', 'string', 'max:255'], 'is_active' => ['boolean'],
            ] + self::SEO,
            TravelStyle::class => [
                'name' => ['required', 'string', 'max:100'], 'slug' => ['required', 'string', 'max:100'], 'summary' => ['nullable', 'string', 'max:500'],
                'description' => ['nullable', 'string', 'max:50000'], 'sort' => ['nullable', 'integer', 'min:0'], 'tagline' => ['nullable', 'string', 'max:120'],
                'highlights' => ['nullable', 'string', 'max:2000'], 'image' => ['nullable', 'string', 'max:255'], 'is_active' => ['boolean'],
            ] + self::SEO,
            Page::class => [
                'title' => ['required', 'string', 'max:150'], 'slug' => ['nullable', 'string', 'max:150'], 'content' => ['nullable', 'string', 'max:100000'],
                'data' => ['nullable', 'array'], 'og_image' => ['nullable', 'string', 'max:255'], 'noindex' => ['boolean'],
            ] + self::SEO,
            Post::class => [
                'title' => ['required', 'string', 'max:150'], 'slug' => ['required', 'string', 'max:150'], 'excerpt' => ['nullable', 'string', 'max:500'],
                'category' => ['nullable', Rule::in(Post::CATEGORIES)], 'body' => ['nullable', 'string', 'max:100000'], 'image' => ['nullable', 'string', 'max:255'],
                'is_published' => ['boolean'], 'published_at' => ['nullable', 'date'], 'noindex' => ['boolean'],
            ] + self::SEO,
            Testimonial::class => [
                'name' => ['required', 'string', 'max:100'], 'location' => ['nullable', 'string', 'max:100'], 'source' => ['nullable', 'string', 'max:100'],
                'quote' => ['required', 'string', 'max:1000'], 'sort' => ['nullable', 'integer', 'min:0'], 'photo' => ['nullable', 'string', 'max:255'],
                'destination_id' => ['nullable', 'integer'], 'tour_type_id' => ['nullable', 'integer'], 'travel_style_id' => ['nullable', 'integer'],
                'is_active' => ['boolean'], 'is_placeholder' => ['boolean'],
            ],
            Faq::class => [
                'question' => ['required', 'string', 'max:250'], 'answer' => ['required', 'string', 'max:3000'], 'sort' => ['nullable', 'integer', 'min:0'],
                'destination_id' => ['nullable', 'integer'], 'tour_type_id' => ['nullable', 'integer'], 'travel_style_id' => ['nullable', 'integer'], 'is_active' => ['boolean'],
            ],
            TeamMember::class => [
                'name' => ['required', 'string', 'max:120'], 'role' => ['nullable', 'string', 'max:120'], 'bio' => ['nullable', 'string', 'max:600'],
                'profile' => ['nullable', 'string', 'max:4000'], 'sort' => ['nullable', 'integer', 'min:0'], 'image' => ['nullable', 'string', 'max:255'], 'is_active' => ['boolean'],
            ],
            QuizStep::class => [
                'question' => ['required', 'string', 'max:200'], 'type' => ['required', 'in:tiles,dropdown'], 'sort' => ['nullable', 'integer', 'min:0'], 'is_active' => ['boolean'],
                'key' => ['required', 'string', 'max:40', 'regex:/^[a-z][a-z0-9_]*$/'],
            ],
            CodeSnippet::class => [
                'name' => ['required', 'string', 'max:120'], 'type' => ['required', Rule::in(array_keys(CodeSnippet::TYPES))], 'code' => ['required', 'string', 'max:60000'],
                'position' => ['required', Rule::in(array_keys(CodeSnippet::POSITIONS))], 'scope' => ['required', Rule::in(array_keys(CodeSnippet::SCOPES))],
                'pages' => ['nullable', 'string', 'max:5000'], 'sort' => ['nullable', 'integer', 'min:0'], 'is_active' => ['boolean'],
            ],
            default => [],
        };
    }

    /** Fields a restore may never write (identity and keys that other things rely on). */
    public static function locked(string $class): array
    {
        return match ($class) {
            Page::class => ['key', 'template'],
            QuizStep::class => [],
            default => [],
        };
    }

    /** Clean the rich-text fields exactly like a normal save, then validate the fields being restored. Returns the cleaned values. */
    public static function prepare(string $class, array $data): array
    {
        foreach (self::RICH[$class] ?? [] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = Html::clean($data[$field]);
            }
        }
        if (isset($data['seo_title']) && is_string($data['seo_title'])) {
            $brand = trim((string) \App\Models\Setting::get('brand_name'));
            if ($brand !== '') {
                $data['seo_title'] = preg_replace('/\s*[|\-\x{2013}\x{2014}:]\s*'.preg_quote($brand, '/').'\s*$/iu', '', trim($data['seo_title']));
            }
        }

        $rules = [];
        foreach (self::rules($class) as $key => $rule) {
            if (array_key_exists(Str::before($key, '.'), $data)) {
                $rules[$key] = $rule;
            }
        }
        Validator::make($data, $rules)->validate();

        return $data;
    }
}
