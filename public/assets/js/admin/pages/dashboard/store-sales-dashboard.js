/* =====================================
   فیلتر تاریخ و انتخاب ماه شمسی
===================================== */

const dashboardFilter = document.getElementById('storeDashboardFilter');
const periodInput = document.getElementById('dashboardPeriodInput');
const monthInput = document.getElementById('dashboardMonthInput');

const periodButtons = document.querySelectorAll('.store-period-btn[data-period]');

const monthToggle = document.getElementById('customPeriodToggle');
const monthPicker = document.getElementById('storeMonthPicker');
const closeMonthPicker = document.getElementById('closeMonthPicker');
const yearSelect = document.getElementById('jalaliYearSelect');

const monthOptions = document.querySelectorAll('.store-month-option');


/* =====================================
   فیلترهای آماده تاریخ
===================================== */

periodButtons.forEach(function (button) {

    button.addEventListener('click', function () {

        if (!dashboardFilter || !periodInput) return;

        periodInput.value = button.dataset.period;

        dashboardFilter.submit();

    });

});


/* =====================================
   پنجره انتخاب ماه شمسی
===================================== */

// باز کردن پنجره
function openMonthPicker() {

    if (!monthPicker) return;

    monthPicker.classList.add('active');

    document.body.classList.add('store-month-modal-open');

}

// بستن پنجره
function closeMonthPickerModal() {

    if (!monthPicker) return;

    monthPicker.classList.remove('active');

    document.body.classList.remove('store-month-modal-open');

}


// کلیک روی دکمه انتخاب ماه
if (monthToggle && monthPicker) {

    monthToggle.addEventListener('click', function () {

        if (monthPicker.classList.contains('active')) {
            closeMonthPickerModal();
        } else {
            openMonthPicker();
        }

    });

}


// کلیک روی ضربدر
if (closeMonthPicker) {

    closeMonthPicker.addEventListener('click', function () {

        closeMonthPickerModal();

    });

}


// کلیک روی فضای تاریک اطراف پنجره
if (monthPicker) {

    monthPicker.addEventListener('click', function (event) {

        if (event.target === monthPicker) {

            closeMonthPickerModal();

        }

    });

}


// بستن با کلید Escape
document.addEventListener('keydown', function (event) {

    if (
        event.key === 'Escape' &&
        monthPicker &&
        monthPicker.classList.contains('active')
    ) {

        closeMonthPickerModal();

    }

});


/* =====================================
   انتخاب ماه و ارسال فیلتر
===================================== */

monthOptions.forEach(function (button) {

    button.addEventListener('click', function () {

        if (!dashboardFilter || !periodInput || !monthInput || !yearSelect) {
            return;
        }

        const selectedYear = yearSelect.value;
        const selectedMonth = button.dataset.month;

        if (!selectedYear || !selectedMonth) {
            return;
        }

        // فرمت مورد انتظار فعلی پروژه: YYYY/MM
        monthInput.value = selectedYear + '/' + selectedMonth;

        periodInput.value = 'selected_month';

        dashboardFilter.submit();

    });

});

/* =====================================
   ابزار مشترک فرمت اعداد
===================================== */

function formatChartValue(value) {
    const number = Number(value) || 0;

    if (number >= 1000000000) {
        return (number / 1000000000).toFixed(1) + 'B';
    }

    if (number >= 1000000) {
        return (number / 1000000).toFixed(1) + 'M';
    }

    if (number >= 1000) {
        return (number / 1000).toFixed(0) + 'K';
    }

    return Math.round(number).toString();
}

function formatChartLabel(value) {
    const number = Number(value) || 0;

    if (number >= 1000000000) {
        return (number / 1000000000).toFixed(1) + ' میلیارد';
    }

    if (number >= 1000000) {
        return (number / 1000000).toFixed(1) + ' م';
    }

    if (number >= 1000) {
        return (number / 1000).toFixed(0) + ' ه';
    }

    return Math.round(number).toLocaleString('fa-IR');
}

/* =====================================
   رسم نمودار فروش و سود
===================================== */

const chartCanvas = document.getElementById('storeSalesChart');

