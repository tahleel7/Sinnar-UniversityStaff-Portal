import re

with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

stack = []

for i, line in enumerate(lines):
    # filter blade comments
    clean_line = re.sub(r'{{--.*?--}}', '', line)
    tags = re.findall(r'(</?div\b[^>]*>)', clean_line, re.IGNORECASE)
    for tag in tags:
        if tag.startswith('</'):
            if stack:
                stack.pop()
            else:
                print(f"Excess close at line {i+1}: {tag.strip()}")
        else:
            stack.append((i+1, tag.strip()[:50]))

print(f"\nTotal unclosed divs in entire file: {len(stack)}")
for line_num, tag in stack:
    print(f"Line {line_num}: {tag}")
