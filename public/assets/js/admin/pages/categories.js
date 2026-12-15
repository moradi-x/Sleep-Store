
document.addEventListener('submit', function (event) {
    const form = event.target.closest('.category-delete-form');

    if (!form) return;

    event.preventDefault();

    const categoryName = form.getAttribute('data-category-name') || 'این دسته‌بندی';

    Swal.fire({
        title: 'حذف دسته‌بندی',
        text: `آیا از حذف «${categoryName}» مطمئن هستید؟`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف شود',
        cancelButtonText: 'انصراف',
        reverseButtons: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            HTMLFormElement.prototype.submit.call(form);
        }
    });
});

document.addEventListener('click', function (event) {
    const link = event.target.closest('.category-edit-btn');

    if (!link) return;

    event.preventDefault();

    const categoryName = link.getAttribute('data-category-name') || 'این دسته‌بندی';

    Swal.fire({
        title: 'ویرایش دسته‌بندی',
        text: `آیا می‌خواهید دسته «${categoryName}» را ویرایش کنید؟`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله، ویرایش',
        cancelButtonText: 'انصراف',
        reverseButtons: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = link.href;
        }
    });
});


document.addEventListener('submit', function (event) {
    const form = event.target;

    if (form.id !== 'category-edit-form') return;

    event.preventDefault();

    const categoryName = document.getElementById('name').value.trim();

    Swal.fire({
        title: 'ذخیره تغییرات',
        text: `آیا از ذخیره تغییرات دسته «${categoryName}» مطمئن هستید؟`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله، ذخیره کن',
        cancelButtonText: 'انصراف',
        reverseButtons: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            HTMLFormElement.prototype.submit.call(form);
        }
    });
});