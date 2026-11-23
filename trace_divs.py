import re

with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

depth = 0
for i in range(205, 1275):
    line = lines[i]
    # Simple div tag counter (ignoring comments)
    stripped = re.sub(r'{{--.*?--}}', '', line)
    opens = len(re.findall(r'<div\b', stripped, re.IGNORECASE))
    closes = len(re.findall(r'</div>', stripped, re.IGNORECASE))
    prev_depth = depth
    depth += opens - closes
    if 'RIGHT COLUMN' in line or 'CARD 7' in line or i == 206 or i == 211:
        print(f"Line {i+1}: prev={prev_depth}, opens={opens}, closes={closes}, new={depth} | {line.strip()[:60]}")
    if opens != closes and (depth < 0 or 'tabContent' in line or 'RIGHT COLUMN' in line or i in [1132, 1159, 1160, 1161, 1165, 1166, 1269, 1270, 1271, 1272]):
        print(f"Line {i+1}: prev={prev_depth}, opens={opens}, closes={closes}, new={depth} | {line.strip()[:60]}")

print("Final depth at 1275:", depth)
