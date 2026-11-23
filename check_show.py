with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

print('Total lines:', len(lines))
for i, line in enumerate(lines):
    if any(k in line for k in ['RIGHT COLUMN', 'grid-template-columns', 'tabContentFull', 'tab-changes', 'tab-fullprofile', 'اتخاذ القرار']):
        print(f'{i+1}: {line.strip()[:100]}')
