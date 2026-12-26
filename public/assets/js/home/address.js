
document.addEventListener('DOMContentLoaded', function () {
    const cities = {
        "تهران": ["تهران", "اسلامشهر", "شهریار", "قدس", "ملارد", "ورامین", "دماوند", "فیروزکوه", "پاکدشت", "رباط‌کریم"],
        "اصفهان": ["اصفهان", "کاشان", "خمینی‌شهر", "نجف‌آباد", "شاهین‌شهر", "فلاورجان", "گلپایگان", "زرین‌شهر"],
        "البرز": ["کرج", "فردیس", "نظرآباد", "هشتگرد", "طالقان", "اشتهارد"],
        "فارس": ["شیراز", "مرودشت", "کازرون", "جهرم", "فسا", "لار", "داراب"],
        "خراسان رضوی": ["مشهد", "نیشابور", "سبزوار", "تربت حیدریه", "کاشمر", "قوچان"],
        "آذربایجان شرقی": ["تبریز", "مراغه", "مرند", "میانه", "اهر", "شبستر"],
        "آذربایجان غربی": ["ارومیه", "خوی", "مهاباد", "بوکان", "میاندوآب", "سلماس"],
        "خوزستان": ["اهواز", "آبادان", "خرمشهر", "دزفول", "اندیمشک", "ماهشهر"],
        "گیلان": ["رشت", "بندر انزلی", "لاهیجان", "لنگرود", "آستارا", "رودسر"],
        "مازندران": ["ساری", "بابل", "آمل", "قائم‌شهر", "نوشهر", "چالوس"],
        "کرمان": ["کرمان", "رفسنجان", "سیرجان", "جیرفت", "بم", "زرند"],
        "کرمانشاه": ["کرمانشاه", "اسلام‌آباد غرب", "پاوه", "کنگاور", "هرسین"],
        "همدان": ["همدان", "ملایر", "نهاوند", "تویسرکان", "اسدآباد"],
        "یزد": ["یزد", "میبد", "اردکان", "بافق", "مهریز"],
        "قم": ["قم"],
        "قزوین": ["قزوین", "تاکستان", "آبیک", "الوند"],
        "زنجان": ["زنجان", "ابهر", "خرمدره", "قیدار"],
        "اردبیل": ["اردبیل", "پارس‌آباد", "مشگین‌شهر", "خلخال"],
        "کردستان": ["سنندج", "سقز", "مریوان", "بانه", "قروه"],
        "لرستان": ["خرم‌آباد", "بروجرد", "دورود", "الیگودرز", "ازنا"],
        "مرکزی": ["اراک", "ساوه", "خمین", "محلات", "دلیجان"],
        "بوشهر": ["بوشهر", "برازجان", "گناوه", "کنگان", "جم"],
        "هرمزگان": ["بندرعباس", "قشم", "کیش", "میناب", "بندر لنگه"],
        "سیستان و بلوچستان": ["زاهدان", "چابهار", "زابل", "ایرانشهر", "سراوان"],
        "گلستان": ["گرگان", "گنبد کاووس", "علی‌آباد کتول", "آق‌قلا", "کردکوی"],
        "سمنان": ["سمنان", "شاهرود", "دامغان", "گرمسار"],
        "خراسان شمالی": ["بجنورد", "شیروان", "اسفراین", "جاجرم"],
        "خراسان جنوبی": ["بیرجند", "قائن", "طبس", "فردوس"],
        "چهارمحال و بختیاری": ["شهرکرد", "بروجن", "فارسان", "لردگان"],
        "کهگیلویه و بویراحمد": ["یاسوج", "دوگنبدان", "دهدشت"],
        "ایلام": ["ایلام", "دهلران", "آبدانان", "ایوان"]
    };

    const provinceSelect = document.getElementById('province');
    const citySelect = document.getElementById('city');

    if (!provinceSelect || !citySelect) return;

    const oldValues = document.getElementById('address-old-values');

    const oldProvince = oldValues?.dataset.province || '';
    const oldCity = oldValues?.dataset.city || '';

    Object.keys(cities).forEach(function (province) {
        const option = new Option(province, province);
        provinceSelect.add(option);
    });

    function loadCities(province, selectedCity = '') {
        citySelect.innerHTML = '';

        if (!province || !cities[province]) {
            citySelect.add(new Option('ابتدا استان را انتخاب کنید', ''));
            citySelect.disabled = true;
            return;
        }

        citySelect.disabled = false;
        citySelect.add(new Option('انتخاب شهر', ''));

        cities[province].forEach(function (city) {
            const option = new Option(city, city);
            citySelect.add(option);
        });

        citySelect.value = selectedCity;
    }

    provinceSelect.value = oldProvince;
    loadCities(oldProvince, oldCity);

    provinceSelect.addEventListener('change', function () {
        loadCities(this.value);
    });

    const deleteForm = document.querySelector('.address-delete-form');

if (deleteForm) {
    deleteForm.addEventListener('submit', function (e) {
        e.preventDefault();

        if (typeof Swal === 'undefined') {
            alert('SweetAlert2 بارگذاری نشده است!');
            return;
        }

        Swal.fire({
            title: 'حذف نشانی؟',
            text: 'آیا از حذف نشانی خود اطمینان دارید؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، حذف شود',
            cancelButtonText: 'انصراف',
            reverseButtons: true,
            confirmButtonColor: '#49372b',
            cancelButtonColor: '#a69a8e',
            customClass: {
                popup: 'hermes-swal-popup'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                deleteForm.submit();
            }
        });
    });
}
});

