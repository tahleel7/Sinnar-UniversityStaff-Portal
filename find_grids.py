import re

with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    text = f.read()

matches = [(m.start(), m.group()) for m in re.finditer(r'grid-template-columns:[^;\"\'}]+', text)]
for idx, (pos, match) in enumerate(matches):
    line_no = text[:pos].count('\n') + 1
    print(f'Line {line_no}: {match}')
