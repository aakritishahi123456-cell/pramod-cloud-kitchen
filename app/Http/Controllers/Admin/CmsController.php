<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class CmsController extends Controller
{
    /**
     * Display CMS dashboard.
     */
    public function index(): View
    {
        $content = $this->loadContent();
        
        return view('admin.cms.index', compact('content'));
    }

    /**
     * Load all CMS content.
     */
    private function loadContent(): array
    {
        $defaultContent = [
            'homepage' => [
                'hero_title' => 'Welcome to Pramod Kitchen',
                'hero_subtitle' => 'Delicious food delivered to your doorstep',
                'hero_description' => 'Experience the best of Nepalese cuisine with our carefully crafted dishes made from fresh, locally sourced ingredients.',
                'features_title' => 'Why Choose Us',
                'features' => [
                    [
                        'title' => 'Fresh Ingredients',
                        'description' => 'We use only the freshest ingredients sourced from local farms.',
                        'icon' => '🥬'
                    ],
                    [
                        'title' => 'Fast Delivery',
                        'description' => 'Quick and reliable delivery to your location.',
                        'icon' => '🚚'
                    ],
                    [
                        'title' => 'Authentic Taste',
                        'description' => 'Traditional recipes passed down through generations.',
                        'icon' => '🍽️'
                    ]
                ]
            ],
            'faq' => [
                'title' => 'Frequently Asked Questions',
                'questions' => [
                    [
                        'question' => 'How long does delivery take?',
                        'answer' => 'Delivery typically takes 30-45 minutes depending on your location and order size.'
                    ],
                    [
                        'question' => 'What payment methods do you accept?',
                        'answer' => 'We accept cash on delivery, Khalti, and eSewa.'
                    ],
                    [
                        'question' => 'Can I cancel my order?',
                        'answer' => 'Yes, you can cancel your order within 5 minutes of placing it.'
                    ],
                    [
                        'question' => 'Do you offer vegetarian options?',
                        'answer' => 'Yes, we have a wide variety of vegetarian dishes available.'
                    ]
                ]
            ],
            'support' => [
                'title' => 'Customer Support',
                'phone' => '+977-9876543210',
                'email' => 'support@pramodkitchen.com',
                'address' => 'Birendranagar, Surkhet, Nepal',
                'hours' => '10:00 AM - 10:00 PM (Daily)',
                'whatsapp' => '+977-9876543210'
            ],
            'about' => [
                'title' => 'About Pramod Kitchen',
                'content' => 'Pramod Kitchen is a family-owned restaurant serving authentic Nepalese cuisine since 2010. We are committed to providing our customers with high-quality, delicious food that brings people together.',
                'mission' => 'To serve authentic Nepalese cuisine with the freshest ingredients and exceptional service.',
                'vision' => 'To become the most trusted and beloved food delivery service in Nepal.'
            ]
        ];

        // Load from storage if exists
        $storedContent = [];
        try {
            if (Storage::disk('local')->exists('cms/content.json')) {
                $storedContent = json_decode(Storage::disk('local')->get('cms/content.json'), true) ?? [];
            }
        } catch (\Exception $e) {
            // Use default content if file doesn't exist or is corrupted
        }

        return array_merge_recursive($defaultContent, $storedContent);
    }

    /**
     * Save CMS content.
     */
    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'section' => 'required|string|in:homepage,faq,support,about',
            'content' => 'required|array',
        ]);

        $currentContent = $this->loadContent();
        $currentContent[$validated['section']] = $validated['content'];

        // Save to storage
        Storage::disk('local')->put('cms/content.json', json_encode($currentContent, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => 'Content saved successfully.'
        ]);
    }

    /**
     * Get specific section content.
     */
    public function getSection(Request $request): JsonResponse
    {
        $section = $request->get('section');
        $content = $this->loadContent();

        if (!isset($content[$section])) {
            return response()->json([
                'success' => false,
                'message' => 'Section not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'content' => $content[$section]
        ]);
    }

    /**
     * Update homepage content.
     */
    public function updateHomepage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:255',
            'hero_description' => 'required|string|max:1000',
            'features_title' => 'required|string|max:255',
            'features' => 'required|array|min:1',
            'features.*.title' => 'required|string|max:255',
            'features.*.description' => 'required|string|max:500',
            'features.*.icon' => 'required|string|max:10',
        ]);

        return $this->saveSection('homepage', $validated);
    }

    /**
     * Update FAQ content.
     */
    public function updateFaq(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string|max:500',
            'questions.*.answer' => 'required|string|max:1000',
        ]);

        return $this->saveSection('faq', $validated);
    }

    /**
     * Update support information.
     */
    public function updateSupport(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:500',
            'hours' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
        ]);

        return $this->saveSection('support', $validated);
    }

    /**
     * Update about page content.
     */
    public function updateAbout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:2000',
            'mission' => 'required|string|max:500',
            'vision' => 'required|string|max:500',
        ]);

        return $this->saveSection('about', $validated);
    }

    /**
     * Save a specific section.
     */
    private function saveSection(string $section, array $content): JsonResponse
    {
        $currentContent = $this->loadContent();
        $currentContent[$section] = $content;

        // Ensure directory exists
        Storage::disk('local')->makeDirectory('cms');

        // Save to storage
        Storage::disk('local')->put('cms/content.json', json_encode($currentContent, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => ucfirst($section) . ' content updated successfully.'
        ]);
    }

    /**
     * Preview content changes.
     */
    public function preview(Request $request): JsonResponse
    {
        $section = $request->get('section');
        $content = $request->get('content');

        // Validate content structure
        $validationRules = [
            'homepage' => [
                'hero_title' => 'required|string|max:255',
                'hero_subtitle' => 'required|string|max:255',
                'hero_description' => 'required|string|max:1000',
            ],
            'faq' => [
                'title' => 'required|string|max:255',
                'questions' => 'required|array|min:1',
            ],
            'support' => [
                'title' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:255',
            ],
            'about' => [
                'title' => 'required|string|max:255',
                'content' => 'required|string|max:2000',
            ],
        ];

        $rules = $validationRules[$section] ?? [];
        
        $validator = validator($content, $rules);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Content preview is valid.',
            'preview' => $content
        ]);
    }
}
