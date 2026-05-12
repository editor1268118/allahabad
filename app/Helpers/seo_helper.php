<?php

if (!function_exists('generateMeta')) {
    /**
     * Generate dynamic SEO meta tags.
     *
     * @param string|null $title
     * @param string|null $description
     * @param string|null $keywords
     * @param string|null $image
     * @param string|null $canonical
     * @return string
     */
    function generateMeta($title = null, $description = null, $keywords = null, $image = null, $canonical = null)
    {
        $siteName = 'Allahabad City - Prayagraj Business Directory';
        $defaultDescription = 'Explore Prayagraj City\'s rich culture, spirituality, and businesses. Find best restaurants, schools, hotels and more in Allahabad.';
        $defaultKeywords = 'Prayagraj, Allahabad, business directory, restaurants in prayagraj, schools in prayagraj, hotels in prayagraj';
        $defaultImage = asset('master/img/pryj.png');

        $finalTitle = $title ? $title . ' | ' . $siteName : $siteName;
        $finalDescription = $description ?: $defaultDescription;
        $finalKeywords = $keywords ?: $defaultKeywords;
        $finalImage = $image ?: $defaultImage;
        $finalCanonical = $canonical ?: url()->current();

        $html = "\n    <!-- Dynamic SEO Meta Tags -->\n";
        $html .= "    <title>{$finalTitle}</title>\n";
        $html .= "    <meta name=\"description\" content=\"{$finalDescription}\">\n";
        $html .= "    <meta name=\"keywords\" content=\"{$finalKeywords}\">\n";
        $html .= "    <link rel=\"canonical\" href=\"{$finalCanonical}\">\n";

        // Open Graph
        $html .= "    <meta property=\"og:title\" content=\"{$finalTitle}\">\n";
        $html .= "    <meta property=\"og:description\" content=\"{$finalDescription}\">\n";
        $html .= "    <meta property=\"og:image\" content=\"{$finalImage}\">\n";
        $html .= "    <meta property=\"og:url\" content=\"{$finalCanonical}\">\n";
        $html .= "    <meta property=\"og:type\" content=\"website\">\n";

        // Twitter Card
        $html .= "    <meta name=\"twitter:card\" content=\"summary_large_image\">\n";
        $html .= "    <meta name=\"twitter:title\" content=\"{$finalTitle}\">\n";
        $html .= "    <meta name=\"twitter:description\" content=\"{$finalDescription}\">\n";
        $html .= "    <meta name=\"twitter:image\" content=\"{$finalImage}\">\n";

        return $html;
    }
}