function drawChart() {
    if (!chartCanvas) return;

    let labels = [];
    let sales = [];
    let profits = [];

    try {
        labels = JSON.parse(chartCanvas.dataset.labels || '[]');
        sales = JSON.parse(chartCanvas.dataset.sales || '[]');
        profits = JSON.parse(chartCanvas.dataset.profits || '[]');
    } catch (error) {
        console.error('خطا در خواندن اطلاعات نمودار:', error);
        return;
    }

    const context = chartCanvas.getContext('2d');
    const chartContainer = chartCanvas.parentElement;

    // Tooltip نمودار
let tooltip = chartContainer.querySelector('.store-chart-tooltip');

if (!tooltip) {
    tooltip = document.createElement('div');
    tooltip.className = 'store-chart-tooltip';

    chartContainer.appendChild(tooltip);
}

tooltip.style.display = 'none';

    const width = chartContainer.clientWidth;
    const height = chartContainer.clientHeight;

    if (!width || !height) return;

    const ratio = window.devicePixelRatio || 1;

    chartCanvas.width = width * ratio;
    chartCanvas.height = height * ratio;

    chartCanvas.style.width = width + 'px';
    chartCanvas.style.height = height + 'px';

    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    context.clearRect(0, 0, width, height);

    const padding = {
        top: 20,
        right: 12,
        bottom: 42,
        left: 58
    };

    const chartWidth = width - padding.left - padding.right;
    const chartHeight = height - padding.top - padding.bottom;

    if (!labels.length) {
        context.fillStyle = '#8992a4';
        context.font = '12px sans-serif';
        context.textAlign = 'center';

        context.fillText(
            'اطلاعاتی برای نمایش وجود ندارد',
            width / 2,
            height / 2
        );

        return;
    }

    const allValues = sales.concat(profits);

    const maxValue = Math.max(
        1,
        ...allValues.map(function (value) {
            return Number(value) || 0;
        })
    );

    const roundedMax = Math.ceil(maxValue * 1.15);
    const gridCount = 4;

    // خطوط راهنما
    context.font = '10px sans-serif';
    context.textAlign = 'left';
    context.textBaseline = 'middle';

    for (let i = 0; i <= gridCount; i++) {
        const y = padding.top + (chartHeight / gridCount) * i;
        const value = roundedMax - (roundedMax / gridCount) * i;

        context.beginPath();
        context.strokeStyle = '#edf0f5';
        context.lineWidth = 1;

        context.moveTo(padding.left, y);
        context.lineTo(width - padding.right, y);
        context.stroke();

        context.fillStyle = '#8992a4';
        context.fillText(formatChartValue(value), 3, y);
    }

    // محاسبه مختصات
    const pointGap = labels.length > 1
        ? chartWidth / (labels.length - 1)
        : 0;

    function getX(index) {
        if (labels.length === 1) {
            return padding.left + chartWidth / 2;
        }

        return padding.left + pointGap * index;
    }

    function getY(value) {
        return padding.top +
            chartHeight -
            (Number(value || 0) / roundedMax) * chartHeight;
    }

    // رسم خطوط
    function drawLine(data, color) {
        if (!data.length) return;

        context.beginPath();

        data.forEach(function (value, index) {
            const x = getX(index);
            const y = getY(value);

            if (index === 0) {
                context.moveTo(x, y);
            } else {
                context.lineTo(x, y);
            }
        });

        context.strokeStyle = color;
        context.lineWidth = 2.5;
        context.lineJoin = 'round';
        context.lineCap = 'round';
        context.stroke();

        // نقاط نمودار
        data.forEach(function (value, index) {
            const x = getX(index);
            const y = getY(value);

            context.beginPath();
            context.arc(x, y, 3.5, 0, Math.PI * 2);
            context.fillStyle = color;
            context.fill();

            context.beginPath();
            context.arc(x, y, 6, 0, Math.PI * 2);
            context.strokeStyle = '#ffffff';
            context.lineWidth = 2;
            context.stroke();
        });
    }

    drawLine(sales, '#6558d3');
    drawLine(profits, '#18a77b');
    


    // نمایش مقدار فروش و سود با حرکت موس
chartCanvas.onmousemove = function (event) {

    const rect = chartCanvas.getBoundingClientRect();

    const mouseX = event.clientX - rect.left;

    let nearestIndex = 0;
    let minDistance = Infinity;

    labels.forEach(function (label, index) {

        const distance = Math.abs(getX(index) - mouseX);

        if (distance < minDistance) {
            minDistance = distance;
            nearestIndex = index;
        }

    });

    const index = nearestIndex;

    const saleValue = Number(sales[index]) || 0;
    const profitValue = Number(profits[index]) || 0;

    const saleY = getY(saleValue);
    const profitY = getY(profitValue);

    tooltip.innerHTML = `
        <strong>${labels[index]}</strong>
        <div class="tooltip-sales">
            <span></span>
            فروش: ${saleValue.toLocaleString('fa-IR')} تومان
        </div>
        <div class="tooltip-profit">
            <span></span>
            سود: ${profitValue.toLocaleString('fa-IR')} تومان
        </div>
    `;

    const tooltipX = Math.min(
        Math.max(10, getX(index) - 100),
        width - 210
    );

    const tooltipY = Math.max(
        5,
        Math.min(saleY, profitY) - 85
    );

    tooltip.style.right = 'auto';
    tooltip.style.left = tooltipX + 'px';
    tooltip.style.top = tooltipY + 'px';
    tooltip.style.display = 'block';
};

chartCanvas.onmouseleave = function () {
    tooltip.style.display = 'none';
};

    // برچسب محور افقی
    const maxLabels = Math.min(labels.length, width < 600 ? 6 : 12);

    const step = Math.max(
        1,
        Math.ceil(labels.length / maxLabels)
    );

    context.fillStyle = '#8992a4';
    context.font = '10px sans-serif';
    context.textAlign = 'center';
    context.textBaseline = 'top';

    labels.forEach(function (label, index) {
        if (index % step !== 0 && index !== labels.length - 1) {
            return;
        }

        context.fillText(
            label,
            getX(index),
            height - padding.bottom + 13
        );
    });
}


