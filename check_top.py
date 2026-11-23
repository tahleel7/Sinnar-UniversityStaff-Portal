with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Let's inspect the top part of the file (lines 1 to 215)
top_lines = content.splitlines()[:215]
for i, l in enumerate(top_lines):
    if any(k in l for k in ['@extends', '@section', '<style', 'class="breadcrumb', 'faculty-header', 'card', 'header']):
        print(f"{i+1}: {l[:90]}")
