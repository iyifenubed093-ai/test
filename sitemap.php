<?php header("Content-Type: application/xml; charset=utf-8");
$domain = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http";
$domain .= "://".$_SERVER["HTTP_HOST"];
echo str_replace("##SITE_DOMAIN##", $domain, '<?xml version="1.0" encoding="UTF-8"?>
<urlset
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
    xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd
    http://www.w3.org/1999/xhtml http://www.w3.org/2002/08/xhtml/xhtml1-strict.xsd"
    xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:xhtml="http://www.w3.org/1999/xhtml"><url>
  <loc>##SITE_DOMAIN##/blog/content-marketing-customer-engagement.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/content-marketing-customer-engagement.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/content-marketing-customer-engagement.html"/>
  <lastmod>2025-12-17T13:56:43+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/blog/content-marketing-customer-engagement.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/content-marketing-customer-engagement.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/content-marketing-customer-engagement.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/blog/data-driven-marketing-digital-age.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/data-driven-marketing-digital-age.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/data-driven-marketing-digital-age.html"/>
  <lastmod>2025-12-17T13:56:43+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/blog/data-driven-marketing-digital-age.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/data-driven-marketing-digital-age.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/data-driven-marketing-digital-age.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/blog/</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/"/>
  <lastmod>2025-12-17T13:56:43+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/blog/</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/blog/power-social-media-modern-marketing.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/power-social-media-modern-marketing.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/power-social-media-modern-marketing.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/blog/power-social-media-modern-marketing.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/blog/power-social-media-modern-marketing.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/blog/power-social-media-modern-marketing.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/datengetriebene-strategien.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/datengetriebene-strategien.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/datengetriebene-strategien.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/datengetriebene-strategien.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/datengetriebene-strategien.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/datengetriebene-strategien.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/datenschutzerklaerung.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/datenschutzerklaerung.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/datenschutzerklaerung.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/datenschutzerklaerung.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/datenschutzerklaerung.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/datenschutzerklaerung.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/digitale-transformation.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/digitale-transformation.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/digitale-transformation.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/digitale-transformation.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/digitale-transformation.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/digitale-transformation.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>1.00</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.99</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/kreative-kampagnen.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/kreative-kampagnen.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/kreative-kampagnen.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/kreative-kampagnen.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/kreative-kampagnen.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/kreative-kampagnen.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/personalisierte-inhalte.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/personalisierte-inhalte.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/personalisierte-inhalte.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/personalisierte-inhalte.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/personalisierte-inhalte.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/personalisierte-inhalte.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/sign-in.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/sign-in.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/sign-in.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/sign-in.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/sign-in.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/sign-in.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/sign-up.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/sign-up.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/sign-up.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
<url>
  <loc>##SITE_DOMAIN##/en/sign-up.html</loc>
  <xhtml:link rel="alternate" hreflang="de" href="##SITE_DOMAIN##/sign-up.html"/>
  <xhtml:link rel="alternate" hreflang="en" href="##SITE_DOMAIN##/en/sign-up.html"/>
  <lastmod>2025-12-17T13:56:44+00:00</lastmod>
  <priority>0.90</priority>
</url>
</urlset>');