/* =====================================
   ابزار مشترک تنظیم Canvas
===================================== */

function prepareAnalyticsCanvas(canvas, height) {
    if (!canvas) return null;

    const container = canvas.parentElement;
    const width = container.clientWidth;

    if (!width) return null;

    const ratio = window.devicePixelRatio || 1;

    canvas.width = width * ratio;
    canvas.height = height * ratio;

    canvas.style.width = width + 'px';
    canvas.style.height = height + 'px';

    const ctx = canvas.getContext('2d');

    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    ctx.clearRect(0, 0, width, height);

    return {
        ctx: ctx,
        width: width,
        height: height
    };
}


/* =====================================
   نمودار میله‌ای ۱۰ محصول پرفروش
===================================== */

function drawTopProductsChart() {
    const canvas = document.getElementById('storeTopProductsChart');

    if (!canvas) return;

    let products = [];

    try {
        products = JSON.parse(canvas.dataset.products || '[]');
    } catch (error) {
        console.error('خطا در اطلاعات محصولات:', error);
        return;
    }
    products = products.slice(0, 5);

    const height = Math.max(220, products.length * 48 + 35);
    const chart = prepareAnalyticsCanvas(canvas, height);

    if (!chart) return;

    const ctx = chart.ctx;
    const width = chart.width;

    if (!products.length) {
        ctx.fillStyle = '#8992a4';
        ctx.font = '13px sans-serif';
        ctx.textAlign = 'center';

        ctx.fillText(
            'اطلاعاتی برای نمایش وجود ندارد',
            width / 2,
            height / 2
        );

        return;
    }

    const labelWidth = Math.min(150, width * 0.32);
    const valueWidth = 65;
    const barAreaWidth = Math.max(
        10,
        width - labelWidth - valueWidth - 25
    );

    const maxValue = Math.max(
        1,
        ...products.map(item => Number(item.quantity) || 0)
    );

    const rowHeight = 48;
    const barHeight = 13;

    products.forEach(function (product, index) {
        const y = index * rowHeight + 20;
        const quantity = Number(product.quantity) || 0;

        const barWidth = (quantity / maxValue) * barAreaWidth;

        // نام محصول
        ctx.fillStyle = '#687386';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'right';
        ctx.textBaseline = 'middle';

        let name = String(product.name || '');

        if (name.length > 18) {
            name = name.substring(0, 17) + '…';
        }

        ctx.fillText(name, width - 8, y);

        // پس‌زمینه میله
        const barX = width - labelWidth - 8 - barAreaWidth;

        ctx.fillStyle = '#edf0f5';
        ctx.beginPath();

        if (typeof ctx.roundRect === 'function') {
            ctx.roundRect(barX, y + 15, barAreaWidth, barHeight, 7);
        } else {
            ctx.rect(barX, y + 15, barAreaWidth, barHeight);
        }

        ctx.fill();

        // میله اصلی
        ctx.fillStyle = '#6558d3';
        ctx.beginPath();

        if (typeof ctx.roundRect === 'function') {
            ctx.roundRect(barX, y + 15, barWidth, barHeight, 7);
        } else {
            ctx.rect(barX, y + 15, barWidth, barHeight);
        }

        ctx.fill();

        // تعداد فروش
        ctx.fillStyle = '#344054';
        ctx.font = 'bold 12px sans-serif';
        ctx.textAlign = 'left';

        ctx.fillText(
            quantity.toLocaleString('fa-IR'),
            5,
            y + 21
        );
    });
}


/* =====================================
   نمودار دونات سهم دسته‌بندی‌ها
===================================== */

