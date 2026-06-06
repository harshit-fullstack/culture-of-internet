import re
import glob

# Extract URLs from sitemap
with open('sitemap.xml', 'r', encoding='utf-8') as f:
    sitemap_content = f.read()

# Find all URLs in sitemap
sitemap_urls = re.findall(r'<loc>https://cultureofinternet\.com/([^<]*)</loc>', sitemap_content)
sitemap_pages = {url for url in sitemap_urls if url and url != '/'}

# Get all PHP files
php_files = glob.glob('*.php')
php_pages = {file[:-4] for file in php_files}

# Find missing pages
missing_pages = php_pages - sitemap_pages

print(f"Total PHP files found: {len(php_pages)}")
print(f"URLs currently in sitemap: {len(sitemap_pages)}")
print(f"Missing pages: {len(missing_pages)}")
print()

# Categorize missing pages
categories = {
    'Case Studies': [],
    'Data Analyst Courses': [],
    'Digital Marketing Courses': [],
    'Full Stack Developer Courses': [],
    'Graphic Design Courses': [],
    'Multimedia Courses': [],
    'Video Editing Courses': [],
    'Website Design/Development Courses': [],
    'Other Pages': []
}

for page in sorted(missing_pages):
    if 'case-study' in page.lower() or page in ['bmw', 'giva', 'volvo']:
        categories['Case Studies'].append(page)
    elif 'Data-Analyst-Courses' in page:
        categories['Data Analyst Courses'].append(page)
    elif 'Digital-Marketing-Courses' in page:
        categories['Digital Marketing Courses'].append(page)
    elif 'Full-Stack-Developer-Courses' in page:
        categories['Full Stack Developer Courses'].append(page)
    elif 'Graphic-Design-Courses' in page:
        categories['Graphic Design Courses'].append(page)
    elif 'Multimedia-Courses' in page:
        categories['Multimedia Courses'].append(page)
    elif 'Video-Editing-Courses' in page:
        categories['Video Editing Courses'].append(page)
    elif 'Website-Design' in page or 'website-design' in page or 'website-development' in page:
        categories['Website Design/Development Courses'].append(page)
    else:
        categories['Other Pages'].append(page)

print("=== MISSING PAGES BY CATEGORY ===\n")

for category, pages in categories.items():
    if pages:
        print(f"{category.upper()} ({len(pages)}):")
        for page in pages:
            print(f"  - {page}")
        print()

# Special analysis for potential missing ones in sitemap
print("=== ANALYSIS NOTES ===")
print("Some locations might have naming discrepancies between files and sitemap URLs.")
print("Check these specific cases:")

# Check for naming mismatches
sitemap_lower = {url.lower() for url in sitemap_pages}
for page in missing_pages:
    if page.lower() in sitemap_lower:
        print(f"  - '{page}' might be in sitemap with different casing")
