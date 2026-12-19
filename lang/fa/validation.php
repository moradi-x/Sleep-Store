<?php

return [

    'required' => 'وارد کردن :attribute الزامی است.',
    'string' => ':attribute باید متن باشد.',
    'integer' => ':attribute باید عدد صحیح باشد.',
    'numeric' => ':attribute باید عدد باشد.',
    'min' => [
        'numeric' => ':attribute نباید کمتر از :min باشد.',
        'string' => ':attribute باید حداقل :min کاراکتر باشد.',
    ],
    'max' => [
        'numeric' => ':attribute نباید بیشتر از :max باشد.',
        'string' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
    ],
    'unique' => ':attribute قبلاً ثبت شده است.',
    'exists' => ':attribute انتخاب‌شده معتبر نیست.',
    'email' => 'فرمت :attribute معتبر نیست.',
    'boolean' => 'مقدار :attribute معتبر نیست.',



    'attributes' => [
        'name' => 'نام دسته‌بندی',
        'sort_order' => 'ترتیب نمایش',
        'parent_id' => 'دسته‌بندی والد',
        'is_active' => 'وضعیت دسته‌بندی',
        'purchase_price' => 'قیمت خرید',
        'selling_price' => 'قیمت فروش',
    ],


];