function drawCategoriesChart() {
    const canvas = document.getElementById('storeCategoriesChart');

    if (!canvas) return;

    let categories = [];

    try {
        categories = JSON.parse(canvas.dataset.categories || '[]');
    } catch (error) {
        console.error('خطا در اطلاعات دسته‌بندی‌ها:', error);
        return;
    }

    const containerWidth = canvas.parentElement.clientWidth;
    const compact = containerWidth < 430;

    // ارتفاع موبایل متناسب با تعداد دسته‌ها
    const chartHeight = compact
        ? Math.max(220, 190 + categories.length * 32)
        : 300;

    const chart = prepareAnalyticsCanvas(canvas, chartHeight);

    if (!chart) return;

    const ctx = chart.ctx;
    const width = chart.width;
    const height = chart.height;

    if (!categories.length) {
        ctx.fillStyle = '#8992a4';
        ctx.font = '13px sans-serif';
        ctx.textAlign = 'center';

        ctx.fillText(
            'اطلاعاتی برای نمایش وجود ندارد',
            width / 2,
            height / 2
        );

        return;
    }

    const colors = [
        '#6558d3',
        '#18a77b',
        '#e6a23c',
        '#3986d7',
        '#e16b82',
        '#8992a4'
    ];

    const total = categories.reduce(function (sum, item) {
        return sum + (Number(item.amount) || 0);
    }, 0);

    if (total <= 0) {
        ctx.fillStyle = '#8992a4';
        ctx.font = '13px sans-serif';
        ctx.textAlign = 'center';

        ctx.fillText(
            'فروشی ثبت نشده است',
            width / 2,
            height / 2
        );

        return;
    }

    // موقعیت نمودار
    const centerX = compact ? width / 2 : width * 0.35;
    const centerY = compact ? 90 : 145;

    const radius = compact ? 62 : 95;
    const lineWidth = compact ? 21 : 25;

    let startAngle = -Math.PI / 2;

    // رسم قسمت‌های دونات
    categories.forEach(function (category, index) {
        const amount = Number(category.amount) || 0;
        const angle = (amount / total) * Math.PI * 2;

        ctx.beginPath();

        ctx.arc(
            centerX,
            centerY,
            radius,
            startAngle,
            startAngle + angle
        );

        ctx.strokeStyle = colors[index % colors.length];
        ctx.lineWidth = lineWidth;
        ctx.lineCap = 'butt';
        ctx.stroke();

        startAngle += angle;
    });

    // مبلغ کل در مرکز نمودار
    ctx.fillStyle = '#8992a4';
    ctx.font = '12px sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    ctx.fillText('مجموع فروش', centerX, centerY - 10);

    ctx.fillStyle = '#344054';
    ctx.font = 'bold 14px sans-serif';

    const totalText = total.toLocaleString('fa-IR');

    ctx.fillText(
        totalText.length > 13
            ? (total / 1000000).toFixed(1) + ' میلیون'
            : totalText,
        centerX,
        centerY + 13
    );

    // راهنمای دسته‌بندی‌ها
    const legendX = compact ? 15 : width * 0.68;
    const legendY = compact ? 175 : 70;
    const legendGap = compact ? 32 : 36;

    categories.forEach(function (category, index) {
        const amount = Number(category.amount) || 0;
        const percent = (amount / total) * 100;

        const y = legendY + index * legendGap;

        // نشان رنگی
        ctx.beginPath();
        ctx.arc(legendX + 5, y, 5, 0, Math.PI * 2);
        ctx.fillStyle = colors[index % colors.length];
        ctx.fill();

        // نام دسته‌بندی
        ctx.fillStyle = '#687386';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'right';
        ctx.textBaseline = 'middle';

        let name = String(category.name || '');

        if (name.length > 16) {
            name = name.substring(0, 15) + '…';
        }

        ctx.fillText(name, width - 12, y);

        // درصد
        ctx.textAlign = 'left';
        ctx.fillStyle = '#344054';
        ctx.font = 'bold 11px sans-serif';

        ctx.fillText(
            percent.toFixed(1) + '٪',
            legendX + 18,
            y
        );
    });
}


/* =====================================
   اجرای تمام نمودارها
===================================== */

function drawAllAnalyticsCharts() {
    drawTopProductsChart();
    drawCategoriesChart();
}

// اجرای اولیه
drawChart();
drawAllAnalyticsCharts();

// تنظیم مجدد تمام نمودارها هنگام تغییر اندازه صفحه
let resizeTimer;

window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);

    resizeTimer = setTimeout(function () {
        drawChart();
        drawAllAnalyticsCharts();
    }, 150);
});
