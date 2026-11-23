import re

with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

stack = []

for i in range(206, 1275):
    line = lines[i]
    # find all div tags
    tags = re.findall(r'(</?div\b[^>]*>)', line, re.IGNORECASE)
    for tag in tags:
        if tag.startswith('</'):
            if stack:
                stack.pop()
            else:
                print(f"Excess close at line {i+1}: {tag}")
        else:
            stack.append((i+1, tag[:40]))

print(f"Unclosed divs count: {len(stack)}")
for line_num, tag in stack:
    print(f"Line {line_num}: {tag}")
