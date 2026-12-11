<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS &amp; Mental Health Blog | Karma TMS Palm Springs</title>
    <meta name="description" content="Plain-English articles on TMS therapy, depression, anxiety, OCD, PTSD and insurance coverage from Karma TMS in Palm Springs, Rancho Mirage and 29 Palms.">

    <link rel="canonical" href="https://www.karmatms.com/blog">

    <meta property="og:title" content="TMS &amp; Mental Health Blog | Karma TMS Palm Springs">
    <meta property="og:description" content="Plain-English articles on TMS therapy, depression, anxiety, OCD, PTSD and insurance coverage from Karma TMS in Palm Springs, Rancho Mirage and 29 Palms.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.karmatms.com/blog">
    <meta property="og:site_name" content="Karma TMS">
    <meta property="og:image" content="https://www.karmatms.com/assets/images/og-karma-tms-clinic.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <?php include 'includes/header-links.php'; ?>

    <!-- Schema.org JSON-LD: Blog + CollectionPage -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": ["Blog", "CollectionPage"],
      "@id": "https://www.karmatms.com/blog",
      "url": "https://www.karmatms.com/blog",
      "name": "Mental Health Insights - Karma TMS Blog",
      "description": "Stay informed with the latest research, treatments, and expert insights in mental health care from our team of specialists at Karma TMS.",
      "inLanguage": "en-US",
      "isPartOf": {"@id": "https://www.karmatms.com/#website"},
      "publisher": {
        "@type": "Organization",
        "@id": "https://www.karmatms.com/#organization",
        "name": "Karma TMS PC",
        "logo": {
          "@type": "ImageObject",
          "url": "/assets/images/img-135947b0fa55.png"
        }
      },
      "author": {
        "@type": "Person",
        "name": "Dr. Keerthy Sunder",
        "jobTitle": "Board-Certified Psychiatrist",
        "worksFor": {"@id": "https://www.karmatms.com/#organization"}
      },
      "about": [
        {"@type": "MedicalCondition", "name": "Depression"},
        {"@type": "MedicalCondition", "name": "Anxiety"},
        {"@type": "MedicalCondition", "name": "PTSD"},
        {"@type": "MedicalTherapy", "name": "TMS Therapy"}
      ],
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.karmatms.com/"},
          {"@type": "ListItem", "position": 2, "name": "Blog", "item": "https://www.karmatms.com/blog"}
        ]
      }
    }
    </script>

    <style>
        .blog-pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin-top: 3rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .blog-page-btn {
            min-width: 2.75rem;
            height: 2.75rem;
            padding: 0 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: #374151;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            user-select: none;
        }

        .blog-page-btn:hover:not(:disabled):not(.active) {
            background-color: #f3e8ff;
            border-color: #572670;
            color: #572670;
        }

        .blog-page-btn.active {
            background-color: #572670 !important;
            border-color: #572670 !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 4px 6px -1px rgba(87, 38, 112, 0.25);
            cursor: default;
        }

        .blog-page-btn:disabled, .blog-page-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            background-color: #f9fafb;
            border-color: #e5e7eb;
            color: #9ca3af;
        }

        .blog-page-ellipsis {
            min-width: 2rem;
            height: 2.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 1rem;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-white" style="font-family: 'Outfit', sans-serif;">
    <?php include 'includes/header.php'; ?>

    <!-- Header Section -->
    <div class="bg-blog-header">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto fade-in-up">
                <h1 class="text-5xl font-bold text-gray-900 mb-4">
                    Mental Health
                    <span class="text-gradient-purple">
                        Insights
                    </span>
                </h1>
                <p class="text-xl text-gray-600 leading-relaxed">
                    Stay informed with the latest research, treatments, and expert
                    insights in mental health care from our team of specialists.
                </p>
            </div>
        </div>
    </div>

    <!-- Category Tabs and Posts -->
    <div class="py-12 section">
        <div class="container mx-auto px-4">
            <!-- Tabs -->
            <div id="blog-tabs" class="blog-tabs-container">
                <!-- Javascript will inject tabs here -->
            </div>

            <!-- Posts Grid (3x3 on desktop) -->
            <div id="blog-grid" class="blog-grid">
                <!-- Javascript will inject posts here -->
            </div>

            <!-- Loading Spinner -->
            <div id="blog-loader" class="text-center py-12 hidden">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
            </div>

            <!-- Pagination Container -->
            <div id="blog-pagination" class="blog-pagination-container">
                <!-- Javascript will inject pagination buttons here -->
            </div>

            <div id="blog-no-results" class="text-center py-12 hidden">
                <p class="text-gray-500 text-lg">No posts found in this category.</p>
            </div>

            <!-- Archive: every article as a plain link, grouped by topic -->
            <?php
            $kt_posts = json_decode((string) @file_get_contents(__DIR__ . '/blog-posts.json'), true) ?: [];
            usort($kt_posts, function ($a, $b) { return strtotime($b['date']) - strtotime($a['date']); });
            $kt_labels = ['tms-therapy' => 'TMS Therapy', 'depression' => 'Depression', 'mental-health' => 'Mental Health', 'insurance' => 'Insurance &amp; Coverage', 'wellness' => 'Wellness Tips', 'research' => 'Research', 'patient-stories' => 'Patient Stories'];
            $kt_groups = [];
            foreach ($kt_posts as $kt_p) { $kt_groups[$kt_p['category'] ?? 'mental-health'][] = $kt_p; }
            ?>
            <section aria-labelledby="blog-archive-title" style="margin-top: 3rem; padding-top: 2.5rem; border-top: 1px solid #e5e7eb;">
                <h2 id="blog-archive-title" class="text-2xl font-bold text-gray-900 mb-6">Browse All Articles by Topic</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem;">
                    <?php foreach ($kt_labels as $kt_key => $kt_label): if (empty($kt_groups[$kt_key])) continue; ?>
                    <div>
                        <h3 class="text-lg font-bold text-primary mb-4"><?= $kt_label ?></h3>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <?php foreach ($kt_groups[$kt_key] as $kt_p): ?>
                            <li style="margin-bottom: 0.5rem;"><a href="<?= htmlspecialchars($kt_p['url']) ?>" class="text-gray-700 hover:underline" style="display: inline-block; padding: 0.2rem 0;"><?= htmlspecialchars($kt_p['title']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </div>

    <!-- Newsletter Signup -->
    <div class="bg-newsletter">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Stay Updated</h3>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                Subscribe to our newsletter for the latest mental health insights,
                research updates, and expert advice delivered to your inbox.
            </p>
            <div class="newsletter-input-group">
                <input type="email" placeholder="Enter your email" class="newsletter-input">
                <button class="btn btn-primary">
                    Subscribe
                </button>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Separate smaller script to trigger init if main.js is loaded
        document.addEventListener('DOMContentLoaded', () => {
            // Logic is inside main.js
        });
    </script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>

