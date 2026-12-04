<?php

return [
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'numeric' => 'Поле «:attribute» должно быть числом.',
    'email' => 'Поле «:attribute» должно содержать корректный e-mail.',
    'confirmed' => 'Поле «:attribute» не совпадает с подтверждением.',
    'current_password' => 'Текущий пароль указан неверно.',
    'date' => 'Поле «:attribute» должно содержать корректную дату.',
    'in' => 'Выбрано недопустимое значение поля «:attribute».',
    'exists' => 'Выбранное значение поля «:attribute» не найдено.',
    'unique' => 'Такое значение поля «:attribute» уже используется.',
    'array' => 'Поле «:attribute» должно быть массивом.',
    'boolean' => 'Поле «:attribute» должно быть логическим значением.',

    'min' => [
        'numeric' => 'Поле «:attribute» должно быть не меньше :min.',
        'string' => 'Поле «:attribute» должно содержать не менее :min символов.',
        'array' => 'Поле «:attribute» должно содержать не менее :min элементов.',
    ],

    'max' => [
        'numeric' => 'Поле «:attribute» должно быть не больше :max.',
        'string' => 'Поле «:attribute» должно содержать не более :max символов.',
        'array' => 'Поле «:attribute» должно содержать не более :max элементов.',
    ],

    'size' => [
        'string' => 'Поле «:attribute» должно содержать :size символов.',
    ],

    'attributes' => [
        'identifier' => 'логин, телефон или e-mail',
        'password' => 'пароль',
        'current_password' => 'текущий пароль',
        'code' => 'код подтверждения',
        'customer_name' => 'ФИО клиента',
        'order_date' => 'дата заказа',
        'status' => 'статус',
        'items' => 'состав заказа',
        'items.*.product_id' => 'товар',
        'items.*.size_id' => 'размер',
        'items.*.quantity' => 'количество',
        'last_name' => 'фамилия',
        'first_name' => 'имя',
        'middle_name' => 'отчество',
        'login' => 'логин',
        'email' => 'e-mail',
        'phone' => 'телефон',
        'quantity' => 'количество',
        'product_id' => 'товар',
        'size_id' => 'размер',
    ],
];
