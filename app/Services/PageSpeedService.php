<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PageSpeedService
{
    public function analyze($url)
    {
        $apiKey = env('PAGESPEED_API_KEY');

      /*  $response = Http::get('https://www.googleapis.com/pagespeedonline/v5/runPagespeed', [
            'url' => $url,
            'key' => $apiKey,
            'strategy' => 'mobile'
        ]);*/
        $response = Http::withoutVerifying()->get(
    'https://www.googleapis.com/pagespeedonline/v5/runPagespeed',
    [
        'url' => $url,
        'key' => $apiKey,
    ]
      );

        if (!$response->successful()) {
            return ['error' => 'API request failed'];
        }

        $json = $response->json();

        $audits = $json['lighthouseResult']['audits'] ?? [];

$issues = [];

// Image Optimization
if (($audits['uses-optimized-images']['score'] ?? 1) < 1) {
    $issues[] = [
        'type' => 'image',
        'message' => 'Images are not optimized properly',
        'fix' => 'Compress images and use modern formats like WebP to reduce size.',
    ];
}

// CSS Issues
if (($audits['unused-css-rules']['score'] ?? 1) < 1) {
    $issues[] = [
        'type' => 'css',
        'message' => 'Unused CSS is slowing down your site',
        'fix' => 'Remove unused CSS and minify stylesheets to reduce load time.',
    ];
}

// JS Issues
if (($audits['render-blocking-resources']['score'] ?? 1) < 1) {
    $issues[] = [
        'type' => 'js',
        'message' => 'Render-blocking JavaScript detected',
        'fix' => 'Defer or async JavaScript files to prevent blocking page rendering.',
    ];
}

// Caching Issues
if (($audits['uses-long-cache-ttl']['score'] ?? 1) < 1) {
    $issues[] = [
        'type' => 'cache',
        'message' => 'Browser caching is not properly enabled',
        'fix' => 'Enable browser caching using cache headers or plugins.',
    ];
}

// Server Response
if (($audits['server-response-time']['score'] ?? 1) < 1) {
    $issues[] = [
        'type' => 'server',
        'message' => 'Slow server response time',
        'fix' => 'Upgrade hosting or optimize backend performance and database queries.',
    ];
}


return [
    'score' => ($json['lighthouseResult']['categories']['performance']['score'] ?? 0) * 100,
    'fcp' => $audits['first-contentful-paint']['displayValue'] ?? 'N/A',
    'speed_index' => $audits['speed-index']['displayValue'] ?? 'N/A',
    'tti' => $audits['interactive']['displayValue'] ?? 'N/A',
    'issues' => $issues
];
    }
}