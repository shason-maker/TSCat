// ===== JS trang danh mục =====
document.addEventListener('DOMContentLoaded', () => {
    const form    = document.getElementById('filterForm');
    const find    = document.getElementById('findOpt');
    const noMatch = document.getElementById('noMatch');
    if (!form) return;

    // Bỏ dấu tiếng Việt để gõ "kinh di" vẫn ra "kinh dị"
    const norm = s => s.toLowerCase().normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');

    // Ô "Find..." lọc nhanh các checkbox ngay trên trình duyệt
    find && find.addEventListener('input', () => {
        const kw = norm(find.value.trim());
        let any = false;
        document.querySelectorAll('[data-group]').forEach(group => {
            let visible = 0;
            group.querySelectorAll('.opt').forEach(opt => {
                const show = norm(opt.querySelector('.opt-text').textContent).includes(kw);
                opt.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            group.style.display = visible ? '' : 'none';
            if (visible) any = true;
        });
        noMatch.style.display = any ? 'none' : 'block';
    });

    // Tick checkbox hoặc đổi sắp xếp là tự lọc
    form.querySelectorAll('#filterBox input[type=checkbox], .auto-submit')
        .forEach(el => el.addEventListener('change', () => form.submit()));
});
