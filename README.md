# BrewCraft Coffee – Custom WordPress Website

A custom WordPress landing page developed for the Full Stack Development Intern assignment.

## Project Overview

BrewCraft Coffee is a responsive coffee-brand landing page built using a custom WordPress theme. The project focuses on modern UI design, responsive layouts, technical SEO, and website performance optimization.

## Live Website

https://brewcraftcoffee.liveblog365.com

## Technologies Used

- WordPress
- PHP
- HTML5
- CSS3
- JavaScript
- MySQL
- JSON-LD / Schema Markup
- Apache `.htaccess`

## Key Features

- Responsive landing page
- Coffee-focused custom design
- Hero section with call-to-action
- About section
- Coffee products section
- Contact section
- Interactive UI elements
- Responsive navigation
- Dark Espresso / Cream theme switcher
- Animated coffee steam effects
- Interactive roast selector
- Flavor-radar animation

## Technical SEO

The website includes several technical SEO improvements:

- Optimized page title and meta description
- Semantic heading structure
- Image `alt` attributes
- Canonical URL
- `robots.txt`
- `sitemap.xml`
- Organization Schema
- LocalBusiness Schema
- JSON-LD structured data

## Performance Optimization

The website was optimized to improve loading speed and PageSpeed performance.

### Optimizations Implemented

- Image optimization
- Lazy loading
- Browser caching
- Cache-Control configuration
- GZIP / DEFLATE compression
- Static asset caching
- Responsive design optimization
- Reduction of unnecessary resources

Performance was tested using Google PageSpeed Insights / Lighthouse.

## PageSpeed Results

| Category | Mobile | Desktop |
|----------|--------|---------|
| Performance | 96 | 93 |
| Accessibility | 96 | 96 |
| Best Practices | 100 | 100 |
| SEO | 100 | 100 |

### Key Performance Metrics

**Mobile**
- First Contentful Paint: 1.5 s
- Largest Contentful Paint: 2.2 s
- Total Blocking Time: 0 ms
- Cumulative Layout Shift: 0.051

**Desktop**
- First Contentful Paint: 1.0 s
- Largest Contentful Paint: 1.1 s
- Total Blocking Time: 0 ms
- Cumulative Layout Shift: 0.018

## Project Structure

```text
brewcraft-custom-theme/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── .htaccess
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── script.js
└── style.css
